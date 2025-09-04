<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>{{ config('app.name', 'MyApp') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net" />
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-gradient-to-b from-gray-900 to-black text-gray-100 font-sans antialiased">

    <x-banner />

    <div class="min-h-screen flex flex-col">
        @livewire('navigation-menu')

        @if (isset($header))
            <header class="bg-gray-800 shadow text-white sticky top-0 z-50">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endif

        <main class="flex-grow px-4 py-8">
            <div class="max-w-7xl mx-auto">
                {{ $slot }}
            </div>
        </main>

        <footer class="bg-gray-800 text-center text-sm py-4 text-gray-400">
            &copy; {{ date('Y') }} {{ config('app.name') }} — All rights reserved.
        </footer>
    </div>

    @stack('modals')
    @livewireScripts
</body>
</html>
