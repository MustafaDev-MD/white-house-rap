<x-layouts::site title="Membership checkout">
    <section class="site-container py-12 sm:py-16" aria-labelledby="checkout-heading">
        <a href="{{ route('membership') }}" class="site-text-link mb-5"><flux:icon.arrow-left class="size-4" aria-hidden="true" /> Membership</a>
        <div class="grid max-w-5xl gap-6 md:grid-cols-[1.25fr_1fr]">
            <div>
                <h1 id="checkout-heading" class="site-heading text-4xl sm:text-5xl">Membership checkout</h1>
                <p class="site-copy mt-4">Worldpay checkout is currently unavailable. You can manage your account and browse public topics in the meantime.</p>
                <a href="{{ route(config('features.dashboard') ? 'dashboard' : 'profile.edit') }}" class="site-button mt-6">Back to account <flux:icon.arrow-right class="size-4" aria-hidden="true" /></a>
            </div>
            <div class="site-panel p-6">
                <h2 class="text-xl font-semibold">Order summary</h2>
                <dl class="mt-4 divide-y divide-line dark:divide-night-line">
                    <div class="flex justify-between gap-4 py-3"><dt>Monthly membership</dt><dd class="font-semibold">$5</dd></div>
                    <div class="flex justify-between gap-4 py-3"><dt>Billing cycle</dt><dd class="font-semibold">Monthly</dd></div>
                </dl>
                <button disabled class="mt-4 min-h-11 w-full rounded-lg bg-paper px-4 py-2.5 text-sm font-semibold text-muted dark:bg-ink dark:text-blue-100/75">Payment unavailable</button>
            </div>
        </div>
    </section>
</x-layouts::site>

