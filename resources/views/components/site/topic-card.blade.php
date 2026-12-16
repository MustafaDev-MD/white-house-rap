@props(['topic', 'slug', 'featured' => false])

<li {{ $attributes }}>
    <a href="{{ route('topics.'.$slug) }}" class="site-panel group flex h-full flex-col overflow-hidden transition-colors hover:border-cobalt/65 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-cobalt">
        @if ($featured)
            <div class="relative aspect-[2/1] overflow-hidden bg-ink">
                <img src="{{ asset('media/'.$topic['image']) }}" alt="" width="768" height="341" loading="lazy" class="size-full object-cover motion-safe:duration-300 motion-safe:group-hover:scale-[1.04]">
                @if ($topic['protected'])
                    <span class="absolute top-3 left-3 inline-flex items-center gap-1.5 rounded-md border border-white/20 bg-ink-deep/90 px-2 py-1.5 text-[0.7rem] leading-none font-semibold text-white">
                        <flux:icon.lock-closed class="size-3" aria-hidden="true" /> Restricted research
                    </span>
                @endif
            </div>
        @endif
        <div @class(['flex flex-1 flex-col p-5', 'sm:flex-row sm:items-center sm:gap-4' => ! $featured])>
            @unless ($featured)
                <span class="mb-3 grid size-10 shrink-0 place-items-center rounded-lg bg-mist text-cobalt-dark sm:mb-0 dark:bg-blue-400/15 dark:text-blue-200">
                    <flux:icon :name="$topic['icon']" class="size-5" aria-hidden="true" />
                </span>
            @endunless
            <div class="flex-1">
                <h3 class="text-[1.14rem] leading-[1.14] font-semibold tracking-[-0.035em]">{{ $topic['title'] }}</h3>
                <p class="mt-2 text-sm leading-[1.55] text-muted dark:text-blue-100/75">{{ $topic['summary'] }}</p>
            </div>
            <span @class(['grid size-8 shrink-0 place-items-center rounded-full border border-line text-cobalt-dark transition-colors group-hover:border-cobalt group-hover:bg-cobalt group-hover:text-white dark:border-night-line dark:text-blue-200', 'mt-3.5 self-end' => $featured, 'mt-3 self-end sm:mt-0 sm:self-center' => ! $featured])>
                <flux:icon.arrow-up-right class="size-3.5" aria-hidden="true" />
            </span>
        </div>
    </a>
</li>

