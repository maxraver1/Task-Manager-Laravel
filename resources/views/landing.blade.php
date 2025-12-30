<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mevolut Task Manager</title>
    <meta name="description" content="Task management with the Eisenhower Matrix built in">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-ultra-dark text-white font-inter antialiased">
    
    <!-- Sidebar -->
    <aside class="fixed left-0 top-0 h-screen w-64 bg-ultra-dark-card/80 backdrop-blur-glass border-r border-charcoal p-6 flex flex-col z-50">
        <!-- Logo -->
        <div class="mb-12">
            <div class="flex items-center gap-3 mb-2">
                <div class="w-10 h-10 bg-gradient-to-br from-electric-lime-500 to-electric-lime-200 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-ultra-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <div>
                    <div class="text-lg font-bold">Mevolut</div>
                    <div class="text-xs text-white/40">Task Manager</div>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 space-y-2">
            <a href="#features" class="nav-link">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
                Features
            </a>
            <a href="#matrix" class="nav-link">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                Eisenhower Matrix
            </a>
        </nav>

        <!-- Auth Buttons -->
        <div class="space-y-3 pt-6 border-t border-charcoal">
            <a href="{{ route('login') }}" class="block text-center px-4 py-2.5 rounded-xl text-white/60 hover:text-white hover:bg-charcoal/30 transition-all font-medium">
                Login
            </a>
            <a href="{{ route('register') }}" class="btn-primary block text-center">
                Get Started
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="ml-64 min-h-screen">
        
        <!-- Hero Section -->
        <section class="px-12 py-20">
            <div class="max-w-5xl">
                <div class="mb-6">
                    <span class="inline-flex items-center gap-2 px-4 py-2 bg-electric-lime-500/10 border border-electric-lime-500/20 rounded-full text-sm font-bold text-electric-lime-200">
                        <span class="w-2 h-2 bg-electric-lime-500 rounded-full animate-pulse"></span>
                        Eisenhower Matrix Built In
                    </span>
                </div>
                
                <h1 class="text-6xl font-bold mb-6 leading-tight">
                    Stop Managing Tasks.<br/>
                    Start <span class="text-electric-lime-500">Prioritizing</span> Them.
                </h1>
                
                <p class="text-xl text-white/60 mb-12 max-w-2xl leading-relaxed">
                    Most to-do apps treat everything equally. Mevolut doesn't. Built on the Eisenhower Matrix, it helps you focus on what's actually urgent and important.
                </p>

                <div class="flex items-center gap-4 mb-16">
                    <a href="{{ route('register') }}" class="btn-primary">
                        Start Free
                    </a>
                    <a href="{{ route('login') }}" class="btn-secondary">
                        Login
                    </a>
                </div>

                <!-- Preview Cards -->
                <div class="space-y-4">
                    <div class="glass-card p-6 group hover:border-charcoal-light transition-all">
                        <div class="flex items-start gap-4">
                            <div class="w-6 h-6 rounded-lg border-2 border-charcoal bg-ultra-dark-card mt-1"></div>
                            <div class="flex-1">
                                <h3 class="text-lg font-bold mb-2">Prepare for meeting with headquarters</h3>
                                <div class="flex gap-2">
                                    <span class="priority-do-first">
                                        <span>🔥</span>
                                        <span>Do First</span>
                                    </span>
                                    <span class="status-pill-pending">
                                        <span class="status-dot bg-amber-400"></span>
                                        Pending
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="glass-card p-6 group hover:border-charcoal-light transition-all">
                        <div class="flex items-start gap-4">
                            <div class="w-6 h-6 rounded-lg border-2 border-charcoal bg-ultra-dark-card mt-1"></div>
                            <div class="flex-1">
                                <h3 class="text-lg font-bold mb-2">Fix the PDR</h3>
                                <div class="flex gap-2">
                                    <span class="priority-schedule">
                                        <span>📅</span>
                                        <span>Schedule</span>
                                    </span>
                                    <span class="status-pill-pending">
                                        <span class="status-dot bg-amber-400"></span>
                                        Pending
                                    </span>
                                    <div class="flex items-center gap-1.5 text-xs font-semibold text-white/40">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd" />
                                        </svg>
                                        <span>Jan 02, 2025 • 01:04 PM</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="glass-card p-6 group hover:border-charcoal-light transition-all opacity-60">
                        <div class="flex items-start gap-4">
                            <div class="w-6 h-6 rounded-lg border-2 border-electric-lime-500 bg-electric-lime-500 mt-1 flex items-center justify-center">
                                <svg class="w-4 h-4 text-ultra-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-lg font-bold mb-2 line-through opacity-40">Work on the dev brief for the circle project</h3>
                                <div class="flex gap-2">
                                    <span class="priority-delegate">
                                        <span>⚡</span>
                                        <span>Delegate</span>
                                    </span>
                                    <span class="status-pill-completed">
                                        <span class="status-dot bg-emerald-400"></span>
                                        Completed
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Eisenhower Matrix Section -->
        <section id="matrix" class="px-12 py-20 bg-ultra-dark-card/30">
            <div class="max-w-5xl">
                <h2 class="text-4xl font-bold mb-4">The Eisenhower Matrix</h2>
                <p class="text-white/60 mb-12 text-lg">
                    Four quadrants. One simple question: Is it urgent? Is it important?
                </p>

                <div class="grid grid-cols-2 gap-6">
                    <!-- Do First -->
                    <div class="glass-card p-8 border-l-4 border-electric-lime-500 hover:border-electric-lime-500 transition-all">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-12 h-12 bg-electric-lime-500/15 rounded-xl flex items-center justify-center text-2xl">
                                🔥
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-electric-lime-200">Do First</h3>
                                <p class="text-xs text-white/40 font-semibold uppercase tracking-wider">Urgent & Important</p>
                            </div>
                        </div>
                        <p class="text-white/60 text-sm">
                            Critical tasks that need immediate attention. These are your top priorities.
                        </p>
                    </div>

                    <!-- Schedule -->
                    <div class="glass-card p-8 border-l-4 border-blue-500 hover:border-blue-500 transition-all">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-12 h-12 bg-blue-500/15 rounded-xl flex items-center justify-center text-2xl">
                                📅
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-blue-300">Schedule</h3>
                                <p class="text-xs text-white/40 font-semibold uppercase tracking-wider">Not Urgent but Important</p>
                            </div>
                        </div>
                        <p class="text-white/60 text-sm">
                            Important work that can be planned. Set aside dedicated time for these.
                        </p>
                    </div>

                    <!-- Delegate -->
                    <div class="glass-card p-8 border-l-4 border-amber-500 hover:border-amber-500 transition-all">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-12 h-12 bg-amber-500/15 rounded-xl flex items-center justify-center text-2xl">
                                ⚡
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-amber-300">Delegate</h3>
                                <p class="text-xs text-white/40 font-semibold uppercase tracking-wider">Urgent but Not Important</p>
                            </div>
                        </div>
                        <p class="text-white/60 text-sm">
                            Tasks that need to be done but don't require your expertise.
                        </p>
                    </div>

                    <!-- Eliminate -->
                    <div class="glass-card p-8 border-l-4 border-white/10 hover:border-white/20 transition-all">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-12 h-12 bg-white/5 rounded-xl flex items-center justify-center text-2xl">
                                📋
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-white/40">Eliminate</h3>
                                <p class="text-xs text-white/40 font-semibold uppercase tracking-wider">Not Urgent & Not Important</p>
                            </div>
                        </div>
                        <p class="text-white/60 text-sm">
                            Low-value activities. Consider removing these from your list.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section id="features" class="px-12 py-20">
            <div class="max-w-5xl">
                <h2 class="text-4xl font-bold mb-4">Built for Focus</h2>
                <p class="text-white/60 mb-12 text-lg">
                    Everything you need, nothing you don't.
                </p>

                <div class="grid grid-cols-2 gap-6">
                    <div class="glass-card p-6">
                        <div class="w-10 h-10 bg-electric-lime-500/10 rounded-xl flex items-center justify-center mb-4">
                            <svg class="w-5 h-5 text-electric-lime-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold mb-2">Visual Prioritization</h3>
                        <p class="text-white/60 text-sm">Click a 2x2 grid when creating tasks. No dropdowns.</p>
                    </div>

                    <div class="glass-card p-6">
                        <div class="w-10 h-10 bg-electric-lime-500/10 rounded-xl flex items-center justify-center mb-4">
                            <svg class="w-5 h-5 text-electric-lime-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold mb-2">Deadline Tracking</h3>
                        <p class="text-white/60 text-sm">Set due dates. Overdue tasks are highlighted automatically.</p>
                    </div>

                    <div class="glass-card p-6">
                        <div class="w-10 h-10 bg-electric-lime-500/10 rounded-xl flex items-center justify-center mb-4">
                            <svg class="w-5 h-5 text-electric-lime-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold mb-2">Smart Filters</h3>
                        <p class="text-white/60 text-sm">Filter by status or priority to focus on what matters now.</p>
                    </div>

                    <div class="glass-card p-6">
                        <div class="w-10 h-10 bg-electric-lime-500/10 rounded-xl flex items-center justify-center mb-4">
                            <svg class="w-5 h-5 text-electric-lime-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold mb-2">Private & Secure</h3>
                        <p class="text-white/60 text-sm">Your tasks are yours. Built with Laravel authentication.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="px-12 py-20">
            <div class="max-w-5xl">
                <div class="glass-card p-12 text-center border-electric-lime-500/20">
                    <h2 class="text-4xl font-bold mb-4">Ready to prioritize?</h2>
                    <p class="text-white/60 mb-8 text-lg">Free, open source, no credit card required.</p>
                    <a href="{{ route('register') }}" class="btn-primary inline-block">
                        Get Started Now
                    </a>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="px-12 py-8 border-t border-charcoal">
            <div class="max-w-5xl flex items-center justify-between text-sm text-white/40">
                <p>&copy; 2025 Mevolut Task Manager</p>
                <div class="flex gap-6">
                    <a href="https://github.com/maxraver1/Task-Manager-Laravel" target="_blank" class="hover:text-electric-lime-500 transition-colors">GitHub</a>
                    <a href="https://github.com/maxraver1" target="_blank" class="hover:text-electric-lime-500 transition-colors">Built by Mostapha Mchichi</a>
                </div>
            </div>
        </footer>

    </main>

</body>
</html>
