@extends('layouts.app')

@php
    $title = 'Create User | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <style>
        .uc-grid-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px 24px;
        }
        .uc-grid-3 {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }
        .uc-field {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .uc-role-card {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 14px;
            border: 1.5px solid #cbd5e1;
            border-radius: 10px;
            background: #ffffff;
            cursor: pointer;
        }
        .uc-role-card:hover {
            border-color: #2563eb;
            background: #f8fafc;
        }
        .uc-role-card input[type="checkbox"] {
            width: 16px;
            height: 16px;
            margin: 0;
            accent-color: #2563eb;
            cursor: pointer;
        }
        .uc-helper-box {
            padding: 12px 14px;
            border-radius: 10px;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            font-size: 0.82rem;
            color: #475569;
        }
        input.form-input:-webkit-autofill,
        input.form-input:-webkit-autofill:hover,
        input.form-input:-webkit-autofill:focus {
            -webkit-box-shadow: 0 0 0 1000px #ffffff inset !important;
            -webkit-text-fill-color: #0f172a !important;
        }
        @media (max-width: 900px) {
            .uc-grid-3 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 680px) {
            .uc-grid-2, .uc-grid-3 { grid-template-columns: 1fr; }
        }
    </style>

    <div class="section-header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">Create User</h1>
                <p class="section-subtitle">Add a new user account and assign roles.</p>
            </div>
            <a href="{{ route('users.index') }}" class="btn-secondary" style="text-decoration:none;">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Users</span>
            </a>
        </div>
    </div>

    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-50 rounded-xl text-sm text-red-700" style="border:1px solid #fecaca;">
            <div class="flex items-center gap-2 font-semibold mb-1">
                <i class="fas fa-exclamation-circle"></i>
                <span>Please fix the following errors:</span>
            </div>
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="stat-card mb-6">
        <form method="POST" action="{{ route('users.store') }}">
            @csrf

            <div class="mb-5 pb-3" style="border-bottom:1px solid #e2e8f0;">
                <h2 class="font-bold text-ink text-lg flex items-center gap-2">
                    <i class="fas fa-user-circle text-brand-600"></i>
                    <span>Account Details</span>
                </h2>
                <p class="text-xs text-slate-500 mt-1">Enter login credentials and profile details for the user.</p>
            </div>

            <div class="uc-grid-2">
                <div class="uc-field">
                    <label for="name" class="form-label">Full Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" required
                           value="{{ old('name') }}"
                           placeholder="John Doe"
                           class="form-input {{ $errors->has('name') ? 'is-invalid' : '' }}">
                    @error('name')
                        <p class="text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="uc-field">
                    <label for="email" class="form-label">Email Address <span class="text-red-500">*</span></label>
                    <input type="email" name="email" id="email" required
                           value="{{ old('email') }}"
                           placeholder="john@university.edu"
                           class="form-input {{ $errors->has('email') ? 'is-invalid' : '' }}">
                    @error('email')
                        <p class="text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="uc-field">
                    <label for="password" class="form-label">Password <span class="text-red-500">*</span></label>
                    <input type="password" name="password" id="password" required
                           placeholder="••••••••"
                           class="form-input {{ $errors->has('password') ? 'is-invalid' : '' }}">
                    @error('password')
                        <p class="text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="uc-field">
                    <label for="password_confirmation" class="form-label">Confirm Password <span class="text-red-500">*</span></label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required
                           placeholder="••••••••"
                           class="form-input {{ $errors->has('password_confirmation') ? 'is-invalid' : '' }}">
                </div>
            </div>

            <div class="mt-6 pt-5" style="border-top:1px solid #e2e8f0;">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4">
                    <div>
                        <h2 class="font-bold text-ink text-lg flex items-center gap-2">
                            <i class="fas fa-user-shield text-amber-600"></i>
                            <span>Assign Roles</span>
                        </h2>
                        <p class="text-xs text-slate-500 mt-1">Select one or more roles for this user.</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" id="selectAllRolesBtn" class="btn-secondary">
                            <i class="fas fa-check-double"></i>
                            <span>Select All</span>
                        </button>
                        <button type="button" id="clearRolesBtn" class="btn-secondary">
                            <i class="fas fa-eraser"></i>
                            <span>Clear</span>
                        </button>
                    </div>
                </div>

                <div class="uc-grid-3">
                    @foreach ($roles as $role)
                        <label class="uc-role-card">
                            <input type="checkbox" name="roles[]" value="{{ $role->id }}" class="role-checkbox"
                                   {{ in_array($role->id, old('roles', [])) ? 'checked' : '' }}>
                            <span class="text-sm font-medium text-slate-700">{{ $role->name }}</span>
                        </label>
                    @endforeach
                </div>

                <div class="uc-helper-box mt-4 flex items-center gap-2">
                    <i class="fas fa-info-circle text-brand-600"></i>
                    <span>Tip: Use <strong>Select All</strong> or <strong>Clear</strong> above to manage role checkboxes quickly before saving.</span>
                </div>

                @error('roles.*')
                    <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-6 pt-5 flex items-center justify-end gap-3" style="border-top:1px solid #e2e8f0;">
                <a href="{{ route('users.index') }}" class="btn-secondary" style="text-decoration:none;">
                    <i class="fas fa-times"></i>
                    <span>Cancel</span>
                </a>
                <button type="submit" class="btn-primary">
                    <i class="fas fa-user-plus"></i>
                    <span>Create User</span>
                </button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const selectAllBtn = document.getElementById('selectAllRolesBtn');
            const clearBtn = document.getElementById('clearRolesBtn');
            const checkboxes = document.querySelectorAll('.role-checkbox');

            if (selectAllBtn) {
                selectAllBtn.addEventListener('click', function () {
                    checkboxes.forEach(cb => cb.checked = true);
                });
            }

            if (clearBtn) {
                clearBtn.addEventListener('click', function () {
                    checkboxes.forEach(cb => cb.checked = false);
                });
            }
        });
    </script>
@endsection