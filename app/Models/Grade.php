<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Grade extends Model
{
    protected $fillable = [
        'education_level_id',
        'grade',
        'minimum_points',
        'maximum_points',
    ];

    protected $casts = [
        'education_level_id' => 'integer',
        'minimum_points' => 'decimal:2',
        'maximum_points' => 'decimal:2',
    ];

    public function educationLevel(): BelongsTo
    {
        return $this->belongsTo(EducationLevel::class);
    }
}
