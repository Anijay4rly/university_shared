@extends('layouts.app')

@php
    $title = 'Edit Worker | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="section-header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">Edit Worker</h1>
                <p class="section-subtitle">Update {{ $worker->employee_id }}'s employment record.</p>
            </div>
            <div class="flex items-center gap-2 flex-wrap">
                <a href="{{ route('workers.show', $worker) }}" class="btn-secondary">
                    <i class="fas fa-eye"></i>
                    <span>View Details</span>
                </a>
                <a href="{{ route('workers.index') }}" class="btn-secondary">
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

        <form method="POST" action="{{ route('workers.update', $worker) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="form-group">
                    <label for="user_id" class="form-label">User Account <span class="req">*</span></label>
                    <select id="user_id" name="user_id" required class="form-control {{ $errors->has('user_id') ? 'is-invalid' : '' }}">
                        <option value="">-- Select User --</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" {{ (string) old('user_id', $worker->user_id) === (string) $user->id ? 'selected' : '' }}>
                                {{ $user->name }} ({{ $user->email }})
                            </option>
                        @endforeach
                    </select>
                    @error('user_id') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="employee_id" class="form-label">Employee ID <span class="req">*</span></label>
                    <input id="employee_id" type="text" name="employee_id" required value="{{ old('employee_id', $worker->employee_id) }}"
                           placeholder="e.g. EMP-001"
                           class="form-control {{ $errors->has('employee_id') ? 'is-invalid' : '' }}">
                    @error('employee_id') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="department" class="form-label">Department <span class="req">*</span></label>
                    <input id="department" type="text" name="department" required value="{{ old('department', $worker->department) }}"
                           placeholder="e.g. Computer Science"
                           class="form-control {{ $errors->has('department') ? 'is-invalid' : '' }}">
                    @error('department') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="position" class="form-label">Position <span class="req">*</span></label>
                    <input id="position" type="text" name="position" required value="{{ old('position', $worker->position) }}"
                           placeholder="e.g. Lecturer / ICT Officer"
                           class="form-control {{ $errors->has('position') ? 'is-invalid' : '' }}">
                    @error('position') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="contract_duration" class="form-label">Contract Duration</label>
                    <input id="contract_duration" type="text" name="contract_duration" list="contractDurationOptions"
                           value="{{ old('contract_duration', $worker->contract_duration) }}"
                           placeholder="e.g. 2 Years or Permanent"
                           class="form-control {{ $errors->has('contract_duration') ? 'is-invalid' : '' }}">
                    <datalist id="contractDurationOptions">
                        <option value="6 Months">
                        <option value="1 Year">
                        <option value="2 Years">
                        <option value="3 Years">
                        <option value="5 Years">
                        <option value="Permanent">
                    </datalist>
                    @error('contract_duration') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="passport" class="form-label">Passport</label>
                    <input id="passport" type="file" name="passport"
                           accept=".pdf,.jpg,.jpeg,.png,.doc,.docx"
                           class="form-control {{ $errors->has('passport') ? 'is-invalid' : '' }}"
                           style="padding-top:6px;">
                    @if (!empty($worker->passport))
                        <div class="text-xs text-slate-600 flex items-center gap-3 flex-wrap" style="margin-top:4px;">
                            <a href="{{ route('workers.passport.download', $worker) }}" class="text-brand-600 font-medium inline-flex items-center gap-1">
                                <i class="fas fa-download"></i>
                                <span>Download Passport</span>
                            </a>
                            <a href="{{ asset('storage/' . $worker->passport) }}" target="_blank" rel="noopener noreferrer" class="text-slate-600 inline-flex items-center gap-1">
                                <i class="fas fa-external-link-alt"></i>
                                <span>Open File</span>
                            </a>
                        </div>
                    @else
                        <div class="text-xs text-slate-500">PDF, JPG, PNG, DOC, DOCX (max 5 MB).</div>
                    @endif
                    @error('passport') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="certificate" class="form-label">Upload Certificate</label>
                    <input id="certificate" type="file" name="certificate"
                           accept=".pdf,.jpg,.jpeg,.png,.doc,.docx"
                           class="form-control {{ $errors->has('certificate') ? 'is-invalid' : '' }}"
                           style="padding-top:6px;">
                    @if (!empty($worker->certificate))
                        <div class="text-xs text-slate-600 flex items-center gap-3 flex-wrap" style="margin-top:4px;">
                            <a href="{{ route('workers.certificate.download', $worker) }}" class="text-brand-600 font-medium inline-flex items-center gap-1">
                                <i class="fas fa-download"></i>
                                <span>Download Certificate</span>
                            </a>
                            <a href="{{ asset('storage/' . $worker->certificate) }}" target="_blank" rel="noopener noreferrer" class="text-slate-600 inline-flex items-center gap-1">
                                <i class="fas fa-external-link-alt"></i>
                                <span>Open File</span>
                            </a>
                        </div>
                    @else
                        <div class="text-xs text-slate-500">PDF, JPG, PNG, DOC, DOCX (max 5 MB).</div>
                    @endif
                    @error('certificate') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="phone" class="form-label">Phone</label>
                    <input id="phone" type="text" name="phone" value="{{ old('phone', $worker->phone) }}"
                           placeholder="e.g. +255700000000"
                           class="form-control {{ $errors->has('phone') ? 'is-invalid' : '' }}">
                    @error('phone') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="salary" class="form-label">Salary</label>
                    <input id="salary" type="number" step="0.01" name="salary" value="{{ old('salary', $worker->salary) }}"
                           placeholder="0.00"
                           class="form-control {{ $errors->has('salary') ? 'is-invalid' : '' }}">
                    @error('salary') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="date_of_birth" class="form-label">Date of Birth</label>
                    <input id="date_of_birth" type="date" name="date_of_birth"
                           value="{{ old('date_of_birth', !empty($worker->date_of_birth) ? \Carbon\Carbon::parse($worker->date_of_birth)->format('Y-m-d') : '') }}"
                           class="form-control {{ $errors->has('date_of_birth') ? 'is-invalid' : '' }}">
                    @error('date_of_birth') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="hire_date" class="form-label">Hire Date</label>
                    <input id="hire_date" type="date" name="hire_date"
                           value="{{ old('hire_date', !empty($worker->hire_date) ? \Carbon\Carbon::parse($worker->hire_date)->format('Y-m-d') : '') }}"
                           class="form-control {{ $errors->has('hire_date') ? 'is-invalid' : '' }}">
                    @error('hire_date') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="address" class="form-label">Address</label>
                    <input id="address" type="text" name="address" value="{{ old('address', $worker->address) }}"
                           placeholder="Physical or postal address"
                           class="form-control {{ $errors->has('address') ? 'is-invalid' : '' }}">
                    @error('address') <div class="form-error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('workers.index') }}" class="btn-secondary">
                    <i class="fas fa-times"></i>
                    <span>Cancel</span>
                </a>
                <button type="submit" class="btn-primary">
                    <i class="fas fa-save"></i>
                    <span>Update Worker</span>
                </button>
            </div>
        </form>
    </div>
@endsection