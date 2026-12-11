<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Department extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'code',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /* ---------- Mutators ---------- */

    // Always store codes uppercase and trimmed: " cs " -> "CS"
    public function setCodeAttribute($value): void
    {
        $this->attributes['code'] = strtoupper(trim($value));
    }

    public function setNameAttribute($value): void
    {
        $this->attributes['name'] = trim($value);
    }

    /* ---------- Relationships ---------- */

    public function students()
    {
        return $this->hasMany(Student::class);
    }

    public function workers()
    {
        return $this->hasMany(Worker::class);
    }

    /* ---------- Scopes ---------- */

    // Department::active()->get()
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    // Department::search($term)->paginate()
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        return $query->when($term, function ($q) use ($term) {
            $q->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                  ->orWhere('code', 'like', "%{$term}%");
            });
        });
    }
}
