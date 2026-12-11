@extends('layouts.app')

@php
    $title = 'Make Payment | ' . config('app.name', 'Laravel');
    $purposeList = is_array($purposes ?? null) ? $purposes : [];
@endphp

@section('content')
    <div class="section-header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">Make Payment</h1>
                <p class="section-subtitle">Enter or choose payment purpose and amount to generate a control number.</p>
            </div>
            <a href="{{ route('payments.index') }}" class="btn-secondary">
                <i class="fas fa-arrow-left"></i>
                <span>Back to list</span>
            </a>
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

        <form method="POST" action="{{ route('payments.store') }}">
            @csrf

            <div class="form-grid">
                <div class="form-group">
                    <label for="purposeInput" class="form-label">Payment Purpose <span class="req">*</span></label>
                    <input id="purposeInput" type="text" name="purpose" list="purposeOptions" required
                           value="{{ old('purpose') }}"
                           placeholder="Type or select payment purpose..."
                           class="form-control {{ $errors->has('purpose') ? 'is-invalid' : '' }}">
                    <datalist id="purposeOptions">
                        @foreach ($purposeList as $value => $label)
                            <option value="{{ is_string($value) ? $value : $label }}">{{ $label }}</option>
                        @endforeach
                    </datalist>
                    <div class="text-xs text-slate-500">Type any custom purpose or pick from suggestions.</div>
                    @error('purpose') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="amountInput" class="form-label">Amount <span class="req">*</span></label>
                    <div class="input-prefix-wrap">
                        <span class="input-prefix">TZS</span>
                        <input id="amountInput" type="number" step="0.01" name="amount" required
                               value="{{ old('amount') }}"
                               placeholder="0.00"
                               class="form-control has-prefix {{ $errors->has('amount') ? 'is-invalid' : '' }}">
                    </div>
                    @error('amount') <div class="form-error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('payments.index') }}" class="btn-secondary">
                    <i class="fas fa-times"></i>
                    <span>Cancel</span>
                </a>
                <button type="submit" class="btn-primary">
                    <i class="fas fa-check"></i>
                    <span>Create Payment</span>
                </button>
            </div>
        </form>
    </div>
@endsection
