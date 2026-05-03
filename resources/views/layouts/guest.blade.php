<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'LOBIKO') }} — {{ config('lobiko.slogan', 'Votre assistant médical') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gradient-to-br from-sky-50 via-white to-indigo-50">

            <!-- Logo & Brand -->
            <div class="mb-6">
                <a href="/" class="flex flex-col items-center space-y-2">
                    <img src="{{ asset('images/logo-lobiko.jpeg') }}" alt="LOBIKO"
                         class="h-16 w-16 rounded-2xl object-cover shadow-lg">
                    <div class="text-center">
                        <span class="block text-2xl font-bold text-sky-600">LOBIKO</span>
                        <span class="block text-sm text-gray-500">{{ config('lobiko.slogan') }}</span>
                    </div>
                </a>
            </div>

            <!-- Card -->
            <div class="w-full sm:max-w-md px-6 py-8 bg-white shadow-xl overflow-hidden sm:rounded-2xl border border-gray-100">
                {{ $slot }}
            </div>

            <!-- Footer -->
            <p class="mt-6 text-xs text-gray-400">
                &copy; {{ date('Y') }} LOBIKO — {{ config('lobiko.country', 'Congo Brazzaville') }}
            </p>
        </div>
    </body>
</html>
