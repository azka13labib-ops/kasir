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
    <body class="font-sans text-gray-900 antialiased bg-neublue bg-grid min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
        <div class="flex flex-col items-center">
            <a href="/" class="hover:scale-105 transition-transform duration-200">
                <div class="font-black text-4xl tracking-tight bg-neuyellow border-4 border-black px-6 py-2 shadow-brutal -rotate-2 select-none">
                    PORTAL<span class="text-neupurple">.</span>
                </div>
            </a>
        </div>

        <div class="w-full sm:max-w-md mt-8 px-8 py-8 bg-white border-4 border-black shadow-brutal-lg rounded-none">
            {{ $slot }}
        </div>
    </body>
</html>
