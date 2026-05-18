<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gradient-to-br from-slate-100 via-blue-50 to-indigo-100">
            <div class="flex flex-col items-center">
                <a href="/" class="flex items-center gap-3">
                    <x-application-logo class="w-14 h-14 fill-current text-indigo-600" />
                    <span class="text-2xl font-semibold text-slate-800 tracking-tight">{{ config('app.name') }}</span>
                </a>
                <p class="mt-2 text-sm text-slate-500">Sign in to manage your laboratory operations</p>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-8 bg-white shadow-lg overflow-hidden sm:rounded-xl border border-slate-200">
                {{ $slot }}
            </div>

            <p class="mt-6 text-xs text-slate-400">&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
        </div>
    </body>
</html>
