<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserRoleSeeder extends Seeder
{
    public function run(): void
    {
        $superAdminEmail = env('CMIS_SUPER_ADMIN_EMAIL');

        if (!$superAdminEmail) {
            $this->command?->warn(
                'CMIS_SUPER_ADMIN_EMAIL is not configured. Super Admin assignment skipped.'
            );

            return;
        }

        $superAdmin = Role::where('slug', 'super_admin')->first();
        $user = User::where('email', $superAdminEmail)->first();

        if (!$superAdmin) {
            $this->command?->warn('Super Admin role was not found.');

            return;
        }

        if (!$user) {
            $this->command?->warn(
                'Configured Super Admin user was not found.'
            );

            return;
        }

        $user->roles()->syncWithoutDetaching([$superAdmin->id]);

        $this->command?->info(
            'Super Admin role assigned successfully.'
        );
    }
}
