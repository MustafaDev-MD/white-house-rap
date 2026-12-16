<x-layouts::site
    description="Explore Colm McAlinden’s proposed PhD research and the seven research, culture, and community topics of White House Rap."
    :canonical="route('home')"
>
    <section class="relative isolate overflow-hidden bg-ink-deep text-white" aria-labelledby="hero-heading">
        <img src="{{ asset('media/rollercoaster-poster.webp') }}" alt="" class="absolute inset-0 -z-20 size-full object-cover object-[65%_center]" fetchpriority="high">
        <div class="site-hero-shade absolute inset-0 -z-10"></div>
        <div class="site-container relative flex min-h-[34rem] flex-col items-start justify-center gap-5 py-14 sm:min-h-[33rem] sm:py-20 lg:min-h-[35rem]">
            <p class="flex items-center gap-2.5 text-xs font-semibold tracking-[0.17em] text-blue-200 uppercase">
                <span class="h-px w-7 bg-blue-300" aria-hidden="true"></span> Research, culture &amp; community
            </p>
            <h1 id="hero-heading" class="site-heading max-w-[40rem] text-[clamp(3.65rem,7.1vw,6.375rem)]">Ideas worth<br>exploring.</h1>
            <p class="max-w-[26rem] text-base leading-7 text-blue-50/85 sm:text-lg">Follow Colm McAlinden’s developing research proposal and explore the creative work and community around it.</p>
            <a href="#topics" class="site-button mt-1 min-h-12 px-5">Explore the topics <flux:icon.arrow-down class="size-4" aria-hidden="true" /></a>
            <a href="{{ asset('media/rollercoaster.webm') }}" data-video-open class="mt-4 flex w-fit items-center gap-3 rounded-full border border-white/30 bg-ink-deep/65 py-1.5 ps-1.5 pe-4 text-sm font-semibold hover:bg-ink-deep focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white sm:absolute sm:right-8 sm:bottom-8 lg:right-12">
                <span class="grid size-8 place-items-center rounded-full bg-white text-ink-deep"><flux:icon.play variant="solid" class="ms-0.5 size-4" aria-hidden="true" /></span>
                Play rollercoaster video
            </a>
        </div>
    </section>

    <section class="border-b border-line bg-paper dark:border-night-line dark:bg-ink" aria-labelledby="introduction-heading">
        <div class="site-container grid items-center gap-8 py-12 md:grid-cols-[1.5fr_1fr] lg:gap-16 lg:py-16">
            <div>
                <h2 id="introduction-heading" class="site-heading text-4xl sm:text-5xl">From proposal to thesis</h2>
                <p class="site-copy mt-4 max-w-2xl">White House Rap is a research website for people interested in Colm McAlinden’s PhD proposal. The project develops his earlier research into a prospective thesis and invites physicists who are interested in collaborating.</p>
                <p class="site-copy mt-3 max-w-2xl">The proposal explores mapping the world’s major mineral resources and asks whether magnetic shielding could help protect astronauts on long missions.</p>
                <a href="{{ route('topics.theoretical-metaphysics-research') }}" class="site-text-link mt-4">Theoretical Metaphysics Research <flux:icon.arrow-right class="size-4 shrink-0" aria-hidden="true" /></a>
            </div>
            <x-site.crest alt="White House Rap crest" class="mx-auto w-full max-w-[20rem]" />
        </div>
    </section>

    <section id="topics" class="site-container scroll-mt-8 pt-12 pb-14 sm:pt-16 sm:pb-20" aria-labelledby="topics-heading">
        <div class="mb-7 flex flex-wrap items-end justify-between gap-x-6 gap-y-3 sm:mb-9">
            <h2 id="topics-heading" class="site-heading text-4xl sm:text-5xl">Explore the topics</h2>
            <p class="site-copy flex items-center gap-2.5 text-sm"><flux:icon.lock-closed class="size-4" aria-hidden="true" /> Research access requires membership and a signed NDA.</p>
        </div>
        <ul class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-12 lg:gap-5">
            @foreach (config('topics') as $slug => $topic)
                <x-site.topic-card :$topic :$slug :featured="$loop->index < 4" :class="$loop->index < 4 ? 'lg:col-span-3' : 'lg:col-span-4'" />
            @endforeach
        </ul>

        <div class="mt-10 sm:mt-14">
            <x-site.membership-callout />
        </div>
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

