@php
    $appStats = $appStats ?? ['total' => 0, 'pending' => 0, 'approved' => 0, 'rejected' => 0, 'today' => 0];
    $pendingApplications = $pendingApplications ?? collect();
    $applicationsByMonth = $applicationsByMonth ?? [];
    $maxMonth = max(1, ...array_values($applicationsByMonth ?: [0]));

    $decided = $appStats['approved'] + $appStats['rejected'];
    $approvalRate = $decided ? round($appStats['approved'] / $decided * 100) : 0;

    $cards = [
        ['Total applications', $appStats['total'],    'bg-brand-50 text-brand-600',     'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
        ['Pending review',     $appStats['pending'],  'bg-amber-50 text-amber-600',     'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
        ['Approved',           $appStats['approved'], 'bg-emerald-50 text-emerald-600', 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
        ['Rejected',           $appStats['rejected'], 'bg-red-50 text-red-600',         'M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z'],
    ];
@endphp

<!-- ===== Status cards ===== -->
<div class="grid grid-cols-2 xl:grid-cols-4 gap-4 lg:gap-6 mb-6">
    @foreach ($cards as [$label, $value, $tone, $icon])
        <div class="stat-card p-5 lg:p-6">
            <span class="grid place-items-center w-11 h-11 rounded-xl mb-4 {{ $tone }}">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $icon }}"/></svg>
            </span>
            <p class="text-2xl lg:text-3xl font-extrabold tracking-tight tabular-nums">{{ number_format($value) }}</p>
            <p class="text-sm text-slate-500 mt-1">{{ $label }}</p>
        </div>
    @endforeach
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    <!-- ===== Review queue ===== -->
    <div class="stat-card xl:col-span-2 overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
            <div>
                <h2 class="font-bold">Review queue</h2>
                <p class="text-xs text-slate-500">Oldest pending applications first</p>
            </div>
            @if (Route::has('applications.index'))
                <a href="{{ route('applications.index', ['status' => 'pending']) }}" class="text-sm font-semibold text-brand-600 hover:underline">View all</a>
            @endif
        </div>

        @forelse ($pendingApplications as $app)
            <div class="flex items-center gap-4 px-6 py-4 border-b border-slate-100 last:border-0 hover:bg-slate-50/70">
                <span class="grid place-items-center w-10 h-10 rounded-full bg-amber-50 text-amber-700 text-xs font-bold shrink-0">
                    {{ mb_strtoupper(mb_substr($app->first_name ?? '?', 0, 1) . mb_substr($app->last_name ?? '', 0, 1)) }}
                </span>
                <div class="min-w-0 flex-1">
                    <p class="font-semibold truncate">{{ $app->first_name }} {{ $app->last_name }}</p>
                    <p class="text-xs text-slate-500 truncate">
                        {{ $app->course_applied ?? '—' }}
                        @if ($app->level_applied) · {{ $app->level_applied }} Level @endif
                    </p>
                </div>
                <span class="hidden sm:block text-xs text-slate-400 whitespace-nowrap">{{ $app->created_at?->diffForHumans() }}</span>
                @if (Route::has('applications.show'))
                    <a href="{{ route('applications.show', $app) }}" class="btn-secondary !py-2 !px-3 !text-xs">Review</a>
                @endif
            </div>
        @empty
            <div class="px-6 py-14 text-center">
                <span class="mx-auto mb-3 grid place-items-center w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-500">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </span>
                <p class="font-semibold">All caught up</p>
                <p class="text-sm text-slate-500">There are no applications waiting for review.</p>
            </div>
        @endforelse
    </div>

    <!-- ===== Side panels ===== -->
    <div class="space-y-6">
        <div class="card-section">
            <h2 class="font-bold mb-4">Today</h2>
            <div class="flex items-baseline gap-2">
                <p class="text-4xl font-extrabold tabular-nums">{{ number_format($appStats['today']) }}</p>
                <p class="text-sm text-slate-500">new {{ \Illuminate\Support\Str::plural('application', $appStats['today']) }}</p>
            </div>

            <div class="mt-6">
                <div class="flex items-center justify-between text-sm mb-1.5">
                    <span class="text-slate-500">Approval rate</span>
                    <span class="font-bold tabular-nums">{{ $approvalRate }}%</span>
                </div>
                <div class="h-2 rounded-full bg-slate-100 overflow-hidden">
                    <div class="h-full rounded-full bg-emerald-500" style="width: {{ $approvalRate }}%"></div>
                </div>
                <p class="text-xs text-slate-400 mt-1.5">Of {{ number_format($decided) }} decided applications</p>
            </div>
        </div>

        <div class="card-section">
            <h2 class="font-bold mb-1">Applications</h2>
            <p class="text-xs text-slate-500 mb-5">Last 6 months</p>
            <div class="flex items-end gap-2 h-32">
                @foreach ($applicationsByMonth as $month => $total)
                    <div class="flex-1 h-full flex flex-col items-center justify-end gap-1.5" title="{{ $month }}: {{ $total }}">
                        <div class="w-full rounded-t-md bg-gradient-to-t from-amber-500 to-amber-300" style="height: {{ max(4, round($total / $maxMonth * 100)) }}%"></div>
                        <span class="text-[10px] text-slate-500">{{ $month }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>