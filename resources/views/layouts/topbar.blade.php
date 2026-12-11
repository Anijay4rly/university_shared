<header class="fixed top-0 left-0 right-0 z-50 h-16 bg-[#ffffff] border-b border-[#e5e7eb] flex items-center justify-between px-4 lg:px-6 shadow-sm">
    <div class="flex items-center gap-4">
        @if (auth()->check())
            <button class="lg:hidden text-[#111827] hover:text-[#2563eb]" aria-label="Toggle sidebar">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        @endif

        <div class="flex items-center gap-2">
            <div class="w-8 h-8 rounded-lg bg-[#2563eb] text-white font-bold flex items-center justify-center shadow-lg shadow-[#2563eb]/30">L</div>
            <span class="text-xl font-extrabold tracking-tight text-[#111827]">{{ config('app.name', 'Laravel') }}<span class="text-[#f59e0b]">Boost</span></span>
        </div>
    </div>

    <div class="flex items-center gap-3">
        @if (auth()->check())
            <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 bg-[#f9fafb] border border-[#e5e7eb] rounded-full text-sm font-medium text-[#6b7280]">
                {{ auth()->user()->name }}
            </div>
            <form method="POST" action="{{ route('logout') }}" class="ml-2">
                @csrf
                <button type="submit" class="px-3 py-1.5 text-[#111827] font-medium hover:bg-[#f59e0b]/10 hover:text-[#f59e0b] rounded-full transition-colors">
                    Sign out
                </button>
            </form>
        @else
            @if (Route::has('login'))
                <a href="{{ route('login') }}" class="px-3 py-1.5 text-[#111827] font-medium hover:text-[#2563eb] hover:underline">Log in</a>
            @endif
            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="px-4 py-1.5 bg-[#2563eb] text-white text-sm font-medium rounded-lg hover:bg-[#1d4ed8] transition-colors">
                    Register
                </a>
            @endif
        @endif
    </div>
</header>

<!-- Mobile-only topbar with hamburger -->
<header class="lg:hidden fixed top-0 left-0 right-0 z-50 h-16 bg-[#ffffff] border-b border-[#e5e7eb] flex items-center justify-between px-4 shadow-sm">
    <div class="flex items-center gap-4">
        <button id="mobile-menu-btn" aria-label="Toggle sidebar" class="text-[#111827] hover:text-[#2563eb]">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
        <div class="flex items-center gap-2">
            <div class="w-6 h-6 rounded-lg bg-[#2563eb] text-white font-bold flex items-center justify-center">L</div>
            <span class="text-xl font-extrabold tracking-tight text-[#111827]">{{ config('app.name', 'Laravel') }}<span class="text-[#f59e0b]">Boost</span></span>
        </div>
    </div>
    <div class="flex items-center gap-2">
        @if (auth()->check())
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="px-3 py-1.5 text-[#111827] font-medium hover:bg-[#f59e0b]/10 hover:text-[#f59e0b] rounded-full transition-colors text-sm">
                    Sign out
                </button>
            </form>
        @else
            @if (Route::has('login'))
                <a href="{{ route('login') }}" class="px-3 py-1.5 text-[#111827] font-medium hover:text-[#2563eb] hover:underline text-sm">Log in</a>
            @endif
        @endif
    </div>
</header>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const btn = document.getElementById('mobile-menu-btn');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    if (btn && sidebar && overlay) {
        btn.addEventListener('click', () => {
            sidebar.classList.remove('-translate-x-full');
            overlay.classList.remove('hidden');
        });
    }
});
</script>
