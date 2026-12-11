<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Programme extends Model
{
    /** @use HasFactory<\Database\Factories\ProgrammeFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'description',
        'department_id',
    ];

    /**
     * Get the department that offers this programme.
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Get the courses offered by this programme.
     */
    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'course_programme')->withPivot('semester_id')->withTimestamps();
    }
}
