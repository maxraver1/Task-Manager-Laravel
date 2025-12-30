<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-ultra-dark text-white antialiased scrollbar-mevolut">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 px-4 relative overflow-hidden">
            <!-- Background Gradient Effect -->
            <div class="absolute inset-0 bg-gradient-to-br from-electric-lime-500/5 via-transparent to-transparent pointer-events-none"></div>
            
            <!-- Logo/Brand -->
            <div class="mb-8 relative z-10 animate-fade-in">
                <a href="/" class="flex items-center gap-3 group">
                    <div class="w-14 h-14 rounded-xl bg-electric-lime-500 flex items-center justify-center transform group-hover:scale-110 transition-transform duration-300 shadow-lg shadow-electric-lime-500/20">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-ultra-dark" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-white">Mevolut</h1>
                        <p class="text-xs text-white/40 font-medium">Task Manager</p>
                    </div>
                </a>
            </div>

            <!-- Auth Card -->
            <div class="w-full sm:max-w-xl relative z-10 animate-slide-up">
                <div class="glass-card px-8 py-10 sm:rounded-3xl">
                    {{ $slot }}
                </div>
            </div>

            <!-- Footer -->
            <div class="mt-8 text-center relative z-10">
                <p class="text-xs text-white/30">
                    Powered by <span class="text-electric-lime-200 font-semibold">Premium Fintech Design</span>
                </p>
            </div>
        </div>
    </body>
</html>
