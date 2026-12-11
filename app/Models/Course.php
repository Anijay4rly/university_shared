<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'credit',
    ];

    /**
     * Get the programmes that offer this course.
     */
    public function programmes(): BelongsToMany
    {
        return $this->belongsToMany(Programme::class, 'course_programme')->withPivot('semester_id')->withTimestamps();
    }
}
