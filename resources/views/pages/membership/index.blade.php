<x-layouts::site title="Membership" description="Learn about the $5 monthly White House Rap membership and the requirements for access to restricted research." :canonical="route('membership')">
    <section class="border-b border-line bg-paper dark:border-night-line dark:bg-ink">
        <div class="site-container grid items-center gap-9 py-12 sm:py-16 lg:grid-cols-[1.25fr_1fr] lg:gap-16">
            <div>
                <a href="{{ route('topics.index') }}" class="site-text-link mb-4"><flux:icon.arrow-left class="size-4" aria-hidden="true" /> All topics</a>
                <h1 class="site-heading text-[clamp(3rem,6.8vw,6rem)]">Membership</h1>
                <p class="site-copy mt-5 max-w-lg sm:text-lg">A White House Rap membership is required to access restricted material in Theoretical Metaphysics Research and Mineral Resources.</p>
            </div>
            <div class="site-panel border-t-4 border-t-cobalt p-6 sm:p-8">
                <h2 class="font-semibold">Monthly membership</h2>
                <p class="mt-4 flex items-baseline gap-2">
                    <span class="site-heading text-6xl">$5</span> <span class="text-sm text-muted dark:text-blue-100/75">per month</span>
                </p>
                <p class="site-copy mt-4">New subscriptions are currently unavailable.</p>
                <div class="mt-6 flex flex-wrap items-center gap-4">
                    @auth
                        <a href="{{ route('membership.checkout') }}" class="site-button">View checkout <flux:icon.arrow-right class="size-4" aria-hidden="true" /></a>
                    @else
                        <a href="{{ route('register') }}" class="site-button">Create account <flux:icon.arrow-right class="size-4" aria-hidden="true" /></a>
                        <a href="{{ route('login') }}" class="site-text-link">Already registered? Log in</a>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    <section class="site-container py-12 sm:py-16" aria-labelledby="access-heading">
        <h2 id="access-heading" class="site-heading text-4xl">How research access works</h2>
        <ol class="mt-7 grid gap-4 md:grid-cols-3">
            <li class="site-panel p-6">
                <flux:icon.user-circle class="mb-4 size-6 text-cobalt dark:text-blue-200" aria-hidden="true" />
                <h3 class="text-lg font-semibold">Set up your account</h3>
                <p class="site-copy mt-2">Register and verify your email address.</p>
            </li>
            <li class="site-panel p-6">
                <flux:icon.credit-card class="mb-4 size-6 text-cobalt dark:text-blue-200" aria-hidden="true" />
                <h3 class="text-lg font-semibold">Activate membership</h3>
                <p class="site-copy mt-2">Membership becomes active after a successful monthly payment.</p>
            </li>
            <li class="site-panel p-6">
                <flux:icon.document-check class="mb-4 size-6 text-cobalt dark:text-blue-200" aria-hidden="true" />
                <h3 class="text-lg font-semibold">Sign the NDA</h3>
                <p class="site-copy mt-2">Review and sign the confidentiality agreement before accessing restricted material.</p>
            </li>
        </ol>
    </section>
</x-layouts::site>

