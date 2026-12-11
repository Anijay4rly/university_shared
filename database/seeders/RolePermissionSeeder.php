<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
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
        $deptHead = Role::where('slug', 'department_head')->first();
        $lecturer = Role::where('slug', 'lecturer')->first();
        $adminStaff = Role::where('slug', 'admin_staff')->first();
        $student = Role::where('slug', 'student')->first();
        $worker = Role::where('slug', 'worker')->first();

        $allPermissions = Permission::pluck('id');

        // Super Admin gets all permissions
        if ($superAdmin) {
            $superAdmin->permissions()->attach($allPermissions);
        }

        // Department Head permissions
        $deptHeadPermissions = Permission::whereIn('slug', [
            'view_users', 'edit_users', 'view_roles', 'view_permissions',
            'view_results', 'enter_results', 'publish_results',
            'view_students', 'manage_students', 'view_workers', 'view_dashboard',
        ])->pluck('id');

        if ($deptHead) {
            $deptHead->permissions()->attach($deptHeadPermissions);
        }

        // Lecturer permissions
        $lecturerPermissions = Permission::whereIn('slug', [
            'view_users', 'view_results', 'enter_results',
            'view_students', 'view_dashboard',
        ])->pluck('id');

        if ($lecturer) {
            $lecturer->permissions()->attach($lecturerPermissions);
        }

        // Administrative Staff permissions
        $adminStaffPermissions = Permission::whereIn('slug', [
            'view_users', 'create_users', 'edit_users',
            'view_roles', 'view_permissions',
            'view_students', 'manage_students',
            'view_workers', 'view_dashboard',
        ])->pluck('id');

        if ($adminStaff) {
            $adminStaff->permissions()->attach($adminStaffPermissions);
        }

        // Student permissions
        $studentPermissions = Permission::whereIn('slug', [
            'view_results', 'view_dashboard',
        ])->pluck('id');

        if ($student) {
            $student->permissions()->attach($studentPermissions);
        }

        // Worker permissions
        $workerPermissions = Permission::whereIn('slug', [
            'view_workers', 'view_dashboard',
        ])->pluck('id');

        if ($worker) {
            $worker->permissions()->attach($workerPermissions);
        }
    }
}
