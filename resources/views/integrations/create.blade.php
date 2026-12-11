@extends('layouts.app')

@php
    $title = 'Add Integration | ' . config('app.name', 'Laravel');

    $inputClass = 'w-full px-4 py-3.5 rounded-xl border bg-white placeholder-slate-400 focus:border-brand-600 focus:ring-4 focus:ring-brand-600/10 outline-none transition';
    $err = fn ($field) => $errors->has($field) ? 'border-red-400' : 'border-slate-200';

    $typeIcons = [
        'csee'   => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
        'ascee'  => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
        'selcom' => 'M12 8c-1.657 0-3.049-.933-3.564-2.25a1.064 1.064 0 011.628-1.628l2.936.734a1.064 1.064 0 001.628-1.628L15.44 3.25A7.014 7.014 0 0112 2.25c-3.86 0-7 3.14-7 7s3.14 7 7 7 7-3.14 7-7a7.014 7.014 0 01-2.56-5.25l2.936.734a1.064 1.064 0 001.628-1.628L15.564 5.75A5.25 5.25 0 0112 8z',
        'sms'    => 'M13 10V3L4 14h7v7l9-11h-7z',
        'banking'=> 'M3 10h18a3 3 0 003-3V5a3 3 0 00-3-3H3a3 3 0 00-3 3v2a3 3 0 003 3zm0 4h18a3 3 0 003-3V9a3 3 0 00-3-3H3a3 3 0 00-3 3v2a3 3 0 003 3z',
    ];

    $typeColors = [
        'csee'   => 'bg-brand-50 text-brand-700 border-brand-100',
        'ascee'  => 'bg-brand-50 text-brand-700 border-brand-100',
        'selcom' => 'bg-amber-50 text-amber-700 border-amber-100',
        'sms'    => 'bg-violet-50 text-violet-700 border-violet-100',
        'banking'=> 'bg-rose-50 text-rose-700 border-rose-100',
    ];
@endphp

@section('content')
    <div class="mb-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold tracking-tight text-ink">Add Integration</h1>
                <p class="text-slate-500 mt-1">Connect an external service or payment gateway to {{ config('app.name', 'Laravel') }}.</p>
            </div>
            <a href="{{ route('integrations.index') }}" class="flex-1 lg:flex-none inline-flex items-center gap-2 px-6 py-3 bg-slate-700 text-white font-medium rounded-xl text-sm hover:bg-slate-800 transition-colors shadow-sm shadow-slate-700/20 hover:shadow-slate-700/30">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                Back to list
            </a>
        </div>
    </div>

    <div class="stat-card max-w-3xl mx-auto">
        @if ($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm">
                <div class="flex items-start gap-3">
                    <svg class="w-4 h-4 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-7.007-1.234a2 2 0 012.836 0l1.821-1.821a2 2 0 012.836 0l1.821 1.821a2 2 0 012.836 0l4.112-4.112c.412-.412.412-1.083 0-1.494L16.788 2.4c-.412-.412-1.084-.412-1.494 0l-4.112 4.112c-.412.412-.412 1.083 0 1.494l1.821 1.821a2 2 0 01-2.836 0l-1.821-1.821a2 2 0 01-2.836 0l-4.112 4.112c-.412.412-.412 1.083 0 1.494L3.31 14.37c-.412-.412-.412-1.083 0-1.494l4.112-4.112a2 2 0 012.836 0l1.821 1.821z" /></svg>
                    <div>
                        <p class="font-medium">Please fix the following errors:</p>
                        <ul class="list-disc pl-4 space-y-1 mt-1 text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('integrations.store') }}" class="space-y-8">
            @csrf

            <!-- Section 1: Identity -->
            <section class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-3">
                    <label class="block text-sm font-semibold text-ink">Integration Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. Selcom Payments Gateway"
                           class="{{ $inputClass ?? 'w-full px-4 py-3.5 rounded-xl border bg-white placeholder-slate-400 focus:border-brand-600 focus:ring-4 focus:ring-brand-600/10 outline-none transition' }} {{ $err('name') ?? 'border-slate-200' }}">
                    @error('name') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-3">
                    <label class="block text-sm font-semibold text-ink">Integration Type <span class="text-red-500">*</span></label>
                    <select name="type" required id="integration-type"
                            class="{{ $inputClass ?? 'w-full px-4 py-3.5 rounded-xl border bg-white placeholder-slate-400 focus:border-brand-600 focus:ring-4 focus:ring-brand-600/10 outline-none transition' }} {{ $err('type') ?? 'border-slate-200' }}">
                        @foreach ($types as $key => $label)
                            <option value="{{ $key }}" {{ old('type') === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('type') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </section>

            <!-- Section 2: Connection -->
            <section class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div class="space-y-3">
                    <label class="block text-sm font-semibold text-ink">Endpoint URL</label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm">https://</span>
                        <input type="url" name="endpoint_url" value="{{ old('endpoint_url') }}" placeholder="api.example.com"
                               class="{{ $inputClass ?? 'w-full px-4 py-3.5 rounded-xl border bg-white placeholder-slate-400 focus:border-brand-600 focus:ring-4 focus:ring-brand-600/10 outline-none transition' }} pl-10 {{ $err('endpoint_url') ?? 'border-slate-200' }}">
                    </div>
                    @error('endpoint_url') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                    <p class="text-xs text-slate-500 mt-1">Base URL of the external service.</p>
                </div>

                <div class="space-y-3">
                    <label class="block text-sm font-semibold text-ink">Status</label>
                    <div class="flex items-center gap-3">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active') ? 'checked' : '' }} checked
                               class="rounded-lg text-brand-600 focus:ring-brand-500 h-5 w-5 shrink-0">
                        <label class="text-sm text-slate-600 font-medium">Active</label>
                    </div>
                </div>
            </section>

            <!-- Section 3: Credentials -->
            <section class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div class="space-y-3">
                    <label class="block text-sm font-semibold text-ink">API Key</label>
                    <input type="text" name="api_key" value="{{ old('api_key') }}"
                           placeholder="sk_live_..."
                           class="{{ $inputClass ?? 'w-full px-4 py-3.5 rounded-xl border bg-white placeholder-slate-400 focus:border-brand-600 focus:ring-4 focus:ring-brand-600/10 outline-none transition' }} {{ $err('api_key') ?? 'border-slate-200' }}">
                    @error('api_key') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-3">
                    <label class="block text-sm font-semibold text-ink">API Secret</label>
                    <input type="password" name="api_secret" value="{{ old('api_secret') }}"
                           placeholder="••••••••"
                           class="{{ $inputClass ?? 'w-full px-4 py-3.5 rounded-xl border bg-white placeholder-slate-400 focus:border-brand-600 focus:ring-4 focus:ring-brand-600/10 outline-none transition' }} {{ $err('api_secret') ?? 'border-slate-200' }}">
                    @error('api_secret') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </section>

            <!-- Section 4: Config -->
            <section class="space-y-4">
                <div class="flex items-center gap-2 mb-2">
                    <h3 class="text-sm font-semibold text-ink">Configuration (JSON)</h3>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $typeColors[old('type') ?? array_key_first($types)] ?? 'bg-slate-100 text-slate-600 border border-slate-200'] }}">
                        {{ ucfirst(old('type') ?? array_key_first($types)) }}
                    </span>
                </div>
                <textarea name="config" rows="6"
                          placeholder='{"control_number_prefix": "PAY", "currency": "TZS", "webhook_url": "https://yourapp.com/webhook"}'
                          class="w-full px-4 py-3.5 rounded-xl border bg-white placeholder-slate-400 focus:border-brand-600 focus:ring-4 focus:ring-brand-600/10 outline-none transition font-mono text-xs">{{ old('config') }}</textarea>
                <p class="text-xs text-slate-500">Optional JSON config. For payments integrations, set <code class="bg-slate-100 px-1.5 py-0.5 rounded text-brand-600 text-xs">control_number_prefix</code> to customise generated control numbers.</p>
            </section>

            <div class="pt-4 flex items-center justify-between gap-3 border-t border-slate-100">
                <a href="{{ route('integrations.index') }}" class="px-6 py-3 text-slate-600 font-medium hover:bg-slate-100 rounded-lg transition-colors">Cancel</a>
                <button type="submit" class="px-8 py-3 bg-brand-600 text-white font-medium rounded-lg hover:bg-brand-700 shadow-sm shadow-brand-600/25 hover:shadow-brand-600/35 hover:-translate-y-0.5 transition-all inline-flex items-center gap-2">
                    Create Integration
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    document.getElementById('integration-type')?.addEventListener('change', function () {
        const type = this.value;
        const configTextarea = document.querySelector('textarea[name="config"]');
        const presets = {
            csee:   '{"exam_board": "CSEE", "results_endpoint": "/results"}',
            ascee:  '{"exam_board": "ASCEE", "results_endpoint": "/results"}',
            selcom: '{"control_number_prefix": "SEL", "currency": "TZS", "webhook_url": "https://api.selcom.co.tz/webhook"}',
            sms:    '{"provider": "twilio", "from": "UNIVERSITY", "webhook_url": "https://yourapp.com/webhook/sms"}',
            banking:'{"control_number_prefix": "PAY", "currency": "TZS", "gateway": "banking", "webhook_url": "https://yourapp.com/webhook/payment"}',
        };
        if (presets[type] && !configTextarea.value.trim()) {
            configTextarea.value = presets[type];
        }
    });
</script>
@endpush
