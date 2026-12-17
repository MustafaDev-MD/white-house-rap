<aside class="site-panel h-fit p-6 sm:p-7" aria-labelledby="research-access-heading">
    <span class="grid size-10 place-items-center rounded-lg bg-mist text-cobalt-dark dark:bg-blue-400/15 dark:text-blue-200"><flux:icon.lock-closed class="size-5" aria-hidden="true" /></span>
    <h2 id="research-access-heading" class="site-heading mt-4 text-3xl">Protected research area</h2>
    <p class="site-copy mt-3">Full derivations, results and working notes are reserved for approved researchers under a non-disclosure agreement. Contact Colm Benedict to discuss access.</p>
    <div class="mt-5 flex flex-wrap items-center gap-3">
        <a href="{{ route('contact') }}#nda-access" class="site-button">Request NDA Access</a>
        @if (auth()->check() && config('features.accounts') && config('features.membership'))
            <a href="{{ route('membership.nda') }}" class="site-text-link">View NDA status <flux:icon.arrow-right class="size-4" aria-hidden="true" /></a>
        @endif
    </div>
</aside>

