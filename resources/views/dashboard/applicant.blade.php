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

<!-- Academic Information -->
@php
    $academicInfo = $academicInfo ?? null;
@endphp
@if ($academicInfo && $academicInfo['student'])
    <div class="mb-12">
        <h2 class="text-2xl font-extrabold text-[#111827] mb-6">Academic Records</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white border border-[#e5e7eb] rounded-2xl p-6 shadow-sm">
                <p class="text-[#6b7280] text-xs font-semibold uppercase tracking-wider mb-3">Student ID</p>
                <p class="text-2xl font-bold text-[#111827]">{{ $academicInfo['student']->student_id }}</p>
            </div>
            <div class="bg-white border border-[#e5e7eb] rounded-2xl p-6 shadow-sm">
                <p class="text-[#6b7280] text-xs font-semibold uppercase tracking-wider mb-3">Department</p>
                <p class="text-2xl font-bold text-[#111827]">{{ $academicInfo['student']->department }}</p>
            </div>
            <div class="bg-white border border-[#e5e7eb] rounded-2xl p-6 shadow-sm">
                <p class="text-[#6b7280] text-xs font-semibold uppercase tracking-wider mb-3">Course</p>
                <p class="text-2xl font-bold text-[#111827]">{{ $academicInfo['student']->course }}</p>
            </div>
            <div class="bg-white border border-[#e5e7eb] rounded-2xl p-6 shadow-sm">
                <p class="text-[#6b7280] text-xs font-semibold uppercase tracking-wider mb-3">Level</p>
                <p class="text-2xl font-bold text-[#111827]">{{ $academicInfo['student']->level }}</p>
            </div>
        </div>

        <!-- Recent Results -->
        <div class="bg-white border border-[#e5e7eb] rounded-2xl shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-[#e5e7eb]">
                <h3 class="text-sm font-semibold text-[#111827]">Recent Results</h3>
            </div>
            @if ($academicInfo['results']->count() > 0)
                <table class="min-w-full divide-y divide-[#e5e7eb]">
                    <thead class="bg-[#f9fafb]">
                        <tr>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-[#6b7280] uppercase tracking-wider">Course Code</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-[#6b7280] uppercase tracking-wider">Course Title</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-[#6b7280] uppercase tracking-wider">Semester</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-[#6b7280] uppercase tracking-wider">Score</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-[#6b7280] uppercase tracking-wider">Grade</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-[#6b7280] uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-[#e5e7eb]">
                        @foreach ($academicInfo['results'] as $result)
                            <tr class="hover:bg-[#f9fafb] transition-colors">
                                <td class="px-6 py-4 text-sm text-[#6b7280]">{{ $result->course_code }}</td>
                                <td class="px-6 py-4 text-sm text-[#6b7280]">{{ $result->course_title }}</td>
                                <td class="px-6 py-4 text-sm text-[#6b7280]">{{ $result->semester }}</td>
                                <td class="px-6 py-4 text-sm font-medium text-[#111827]">{{ $result->score }}</td>
                                <td class="px-6 py-4 text-sm text-[#6b7280]">{{ $result->grade }}</td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        {{ $result->status === 'Pass' ? 'bg-[#dcfce7] text-[#166534] border-[#86efac]/20' : 'bg-[#fee2e2] text-[#dc2626] border-[#fca5a5]/20' }}">
                                        {{ $result->status }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="px-6 py-8 text-center text-[#6b7280]">No results available yet.</div>
            @endif
        </div>
    @endif
</div>

<!-- Quick Links -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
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
    @if ($academicInfo && $academicInfo['student'])
        <a href="{{ route('payments.index') }}" class="group action-card bg-white border border-[#e5e7eb] rounded-2xl p-6 hover:shadow-md transition-all duration-200">
            <div class="w-10 h-10 rounded-xl bg-[#f59e0b]/10 text-[#f59e0b] flex items-center justify-center mb-4 group-hover:bg-[#f59e0b] group-hover:text-white transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.597 1V9c0 .55-.225 1.055-.598 1.436L13 11.436V14c0 .55-.234 1.055-.598 1.436L11 16.436V17c0 .789-.143 1.527-.391 2.207a9.9 9.9 0 01-.341 1.328C9.716 21.75 8.561 22 7.384 22S5.052 21.75 3.397 20.973a9.9 9.9 0 01-.341-1.328C2.143 18.527 2 17.789 2 17c0-.789.143-1.527.391-2.207A9.9 9.9 0 012.341 14.236C2.748 13.527 3 12.789 3 12c0-.789-.252-1.527-.653-2.073A9.95 9.95 0 012 10c0-.39.042-.775.112-1.151C2.43 8.327 3 7.526 3 6.691V5c0-.563.15-1.099.401-1.563C2.92 2.866 3.993 2 5.102 2h3.796C9.92 2 10.993 2.866 11.589 3.439C11.84 2.901 12 2.525 12 2c0-.835-.748-1.636-1.439-2c-.878-.436-2.192-.736-3.589-.57A10 10 0 003 4c0 .789.143 1.527.391 2.207C3.649 6.457 4 7.195 4 7.975c0 .835.748 1.636 1.439 2 .878.436 2.192.736 3.589.57C12.052 8.573 13.207 8.25 14.459 8.25c1.077 0 2.023-.255 2.897-.757A10 10 0 0015.609 4c0-.789-.143-1.527-.391-2.207C14.351 1.543 14 0.805 14 0.025c0-.835-.748-1.636-1.439-2-.878-.436-2.192-.736-3.589-.57A10 10 0 003 4c0-.789-.143-1.527-.391-2.207C2.649 1.543 2.351 0.805 2.351 0c0-.835-.748-1.636-1.439-2-.878-.436-2.192-.736-3.589-.57A10 10 0 003 4c0-.789-.143-1.527-.391-2.207C2.649 1.543 2.351 0.805 2.351 0z" /></svg>
            </div>
            <h3 class="text-sm font-bold text-[#111827] mb-1">Payments</h3>
            <p class="text-xs text-[#6b7280]">Pay tuition &amp; fees</p>
        </a>
    @endif
</div>
