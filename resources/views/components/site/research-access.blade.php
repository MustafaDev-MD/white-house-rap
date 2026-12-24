<aside class="h-fit overflow-hidden rounded-2xl border border-gold/45 lg:sticky lg:top-8" aria-labelledby="research-access-heading">
    <div class="collaboration-panel flex items-center gap-4 px-6 py-5 text-gold-light sm:px-8">
        <span class="grid size-10 shrink-0 place-items-center rounded-full border border-gold/35 text-gold-light"><flux:icon.lock-closed class="size-5" aria-hidden="true" /></span>
        <h2 id="research-access-heading" class="site-heading text-3xl text-gold-light">Protected research area</h2>
    </div>
    <div class="site-gold-section border-t p-6 sm:p-8">
        <p class="site-copy max-w-md">Full derivations, results and working notes are reserved for approved researchers under a non-disclosure agreement. Contact Colm Benedict to discuss access.</p>
        <div class="mt-5 flex flex-wrap items-center gap-3">
            <a href="{{ route('contact') }}#nda-access" class="site-button site-button-navy">Request NDA Access <flux:icon.arrow-right class="size-4" aria-hidden="true" /></a>
            @if (auth()->check() && config('features.accounts') && config('features.membership'))
                <a href="{{ route('membership.nda') }}" class="site-button site-button-outline">View NDA status <flux:icon.arrow-right class="size-4" aria-hidden="true" /></a>
            @endif
        </div>
    </div>
</aside>

