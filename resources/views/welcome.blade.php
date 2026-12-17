<x-layouts::site
    meta-title="White House Rap | Colm Benedict: Research, Music, Wellbeing"
    description="Colm Benedict's theoretical metaphysics research, satellite gravity work for mineral exploration, music from White House Rap and guided yoga."
    :canonical="route('home')"
>
    <section class="relative isolate overflow-hidden bg-ink-deep text-white" aria-labelledby="hero-heading">
        <img src="{{ asset('media/rollercoaster-poster.webp') }}" alt="" class="absolute inset-0 -z-20 size-full object-cover object-[65%_center]" fetchpriority="high">
        <div class="site-hero-shade absolute inset-0 -z-10"></div>
        <div class="site-container relative flex min-h-[34rem] flex-col items-start justify-center gap-5 py-14 sm:min-h-[33rem] sm:py-20 lg:min-h-[35rem]">
            <p class="flex items-center gap-2.5 text-xs font-semibold tracking-[0.17em] text-blue-200 uppercase">
                <span class="h-px w-7 bg-blue-300" aria-hidden="true"></span> Research, culture &amp; community
            </p>
            <h1 id="hero-heading" class="site-heading max-w-4xl text-[clamp(2.75rem,6.5vw,5.75rem)]">Physics, gravity data, songs and ten minutes of yoga.</h1>
            <p class="max-w-xl text-base leading-7 text-blue-50/90 sm:text-lg">I am Colm Benedict. I research how existence might be built, use satellite data to study Earth’s gravity, and make music under White House Rap. There is a small wellbeing corner here too.</p>
            <div class="mt-1 flex flex-wrap gap-3">
                <a href="{{ route('topics.theoretical-metaphysics-research') }}" class="site-button">Explore the Research <flux:icon.arrow-right class="size-4" aria-hidden="true" /></a>
                <a href="{{ route('topics.music') }}" class="site-button border-white/30 bg-ink-deep/70 hover:bg-ink-deep">Listen to the Music</a>
                <a href="{{ route('topics.members-chat') }}" class="site-button border-white/30 bg-ink-deep/70 hover:bg-ink-deep">Explore the Community</a>
            </div>
        </div>
    </section>

    <section class="border-b border-line bg-paper dark:border-night-line dark:bg-ink" aria-labelledby="introduction-heading">
        <div class="site-container grid items-center gap-8 py-12 md:grid-cols-[1.5fr_1fr] lg:gap-16 lg:py-16">
            <div>
                <h2 id="introduction-heading" class="site-heading text-4xl sm:text-5xl">Welcome to White House Rap</h2>
                <p class="site-copy mt-4 max-w-2xl">White House Rap is the name of this site and my music project. I built it separately from my author website so the research, music and wellbeing sessions can develop at their own pace.</p>
                <p class="site-copy mt-3 max-w-2xl">Physicists can read about the framework, researchers can explore the gravity project, and anyone can follow the music or wellbeing sessions. This site is a first, tentative step and is still in development.</p>
                <div class="mt-5 flex flex-wrap gap-x-6 gap-y-3">
                    <a href="{{ route('about') }}" class="site-text-link">About the project <flux:icon.arrow-right class="size-4" aria-hidden="true" /></a>
                    <a href="{{ asset('media/rollercoaster.webm') }}" data-video-open class="site-text-link">
                        <flux:icon.play class="size-4" aria-hidden="true" /> Play rollercoaster video
                    </a>
                </div>
            </div>
            <x-site.crest alt="White House Rap crest" class="mx-auto w-full max-w-[20rem]" />
        </div>
    </section>

    <section id="topics" class="site-container scroll-mt-8 pt-12 pb-14 sm:pt-16 sm:pb-20" aria-labelledby="topics-heading">
        <div class="mb-7 flex flex-wrap items-end justify-between gap-x-6 gap-y-3 sm:mb-9">
            <h2 id="topics-heading" class="site-heading text-4xl sm:text-5xl">Explore the topics</h2>
            <a href="{{ route('topics.index') }}" class="site-text-link">View all topics <flux:icon.arrow-right class="size-4" aria-hidden="true" /></a>
        </div>
        <ul class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-12 lg:gap-5">
            @foreach (config('topics') as $slug => $topic)
                <x-site.topic-card :$topic :$slug :featured="$loop->index < 4" :class="$loop->index < 4 ? 'lg:col-span-3' : 'lg:col-span-4'" />
            @endforeach
        </ul>

        @if (config('features.accounts') && config('features.membership'))
            <div class="mt-10 sm:mt-14">
                <x-site.membership-callout />
            </div>
        @endif
    </section>

    <section class="border-y border-line bg-paper dark:border-night-line dark:bg-ink" aria-labelledby="collaboration-heading">
        <div class="site-container py-12 sm:py-14">
            <h2 id="collaboration-heading" class="site-heading text-4xl">For researchers and collaborators</h2>
            <p class="site-copy mt-4 max-w-2xl">I invite physicists and researchers to collaborate as I develop this work towards a PhD thesis. Some early-stage material is sensitive for economic, political and defence reasons, so technical work is reserved for approved researchers under a non-disclosure agreement.</p>
            <div class="mt-6 flex flex-wrap items-center gap-4">
                <a href="{{ route('contact') }}#nda-access" class="site-button">Request NDA Access</a>
                <a href="{{ route('contact') }}" class="site-text-link">Contact Me <flux:icon.arrow-right class="size-4" aria-hidden="true" /></a>
            </div>
        </div>
    </section>

    <section class="site-container py-12 sm:py-14" aria-labelledby="latest-notices-heading">
        <h2 id="latest-notices-heading" class="site-heading text-4xl">Latest from the Notice Board</h2>
        <p class="site-copy mt-4">No notices published yet.</p>
        <a href="{{ route('topics.notice-board') }}" class="site-text-link mt-5">View all notices <flux:icon.arrow-right class="size-4" aria-hidden="true" /></a>
    </section>

    <dialog class="site-video-dialog fixed inset-0 m-auto max-h-[90dvh] w-[min(92vw,60rem)] overflow-auto rounded-2xl bg-ink-deep p-0 text-white shadow-2xl" data-video-dialog aria-labelledby="video-heading">
        <div class="flex items-center justify-between gap-4 px-5 py-3">
            <h2 id="video-heading" class="text-lg font-semibold">Rollercoaster video</h2>
            <form method="dialog">
                <button class="grid size-10 cursor-pointer place-items-center rounded-lg border border-white/25 hover:bg-white/10" aria-label="Close video" autofocus>
                    <flux:icon.x-mark class="size-5" aria-hidden="true" />
                </button>
            </form>
        </div>
        <video class="aspect-video w-full bg-black" controls muted playsinline preload="none" poster="{{ asset('media/rollercoaster-poster.webp') }}" aria-label="Shambhala rollercoaster taking its first drop">
            <source src="{{ asset('media/rollercoaster.webm') }}" type="video/webm">
            <a href="{{ asset('media/rollercoaster.webm') }}">Open the rollercoaster video</a>
        </video>
        <p class="px-5 py-4 text-sm text-blue-100/75">Footage <a href="https://commons.wikimedia.org/wiki/File:Shambhala_first_drop.webm" class="underline">Shambhala first drop</a> by Sotti, CC0</p>
    </dialog>
</x-layouts::site>

