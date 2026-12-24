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

        <div class="site-container flex min-h-[inherit] flex-col justify-end gap-7 pb-6 pt-24 sm:gap-10 sm:pb-8 lg:pb-10">
            <div class="max-w-5xl">
                <div class="mb-5 h-px w-14 bg-gold sm:mb-7" aria-hidden="true"></div>
                <h1 id="hero-heading" class="home-display text-[clamp(2.65rem,6.6vw,6.25rem)]">
                    Physics, gravity data <span class="site-serif text-gold sm:block">and songs.</span>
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
                            <flux:icon.play class="home-play-icon size-4 shrink-0" aria-hidden="true" />
                            <flux:icon.pause class="home-pause-icon size-4 shrink-0" aria-hidden="true" />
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

    <section class="bg-ivory py-9 sm:py-14" aria-labelledby="introduction-heading">
        <div class="site-container">
            <div class="grid overflow-hidden rounded-2xl border border-gold/45 md:grid-cols-[0.88fr_1.12fr]">
                <div class="collaboration-panel flex items-center px-6 py-8 text-white sm:px-10 md:py-12 lg:px-12">
                    <h2 id="introduction-heading" class="home-display text-[clamp(2.5rem,4.2vw,4.25rem)]">Welcome to <span class="site-serif mt-1 block text-[clamp(2.2rem,3.4vw,3.6rem)] text-gold-light">White House Rap.</span></h2>
                </div>
                <div class="site-gold-section border-t px-6 py-7 sm:px-10 md:border-s md:border-t-0 md:py-10 lg:px-12">
                    <p class="site-copy max-w-xl">White House Rap is the name of this site and my music project. I built it separately from my author website so the research and music could develop at their own pace.</p>
                    <p class="site-copy mt-3 max-w-xl">Physicists can read about the framework, researchers can explore the gravity project, and anyone can follow the music. This site is a first, tentative step and is still in development.</p>
                    <a href="{{ route('about') }}" class="site-text-link mt-4 rounded-sm underline decoration-brass/60 underline-offset-4 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-crest-navy">About the project <flux:icon.arrow-right class="size-4" aria-hidden="true" /></a>
                </div>
            </div>
        </div>
    </section>

    <section id="topics" class="home-topics scroll-mt-5 border-y border-gold/70" aria-labelledby="topics-heading">
        <div class="site-container py-14 sm:py-20">
            <div class="mb-7 flex flex-wrap items-end justify-between gap-x-8 gap-y-3 border-b border-brass/35 pb-5 sm:mb-9">
                <h2 id="topics-heading" class="home-display text-[clamp(2.5rem,4.7vw,4.5rem)]">Explore the topics</h2>
                <a href="{{ route('topics.index') }}" class="site-text-link">View all topics <flux:icon.arrow-right class="size-4" aria-hidden="true" /></a>
            </div>

            @php
                $featuredTopics = [
                    'theoretical-metaphysics-research' => 'Read the framework',
                    'mineral-resources' => 'See the project',
                    'music' => 'Visit the music page',
                ];
            @endphp
            <ul class="grid gap-4 md:grid-cols-[1.23fr_1fr] md:grid-rows-2 lg:gap-5">
                @foreach ($featuredTopics as $slug => $linkLabel)
                    @php($topic = config('topics.'.$slug))
                    <li @class(['md:row-span-2' => $loop->first])>
                        <a href="{{ route('topics.'.$slug) }}" data-featured-topic="{{ $slug }}" @class(['group relative isolate flex h-full flex-col justify-end overflow-hidden rounded-xl bg-ink-deep p-6 text-white ring-1 ring-white/10 ring-inset focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-cobalt sm:p-8', 'min-h-[22rem] md:min-h-[38rem] lg:p-10' => $loop->first, 'min-h-[17rem] md:min-h-[18rem]' => ! $loop->first])>
                            <img src="{{ asset('media/'.$topic['image']) }}" alt="" width="768" height="341" loading="lazy" class="absolute inset-0 -z-20 size-full object-cover motion-safe:transition-transform motion-safe:duration-500 motion-safe:group-hover:scale-105">
                            <div class="home-topic-shade absolute inset-0 -z-10" aria-hidden="true"></div>
                            <h3 @class(['site-heading max-w-[17ch] text-balance', 'text-3xl sm:text-5xl' => $loop->first, 'text-3xl lg:text-4xl' => ! $loop->first])>{{ $topic['title'] }}</h3>
                            <p class="mt-3 max-w-md text-sm leading-relaxed text-white/90 sm:text-base">{{ $topic['summary'] }}</p>
                            <span class="mt-4 flex items-center justify-between gap-3 border-t border-white/25 pt-3 text-sm font-semibold text-gold group-hover:text-gold-light group-hover:underline">
                                {{ $linkLabel }} <flux:icon.arrow-up-right class="size-4 shrink-0" aria-hidden="true" />
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <div class="bg-ivory py-11 sm:py-16">
        <div class="site-container space-y-4 sm:space-y-5">
            <section class="collaboration-panel grid items-center gap-6 rounded-2xl border border-gold/35 p-6 text-white sm:p-10 lg:grid-cols-[0.95fr_1.05fr] lg:gap-14 lg:p-12" aria-labelledby="collaboration-heading">
                <h2 id="collaboration-heading" class="home-display text-[clamp(2.4rem,4vw,4.2rem)]">For researchers and <span class="site-serif text-gold">collaborators</span></h2>
                <div class="max-w-xl">
                    <p class="leading-7 text-blue-100/90 sm:text-lg">I invite physicists and researchers to collaborate as I develop this work towards a PhD thesis. Some early-stage material is sensitive for economic, political and defence reasons, so technical work is reserved for approved researchers under a non-disclosure agreement.</p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('contact') }}#nda-access" class="home-action home-action-gold">Request NDA access</a>
                        <a href="{{ route('contact') }}" class="home-action home-action-light">Contact me</a>
                    </div>
                </div>
            </section>

            <div class="grid gap-4 sm:gap-5 lg:grid-cols-[0.95fr_1.05fr]">
                <section class="site-gold-section grid gap-5 rounded-2xl border p-6 sm:grid-cols-[minmax(0,1.25fr)_minmax(0,0.75fr)] sm:gap-6 sm:p-8" aria-labelledby="author-website-heading">
                    <div class="flex flex-col items-start">
                        <h2 id="author-website-heading" class="site-heading text-3xl sm:text-4xl">Books and writing</h2>
                        <p class="site-copy mt-3 mb-5 max-w-lg">For my books and longer writing, visit my author website.</p>
                        <a href="https://authorcolmbenedict.com/" target="_blank" rel="noopener" class="site-button site-button-navy mt-auto">
                            Visit my author website <span class="sr-only">(opens in a new tab)</span> <flux:icon.arrow-up-right class="size-4 shrink-0" aria-hidden="true" />
                        </a>
                    </div>
                    <div class="relative aspect-[4/3] overflow-hidden rounded-xl sm:aspect-auto sm:min-h-44">
                        <img src="{{ asset('media/colm-benedict-cafe.jpg') }}" alt="Colm Benedict seated at an outdoor café" width="1179" height="1181" loading="lazy" decoding="async" class="absolute inset-0 size-full object-cover object-[40%_35%]">
                    </div>
                </section>

                <section class="flex flex-col rounded-2xl border border-line bg-mist p-6 text-ink-deep sm:p-9" aria-labelledby="latest-notices-heading">
                    <h2 id="latest-notices-heading" class="site-heading text-3xl text-heading-navy sm:text-4xl">Latest from the Notice Board</h2>
                    <p class="mt-3 mb-5 leading-7 text-muted">No notices published yet.</p>
                    <div class="mt-auto flex flex-wrap items-center gap-x-6 gap-y-1 border-t border-brass/30 pt-2">
                        <a href="{{ route('topics.notice-board') }}" class="site-text-link dark:text-cobalt-dark">View all notices <flux:icon.arrow-right class="size-4" aria-hidden="true" /></a>
                        <a href="{{ route('topics.members-chat') }}" class="site-text-link dark:text-cobalt-dark">Explore the community <flux:icon.arrow-right class="size-4" aria-hidden="true" /></a>
                    </div>
                </section>
            </div>
        </div>
    </div>

    @if (config('features.accounts') && config('features.membership'))
        <div class="site-container py-12">
            <x-site.membership-callout />
        </div>
    @endif
</x-layouts::site>
