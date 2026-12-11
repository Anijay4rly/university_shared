<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    /** @use HasFactory<\Database\Factories\ApplicationFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'application_number',
        'first_name',
        'last_name',
        'email',
        'phone',
        'nida_number',
        'date_of_birth',
        'gender',
        'programme_id',
        'level_applied',
        'address',
        'documents',
        'status',
        'admin_notes',
    ];

    protected $casts = [
        'documents' => 'array',
        'date_of_birth' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function programme()
    {
        return $this->belongsTo(Programme::class);
    }

    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function getStatusColorAttribute()
    {
        return match ($this->status) {
            'pending' => 'text-[#f59e0b] bg-[#fef3c7] border-[#f59e0b]/20',
            'under_review' => 'text-[#2563eb] bg-[#eff6ff] border-[#2563eb]/20',
            'accepted' => 'text-[#10b981] bg-[#dcfce7] border-[#10b981]/20',
            'rejected' => 'text-[#f53003] bg-[#fef2f2] border-[#f53003]/20',
        };
    }
}
