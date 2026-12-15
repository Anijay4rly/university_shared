<?php

namespace Database\Factories;

use App\Models\Subscription;
use App\Models\SubscriptionPayment;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class SubscriptionPaymentFactory extends Factory
{
    protected $model = SubscriptionPayment::class;

    public function definition(): array
    {
        return [
            'subscription_id' => Subscription::factory(),
            'amount'          => fake()->randomFloat(2, 50000, 2000000),
            'currency'        => 'TZS',
            'method'          => fake()->randomElement(array_keys(SubscriptionPayment::METHODS)),
            'reference'       => 'SUBPAY-' . strtoupper(Str::random(10)),
            'paid_at'         => now(),
            'status'          => 'completed',
        ];
    }
}
