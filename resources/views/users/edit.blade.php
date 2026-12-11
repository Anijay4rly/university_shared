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
            <div class="flex items-center gap-2 flex-wrap">
                <a href="{{ route('users.show', $user) }}" class="btn-secondary">
                    <i class="fas fa-eye"></i>
                    <span>View Profile</span>
                </a>
                <a href="{{ route('users.index') }}" class="btn-secondary">
                    <i class="fas fa-arrow-left"></i>
                    <span>Back to list</span>
                </a>
            </div>
        </div>
    </div>

    <div class="stat-card form-card">
        @if ($errors->any())
            <div class="form-alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('users.update', $user) }}">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="form-group">
                    <label for="name" class="form-label">Full Name <span class="req">*</span></label>
                    <input id="name" type="text" name="name" required value="{{ old('name', $user->name) }}"
                           class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}">
                    @error('name') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email Address <span class="req">*</span></label>
                    <input id="email" type="email" name="email" required value="{{ old('email', $user->email) }}"
                           class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}">
                    @error('email') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">New Password</label>
                    <input id="password" type="password" name="password"
                           placeholder="Leave blank to keep current password"
                           class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}">
                    @error('password') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Confirm New Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation"
                           placeholder="Repeat new password"
                           class="form-control">
                </div>
            </div>

            @php
                $selectedRoles = old('roles', $user->roles->pluck('id')->all());
            @endphp

            <div class="form-group" style="margin-top:16px;">
                <span class="form-label">Roles</span>
                <div class="flex flex-wrap gap-3" style="margin-top:6px;">
                    @forelse ($roles ?? [] as $role)
                        <label class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium text-ink" style="border:1px solid #e2e8f0;cursor:pointer;">
                            <input type="checkbox" name="roles[]" value="{{ $role->id }}"
                                   {{ in_array($role->id, $selectedRoles) ? 'checked' : '' }}>
                            <i class="fas fa-user-tag" style="color:#64748b;"></i>
                            <span>{{ $role->name }}</span>
                        </label>
                    @empty
                        <span class="text-xs text-slate-400">No roles available.</span>
                    @endforelse
                </div>
                @error('roles') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-actions">
                <a href="{{ route('users.index') }}" class="btn-secondary">
                    <i class="fas fa-times"></i>
                    <span>Cancel</span>
                </a>
                <button type="submit" class="btn-primary">
                    <i class="fas fa-save"></i>
                    <span>Update User</span>
                </button>
            </div>
        </form>
    </div>
@endsection