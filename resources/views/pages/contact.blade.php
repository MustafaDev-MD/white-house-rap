<x-layouts::site
    meta-title="Contact Colm Benedict | Research Collaboration"
    description="Get in touch with Colm Benedict about research collaboration, NDA access, music, wellbeing or general enquiries."
    :canonical="route('contact')"
>
    <header class="border-b border-line bg-paper dark:border-night-line dark:bg-ink">
        <div class="site-container py-12 sm:py-16">
            <h1 class="site-heading text-[clamp(2.75rem,6.5vw,5.5rem)]">Contact and collaboration</h1>
            <p class="site-copy mt-5 max-w-2xl sm:text-lg">If you are a physicist, researcher, collaborator or visitor who wants to get in touch, I would like to hear from you.</p>
            <a href="mailto:info@white-house-rap.com" class="site-text-link mt-5 break-all">info@white-house-rap.com</a>
        </div>
    </header>

    <div class="site-container grid gap-8 py-12 sm:py-16 lg:grid-cols-[1.3fr_1fr] lg:gap-16">
        <section aria-labelledby="send-a-message">
            <h2 id="send-a-message" class="site-heading text-3xl sm:text-4xl">Send a message</h2>
            <p class="site-copy mt-4">Choose a subject to open an email draft. Include your name and any background that will help me respond.</p>
            <ul class="mt-6 grid gap-3 sm:grid-cols-2">
                <li><a href="mailto:info@white-house-rap.com?subject=Research%20collaboration" class="site-panel site-text-link h-full w-full p-4">Research collaboration</a></li>
                <li id="nda-access" class="scroll-mt-6"><a href="mailto:info@white-house-rap.com?subject=NDA%20access" class="site-panel site-text-link h-full w-full p-4">NDA access</a></li>
                <li id="music" class="scroll-mt-6"><a href="mailto:info@white-house-rap.com?subject=Music" class="site-panel site-text-link h-full w-full p-4">Music</a></li>
                <li><a href="mailto:info@white-house-rap.com?subject=Wellbeing" class="site-panel site-text-link h-full w-full p-4">Wellbeing</a></li>
                <li><a href="mailto:info@white-house-rap.com?subject=General%20enquiry" class="site-panel site-text-link h-full w-full p-4">General enquiry</a></li>
                @if (config('features.accounts') && config('features.membership'))
                    <li><a href="mailto:info@white-house-rap.com?subject=Membership" class="site-panel site-text-link h-full w-full p-4">Membership</a></li>
                @endif
            </ul>
        </section>
        <aside class="site-panel h-fit p-6 sm:p-8" aria-labelledby="before-you-write">
            <h2 id="before-you-write" class="site-heading text-3xl">Before you write</h2>
            <ul class="site-copy mt-4 list-disc space-y-3 ps-5">
                <li>For research collaboration, tell me about your background and what interests you.</li>
                <li>Keep confidential material out of email. Protected exchanges happen after the NDA is signed.</li>
                @if (config('features.accounts') && config('features.membership'))
                    <li>For an account or billing question, include the email address on your account.</li>
                @endif
            </ul>
        </aside>
    </div>
</x-layouts::site>
