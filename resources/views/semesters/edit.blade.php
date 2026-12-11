@extends('layouts.app')

@php
    $title = 'Edit Semester | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="mb-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-ink tracking-tight">Edit Semester</h1>
                <p class="text-slate-500 mt-1">Update {{ $semester->name }} details.</p>
            </div>
            <a href="{{ route('semesters.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 border border-slate-200 text-ink text-sm font-medium rounded-xl hover:bg-slate-50 hover:text-brand-600 transition-colors">
                <span>←</span> Back to Semesters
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

    <div class="max-w-3xl">
        <form method="POST" action="{{ route('semesters.update', $semester) }}">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="space-y-6">
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                        <div class="flex items-center gap-3 mb-5">
                            <div class="w-10 h-10 rounded-xl bg-brand-50 flex items-center justify-center text-brand-600 font-bold text-lg">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                            </div>
                            <div>
                                <h2 class="font-bold text-ink text-lg">Semester Information</h2>
                                <p class="text-xs text-slate-500">Basic details for this academic term.</p>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <label for="academic_year_id" class="block text-sm font-medium text-ink mb-1.5">Academic Year <span class="text-red-500">*</span></label>
                                <select name="academic_year_id" id="academic_year_id" required
                                    class="w-full px-4 py-3 border border-slate-200 rounded-xl text-ink placeholder-slate-400 focus:border-brand-600 focus:ring-1 focus:ring-brand-600 outline-none transition-all">
                                    @foreach ($years as $year)
                                        <option value="{{ $year->id }}" {{ old('academic_year_id', $semester->academic_year_id) == $year->id ? 'selected' : '' }}>
                                            {{ $year->year }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('academic_year_id')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="name" class="block text-sm font-medium text-ink mb-1.5">Semester Name <span class="text-red-500">*</span></label>
                                <input type="text" name="name" id="name" required
                                    value="{{ old('name', $semester->name) }}"
                                    class="w-full px-4 py-3 border border-slate-200 rounded-xl text-ink placeholder-slate-400 focus:border-brand-600 focus:ring-1 focus:ring-brand-600 outline-none transition-all">
                                @error('name')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="code" class="block text-sm font-medium text-ink mb-1.5">Code</label>
                                <input type="text" name="code" id="code"
                                    value="{{ old('code', $semester->code) }}"
                                    class="w-full px-4 py-3 border border-slate-200 rounded-xl text-ink placeholder-slate-400 focus:border-brand-600 focus:ring-1 focus:ring-brand-600 outline-none transition-all">
                                @error('code')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="description" class="block text-sm font-medium text-ink mb-1.5">Description</label>
                                <textarea name="description" id="description" rows="3"
                                    class="w-full px-4 py-3 border border-slate-200 rounded-xl text-ink placeholder-slate-400 focus:border-brand-600 focus:ring-1 focus:ring-brand-600 outline-none transition-all">{{ old('description', $semester->description) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                        <div class="flex items-center gap-3 mb-5">
                            <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center text-amber-600 font-bold text-lg">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            </div>
                            <div>
                                <h2 class="font-bold text-ink text-lg">Schedule</h2>
                                <p class="text-xs text-slate-500">Term start and end dates.</p>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <label for="semester_type" class="block text-sm font-medium text-ink mb-1.5">Semester Type <span class="text-red-500">*</span></label>
                                <select name="semester_type" id="semester_type" required
                                    class="w-full px-4 py-3 border border-slate-200 rounded-xl text-ink placeholder-slate-400 focus:border-brand-600 focus:ring-1 focus:ring-brand-600 outline-none transition-all">
                                    <option value="first" {{ old('semester_type', $semester->semester_type) === 'first' ? 'selected' : '' }}>First Semester</option>
                                    <option value="second" {{ old('semester_type', $semester->semester_type) === 'second' ? 'selected' : '' }}>Second Semester</option>
                                    <option value="summer" {{ old('semester_type', $semester->semester_type) === 'summer' ? 'selected' : '' }}>Summer Semester</option>
                                </select>
                                @error('semester_type')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="start_date" class="block text-sm font-medium text-ink mb-1.5">Start Date <span class="text-red-500">*</span></label>
                                <input type="date" name="start_date" id="start_date" required
                                    value="{{ old('start_date', $semester->start_date->format('Y-m-d')) }}"
                                    class="w-full px-4 py-3 border border-slate-200 rounded-xl text-ink placeholder-slate-400 focus:border-brand-600 focus:ring-1 focus:ring-brand-600 outline-none transition-all">
                                @error('start_date')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="end_date" class="block text-sm font-medium text-ink mb-1.5">End Date <span class="text-red-500">*</span></label>
                                <input type="date" name="end_date" id="end_date" required
                                    value="{{ old('end_date', $semester->end_date->format('Y-m-d')) }}"
                                    class="w-full px-4 py-3 border border-slate-200 rounded-xl text-ink placeholder-slate-400 focus:border-brand-600 focus:ring-1 focus:ring-brand-600 outline-none transition-all">
                                @error('end_date')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                        <div class="flex items-center gap-3 mb-5">
                            <div class="w-10 h-10 rounded-xl bg-brand-50 flex items-center justify-center text-brand-600 font-bold text-lg">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            </div>
                            <div>
                                <h2 class="font-bold text-ink text-lg">Activation</h2>
                                <p class="text-xs text-slate-500">Set this as the active semester.</p>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div class="flex items-center">
                                <input type="checkbox" name="is_active" id="is_active" {{ old('is_active', $semester->is_active) ? 'checked' : '' }}
                                    class="w-4 h-4 text-brand-600 rounded border-slate-300 focus:ring-brand-500">
                                <label for="is_active" class="ml-2 text-sm font-medium text-ink">Set as active semester</label>
                            </div>
                            <p class="text-xs text-slate-400 ml-6">Only one semester can be active at a time.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-8 flex items-center gap-3 lg:justify-end">
                <a href="{{ route('semesters.index') }}" class="px-5 py-3 border border-slate-200 text-slate-600 font-medium rounded-xl text-sm hover:bg-slate-50 hover:text-ink transition-colors">
                    Cancel
                </a>
                <button type="submit" class="flex-1 lg:flex-none px-6 py-3 bg-brand-600 text-white font-medium rounded-xl text-sm hover:bg-brand-700 shadow-sm shadow-brand-600/20 hover:shadow-brand-600/30 transition-all">
                    Update Semester
                </button>
            </div>
        </form>
    </div>
@endsection
