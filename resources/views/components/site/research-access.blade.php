<aside class="site-panel h-fit p-6 sm:p-7" aria-labelledby="research-access-heading">
    <span class="grid size-10 place-items-center rounded-lg bg-mist text-cobalt-dark dark:bg-blue-400/15 dark:text-blue-200"><flux:icon.lock-closed class="size-5" aria-hidden="true" /></span>
    <h2 id="research-access-heading" class="site-heading mt-4 text-3xl">Restricted research</h2>
    <p class="site-copy mt-3">Research materials require a signed-in account, active membership, and a signed confidentiality agreement.</p>
    <div class="mt-5 flex flex-wrap items-center gap-3">
        @auth
            <a href="{{ route('membership') }}" class="site-button">View membership</a>
            <a href="{{ route('membership.nda') }}" class="site-text-link">View NDA status <flux:icon.arrow-right class="size-4" aria-hidden="true" /></a>
        @else
            <a href="{{ route('membership') }}" class="site-button">View membership</a>
            <a href="{{ route('login') }}" class="site-text-link">Log in <flux:icon.arrow-right class="size-4" aria-hidden="true" /></a>
        @endauth
    </div>
</aside>

