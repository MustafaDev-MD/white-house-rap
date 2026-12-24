<x-layouts::site
    meta-title="About Colm Benedict | PhD Research | White House Rap"
    description="Colm Benedict is an author, researcher and musician developing a PhD proposal. Learn about the project and why early-stage work is protected by NDA."
    :canonical="route('about')"
>
    <header class="site-page-header">
        <div class="site-container grid items-center gap-8 py-12 sm:py-16 md:grid-cols-[1.35fr_1fr] lg:gap-16">
            <div>
                <h1 class="site-page-title text-[clamp(2.75rem,5.4vw,5.15rem)]">About the project</h1>
                <p class="mt-5 max-w-xl leading-relaxed text-muted sm:text-lg">I am Colm Benedict, an independent researcher developing a PhD proposal. White House Rap is where I share the project alongside my music.</p>
            </div>
            <x-site.crest alt="White House Rap crest" class="mx-auto w-full max-w-[14rem] sm:max-w-[17rem] lg:max-w-[19rem]" />
        </div>
    </header>

    <div class="site-container grid gap-10 py-12 sm:py-16 lg:grid-cols-[1.3fr_1fr] lg:gap-16">
        <div class="site-article">
            <section aria-labelledby="about-colm">
                <h2 id="about-colm" class="site-heading text-3xl sm:text-4xl">Who I am</h2>
                <p class="site-copy mt-4">I am a physicist, mathematician, author, musician and businessman with an interest in fashion. I have a degree in physics. My background includes time in Professor Michael Green’s research group and attending the BritGrav and GOCE satellite conferences.</p>
                <p class="site-copy mt-3">My books and wider writing live on <a href="https://authorcolmbenedict.com/" target="_blank" rel="noopener" class="font-semibold underline decoration-brass underline-offset-4 hover:text-cobalt">my author website <span class="sr-only">(opens in a new tab)</span></a>. I built this site separately so the research and music can develop at their own pace.</p>
            </section>
            <section aria-labelledby="project-purpose">
                <h2 id="project-purpose" class="site-heading text-3xl sm:text-4xl">What this site is for</h2>
                <p class="site-copy mt-4">This site introduces work I hope to develop into a PhD thesis. I invite physicists and other researchers to collaborate. It is also a place to follow my music and find out what is happening around the project.</p>
                <p class="site-copy mt-3">The site is a first, tentative expression of a larger project and is still in development.</p>
            </section>
            <section aria-labelledby="early-stage-work">
                <h2 id="early-stage-work" class="site-heading text-3xl sm:text-4xl">Why early-stage work is protected</h2>
                <p class="site-copy mt-4">I have shared ideas in academic conversations that I expected to be confidential. Those experiences led me to use my own non-disclosure agreement. Some of the work also has sensitive economic, political and defence implications.</p>
                <p class="site-copy mt-3">The public pages give an overview. Deeper derivations and technical notes are reserved for approved researchers under NDA.</p>
            </section>
            <section aria-labelledby="bigger-picture">
                <h2 id="bigger-picture" class="site-heading text-3xl sm:text-4xl">A bigger picture</h2>
                <p class="site-copy mt-4">I hope to bring physics, music, equality and happiness to the world. A long-term goal is to map the world’s major mineral, oil and gold reserves. I see this as one possible contribution towards a Type I civilisation and a fairer use of Earth’s resources.</p>
            </section>
        </div>

        <div class="grid content-start gap-6 sm:gap-8">
            <div class="grid grid-cols-2 gap-3 sm:gap-4">
                <img src="{{ asset('media/colm-benedict-portrait.jpg') }}" alt="Portrait of Colm Benedict wearing a navy jacket and red tie" width="1231" height="1600" loading="lazy" decoding="async" class="aspect-[3/4] w-full rounded-xl object-cover">
                <img src="{{ asset('media/colm-benedict-books.jpg') }}" alt="Colm Benedict seated in front of his bookshelves" width="1200" height="1600" loading="lazy" decoding="async" class="aspect-[3/4] w-full rounded-xl object-cover">
            </div>

            <aside class="site-panel border-s-4 border-s-gold p-6 sm:p-8" aria-labelledby="current-projects">
                <h2 id="current-projects" class="site-heading text-3xl">What I am working on</h2>
                <ul class="mt-4 divide-y divide-line dark:divide-night-line">
                    <li class="py-4"><a href="{{ route('topics.theoretical-metaphysics-research') }}" class="site-text-link">Theoretical metaphysics</a><p class="site-copy mt-1">A five-stage framework for how particles, gravity and time might arise from a higher-dimensional space.</p></li>
                    <li class="py-4"><a href="{{ route('topics.mineral-resources') }}" class="site-text-link">Mineral resources</a><p class="site-copy mt-1">Using satellite gravity data to identify areas worth studying for mineral exploration.</p></li>
                    <li class="py-4"><h3 class="font-semibold">Space shielding</h3><p class="site-copy mt-1">I am interested in whether further EMD research could lead to magnetic shielding to protect astronauts from cosmic rays on long missions.</p></li>
                    <li class="pt-4"><a href="{{ route('topics.music') }}" class="site-text-link">Music</a><p class="site-copy mt-1">Updates and releases under White House Rap are coming soon.</p></li>
                </ul>
            </aside>
        </div>
    </div>

    <section class="site-container pb-12 sm:pb-16" aria-labelledby="work-with-me">
        <div class="grid overflow-hidden rounded-2xl border border-gold/45 md:grid-cols-[0.72fr_1.28fr]">
            <div class="collaboration-panel flex items-center px-6 py-7 text-gold-light sm:px-9 md:py-10">
                <h2 id="work-with-me" class="site-heading text-3xl text-gold-light sm:text-4xl">Work with me</h2>
            </div>
            <div class="site-gold-section border-t px-6 py-7 sm:px-9 md:border-s md:border-t-0">
                <p class="site-copy">If you are a physicist, researcher, funder or fellow creative, I would like to hear from you.</p>
                <div class="mt-5 flex flex-wrap items-center gap-4">
                    <a href="{{ route('contact') }}" class="site-button site-button-navy">Contact Me</a>
                    <a href="{{ route('contact') }}#nda-access" class="site-text-link">Request NDA Access <flux:icon.arrow-right class="size-4" aria-hidden="true" /></a>
                </div>
            </div>
        </div>
    </section>
</x-layouts::site>
