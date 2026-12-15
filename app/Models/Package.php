<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Package extends Model
{
    use HasFactory;

    public const CYCLES = [
        'monthly'  => 'Monthly',
        'yearly'   => 'Yearly',
        'one_time' => 'One-time',
    ];

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'currency',
        'billing_cycle',
        'trial_days',
        'features',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'price'       => 'decimal:2',
        'trial_days'  => 'integer',
        'features'    => 'array',
        'is_active'   => 'boolean',
        'sort_order'  => 'integer',
    ];

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function priceLabel(): string
    {
        $suffix = match ($this->billing_cycle) {
            'monthly'  => '/month',
            'yearly'   => '/year',
            default    => 'one-time',
        };

        return $this->currency . ' ' . number_format((float) $this->price, 2) . ' ' . $suffix;
    }

    public function cycleLabel(): string
    {
        return self::CYCLES[$this->billing_cycle] ?? ucfirst($this->billing_cycle);
    }
}
