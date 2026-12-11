@extends('layouts.app')

@php
    $title = 'Make Payment | ' . config('app.name', 'Laravel');

    $inputClass = 'w-full px-4 py-3.5 rounded-xl border bg-white placeholder-slate-400 focus:border-brand-600 focus:ring-4 focus:ring-brand-600/10 outline-none transition';
    $err = fn ($field) => $errors->has($field) ? 'border-red-400' : 'border-slate-200';
@endphp

@section('content')
    <div class="mb-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold tracking-tight text-ink">Make Payment</h1>
                <p class="text-slate-500 mt-1">Select purpose and amount to generate a control number.</p>
            </div>
            <a href="{{ route('payments.index') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-slate-700 text-white font-medium rounded-xl text-sm hover:bg-slate-800 transition-colors">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                Back to list
            </a>
        </div>
    </div>

    <div class="stat-card max-w-2xl mx-auto">
        @if ($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('payments.store') }}" class="space-y-8">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-3">
                    <label class="block text-sm font-semibold text-ink">Payment Purpose <span class="text-red-500">*</span></label>
                    <select name="purpose" required class="{{ $inputClass }} {{ $err('purpose') }}">
                        @foreach ($purposes as $value => $label)
                            <option value="{{ $value }}" {{ old('purpose') === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('purpose') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-3">
                    <label class="block text-sm font-semibold text-ink">Amount <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm">TZS</span>
                        <input type="number" step="0.01" name="amount" required value="{{ old('amount') }}"
                               placeholder="0.00"
                               class="{{ $inputClass }} pl-10 {{ $err('amount') }}">
                    </div>
                    @error('amount') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="pt-4 flex items-center justify-between gap-3 border-t border-slate-100">
                <a href="{{ route('payments.index') }}" class="px-6 py-3 text-slate-600 font-medium hover:bg-slate-100 rounded-lg transition-colors">Cancel</a>
                <button type="submit" class="px-8 py-3 bg-brand-600 text-white font-medium rounded-lg hover:bg-brand-700 shadow-sm shadow-brand-600/25 hover:shadow-brand-600/35 hover:-translate-y-0.5 transition-all inline-flex items-center gap-2">
                    Create Payment
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
                </button>
            </div>
        </form>
    </div>
@endsection
