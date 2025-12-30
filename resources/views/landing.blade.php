<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mevolut Task Manager - Prioritize What Matters</title>
    <meta name="description" content="A premium task manager with built-in Eisenhower Matrix prioritization. Beautiful, fast, and free.">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#0A0A0A] text-white font-inter antialiased">
    
    <!-- Navigation -->
    <nav class="fixed top-0 left-0 right-0 z-50 bg-[#0A0A0A]/80 backdrop-blur-xl border-b border-[#2A2A2A]">
        <div class="max-w-7xl mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-[#A8C71B] to-[#D9FF2E] rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    </div>
                    <div>
                        <div class="text-lg font-bold">Mevolut</div>
                        <div class="text-xs text-gray-400">Task Manager</div>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <a href="{{ route('login') }}" class="text-gray-300 hover:text-white transition-colors">Login</a>
                    <a href="{{ route('register') }}" class="px-6 py-2.5 bg-[#A8C71B] hover:bg-[#D9FF2E] text-black font-medium rounded-lg transition-all hover:scale-105">
                        Get Started
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="pt-32 pb-20 px-6">
        <div class="max-w-7xl mx-auto">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div>
                    <div class="inline-block px-4 py-2 bg-[#141414] border border-[#2A2A2A] rounded-full text-sm text-[#D9FF2E] mb-6">
                        ✨ Built with the Eisenhower Matrix
                    </div>
                    <h1 class="text-5xl lg:text-6xl font-bold mb-6 leading-tight">
                        Prioritize What 
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#A8C71B] to-[#D9FF2E]">
                            Actually Matters
                        </span>
                    </h1>
                    <p class="text-xl text-gray-400 mb-8 leading-relaxed">
                        Stop drowning in endless to-do lists. Mevolut helps you focus on what's urgent and important using the proven Eisenhower Matrix method.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="{{ route('register') }}" class="px-8 py-4 bg-[#A8C71B] hover:bg-[#D9FF2E] text-black font-semibold rounded-lg transition-all hover:scale-105 text-center">
                            Start Free
                        </a>
                        <a href="#features" class="px-8 py-4 bg-[#141414] hover:bg-[#1A1A1A] border border-[#2A2A2A] font-semibold rounded-lg transition-all text-center">
                            Learn More
                        </a>
                    </div>
                    <div class="mt-8 flex items-center gap-6 text-sm text-gray-400">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-[#A8C71B]" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            Free forever
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-[#A8C71B]" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            No credit card
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-[#A8C71B]" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            Open source
                        </div>
                    </div>
                </div>
                <div class="relative">
                    <div class="absolute inset-0 bg-gradient-to-r from-[#A8C71B]/20 to-[#D9FF2E]/20 blur-3xl"></div>
                    <div class="relative bg-[#141414]/50 backdrop-blur-xl border border-[#2A2A2A] rounded-2xl p-8">
                        <img src="{{ asset('images/dashboard-preview.png') }}" alt="Dashboard Preview" class="rounded-lg w-full" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                        <div style="display: none;" class="space-y-4">
                            <!-- Fallback: Task Cards -->
                            <div class="bg-[#0A0A0A] border border-[#2A2A2A] rounded-lg p-4">
                                <div class="flex items-start gap-3">
                                    <div class="w-5 h-5 rounded border border-[#2A2A2A] mt-1"></div>
                                    <div class="flex-1">
                                        <div class="font-medium mb-2">Prepare for meeting with headquarters</div>
                                        <div class="flex gap-2">
                                            <span class="px-3 py-1 bg-[#A8C71B]/10 text-[#D9FF2E] text-xs rounded-full">Do First</span>
                                            <span class="px-3 py-1 bg-amber-500/10 text-amber-400 text-xs rounded-full">Pending</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-[#0A0A0A] border border-[#2A2A2A] rounded-lg p-4">
                                <div class="flex items-start gap-3">
                                    <div class="w-5 h-5 rounded border border-[#2A2A2A] mt-1"></div>
                                    <div class="flex-1">
                                        <div class="font-medium mb-2">Fix the PDR</div>
                                        <div class="flex gap-2">
                                            <span class="px-3 py-1 bg-blue-500/10 text-blue-400 text-xs rounded-full">Schedule</span>
                                            <span class="px-3 py-1 bg-amber-500/10 text-amber-400 text-xs rounded-full">Pending</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Eisenhower Matrix Section -->
    <section class="py-20 px-6 bg-[#141414]/30">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold mb-4">The Eisenhower Matrix</h2>
                <p class="text-xl text-gray-400 max-w-2xl mx-auto">
                    Not all tasks are created equal. Organize your work by urgency and importance.
                </p>
            </div>
            <div class="grid md:grid-cols-2 gap-6 max-w-4xl mx-auto">
                <!-- Do First -->
                <div class="bg-[#141414] border-2 border-[#A8C71B] rounded-xl p-8 hover:scale-105 transition-transform">
                    <div class="w-12 h-12 bg-[#A8C71B] rounded-lg flex items-center justify-center mb-4">
                        <span class="text-2xl">🔥</span>
                    </div>
                    <h3 class="text-2xl font-bold mb-2 text-[#D9FF2E]">Do First</h3>
                    <p class="text-gray-400 mb-3">Urgent & Important</p>
                    <p class="text-sm text-gray-500">Critical tasks that need immediate attention. These are your top priorities.</p>
                </div>
                
                <!-- Schedule -->
                <div class="bg-[#141414] border-2 border-blue-500 rounded-xl p-8 hover:scale-105 transition-transform">
                    <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center mb-4">
                        <span class="text-2xl">📅</span>
                    </div>
                    <h3 class="text-2xl font-bold mb-2 text-blue-400">Schedule</h3>
                    <p class="text-gray-400 mb-3">Not Urgent but Important</p>
                    <p class="text-sm text-gray-500">Important work that can be planned. Set aside dedicated time for these.</p>
                </div>
                
                <!-- Delegate -->
                <div class="bg-[#141414] border-2 border-amber-500 rounded-xl p-8 hover:scale-105 transition-transform">
                    <div class="w-12 h-12 bg-amber-500 rounded-lg flex items-center justify-center mb-4">
                        <span class="text-2xl">⚡</span>
                    </div>
                    <h3 class="text-2xl font-bold mb-2 text-amber-400">Delegate</h3>
                    <p class="text-gray-400 mb-3">Urgent but Not Important</p>
                    <p class="text-sm text-gray-500">Tasks that need to be done but don't require your expertise. Pass them on.</p>
                </div>
                
                <!-- Eliminate -->
                <div class="bg-[#141414] border-2 border-gray-600 rounded-xl p-8 hover:scale-105 transition-transform">
                    <div class="w-12 h-12 bg-gray-600 rounded-lg flex items-center justify-center mb-4">
                        <span class="text-2xl">📋</span>
                    </div>
                    <h3 class="text-2xl font-bold mb-2 text-gray-400">Eliminate</h3>
                    <p class="text-gray-400 mb-3">Not Urgent & Not Important</p>
                    <p class="text-sm text-gray-500">Low-value activities. Consider removing these from your list entirely.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20 px-6">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold mb-4">Everything You Need</h2>
                <p class="text-xl text-gray-400">Simple, powerful, and beautiful</p>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-[#141414]/50 backdrop-blur-xl border border-[#2A2A2A] rounded-xl p-8">
                    <div class="w-12 h-12 bg-[#A8C71B]/10 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-[#A8C71B]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Visual Prioritization</h3>
                    <p class="text-gray-400">Click on a 2x2 grid to assign priority. No confusing dropdowns or labels.</p>
                </div>
                
                <div class="bg-[#141414]/50 backdrop-blur-xl border border-[#2A2A2A] rounded-xl p-8">
                    <div class="w-12 h-12 bg-[#A8C71B]/10 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-[#A8C71B]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Smart Deadlines</h3>
                    <p class="text-gray-400">Set due dates and get visual alerts. Overdue tasks are highlighted automatically.</p>
                </div>
                
                <div class="bg-[#141414]/50 backdrop-blur-xl border border-[#2A2A2A] rounded-xl p-8">
                    <div class="w-12 h-12 bg-[#A8C71B]/10 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-[#A8C71B]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Smart Filters</h3>
                    <p class="text-gray-400">Filter by status or priority to focus on what matters right now.</p>
                </div>
                
                <div class="bg-[#141414]/50 backdrop-blur-xl border border-[#2A2A2A] rounded-xl p-8">
                    <div class="w-12 h-12 bg-[#A8C71B]/10 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-[#A8C71B]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Fully Responsive</h3>
                    <p class="text-gray-400">Works beautifully on your phone, tablet, or desktop. Manage tasks anywhere.</p>
                </div>
                
                <div class="bg-[#141414]/50 backdrop-blur-xl border border-[#2A2A2A] rounded-xl p-8">
                    <div class="w-12 h-12 bg-[#A8C71B]/10 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-[#A8C71B]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Private & Secure</h3>
                    <p class="text-gray-400">Your tasks are yours alone. Built with Laravel's secure authentication.</p>
                </div>
                
                <div class="bg-[#141414]/50 backdrop-blur-xl border border-[#2A2A2A] rounded-xl p-8">
                    <div class="w-12 h-12 bg-[#A8C71B]/10 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-[#A8C71B]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Lightning Fast</h3>
                    <p class="text-gray-400">Built with Laravel 11 and Vite. No lag, no waiting, just productivity.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 px-6">
        <div class="max-w-4xl mx-auto">
            <div class="bg-gradient-to-r from-[#A8C71B] to-[#D9FF2E] rounded-2xl p-12 text-center">
                <h2 class="text-4xl font-bold text-black mb-4">Ready to Get Organized?</h2>
                <p class="text-xl text-black/80 mb-8">Join others who've stopped drowning in to-do lists</p>
                <a href="{{ route('register') }}" class="inline-block px-8 py-4 bg-black text-white font-semibold rounded-lg hover:scale-105 transition-transform">
                    Start Free Now
                </a>
                <p class="text-sm text-black/60 mt-4">No credit card required • Free forever • Open source</p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-12 px-6 border-t border-[#2A2A2A]">
        <div class="max-w-7xl mx-auto">
            <div class="grid md:grid-cols-4 gap-8 mb-8">
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-gradient-to-br from-[#A8C71B] to-[#D9FF2E] rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                        </div>
                        <div>
                            <div class="font-bold">Mevolut</div>
                            <div class="text-xs text-gray-400">Task Manager</div>
                        </div>
                    </div>
                    <p class="text-sm text-gray-400">Prioritize what actually matters.</p>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Product</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#features" class="hover:text-white transition-colors">Features</a></li>
                        <li><a href="{{ route('register') }}" class="hover:text-white transition-colors">Get Started</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Resources</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="https://github.com/maxraver1/Task-Manager-Laravel" target="_blank" class="hover:text-white transition-colors">GitHub</a></li>
                        <li><a href="https://github.com/maxraver1/Task-Manager-Laravel#readme" target="_blank" class="hover:text-white transition-colors">Documentation</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Legal</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-white transition-colors">Privacy</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Terms</a></li>
                    </ul>
                </div>
            </div>
            <div class="pt-8 border-t border-[#2A2A2A] text-center text-sm text-gray-400">
                <p>&copy; 2025 Mevolut Task Manager. Built by <a href="https://github.com/maxraver1" target="_blank" class="text-[#A8C71B] hover:text-[#D9FF2E]">Mostapha Mchichi</a></p>
            </div>
        </div>
    </footer>

</body>
</html>
