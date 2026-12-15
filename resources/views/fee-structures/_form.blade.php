@php
    $feeStructure = $feeStructure ?? null;
@endphp

<h3 class="form-section-title">Fee Details</h3>
<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div>
        <label for="name" class="form-label">Name <span class="req">*</span></label>
        <input type="text" id="name" name="name" value="{{ old('name', $feeStructure?->name) }}" required
            class="form-input" placeholder="e.g. Tuition Fee">
        @error('name')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="fee_type" class="form-label">Fee Type <span class="req">*</span></label>
        <select id="fee_type" name="fee_type" required class="form-input">
            <option value="" disabled {{ old('fee_type', $feeStructure?->fee_type) ? '' : 'selected' }}>Select type</option>
            @foreach ($types as $value => $label)
                <option value="{{ $value }}" {{ old('fee_type', $feeStructure?->fee_type) === $value ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        @error('fee_type')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="amount" class="form-label">Amount <span class="req">*</span></label>
        <input type="number" id="amount" name="amount" value="{{ old('amount', $feeStructure?->amount) }}" required min="0" step="0.01"
            class="form-input" placeholder="e.g. 750000">
        <p class="form-hint">Amount charged in the selected currency.</p>
        @error('amount')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="currency" class="form-label">Currency</label>
        <input type="text" id="currency" name="currency" value="{{ old('currency', $feeStructure?->currency ?? 'TZS') }}" maxlength="10"
            class="form-input uppercase" placeholder="TZS">
        @error('currency')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label for="description" class="form-label">Description</label>
        <textarea id="description" name="description" rows="3" class="form-input" placeholder="Optional description">{{ old('description', $feeStructure?->description) }}</textarea>
        @error('description')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>
</div>

<h3 class="form-section-title mt-10">Applies To</h3>
<p class="form-hint" style="margin-top:-.75rem;margin-bottom:1.25rem;">Leave a field blank to apply this fee to all options.</p>
<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div>
        <label for="programme_id" class="form-label">Programme</label>
        <select id="programme_id" name="programme_id" class="form-input">
            <option value="">All programmes</option>
            @foreach ($programmes as $programme)
                <option value="{{ $programme->id }}" {{ (int) old('programme_id', $feeStructure?->programme_id) === $programme->id ? 'selected' : '' }}>{{ $programme->name }}</option>
            @endforeach
        </select>
        @error('programme_id')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="education_level_id" class="form-label">Education Level</label>
        <select id="education_level_id" name="education_level_id" class="form-input">
            <option value="">All levels</option>
            @foreach ($educationLevels as $level)
                <option value="{{ $level->id }}" {{ (int) old('education_level_id', $feeStructure?->education_level_id) === $level->id ? 'selected' : '' }}>{{ $level->name }}</option>
            @endforeach
        </select>
        @error('education_level_id')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="academic_year_id" class="form-label">Academic Year</label>
        <select id="academic_year_id" name="academic_year_id" class="form-input">
            <option value="">All academic years</option>
            @foreach ($academicYears as $year)
                <option value="{{ $year->id }}" {{ (int) old('academic_year_id', $feeStructure?->academic_year_id) === $year->id ? 'selected' : '' }}>{{ $year->year }}{{ $year->is_active ? ' (Active)' : '' }}</option>
            @endforeach
        </select>
        @error('academic_year_id')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="semester_id" class="form-label">Semester</label>
        <select id="semester_id" name="semester_id" class="form-input">
            <option value="">All semesters</option>
            @foreach ($semesters as $semester)
                <option value="{{ $semester->id }}" {{ (int) old('semester_id', $feeStructure?->semester_id) === $semester->id ? 'selected' : '' }}>{{ $semester->academicYear?->year }} – {{ $semester->name }} ({{ ucfirst($semester->semester_type) }})</option>
            @endforeach
        </select>
        @error('semester_id')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>
</div>

<h3 class="form-section-title mt-10">Options</h3>
<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <label class="form-check">
        <input type="hidden" name="is_required" value="0">
        <input type="checkbox" name="is_required" value="1" @checked(old('is_required', $feeStructure?->is_required))>
        <span>
            <span class="form-check-title">Required fee</span>
            <span class="form-check-desc">Charged to every matching student.</span>
        </span>
    </label>
    <label class="form-check">
        <input type="hidden" name="is_recurring" value="0">
        <input type="checkbox" name="is_recurring" value="1" @checked(old('is_recurring', $feeStructure?->is_recurring))>
        <span>
            <span class="form-check-title">Recurring</span>
            <span class="form-check-desc">Charged again every semester.</span>
        </span>
    </label>
    <label class="form-check">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $feeStructure?->is_active ?? true))>
        <span>
            <span class="form-check-title">Active</span>
            <span class="form-check-desc">Visible and available for use.</span>
        </span>
    </label>
</div>
