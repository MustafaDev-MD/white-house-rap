<x-layouts::site :meta-title="$topic['meta_title']" :description="$topic['meta_description']" :canonical="route('topics.psychological-wellbeing')">
    <x-site.topic-header :$topic introduction="This is the quiet corner of the site, created with our Psychological Wellbeing Practitioner. It offers short routines you can repeat and a few minutes to breathe." />

    @php
        $headstandPhoto = 'wellbeing-headstand-workshop.jpg';
        $birthdayPhotographs = [
            [$headstandPhoto, 'My daughter at a headstand workshop', 'My daughter practising a headstand in a sunlit studio'],
            ['wellbeing-birthday-card-cover.jpg', 'Birthday card cover', 'A dark blue, starry birthday card cover addressed to Dad in gold lettering'],
            ['wellbeing-birthday-card-message.jpg', 'Handwritten birthday message', 'The inside of the birthday card with a handwritten message to Dad'],
            ['wellbeing-birthday-card-advice.jpg', 'Handwritten advice', 'A handwritten note with advice attributed to Dolly Parton'],
        ];
    @endphp

    <div class="site-container grid gap-10 py-12 sm:gap-14 sm:py-16">
        <section class="site-panel grid items-start gap-4 border-s-4 border-s-gold px-5 py-6 sm:grid-cols-[minmax(0,0.7fr)_minmax(0,1.3fr)] sm:gap-8 sm:px-8 sm:py-8 lg:px-10" aria-labelledby="wellbeing-sessions">
            <h2 id="wellbeing-sessions" class="site-heading text-3xl sm:text-4xl">Sessions</h2>
            <div class="sm:border-s sm:border-line sm:ps-8">
                <h3 class="site-heading text-2xl sm:text-3xl">Family Yoga Session</h3>
                <p class="site-copy mt-3 max-w-xl">A ten-minute session recorded by my daughter, with a relaxed, family-friendly take on the same routines.</p>
                <a href="https://youtu.be/lxuTCHJSers?is=3alIP_7DOl8vwRgT" target="_blank" rel="noopener" class="site-button site-button-navy mt-4">
                    <flux:icon.play class="size-4 shrink-0" aria-hidden="true" /> Watch Family Yoga <span class="sr-only">(opens in a new tab)</span> <flux:icon.arrow-up-right class="size-4 shrink-0" aria-hidden="true" />
                </a>
            </div>
        </section>

        <div class="grid gap-4 md:grid-cols-2 lg:gap-6">
            <section class="rounded-2xl bg-mist p-5 sm:p-8" aria-labelledby="session-tips">
                <h2 id="session-tips" class="site-heading text-2xl sm:text-3xl">Getting the most from each session</h2>
                <ul class="site-copy mt-4 list-disc space-y-2 ps-5 marker:text-brass">
                    <li>Choose a quiet space where you will not be disturbed.</li>
                    <li>Wear comfortable clothing and move gently.</li>
                    <li>Stop if anything hurts or feels wrong.</li>
                    <li>Try to practise at the same time each day, even for ten minutes.</li>
                    <li>Notice your breathing and return to it when your attention wanders.</li>
                </ul>
            </section>
            <aside class="site-gold-section rounded-2xl border p-5 sm:p-8" aria-labelledby="wellbeing-note">
                <h2 id="wellbeing-note" class="site-heading text-2xl sm:text-3xl">Please note</h2>
                <p class="site-copy mt-4">This page provides general wellbeing information. It does not replace medical advice or professional care. Speak to your doctor first if you have a health condition, are pregnant or are unsure whether an exercise is right for you.</p>
                <p class="site-copy mt-3">If you need support, contact a qualified health professional. For an emergency, contact your local emergency services.</p>
            </aside>
        </div>

        <section class="collaboration-panel grid items-center gap-6 rounded-2xl p-5 text-white sm:p-8 md:grid-cols-[minmax(0,0.85fr)_minmax(0,1.15fr)] lg:gap-14 lg:p-10" aria-labelledby="adrian-yoga">
            <figure class="mx-auto w-full max-w-[22rem]">
                <a href="{{ asset('media/'.$headstandPhoto) }}" target="_blank" rel="noopener" class="block overflow-hidden rounded-xl focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-gold" aria-label="Open the full-size headstand workshop photograph in a new tab">
                    <img src="{{ asset('media/'.$headstandPhoto) }}" alt="A participant practising a headstand in a sunlit studio" width="1081" height="1368" loading="lazy" decoding="async" class="block h-auto w-full">
                </a>
                <figcaption class="mt-2 text-sm text-white/85">Headstand workshop</figcaption>
            </figure>
            <div class="max-w-lg md:py-5">
                <h2 id="adrian-yoga" class="site-heading text-3xl text-gold-light sm:text-5xl">10 Minutes Yoga with Adrian</h2>
                <p class="mt-4 leading-7 text-white/90">A short guided session you can try at home between tasks or at the end of the day.</p>
                <a href="https://youtu.be/jtYZDrYL634?is=Si-PADgPoE-2EgJZ" target="_blank" rel="noopener" class="home-action home-action-gold mt-6" aria-label="Watch 10 Minutes Yoga with Adrian on YouTube (opens in a new tab)">
                    <flux:icon.play class="size-4 shrink-0" aria-hidden="true" /> Watch on YouTube <flux:icon.arrow-up-right class="size-4 shrink-0" aria-hidden="true" />
                </a>
            </div>
        </section>

        <section class="site-gold-section flex flex-wrap items-center justify-between gap-4 rounded-2xl border p-5 sm:px-8 sm:py-6" aria-labelledby="wellbeing-resources">
            <h2 id="wellbeing-resources" class="site-heading text-2xl sm:text-3xl">Yoga resources</h2>
            <a href="https://www.yogainhealthcarealliance.com/" target="_blank" rel="noopener" class="site-button site-button-navy max-w-full text-start">
                Yoga in Healthcare Alliance <span class="sr-only">(opens in a new tab)</span> <flux:icon.arrow-up-right class="size-4 shrink-0" aria-hidden="true" />
            </a>
        </section>

        <section class="rounded-2xl bg-mist p-4 sm:p-7 lg:p-10" aria-labelledby="birthday-gallery">
            <div class="grid gap-2 border-b border-brass/30 pb-5 sm:pb-6">
                <h2 id="birthday-gallery" class="site-heading text-3xl sm:text-4xl">Last Birthday Card from My Daughter</h2>
                <p class="text-sm leading-6 text-muted">Select a photo to view it at full size.</p>
            </div>

            <ul class="mt-5 grid grid-cols-1 gap-4 sm:mt-6 sm:grid-cols-2 lg:gap-6" aria-labelledby="birthday-gallery">
                @foreach ($birthdayPhotographs as [$filename, $caption, $description])
                    @php($photoUrl = asset('media/'.$filename))
                    <li>
                        <a href="{{ $photoUrl }}" target="_blank" rel="noopener" class="group block h-full overflow-hidden rounded-xl bg-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-crest-navy" aria-label="{{ $caption }} (open full-size image in a new tab)">
                            <figure class="flex h-full flex-col">
                                <img src="{{ $photoUrl }}" alt="{{ $description }}" width="1081" height="1368" loading="lazy" decoding="async" class="block h-auto w-full">
                                <figcaption class="flex min-h-14 flex-1 items-center justify-between gap-3 px-4 py-3 text-sm leading-6 font-semibold text-ink">
                                    <span>{{ $caption }}</span>
                                    <span class="grid size-8 shrink-0 place-items-center rounded-full bg-crest-navy text-gold-light group-hover:bg-blue-panel">
                                        <flux:icon.arrow-up-right class="size-4" aria-hidden="true" />
                                    </span>
                                </figcaption>
                            </figure>
                        </a>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>
</x-layouts::site>
