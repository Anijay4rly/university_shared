@extends('layouts.app')

@php
    $title = 'Edit ' . $integration->name . ' | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="mb-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-ink tracking-tight">Edit Integration</h1>
                <p class="text-slate-500 mt-1">Update {{ $integration->name }} connection details.</p>
            </div>
            <a href="{{ route('integrations.index') }}" class="flex-1 lg:flex-none inline-flex items-center gap-2 px-6 py-3 bg-slate-700 text-white font-medium rounded-xl text-sm hover:bg-slate-800 transition-colors">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                Back to list
            </a>
        </div>
    </div>

    <div class="stat-card max-w-3xl mx-auto">
        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-xl text-red-800 text-sm">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('integrations.update', $integration) }}">
            @csrf
            @method('PUT')

            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-ink mb-1">Integration Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $integration->name) }}" required
                           class="w-full form-input block w-full rounded-lg border-slate-300 focus:ring-brand-500 focus:border-brand-500 sm:text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-ink mb-1">Integration Type <span class="text-red-500">*</span></label>
                    <select name="type" required class="w-full form-input block w-full rounded-lg border-slate-300 focus:ring-brand-500 focus:border-brand-500 sm:text-sm">
                        @foreach ($types as $key => $label)
                            <option value="{{ $key }}" {{ old('type', $integration->type) === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-ink mb-1">Endpoint URL</label>
                    <input type="url" name="endpoint_url" value="{{ old('endpoint_url', $integration->endpoint_url) }}"
                           class="w-full form-input block w-full rounded-lg border-slate-300 focus:ring-brand-500 focus:border-brand-500 sm:text-sm">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-ink mb-1">API Key</label>
                        <input type="text" name="api_key" value="{{ old('api_key', $integration->api_key) }}"
                               class="w-full form-input block w-full rounded-lg border-slate-300 focus:ring-brand-500 focus:border-brand-500 sm:text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-ink mb-1">API Secret</label>
                        <input type="password" name="api_secret" value="{{ old('api_secret', $integration->api_secret) }}"
                               class="w-full form-input block w-full rounded-lg border-slate-300 focus:ring-brand-500 focus:border-brand-500 sm:text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-ink mb-1">Configuration (JSON)</label>
                    <textarea name="config" rows="5"
                              class="w-full form-input block w-full rounded-lg border-slate-300 focus:ring-brand-500 focus:border-brand-500 sm:text-sm font-mono text-xs">{{ old('config', $integration->config ? json_encode($integration->config, JSON_PRETTY_PRINT) : '') }}</textarea>
                </div>

                <div class="flex items-center gap-3">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $integration->is_active) ? 'checked' : '' }} class="rounded-lg text-brand-600 focus:ring-brand-500">
                    <label class="text-sm text-slate-600">Active</label>
                </div>
            </div>

            <div class="mt-8 flex items-center justify-end gap-3">
                <a href="{{ route('integrations.index') }}" class="px-6 py-3 text-slate-600 font-medium hover:bg-slate-100 rounded-lg transition-colors">Cancel</a>
                <button type="submit" class="px-8 py-3 bg-brand-600 text-white font-medium rounded-lg hover:bg-brand-700 shadow-sm shadow-brand-600/20 hover:shadow-brand-600/30 transition-all">
                    Update Integration
                </button>
            </div>
        </form>
    </div>
@endsection
