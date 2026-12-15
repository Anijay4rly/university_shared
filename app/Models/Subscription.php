<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subscription extends Model
{
    use HasFactory;

    public const STATUSES = [
        'trialing'  => 'Trialing',
        'active'    => 'Active',
        'past_due'  => 'Past Due',
        'cancelled' => 'Cancelled',
        'expired'   => 'Expired',
    ];

    protected $fillable = [
        'user_id',
        'package_id',
        'institution_name',
        'status',
        'started_at',
        'ends_at',
        'trial_ends_at',
        'notes',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'started_at'    => 'datetime',
        'ends_at'       => 'datetime',
        'trial_ends_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(SubscriptionPayment::class)->latest();
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    public function isActive(): bool
    {
        return $this->status === 'active'
            && (!$this->ends_at || $this->ends_at->isFuture());
    }

    public function isTrialing(): bool
    {
        return $this->status === 'trialing'
            && (!$this->trial_ends_at || $this->trial_ends_at->isFuture());
    }

    public function isExpired(): bool
    {
        return $this->status === 'expired'
            || ($this->ends_at && $this->ends_at->isPast() && $this->status === 'active');
    }

    public function daysRemaining(): ?int
    {
        $until = $this->status === 'trialing' ? $this->trial_ends_at : $this->ends_at;

        return $until ? (int) now()->diffInDays($until, false) : null;
    }

    public function totalPaid(): float
    {
        return (float) $this->payments()
            ->where('status', 'completed')
            ->sum('amount');
    }
}
