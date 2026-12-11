<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'reference',
        'purpose',
        'amount',
        'currency',
        'status',
        'control_number',
        'transaction_id',
        'metadata',
        'paid_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'metadata' => 'array',
        'paid_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'bg-[#fef3c7] text-[#d97706] border-[#fcd34d]/20',
            'completed' => 'bg-[#dcfce7] text-[#166534] border-[#86efac]/20',
            'failed' => 'bg-[#fee2e2] text-[#dc2626] border-[#fca5a5]/20',
            default => 'bg-[#e5e7eb] text-[#6b7280] border-[#d1d5db]/20',
        };
    }

    public static function generateReference(string $purpose): string
    {
        return strtoupper('PAY-' . date('Y') . '-' . Str::random(6));
    }
}
