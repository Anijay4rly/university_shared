@extends('layouts.app')

@php
    $title = 'Create Course | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="section-header mb-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">Create Course</h1>
                <p class="section-subtitle">Add a new academic course.</p>
            </div>
            <a href="{{ route('courses.index') }}" class="btn-secondary">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                Back to Courses
            </a>
        </div>
    </div>

    <div class="stat-card mx-auto max-w-3xl">
        <form method="POST" action="{{ route('courses.store') }}">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-ink mb-1">Course Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                        class="form-input w-full" placeholder="e.g. Introduction to Computer Science">
                    @error('name')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-ink mb-1">Code <span class="text-red-500">*</span></label>
                    <input type="text" name="code" value="{{ old('code') }}" required
                        class="form-input w-full uppercase" placeholder="e.g. CS101">
                    @error('code')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-ink mb-1">Credit <span class="text-red-500">*</span></label>
                    <input type="number" name="credit" value="{{ old('credit') }}" required min="0"
                        class="form-input w-full" placeholder="e.g. 3">
                    @error('credit')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="col-span-full">
                    <label class="block text-sm font-medium text-ink mb-1">Programmes</label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                        @foreach ($programmes as $programme)
                            <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 cursor-pointer hover:border-brand-300 hover:bg-brand-50 transition-colors group">
                                <input type="checkbox" name="programmes[]" value="{{ $programme->id }}"
                                    class="w-4 h-4 rounded text-brand-600 border-slate-300 focus:ring-brand-600 checked:bg-brand-600 checked:border-brand-600">
                                <span class="text-sm text-slate-600 group-hover:text-ink transition-colors">{{ $programme->name }}</span>
                            </label>
                        @endforeach
                    </div>
                    <p class="mt-1 text-xs text-slate-400">Select programmes offering this course.</p>
                </div>
            </div>

            <div class="mt-8 flex justify-end">
                <button type="submit" class="btn-primary px-8">Create Course</button>
            </div>
        </form>
    </div>
@endsection
