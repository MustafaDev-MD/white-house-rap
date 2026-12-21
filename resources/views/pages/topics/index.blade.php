<x-layouts::site title="Explore topics" description="Browse the research, music and community sections of White House Rap." :canonical="route('topics.index')">
    <header class="site-masthead">
        <div class="site-container py-14 sm:py-20">
            <h1 class="site-masthead-title text-[clamp(3rem,7vw,6rem)]">Explore topics</h1>
            <p class="mt-5 max-w-xl leading-relaxed text-blue-100/85 sm:text-lg">Browse the research, creative work, and community sections of White House Rap.</p>
        </div>
    </header>

    <div class="site-container py-10 sm:py-14">
        <p class="site-copy mb-7 flex w-fit items-start gap-2.5 rounded-lg border border-linen-line bg-linen px-4 py-2 text-sm dark:border-night-line dark:bg-ink">
            <flux:icon.lock-closed class="mt-1.5 size-4 shrink-0" aria-hidden="true" />
            <span>Technical material is reserved for approved researchers under NDA.</span>
        </p>
        <ul aria-label="Topics" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 lg:gap-5">
            @foreach (config('topics') as $slug => $topic)
                <x-site.topic-card :$topic :$slug :featured="$loop->index < 3" />
            @endforeach
        </ul>
    </div>
</x-layouts::site>
