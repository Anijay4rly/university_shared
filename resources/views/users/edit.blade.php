@extends('layouts.app')

@php
    $title = 'Edit User | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="section-header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">Edit User</h1>
                <p class="section-subtitle">Update {{ $user->name }}'s account and roles.</p>
            </div>
            <a href="{{ route('users.index') }}" class="btn-secondary">
                <span>←</span> Back to Users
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
        <form method="POST" action="{{ route('users.update', $user) }}">
            @csrf
            @method('PUT')

            <div class="card-section max-w-lg">
                <div class="card-section-title">
                    <div class="card-icon bg-brand-50 text-brand-600">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                    </div>
                    <div>
                        <h2 class="font-bold text-ink text-lg">Account Information</h2>
                        <p class="text-xs text-slate-500">Update the user's login credentials.</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <label for="name" class="form-label">Full Name</label>
                        <input type="text" name="name" id="name" required
                            value="{{ old('name', $user->name) }}"
                            class="form-input {{ $errors->has('name') ? 'border-red-400' : '' }}"
                            placeholder="John Doe">
                        @error('name')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" name="email" id="email" required
                            value="{{ old('email', $user->email) }}"
                            class="form-input {{ $errors->has('email') ? 'border-red-400' : '' }}"
                            placeholder="john@university.edu">
                        @error('email')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="form-label">New Password <span class="text-slate-400 font-normal text-xs">(leave blank to keep current)</span></label>
                        <input type="password" name="password" id="password"
                            class="form-input {{ $errors->has('password') ? 'border-red-400' : '' }}"
                            placeholder="••••••••">
                        @error('password')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="form-label">Confirm New Password</label>
                        <input type="password" name="password_confirmation" id="password_confirmation"
                            class="form-input {{ $errors->has('password_confirmation') ? 'border-red-400' : '' }}"
                            placeholder="••••••••">
                    </div>
                </div>
            </div>

            <div class="card-section mt-6 max-w-lg">
                <div class="card-section-title">
                    <div class="card-icon bg-amber-50 text-amber-600">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                    <div>
                        <h2 class="font-bold text-ink text-lg">Assign Roles</h2>
                        <p class="text-xs text-slate-500">Select one or more roles for this user.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                    @foreach ($roles as $role)
                        <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 cursor-pointer hover:border-brand-300 hover:bg-brand-50 transition-colors group">
                            <input type="checkbox" name="roles[]" value="{{ $role->id }}" {{ in_array($role->id, $selectedRoleIds) ? 'checked' : '' }}
                                class="w-4 h-4 rounded text-brand-600 border-slate-300 focus:ring-brand-600 checked:bg-brand-600 checked:border-brand-600">
                            <span class="text-sm text-slate-600 group-hover:text-ink transition-colors">{{ $role->name }}</span>
                        </label>
                    @endforeach
                </div>
                @error('roles.*')
                    <p class="form-error mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="section-actions">
                <a href="{{ route('users.index') }}" class="btn-secondary">
                    Cancel
                </a>
                <button type="submit" class="btn-primary">
                    Update User
                </button>
            </div>
        </form>
    </div>
@endsection
