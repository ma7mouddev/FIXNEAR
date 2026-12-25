<!DOCTYPE html>
<html lang="en" dir="ltr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="color-scheme" content="dark">
        <link rel="icon" href="{{ asset('logo.svg') }}" type="image/svg+xml">

        <title>@yield('title', $title ?? __('fixnear.app_name'))</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="min-h-screen antialiased flex flex-col">
        <header class="sticky top-0 z-50 border-b border-line bg-surface/95 backdrop-blur">
            <div class="mx-auto max-w-[1200px] px-3 py-2.5 sm:px-4 sm:py-3">
                <x-header />
            </div>
        </header>

        <main class="mx-auto w-full max-w-[1200px] flex-1 px-3 py-6 sm:px-4 sm:py-8">
            @if (session('success'))
                <div class="mb-6">
                    <x-alert type="success">{{ session('success') }}</x-alert>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="mt-auto border-t border-line bg-surface py-4 sm:py-6">
            <div class="mx-auto max-w-[1200px] px-4 text-center text-sm text-ink-75">
                {{ __('fixnear.app_name') }} · A community-powered platform for better neighborhoods.
            </div>
        </footer>

        @livewireScripts
    </body>
</html>
