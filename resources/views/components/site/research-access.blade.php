<aside class="site-masthead h-fit rounded-2xl border border-gold/30 p-6 sm:p-8 lg:sticky lg:top-8" aria-labelledby="research-access-heading">
    <span class="grid size-11 place-items-center rounded-full border border-gold/30 bg-white/5 text-gold"><flux:icon.lock-closed class="size-5" aria-hidden="true" /></span>
    <h2 id="research-access-heading" class="site-heading mt-4 text-3xl">Protected research area</h2>
    <p class="mt-3 max-w-md leading-7 text-blue-100/85">Full derivations, results and working notes are reserved for approved researchers under a non-disclosure agreement. Contact Colm Benedict to discuss access.</p>
    <div class="mt-5 flex flex-wrap items-center gap-3">
        <a href="{{ route('contact') }}#nda-access" class="home-action home-action-gold">Request NDA Access <flux:icon.arrow-right class="size-4" aria-hidden="true" /></a>
        @if (auth()->check() && config('features.accounts') && config('features.membership'))
            <a href="{{ route('membership.nda') }}" class="home-action home-action-light">View NDA status <flux:icon.arrow-right class="size-4" aria-hidden="true" /></a>
        @endif
    </div>
</aside>

