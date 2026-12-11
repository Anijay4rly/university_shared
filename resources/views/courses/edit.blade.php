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
                            <label for="programmes" class="block text-sm font-medium text-ink mb-1.5">Programmes <span class="text-red-500">*</span></label>
                            <select name="programmes[]" id="programmes" multiple required
                                class="w-full px-4 py-3 border border-slate-200 rounded-lg text-ink placeholder-slate-400 focus:border-brand-600 focus:ring-1 focus:ring-brand-600 outline-none transition-all"
                                data-search>
                                @foreach ($programmes as $programme)
                                    @php
                                        $selProgrammeIds = old('programmes', $course->programmes->pluck('id')->toArray());
                                    @endphp
                                    <option value="{{ $programme->id }}" {{ in_array($programme->id, $selProgrammeIds) ? 'selected' : '' }}>
                                        {{ $programme->name }}
                                    </option>
                                @endforeach
                            </select>
                            <p class="text-xs text-slate-400 mt-1">Hold Ctrl/Cmd to select multiple programmes.</p>
                        </div>

                        <div class="mt-6">
                            <label class="block text-sm font-medium text-ink mb-2">Semesters per Programme</label>
                            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                                @foreach ($programmes as $programme)
                                    @php
                                        $sel = $course->programmes->firstWhere('id', $programme->id);
                                        $selSemester = $sel ? ($sel->pivot->semester_id ? \App\Models\Semester::find($sel->pivot->semester_id)->name : '') : '';
                                    @endphp
                                    <div>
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
    document.querySelectorAll('select[data-search]').forEach(function (select) {
        select.addEventListener('input', function () {
            const term = this.value.toLowerCase();
            Array.from(this.options).forEach(function (option) {
                option.style.display = option.value === '' || option.text.toLowerCase().includes(term) ? '' : 'none';
            });
        });
    });
</script>
@endpush
