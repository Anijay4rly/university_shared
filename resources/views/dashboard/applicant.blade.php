<!-- Applicant Dashboard: my applications & academic details -->
<div class="mb-12">
    <h2 class="text-2xl font-extrabold text-[#111827] mb-6">My Applications</h2>

    @if ($myApplications && $myApplications->count() > 0)
        <div class="bg-white border border-[#e5e7eb] rounded-2xl shadow-sm overflow-hidden">
            <table class="min-w-full divide-y divide-[#e5e7eb]">
                <thead class="bg-[#f9fafb]">
                    <tr>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-[#6b7280] uppercase tracking-wider">App #</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-[#6b7280] uppercase tracking-wider">Programme</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-[#6b7280] uppercase tracking-wider">Level</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-[#6b7280] uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-[#6b7280] uppercase tracking-wider">Action</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-[#e5e7eb]">
                    @forelse ($myApplications as $app)
                        <tr class="hover:bg-[#f9fafb] transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-[#111827]">{{ $app->application_number }}</td>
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
                            <td colspan="5" class="px-6 py-8 text-center text-[#6b7280]">No applications yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @else
        <div class="bg-white border border-[#e5e7eb] rounded-2xl shadow-sm p-8 text-center">
            <svg class="mx-auto h-12 w-12 text-slate-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
            <h3 class="text-lg font-bold text-[#111827] mb-2">No applications yet</h3>
            <p class="text-slate-500 mb-6">You haven't submitted any applications.</p>
            <a href="{{ route('apply') }}" class="px-6 py-3 bg-brand-600 text-white font-medium rounded-xl hover:bg-brand-700 transition-colors inline-flex items-center gap-2">
                Apply now
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5-5 5M6 12h12" /></svg>
            </a>
        </div>
    @endif
</div>

<!-- Quick Links -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
    <a href="{{ route('apply') }}" class="group action-card bg-white border border-[#e5e7eb] rounded-2xl p-6 hover:shadow-md transition-all duration-200">
        <div class="w-10 h-10 rounded-xl bg-[#2563eb]/10 text-[#2563eb] flex items-center justify-center mb-4 group-hover:bg-[#2563eb] group-hover:text-white transition-colors">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4m5 5l-4-4m4 4h1" /></svg>
        </div>
        <h3 class="text-sm font-bold text-[#111827] mb-1">Submit Application</h3>
        <p class="text-xs text-[#6b7280]">Apply for admission</p>
    </a>
    <a href="{{ route('applications.index') }}" class="group action-card bg-white border border-[#e5e7eb] rounded-2xl p-6 hover:shadow-md transition-all duration-200">
        <div class="w-10 h-10 rounded-xl bg-[#10b981]/10 text-[#10b981] flex items-center justify-center mb-4 group-hover:bg-[#10b981] group-hover:text-white transition-colors">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
        </div>
        <h3 class="text-sm font-bold text-[#111827] mb-1">View Applications</h3>
        <p class="text-xs text-[#6b7280]">Track your admissions</p>
    </a>
</div>
