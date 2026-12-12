<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            // Dashboard
            ['name' => 'View Dashboard', 'slug' => 'view_dashboard', 'description' => 'Access dashboard'],

            // Users
            ['name' => 'View Users', 'slug' => 'view_users', 'description' => 'View user accounts'],
            ['name' => 'Create Users', 'slug' => 'create_users', 'description' => 'Create user accounts'],
            ['name' => 'Edit Users', 'slug' => 'edit_users', 'description' => 'Edit user accounts'],
            ['name' => 'Delete Users', 'slug' => 'delete_users', 'description' => 'Delete user accounts'],
            ['name' => 'Assign Roles', 'slug' => 'assign_roles', 'description' => 'Assign roles to users'],

            // Roles and Permissions
            ['name' => 'View Roles', 'slug' => 'view_roles', 'description' => 'View system roles'],
            ['name' => 'Create Roles', 'slug' => 'create_roles', 'description' => 'Create system roles'],
            ['name' => 'Edit Roles', 'slug' => 'edit_roles', 'description' => 'Edit system roles'],
            ['name' => 'Delete Roles', 'slug' => 'delete_roles', 'description' => 'Delete system roles'],
            ['name' => 'View Permissions', 'slug' => 'view_permissions', 'description' => 'View permissions'],
            ['name' => 'Manage Permissions', 'slug' => 'manage_permissions', 'description' => 'Manage system permissions'],

            // Students and Admissions
            ['name' => 'View Students', 'slug' => 'view_students', 'description' => 'View student records'],
            ['name' => 'Create Students', 'slug' => 'create_students', 'description' => 'Register students'],
            ['name' => 'Edit Students', 'slug' => 'edit_students', 'description' => 'Edit student records'],
            ['name' => 'Delete Students', 'slug' => 'delete_students', 'description' => 'Delete student records'],
            ['name' => 'Manage Students', 'slug' => 'manage_students', 'description' => 'Manage student records'],
            ['name' => 'View Applications', 'slug' => 'view_applications', 'description' => 'View admission applications'],
            ['name' => 'Manage Applications', 'slug' => 'manage_applications', 'description' => 'Manage admission applications'],
            ['name' => 'Approve Applications', 'slug' => 'approve_applications', 'description' => 'Approve admission applications'],
            ['name' => 'Reject Applications', 'slug' => 'reject_applications', 'description' => 'Reject admission applications'],

            // Academic Management
            ['name' => 'View Departments', 'slug' => 'view_departments', 'description' => 'View academic departments'],
            ['name' => 'Manage Departments', 'slug' => 'manage_departments', 'description' => 'Manage academic departments'],
            ['name' => 'View Academic Structure', 'slug' => 'view_academic_structure', 'description' => 'View programmes and courses'],
            ['name' => 'Manage Academic Structure', 'slug' => 'manage_academic_structure', 'description' => 'Manage programmes and courses'],
            ['name' => 'View Academic Calendar', 'slug' => 'view_academic_calendar', 'description' => 'View academic years and semesters'],
            ['name' => 'Manage Academic Calendar', 'slug' => 'manage_academic_calendar', 'description' => 'Manage academic years and semesters'],

            // Examinations and Results
            ['name' => 'View Results', 'slug' => 'view_results', 'description' => 'View student results'],
            ['name' => 'Enter Results', 'slug' => 'enter_results', 'description' => 'Enter student results'],
            ['name' => 'Edit Results', 'slug' => 'edit_results', 'description' => 'Edit student results'],
            ['name' => 'Publish Results', 'slug' => 'publish_results', 'description' => 'Publish student results'],

            // Workers and Human Resources
            ['name' => 'View Workers', 'slug' => 'view_workers', 'description' => 'View worker records'],
            ['name' => 'Create Workers', 'slug' => 'create_workers', 'description' => 'Register workers'],
            ['name' => 'Edit Workers', 'slug' => 'edit_workers', 'description' => 'Edit worker records'],
            ['name' => 'Delete Workers', 'slug' => 'delete_workers', 'description' => 'Delete worker records'],
            ['name' => 'Manage Workers', 'slug' => 'manage_workers', 'description' => 'Manage worker records'],
            ['name' => 'View HR', 'slug' => 'view_hr', 'description' => 'View human resource information'],
            ['name' => 'Manage HR', 'slug' => 'manage_hr', 'description' => 'Manage human resources'],

            // Finance and Payments
            ['name' => 'View Finance', 'slug' => 'view_finance', 'description' => 'View financial information'],
            ['name' => 'Manage Finance', 'slug' => 'manage_finance', 'description' => 'Manage college finances'],
            ['name' => 'View Payments', 'slug' => 'view_payments', 'description' => 'View student payments'],
            ['name' => 'Record Payments', 'slug' => 'record_payments', 'description' => 'Record student payments'],
            ['name' => 'Manage Payments', 'slug' => 'manage_payments', 'description' => 'Manage student payments'],
            ['name' => 'View Financial Reports', 'slug' => 'view_financial_reports', 'description' => 'View financial reports'],

            // Procurement
            ['name' => 'View Procurement', 'slug' => 'view_procurement', 'description' => 'View procurement records'],
            ['name' => 'Manage Procurement', 'slug' => 'manage_procurement', 'description' => 'Manage procurement'],
            ['name' => 'Approve Procurement', 'slug' => 'approve_procurement', 'description' => 'Approve procurement requests'],

            // Library
            ['name' => 'View Library', 'slug' => 'view_library', 'description' => 'View library resources'],
            ['name' => 'Manage Library', 'slug' => 'manage_library', 'description' => 'Manage library resources'],
            ['name' => 'Manage Library Loans', 'slug' => 'manage_library_loans', 'description' => 'Manage borrowing and returns'],

            // Hostel
            ['name' => 'View Hostels', 'slug' => 'view_hostels', 'description' => 'View hostel information'],
            ['name' => 'Manage Hostels', 'slug' => 'manage_hostels', 'description' => 'Manage hostels'],
            ['name' => 'Manage Hostel Allocations', 'slug' => 'manage_hostel_allocations', 'description' => 'Allocate students to hostels'],
            ['name' => 'View Hostel Reports', 'slug' => 'view_hostel_reports', 'description' => 'View hostel reports'],

            // Student Welfare and Counselling
            ['name' => 'View Student Welfare', 'slug' => 'view_student_welfare', 'description' => 'View student welfare information'],
            ['name' => 'Manage Student Welfare', 'slug' => 'manage_student_welfare', 'description' => 'Manage student welfare'],
            ['name' => 'Manage Counselling Records', 'slug' => 'manage_counselling_records', 'description' => 'Manage confidential counselling records'],

            // Reports and System
            ['name' => 'View Reports', 'slug' => 'view_reports', 'description' => 'View system reports'],
            ['name' => 'Generate Reports', 'slug' => 'generate_reports', 'description' => 'Generate system reports'],
            ['name' => 'Manage Settings', 'slug' => 'manage_settings', 'description' => 'Manage system settings'],
            ['name' => 'View Activity Logs', 'slug' => 'view_activity_logs', 'description' => 'View user activity logs'],
        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate(
                ['slug' => $permission['slug']],
                array_merge($permission, ['guard_name' => 'web'])
            );
        }
    }
}
