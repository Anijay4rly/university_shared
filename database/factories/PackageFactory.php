<?php

namespace Database\Factories;

use App\Models\Package;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PackageFactory extends Factory
{
    protected $model = Package::class;

    public function definition(): array
    {
        $name = ucfirst(fake()->unique()->word());

        return [
            'name'          => $name . ' Plan',
            'slug'          => Str::slug($name) . '-' . fake()->unique()->numberBetween(100, 999),
            'description'   => fake()->sentence(),
            'price'         => fake()->randomFloat(2, 50000, 2000000),
            'currency'      => 'TZS',
            'billing_cycle' => fake()->randomElement(array_keys(Package::CYCLES)),
            'trial_days'    => fake()->randomElement([0, 7, 14, 30]),
            'features'      => [fake()->sentence(3), fake()->sentence(3), fake()->sentence(3)],
            'is_active'     => true,
            'sort_order'    => fake()->numberBetween(0, 5),
        ];
    }
}
