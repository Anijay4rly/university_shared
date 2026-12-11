@php
    $application = $application ?? null;
    $status = strtolower($application->status ?? 'pending');

    // Progress steps: submitted → under review → decision
    $steps = [
        ['Submitted',    'We received your application.'],
        ['Under review', 'Admissions staff are reviewing your details.'],
        ['Decision',     match ($status) {
            'approved', 'accepted' => 'Congratulations — you have been admitted!',
            'rejected', 'declined' => 'Unfortunately your application was not successful.',
            default                => 'You will be notified once a decision is made.',
        }],
    ];
    $currentStep = match ($status) {
        'approved', 'accepted', 'rejected', 'declined' => 3,
        'reviewing', 'under_review', 'in_review'       => 2,
        default                                        => 1,
    };
    $isRejected = in_array($status, ['rejected', 'declined']);

    $statusBadge = match (true) {
        in_array($status, ['approved', 'accepted']) => 'badge-emerald',
        $isRejected                                 => 'badge-red',
        default                                     => 'badge-amber',
    };
@endphp

@if (! $application)
    <!-- ===== No application yet ===== -->
    <div class="card-section text-center py-14 max-w-2xl mx-auto">
        <span class="mx-auto mb-5 grid place-items-center w-16 h-16 rounded-2xl bg-brand-50 text-brand-600">
            <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        </span>
        <h2 class="text-xl font-bold">You haven't applied yet</h2>
        <p class="text-slate-500 mt-2 max-w-md mx-auto">Start your application to join our academic community. It takes about five minutes.</p>
        @if (Route::has('apply'))
            <a href="{{ route('apply') }}" class="btn-primary mt-6">
                Start application
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5-5 5M6 12h12"/></svg>
            </a>
        @endif
    </div>
@else
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        <!-- ===== Status tracker ===== -->
        <div class="card-section xl:col-span-2">
            <div class="flex flex-wrap items-start justify-between gap-3 mb-8">
                <div>
                    <h2 class="font-bold text-lg">Application status</h2>
                    <p class="text-sm text-slate-500">Submitted {{ $application->created_at?->format('j F Y') }} · Ref #{{ str_pad($application->id, 5, '0', STR_PAD_LEFT) }}</p>
                </div>
                <span class="badge {{ $statusBadge }} capitalize !text-sm !px-3 !py-1">{{ str_replace('_', ' ', $status) }}</span>
            </div>

            <ol class="relative space-y-8">
                @foreach ($steps as $i => [$label, $desc])
                    @php
                        $n = $i + 1;
                        $done = $n < $currentStep || ($n === 3 && $currentStep === 3);
                        $active = $n === $currentStep && ! $done;
                        $failed = $n === 3 && $isRejected;
                    @endphp
                    <li class="relative flex gap-4">
                        @if (! $loop->last)
                            <span class="absolute left-5 top-11 -bottom-8 w-0.5 {{ $n < $currentStep ? 'bg-brand-500' : 'bg-slate-200' }}"></span>
                        @endif

                        <span class="relative z-10 grid place-items-center w-10 h-10 rounded-full shrink-0 text-sm font-bold
                            {{ $failed ? 'bg-red-500 text-white' : ($done ? 'bg-brand-600 text-white' : ($active ? 'bg-white border-2 border-brand-600 text-brand-600 ring-4 ring-brand-100' : 'bg-slate-100 text-slate-400')) }}">
                            @if ($failed)
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-width="2.5" d="M6 6l12 12M18 6L6 18"/></svg>
                            @elseif ($done)
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            @else
                                {{ $n }}
                            @endif
                        </span>

                        <div class="pt-1.5">
                            <p class="font-semibold {{ $done || $active ? 'text-ink' : 'text-slate-400' }}">{{ $label }}</p>
                            <p class="text-sm {{ $done || $active ? 'text-slate-500' : 'text-slate-400' }}">{{ $desc }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>

        <!-- ===== Details ===== -->
        <div class="space-y-6">
            <div class="card-section">
                <h2 class="font-bold mb-4">Your details</h2>
                <dl class="space-y-3 text-sm">
                    @foreach ([
                        'Name'     => trim(($application->first_name ?? '') . ' ' . ($application->last_name ?? '')),
                        'Email'    => $application->email,
                        'Phone'    => $application->phone,
                        'Course'   => $application->course_applied,
                        'Level'    => $application->level_applied ? $application->level_applied . ' Level' : null,
                        'Previous school' => $application->previous_school,
                    ] as $label => $value)
                        @if ($value)
                            <div class="flex justify-between gap-4">
                                <dt class="text-slate-500 shrink-0">{{ $label }}</dt>
                                <dd class="font-medium text-right truncate">{{ $value }}</dd>
                            </div>
                        @endif
                    @endforeach
                </dl>
            </div>

            <div class="flex items-start gap-3 p-4 rounded-2xl bg-brand-50 border border-brand-100">
                <svg class="w-5 h-5 shrink-0 text-brand-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <p class="text-sm text-brand-800">Any update to your application will appear here and be sent to <span class="font-semibold">{{ $application->email }}</span>.</p>
            </div>
        </div>
    </div>
@endif