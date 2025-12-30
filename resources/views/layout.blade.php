<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mevolut Task Manager</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
</head>
<body class="bg-ultra-dark min-h-screen text-white antialiased scrollbar-mevolut">

    <!-- Fixed Sidebar Navigation -->
    <aside class="fixed left-0 top-0 h-screen w-64 bg-ultra-dark-card border-r border-charcoal z-50 hidden lg:flex flex-col">
        <!-- Logo/Brand -->
        <div class="p-6 border-b border-charcoal">
            <a href="{{ route('tasks.index') }}" class="flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-xl bg-electric-lime-500 flex items-center justify-center transform group-hover:scale-110 transition-transform duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-ultra-dark" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-lg font-bold text-white">Mevolut</h1>
                    <p class="text-xs text-white/40 font-medium">Task Manager</p>
                </div>
            </a>
        </div>

        <!-- Navigation Links -->
        <nav class="flex-1 p-4 space-y-2">
            <a href="{{ route('tasks.index') }}" class="{{ request()->routeIs('tasks.index') ? 'nav-link-active' : 'nav-link' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                <span>All Tasks</span>
            </a>

            <a href="{{ route('tasks.create') }}" class="{{ request()->routeIs('tasks.create') ? 'nav-link-active' : 'nav-link' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                <span>New Task</span>
            </a>

            <div class="pt-4 mt-4 border-t border-charcoal">
                <p class="px-4 text-xs font-bold text-white/30 uppercase tracking-wider mb-2">Filters</p>
                <a href="{{ route('tasks.index', ['filter' => 'pending']) }}" class="nav-link">
                    <div class="w-2 h-2 rounded-full bg-amber-400"></div>
                    <span>Pending</span>
                </a>
                <a href="{{ route('tasks.index', ['filter' => 'completed']) }}" class="nav-link">
                    <div class="w-2 h-2 rounded-full bg-emerald-400"></div>
                    <span>Completed</span>
                </a>
            </div>
        </nav>

        <!-- User Profile Section -->
        @auth
        <div class="p-4 border-t border-charcoal">
            <div class="glass-card p-4 rounded-xl">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 rounded-full bg-electric-lime-500/20 flex items-center justify-center border-2 border-electric-lime-500">
                        <span class="text-sm font-bold text-electric-lime-200">{{ substr(Auth::user()->name, 0, 1) }}</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-bold text-white truncate">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-white/40">Premium User</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-charcoal/50 text-white/70 hover:text-white hover:bg-charcoal transition-all text-sm font-medium">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        Logout
                    </button>
                </form>
            </div>
        </div>
        @endauth
    </aside>

    <!-- Mobile Header -->
    <header class="lg:hidden fixed top-0 left-0 right-0 bg-ultra-dark-card/95 backdrop-blur-xl border-b border-charcoal z-40 px-4 py-3">
        <div class="flex items-center justify-between">
            <a href="{{ route('tasks.index') }}" class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-electric-lime-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-ultra-dark" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                    </svg>
                </div>
                <span class="text-lg font-bold">Mevolut</span>
            </a>
            <a href="{{ route('tasks.create') }}" class="btn-ghost">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
            </a>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="lg:ml-64 min-h-screen">
        <div class="container mx-auto px-4 lg:px-8 py-6 lg:py-8 max-w-6xl mt-16 lg:mt-0">
            <!-- Success Message -->
            @if(session('success'))
                <div class="glass-card p-4 mb-8 animate-slide-up border-l-4 border-electric-lime-500">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-electric-lime-500/20 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-electric-lime-200" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <p class="font-semibold text-white">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            <!-- Page Content -->
            @yield('content')

            <!-- Footer -->
            <footer class="mt-16 pt-8 border-t border-charcoal text-center">
                <p class="text-sm text-white/30">
                    &copy; {{ date('Y') }} Mevolut Task Manager. Powered by <span class="text-electric-lime-200 font-semibold">Premium Fintech Design</span>
                </p>
            </footer>
        </div>
    </main>

</body>
</html>
