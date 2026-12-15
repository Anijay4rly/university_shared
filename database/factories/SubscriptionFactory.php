<?php

namespace Database\Factories;

use App\Models\Package;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class SubscriptionFactory extends Factory
{
    protected $model = Subscription::class;

    public function definition(): array
    {
        $started = fake()->dateTimeBetween('-30 days', 'now');

        return [
            'user_id'          => User::factory(),
            'package_id'       => Package::factory(),
            'institution_name' => fake()->company(),
            'status'           => fake()->randomElement(['trialing', 'active', 'past_due']),
            'started_at'       => $started,
            'ends_at'          => (clone $started)->modify('+1 month'),
            'trial_ends_at'    => (clone $started)->modify('+14 days'),
        ];
    }
}
