#!/usr/bin/env bash

set -euo pipefail
shopt -s nullglob
umask 022

document_root=${1:?Missing document root}
php_bin=${2:?Missing PHP CLI path}
site_url=${3:?Missing production URL}
app_root=$(dirname -- "$(realpath -e -- "${BASH_SOURCE[0]}")")
incoming="$app_root/incoming"

exec 9>"$app_root/.ftps-deploy.lock"
flock -n 9 || exit 0

state="$app_root/.ftps-deploy-state"
last_run=0
last_attempt=0
if [[ -f "$state" ]]; then
    read -r last_run last_attempt < "$state"
fi

latest_run=$last_run
latest_attempt=$last_attempt
release=''
for archive in "$incoming"/*.tar.gz; do
    filename=${archive##*/}
    [[ "$filename" =~ ^([a-f0-9]{40})-([1-9][0-9]*)-([1-9][0-9]*)\.tar\.gz$ ]] || continue
    run=${BASH_REMATCH[2]}
    attempt=${BASH_REMATCH[3]}

    if (( run < last_run || (run == last_run && attempt <= last_attempt) )); then
        rm -f -- "$archive"
    elif (( run > latest_run || (run == latest_run && attempt > latest_attempt) )); then
        latest_run=$run
        latest_attempt=$attempt
        release=${filename%.tar.gz}
    fi
done

[[ -n "$release" ]] || exit 0

printf '%s %s\n' "$latest_run" "$latest_attempt" > "$state.next"
mv -f -- "$state.next" "$state"

printf '[%s] Applying release %s\n' "$(date -Is)" "$release"
if bash "$app_root/deploy-cpanel.sh" "$release" "$document_root" "$php_bin" "$site_url"; then
    result=deployed
else
    result=failed
fi

receipt="$incoming/$release.status"
printf '%s\n' "$result" > "$receipt.next"
mv -f -- "$receipt.next" "$receipt"
[[ "$result" == deployed ]]
