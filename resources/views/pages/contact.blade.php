<x-layouts::site
    meta-title="Contact Colm Benedict | Research Collaboration"
    description="Get in touch with Colm Benedict about research collaboration, NDA access, music or general enquiries."
    :canonical="route('contact')"
>
    <header class="site-page-header">
        <div class="site-container grid gap-6 py-12 sm:py-16 md:grid-cols-[1.2fr_1fr] md:items-center lg:gap-12">
            <h1 class="site-page-title text-[clamp(2.75rem,5.4vw,5.15rem)]">Contact and collaboration</h1>
            <div class="site-gold-section rounded-2xl border p-6 sm:p-8">
                <p class="site-copy max-w-xl">If you are a physicist, researcher, collaborator or visitor who wants to get in touch, I would like to hear from you.</p>
                <a href="mailto:info@white-house-rap.com" class="site-button site-button-navy mt-5 max-w-full break-all">info@white-house-rap.com <flux:icon.arrow-up-right class="size-4 shrink-0" aria-hidden="true" /></a>
            </div>
        </div>
    </header>

    <div class="site-container grid gap-8 py-12 sm:py-16 lg:grid-cols-[1.3fr_1fr] lg:gap-16">
        <section aria-labelledby="send-a-message">
            <h2 id="send-a-message" class="site-heading text-3xl sm:text-4xl">Send a message</h2>
            <p class="site-copy mt-4">Choose a subject to open an email draft. Include your name and any background that will help me respond.</p>
            <ul class="mt-6 grid gap-3 sm:grid-cols-2">
                <li><a href="mailto:info@white-house-rap.com?subject=Research%20collaboration" class="contact-subject">Research collaboration <flux:icon.arrow-up-right class="size-4 shrink-0" aria-hidden="true" /></a></li>
                <li id="nda-access" class="scroll-mt-6"><a href="mailto:info@white-house-rap.com?subject=NDA%20access" class="contact-subject">NDA access <flux:icon.arrow-up-right class="size-4 shrink-0" aria-hidden="true" /></a></li>
                <li id="music" class="scroll-mt-6"><a href="mailto:info@white-house-rap.com?subject=Music" class="contact-subject">Music <flux:icon.arrow-up-right class="size-4 shrink-0" aria-hidden="true" /></a></li>
                <li><a href="mailto:info@white-house-rap.com?subject=General%20enquiry" class="contact-subject">General enquiry <flux:icon.arrow-up-right class="size-4 shrink-0" aria-hidden="true" /></a></li>
                @if (config('features.accounts') && config('features.membership'))
                    <li><a href="mailto:info@white-house-rap.com?subject=Membership" class="contact-subject">Membership <flux:icon.arrow-up-right class="size-4 shrink-0" aria-hidden="true" /></a></li>
                @endif
            </ul>
        </section>
        <aside class="h-fit overflow-hidden rounded-2xl border border-gold/45" aria-labelledby="before-you-write">
            <div class="collaboration-panel px-6 py-5 text-gold-light sm:px-8">
                <h2 id="before-you-write" class="site-heading text-3xl text-gold-light">Before you write</h2>
            </div>
            <div class="site-gold-section border-t p-6 sm:p-8">
                <ul class="site-copy list-disc space-y-3 ps-5">
                    <li>For research collaboration, tell me about your background and what interests you.</li>
                    <li>Keep confidential material out of email. Protected exchanges happen after the NDA is signed.</li>
                    @if (config('features.accounts') && config('features.membership'))
                        <li>For an account or billing question, include the email address on your account.</li>
                    @endif
                </ul>
            </div>
        </aside>
    </div>
</x-layouts::site>
