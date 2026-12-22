<x-layouts::site :title="$topic['title']" :description="$topic['summary']" :canonical="route('topics.members-chat')">
    <x-site.topic-header :$topic />

    <section class="site-container py-12 sm:py-16" aria-labelledby="chat-heading">
        <div class="grid overflow-hidden rounded-2xl border border-gold/45 md:grid-cols-[1.4fr_1fr]">
            <div class="site-gold-section px-6 py-7 sm:p-9">
                <h2 id="chat-heading" class="site-heading text-3xl sm:text-4xl">Community discussions</h2>
                <p class="site-copy mt-4 max-w-xl">Live chat is currently unavailable. Visit the Notice Board for project announcements or explore the topics that bring this community together.</p>
            </div>
            <div class="collaboration-panel flex flex-wrap items-center gap-3 p-6 sm:p-9 md:justify-end">
                <a href="{{ route('topics.notice-board') }}" class="home-action home-action-gold">Visit Notice Board <flux:icon.arrow-up-right class="size-4" aria-hidden="true" /></a>
                @if (config('features.accounts') && config('features.membership'))
                    <a href="{{ route('membership') }}" class="home-action home-action-light">View membership</a>
                @endif
            </div>
        </div>
    </section>
</x-layouts::site>

