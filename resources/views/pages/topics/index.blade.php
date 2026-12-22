<x-layouts::site title="Explore topics" description="Browse the research, music and community sections of White House Rap." :canonical="route('topics.index')">
    <header class="site-page-header">
        <div class="site-container grid items-center gap-7 py-12 sm:py-16 md:grid-cols-[1.4fr_1fr] lg:gap-12">
            <div>
                <h1 class="site-page-title text-[clamp(2.75rem,5.4vw,5.15rem)]">Explore topics</h1>
                <p class="mt-5 max-w-xl leading-relaxed text-muted sm:text-lg">Browse the research, creative work, and community sections of White House Rap.</p>
            </div>
            <div class="site-gold-section flex items-start gap-4 rounded-2xl border p-5 sm:p-6">
                <span class="grid size-10 shrink-0 place-items-center rounded-full bg-crest-navy text-gold-light"><flux:icon.lock-closed class="size-5" aria-hidden="true" /></span>
                <p class="site-copy">Technical material is reserved for approved researchers under NDA.</p>
            </div>
        </div>
    </header>

    <div class="site-container py-10 sm:py-14">
        <ul aria-label="Topics" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 lg:gap-5">
            @foreach (config('topics') as $slug => $topic)
                <x-site.topic-card :$topic :$slug :featured="$loop->index < 3" />
            @endforeach
        </ul>
    </div>
</x-layouts::site>
