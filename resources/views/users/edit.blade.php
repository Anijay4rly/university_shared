@extends('layouts.app')

@php
    $title = 'Edit User | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="section-header mb-8">
        <h1 class="section-title">Edit User</h1>
        <p class="section-subtitle">Update {{ $user->name }}'s account and roles.</p>
        <a href="{{ route('users.index') }}" class="inline-flex items-center gap-1.5 mt-4 px-5 py-2.5 border border-[#e5e7eb] text-[#111827] text-sm font-medium rounded-lg hover:bg-[#f9fafb] transition-colors">
            <span>←</span> Back to Users
        </a>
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
        <form method="POST" action="{{ route('users.update', $user) }}">
            @csrf
            @method('PUT')

            <div class="mb-6">
                <label for="name" class="block text-sm font-medium text-[#111827] mb-2">Full Name</label>
                <input type="text" name="name" id="name" required
                    value="{{ old('name', $user->name) }}"
                    class="w-full px-4 py-2.5 border border-[#e5e7eb] rounded-lg text-[#111827] placeholder-[#6b7280] focus:border-[#2563eb] focus:ring-1 focus:ring-[#2563eb] outline-none transition-all"
                    placeholder="John Doe">
                @error('name')
                    <p class="mt-1.5 text-xs text-[#f53003]">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="email" class="block text-sm font-medium text-[#111827] mb-2">Email Address</label>
                <input type="email" name="email" id="email" required
                    value="{{ old('email', $user->email) }}"
                    class="w-full px-4 py-2.5 border border-[#e5e7eb] rounded-lg text-[#111827] placeholder-[#6b7280] focus:border-[#2563eb] focus:ring-1 focus:ring-[#2563eb] outline-none transition-all"
                    placeholder="john@university.edu">
                @error('email')
                    <p class="mt-1.5 text-xs text-[#f53003]">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="password" class="block text-sm font-medium text-[#111827] mb-2">New Password <span class="text-[#6b7280] font-normal text-xs">(leave blank to keep current)</span></label>
                <input type="password" name="password" id="password"
                    class="w-full px-4 py-2.5 border border-[#e5e7eb] rounded-lg text-[#111827] placeholder-[#6b7280] focus:border-[#2563eb] focus:ring-1 focus:ring-[#2563eb] outline-none transition-all"
                    placeholder="••••••••">
                @error('password')
                    <p class="mt-1.5 text-xs text-[#f53003]">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="password_confirmation" class="block text-sm font-medium text-[#111827] mb-2">Confirm New Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation"
                    class="w-full px-4 py-2.5 border border-[#e5e7eb] rounded-lg text-[#111827] placeholder-[#6b7280] focus:border-[#2563eb] focus:ring-1 focus:ring-[#2563eb] outline-none transition-all"
                    placeholder="••••••••">
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-[#111827] mb-3">Assign Roles</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                    @foreach ($roles as $role)
                        <label class="flex items-center gap-2 p-3 border border-[#e5e7eb] rounded-xl cursor-pointer hover:border-[#2563eb] hover:bg-[#eff6ff] transition-colors">
                            <input type="checkbox" name="roles[]" value="{{ $role->id }}" {{ in_array($role->id, $selectedRoleIds) ? 'checked' : '' }}
                                class="w-4 h-4 text-[#2563eb] border-[#e5e7eb] rounded focus:ring-[#2563eb]">
                            <span class="text-sm text-[#111827]">{{ $role->name }}</span>
                        </label>
                    @endforeach
                </div>
                @error('roles.*')
                    <p class="mt-1.5 text-xs text-[#f53003]">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="flex-1 px-5 py-2.5 bg-[#2563eb] text-white text-sm font-medium rounded-lg hover:bg-[#1d4ed8] transition-colors">
                    Update User
                </button>
                <a href="{{ route('users.index') }}" class="px-5 py-2.5 border border-[#e5e7eb] text-[#111827] text-sm font-medium rounded-lg hover:bg-[#f9fafb] transition-colors text-center">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
