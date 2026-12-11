@extends('layouts.app')

@php
    $title = 'Edit Course';

    // Semesters for the per-programme dropdowns (pass $semesters from the controller to avoid this query)
    $semesters = $semesters ?? \App\Models\Semester::orderBy('id')->get();

    // Currently selected programme IDs (old input wins after a failed submit)
    $selectedIds = collect(old('programmes', $course->programmes->pluck('id')->all()))
        ->map(fn ($id) => (string) $id)
        ->all();

    // programme_id => semester_id from the pivot table (one query, no N+1)
    $pivotSemesters = $course->programmes->pluck('pivot.semester_id', 'id');
@endphp

@section('content')
    <!-- Page header -->
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4 mb-8">
        <div>
            <nav class="flex items-center gap-1.5 text-xs text-slate-400 mb-2">
                <a href="{{ route('courses.index') }}" class="hover:text-slate-600">Courses</a>
                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <span class="text-slate-600 font-medium">{{ $course->code }}</span>
            </nav>
            <h1 class="section-title">Edit Course</h1>
            <p class="section-subtitle">Update the details of <span class="font-semibold text-slate-700">{{ $course->name }}</span>.</p>
        </div>
        <a href="{{ route('courses.index') }}" class="btn-secondary">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Back to Courses
        </a>
    </div>

    @if ($errors->any())
        <div class="mb-6 flex items-start gap-3 px-4 py-3.5 rounded-2xl border border-red-200 bg-red-50 text-sm text-red-800">
            <svg class="w-5 h-5 shrink-0 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <div>
                <p class="font-semibold">Please fix {{ $errors->count() === 1 ? 'the error' : 'the ' . $errors->count() . ' errors' }} below.</p>
                @if ($errors->has('programmes') || $errors->has('programmes.*'))
                    <p class="mt-0.5">{{ $errors->first('programmes') ?: $errors->first('programmes.*') }}</p>
                @endif
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('courses.update', $course) }}">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 xl:grid-cols-5 gap-6">

            <!-- ===== Left: course details ===== -->
            <div class="xl:col-span-2 space-y-6">
                <div class="card-section">
                    <div class="card-section-title">
                        <span class="card-icon bg-brand-50 text-brand-600">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        </span>
                        <div>
                            <h2 class="font-bold text-ink">Course information</h2>
                            <p class="text-xs text-slate-500">Basic details for this course.</p>
                        </div>
                    </div>

                    <div class="space-y-5">
                        <div>
                            <label for="name" class="form-label">Course name <span class="text-red-500">*</span></label>
                            <input type="text" name="name" id="name" required
                                value="{{ old('name', $course->name) }}"
                                placeholder="e.g. Introduction to Computer Science"
                                class="form-input @error('name') !border-red-400 @enderror">
                            @error('name') <p class="form-error">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="code" class="form-label">Code <span class="text-red-500">*</span></label>
                                <input type="text" name="code" id="code" required
                                    value="{{ old('code', $course->code) }}"
                                    placeholder="e.g. CS101"
                                    class="form-input uppercase font-mono @error('code') !border-red-400 @enderror">
                                @error('code') <p class="form-error">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="credit" class="form-label">Credits <span class="text-red-500">*</span></label>
                                <input type="number" name="credit" id="credit" required min="0" max="60" step="1"
                                    value="{{ old('credit', $course->credit) }}"
                                    placeholder="e.g. 3"
                                    class="form-input @error('credit') !border-red-400 @enderror">
                                @error('credit') <p class="form-error">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex items-start gap-3 p-4 rounded-2xl bg-brand-50 border border-brand-100">
                    <svg class="w-5 h-5 shrink-0 text-brand-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <p class="text-sm text-brand-800">Changes apply immediately to every programme that offers this course.</p>
                </div>
            </div>

            <!-- ===== Right: programmes ===== -->
            <div class="xl:col-span-3">
                <div class="card-section">
                    <div class="card-section-title justify-between">
                        <div class="flex items-center gap-3">
                            <span class="card-icon bg-amber-50 text-amber-600">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                            </span>
                            <div>
                                <h2 class="font-bold text-ink">Programmes</h2>
                                <p class="text-xs text-slate-500">Choose the programmes that offer this course and set the semester for each.</p>
                            </div>
                        </div>
                        <span id="programmes-count" class="badge badge-brand shrink-0">{{ count($selectedIds) }} selected</span>
                    </div>

                    <!-- Multi-select -->
                    <label id="programmes-label" class="form-label">Programmes <span class="text-red-500">*</span></label>
                    <div class="relative" id="programmes-multi-select">
                        <button type="button" id="programmes-trigger"
                            class="form-input flex items-center justify-between gap-3 text-left min-h-[3rem] cursor-pointer hover:border-slate-300 @error('programmes') !border-red-400 @enderror"
                            aria-haspopup="listbox" aria-expanded="false" aria-labelledby="programmes-label">
                            <span id="programmes-tags" class="flex flex-wrap gap-1.5 min-w-0"></span>
                            <svg id="programmes-arrow" class="w-4 h-4 shrink-0 text-slate-400 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>

                        <div id="programmes-menu" class="hidden absolute z-40 mt-2 w-full rounded-xl border border-slate-200 bg-white shadow-xl shadow-slate-900/10 overflow-hidden">
                            <div class="p-2 border-b border-slate-100">
                                <div class="relative">
                                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                    <input type="text" id="programmes-search" placeholder="Search programmes…" autocomplete="off"
                                        class="w-full pl-9 pr-3 py-2 rounded-lg bg-slate-50 border border-transparent text-sm focus:bg-white focus:border-brand-600 outline-none">
                                </div>
                                <div class="flex justify-between mt-2 px-1 text-xs">
                                    <button type="button" id="programmes-select-all" class="font-semibold text-brand-600 hover:underline">Select all</button>
                                    <button type="button" id="programmes-clear" class="font-semibold text-slate-500 hover:text-red-600">Clear</button>
                                </div>
                            </div>

                            <div id="programmes-options" class="max-h-64 overflow-y-auto scrollbar-thin py-1" role="listbox" aria-multiselectable="true">
                                @forelse ($programmes as $programme)
                                    @php $isSelected = in_array((string) $programme->id, $selectedIds, true); @endphp
                                    <label class="prog-option flex items-center gap-3 px-3 py-2.5 mx-1 rounded-lg cursor-pointer hover:bg-slate-50 transition"
                                           data-name="{{ \Illuminate\Support\Str::lower($programme->name) }}">
                                        <input type="checkbox" name="programmes[]" value="{{ $programme->id }}" {{ $isSelected ? 'checked' : '' }}
                                            class="prog-checkbox w-4 h-4 rounded border-slate-300 text-brand-600 focus:ring-brand-600 shrink-0">
                                        <span class="prog-name text-sm text-slate-700 flex-1">{{ $programme->name }}</span>
                                    </label>
                                @empty
                                    <p class="px-4 py-6 text-center text-sm text-slate-400">No programmes found. Create a programme first.</p>
                                @endforelse
                                <p id="programmes-no-match" class="hidden px-4 py-6 text-center text-sm text-slate-400">No programmes match your search.</p>
                            </div>
                        </div>
                    </div>
                    @error('programmes') <p class="form-error">{{ $message }}</p> @enderror

                    <!-- Semester per selected programme -->
                    <div id="semesters-section" class="mt-6 pt-6 border-t border-slate-100 {{ count($selectedIds) ? '' : 'hidden' }}">
                        <p class="form-label mb-3">Semester per programme</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach ($programmes as $programme)
                                @php
                                    $isSelected = in_array((string) $programme->id, $selectedIds, true);
                                    $current = old("programme_semesters.{$programme->id}", $pivotSemesters[$programme->id] ?? '');
                                @endphp
                                <div class="sem-card p-3 rounded-xl border border-slate-200 bg-slate-50/60 {{ $isSelected ? '' : 'hidden' }}" data-prog="{{ $programme->id }}">
                                    <label for="prog-sem-{{ $programme->id }}" class="block text-xs font-semibold text-slate-600 mb-1.5 truncate" title="{{ $programme->name }}">{{ $programme->name }}</label>
                                    <select name="programme_semesters[{{ $programme->id }}]" id="prog-sem-{{ $programme->id }}"
                                        {{ $isSelected ? '' : 'disabled' }}
                                        class="w-full px-3 py-2 rounded-lg border border-slate-200 bg-white text-sm focus:border-brand-600 focus:ring-4 focus:ring-brand-600/10 outline-none @error("programme_semesters.{$programme->id}") !border-red-400 @enderror">
                                        <option value="">— Select semester —</option>
                                        @foreach ($semesters as $semester)
                                            <option value="{{ $semester->id }}" {{ (string) $current === (string) $semester->id ? 'selected' : '' }}>{{ $semester->academicYear->year }} – {{ $semester->name }}@if (!empty($semester->semester_type)) ({{ ucfirst($semester->semester_type) }})@endif</option>
                                        @endforeach
                                    </select>
                                    @error("programme_semesters.{$programme->id}") <p class="form-error">{{ $message }}</p> @enderror
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="section-actions">
            <a href="{{ route('courses.index') }}" class="btn-secondary">Cancel</a>
            <button type="submit" class="btn-primary flex-1 lg:flex-none">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                Update Course
            </button>
        </div>
    </form>
@endsection

@push('scripts')
<script>
(function () {
    const wrap    = document.getElementById('programmes-multi-select');
    if (!wrap) return;

    const trigger = document.getElementById('programmes-trigger');
    const tags    = document.getElementById('programmes-tags');
    const menu    = document.getElementById('programmes-menu');
    const arrow   = document.getElementById('programmes-arrow');
    const search  = document.getElementById('programmes-search');
    const noMatch = document.getElementById('programmes-no-match');
    const count   = document.getElementById('programmes-count');
    const semSec  = document.getElementById('semesters-section');
    const boxes   = Array.from(wrap.querySelectorAll('.prog-checkbox'));

    const nameOf = (cb) => cb.closest('label').querySelector('.prog-name').textContent.trim();

    function render() {
        const checked = boxes.filter(cb => cb.checked);

        // Tags
        tags.replaceChildren();
        if (!checked.length) {
            const ph = document.createElement('span');
            ph.className = 'text-sm text-slate-400';
            ph.textContent = 'Select programmes…';
            tags.appendChild(ph);
        }
        checked.forEach(cb => {
            const tag = document.createElement('span');
            tag.className = 'inline-flex items-center gap-1 pl-2.5 pr-1 py-0.5 rounded-full bg-brand-50 border border-brand-200 text-brand-700 text-xs font-semibold';
            const label = document.createElement('span');
            label.textContent = nameOf(cb);
            const x = document.createElement('span');
            x.setAttribute('role', 'button');
            x.setAttribute('aria-label', 'Remove ' + nameOf(cb));
            x.dataset.remove = cb.value;
            x.className = 'grid place-items-center w-4 h-4 rounded-full hover:bg-brand-200 cursor-pointer';
            x.innerHTML = '<svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-width="3" d="M6 6l12 12M18 6L6 18"/></svg>';
            tag.append(label, x);
            tags.appendChild(tag);
        });

        // Option highlight
        boxes.forEach(cb => cb.closest('label').classList.toggle('bg-brand-50', cb.checked));

        // Counter
        count.textContent = checked.length + ' selected';

        // Semester cards: show + enable only for selected programmes
        const ids = new Set(checked.map(cb => cb.value));
        document.querySelectorAll('.sem-card').forEach(card => {
            const on = ids.has(card.dataset.prog);
            card.classList.toggle('hidden', !on);
            card.querySelector('select').disabled = !on;
        });
        semSec.classList.toggle('hidden', ids.size === 0);
    }

    function setOpen(open) {
        menu.classList.toggle('hidden', !open);
        trigger.setAttribute('aria-expanded', String(open));
        arrow.classList.toggle('rotate-180', open);
        if (open) search.focus();
    }

    trigger.addEventListener('click', (e) => {
        // Clicking a tag's × removes it instead of toggling the menu
        const rm = e.target.closest('[data-remove]');
        if (rm) {
            const cb = boxes.find(b => b.value === rm.dataset.remove);
            if (cb) cb.checked = false;
            render();
            return;
        }
        setOpen(menu.classList.contains('hidden'));
    });

    search.addEventListener('input', () => {
        const term = search.value.trim().toLowerCase();
        let visible = 0;
        wrap.querySelectorAll('.prog-option').forEach(opt => {
            const show = opt.dataset.name.includes(term);
            opt.classList.toggle('hidden', !show);
            if (show) visible++;
        });
        noMatch.classList.toggle('hidden', visible > 0 || !boxes.length);
    });

    document.getElementById('programmes-select-all').addEventListener('click', () => {
        wrap.querySelectorAll('.prog-option:not(.hidden) .prog-checkbox').forEach(cb => cb.checked = true);
        render();
    });
    document.getElementById('programmes-clear').addEventListener('click', () => {
        boxes.forEach(cb => cb.checked = false);
        render();
    });

    boxes.forEach(cb => cb.addEventListener('change', render));

    document.addEventListener('click', (e) => { if (!wrap.contains(e.target)) setOpen(false); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') setOpen(false); });

    render();
})();
</script>
@endpush