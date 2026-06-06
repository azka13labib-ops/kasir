<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Laravel Portal') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600,800,900&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-black antialiased bg-neublue bg-grid min-h-screen flex flex-col justify-between p-6 md:p-12 selection:bg-neuyellow selection:text-black">
        
        <!-- Header -->
        <header class="w-full max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-4 z-10">
            <a href="/" class="hover:scale-105 transition-transform duration-200">
                <div class="font-black text-3xl tracking-tight bg-neuyellow border-4 border-black px-6 py-2 shadow-brutal -rotate-2 select-none">
                    PORTAL<span class="text-neupurple">.</span>
                </div>
            </a>

            @if (Route::has('login'))
                <nav class="flex items-center gap-4">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="inline-flex items-center justify-center px-6 py-2.5 bg-neugreen border-2 border-black rounded-none font-extrabold text-sm shadow-brutal hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] active:translate-x-[4px] active:translate-y-[4px] active:shadow-[0px_0px_0px_0px_rgba(0,0,0,1)] transition-all duration-150">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-6 py-2.5 bg-neupurple border-2 border-black rounded-none font-extrabold text-sm shadow-brutal hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] active:translate-x-[4px] active:translate-y-[4px] active:shadow-[0px_0px_0px_0px_rgba(0,0,0,1)] transition-all duration-150">
                            Log in
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-6 py-2.5 bg-neugreen border-2 border-black rounded-none font-extrabold text-sm shadow-brutal hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] active:translate-x-[4px] active:translate-y-[4px] active:shadow-[0px_0px_0px_0px_rgba(0,0,0,1)] transition-all duration-150">
                                Register
                            </a>
                        @endif
                    @endauth
                </nav>
            @endif
        </header>

        <!-- Main Hero -->
        <main class="w-full max-w-4xl mx-auto my-12 flex items-center justify-center z-0">
            <div class="bg-white border-4 border-black p-8 md:p-12 shadow-brutal-lg rounded-none rotate-1 w-full max-w-2xl text-center md:text-left">
                <div class="inline-block bg-neuyellow border-2 border-black px-3 py-1 font-bold text-xs uppercase tracking-wide mb-6 -rotate-2">
                    aska gantenk banget
                </div>

                <h1 class="font-black text-4xl md:text-6xl tracking-tight uppercase leading-none mb-6">
                    aska <br class="hidden md:block" />
                    <span class="bg-neulavender px-2 border-2 border-black shadow-brutal inline-block rotate-1">ganteng</span>
                </h1>

                <p class="font-bold text-gray-700 text-sm md:text-base uppercase tracking-wider mb-8 leading-relaxed max-w-xl">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Error <span class="text-black underline decoration-neupurple decoration-4">Admin</span> and <span class="text-black underline decoration-neugreen decoration-4">User</span> roles styled in high-contrast neubrutalism.
                </p>

                <div class="flex flex-col sm:flex-row items-center justify-center md:justify-start gap-4">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-4 bg-neuyellow border-2 border-black rounded-none font-black text-lg uppercase tracking-wide shadow-brutal hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] active:translate-x-[4px] active:translate-y-[4px] active:shadow-[0px_0px_0px_0px_rgba(0,0,0,1)] transition-all duration-150">
                            Go to Dashboard →
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-4 bg-neupurple border-2 border-black rounded-none font-black text-lg uppercase tracking-wide shadow-brutal hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] active:translate-x-[4px] active:translate-y-[4px] active:shadow-[0px_0px_0px_0px_rgba(0,0,0,1)] transition-all duration-150">
                            Log In
                        </a>

                    @endauth
                </div>
            </div>
        </main>

        
    </body>
</html>
