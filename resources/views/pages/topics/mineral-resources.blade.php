<x-layouts::site :title="$topic['title']" :description="$topic['summary']" :canonical="route('topics.mineral-resources')">
    <x-site.topic-header :$topic />

    <div class="site-container grid gap-8 py-12 sm:py-16 lg:grid-cols-[1.35fr_1fr] lg:gap-16">
        <article>
            <h2 class="site-heading text-4xl">From the ground up</h2>
            <p class="site-copy mt-4">Minerals are part of the objects we use, the infrastructure we rely on, and the landscapes we live in. Understanding where a material comes from helps explain why some uses are practical and what it takes to bring it into circulation.</p>
            <div class="mt-7 grid gap-4 sm:grid-cols-2">
                <section class="rounded-xl border border-line bg-paper p-5 dark:border-night-line dark:bg-night-panel">
                    <h3 class="font-semibold">Formation and properties</h3>
                    <p class="site-copy mt-2 text-sm">How geological conditions shape a mineral’s composition and structure.</p>
                </section>
                <section class="rounded-xl border border-line bg-paper p-5 dark:border-night-line dark:bg-night-panel">
                    <h3 class="font-semibold">Use and sourcing</h3>
                    <p class="site-copy mt-2 text-sm">How a material’s properties, availability, and processing affect where it’s used.</p>
                </section>
            </div>
        </article>
        <x-site.research-access />
    </div>
</x-layouts::site>

