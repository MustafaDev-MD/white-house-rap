<x-layouts::site :title="$topic['title']" :description="$topic['summary']" :canonical="route('topics.notice-board')">
    <x-site.topic-header :$topic />

    <section class="site-container py-12 sm:py-16" aria-labelledby="notices-heading">
        <h2 id="notices-heading" class="site-heading text-4xl">Latest notices</h2>
        <div class="site-panel mt-6 flex max-w-3xl flex-wrap items-center gap-5 p-6 sm:p-8">
            <span class="grid size-12 place-items-center rounded-xl bg-mist text-cobalt-dark dark:bg-blue-400/15 dark:text-blue-200"><flux:icon.megaphone class="size-6" aria-hidden="true" /></span>
            <div>
                <h3 class="text-lg font-semibold">No notices published yet</h3>
                <p class="site-copy">Check here for updates about the project and new publications.</p>
            </div>
        </div>
        <a href="{{ route('topics.index') }}" class="site-text-link mt-5">Browse all topics <flux:icon.arrow-right class="size-4" aria-hidden="true" /></a>
    </section>
</x-layouts::site>

