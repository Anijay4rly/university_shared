<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Programme extends Model
{
    /** @use HasFactory<\Database\Factories\ProgrammeFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'description',
    ];

    public function departments()
    {
        return $this->belongsToMany(Department::class, 'department_programmes');
    }

    /**
     * Get the courses offered by this programme.
     */
    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'course_programme');
    }
}
