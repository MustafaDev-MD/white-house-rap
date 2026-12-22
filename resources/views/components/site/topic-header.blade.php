@props(['topic', 'heading' => null, 'introduction' => null])

<header class="site-page-header">
    <div class="site-container py-9 sm:py-14">
        <a href="{{ route('topics.index') }}" class="site-text-link mb-5 rounded-sm focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-cobalt"><flux:icon.arrow-left class="size-4" aria-hidden="true" /> All topics</a>
        <div class="grid items-center gap-8 md:grid-cols-[1.05fr_1fr] lg:gap-16">
            <div>
                <span class="mb-5 grid size-11 place-items-center rounded-full bg-crest-navy text-gold-light">
                    <flux:icon :name="$topic['icon']" class="size-6" aria-hidden="true" />
                </span>
                <h1 class="site-page-title text-[clamp(2.65rem,4.9vw,4.75rem)]">{{ $heading ?? $topic['title'] }}</h1>
                <p class="mt-5 max-w-lg leading-relaxed text-muted sm:text-lg">{{ $introduction ?? $topic['summary'] }}</p>
            </div>
            <img src="{{ asset('media/'.$topic['image']) }}" alt="" width="768" height="341" class="aspect-[16/9] w-full rounded-xl bg-crest-navy object-cover" fetchpriority="high">
        </div>
    </div>
</header>

