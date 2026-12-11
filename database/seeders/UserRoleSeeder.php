<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserRoleSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $superAdmin = Role::where('slug', 'super_admin')->first();
        $student = Role::where('slug', 'student')->first();
        $worker = Role::where('slug', 'worker')->first();
        $lecturer = Role::where('slug', 'lecturer')->first();
        $adminStaff = Role::where('slug', 'admin_staff')->first();
        $deptHead = Role::where('slug', 'department_head')->first();

        $users = User::all();

        foreach ($users as $index => $user) {
            // First user is always super admin
            if ($index === 0 && $superAdmin) {
                UserRole::create([
                    'user_id' => $user->id,
                    'role_id' => $superAdmin->id,
                ]);
                continue;
            }

            // Assign roles based on index for variety
            $role = match ($index % 6) {
                0 => $student,
                1 => $worker,
                2 => $lecturer,
                3 => $adminStaff,
                4 => $deptHead,
                default => $student,
            };

            if ($role) {
                UserRole::create([
                    'user_id' => $user->id,
                    'role_id' => $role->id,
                ]);
            }
        }
    }
}
