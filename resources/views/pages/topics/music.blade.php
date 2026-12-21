<x-layouts::site :meta-title="$topic['meta_title']" :description="$topic['meta_description']" :canonical="route('topics.music')">
    <x-site.topic-header :$topic heading="Music by White House Rap" introduction="Music has always run alongside my research and writing. Updates and releases under White House Rap are coming soon." />

    <div class="site-container grid gap-5 py-12 sm:py-16 md:grid-cols-[1.18fr_1fr]">
        <section class="rounded-2xl border border-linen-line bg-linen p-6 sm:p-9 dark:border-night-line dark:bg-ink" aria-labelledby="listen">
            <span class="grid size-11 place-items-center rounded-full bg-ink-deep text-gold"><flux:icon.musical-note class="size-6" aria-hidden="true" /></span>
            <h2 id="listen" class="site-heading mt-4 text-3xl sm:text-4xl">Recordings and releases</h2>
            <p class="site-copy mt-4">Music and recordings are coming soon. I will post release news and listening links on the Notice Board.</p>
            <a href="{{ route('topics.notice-board') }}" class="site-text-link mt-5">Read the latest notices <flux:icon.arrow-right class="size-4" aria-hidden="true" /></a>
        </section>

        <section class="site-panel p-6 sm:p-9" aria-labelledby="music-enquiries">
            <span class="grid size-11 place-items-center rounded-full bg-ink-deep text-gold"><flux:icon.microphone class="size-6" aria-hidden="true" /></span>
            <h2 id="music-enquiries" class="site-heading mt-4 text-3xl sm:text-4xl">Booking, collaboration and press</h2>
            <p class="site-copy mt-4">For booking, collaboration, licensing or press enquiries, use the Music subject on the Contact page.</p>
            <a href="{{ route('contact') }}#music" class="site-text-link mt-5">Contact About Music <flux:icon.arrow-right class="size-4" aria-hidden="true" /></a>
        </section>
    </div>
</x-layouts::site>
