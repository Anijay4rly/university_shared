<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $permissions = [
            // User management
            ['name' => 'View Users', 'slug' => 'view_users', 'description' => 'View list of all users'],
            ['name' => 'Create Users', 'slug' => 'create_users', 'description' => 'Create new user accounts'],
            ['name' => 'Edit Users', 'slug' => 'edit_users', 'description' => 'Edit existing user accounts'],
            ['name' => 'Delete Users', 'slug' => 'delete_users', 'description' => 'Delete user accounts'],

            // Role management
            ['name' => 'View Roles', 'slug' => 'view_roles', 'description' => 'View list of all roles'],
            ['name' => 'Create Roles', 'slug' => 'create_roles', 'description' => 'Create new roles'],
            ['name' => 'Edit Roles', 'slug' => 'edit_roles', 'description' => 'Edit existing roles'],
            ['name' => 'Delete Roles', 'slug' => 'delete_roles', 'description' => 'Delete roles'],

            // Permission management
            ['name' => 'View Permissions', 'slug' => 'view_permissions', 'description' => 'View list of all permissions'],
            ['name' => 'Manage Permissions', 'slug' => 'manage_permissions', 'description' => 'Assign and manage permissions'],

            // Results management
            ['name' => 'View Results', 'slug' => 'view_results', 'description' => 'View student results'],
            ['name' => 'Enter Results', 'slug' => 'enter_results', 'description' => 'Enter and update student results'],
            ['name' => 'Publish Results', 'slug' => 'publish_results', 'description' => 'Publish results for students'],

            // Student management
            ['name' => 'View Students', 'slug' => 'view_students', 'description' => 'View student records'],
            ['name' => 'Manage Students', 'slug' => 'manage_students', 'description' => 'Manage student enrollment and records'],

            // Worker management
            ['name' => 'View Workers', 'slug' => 'view_workers', 'description' => 'View university workers'],
            ['name' => 'Manage Workers', 'slug' => 'manage_workers', 'description' => 'Manage worker records'],

            // Dashboard
            ['name' => 'View Dashboard', 'slug' => 'view_dashboard', 'description' => 'Access the dashboard'],
        ];

        foreach ($permissions as $permission) {
            Permission::create($permission);
        }
    }
}
