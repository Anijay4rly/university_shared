<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FeeStructure extends Model
{
    use HasFactory;

    public const TYPES = [
        'tuition'       => 'Tuition',
        'registration'  => 'Registration',
        'examination'   => 'Examination',
        'accommodation' => 'Accommodation',
        'library'       => 'Library',
        'medical'       => 'Medical',
        'other'         => 'Other',
    ];

    protected $fillable = [
        'name',
        'fee_type',
        'programme_id',
        'education_level_id',
        'academic_year_id',
        'semester_id',
        'amount',
        'currency',
        'is_required',
        'is_recurring',
        'description',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'is_required' => 'boolean',
        'is_recurring' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function programme()
    {
        return $this->belongsTo(Programme::class);
    }

    public function educationLevel()
    {
        return $this->belongsTo(EducationLevel::class);
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function semester()
    {
        return $this->belongsTo(Semester::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForProgramme($query, $programmeId)
    {
        return $query->where(function ($q) use ($programmeId) {
            $q->where('programme_id', $programmeId)
              ->orWhereNull('programme_id');
        });
    }

    public function scopeForLevel($query, $levelId)
    {
        return $query->where(function ($q) use ($levelId) {
            $q->where('education_level_id', $levelId)
              ->orWhereNull('education_level_id');
        });
    }
}
