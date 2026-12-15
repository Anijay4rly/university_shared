@php
    $subscription = $subscription ?? null;
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <label for="user_id" class="form-label">Subscriber <span class="text-red-500">*</span></label>
        <select id="user_id" name="user_id" required class="form-input w-full">
            <option value="" disabled {{ old('user_id', $subscription?->user_id) ? '' : 'selected' }}>Select user</option>
            @foreach ($users as $user)
                <option value="{{ $user->id }}" {{ (int) old('user_id', $subscription?->user_id) === $user->id ? 'selected' : '' }}>{{ $user->name }} ({{ $user->email }})</option>
            @endforeach
        </select>
        @error('user_id')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="package_id" class="form-label">Package <span class="text-red-500">*</span></label>
        <select id="package_id" name="package_id" required class="form-input w-full">
            <option value="" disabled {{ old('package_id', $subscription?->package_id ?? request('package_id')) ? '' : 'selected' }}>Select package</option>
            @foreach ($packages as $package)
                <option value="{{ $package->id }}" {{ (int) old('package_id', $subscription?->package_id ?? request('package_id')) === $package->id ? 'selected' : '' }}>{{ $package->name }} — {{ $package->priceLabel() }}</option>
            @endforeach
        </select>
        @error('package_id')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="institution_name" class="form-label">Institution Name</label>
        <input type="text" id="institution_name" name="institution_name" value="{{ old('institution_name', $subscription?->institution_name) }}" maxlength="255"
            class="form-input w-full" placeholder="Defaults to subscriber name">
        @error('institution_name')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="status" class="form-label">Status</label>
        <select id="status" name="status" class="form-input w-full">
            @foreach ($statuses as $value => $label)
                <option value="{{ $value }}" {{ old('status', $subscription?->status ?? 'trialing') === $value ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        @error('status')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="started_at" class="form-label">Started At</label>
        <input type="datetime-local" id="started_at" name="started_at" value="{{ old('started_at', $subscription?->started_at?->format('Y-m-d\TH:i')) }}"
            class="form-input w-full">
        @error('started_at')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="trial_ends_at" class="form-label">Trial Ends At</label>
        <input type="datetime-local" id="trial_ends_at" name="trial_ends_at" value="{{ old('trial_ends_at', $subscription?->trial_ends_at?->format('Y-m-d\TH:i')) }}"
            class="form-input w-full">
        @error('trial_ends_at')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label for="ends_at" class="form-label">Ends At</label>
        <input type="datetime-local" id="ends_at" name="ends_at" value="{{ old('ends_at', $subscription?->ends_at?->format('Y-m-d\TH:i')) }}"
            class="form-input w-full">
        @error('ends_at')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label for="notes" class="form-label">Notes</label>
        <textarea id="notes" name="notes" rows="3" class="form-input w-full" placeholder="Optional notes">{{ old('notes', $subscription?->notes) }}</textarea>
        @error('notes')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>
</div>
