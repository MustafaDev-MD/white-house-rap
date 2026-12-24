@props(['title' => null, 'metaTitle' => null, 'description' => null, 'canonical' => null])
@php($isHome = request()->routeIs('home'))

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head', ['useSystemAppearance' => $isHome])
    </head>
    <body @class(['public-site flex min-h-screen flex-col text-ink antialiased', 'bg-paper dark:bg-ink-deep dark:text-white' => $isHome, 'bg-ivory' => ! $isHome])>
        <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-3 focus:left-3 focus:z-50 focus:rounded-lg focus:bg-white focus:p-3 focus:text-cobalt">Skip to content</a>

        <header class="relative z-10 border-b border-gold/25 bg-crest-navy text-white">
            <div class="site-container flex min-h-20 items-center justify-between gap-3 sm:gap-5">
                <x-site.wordmark :href="route('home')" />

                <nav aria-label="Main navigation" class="public-nav hidden items-center gap-5 text-sm font-medium text-white/85 md:flex lg:gap-8">
                    <a href="{{ route('home') }}" @if ($isHome) aria-current="page" @endif class="site-nav-link">Home</a>
                    <a href="{{ route('about') }}" @if (request()->routeIs('about')) aria-current="page" @endif class="site-nav-link">About</a>
                    <a href="{{ route('topics.index') }}" @if (request()->routeIs('topics.index')) aria-current="page" @endif class="site-nav-link">Explore topics</a>
                    <a href="{{ route('topics.music') }}" @if (request()->routeIs('topics.music')) aria-current="page" @endif class="site-nav-link">Music</a>
                    <a href="{{ route('contact') }}" @if (request()->routeIs('contact')) aria-current="page" @endif class="inline-flex min-h-10 items-center gap-2.5 rounded-full border border-gold/60 px-4 font-semibold text-gold transition-colors hover:bg-gold hover:text-ink-deep focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-gold aria-[current=page]:border-gold">Contact <flux:icon.arrow-up-right class="size-3.5" aria-hidden="true" /></a>
                    @if (config('features.accounts') && config('features.membership'))
                        <a href="{{ route('membership') }}" @if (request()->routeIs('membership')) aria-current="page" @endif class="site-nav-link">Membership</a>
                    @endif
                </nav>

                @if (config('features.accounts'))
                    <div class="hidden items-center gap-5 md:flex">
                        @auth
                            <a href="{{ route(config('features.dashboard') ? 'dashboard' : 'profile.edit') }}" class="site-button">My account <flux:icon.arrow-up-right class="size-4" aria-hidden="true" /></a>
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-semibold hover:text-gold">Log in</a>
                            <a href="{{ route('register') }}" class="site-button">Create account <flux:icon.arrow-up-right class="size-4" aria-hidden="true" /></a>
                        @endauth
                    </div>
                @endif

                <details class="group shrink-0 md:hidden" data-site-menu>
                    <summary class="flex size-11 cursor-pointer list-none items-center justify-center rounded-full border border-white/35 text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-gold [&::-webkit-details-marker]:hidden">
                        <span class="sr-only">Main navigation</span>
                        <flux:icon.bars-3 class="size-5 group-open:hidden" aria-hidden="true" />
                        <flux:icon.x-mark class="hidden size-5 group-open:block" aria-hidden="true" />
                    </summary>
                    <nav aria-label="Mobile navigation" class="absolute inset-x-0 top-full flex flex-col gap-1 border-y border-line bg-white px-5 py-3 text-ink shadow-md dark:border-night-line dark:bg-ink-deep dark:text-white">
                        <a href="{{ route('home') }}" class="rounded-md px-3 py-3 font-medium hover:bg-mist dark:hover:bg-night-panel">Home</a>
                        <a href="{{ route('about') }}" @if (request()->routeIs('about')) aria-current="page" @endif class="rounded-md px-3 py-3 font-medium hover:bg-mist dark:hover:bg-night-panel">About</a>
                        <a href="{{ route('topics.index') }}" @if (request()->routeIs('topics.index')) aria-current="page" @endif class="rounded-md px-3 py-3 font-medium hover:bg-mist dark:hover:bg-night-panel">Explore topics</a>
                        <a href="{{ route('topics.music') }}" @if (request()->routeIs('topics.music')) aria-current="page" @endif class="rounded-md px-3 py-3 font-medium hover:bg-mist dark:hover:bg-night-panel">Music</a>
                        <a href="{{ route('contact') }}" @if (request()->routeIs('contact')) aria-current="page" @endif class="rounded-md px-3 py-3 font-medium hover:bg-mist dark:hover:bg-night-panel">Contact</a>
                        @if (config('features.accounts') && config('features.membership'))
                            <a href="{{ route('membership') }}" class="rounded-md px-3 py-3 font-medium hover:bg-mist dark:hover:bg-night-panel">Membership</a>
                        @endif
                        @if (config('features.accounts'))
                            @auth
                                <a href="{{ route(config('features.dashboard') ? 'dashboard' : 'profile.edit') }}" class="site-button mt-2 self-start">My account</a>
                            @else
                                <a href="{{ route('login') }}" class="rounded-md px-3 py-3 font-medium hover:bg-mist dark:hover:bg-night-panel">Log in</a>
                                <a href="{{ route('register') }}" class="site-button mt-2 self-start">Create account</a>
                            @endauth
                        @endif
                    </nav>
                </details>
            </div>
        </header>

        <main id="main-content" class="flex-1">
            {{ $slot }}
        </main>

        <footer class="border-t border-gold/25 bg-crest-navy text-white">
            <div class="site-container">
                <div class="grid gap-9 py-12 sm:py-14 md:grid-cols-[minmax(17rem,1fr)_minmax(0,1.6fr)]">
                    <div>
                        <x-site.wordmark :href="route('home')" />
                        <p class="mt-4 max-w-58 text-sm leading-6 text-blue-100/75">An independent home for research, culture, and conversation.</p>
                    </div>
                    <nav aria-label="Footer navigation" class="grid gap-3 border-t border-white/15 pt-5 text-sm font-medium text-blue-100/85 sm:grid-cols-2 sm:gap-x-7 sm:gap-y-4 md:border-s md:border-t-0 md:ps-8 md:pt-0">
                        @foreach (config('topics') as $slug => $topic)
                            <a href="{{ route('topics.'.$slug) }}" class="hover:text-white hover:underline">{{ $topic['title'] }}</a>
                        @endforeach
                        <a href="{{ route('about') }}" class="hover:text-white hover:underline">About</a>
                        <a href="{{ route('contact') }}" class="hover:text-white hover:underline">Contact</a>
                        @if (config('features.accounts') && config('features.membership'))
                            <a href="{{ route('membership') }}" class="hover:text-white hover:underline">Membership</a>
                        @endif
                    </nav>
                </div>
                <div class="border-t border-white/15 py-5 text-xs text-blue-100/65">&copy; {{ now()->year }} White House Rap</div>
            </div>
        </footer>
    </body>
</html>

