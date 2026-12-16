<x-layouts::site :title="$topic['title']" :description="$topic['summary']" :canonical="route('topics.psychological-wellbeing')">
    <x-site.topic-header :$topic />

    <section class="site-container py-12 sm:py-16" aria-labelledby="wellbeing-heading">
        <div class="grid gap-8 md:grid-cols-[0.95fr_1.05fr] lg:gap-20">
            <div>
                <h2 id="wellbeing-heading" class="site-heading text-4xl">Make time to reflect</h2>
                <p class="site-copy mt-4">A change in routine can make it easier to overlook small things that matter to you. These prompts give you a place to pause and think about how you spend your time.</p>
            </div>
            <div class="overflow-hidden rounded-2xl border border-line bg-paper dark:border-night-line dark:bg-night-panel">
                <details class="group border-b border-line p-5 dark:border-night-line" open>
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold [&::-webkit-details-marker]:hidden">Routine <flux:icon.chevron-down class="size-4 shrink-0 group-open:rotate-180" aria-hidden="true" /></summary>
                    <p class="site-copy mt-3">Which part of a regular day gives you a chance to pause?</p>
                </details>
                <details class="group border-b border-line p-5 dark:border-night-line">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold [&::-webkit-details-marker]:hidden">Connection <flux:icon.chevron-down class="size-4 shrink-0 group-open:rotate-180" aria-hidden="true" /></summary>
                    <p class="site-copy mt-3">Who have you enjoyed spending time with recently? Is there someone you’d like to catch up with?</p>
                </details>
                <details class="group p-5">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold [&::-webkit-details-marker]:hidden">Attention <flux:icon.chevron-down class="size-4 shrink-0 group-open:rotate-180" aria-hidden="true" /></summary>
                    <p class="site-copy mt-3">When did you last get absorbed in something you enjoyed?</p>
                </details>
            </div>
        </div>
    </section>
</x-layouts::site>

