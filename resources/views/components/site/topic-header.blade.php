@props(['topic', 'heading' => null, 'introduction' => null])

<header class="border-b border-line bg-paper dark:border-night-line dark:bg-ink">
    <div class="site-container py-8 sm:py-12">
        <a href="{{ route('topics.index') }}" class="site-text-link mb-5"><flux:icon.arrow-left class="size-4" aria-hidden="true" /> All topics</a>
        <div class="grid items-center gap-8 md:grid-cols-[1.03fr_1fr] lg:gap-16">
            <div>
                <span class="mb-5 grid size-11 place-items-center rounded-xl bg-mist text-cobalt-dark dark:bg-blue-400/15 dark:text-blue-200">
                    <flux:icon :name="$topic['icon']" class="size-6" aria-hidden="true" />
                </span>
                <h1 class="site-heading text-[clamp(2.6rem,5.1vw,4.8rem)]">{{ $heading ?? $topic['title'] }}</h1>
                <p class="site-copy mt-4 max-w-lg sm:text-lg">{{ $introduction ?? $topic['summary'] }}</p>
            </div>
            <img src="{{ asset('media/'.$topic['image']) }}" alt="" width="768" height="341" class="aspect-[2/1] w-full rounded-2xl bg-ink object-cover" fetchpriority="high">
        </div>
    </div>
</header>

