<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8" />

        <meta name="application-name" content="{{ config('app.name') }}" />
        <meta name="csrf-token" content="{{ csrf_token() }}" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <title>{{ config('app.name', 'Kevin\'s Portfolio') }}</title>

        <!-- Favicon -->
        <link rel="icon" href="{{ asset('images/logo-icon.svg') }}" type="image/svg+xml" />
        <link rel="icon" href="{{ asset('images/logo.ico') }}" sizes="any" />
        <link rel="apple-touch-icon" href="{{ asset('images/logo-180.png') }}" />

        {{-- Fonts --}}
        <link rel="preconnect" href="https://fonts.bunny.net" />
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        {{-- Fonts: Audiowide (headings), Exo 2 (text), Geist Mono (subtext and buttons), Space Mono (bridge) --}}
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <link href="https://fonts.googleapis.com/css2?family=Audiowide&family=Exo+2:wght@400;500;600;700&family=Geist+Mono:wght@400;500;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet" />

        {{-- Styles --}}
        @filamentStyles
        @livewireStyles
        @vite('resources/css/app.css')

        @stack('styles')
        @stack('scripts')
    </head>

    <body x-data="window.darkModeSwitcher()" x-init="init" x-bind:class="{ 'dark': switchOn }" class="font-text antialiased">
        <div class="min-h-screen bg-gray-100 dark:bg-gray-900">
            {{-- Page Navigation --}}
            @if (isset($nav_menu))
                <div class="h-8 bg-gray-100 dark:bg-gray-600">&nbsp;</div>

                {{-- Publishes its own height as --site-header-h, for parts that must fit below it
                     (the full-screen homepage hero, the sticky section anchor nav). --}}
                <nav
                    id="site-header"
                    x-data
                    x-init="
                        const publishHeight = () => document.documentElement.style.setProperty('--site-header-h', $el.offsetHeight + 'px');
                        publishHeight();
                        new ResizeObserver(publishHeight).observe($el);
                    "
                    class="bg-gray-100 dark:bg-gray-600 top-0 sticky z-99"
                >{{ $nav_menu }}</nav>
            @endif

            {{-- Page Heading --}}
            @if (isset($header))
                <header class="bg-gray-300 shadow dark:bg-gray-500">
                    <div class="px-4 py-6 mx-auto max-w-7xl sm:px-6 lg:px-8">{{ $header }}</div>
                </header>
            @endif

            {{-- Page Content --}}
            <main>{{ $slot }}</main>

            @if (isset($footer))
                <footer class="mt-8 sm:mt-16">{{ $footer }}</footer>
            @endif
        </div>

        {{-- Cyberpunk CRT scanline overlay (site-wide, non-interactive) --}}
        <x-scanline-overlay />

        {{-- Scripts --}}
        @filamentScripts
        @livewireScripts
        @vite('resources/js/app.js')

        @stack('modals')
        <x-toaster-hub />
    </body>
</html>
