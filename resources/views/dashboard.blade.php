<x-layouts::app title="Dashboard">
    <div class="mx-auto w-full max-w-5xl">
        <h1 class="site-heading text-4xl text-ink sm:text-5xl dark:text-white">My account</h1>
        <p class="site-copy mt-3">Welcome, {{ auth()->user()->name }}.</p>

        <div class="mt-7 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            <section class="site-panel p-6">
                <flux:icon.user-circle class="size-6 text-cobalt dark:text-blue-200" aria-hidden="true" />
                <h2 class="mt-4 text-xl font-semibold">Profile</h2>
                <p class="site-copy mt-2">Manage your contact details and account settings.</p>
                <a href="{{ route('profile.edit') }}" class="site-text-link mt-3" wire:navigate>Edit profile <flux:icon.arrow-right class="size-4" aria-hidden="true" /></a>
            </section>
            @if (config('features.membership'))
                <section class="site-panel p-6">
                    <flux:icon.credit-card class="size-6 text-cobalt dark:text-blue-200" aria-hidden="true" />
                    <h2 class="mt-4 text-xl font-semibold">Membership</h2>
                    <p class="site-copy mt-2">New subscriptions are currently unavailable.</p>
                    <a href="{{ route('membership') }}" class="site-text-link mt-3">View membership <flux:icon.arrow-right class="size-4" aria-hidden="true" /></a>
                </section>
                <section class="site-panel p-6">
                    <flux:icon.document-check class="size-6 text-cobalt dark:text-blue-200" aria-hidden="true" />
                    <h2 class="mt-4 text-xl font-semibold">Confidentiality agreement</h2>
                    <p class="site-copy mt-2">Signing is awaiting the approved agreement.</p>
                    <a href="{{ route('membership.nda') }}" class="site-text-link mt-3">View NDA status <flux:icon.arrow-right class="size-4" aria-hidden="true" /></a>
                </section>
            @endif
        </div>

        <a href="{{ route('topics.index') }}" class="site-button mt-7">Explore topics <flux:icon.arrow-up-right class="size-4" aria-hidden="true" /></a>
    </div>
</x-layouts::app>

