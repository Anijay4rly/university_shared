@extends('layouts.app')

@php
    $title = 'Integration Details | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <div class="mb-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-ink tracking-tight">{{ $integration->name }}</h1>
                <p class="text-slate-500 mt-1">{{ ucfirst($integration->type) }} integration details.</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('integrations.edit', $integration) }}" class="inline-flex items-center gap-2 px-6 py-3 bg-slate-700 text-white font-medium rounded-xl text-sm hover:bg-slate-800 transition-colors">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.536L16.732 3.732z" /></svg>
                    Edit
                </a>
                <form method="POST" action="{{ route('integrations.destroy', $integration) }}" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this integration?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-6 py-3 bg-red-600 text-white font-medium rounded-xl text-sm hover:bg-red-700 shadow-sm shadow-red-600/20 hover:shadow-red-600/30 transition-colors">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="stat-card mb-6 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Field</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Value</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-200">
                    <tr>
                        <td class="px-6 py-4 text-slate-500 text-sm">Name</td>
                        <td class="px-6 py-4 text-sm font-medium text-ink">{{ $integration->name }}</td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 text-slate-500 text-sm">Type</td>
                        <td class="px-6 py-4 text-sm text-slate-600 uppercase font-medium">{{ ucfirst($integration->type) }}</td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 text-slate-500 text-sm">Endpoint URL</td>
                        <td class="px-6 py-4 text-sm text-slate-600 truncate max-w-xs">{{ $integration->endpoint_url ?? '—' }}</td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 text-slate-500 text-sm">API Key</td>
                        <td class="px-6 py-4 text-sm">{{ $integration->api_key ? str_repeat('•', 8) : '—' }}</td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 text-slate-500 text-sm">Status</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                {{ $integration->is_active ? 'bg-brand-50 text-brand-700 border border-brand-100' : 'bg-slate-100 text-slate-600 border border-slate-200' }}">
                                {{ $integration->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 text-slate-500 text-sm">Created</td>
                        <td class="px-6 py-4 text-sm text-slate-600">{{ $integration->created_at->format('M d, Y h:i A') }}</td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 text-slate-500 text-sm">Updated</td>
                        <td class="px-6 py-4 text-sm text-slate-600">{{ $integration->updated_at->format('M d, Y h:i A') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    @if ($integration->type === 'banking' || $integration->type === 'selcom')
        <div class="stat-card mb-6 max-w-2xl">
            <h2 class="px-6 py-4 text-sm font-semibold text-slate-400 uppercase tracking-wider border-b border-slate-200 bg-slate-50">Control Number Generator</h2>
            <div class="p-6">
                <form id="control-number-form" class="space-y-4">
                    @csrf
                    <input type="hidden" name="integration_id" value="{{ $integration->id }}">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-ink mb-1">Student ID <span class="text-red-500">*</span></label>
                            <input type="text" name="student_id" required value="{{ old('student_id') }}"
                                   class="w-full form-input block w-full rounded-lg border-slate-300 focus:ring-brand-500 focus:border-brand-500 sm:text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-ink mb-1">Semester ID <span class="text-red-500">*</span></label>
                            <input type="text" name="semester_id" required value="{{ old('semester_id') }}"
                                   class="w-full form-input block w-full rounded-lg border-slate-300 focus:ring-brand-500 focus:border-brand-500 sm:text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-ink mb-1">Amount <span class="text-red-500">*</span></label>
                            <input type="number" step="0.01" name="amount" required value="{{ old('amount') }}"
                                   class="w-full form-input block w-full rounded-lg border-slate-300 focus:ring-brand-500 focus:border-brand-500 sm:text-sm">
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <button type="submit" class="px-6 py-3 bg-brand-600 text-white font-medium rounded-lg hover:bg-brand-700 transition-colors">
                            Generate Control Number
                        </button>
                    </div>
                </form>

                @if (session('control_number'))
                    <div class="mt-6 p-4 bg-brand-50 border border-brand-200 rounded-lg">
                        <p class="text-sm text-brand-800 font-medium mb-1">Generated Control Number</p>
                        <div class="flex items-center gap-3">
                            <span class="text-xl font-mono font-bold text-ink">{{ session('control_number') }}</span>
                            <button onclick="navigator.clipboard.writeText('{{ session('control_number') }}').then(() => { this.textContent = 'Copied!'; setTimeout(() => this.textContent = 'Copy', 1500); })" class="px-3 py-1.5 text-sm text-brand-600 bg-brand-100 rounded-lg hover:bg-brand-200 transition-colors">Copy</button>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @endif

    <div class="stat-card max-w-2xl mb-8">
        <h2 class="px-6 py-4 text-sm font-semibold text-slate-400 uppercase tracking-wider border-b border-slate-200 bg-slate-50">Connection Test</h2>
        <div class="p-6">
            <p class="text-sm text-slate-600 mb-4">Test connectivity to the configured endpoint URL.</p>
            <button id="test-connection-btn"
                    data-url="{{ route('integrations.test', $integration) }}"
                    class="px-6 py-3 bg-slate-700 text-white font-medium rounded-lg hover:bg-slate-800 transition-colors">
                <span id="test-btn-text">Test Connection</span>
            </button>
            <div id="test-connection-result" class="mt-4 hidden"></div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.getElementById('test-connection-btn')?.addEventListener('click', async () => {
    const btn = document.getElementById('test-connection-btn');
    const text = document.getElementById('test-btn-text');
    const result = document.getElementById('test-connection-result');

    btn.disabled = true;
    text.textContent = 'Testing...';
    result.classList.add('hidden');

    try {
        const res = await fetch(btn.dataset.url, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
        });
        const data = await res.json();

        result.classList.remove('hidden');
        result.innerHTML = data.success
            ? `<div class="p-3 bg-green-50 border border-green-200 rounded-lg text-green-800 text-sm">✓ Connection successful (HTTP ${data.status})</div>`
            : `<div class="p-3 bg-red-50 border border-red-200 rounded-lg text-red-800 text-sm">✗ ${data.message}</div>`;
    } catch (e) {
        result.classList.remove('hidden');
        result.innerHTML = `<div class="p-3 bg-red-50 border border-red-200 rounded-lg text-red-800 text-sm">✗ Connection failed.</div>`;
    } finally {
        btn.disabled = false;
        text.textContent = 'Test Connection';
    }
});
</script>
@endpush
