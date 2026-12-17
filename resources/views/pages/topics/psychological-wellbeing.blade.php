<x-layouts::site :meta-title="$topic['meta_title']" :description="$topic['meta_description']" :canonical="route('topics.psychological-wellbeing')">
    <x-site.topic-header :$topic introduction="This is the quiet corner of the site, created with our Psychological Wellbeing Practitioner. It offers short routines you can repeat and a few minutes to breathe." />

    <section class="site-container py-12 sm:py-16" aria-labelledby="wellbeing-sessions">
        <h2 id="wellbeing-sessions" class="site-heading text-3xl sm:text-4xl">Sessions</h2>
        <div class="mt-5 grid gap-4 md:grid-cols-2">
            <article class="site-panel p-6">
                <h3 class="text-xl font-semibold">Ten-Minute Yoga with Marie-Therese</h3>
                <p class="site-copy mt-3">A short guided session you can try at home between tasks or at the end of the day.</p>
            </article>
            <article class="site-panel p-6">
                <h3 class="text-xl font-semibold">Family Yoga Session</h3>
                <p class="site-copy mt-3">A ten-minute session recorded by my daughter, with a relaxed, family-friendly take on the same routines.</p>
            </article>
        </div>
        <p class="site-copy mt-4 text-sm">Video links will be added when available.</p>

        <div class="mt-9 grid gap-6 md:grid-cols-2">
            <section aria-labelledby="session-tips">
                <h2 id="session-tips" class="site-heading text-3xl">Getting the most from each session</h2>
                <ul class="site-copy mt-4 list-disc space-y-2 ps-5">
                    <li>Choose a quiet space where you will not be disturbed.</li>
                    <li>Wear comfortable clothing and move gently.</li>
                    <li>Stop if anything hurts or feels wrong.</li>
                    <li>Try to practise at the same time each day, even for ten minutes.</li>
                    <li>Notice your breathing and return to it when your attention wanders.</li>
                </ul>
            </section>
            <aside class="site-panel h-fit p-6" aria-labelledby="wellbeing-note">
                <h2 id="wellbeing-note" class="site-heading text-3xl">Please note</h2>
                <p class="site-copy mt-4">This page provides general wellbeing information. It does not replace medical advice or professional care. Speak to your doctor first if you have a health condition, are pregnant or are unsure whether an exercise is right for you.</p>
                <p class="site-copy mt-3">If you need support, contact a qualified health professional. For an emergency, contact your local emergency services.</p>
            </aside>
        </div>
    </section>
</x-layouts::site>
