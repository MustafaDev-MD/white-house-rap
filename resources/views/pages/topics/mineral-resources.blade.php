<x-layouts::site :title="$topic['title']" :meta-title="$topic['meta_title']" :description="$topic['meta_description']" :canonical="route('topics.mineral-resources')">
    <x-site.topic-header :$topic introduction="I am researching Earth’s mineral resources and how satellite data and new computing methods might help guide exploration." />

    <div class="site-container grid items-start gap-8 py-12 sm:py-16 lg:grid-cols-[1.6fr_1fr] lg:gap-14">
        <div class="site-article">
            <section aria-labelledby="goce-data">
                <h2 id="goce-data" class="site-heading text-3xl sm:text-4xl">The data from GOCE</h2>
                <p class="site-copy mt-4">The European Space Agency’s Gravity field and steady-state Ocean Circulation Explorer measured Earth’s gravity from orbit. I am working with public GOCE satellite data to improve the resolution of the gravity field.</p>
                <a href="https://www.esa.int/articles/about-us/directorates/earth-observation-programmes/futureeo/goce/introducing-goce" target="_blank" rel="noopener" class="site-text-link mt-4">Read about the ESA mission <span class="sr-only">(opens in a new tab)</span> <flux:icon.arrow-up-right class="size-4" aria-hidden="true" /></a>
            </section>
            <section aria-labelledby="why-gravity">
                <h2 id="why-gravity" class="site-heading text-3xl sm:text-4xl">Why gravity helps</h2>
                <p class="site-copy mt-4">Rocks of different densities can affect Earth’s gravity field by small amounts. Variations known as gravity anomalies can point to structures below the surface. A more detailed gravity model can help identify areas worth closer geological investigation. Confirming a mineral deposit requires further evidence.</p>
            </section>
            <section aria-labelledby="mineral-work">
                <h2 id="mineral-work" class="site-heading text-3xl sm:text-4xl">What I am doing now</h2>
                <ul class="site-copy mt-5 list-disc divide-y divide-line rounded-xl border border-line bg-mist py-2 pe-5 ps-10 *:py-3 dark:divide-night-line dark:border-night-line dark:bg-ink">
                    <li>Working with currently available public GOCE satellite data.</li>
                    <li>Increasing the resolution of Earth’s gravity field.</li>
                    <li>Identifying areas of interest for mineral exploration.</li>
                </ul>
            </section>
            <section aria-labelledby="mineral-goal">
                <h2 id="mineral-goal" class="site-heading text-3xl sm:text-4xl">Looking further ahead</h2>
                <p class="site-copy mt-4">I plan to try a different analysis method on a quantum computer. My long-term research goal is a single map of the world’s major mineral resources, including oil and gold reserves. This work will take time and funding.</p>
                <p class="site-copy mt-3">If you work in geoscience, quantum computing or research funding, I would like to hear from you.</p>
                <a href="{{ route('contact') }}" class="site-text-link mt-5">Contact Me about collaboration <flux:icon.arrow-right class="size-4" aria-hidden="true" /></a>
            </section>
        </div>

        <x-site.research-access />
    </div>
</x-layouts::site>
