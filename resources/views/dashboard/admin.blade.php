<!-- Admin Dashboard: full system overview -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
    <div class="bg-white border border-[#e5e7eb] rounded-2xl p-6 shadow-sm hover:shadow-md transition-all duration-200">
        <p class="text-[#6b7280] text-xs font-semibold uppercase tracking-wider mb-3">Total Users</p>
        <p class="text-3xl font-extrabold text-[#111827]">{{ $stats['users'] ?? 0 }}</p>
    </div>
    <div class="bg-white border border-[#e5e7eb] rounded-2xl p-6 shadow-sm hover:shadow-md transition-all duration-200">
        <p class="text-[#6b7280] text-xs font-semibold uppercase tracking-wider mb-3">Total Roles</p>
        <p class="text-3xl font-extrabold text-[#111827]">{{ $stats['roles'] ?? 0 }}</p>
    </div>
    <div class="bg-white border border-[#e5e7eb] rounded-2xl p-6 shadow-sm hover:shadow-md transition-all duration-200">
        <p class="text-[#6b7280] text-xs font-semibold uppercase tracking-wider mb-3">Permissions</p>
        <p class="text-3xl font-extrabold text-[#111827]">{{ $stats['permissions'] ?? 0 }}</p>
    </div>
    <div class="bg-white border border-[#e5e7eb] rounded-2xl p-6 shadow-sm hover:shadow-md transition-all duration-200">
        <p class="text-[#6b7280] text-xs font-semibold uppercase tracking-wider mb-3">Students</p>
        <p class="text-3xl font-extrabold text-[#111827]">{{ $stats['students'] ?? 0 }}</p>
    </div>
    <div class="bg-white border border-[#e5e7eb] rounded-2xl p-6 shadow-sm hover:shadow-md transition-all duration-200">
        <p class="text-[#6b7280] text-xs font-semibold uppercase tracking-wider mb-3">Workers</p>
        <p class="text-3xl font-extrabold text-[#111827]">{{ $stats['workers'] ?? 0 }}</p>
    </div>
    <div class="bg-white border border-[#e5e7eb] rounded-2xl p-6 shadow-sm hover:shadow-md transition-all duration-200">
        <p class="text-[#6b7280] text-xs font-semibold uppercase tracking-wider mb-3">Applications</p>
        <p class="text-3xl font-extrabold text-[#111827]">{{ $stats['applications'] ?? 0 }}</p>
    </div>
    <div class="bg-white border border-[#e5e7eb] rounded-2xl p-6 shadow-sm hover:shadow-md transition-all duration-200">
        <p class="text-[#6b7280] text-xs font-semibold uppercase tracking-wider mb-3">Results</p>
        <p class="text-3xl font-extrabold text-[#111827]">{{ $stats['results'] ?? 0 }}</p>
    </div>
</div>

<!-- Application Status Overview -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-12">
    <div class="bg-[#fef2f2] border border-[#fecaca] rounded-2xl p-6 shadow-sm">
        <p class="text-[#f53003] text-xs font-semibold uppercase tracking-wider mb-2">Pending Applications</p>
        <p class="text-3xl font-extrabold text-[#f53003]">{{ $stats['applications_pending'] ?? 0 }}</p>
    </div>
    <div class="bg-[#fef3c7] border border-[#fcd34d] rounded-2xl p-6 shadow-sm">
        <p class="text-[#d97706] text-xs font-semibold uppercase tracking-wider mb-2">Under Review</p>
        <p class="text-3xl font-extrabold text-[#d97706]">{{ ($stats['applications'] ?? 0) - ($stats['applications_pending'] ?? 0) - ($stats['applications_accepted'] ?? 0) - ($stats['applications_rejected'] ?? 0) }}</p>
    </div>
    <div class="bg-[#dcfce7] border border-[#86efac] rounded-2xl p-6 shadow-sm">
        <p class="text-[#166534] text-xs font-semibold uppercase tracking-wider mb-2">Accepted</p>
        <p class="text-3xl font-extrabold text-[#166534]">{{ $stats['applications_accepted'] ?? 0 }}</p>
    </div>
    <div class="bg-[#fee2e2] border border-[#fca5a5] rounded-2xl p-6 shadow-sm">
        <p class="text-[#dc2626] text-xs font-semibold uppercase tracking-wider mb-2">Rejected</p>
        <p class="text-3xl font-extrabold text-[#dc2626]">{{ $stats['applications_rejected'] ?? 0 }}</p>
    </div>
</div>

<!-- Quick Actions -->
<div class="mb-12">
    <h2 class="text-2xl font-extrabold text-[#111827] mb-6">Quick Actions</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-6 gap-6">
        <a href="{{ route('users.index') }}" class="group action-card bg-white border border-[#e5e7eb] rounded-2xl p-6 hover:shadow-md transition-all duration-200">
            <div class="w-10 h-10 rounded-xl bg-[#2563eb]/10 text-[#2563eb] flex items-center justify-center mb-4 group-hover:bg-[#2563eb] group-hover:text-white transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            </div>
            <h3 class="text-sm font-bold text-[#111827] mb-1">Users</h3>
            <p class="text-xs text-[#6b7280]">Manage accounts</p>
        </a>
        <a href="{{ route('roles.index') }}" class="group action-card bg-white border border-[#e5e7eb] rounded-2xl p-6 hover:shadow-md transition-all duration-200">
            <div class="w-10 h-10 rounded-xl bg-[#f59e0b]/10 text-[#f59e0b] flex items-center justify-center mb-4 group-hover:bg-[#f59e0b] group-hover:text-white transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 008 0z" /></svg>
            </div>
            <h3 class="text-sm font-bold text-[#111827] mb-1">Roles</h3>
            <p class="text-xs text-[#6b7280]">Access control</p>
        </a>
        <a href="{{ route('permissions.index') }}" class="group action-card bg-white border border-[#e5e7eb] rounded-2xl p-6 hover:shadow-md transition-all duration-200">
            <div class="w-10 h-10 rounded-xl bg-[#8b5cf6]/10 text-[#8b5cf6] flex items-center justify-center mb-4 group-hover:bg-[#8b5cf6] group-hover:text-white transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
            </div>
            <h3 class="text-sm font-bold text-[#111827] mb-1">Permissions</h3>
            <p class="text-xs text-[#6b7280]">Resource access</p>
        </a>
        <a href="{{ route('students.index') }}" class="group action-card bg-white border border-[#e5e7eb] rounded-2xl p-6 hover:shadow-md transition-all duration-200">
            <div class="w-10 h-10 rounded-xl bg-[#10b981]/10 text-[#10b981] flex items-center justify-center mb-4 group-hover:bg-[#10b981] group-hover:text-white transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M512 128a16 16 0 0116 16v32a16 16 0 01-16 16h-32a16 16 0 01-16-16v-32a16 16 0 0116-16zm320-64v128a16 16 0 0116 16h-256a16 16 0 01-16 16V64a16 16 0 0116-16h256a16 16 0 0116 16z" /></svg>
            </div>
            <h3 class="text-sm font-bold text-[#111827] mb-1">Students</h3>
            <p class="text-xs text-[#6b7280]">Student records</p>
        </a>
        <a href="{{ route('workers.index') }}" class="group action-card bg-white border border-[#e5e7eb] rounded-2xl p-6 hover:shadow-md transition-all duration-200">
            <div class="w-10 h-10 rounded-xl bg-[#f59e0b]/10 text-[#f59e0b] flex items-center justify-center mb-4 group-hover:bg-[#f59e0b] group-hover:text-white transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M512 128a16 16 0 0116 16v32a16 16 0 01-16 16h-32a16 16 0 01-16-16v-32a16 16 0 0116-16zm320-64v128a16 16 0 0116 16h-256a16 16 0 01-16 16V64a16 16 0 0116-16h256a16 16 0 0116 16zM384 128a16 16 0 0116 16v32a16 16 0 01-16 16h-32a16 16 0 01-16-16v-32a16 16 0 0116-16zm0-192v128a16 16 0 0116 16h-32a16 16 0 0116-16V64a16 16 0 0116-16h32a16 16 0 0116 16z" /></svg>
            </div>
            <h3 class="text-sm font-bold text-[#111827] mb-1">Workers</h3>
            <p class="text-xs text-[#6b7280]">Staff records</p>
        </a>
        <a href="{{ route('results.index') }}" class="group action-card bg-white border border-[#e5e7eb] rounded-2xl p-6 hover:shadow-md transition-all duration-200">
            <div class="w-10 h-10 rounded-xl bg-[#8b5cf6]/10 text-[#8b5cf6] flex items-center justify-center mb-4 group-hover:bg-[#8b5cf6] group-hover:text-white transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
            </div>
            <h3 class="text-sm font-bold text-[#111827] mb-1">Results</h3>
            <p class="text-xs text-[#6b7280]">Academic records</p>
        </a>
        <a href="{{ route('applications.index') }}" class="group action-card bg-white border border-[#e5e7eb] rounded-2xl p-6 hover:shadow-md transition-all duration-200">
            <div class="w-10 h-10 rounded-xl bg-[#2563eb]/10 text-[#2563eb] flex items-center justify-center mb-4 group-hover:bg-[#2563eb] group-hover:text-white transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4m5 5l-4-4m4 4h1" /></svg>
            </div>
            <h3 class="text-sm font-bold text-[#111827] mb-1">Applications</h3>
            <p class="text-xs text-[#6b7280]">Admissions</p>
        </a>
    </div>
</div>

<!-- Recent Applications -->
<div class="mb-12">
    <h2 class="text-2xl font-extrabold text-[#111827] mb-6">Recent Applications</h2>
    <div class="bg-white border border-[#e5e7eb] rounded-2xl shadow-sm overflow-hidden">
        <table class="min-w-full divide-y divide-[#e5e7eb]">
            <thead class="bg-[#f9fafb]">
                <tr>
                    <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-[#6b7280] uppercase tracking-wider">App #</th>
                    <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-[#6b7280] uppercase tracking-wider">Applicant</th>
                    <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-[#6b7280] uppercase tracking-wider">Programme</th>
                    <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-[#6b7280] uppercase tracking-wider">Level</th>
                    <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-[#6b7280] uppercase tracking-wider">Status</th>
                    <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-[#6b7280] uppercase tracking-wider">Action</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-[#e5e7eb]">
                @php
                    $recentApps = \App\Models\Application::latest()->take(5)->get();
                @endphp
                @forelse ($recentApps as $app)
                    <tr class="hover:bg-[#f9fafb] transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-[#111827]">{{ $app->application_number }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-[#6b7280]">{{ $app->first_name }} {{ $app->last_name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-[#6b7280]">{{ optional($app->programme)->name ?? '—' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-[#6b7280]">{{ $app->level_applied }} Level</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $app->status_color }}">
                                {{ ucfirst(str_replace('_', ' ', $app->status)) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <a href="{{ route('applications.show', $app) }}" class="text-[#2563eb] hover:text-[#1d4ed8]">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-[#6b7280]">No recent applications.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
