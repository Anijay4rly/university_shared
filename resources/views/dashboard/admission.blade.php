<!-- Admission Officer Dashboard: admissions focused -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
    <div class="bg-white border border-[#e5e7eb] rounded-2xl p-6 shadow-sm hover:shadow-md transition-all duration-200">
        <p class="text-[#6b7280] text-xs font-semibold uppercase tracking-wider mb-3">Total Applications</p>
        <p class="text-3xl font-extrabold text-[#111827]">{{ $stats['applications'] ?? 0 }}</p>
    </div>
    <div class="bg-[#fef2f2] border border-[#fecaca] rounded-2xl p-6 shadow-sm hover:shadow-md transition-all duration-200">
        <p class="text-[#f53003] text-xs font-semibold uppercase tracking-wider mb-3">Pending</p>
        <p class="text-3xl font-extrabold text-[#f53003]">{{ $stats['applications_pending'] ?? 0 }}</p>
    </div>
    <div class="bg-[#fef3c7] border border-[#fcd34d] rounded-2xl p-6 shadow-sm hover:shadow-md transition-all duration-200">
        <p class="text-[#d97706] text-xs font-semibold uppercase tracking-wider mb-3">Under Review</p>
        <p class="text-3xl font-extrabold text-[#d97706]">{{ ($stats['applications'] ?? 0) - ($stats['applications_pending'] ?? 0) - ($stats['applications_accepted'] ?? 0) - ($stats['applications_rejected'] ?? 0) }}</p>
    </div>
    <div class="bg-[#dcfce7] border border-[#86efac] rounded-2xl p-6 shadow-sm hover:shadow-md transition-all duration-200">
        <p class="text-[#166534] text-xs font-semibold uppercase tracking-wider mb-3">Accepted</p>
        <p class="text-3xl font-extrabold text-[#166534]">{{ $stats['applications_accepted'] ?? 0 }}</p>
    </div>
</div>

<!-- Quick Actions -->
<div class="mb-12">
    <h2 class="text-2xl font-extrabold text-[#111827] mb-6">Admissions Actions</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <a href="{{ route('applications.index') }}" class="group action-card bg-white border border-[#e5e7eb] rounded-2xl p-6 hover:shadow-md transition-all duration-200">
            <div class="w-10 h-10 rounded-xl bg-[#2563eb]/10 text-[#2563eb] flex items-center justify-center mb-4 group-hover:bg-[#2563eb] group-hover:text-white transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4m5 5l-4-4m4 4h1" /></svg>
            </div>
            <h3 class="text-sm font-bold text-[#111827] mb-1">All Applications</h3>
            <p class="text-xs text-[#6b7280]">Review applications</p>
        </a>
        <a href="{{ route('applications.index') }}?status=pending" class="group action-card bg-white border border-[#e5e7eb] rounded-2xl p-6 hover:shadow-md transition-all duration-200">
            <div class="w-10 h-10 rounded-xl bg-[#f59e0b]/10 text-[#f59e0b] flex items-center justify-center mb-4 group-hover:bg-[#f59e0b] group-hover:text-white transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
            </div>
            <h3 class="text-sm font-bold text-[#111827] mb-1">Pending Review</h3>
            <p class="text-xs text-[#6b7280]">Awaiting decision</p>
        </a>
        <a href="{{ route('students.index') }}" class="group action-card bg-white border border-[#e5e7eb] rounded-2xl p-6 hover:shadow-md transition-all duration-200">
            <div class="w-10 h-10 rounded-xl bg-[#10b981]/10 text-[#10b981] flex items-center justify-center mb-4 group-hover:bg-[#10b981] group-hover:text-white transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M512 128a16 16 0 0116 16v32a16 16 0 01-16 16h-32a16 16 0 01-16-16v-32a16 16 0 0116-16zm320-64v128a16 16 0 0116 16h-256a16 16 0 01-16 16V64a16 16 0 0116-16h256a16 16 0 0116 16z" /></svg>
            </div>
            <h3 class="text-sm font-bold text-[#111827] mb-1">Students</h3>
            <p class="text-xs text-[#6b7280]">Enrolled students</p>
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
                    $recentApps = \App\Models\Application::latest()->take(8)->get();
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
