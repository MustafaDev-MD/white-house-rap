<x-layouts::site
    meta-title="About Colm Benedict | PhD Research | White House Rap"
    description="Colm Benedict is an author, researcher and musician developing a PhD proposal. Learn about the project and why early-stage work is protected by NDA."
    :canonical="route('about')"
>
    <header class="border-b border-line bg-paper dark:border-night-line dark:bg-ink">
        <div class="site-container grid items-center gap-8 py-12 sm:py-16 md:grid-cols-[1.5fr_1fr] lg:gap-16">
            <div>
                <h1 class="site-heading text-[clamp(2.75rem,6.5vw,5.5rem)]">About the project</h1>
                <p class="site-copy mt-5 max-w-xl sm:text-lg">I am Colm Benedict, an independent researcher developing a PhD proposal. White House Rap is where I share the project alongside my music and short wellbeing sessions.</p>
            </div>
            <x-site.crest alt="White House Rap crest" class="mx-auto w-full max-w-[16rem]" />
        </div>
    </header>

    <div class="site-container grid gap-10 py-12 sm:py-16 lg:grid-cols-[1.3fr_1fr] lg:gap-16">
        <div class="space-y-9">
            <section aria-labelledby="about-colm">
                <h2 id="about-colm" class="site-heading text-3xl sm:text-4xl">Who I am</h2>
                <p class="site-copy mt-4">I am a physicist, mathematician, author, musician and businessman with an interest in fashion. I have a degree in physics. My background includes time in Professor Michael Green’s research group and attending the BritGrav and GOCE satellite conferences.</p>
                <p class="site-copy mt-3">My books and wider writing live on my author website. I built this site separately so the research, music and wellbeing sessions can develop at their own pace.</p>
            </section>
            <section aria-labelledby="project-purpose">
                <h2 id="project-purpose" class="site-heading text-3xl sm:text-4xl">What this site is for</h2>
                <p class="site-copy mt-4">This site introduces work I hope to develop into a PhD thesis. I invite physicists and other researchers to collaborate. It is also a place to follow my music, try a wellbeing session and find out what is happening around the project.</p>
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

        <aside class="site-panel h-fit p-6 sm:p-8" aria-labelledby="current-projects">
            <h2 id="current-projects" class="site-heading text-3xl">What I am working on</h2>
            <ul class="mt-4 divide-y divide-line dark:divide-night-line">
                <li class="py-4"><a href="{{ route('topics.theoretical-metaphysics-research') }}" class="site-text-link">Theoretical metaphysics</a><p class="site-copy mt-1">A five-stage framework for how particles, gravity and time might arise from a higher-dimensional space.</p></li>
                <li class="py-4"><a href="{{ route('topics.mineral-resources') }}" class="site-text-link">Mineral resources</a><p class="site-copy mt-1">Using satellite gravity data to identify areas worth studying for mineral exploration.</p></li>
                <li class="py-4"><h3 class="font-semibold">Space shielding</h3><p class="site-copy mt-1">I am interested in whether further EMD research could lead to magnetic shielding to protect astronauts from cosmic rays on long missions.</p></li>
                <li class="py-4"><a href="{{ route('topics.music') }}" class="site-text-link">Music</a><p class="site-copy mt-1">Updates and releases under White House Rap are coming soon.</p></li>
                <li class="pt-4"><a href="{{ route('topics.psychological-wellbeing') }}" class="site-text-link">Wellbeing</a><p class="site-copy mt-1">Short, practical routines for steadiness and balance.</p></li>
            </ul>
        </aside>
    </div>

    <section class="border-t border-line bg-paper dark:border-night-line dark:bg-ink" aria-labelledby="work-with-me">
        <div class="site-container py-10 sm:py-12">
            <h2 id="work-with-me" class="site-heading text-3xl sm:text-4xl">Work with me</h2>
            <p class="site-copy mt-4">If you are a physicist, researcher, funder or fellow creative, I would like to hear from you.</p>
            <div class="mt-5 flex flex-wrap items-center gap-4">
                <a href="{{ route('contact') }}" class="site-button">Contact Me</a>
                <a href="{{ route('contact') }}#nda-access" class="site-text-link">Request NDA Access <flux:icon.arrow-right class="size-4" aria-hidden="true" /></a>
            </div>
        </div>
    </section>
</x-layouts::site>
