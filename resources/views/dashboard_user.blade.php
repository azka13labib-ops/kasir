<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Dashboard</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600,800,900&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-black bg-neublue bg-grid min-h-screen flex items-center justify-center p-6">
        
        <div class="bg-white border-4 border-black p-8 shadow-brutal-lg rounded-none text-center max-w-sm w-full rotate-1">
            <h1 class="font-black text-3xl uppercase tracking-tight text-black mb-6">Dashboard</h1>
            
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full inline-flex items-center justify-center px-6 py-4 bg-red-400 border-2 border-black rounded-none font-black text-lg uppercase tracking-wider shadow-brutal hover:bg-red-500 hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] active:translate-x-[4px] active:translate-y-[4px] active:shadow-[0px_0px_0px_0px_rgba(0,0,0,1)] transition-all duration-150 cursor-pointer select-none">
                    {{ __('Log Out') }}
                </button>
            </form>
        </div>

    </body>
</html>