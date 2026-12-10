<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        @fonts

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <style>
                @import "tailwindcss";
            </style>
        @endif
    </head>
    <body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC] antialiased min-h-screen flex flex-col">

        <header class="w-full bg-white/50 dark:bg-[#0a0a0a]/50 backdrop-blur-md border-b border-[#e3e3e0]/50 dark:border-[#3E3E3A]/50 sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="flex items-center justify-between h-20">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-[#f53003] flex items-center justify-center text-white font-bold shadow-lg shadow-[#f53003]/30">
                            L
                        </div>
                        <span class="text-xl font-bold tracking-tight">Laravel<span class="text-[#f53003]">Boost</span></span>
                    </div>

                    <nav class="hidden lg:flex items-center gap-8 text-sm font-medium">
                        <a href="#" class="text-[#1b1b18] dark:text-[#EDEDEC] hover:text-[#f53003] transition-colors">Features</a>
                        <a href="#" class="text-[#1b1b18] dark:text-[#EDEDEC] hover:text-[#f53003] transition-colors">Documentation</a>
                        <a href="#" class="text-[#1b1b18] dark:text-[#EDEDEC] hover:text-[#f53003] transition-colors">Pricing</a>

                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}" class="px-4 py-2 rounded-lg bg-[#1b1b18] text-white hover:bg-black transition-colors">Dashboard</a>
                            @else
                                <a href="{{ route('login') }}" class="text-[#1b1b18] dark:text-[#EDEDEC] hover:text-[#f53003] transition-colors">Log in</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] text-[#1b1b18] dark:text-[#EDEDEC] hover:bg-[#f5f5f5] dark:hover:bg-[#161615] transition-colors">Register</a>
                                @endif
                            @endauth
                        @endif
                    </nav>

                    <div class="lg:hidden">
                        <button class="text-[#1b1b18] dark:text-[#EDEDEC] hover:text-[#f53003]">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </header>

        <main class="flex-1 relative overflow-hidden">
            <div class="absolute inset-0 -z-10">
                <div class="absolute top-[-10%] left-[-10%] w-[400px] h-[400px] rounded-full bg-[#f53003]/10 dark:bg-[#f53003]/20 blur-[120px]"></div>
                <div class="absolute bottom-[-10%] right-[-10%] w-[500px] h-[500px] rounded-full bg-[#1b1b18]/5 dark:bg-white/5 blur-[120px]"></div>
            </div>

            <div class="max-w-7xl mx-auto px-6 lg:px-8 py-20 lg:py-32 text-center">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#f53003]/10 text-[#f53003] text-xs font-semibold tracking-wide uppercase mb-6">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#f53003] opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-[#f53003]"></span>
                    </span>
                    Built for universities
                </span>

                <h1 class="text-5xl lg:text-7xl font-bold tracking-tight mb-6">
                    Manage your <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#f53003] to-[#f53003]/80">university</span> <br class="hidden lg:block" />shared resources
                </h1>

                <p class="text-lg lg:text-xl text-[#706f6c] dark:text-[#A1A09A] mb-10 max-w-2xl mx-auto leading-relaxed">
                    Streamline user roles, permissions, and access control across your institution. Built with Laravel and designed for scale.
                </p>

                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                           class="px-8 py-4 rounded-xl bg-[#1b1b18] text-white text-lg font-semibold hover:bg-black transition-all shadow-lg shadow-[#1b1b18]/20 flex items-center gap-2">
                            Get Started
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </a>
                    @endif
                    <a href="{{ route('login') }}"
                       class="px-8 py-4 rounded-xl border border-[#e3e3e0] dark:border-[#3E3E3A] text-lg font-semibold text-[#1b1b18] dark:text-[#EDEDEC] hover:bg-[#f5f5f5] dark:hover:bg-[#161615] transition-all">
                        Log in
                    </a>
                </div>
            </div>
        </main>

        <section class="py-20 bg-[#f5f5f5] dark:bg-[#0a0a0a]">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-3xl font-bold mb-4">Powerful features</h2>
                    <p class="text-[#706f6c] dark:text-[#A1A09A] max-w-2xl mx-auto">Everything you need to manage shared university resources.</p>
                </div>

                <div class="grid md:grid-cols-3 gap-8">
                    <div class="p-8 rounded-2xl bg-white dark:bg-[#161615] border border-[#e3e3e0] dark:border-[#3E3E3A] shadow-sm hover:shadow-md transition-all group">
                        <div class="w-12 h-12 rounded-xl bg-[#f53003]/10 text-[#f53003] flex items-center justify-center mb-6 group-hover:bg-[#f53003] group-hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold mb-3">User Management</h3>
                        <p class="text-[#706f6c] dark:text-[#A1A09A] leading-relaxed">Create and manage users with role-based access control across departments.</p>
                    </div>

                    <div class="p-8 rounded-2xl bg-white dark:bg-[#161615] border border-[#e3e3e0] dark:border-[#3E3E3A] shadow-sm hover:shadow-md transition-all group">
                        <div class="w-12 h-12 rounded-xl bg-[#f53003]/10 text-[#f53003] flex items-center justify-center mb-6 group-hover:bg-[#f53003] group-hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold mb-3">Role-Based Access</h3>
                        <p class="text-[#706f6c] dark:text-[#A1A09A] leading-relaxed">Assign granular permissions to roles and control resource access precisely.</p>
                    </div>

                    <div class="p-8 rounded-2xl bg-white dark:bg-[#161615] border border-[#e3e3e0] dark:border-[#3E3E3A] shadow-sm hover:shadow-md transition-all group">
                        <div class="w-12 h-12 rounded-xl bg-[#f53003]/10 text-[#f53003] flex items-center justify-center mb-6 group-hover:bg-[#f53003] group-hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold mb-3">Secure &amp; Scalable</h3>
                        <p class="text-[#706f6c] dark:text-[#A1A09A] leading-relaxed">Built on Laravel's robust authentication and authorization systems.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-20">
            <div class="max-w-7xl mx-auto px-6 lg:px-8 text-center">
                <h2 class="text-3xl font-bold mb-8">Ready to get started?</h2>
                <p class="text-[#706f6c] dark:text-[#A1A09A] mb-10 max-w-2xl mx-auto">Join hundreds of universities using our shared resource platform.</p>

                @if (Route::has('register'))
                    <a href="{{ route('register') }}"
                       class="inline-block px-10 py-4 rounded-xl bg-[#f53003] text-white text-lg font-bold hover:bg-[#e02d00] transition-all shadow-lg shadow-[#f53003]/30">
                        Create your account
                    </a>
                @endif
            </div>
        </section>

        <footer class="border-t border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#0a0a0a]">
            <div class="max-w-7xl mx-auto px-6 lg:px-8 py-12">
                <div class="flex flex-col md:flex-row justify-between items-center gap-6 text-sm">
                    <div class="flex items-center gap-2">
                        <div class="w-6 h-6 rounded bg-[#f53003] flex items-center justify-center text-white font-bold text-xs">
                            L
                        </div>
                        <span class="font-semibold">LaravelBoost</span>
                    </div>
                    <p class="text-[#706f6c] dark:text-[#A1A09A]">
                        &copy; {{ now()->year }} {{ config('app.name', 'Laravel') }}. All rights reserved.
                    </p>
                    <div class="flex items-center gap-6">
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}" class="text-[#1b1b18] dark:text-[#EDEDEC] hover:text-[#f53003] transition-colors">Log in</a>
                        @endif
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="text-[#1b1b18] dark:text-[#EDEDEC] hover:text-[#f53003] transition-colors">Register</a>
                        @endif
                    </div>
                </div>
            </div>
        </footer>

    </body>
</html>
