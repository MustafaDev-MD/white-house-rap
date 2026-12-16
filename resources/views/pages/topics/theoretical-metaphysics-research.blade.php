<x-layouts::site :title="$topic['title']" :description="$topic['summary']" :canonical="route('topics.theoretical-metaphysics-research')">
    <x-site.topic-header :$topic />

    <div class="site-container grid gap-8 py-12 sm:py-16 lg:grid-cols-[1.35fr_1fr] lg:gap-16">
        <article>
            <h2 class="site-heading text-4xl">Questions about reality</h2>
            <p class="site-copy mt-4 max-w-xl">Metaphysics examines the assumptions underneath questions that usually seem straightforward. What does it mean for something to exist? What makes an object the same object as it changes? How should we think about time, possibility, and causation?</p>
            <dl class="mt-7 divide-y divide-line border-y border-line dark:divide-night-line dark:border-night-line">
                <div class="grid gap-1 py-4 sm:grid-cols-[10rem_1fr] sm:gap-3">
                    <dt class="font-semibold">Existence</dt>
                    <dd class="text-sm leading-6 text-muted dark:text-blue-100/75">What kinds of things exist and what they have in common.</dd>
                </div>
                <div class="grid gap-1 py-4 sm:grid-cols-[10rem_1fr] sm:gap-3">
                    <dt class="font-semibold">Identity</dt>
                    <dd class="text-sm leading-6 text-muted dark:text-blue-100/75">How people and things persist through change.</dd>
                </div>
                <div class="grid gap-1 py-4 sm:grid-cols-[10rem_1fr] sm:gap-3">
                    <dt class="font-semibold">Possibility</dt>
                    <dd class="text-sm leading-6 text-muted dark:text-blue-100/75">How what could have happened relates to what happened.</dd>
                </div>
            </dl>
        </article>
        <x-site.research-access />
    </div>
</x-layouts::site>

