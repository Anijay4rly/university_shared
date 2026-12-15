@php
    $feeStructure = $feeStructure ?? null;
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <label class="block text-sm font-medium text-ink mb-1">Name <span class="text-red-500">*</span></label>
        <input type="text" name="name" value="{{ old('name', $feeStructure?->name) }}" required
            class="form-input w-full" placeholder="e.g. Tuition Fee">
        @error('name')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-ink mb-1">Fee Type <span class="text-red-500">*</span></label>
        <select name="fee_type" required class="form-input w-full">
            <option value="" disabled {{ old('fee_type', $feeStructure?->fee_type) ? '' : 'selected' }}>Select type</option>
            @foreach ($types as $value => $label)
                <option value="{{ $value }}" {{ old('fee_type', $feeStructure?->fee_type) === $value ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        @error('fee_type')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-ink mb-1">Amount <span class="text-red-500">*</span></label>
        <input type="number" name="amount" value="{{ old('amount', $feeStructure?->amount) }}" required min="0" step="0.01"
            class="form-input w-full" placeholder="e.g. 750000">
        @error('amount')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-ink mb-1">Currency</label>
        <input type="text" name="currency" value="{{ old('currency', $feeStructure?->currency ?? 'TZS') }}" maxlength="10"
            class="form-input w-full uppercase" placeholder="TZS">
        @error('currency')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-ink mb-1">Programme</label>
        <select name="programme_id" class="form-input w-full">
            <option value="">All programmes</option>
            @foreach ($programmes as $programme)
                <option value="{{ $programme->id }}" {{ (int) old('programme_id', $feeStructure?->programme_id) === $programme->id ? 'selected' : '' }}>{{ $programme->name }}</option>
            @endforeach
        </select>
        @error('programme_id')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-ink mb-1">Education Level</label>
        <select name="education_level_id" class="form-input w-full">
            <option value="">All levels</option>
            @foreach ($educationLevels as $level)
                <option value="{{ $level->id }}" {{ (int) old('education_level_id', $feeStructure?->education_level_id) === $level->id ? 'selected' : '' }}>{{ $level->name }}</option>
            @endforeach
        </select>
        @error('education_level_id')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-ink mb-1">Academic Year</label>
        <select name="academic_year_id" class="form-input w-full">
            <option value="">All academic years</option>
            @foreach ($academicYears as $year)
                <option value="{{ $year->id }}" {{ (int) old('academic_year_id', $feeStructure?->academic_year_id) === $year->id ? 'selected' : '' }}>{{ $year->year }}{{ $year->is_active ? ' (Active)' : '' }}</option>
            @endforeach
        </select>
        @error('academic_year_id')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-ink mb-1">Semester</label>
        <select name="semester_id" class="form-input w-full">
            <option value="">All semesters</option>
            @foreach ($semesters as $semester)
                <option value="{{ $semester->id }}" {{ (int) old('semester_id', $feeStructure?->semester_id) === $semester->id ? 'selected' : '' }}>{{ $semester->academicYear?->year }} – {{ $semester->name }} ({{ ucfirst($semester->semester_type) }})</option>
            @endforeach
        </select>
        @error('semester_id')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-ink mb-1">Description</label>
        <textarea name="description" rows="3" class="form-input w-full" placeholder="Optional description">{{ old('description', $feeStructure?->description) }}</textarea>
        @error('description')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2 flex flex-wrap gap-6 pt-2">
        <label class="inline-flex items-center gap-2 text-sm font-medium text-ink cursor-pointer">
            <input type="hidden" name="is_required" value="0">
            <input type="checkbox" name="is_required" value="1" class="rounded border-slate-300 text-brand-600 focus:ring-brand-600" @checked(old('is_required', $feeStructure?->is_required))>
            Required fee
        </label>
        <label class="inline-flex items-center gap-2 text-sm font-medium text-ink cursor-pointer">
            <input type="hidden" name="is_recurring" value="0">
            <input type="checkbox" name="is_recurring" value="1" class="rounded border-slate-300 text-brand-600 focus:ring-brand-600" @checked(old('is_recurring', $feeStructure?->is_recurring))>
            Recurring (per semester)
        </label>
        <label class="inline-flex items-center gap-2 text-sm font-medium text-ink cursor-pointer">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1" class="rounded border-slate-300 text-brand-600 focus:ring-brand-600" @checked(old('is_active', $feeStructure?->is_active ?? true))>
            Active
        </label>
    </div>
</div>
