<x-layouts::site :meta-title="$topic['meta_title']" :description="$topic['meta_description']" :canonical="route('topics.psychological-wellbeing')">
    <x-site.topic-header :$topic introduction="This is the quiet corner of the site, created with our Psychological Wellbeing Practitioner. It offers short routines you can repeat and a few minutes to breathe." />

    <div class="site-container space-y-9 py-12 sm:space-y-12 sm:py-16">
        <section aria-labelledby="wellbeing-sessions">
            <h2 id="wellbeing-sessions" class="site-heading text-3xl sm:text-4xl">Sessions</h2>
            <article class="site-panel mt-5 max-w-2xl p-6">
                <h3 class="text-xl font-semibold">Family Yoga Session</h3>
                <p class="site-copy mt-3">A ten-minute session recorded by my daughter, with a relaxed, family-friendly take on the same routines.</p>
                <p class="site-copy mt-3 text-sm">The family yoga video link will be added when available.</p>
            </article>
        </section>

        <div class="grid gap-6 md:grid-cols-2">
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

        <section class="site-panel grid items-center gap-6 p-6 sm:p-8 md:grid-cols-[minmax(0,0.8fr)_minmax(0,1.2fr)] lg:gap-10" aria-labelledby="adrian-yoga">
            <a href="{{ asset('media/wellbeing-headstand.jpg') }}" target="_blank" rel="noopener" class="block aspect-[1067/1371] w-full max-w-sm justify-self-center overflow-hidden rounded-xl focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-crest-navy" aria-label="Open the full-size headstand workshop photograph in a new tab">
                <img src="{{ asset('media/wellbeing-headstand.jpg') }}" alt="A participant practising a headstand in a sunlit studio" width="1367" height="1371" loading="lazy" decoding="async" class="size-full object-cover object-[55.67%_center]">
            </a>
            <div>
                <h2 id="adrian-yoga" class="site-heading text-3xl sm:text-4xl">10 Minutes Yoga with Adrian</h2>
                <p class="site-copy mt-3">A short guided session you can try at home between tasks or at the end of the day.</p>
                <a href="https://youtu.be/jtYZDrYL634?is=Si-PADgPoE-2EgJZ" class="site-button site-button-navy mt-5" aria-label="Watch 10 Minutes Yoga with Adrian on YouTube">
                    Watch on YouTube <flux:icon.arrow-up-right class="size-4 shrink-0" aria-hidden="true" />
                </a>
            </div>
        </section>

        <section class="site-gold-section rounded-2xl border p-6 sm:p-8" aria-labelledby="wellbeing-resources">
            <h2 id="wellbeing-resources" class="site-heading text-3xl">Yoga resources</h2>
            <a href="https://www.yogainhealthcarealliance.com/" class="site-button site-button-navy mt-4">
                Yoga in Healthcare Alliance <flux:icon.arrow-up-right class="size-4 shrink-0" aria-hidden="true" />
            </a>
        </section>

        <section aria-labelledby="birthday-gallery">
            <h2 id="birthday-gallery" class="site-heading text-3xl sm:text-4xl">Last Birthday Card from My Daughter</h2>

            @php
                $birthdayPhotographs = [
                    ['wellbeing-headstand.jpg', 'My daughter at a headstand workshop', 'My daughter practising a headstand in a sunlit studio', 1367, 1371],
                    ['wellbeing-birthday-card-cover.png', 'Birthday card cover', 'A dark blue, starry birthday card cover addressed to Dad in gold lettering', 1051, 1496],
                    ['wellbeing-birthday-card-message.png', 'Handwritten birthday message', 'The inside of the birthday card with a handwritten message to Dad', 1061, 1483],
                    ['wellbeing-birthday-card-advice.png', 'Handwritten advice', 'A handwritten note with advice attributed to Dolly Parton', 1150, 1368],
                ];
            @endphp

            <ul class="mt-5 grid gap-6 sm:grid-cols-2" aria-labelledby="birthday-gallery">
                @foreach ($birthdayPhotographs as [$filename, $caption, $description, $width, $height])
                    @php($photoUrl = asset('media/'.$filename))
                    <li>
                        <figure>
                            <a href="{{ $photoUrl }}" target="_blank" rel="noopener" class="block overflow-hidden rounded-xl bg-paper focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-crest-navy" aria-label="{{ $caption }} (open full-size image in a new tab)">
                                <img src="{{ $photoUrl }}" alt="{{ $description }}" width="{{ $width }}" height="{{ $height }}" loading="lazy" decoding="async" class="block h-auto w-full sm:aspect-[5/6] sm:object-contain">
                            </a>
                            <figcaption class="mt-2 text-sm font-medium text-muted">{{ $caption }}</figcaption>
                        </figure>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>
</x-layouts::site>
