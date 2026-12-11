<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstitutionSetting extends Model
{
    protected $fillable = [
        'institution_name',
        'short_name',
        'tagline',
        'logo_path',
        'phone',
        'email',
        'address',
        'website',
        'hero_image_path',
        'front_images',
        'front_image_1',
        'front_image_2',
    ];

    protected $casts = [
        'front_images' => 'array',
    ];

    public function frontImageAt(int $index): ?string
    {
        $images = is_array($this->front_images) ? $this->front_images : [];

        if (!empty($images[$index])) {
            return $images[$index];
        }

        if ($index === 1 && !empty($this->front_image_1)) {
            return $this->front_image_1;
        }

        if ($index === 2 && !empty($this->front_image_2)) {
            return $this->front_image_2;
        }

        return null;
    }

    public function allFrontImages(): array
    {
        $list = [];
        for ($i = 1; $i <= 12; $i++) {
            $path = $this->frontImageAt($i);
            if ($path) {
                $list[$i] = $path;
            }
        }
        return $list;
    }

    public static function current(): self
    {
        return static::query()->first() ?? new static([
            'institution_name' => config('app.name', 'University Management System'),
            'short_name' => strtoupper(substr(config('app.name', 'UMS'), 0, 4)),
        ]);
    }
}