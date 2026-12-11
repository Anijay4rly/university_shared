<aside class="fixed left-0 top-16 bottom-0 z-40 w-64 bg-[#ffffff] border-r border-[#e5e7eb] flex flex-col transform -translate-x-full lg:translate-x-0 transition-transform duration-300 lg:static lg:transform-none" id="sidebar">
    <div class="flex-1 overflow-y-auto p-4">
        <div class="mb-6 px-4">
            <div class="flex items-center gap-2">
                <div class="mark-sm bg-[#2563eb] text-white font-bold rounded-lg shadow-sm">L</div>
                <span class="font-bold text-lg tracking-tight">{{ config('app.name', 'Laravel') }}<span class="text-[#f59e0b]">Boost</span></span>
            </div>
            <p class="text-xs text-[#6b7280] mt-1 uppercase tracking-wider">University Shared Portal</p>
        </div>

        <nav class="space-y-1 px-3">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-[#f59e0b]/10 text-[#f59e0b] font-semibold hover:bg-[#f59e0b]/20 transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                Dashboard
            </a>

            <a href="{{ route('roles.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-[#6b7280] hover:bg-[#f9fafb] hover:text-[#111827] transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 008 0z" />
                </svg>
                Roles
            </a>

            <a href="{{ route('permissions.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-[#6b7280] hover:bg-[#f9fafb] hover:text-[#111827] transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                Permissions
            </a>

            <a href="{{ route('users.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-[#6b7280] hover:bg-[#f9fafb] hover:text-[#111827] transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Users
            </a>

            <a href="{{ route('students.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-[#6b7280] hover:bg-[#f9fafb] hover:text-[#111827] transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M512 128a16 16 0 0116 16v32a16 16 0 01-16 16h-32a16 16 0 01-16-16v-32a16 16 0 0116-16zm320-64v128a16 16 0 01-16 16h-256a16 16 0 01-16-16V64a16 16 0 0116-16h256a16 16 0 0116 16zM384 128a16 16 0 0116 16v32a16 16 0 01-16 16h-32a16 16 0 01-16-16v-32a16 16 0 0116-16zm0 192a16 16 0 0116 16v32a16 16 0 01-16 16h-32a16 16 0 01-16-16v-32a16 16 0 0116-16zm0-192v128a16 16 0 01-16 16h-32a16 16 0 01-16-16V64a16 16 0 0116-16h32a16 16 0 0116 16z" />
                </svg>
                Students
            </a>

            <a href="{{ route('workers.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-[#6b7280] hover:bg-[#f9fafb] hover:text-[#111827] transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M512 128a16 16 0 0116 16v32a16 16 0 01-16 16h-32a16 16 0 01-16-16v-32a16 16 0 0116-16zm320-64v128a16 16 0 01-16 16h-256a16 16 0 01-16-16V64a16 16 0 0116-16h256a16 16 0 0116 16zM384 128a16 16 0 0116 16v32a16 16 0 01-16 16h-32a16 16 0 01-16-16v-32a16 16 0 0116-16zm0 192a16 16 0 0116 16v32a16 16 0 01-16 16h-32a16 16 0 01-16-16v-32a16 16 0 0116-16zm0-192v128a16 16 0 01-16 16h-32a16 16 0 01-16-16V64a16 16 0 0116-16h32a16 16 0 0116 16z" />
                </svg>
                Workers
            </a>

            <a href="{{ route('results.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-[#6b7280] hover:bg-[#f9fafb] hover:text-[#111827] transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
                Results
            </a>

            <a href="{{ route('applications.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-[#6b7280] hover:bg-[#f9fafb] hover:text-[#111827] transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4m5 5l-4-4m4 4h1" />
                </svg>
                Applications
            </a>
        </nav>
    </div>

    <div class="border-t border-[#e5e7eb] mt-auto px-4 py-4">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="flex items-center gap-3 w-full px-4 py-3 text-[#f53003] font-medium text-left hover:bg-[#fef3f2] hover:text-[#991b1b] rounded-xl transition-colors" style="background:none;border:none;cursor:pointer;">
                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                Sign out
            </button>
        </form>
    </div>
</aside>

<!-- Mobile sidebar overlay -->
@if (auth()->check())
    <div class="fixed inset-0 z-30 bg-black/50 hidden lg:hidden" id="sidebar-overlay" onclick="document.getElementById('sidebar').classList.add('-translate-x-full'); this.classList.add('hidden');"></div>
@endif
