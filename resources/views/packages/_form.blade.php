@php
    $package = $package ?? null;
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <label for="name" class="form-label">Name <span class="text-red-500">*</span></label>
        <input type="text" id="name" name="name" value="{{ old('name', $package?->name) }}" required
            class="form-input w-full" placeholder="e.g. Growth">
        @error('name')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="slug" class="form-label">Slug</label>
        <input type="text" id="slug" name="slug" value="{{ old('slug', $package?->slug) }}" maxlength="255"
            class="form-input w-full" placeholder="Auto-generated from name if blank">
        @error('slug')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="price" class="form-label">Price <span class="text-red-500">*</span></label>
        <input type="number" id="price" name="price" value="{{ old('price', $package?->price) }}" required min="0" step="0.01"
            class="form-input w-full" placeholder="e.g. 450000">
        @error('price')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="currency" class="form-label">Currency</label>
        <input type="text" id="currency" name="currency" value="{{ old('currency', $package?->currency ?? 'TZS') }}" maxlength="10"
            class="form-input w-full uppercase" placeholder="TZS">
        @error('currency')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="billing_cycle" class="form-label">Billing Cycle <span class="text-red-500">*</span></label>
        <select id="billing_cycle" name="billing_cycle" required class="form-input w-full">
            <option value="" disabled {{ old('billing_cycle', $package?->billing_cycle) ? '' : 'selected' }}>Select cycle</option>
            @foreach ($cycles as $value => $label)
                <option value="{{ $value }}" {{ old('billing_cycle', $package?->billing_cycle) === $value ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        @error('billing_cycle')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label for="trial_days" class="form-label">Trial Days</label>
            <input type="number" id="trial_days" name="trial_days" value="{{ old('trial_days', $package?->trial_days ?? 14) }}" min="0" max="365"
                class="form-input w-full">
            @error('trial_days')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="sort_order" class="form-label">Sort Order</label>
            <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $package?->sort_order ?? 0) }}" min="0" max="999"
                class="form-input w-full">
            @error('sort_order')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="md:col-span-2">
        <label for="description" class="form-label">Description</label>
        <textarea id="description" name="description" rows="3" class="form-input w-full" placeholder="Optional package description">{{ old('description', $package?->description) }}</textarea>
        @error('description')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label for="features_text" class="form-label">Features</label>
        <textarea id="features_text" name="features_text" rows="5" class="form-input w-full" placeholder="One feature per line, e.g.&#10;Unlimited programmes&#10;Priority support">{{ old('features_text', is_array($package?->features) ? implode("\n", $package->features) : '') }}</textarea>
        @error('features_text')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2 flex flex-wrap gap-6 pt-2">
        <label class="inline-flex items-center gap-2 text-sm font-medium text-ink cursor-pointer">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1" class="rounded border-slate-300 text-brand-600 focus:ring-brand-600" @checked(old('is_active', $package?->is_active ?? true))>
            Active (available for subscription)
        </label>
    </div>
</div>
