<x-layouts::site title="Explore topics" description="Browse the seven research, culture, and community sections of White House Rap." :canonical="route('topics.index')">
    <header class="border-b border-line bg-paper dark:border-night-line dark:bg-ink">
        <div class="site-container py-12 sm:py-16">
            <h1 class="site-heading text-[clamp(3rem,7vw,6rem)]">Explore topics</h1>
            <p class="site-copy mt-4 max-w-xl sm:text-lg">Browse the research, creative work, and community sections of White House Rap.</p>
        </div>
    </header>

    <div class="site-container py-10 sm:py-14">
        <p class="site-copy mb-6 flex items-start gap-2.5 text-sm">
            <flux:icon.lock-closed class="mt-1.5 size-4 shrink-0" aria-hidden="true" />
            <span>Technical material is reserved for approved researchers under NDA.</span>
        </p>
        <ul aria-label="Topics" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-12 lg:gap-5">
            @foreach (config('topics') as $slug => $topic)
                <x-site.topic-card :$topic :$slug :featured="true" :class="$loop->index < 4 ? 'lg:col-span-3' : 'lg:col-span-4'" />
            @endforeach
        </ul>
    </div>
</x-layouts::site>
