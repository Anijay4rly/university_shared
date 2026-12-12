<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $superAdminEmail = env('CMIS_SUPER_ADMIN_EMAIL');

        if (!$superAdminEmail) {
            $this->command?->warn(
                'CMIS_SUPER_ADMIN_EMAIL is not configured. User creation skipped.'
            );

            return;
        }

        User::firstOrCreate(
            ['email' => $superAdminEmail],
            [
                'name' => 'System Administrator',
                'password' => Hash::make(Str::random(40)),
            ]
        );

        $this->command?->info(
            'Super Admin account checked successfully.'
        );
    }
}
