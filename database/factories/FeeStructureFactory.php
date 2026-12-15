<?php

namespace Database\Factories;

use App\Models\FeeStructure;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\FeeStructure>
 */
class FeeStructureFactory extends Factory
{
    protected $model = FeeStructure::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name'              => fake()->randomElement(['Tuition Fee', 'Registration Fee', 'Examination Fee', 'Library Fee', 'Medical Fee', 'Accommodation Fee']),
            'fee_type'          => fake()->randomElement(array_keys(FeeStructure::TYPES)),
            'programme_id'      => null,
            'education_level_id' => null,
            'academic_year_id'  => null,
            'semester_id'       => null,
            'amount'            => fake()->randomElement([30000, 40000, 50000, 75000, 100000, 300000, 750000]),
            'currency'          => 'TZS',
            'is_required'       => fake()->boolean(),
            'is_recurring'      => fake()->boolean(),
            'description'       => fake()->sentence(),
            'is_active'         => true,
            'created_by'        => null,
            'updated_by'        => null,
        ];
    }
}
