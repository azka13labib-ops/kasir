<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-['Space_Grotesk'] text-[#111111] antialiased bg-[#f5f0e8] min-h-screen flex flex-col justify-center items-center relative overflow-x-hidden p-4 select-none">
        
        <!-- Neubrutalist Doodles in Corners -->
        <!-- Top Left: Circle with dashed stroke -->
        <div class="absolute top-10 left-10 hidden lg:block select-none pointer-events-none">
            <svg class="w-16 h-16 text-[#7f77dd]" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="50" cy="50" r="40" stroke="currentColor" stroke-width="4.5" stroke-dasharray="10 8"/>
            </svg>
        </div>

        <!-- Top Right: Rotated square -->
        <div class="absolute top-12 right-12 hidden lg:block select-none pointer-events-none">
            <svg class="w-14 h-14 text-[#f6e04b] transform rotate-12" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect x="15" y="15" width="70" height="70" stroke="#111111" stroke-width="5" fill="currentColor"/>
            </svg>
        </div>

        <!-- Bottom Left: Triangle -->
        <div class="absolute bottom-12 left-12 hidden lg:block select-none pointer-events-none">
            <svg class="w-16 h-16 text-[#f6e04b] transform -rotate-12" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                <polygon points="50,15 90,85 10,85" stroke="#111111" stroke-width="5" fill="currentColor"/>
            </svg>
        </div>

        <!-- Bottom Right: Wavy line -->
        <div class="absolute bottom-16 right-16 hidden lg:block select-none pointer-events-none">
            <svg class="w-24 h-12 text-[#7f77dd]" viewBox="0 0 120 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0,20 Q15,5 30,20 T60,20 T90,20 T120,20" stroke="currentColor" stroke-width="5.5" stroke-linecap="round" fill="none"/>
            </svg>
        </div>

        <!-- Logo Badge -->
        <div class="mb-6 select-none animate-[bounce_2s_infinite]">
            <a href="/" class="inline-block transform transition-transform duration-150 active:scale-95">
                <div class="bg-[#f6e04b] border-[2.53px] border-[#111111] px-6 py-2 shadow-[4px_4px_0px_0px_#111111] -rotate-[1.5deg] hover:-translate-x-[2px] hover:-translate-y-[2px] hover:shadow-[6px_6px_0px_0px_#111111] transition-all duration-150">
                    <span class="font-extrabold text-3xl tracking-widest text-[#111111] uppercase">PORTAL<span class="text-[#7f77dd]">.</span></span>
                </div>
            </a>
        </div>

        <!-- Card Container with Stickers -->
        <div class="w-full max-w-[340px] bg-white border-[2.53px] border-[#111111] px-6 py-8 shadow-[6px_6px_0px_0px_#111111] rounded-none relative transition-all duration-150 ease-out hover:-translate-x-[3px] hover:-translate-y-[3px] hover:shadow-[9px_9px_0px_0px_#111111] select-text">
            
            <!-- Sticker Top Right -->
            <div class="absolute -top-3.5 -right-3 bg-[#f6e04b] border-[2px] border-[#111111] px-2.5 py-0.5 text-[9px] font-extrabold tracking-widest uppercase rotate-[4deg] shadow-[2px_2px_0px_0px_#111111] select-none pointer-events-none">
                KASIR POS
            </div>

            <!-- Sticker Bottom Left -->
            <div class="absolute -bottom-3.5 -left-3 bg-[#f6e04b] border-[2px] border-[#111111] px-2.5 py-0.5 text-[9px] font-extrabold tracking-widest uppercase -rotate-[4deg] shadow-[2px_2px_0px_0px_#111111] select-none pointer-events-none">
                v2.0
            </div>

            {{ $slot }}
        </div>
    </body>
</html>
