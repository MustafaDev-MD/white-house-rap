@props(['title' => null, 'metaTitle' => null, 'description' => null, 'canonical' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="flex min-h-screen flex-col bg-white text-ink antialiased dark:bg-ink-deep dark:text-white">
        <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-3 focus:left-3 focus:z-50 focus:rounded-lg focus:bg-white focus:p-3 focus:text-cobalt">Skip to content</a>

        <header class="relative z-10 border-b border-line bg-white dark:border-night-line dark:bg-ink-deep">
            <div class="site-container flex min-h-[4.625rem] items-center justify-between gap-5">
                <x-site.wordmark :href="route('home')" />

                <nav aria-label="Main navigation" class="hidden items-center gap-5 text-[0.925rem] font-medium text-muted md:flex lg:gap-8 dark:text-blue-100/75">
                    <a href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif class="py-2 hover:text-cobalt aria-[current=page]:font-semibold aria-[current=page]:text-cobalt-dark dark:hover:text-white dark:aria-[current=page]:text-white">Home</a>
                    <a href="{{ route('about') }}" @if (request()->routeIs('about')) aria-current="page" @endif class="py-2 hover:text-cobalt aria-[current=page]:font-semibold aria-[current=page]:text-cobalt-dark dark:hover:text-white dark:aria-[current=page]:text-white">About</a>
                    <a href="{{ route('topics.index') }}" @if (request()->routeIs('topics.index')) aria-current="page" @endif @class(['py-2 hover:text-cobalt dark:hover:text-white', 'font-semibold text-cobalt-dark dark:text-white' => request()->routeIs('topics.*')])>Explore topics</a>
                    <a href="{{ route('contact') }}" @if (request()->routeIs('contact')) aria-current="page" @endif class="py-2 hover:text-cobalt aria-[current=page]:font-semibold aria-[current=page]:text-cobalt-dark dark:hover:text-white dark:aria-[current=page]:text-white">Contact</a>
                    @if (config('features.accounts') && config('features.membership'))
                        <a href="{{ route('membership') }}" @if (request()->routeIs('membership')) aria-current="page" @endif class="py-2 hover:text-cobalt aria-[current=page]:font-semibold aria-[current=page]:text-cobalt-dark dark:hover:text-white dark:aria-[current=page]:text-white">Membership</a>
                    @endif
                </nav>

                @if (config('features.accounts'))
                    <div class="hidden items-center gap-5 md:flex">
                        @auth
                            <a href="{{ route(config('features.dashboard') ? 'dashboard' : 'profile.edit') }}" class="site-button">My account <flux:icon.arrow-up-right class="size-4" aria-hidden="true" /></a>
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-semibold hover:text-cobalt dark:hover:text-blue-200">Log in</a>
                            <a href="{{ route('register') }}" class="site-button">Create account <flux:icon.arrow-up-right class="size-4" aria-hidden="true" /></a>
                        @endauth
                    </div>
                @endif

                <details class="group md:hidden" data-site-menu>
                    <summary class="flex size-11 cursor-pointer list-none items-center justify-center rounded-lg border border-line text-ink [&::-webkit-details-marker]:hidden dark:border-night-line dark:text-white">
                        <span class="sr-only">Main navigation</span>
                        <flux:icon.bars-3 class="size-5 group-open:hidden" aria-hidden="true" />
                        <flux:icon.x-mark class="hidden size-5 group-open:block" aria-hidden="true" />
                    </summary>
                    <nav aria-label="Mobile navigation" class="absolute inset-x-0 top-full flex flex-col gap-1 border-y border-line bg-white px-5 py-3 shadow-md dark:border-night-line dark:bg-ink-deep">
                        <a href="{{ route('home') }}" class="rounded-md px-3 py-3 font-medium hover:bg-mist dark:hover:bg-night-panel">Home</a>
                        <a href="{{ route('about') }}" @if (request()->routeIs('about')) aria-current="page" @endif class="rounded-md px-3 py-3 font-medium hover:bg-mist dark:hover:bg-night-panel">About</a>
                        <a href="{{ route('topics.index') }}" @if (request()->routeIs('topics.index')) aria-current="page" @endif class="rounded-md px-3 py-3 font-medium hover:bg-mist dark:hover:bg-night-panel">Explore topics</a>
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

        <footer class="bg-ink-deep text-white">
            <div class="site-container">
                <div class="grid gap-9 py-12 sm:grid-cols-[1.05fr_2fr] sm:py-14">
                    <div>
                        <x-site.wordmark :href="route('home')" />
                        <p class="mt-4 max-w-58 text-sm leading-6 text-blue-100/75">An independent home for research, culture, and conversation.</p>
                    </div>
                    <nav aria-label="Footer navigation" class="grid gap-3 text-sm font-medium text-blue-100/85 sm:grid-cols-2 sm:gap-x-7 sm:gap-y-4">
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

