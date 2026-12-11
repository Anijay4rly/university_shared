<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Integration extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'endpoint_url',
        'api_key',
        'api_secret',
        'config',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'config' => 'array',
    ];

    public const TYPES = [
        'csee'   => 'CSEE (Exam Results)',
        'ascee'  => 'ASCEE (Exam Results)',
        'selcom' => 'Selcom Payments',
        'sms'    => 'SMS Gateway',
        'banking'=> 'Banking / Payments Gateway',
    ];

    /**
     * Generate a control number for banking/payments integrations.
     */
    public function generateControlNumber(string $studentId, string $semesterId, float $amount): string
    {
        $prefix = $this->config['control_number_prefix'] ?? 'PAY';
        $year   = now()->format('Y');
        $random = Str::random(6);
        $checksum = strtoupper(substr(md5($studentId . $semesterId . $amount), 0, 3));

        return "{$prefix}-{$year}-{$studentId}-{$random}-{$checksum}";
    }

    /**
     * Scope for active integrations.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
