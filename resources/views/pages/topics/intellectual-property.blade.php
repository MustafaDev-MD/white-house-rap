<x-layouts::site :title="$topic['title']" :description="$topic['summary']" :canonical="route('topics.intellectual-property')">
    <x-site.topic-header :$topic />

    <section class="site-container py-12 sm:py-16" aria-labelledby="ip-heading">
        <div class="grid gap-8 lg:grid-cols-[0.8fr_1.2fr] lg:gap-16">
            <div>
                <h2 id="ip-heading" class="site-heading text-4xl">Working with original material</h2>
                <p class="site-copy mt-4">Original work often passes through many hands before it’s published. Keeping track of who made it, what came from elsewhere, and what permissions apply makes it easier to share responsibly.</p>
            </div>
            <dl class="site-gold-section divide-y divide-brass/25 rounded-2xl border px-6 sm:px-8">
                <div class="py-5">
                    <dt class="text-lg font-semibold">Authorship</dt>
                    <dd class="site-copy mt-1">Record who created the work and the contributions that shaped it.</dd>
                </div>
                <div class="py-5">
                    <dt class="text-lg font-semibold">Attribution</dt>
                    <dd class="site-copy mt-1">Keep source details alongside material that draws on someone else’s work.</dd>
                </div>
                <div class="py-5">
                    <dt class="text-lg font-semibold">Permission</dt>
                    <dd class="site-copy mt-1">Check the terms attached to a work before you reproduce or adapt it.</dd>
                </div>
            </dl>
        </div>
        <a href="{{ route('topics.theoretical-metaphysics-research') }}" class="site-text-link mt-7">Explore the research overview <flux:icon.arrow-right class="size-4" aria-hidden="true" /></a>
    </section>
</x-layouts::site>

