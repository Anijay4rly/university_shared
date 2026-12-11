@php
    $stats = $stats ?? [];
    $applicationsByMonth = $applicationsByMonth ?? [];
    $recentApplications = $recentApplications ?? collect();
    $topDepartments = $topDepartments ?? collect();

    $cards = [
        ['Students',     $stats['students'] ?? 0,     'students.index',     'brand',   'M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z'],
        ['Workers',      $stats['workers'] ?? 0,      'workers.index',      'emerald', 'M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
        ['Courses',      $stats['courses'] ?? 0,      'courses.index',      'violet',  'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'],
        ['Applications', $stats['applications'] ?? 0, 'applications.index', 'amber',   'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
    ];
    $tones = [
        'brand'   => 'bg-brand-50 text-brand-600 border-brand-100',
        'emerald' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
        'violet'  => 'bg-violet-50 text-violet-600 border-violet-100',
        'amber'   => 'bg-amber-50 text-amber-600 border-amber-100',
    ];

    $maxMonth = max(1, ...array_values($applicationsByMonth ?: [0]));
    $maxDept = max(1, $topDepartments->max('students_count') ?? 0);

    $statusBadge = fn ($s) => match (strtolower($s ?? 'pending')) {
        'approved', 'accepted' => 'badge-emerald',
        'rejected', 'declined' => 'badge-red',
        default                => 'badge-amber',
    };

    $quickActions = [
        ['Add student',    'students.create',    'M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z'],
        ['Create course',  'courses.create',     'M12 5v14m-7-7h14'],
        ['Record results', 'results.create',     'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4'],
        ['Manage roles',   'roles.index',        'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
    ];
@endphp

<!-- ===== Header ===== -->
<div class="flex items-center justify-between mb-8">
    <div>
        <h2 class="text-2xl font-extrabold tracking-tight text-ink">Admin Dashboard</h2>
        <p class="text-slate-500 text-sm mt-1">University overview at a glance.</p>
    </div>
    @if (($stats['pending'] ?? 0) > 0)
        <span class="badge badge-amber px-3 py-1.5">{{ $stats['pending'] }} pending review</span>
    @endif
</div>

<!-- ===== Stat cards ===== -->
<div class="grid grid-cols-2 xl:grid-cols-4 gap-4 mb-8">
    @foreach ($cards as [$label, $value, $route, $tone, $icon])
        <a href="{{ Route::has($route) ? route($route) : '#' }}" class="group relative overflow-hidden">
            <div class="bg-slate-900/90 p-5 rounded-2xl mb-4 border border-white/10 backdrop-blur-sm group-hover:border-brand-500/30 transition-colors">
                <div class="flex items-start justify-between">
                    <span class="grid place-items-center w-11 h-11 rounded-xl {{ str_replace('text-', 'border-', $tones[$tone]) }} {{ $tones[$tone] }}">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $icon }}"/></svg>
                    </span>
                    <div class="w-8 h-8 rounded-xl bg-brand-500/10 flex items-center justify-center absolute top-4 right-4 group-hover:bg-brand-500/20 transition-colors">
                        <svg class="w-3 h-3 text-brand-600 group-hover:text-brand-700 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </div>
                </div>
            </div>
            <p class="text-2xl lg:text-3xl font-extrabold tracking-tight tabular-nums text-ink">{{ number_format($value) }}</p>
            <p class="text-sm text-slate-500 mt-1">{{ $label }}</p>
        </a>
    @endforeach
</div>

<!-- ===== Chart + side panel ===== -->
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-8">
    <!-- Applications chart -->
    <div class="card-section xl:col-span-2">
        <div class="flex items-start justify-between mb-6">
            <div>
                <h2 class="font-bold text-ink text-lg">Applications</h2>
                <p class="text-xs text-slate-500">Last 6 months</p>
            </div>
        </div>

        @if (array_sum($applicationsByMonth) > 0)
            <div class="flex items-end gap-3 sm:gap-5 h-56">
                @foreach ($applicationsByMonth as $month => $total)
                    <div class="flex-1 h-full flex flex-col items-center justify-end gap-2 group">
                        <span class="text-xs font-semibold text-slate-600 opacity-0 group-hover:opacity-100 transition tabular-nums">{{ $total }}</span>
                        <div class="w-full max-w-[3rem] rounded-t-lg bg-gradient-to-t from-brand-600 to-brand-400 group-hover:from-brand-700 group-hover:to-brand-500 transition-all"
                             style="height: {{ max(4, round($total / $maxMonth * 100)) }}%"></div>
                        <span class="text-xs text-slate-500">{{ $month }}</span>
                    </div>
                @endforeach
            </div>
        @else
            <div class="h-56 grid place-items-center text-sm text-slate-400">No applications in the last 6 months.</div>
        @endif
    </div>

    <!-- Overview + quick actions -->
    <div class="space-y-6">
        <div class="card-section">
            <h2 class="font-bold text-ink text-lg mb-4">At a glance</h2>
            <dl class="space-y-3 text-sm">
                @foreach ([['Departments', $stats['departments'] ?? 0, 'departments.index'], ['Programmes', $stats['programmes'] ?? 0, 'programmes.index'], ['System users', $stats['users'] ?? 0, 'users.index']] as [$label, $value, $route])
                    <div class="flex items-center justify-between py-2 border-b border-slate-50 last:border-0">
                        <dt class="text-slate-500">{{ $label }}</dt>
                        <dd>
                            @if (Route::has($route))
                                <a href="{{ route($route) }}" class="font-bold text-ink hover:text-brand-600">{{ number_format($value) }}</a>
                            @else
                                <span class="font-bold text-ink">{{ number_format($value) }}</span>
                            @endif
                        </dd>
                    </div>
                @endforeach
            </dl>
        </div>

        @php $actions = array_filter($quickActions, fn ($a) => Route::has($a[1])); @endphp
        @if (count($actions))
            <div class="card-section">
                <h2 class="font-bold text-ink text-lg mb-4">Quick actions</h2>
                <div class="grid grid-cols-2 gap-2">
                    @foreach ($actions as [$label, $route, $icon])
                        <a href="{{ route($route) }}" class="flex flex-col items-center gap-2 p-3 rounded-xl border border-slate-200 text-center text-xs font-semibold text-slate-600 hover:border-brand-200 hover:bg-brand-50 hover:text-brand-700 transition-all">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $icon }}"/></svg>
                            {{ $label }}
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>

<!-- ===== Recent applications + departments ===== -->
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    <div class="stat-card xl:col-span-2 overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 bg-slate-50/50">
            <h2 class="font-bold text-ink text-lg">Recent applications</h2>
            @if (Route::has('applications.index'))
                <a href="{{ route('applications.index') }}" class="text-sm font-semibold text-brand-600 hover:text-brand-700 transition">View all</a>
            @endif
        </div>
        @if ($recentApplications->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-6 py-3">Applicant</th>
                            <th class="px-6 py-3">Course</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3 text-right">Submitted</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($recentApplications as $app)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="px-6 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <span class="grid place-items-center w-8 h-8 rounded-full bg-brand-50 text-brand-700 text-xs font-bold shrink-0">
                                            {{ mb_strtoupper(mb_substr($app->first_name ?? '?', 0, 1) . mb_substr($app->last_name ?? '', 0, 1)) }}
                                        </span>
                                        <div class="min-w-0">
                                            <p class="font-semibold truncate text-ink">{{ $app->first_name }} {{ $app->last_name }}</p>
                                            <p class="text-xs text-slate-500 truncate">{{ $app->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-3.5 text-slate-600 whitespace-nowrap">{{ $app->course_applied ?? '—' }}</td>
                                <td class="px-6 py-3.5"><span class="badge {{ $statusBadge($app->status ?? null) }} capitalize">{{ $app->status ?? 'pending' }}</span></td>
                                <td class="px-6 py-3.5 text-right text-slate-500 whitespace-nowrap">{{ $app->created_at?->diffForHumans() }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="px-6 py-12 text-center text-sm text-slate-400">No applications yet.</p>
        @endif
    </div>

    <div class="card-section">
        <div class="flex items-center justify-between mb-5">
            <h2 class="font-bold text-ink text-lg">Students by department</h2>
            @if (Route::has('departments.index'))
                <a href="{{ route('departments.index') }}" class="text-sm font-semibold text-brand-600 hover:text-brand-700 transition">All</a>
            @endif
        </div>
        @forelse ($topDepartments as $dept)
            <div class="mb-4 last:mb-0">
                <div class="flex items-center justify-between text-sm mb-1.5">
                    <span class="font-medium truncate pr-3 text-ink">{{ $dept->name }}</span>
                    <span class="text-slate-500 tabular-nums">{{ number_format($dept->students_count) }}</span>
                </div>
                <div class="h-2 rounded-full bg-slate-100 overflow-hidden">
                    <div class="h-full rounded-full bg-gradient-to-r from-brand-500 to-violet-500" style="width: {{ round($dept->students_count / $maxDept * 100) }}%"></div>
                </div>
            </div>
        @empty
            <p class="py-8 text-center text-sm text-slate-400">No department data yet.</p>
        @endforelse
    </div>
</div>
