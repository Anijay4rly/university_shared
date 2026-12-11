@extends('layouts.app')

@php
    $title = 'Edit Worker | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="section-header mb-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">Edit Worker</h1>
                <p class="section-subtitle">Update {{ $worker->employee_id }}'s record.</p>
            </div>
            <a href="{{ route('workers.index') }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 border border-[#e5e7eb] text-[#111827] text-sm font-medium rounded-lg hover:bg-[#f9fafb] transition-colors">
                <span>←</span> Back to Workers
            </a>
        </div>
    </div>

    @if ($errors->any())
        <div class="mb-6 p-4 bg-[#fef2f2] border border-[#fecaca] rounded-xl text-[#991b1b] text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="stat-card max-w-2xl">
        <form method="POST" action="{{ route('workers.update', $worker) }}">
            @csrf
            @method('PUT')

            <div class="mb-6">
                <label for="user_id" class="block text-sm font-medium text-[#111827] mb-2">User Account</label>
                <select name="user_id" id="user_id" required
                    class="w-full px-4 py-2.5 border border-[#e5e7eb] rounded-lg text-[#111827] focus:border-[#2563eb] focus:ring-1 focus:ring-[#2563eb] outline-none transition-all">
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" {{ $worker->user_id == $user->id ? 'selected' : '' }}>
                            {{ $user->name }} - {{ $user->email }}
                        </option>
                    @endforeach
                </select>
                @error('user_id')
                    <p class="mt-1.5 text-xs text-[#f53003]">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="mb-6">
                    <label for="employee_id" class="block text-sm font-medium text-[#111827] mb-2">Employee ID</label>
                    <input type="text" name="employee_id" id="employee_id" required
                        value="{{ old('employee_id', $worker->employee_id) }}"
                        class="w-full px-4 py-2.5 border border-[#e5e7eb] rounded-lg text-[#111827] placeholder-[#6b7280] focus:border-[#2563eb] focus:ring-1 focus:ring-[#2563eb] outline-none transition-all">
                    @error('employee_id')
                        <p class="mt-1.5 text-xs text-[#f53003]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="department" class="block text-sm font-medium text-[#111827] mb-2">Department</label>
                    <input type="text" name="department" id="department" required
                        value="{{ old('department', $worker->department) }}"
                        class="w-full px-4 py-2.5 border border-[#e5e7eb] rounded-lg text-[#111827] placeholder-[#6b7280] focus:border-[#2563eb] focus:ring-1 focus:ring-[#2563eb] outline-none transition-all">
                    @error('department')
                        <p class="mt-1.5 text-xs text-[#f53003]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="position" class="block text-sm font-medium text-[#111827] mb-2">Position</label>
                    <input type="text" name="position" id="position" required
                        value="{{ old('position', $worker->position) }}"
                        class="w-full px-4 py-2.5 border border-[#e5e7eb] rounded-lg text-[#111827] placeholder-[#6b7280] focus:border-[#2563eb] focus:ring-1 focus:ring-[#2563eb] outline-none transition-all">
                    @error('position')
                        <p class="mt-1.5 text-xs text-[#f53003]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="phone" class="block text-sm font-medium text-[#111827] mb-2">Phone</label>
                    <input type="text" name="phone" id="phone"
                        value="{{ old('phone', $worker->phone) }}"
                        class="w-full px-4 py-2.5 border border-[#e5e7eb] rounded-lg text-[#111827] placeholder-[#6b7280] focus:border-[#2563eb] focus:ring-1 focus:ring-[#2563eb] outline-none transition-all">
                    @error('phone')
                        <p class="mt-1.5 text-xs text-[#f53003]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="hire_date" class="block text-sm font-medium text-[#111827] mb-2">Hire Date</label>
                    <input type="date" name="hire_date" id="hire_date"
                        value="{{ old('hire_date', $worker->hire_date) }}"
                        class="w-full px-4 py-2.5 border border-[#e5e7eb] rounded-lg text-[#111827] focus:border-[#2563eb] focus:ring-1 focus:ring-[#2563eb] outline-none transition-all">
                    @error('hire_date')
                        <p class="mt-1.5 text-xs text-[#f53003]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="salary" class="block text-sm font-medium text-[#111827] mb-2">Salary</label>
                    <input type="text" name="salary" id="salary"
                        value="{{ old('salary', $worker->salary) }}"
                        class="w-full px-4 py-2.5 border border-[#e5e7eb] rounded-lg text-[#111827] placeholder-[#6b7280] focus:border-[#2563eb] focus:ring-1 focus:ring-[#2563eb] outline-none transition-all">
                    @error('salary')
                        <p class="mt-1.5 text-xs text-[#f53003]">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mb-6">
                <label for="address" class="block text-sm font-medium text-[#111827] mb-2">Address</label>
                <textarea name="address" id="address" rows="3"
                    class="w-full px-4 py-2.5 border border-[#e5e7eb] rounded-lg text-[#111827] placeholder-[#6b7280] focus:border-[#2563eb] focus:ring-1 focus:ring-[#2563eb] outline-none transition-all">{{ old('address', $worker->address) }}</textarea>
            </div>

            <div class="mb-6">
                <label for="date_of_birth" class="block text-sm font-medium text-[#111827] mb-2">Date of Birth</label>
                <input type="date" name="date_of_birth" id="date_of_birth"
                    value="{{ old('date_of_birth', $worker->date_of_birth) }}"
                    class="w-full px-4 py-2.5 border border-[#e5e7eb] rounded-lg text-[#111827] focus:border-[#2563eb] focus:ring-1 focus:ring-[#2563eb] outline-none transition-all">
                @error('date_of_birth')
                    <p class="mt-1.5 text-xs text-[#f53003]">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="flex-1 px-5 py-2.5 bg-[#2563eb] text-white text-sm font-medium rounded-lg hover:bg-[#1d4ed8] transition-colors">
                    Update Worker
                </button>
                <a href="{{ route('workers.index') }}" class="px-5 py-2.5 border border-[#e5e7eb] text-[#111827] text-sm font-medium rounded-lg hover:bg-[#f9fafb] transition-colors text-center">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
