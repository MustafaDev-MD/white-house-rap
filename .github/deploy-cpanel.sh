#!/usr/bin/env bash

set -euo pipefail
umask 022

fail() {
    printf 'Deployment failed: %s\n' "$1" >&2
    exit 1
}

release_id=${1:?Missing release ID}
document_root=${2:?Missing document root}
php_bin=${3:?Missing PHP CLI path}
site_url=${4:?Missing production URL}

[[ "$release_id" =~ ^[a-f0-9]{40}-[0-9]+-[0-9]+$ ]] || fail 'Invalid release ID.'
[[ "$php_bin" == /* && -x "$php_bin" ]] || fail 'The configured PHP CLI path is unavailable.'
"$php_bin" -r 'exit(PHP_VERSION_ID >= 80400 && extension_loaded("pdo_mysql") ? 0 : 1);' \
    || fail 'The PHP CLI must have PHP 8.4 or later and pdo_mysql enabled.'

account_home=$(realpath -e -- "$HOME")
app_root=$(realpath -e -- "$account_home/white-house-rap")
document_root=$(realpath -e -- "$document_root")
[[ "$app_root" == "$account_home/white-house-rap" && "$document_root" == "$account_home/"* ]] \
    || fail 'The app and document root must be within the cPanel account home.'
[[ "$app_root/" != "$document_root/"* && "$document_root/" != "$app_root/"* ]] \
    || fail 'Keep the Laravel app outside the domain document root.'
[[ -f "$app_root/.env" ]] || fail "Create $app_root/.env before the first deployment."
[[ ! -e "$document_root/index.html" && ! -e "$document_root/index.htm" ]] \
    || fail 'Move the existing index.html or index.htm out of this domain document root before deploying.'

bundle="$app_root/incoming/$release_id.tar.gz"
releases="$app_root/releases"
release="$releases/$release_id"
next_link="$app_root/.current-$release_id"
current="$app_root/current"
mkdir -p -- "$releases" "$app_root/storage/app/private" "$app_root/storage/app/public" \
    "$app_root/storage/framework/cache/data" "$app_root/storage/framework/sessions" \
    "$app_root/storage/framework/views" "$app_root/storage/logs"
mkdir -- "$release"

cleanup() {
    rm -f -- "$bundle" "$next_link"
    if [[ "$(readlink "$current" || true)" != "$release" ]]; then
        rm -rf -- "$release"
    fi
}
trap cleanup EXIT

tar -xzf "$bundle" -C "$release"
ln -s -- "$app_root/.env" "$release/.env"
ln -s -- "$app_root/storage" "$release/storage"

"$php_bin" -r 'printf("<?php\n\nrequire readlink(%s) . %s;\n", var_export($argv[1], true), var_export("/public/index.php", true));' \
    "$current" > "$release/document-index.php"
if [[ -e "$document_root/index.php" ]] && ! cmp -s -- "$document_root/index.php" "$release/document-index.php"; then
    fail 'The document root already has an index.php managed by another installation.'
fi

apache_config="$document_root/.htaccess"
if [[ -f "$apache_config" ]] && ! grep -Fq 'RewriteRule ^ index.php [L]' "$apache_config" \
    && grep -Eq '^[[:space:]]*RewriteRule[[:space:]]' "$apache_config"; then
    fail 'The document root has custom rewrite rules. Merge the Laravel public/.htaccess rules before deploying.'
fi

cd "$release"
if [[ ! -L "$current" ]] && grep -Eq '^APP_KEY=[[:space:]]*$' "$app_root/.env"; then
    "$php_bin" artisan key:generate --force --no-interaction
fi

"$php_bin" -r '
    require "vendor/autoload.php";
    $app = require "bootstrap/app.php";
    $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    if (! $app->isProduction() || config("app.debug") || ! config("app.key")
        || rtrim(config("app.url"), "/") !== rtrim($argv[1], "/")
        || ! in_array(config("database.default"), ["mysql", "mariadb"], true)) {
        fwrite(STDERR, "Verify APP_ENV, APP_DEBUG, APP_KEY, APP_URL and DB_CONNECTION in the cPanel .env.\n");
        exit(1);
    }
' "$site_url"
"$php_bin" artisan config:cache --no-interaction
"$php_bin" artisan route:cache --no-interaction
"$php_bin" artisan migrate --force --no-interaction

if ! grep -Fq 'RewriteRule ^ index.php [L]' "$apache_config" 2>/dev/null; then
    if [[ -f "$apache_config" ]]; then
        printf '\n' >> "$apache_config"
    fi
    cat public/.htaccess >> "$apache_config"
fi

tar -cf - --exclude='./index.php' --exclude='./.htaccess' --exclude='./storage' -C public . \
    | tar -xf - --no-overwrite-dir -C "$document_root"

ln -s -- "$release" "$next_link"
mv -Tf -- "$next_link" "$current"
if [[ ! -f "$document_root/index.php" ]]; then
    install -m 644 "$release/document-index.php" "$document_root/index.php"
fi
printf 'Activated release %s.\n' "$release_id"
