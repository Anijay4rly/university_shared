@extends('layouts.app')

@php
    $title = 'Edit Course | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="mb-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-ink tracking-tight">Edit Course</h1>
                <p class="text-slate-500 mt-1">Update {{ $course->name }} details.</p>
            </div>
            <a href="{{ route('courses.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 border border-slate-200 text-ink text-sm font-medium rounded-xl hover:bg-slate-50 hover:text-brand-600 transition-colors">
                <span>←</span> Back to Courses
            </a>
        </div>
    </div>

    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl text-red-800 text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="max-w-6xl mx-auto">
        <form method="POST" action="{{ route('courses.update', $course) }}">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="space-y-6">
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                        <div class="flex items-center gap-3 mb-5">
                            <div class="w-10 h-10 rounded-xl bg-brand-50 flex items-center justify-center text-brand-600 font-bold text-lg">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 10v2a2 2 0 002 2h2a2 2 0 002-2v2m0-6V4m6 6v10a2 2 0 002 2h2a2 2 0 002-2v6m-6-6h6" /></svg>
                            </div>
                            <div>
                                <h2 class="font-bold text-ink text-lg">Course Information</h2>
                                <p class="text-xs text-slate-500">Basic details for this course.</p>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <label for="name" class="block text-sm font-medium text-ink mb-1.5">Course Name <span class="text-red-500">*</span></label>
                                <input type="text" name="name" id="name" required
                                    value="{{ old('name', $course->name) }}"
                                    class="w-full px-4 py-3 border border-slate-200 rounded-xl text-ink placeholder-slate-400 focus:border-brand-600 focus:ring-1 focus:ring-brand-600 outline-none transition-all"
                                    placeholder="e.g. Introduction to Computer Science">
                                @error('name')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="code" class="block text-sm font-medium text-ink mb-1.5">Code <span class="text-red-500">*</span></label>
                                <input type="text" name="code" id="code" required
                                    value="{{ old('code', $course->code) }}"
                                    class="w-full px-4 py-3 border border-slate-200 rounded-xl text-ink placeholder-slate-400 focus:border-brand-600 focus:ring-1 focus:ring-brand-600 outline-none transition-all uppercase"
                                    placeholder="e.g. CS101">
                                @error('code')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="credit" class="block text-sm font-medium text-ink mb-1.5">Credit <span class="text-red-500">*</span></label>
                                <input type="number" name="credit" id="credit" required min="0"
                                    value="{{ old('credit', $course->credit) }}"
                                    class="w-full px-4 py-3 border border-slate-200 rounded-xl text-ink placeholder-slate-400 focus:border-brand-600 focus:ring-1 focus:ring-brand-600 outline-none transition-all"
                                    placeholder="e.g. 3">
                                @error('credit')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                        <div class="flex items-center gap-3 mb-5">
                            <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center text-amber-600 font-bold text-lg">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h12a2 2 0 012 2v2a2 2 0 01-2 2zm-2 4h-2m4 4h-2m-6 4h-2m4 4h-2m-6 4h-2m4 4h-2m-6 4h-2m4 4h-2m-6 4h-2m4 4h-2m-6 4h-2m4 4h-2m-6 4h-2m4 4h-2m-6 4h-2" /></svg>
                            </div>
                            <div>
                                <h2 class="font-bold text-ink text-lg">Programmes</h2>
                                <p class="text-xs text-slate-500">Select programmes offering this course.</p>
                            </div>
                        </div>

                        <div>
                            <label for="programmes-select" class="block text-sm font-medium text-ink mb-2">Programmes <span class="text-red-500">*</span></label>

                            <!-- Multi-select dropdown -->
                            <div class="relative" id="programmes-multi-select">
                                <button type="button" id="programmes-select-trigger" class="w-full flex items-center justify-between px-4 py-3 border border-slate-200 rounded-lg text-ink placeholder-slate-400 focus:border-brand-600 focus:ring-1 focus:ring-brand-600 outline-none transition-all bg-white cursor-pointer hover:border-brand-300" aria-expanded="false" aria-haspopup="listbox">
                                    <span id="programmes-select-tags" class="flex flex-wrap gap-1.5 max-w-[80%] overflow-hidden">
                                        <span class="text-xs text-slate-400 italic">Select programmes…</span>
                                    </span>
                                    <span class="text-slate-400" id="programmes-select-arrow">▼</span>
                                </button>

                                <div id="programmes-select-menu" class="absolute z-50 mt-2 w-full max-h-64 overflow-y-auto border border-slate-200 rounded-lg bg-white shadow-lg hidden">
                                    <div class="p-2">
                                        <input type="text" id="programmes-select-search" placeholder="Search programmes…"
                                            class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm text-ink placeholder-slate-400 focus:border-brand-600 focus:ring-1 focus:ring-brand-600 outline-none transition-all mb-2">
                                    </div>
                                    <div id="programmes-select-options" class="max-h-[300px] overflow-y-auto">
                                        @foreach ($programmes as $programme)
                                            @php
                                                $selProgrammeIds = old('programmes', $course->programmes->pluck('id')->toArray());
                                                $isSelected = in_array($programme->id, $selProgrammeIds);
                                                $sel = $course->programmes->firstWhere('id', $programme->id);
                                                $selSemester = $sel ? ($sel->pivot->semester_id ? \App\Models\Semester::find($sel->pivot->semester_id)->name : '') : '';
                                            @endphp
                                            <label class="flex items-center gap-3 px-3 py-2.5 cursor-pointer hover:bg-brand-50/50 group border-b border-slate-50/50 last:border-0 {{ $isSelected ? 'ring-1 ring-brand-200 bg-brand-50' : '' }}"
                                                data-value="{{ $programme->id }}"
                                                data-name="{{ strtolower($programme->name) }}">
                                                <input type="checkbox" name="programmes[]" value="{{ $programme->id }}"
                                                    {{ $isSelected ? 'checked' : '' }}
                                                    class="w-4 h-4 rounded text-brand-600 border-slate-300 focus:ring-brand-600 checked:bg-brand-600 checked:border-brand-600 flex-shrink-0 select-option"
                                                    data-value="{{ $programme->id }}">
                                                <span class="text-sm text-slate-700 group-hover:text-ink transition-colors flex-1">{{ $programme->name }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>

                                <input type="hidden" name="programmes_required" value="1">
                            </div>

                            <p class="text-xs text-slate-400 mt-2">Select one or more programmes offering this course.</p>
                        </div>

                        <!-- Semesters per Programme (shown only for selected programmes) -->
                        <div id="programme-semesters-section" class="mt-6 {{ $selProgrammeIds = old('programmes', $course->programmes->pluck('id')->toArray()); count($selProgrammeIds) ? '' : 'hidden' }}">
                            <label class="block text-sm font-medium text-ink mb-2">Semester per Selected Programme</label>
                            <div id="programme-semesters-grid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                                @foreach ($programmes as $programme)
                                    @php
                                        $selProgrammeIds = old('programmes', $course->programmes->pluck('id')->toArray());
                                        $isSelected = in_array($programme->id, $selProgrammeIds);
                                        $sel = $course->programmes->firstWhere('id', $programme->id);
                                        $selSemester = $sel ? ($sel->pivot->semester_id ? \App\Models\Semester::find($sel->pivot->semester_id)->name : '') : '';
                                    @endphp
                                    <div class="prog-sem-card {{ !$isSelected ? 'hidden' : '' }}" data-prog="{{ $programme->id }}">
                                        <label for="prog-sem-{{ $programme->id }}" class="block text-xs font-medium text-slate-500 mb-1">{{ $programme->name }} – Semester</label>
                                        <input type="text" name="programme_semesters[{{ $programme->id }}]"
                                            id="prog-sem-{{ $programme->id }}"
                                            value="{{ old('programme_semesters.' . $programme->id, $selSemester) }}"
                                            placeholder="e.g. First Semester"
                                            class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm text-ink placeholder-slate-400 focus:border-brand-600 focus:ring-1 focus:ring-brand-600 outline-none transition-all">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="bg-brand-50 rounded-2xl border border-brand-100 p-5">
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-xl bg-brand-100 flex items-center justify-center text-brand-600 flex-shrink-0">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-ink mb-1">Tip</p>
                                <p class="text-xs text-brand-700">Changes apply immediately to all related programmes.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-8 flex items-center gap-3 lg:justify-end">
                <a href="{{ route('courses.index') }}" class="px-5 py-3 border border-slate-200 text-slate-600 font-medium rounded-xl text-sm hover:bg-slate-50 hover:text-ink transition-colors">
                    Cancel
                </a>
                <button type="submit" class="flex-1 lg:flex-none px-6 py-3 bg-brand-600 text-white font-medium rounded-xl text-sm hover:bg-brand-700 shadow-sm shadow-brand-600/20 hover:shadow-brand-600/30 transition-all">
                    Update Course
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const wrap = document.getElementById('programmes-multi-select');
        if (!wrap) return;
        const trigger = document.getElementById('programmes-select-trigger');
        const tags = document.getElementById('programmes-select-tags');
        const menu = document.getElementById('programmes-select-menu');
        const search = document.getElementById('programmes-select-search');
        const options = menu.querySelectorAll('.select-option');
        const arrow = document.getElementById('programmes-select-arrow');
        const selected = new Set();
        const semSection = document.getElementById('programme-semesters-section');

        // Pre-populate selected set from checked checkboxes
        options.forEach(function (cb) {
            if (cb.checked) selected.add(cb.dataset.value);
        });

        function renderTags() {
            tags.innerHTML = '';
            if (selected.size === 0) {
                tags.innerHTML = '<span class="text-xs text-slate-400 italic">Select programmes…</span>';
                semSection.classList.add('hidden');
                document.querySelectorAll('.prog-sem-card').forEach(function (c) { c.classList.add('hidden'); });
                return;
            }
            tags.innerHTML = '';
            Array.from(selected).forEach(function (val) {
                const opt = document.querySelector('.select-option[data-value="' + val + '"]');
                const name = opt ? opt.closest('label').querySelector('span').textContent : val;
                const tag = document.createElement('span');
                tag.className = 'inline-flex items-center gap-1.5 px-2 py-1 bg-brand-100 text-brand-700 rounded-full text-xs font-medium border border-brand-200';
                tag.innerHTML = name + '<button type="button" class="ml-1 hover:text-brand-900" data-remove="' + val + '">✕</button>';
                tags.appendChild(tag);
            });

            document.querySelectorAll('.prog-sem-card').forEach(function (card) {
                card.classList.toggle('hidden', !selected.has(card.dataset.prog));
            });
            semSection.classList.remove('hidden');
        }

        trigger.addEventListener('click', function () {
            const open = menu.classList.toggle('hidden');
            trigger.setAttribute('aria-expanded', String(!open));
            if (!open) search.focus();
        });

        search.addEventListener('input', function () {
            const term = this.value.toLowerCase();
            options.forEach(function (cb) {
                const label = cb.closest('label');
                label.style.display = label.dataset.name.includes(term) ? '' : 'none';
            });
        });

        options.forEach(function (cb) {
            cb.addEventListener('change', function () {
                if (this.checked) selected.add(this.dataset.value);
                else selected.delete(this.dataset.value);
                renderTags();
            });
        });

        tags.addEventListener('click', function (e) {
            const btn = e.target.closest('button[data-remove]');
            if (!btn) return;
            const val = btn.dataset.remove;
            selected.delete(val);
            document.querySelector('.select-option[data-value="' + val + '"]').checked = false;
            renderTags();
        });

        document.addEventListener('click', function (e) {
            if (!wrap.contains(e.target)) {
                menu.classList.add('hidden');
                trigger.setAttribute('aria-expanded', 'false');
            }
        });

        renderTags();
    })();
</script>
@endpush
