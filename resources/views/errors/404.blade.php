<x-layouts::site title="Page not found">
    <section class="site-container py-16 sm:py-24">
        <h1 class="site-heading text-4xl sm:text-6xl">Page not found</h1>
        <p class="site-copy mt-4">The page you were looking for may have moved.</p>
        <a href="{{ route('topics.index') }}" class="site-button mt-6">Explore the topics <flux:icon.arrow-right class="size-4" aria-hidden="true" /></a>
    </section>
</x-layouts::site>

