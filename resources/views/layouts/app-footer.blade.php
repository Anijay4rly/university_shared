<footer class="border-t border-[#e5e7eb] bg-[#ffffff] lg:ml-64 transition-all duration-300">
    <div class="mx-auto max-w-7xl px-4 lg:px-6 py-3">
        <div class="flex flex-col md:flex-row justify-between items-center gap-3 text-sm">
            <p class="text-[#6b7280]">
                &copy; {{ now()->year }} {{ config('app.name', 'Laravel') }}. All rights reserved.
            </p>

            <nav class="flex items-center gap-5" aria-label="App">
                <a href="{{ route('dashboard') }}" class="text-[#111827] font-medium hover:text-[#2563eb] transition-colors">Dashboard</a>
                <a href="{{ route('roles.index') }}" class="text-[#111827] font-medium hover:text-[#2563eb] transition-colors">Roles</a>
                <a href="{{ route('permissions.index') }}" class="text-[#111827] font-medium hover:text-[#2563eb] transition-colors">Permissions</a>
                <a href="{{ route('users.index') }}" class="text-[#111827] font-medium hover:text-[#2563eb] transition-colors">User Roles</a>
            </nav>

            @auth
                <p class="text-[#6b7280]">
                    Signed in as <span class="font-medium text-[#111827]">{{ auth()->user()->name }}</span>
                </p>
            @endauth
        </div>
    </div>
</footer>
