<x-layouts::site :title="$topic['title']" :description="$topic['summary']" :canonical="route('topics.members-chat')">
    <x-site.topic-header :$topic />

    <section class="site-container py-12 sm:py-16" aria-labelledby="chat-heading">
        <div class="grid gap-7 rounded-2xl bg-ink-deep p-7 text-white sm:p-10 md:grid-cols-[1.4fr_1fr] md:items-center">
            <div>
                <h2 id="chat-heading" class="site-heading text-3xl sm:text-4xl">Community discussions</h2>
                <p class="mt-4 max-w-xl leading-7 text-blue-100/80">Live chat is currently unavailable. Visit the Notice Board for project announcements or explore the topics that bring this community together.</p>
            </div>
            <div class="flex flex-wrap gap-3 md:justify-end">
                <a href="{{ route('topics.notice-board') }}" class="site-button">Visit Notice Board <flux:icon.arrow-up-right class="size-4" aria-hidden="true" /></a>
                @if (config('features.accounts') && config('features.membership'))
                    <a href="{{ route('membership') }}" class="site-button border-blue-100/30 bg-white/10 hover:bg-white/20">View membership</a>
                @endif
            </div>
        </div>
    </section>
</x-layouts::site>

