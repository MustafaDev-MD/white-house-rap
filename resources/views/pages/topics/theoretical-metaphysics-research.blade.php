<x-layouts::site :title="$topic['title']" :description="$topic['meta_description']" :canonical="route('topics.theoretical-metaphysics-research')">
    <x-site.topic-header :$topic introduction="This page sets out my theoretical metaphysics work in plain terms. The research is unpublished and has not been peer reviewed." />

    <div class="site-container grid items-start gap-8 py-12 sm:py-16 lg:grid-cols-[1.6fr_1fr] lg:gap-14">
        <div class="site-article">
            <section aria-labelledby="research-inspiration">
                <h2 id="research-inspiration" class="site-heading text-3xl sm:text-4xl">The inspiration behind the work</h2>
                <p class="site-copy mt-4">The question I began with was whether time in the Einsteinian sense has to be fundamental. It grew out of my early interest in general relativity and a hope of developing a new theory of gravity.</p>
            </section>

            <section aria-labelledby="five-stages">
                <h2 id="five-stages" class="site-heading text-3xl sm:text-4xl">The framework in five stages</h2>
                <ol class="site-copy mt-5 list-decimal divide-y divide-line rounded-xl border border-linen-line bg-linen py-2 pe-5 ps-11 marker:font-semibold marker:text-ink *:py-3 *:ps-1 dark:divide-night-line dark:border-night-line dark:bg-ink dark:marker:text-gold">
                    <li><strong class="text-ink dark:text-white">Configuration space.</strong> A higher-dimensional configuration space supplies the underlying mathematics.</li>
                    <li><strong class="text-ink dark:text-white">Local coincidence.</strong> At each point of existence, the proposed space coincides locally with ours, producing a five-dimensional manifold.</li>
                    <li><strong class="text-ink dark:text-white">Particle existence.</strong> In the framework, a particle emerges at each point of coincidence.</li>
                    <li><strong class="text-ink dark:text-white">Gravity.</strong> Local coincidence generates curvature in the five-dimensional manifold. The framework describes gravity as a result of that curvature.</li>
                    <li><strong class="text-ink dark:text-white">Time.</strong> Time does not need to be a fundamental parameter of the proposed framework.</li>
                </ol>
            </section>

            <section aria-labelledby="research-terms">
                <h2 id="research-terms" class="site-heading text-3xl sm:text-4xl">Terms in plain language</h2>
                <dl class="mt-4 divide-y divide-line dark:divide-night-line">
                    <div class="grid gap-1 py-3 sm:grid-cols-[10rem_1fr]"><dt class="font-semibold">Configuration space</dt><dd class="site-copy">A mathematical space in which each point represents a possible state of a system.</dd></div>
                    <div class="grid gap-1 py-3 sm:grid-cols-[10rem_1fr]"><dt class="font-semibold">Manifold</dt><dd class="site-copy">A space that looks flat very close up even when its overall shape is curved or complex.</dd></div>
                    <div class="grid gap-1 py-3 sm:grid-cols-[10rem_1fr]"><dt class="font-semibold">Local coincidence</dt><dd class="site-copy">A point where the higher-dimensional structure meets the space we experience.</dd></div>
                    <div class="grid gap-1 py-3 sm:grid-cols-[10rem_1fr]"><dt class="font-semibold">Curvature</dt><dd class="site-copy">The bending of a space. In general relativity, gravity is described through the curvature of spacetime.</dd></div>
                </dl>
            </section>

            <section aria-labelledby="m-theory">
                <h2 id="m-theory" class="site-heading text-3xl sm:text-4xl">How this relates to M-Theory</h2>
                <p class="site-copy mt-4">I am exploring how the framework relates to M-Theory. It is still an open question, and I would like to examine it with other physicists.</p>
                <a href="{{ route('contact') }}" class="site-text-link mt-5">Contact Me about collaboration <flux:icon.arrow-right class="size-4" aria-hidden="true" /></a>
            </section>
        </div>

        <x-site.research-access />
    </div>
</x-layouts::site>
