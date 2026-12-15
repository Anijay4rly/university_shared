<?php

namespace Database\Seeders;

use App\Models\Package;
use Illuminate\Database\Seeder;

class PackageSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [
            [
                'name'          => 'Starter',
                'slug'          => 'starter',
                'description'   => 'For small institutions getting started with digital university management.',
                'price'         => 150000,
                'currency'      => 'TZS',
                'billing_cycle' => 'monthly',
                'trial_days'    => 14,
                'sort_order'    => 0,
                'features'      => [
                    'Up to 5 programmes',
                    'Up to 200 students',
                    'Basic reporting',
                    'Email support',
                ],
            ],
            [
                'name'          => 'Growth',
                'slug'          => 'growth',
                'description'   => 'For growing institutions that need full operations and integrations.',
                'price'         => 450000,
                'currency'      => 'TZS',
                'billing_cycle' => 'monthly',
                'trial_days'    => 14,
                'sort_order'    => 1,
                'features'      => [
                    'Unlimited programmes',
                    'Up to 1,000 students',
                    'Fee structures & payments',
                    'Integrations (SMS, banking)',
                    'Priority support',
                ],
            ],
            [
                'name'          => 'Institution Pro',
                'slug'          => 'institution-pro',
                'description'   => 'Full SaaS plan for established institutions with dedicated support.',
                'price'         => 3900000,
                'currency'      => 'TZS',
                'billing_cycle' => 'yearly',
                'trial_days'    => 30,
                'sort_order'    => 2,
                'features'      => [
                    'Everything in Growth',
                    'Unlimited students & workers',
                    'Custom branding',
                    'Dedicated account manager',
                    '99.9% uptime SLA',
                ],
            ],
        ];

        foreach ($packages as $package) {
            Package::updateOrCreate(
                ['slug' => $package['slug']],
                array_merge($package, ['is_active' => true])
            );
        }
    }
}
