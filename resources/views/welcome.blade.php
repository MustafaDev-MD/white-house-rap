<x-layouts::site
    meta-title="White House Rap | Colm Benedict: Research and Music"
    description="Explore Colm Benedict’s theoretical metaphysics research, satellite gravity work for mineral exploration, and music from White House Rap."
    :canonical="route('home')"
>
    <section class="home-hero relative isolate overflow-hidden bg-ink-deep text-white" aria-labelledby="hero-heading">
        <video
            id="hero-video"
            class="pointer-events-none absolute inset-0 -z-20 size-full object-cover object-[59%_center] sm:object-center"
            data-hero-video="{{ asset('media/rollercoaster-hero.mp4') }}"
            poster="{{ asset('media/rollercoaster-hero-poster.webp') }}"
            preload="none"
            muted
            loop
            playsinline
            aria-hidden="true"
        ></video>
        <div class="home-hero-shade pointer-events-none absolute inset-0 -z-10" aria-hidden="true"></div>

        <div class="site-container flex min-h-[inherit] flex-col justify-end gap-7 pb-5 pt-24 sm:gap-10 sm:pb-8 lg:pb-10">
            <div class="max-w-5xl">
                <h1 id="hero-heading" class="home-display text-[clamp(3rem,7.4vw,7.25rem)]">
                    Physics, gravity data<br class="hidden sm:block"> <span class="text-gold">and songs.</span>
                </h1>
                <p class="mt-5 max-w-lg text-base leading-relaxed text-white/90 sm:text-lg">I’m Colm Benedict. I research how existence might be built, use satellite data to study Earth’s gravity, and make music under White House Rap.</p>
                <div class="mt-7 flex flex-wrap gap-3">
                    <a href="{{ route('topics.theoretical-metaphysics-research') }}" class="home-action home-action-gold">Explore the research <flux:icon.arrow-right class="size-4" aria-hidden="true" /></a>
                    <a href="{{ route('topics.music') }}" class="home-action home-action-light">Explore the music</a>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-x-5 gap-y-3 border-t border-white/25 pt-4">
                <a href="#topics" class="inline-flex min-h-10 items-center gap-2.5 rounded-sm text-sm font-semibold text-white hover:text-gold focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white">
                    View topics <flux:icon.arrow-down class="size-4" aria-hidden="true" />
                </a>
                <div data-hero-video-controls hidden role="group" aria-label="Rollercoaster video controls">
                    <div class="flex flex-wrap gap-2">
                        <button type="button" data-hero-playback aria-controls="hero-video" class="home-video-control">
                            <span data-control-label>Play video</span>
                        </button>
                        <button type="button" data-hero-sound aria-controls="hero-video" class="home-video-control">
                            <flux:icon.speaker-wave class="size-4 shrink-0" aria-hidden="true" />
                            <span data-control-label>Turn sound on</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="border-b border-line bg-[#f8f6f0] dark:border-night-line dark:bg-ink" aria-labelledby="introduction-heading">
        <div class="site-container grid gap-6 py-14 sm:py-20 md:grid-cols-[1fr_1.1fr] md:items-start lg:gap-20">
            <h2 id="introduction-heading" class="home-display text-[clamp(2.75rem,5.4vw,5.1rem)]">Welcome to<br class="hidden lg:block"> White House Rap.</h2>
            <div class="max-w-xl">
                <p class="site-copy">White House Rap is the name of this site and my music project. I built it separately from my author website so the research and music could develop at their own pace.</p>
                <p class="site-copy mt-3">Physicists can read about the framework, researchers can explore the gravity project, and anyone can follow the music. This site is a first, tentative step and is still in development.</p>
                <a href="{{ route('about') }}" class="site-text-link mt-4">About the project <flux:icon.arrow-right class="size-4" aria-hidden="true" /></a>
            </div>
        </div>
    </section>

    <section id="topics" class="scroll-mt-5 bg-white dark:bg-ink-deep" aria-labelledby="topics-heading">
        <div class="site-container py-14 sm:py-20">
            <div class="mb-7 flex flex-wrap items-end justify-between gap-x-8 gap-y-4 sm:mb-9">
                <h2 id="topics-heading" class="home-display text-[clamp(2.65rem,5.1vw,4.75rem)]">Explore the topics</h2>
                <a href="{{ route('topics.index') }}" class="site-text-link">View all topics <flux:icon.arrow-right class="size-4" aria-hidden="true" /></a>
            </div>

            @php
                $featuredTopics = [
                    'theoretical-metaphysics-research' => 'Read the framework',
                    'mineral-resources' => 'See the project',
                    'music' => 'Visit the music page',
                ];
            @endphp
            <ul class="grid gap-4 md:grid-cols-3 lg:gap-6">
                @foreach ($featuredTopics as $slug => $linkLabel)
                    @php($topic = config('topics.'.$slug))
                    <li>
                        <a href="{{ route('topics.'.$slug) }}" class="group flex h-full flex-col overflow-hidden rounded-xl border border-line bg-paper focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-cobalt dark:border-night-line dark:bg-night-panel">
                            <div class="aspect-[16/10] overflow-hidden bg-ink">
                                <img src="{{ asset('media/'.$topic['image']) }}" alt="" width="768" height="341" loading="lazy" class="size-full object-cover motion-safe:transition-transform motion-safe:duration-500 motion-safe:group-hover:scale-105">
                            </div>
                            <div class="flex flex-1 flex-col p-5 sm:p-6">
                                <h3 class="site-heading text-[1.75rem] leading-[1.08]">{{ $topic['title'] }}</h3>
                                <p class="site-copy mt-3">{{ $topic['summary'] }}</p>
                                <span class="mt-auto inline-flex items-center gap-2 pt-5 text-sm font-semibold text-cobalt-dark group-hover:underline dark:text-blue-200">
                                    {{ $linkLabel }} <flux:icon.arrow-up-right class="size-4" aria-hidden="true" />
                                </span>
                            </div>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <section class="bg-ink-deep text-white" aria-labelledby="collaboration-heading">
        <div class="site-container grid gap-6 py-14 sm:py-20 md:grid-cols-[1fr_1.1fr] lg:gap-20">
            <h2 id="collaboration-heading" class="home-display text-[clamp(2.65rem,5vw,4.75rem)]">For researchers and <span class="text-gold">collaborators</span></h2>
            <div class="max-w-xl">
                <p class="leading-7 text-blue-100/85 sm:text-lg">I invite physicists and researchers to collaborate as I develop this work towards a PhD thesis. Some early-stage material is sensitive for economic, political and defence reasons, so technical work is reserved for approved researchers under a non-disclosure agreement.</p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('contact') }}#nda-access" class="home-action home-action-gold">Request NDA access</a>
                    <a href="{{ route('contact') }}" class="home-action home-action-light">Contact me</a>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-[#f8f6f0] dark:bg-ink" aria-labelledby="latest-notices-heading">
        <div class="site-container grid gap-7 py-14 sm:py-16 md:grid-cols-2 md:items-center">
            <div>
                <h2 id="latest-notices-heading" class="site-heading text-3xl sm:text-4xl">Latest from the Notice Board</h2>
                <p class="site-copy mt-3">No notices published yet.</p>
            </div>
            <div class="flex flex-wrap items-center gap-x-6 gap-y-2 md:justify-end">
                <a href="{{ route('topics.notice-board') }}" class="site-text-link">View all notices <flux:icon.arrow-right class="size-4" aria-hidden="true" /></a>
                <a href="{{ route('topics.members-chat') }}" class="site-text-link">Explore the community <flux:icon.arrow-right class="size-4" aria-hidden="true" /></a>
            </div>
        </div>
    </section>

    @if (config('features.accounts') && config('features.membership'))
        <div class="site-container py-12">
            <x-site.membership-callout />
        </div>
    @endif
</x-layouts::site>
