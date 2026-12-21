@props(['topic', 'heading' => null, 'introduction' => null])

<header class="site-masthead">
    <div class="site-container py-9 sm:py-14">
        <a href="{{ route('topics.index') }}" class="mb-6 inline-flex min-h-10 items-center gap-2 rounded-sm text-sm font-semibold text-gold hover:underline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-gold"><flux:icon.arrow-left class="size-4" aria-hidden="true" /> All topics</a>
        <div class="grid items-center gap-8 md:grid-cols-[1.05fr_1fr] lg:gap-16">
            <div>
                <span class="mb-5 grid size-11 place-items-center rounded-full border border-gold/30 bg-white/5 text-gold">
                    <flux:icon :name="$topic['icon']" class="size-6" aria-hidden="true" />
                </span>
                <h1 class="site-masthead-title text-[clamp(2.6rem,5.1vw,5.1rem)]">{{ $heading ?? $topic['title'] }}</h1>
                <p class="mt-5 max-w-lg leading-relaxed text-blue-100/85 sm:text-lg">{{ $introduction ?? $topic['summary'] }}</p>
            </div>
            <div class="overflow-hidden rounded-xl border border-gold/25 bg-ink shadow-xl shadow-black/20">
                <img src="{{ asset('media/'.$topic['image']) }}" alt="" width="768" height="341" class="aspect-[16/9] w-full object-cover" fetchpriority="high">
            </div>
        </div>
    </div>
</header>

