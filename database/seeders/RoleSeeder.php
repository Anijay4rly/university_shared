<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $roles = [
            [
                'name'        => 'Super Admin',
                'slug'        => 'super_admin',
                'description' => 'Full system access across all modules',
            ],
            [
                'name'        => 'Department Head',
                'slug'        => 'department_head',
                'description' => 'Manages department staff, students, and results',
            ],
            [
                'name'        => 'Lecturer',
                'slug'        => 'lecturer',
                'description' => 'Teaches courses and enters student results',
            ],
            [
                'name'        => 'Administrative Staff',
                'slug'        => 'admin_staff',
                'description' => 'Handles admissions, records, and general admin',
            ],
            [
                'name'        => 'Student',
                'slug'        => 'student',
                'description' => 'Enrolled student viewing own results and profile',
            ],
            [
                'name'        => 'Worker',
                'slug'        => 'worker',
                'description' => 'University support staff and workers',
            ],
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }
    }
}
