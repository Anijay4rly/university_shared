@extends('layouts.app')

@php
    $title = 'Create Worker | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="section-header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">Create Worker</h1>
                <p class="section-subtitle">Add a new university staff member.</p>
            </div>
            <a href="{{ route('workers.index') }}" class="btn-secondary">
                <span>←</span> Back to Workers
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

    <div class="max-w-2xl">
        <form method="POST" action="{{ route('workers.store') }}">
            @csrf

            <div class="card-section mb-6">
                <div class="card-section-title">
                    <div class="card-icon bg-brand-50 text-brand-600">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                    </div>
                    <div>
                        <h2 class="font-bold text-ink text-lg">User Account</h2>
                        <p class="text-xs text-slate-500">Link this worker to a system user.</p>
                    </div>
                </div>

                <div>
                    <label for="user_id" class="form-label">User Account</label>
                    <select name="user_id" id="user_id" required
                        class="form-input {{ $errors->has('user_id') ? 'border-red-400' : '' }}">
                        <option value="">Select a user</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }} - {{ $user->email }}</option>
                        @endforeach
                    </select>
                    @error('user_id')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="space-y-2">
                    <label for="employee_id" class="form-label">Employee ID</label>
                    <input type="text" name="employee_id" id="employee_id" required
                        value="{{ old('employee_id') }}"
                        class="form-input {{ $errors->has('employee_id') ? 'border-red-400' : '' }}"
                        placeholder="e.g. EMP2024001">
                    @error('employee_id')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="department" class="form-label">Department</label>
                    <input type="text" name="department" id="department" required
                        value="{{ old('department') }}"
                        class="form-input {{ $errors->has('department') ? 'border-red-400' : '' }}"
                        placeholder="e.g. ICT, Finance, Registry">
                    @error('department')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="position" class="form-label">Position</label>
                    <input type="text" name="position" id="position" required
                        value="{{ old('position') }}"
                        class="form-input {{ $errors->has('position') ? 'border-red-400' : '' }}"
                        placeholder="e.g. System Administrator">
                    @error('position')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="phone" class="form-label">Phone</label>
                    <input type="text" name="phone" id="phone"
                        value="{{ old('phone') }}"
                        class="form-input {{ $errors->has('phone') ? 'border-red-400' : '' }}"
                        placeholder="e.g. +234 800 000 0000">
                    @error('phone')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="hire_date" class="form-label">Hire Date</label>
                    <input type="date" name="hire_date" id="hire_date"
                        value="{{ old('hire_date') }}"
                        class="form-input {{ $errors->has('hire_date') ? 'border-red-400' : '' }}">
                    @error('hire_date')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="salary" class="form-label">Salary</label>
                    <input type="text" name="salary" id="salary"
                        value="{{ old('salary') }}"
                        class="form-input {{ $errors->has('salary') ? 'border-red-400' : '' }}"
                        placeholder="e.g. 500000.00">
                    @error('salary')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="card-section mt-6">
                <div class="card-section-title">
                    <div class="card-icon bg-amber-50 text-amber-600">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                    </div>
                    <div>
                        <h2 class="font-bold text-ink text-lg">Contact Information</h2>
                        <p class="text-xs text-slate-500">Address and date of birth.</p>
                    </div>
                </div>

                <div class="space-y-2">
                    <label for="address" class="form-label">Address</label>
                    <textarea name="address" id="address" rows="3"
                        class="form-input {{ $errors->has('address') ? 'border-red-400' : '' }}">{{ old('address') }}</textarea>
                    @error('address')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="date_of_birth" class="form-label">Date of Birth</label>
                    <input type="date" name="date_of_birth" id="date_of_birth"
                        value="{{ old('date_of_birth') }}"
                        class="form-input {{ $errors->has('date_of_birth') ? 'border-red-400' : '' }}">
                    @error('date_of_birth')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="section-actions">
                <a href="{{ route('workers.index') }}" class="btn-secondary">
                    Cancel
                </a>
                <button type="submit" class="btn-primary">
                    Create Worker
                </button>
            </div>
        </form>
    </div>
@endsection
