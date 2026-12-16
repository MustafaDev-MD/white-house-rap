<x-layouts::site :title="$topic['title']" :description="$topic['summary']" :canonical="route('topics.music')">
    <x-site.topic-header :$topic />

    <section class="site-container py-12 sm:py-16" aria-labelledby="music-heading">
        <h2 id="music-heading" class="site-heading text-4xl">The craft behind the sound</h2>
        <div class="mt-7 grid gap-4 md:grid-cols-3">
            <article class="site-panel p-6">
                <flux:icon.musical-note class="mb-4 size-6 text-cobalt dark:text-blue-200" aria-hidden="true" />
                <h3 class="text-xl font-semibold">Writing</h3>
                <p class="site-copy mt-2">A beat, phrase, or melody can give a piece its starting point. The arrangement decides how that idea returns and changes.</p>
            </article>
            <article class="site-panel p-6">
                <flux:icon.microphone class="mb-4 size-6 text-cobalt dark:text-blue-200" aria-hidden="true" />
                <h3 class="text-xl font-semibold">Recording</h3>
                <p class="site-copy mt-2">A performance can change character with the placement of a microphone, the room it’s recorded in, or the space left between sounds.</p>
            </article>
            <article class="site-panel p-6">
                <flux:icon.speaker-wave class="mb-4 size-6 text-cobalt dark:text-blue-200" aria-hidden="true" />
                <h3 class="text-xl font-semibold">Listening</h3>
                <p class="site-copy mt-2">Listen again for a single detail such as the bass line or the way the voice enters. Familiar music can open up on a second pass.</p>
            </article>
        </div>
        <a href="{{ route('topics.notice-board') }}" class="site-text-link mt-6">Check for publication updates <flux:icon.arrow-right class="size-4" aria-hidden="true" /></a>
    </section>
</x-layouts::site>

