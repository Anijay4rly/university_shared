@extends('layouts.app')

@php
    $title = 'Edit Programme | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="mb-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-ink tracking-tight">Edit Programme</h1>
                <p class="text-slate-500 mt-1">Update {{ $programme->name }} details.</p>
            </div>
            <a href="{{ route('programmes.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 border border-slate-200 text-ink text-sm font-medium rounded-xl hover:bg-slate-50 hover:text-brand-600 transition-colors">
                <span>←</span> Back to Programmes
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

    <div class="max-w-6xl">
        <form method="POST" action="{{ route('programmes.update', $programme) }}">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="space-y-6">
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                        <div class="flex items-center gap-3 mb-5">
                            <div class="w-10 h-10 rounded-xl bg-brand-50 flex items-center justify-center text-brand-600 font-bold text-lg">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h12a2 2 0 012 2v2a2 2 0 01-2 2zm-2 4h-2m4 4h-2m-6 4h-2m4 4h-2m-6 4h-2m4 4h-2m-6 4h-2m4 4h-2m-6 4h-2m4 4h-2m-6 4h-2m4 4h-2m-6 4h-2" /></svg>
                            </div>
                            <div>
                                <h2 class="font-bold text-ink text-lg">Programme Information</h2>
                                <p class="text-xs text-slate-500">Basic details for this programme.</p>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <label for="name" class="block text-sm font-medium text-ink mb-1.5">Programme Name <span class="text-red-500">*</span></label>
                                <input type="text" name="name" id="name" required
                                    value="{{ old('name', $programme->name) }}"
                                    class="w-full px-4 py-3 border border-slate-200 rounded-xl text-ink placeholder-slate-400 focus:border-brand-600 focus:ring-1 focus:ring-brand-600 outline-none transition-all"
                                    placeholder="e.g. Computer Science">
                                @error('name')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="code" class="block text-sm font-medium text-ink mb-1.5">Code <span class="text-red-500">*</span></label>
                                <input type="text" name="code" id="code" required
                                    value="{{ old('code', $programme->code) }}"
                                    class="w-full px-4 py-3 border border-slate-200 rounded-xl text-ink placeholder-slate-400 focus:border-brand-600 focus:ring-1 focus:ring-brand-600 outline-none transition-all uppercase"
                                    placeholder="e.g. CS">
                                @error('code')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="description" class="block text-sm font-medium text-ink mb-1.5">Description</label>
                                <textarea name="description" id="description" rows="4"
                                    class="w-full px-4 py-3 border border-slate-200 rounded-xl text-ink placeholder-slate-400 focus:border-brand-600 focus:ring-1 focus:ring-brand-600 outline-none transition-all">{{ old('description', $programme->description) }}</textarea>
                                @error('description')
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
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                            </div>
                            <div>
                                <h2 class="font-bold text-ink text-lg">Department</h2>
                                <p class="text-xs text-slate-500">Select the department offering this programme.</p>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <label for="department_id" class="block text-sm font-medium text-ink mb-1.5">Department <span class="text-red-500">*</span></label>
                                <select name="department_id" id="department_id" required
                                    class="w-full px-4 py-3 border border-slate-200 rounded-xl text-ink placeholder-slate-400 focus:border-brand-600 focus:ring-1 focus:ring-brand-600 outline-none transition-all">
                                    <option value="">Select a department</option>
                                    @foreach ($departments as $department)
                                        <option value="{{ $department->id }}" {{ old('department_id', $programme->department_id) == $department->id ? 'selected' : '' }}>
                                            {{ $department->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('department_id')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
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
                                <p class="text-xs text-brand-700">A programme belongs to one department.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-8 flex items-center gap-3 lg:justify-end">
                <a href="{{ route('programmes.index') }}" class="px-5 py-3 border border-slate-200 text-slate-600 font-medium rounded-xl text-sm hover:bg-slate-50 hover:text-ink transition-colors">
                    Cancel
                </a>
                <button type="submit" class="flex-1 lg:flex-none px-6 py-3 bg-brand-600 text-white font-medium rounded-xl text-sm hover:bg-brand-700 shadow-sm shadow-brand-600/20 hover:shadow-brand-600/30 transition-all">
                    Update Programme
                </button>
            </div>
        </form>
    </div>
@endsection
