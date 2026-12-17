<x-layouts::site title="Confidentiality agreement">
    <section class="site-container py-12 sm:py-16" aria-labelledby="nda-heading">
        <a href="{{ route(config('features.dashboard') ? 'dashboard' : 'profile.edit') }}" class="site-text-link mb-5"><flux:icon.arrow-left class="size-4" aria-hidden="true" /> My account</a>
        <h1 id="nda-heading" class="site-heading text-4xl sm:text-5xl">Confidentiality agreement</h1>
        <p class="site-copy mt-4 max-w-2xl">A signed non-disclosure agreement is required to view restricted research.</p>

        <div class="site-panel mt-7 max-w-2xl p-6 sm:p-8">
            <div class="flex items-start gap-4">
                <span class="grid size-10 shrink-0 place-items-center rounded-lg bg-mist text-cobalt-dark dark:bg-blue-400/15 dark:text-blue-200"><flux:icon.document-text class="size-5" aria-hidden="true" /></span>
                <div>
                    <h2 class="text-lg font-semibold">Awaiting the approved agreement</h2>
                    <p id="nda-status" class="site-copy mt-1">Signing opens once the approved document is available for review.</p>
                </div>
            </div>
            <fieldset disabled aria-describedby="nda-status" class="mt-6 flex flex-col gap-5 border-t border-line pt-6 dark:border-night-line">
                <legend class="sr-only">Electronic signature</legend>
                <flux:input name="signature" label="Electronic signature" placeholder="Full legal name" disabled />
                <flux:checkbox name="agreement" label="I have read and agree to the terms of the NDA." disabled />
                <flux:button variant="primary" disabled class="self-start">Sign agreement</flux:button>
            </fieldset>
        </div>
    </section>
</x-layouts::site>

