<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-paper text-ink antialiased dark:bg-ink-deep dark:text-white">
        <div class="grid min-h-svh lg:grid-cols-[1fr_1fr]">
            <aside class="relative isolate hidden min-h-svh flex-col justify-between overflow-hidden bg-ink-deep p-12 text-white lg:flex xl:p-16">
                <img src="{{ asset('media/rollercoaster-poster.webp') }}" alt="" class="absolute inset-0 -z-20 size-full object-cover object-[62%_center]">
                <div class="absolute inset-0 -z-10 bg-linear-to-t from-ink-deep via-ink-deep/30 to-ink-deep/65"></div>
                <x-site.wordmark :href="route('home')" />
                <a href="{{ route('home') }}#topics" class="inline-flex w-fit items-center gap-2 rounded-md text-sm font-semibold hover:underline"><flux:icon.arrow-left class="size-4" aria-hidden="true" /> Explore White House Rap</a>
            </aside>

            <main class="flex min-h-svh flex-col items-center justify-center gap-7 px-5 py-10 sm:px-10">
                <x-site.wordmark :href="route('home')" class="lg:hidden" />
                <div class="site-panel w-full max-w-lg p-6 shadow-sm sm:p-10">
                    {{ $slot }}
                </div>
            </main>
        </div>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>

