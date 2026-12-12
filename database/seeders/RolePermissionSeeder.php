<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = Permission::pluck('id', 'slug');

        $rolePermissions = [

            // A. COLLEGE MANAGEMENT

            'super_admin' => $permissions->values()->all(),

            'principal_rector' => [
                'view_dashboard',
                'view_users', 'create_users', 'edit_users',
                'view_students', 'create_students', 'edit_students',
                'view_workers', 'create_workers', 'edit_workers',
                'view_departments', 'manage_departments',
                'view_academic_structure', 'manage_academic_structure',
                'view_academic_calendar', 'manage_academic_calendar',
                'view_applications', 'manage_applications',
                'approve_applications', 'reject_applications',
                'view_results', 'enter_results', 'edit_results', 'publish_results',
                'view_finance', 'view_payments',
                'view_financial_reports',
                'view_procurement', 'approve_procurement',
                'view_hostels', 'view_library',
                'view_student_welfare',
                'view_hr', 'view_reports', 'generate_reports',
                'view_activity_logs',
            ],

            'deputy_principal_academic' => [
                'view_dashboard',
                'view_students', 'manage_students',
                'view_departments', 'manage_departments',
                'view_academic_structure', 'manage_academic_structure',
                'view_academic_calendar', 'manage_academic_calendar',
                'view_applications', 'manage_applications',
                'approve_applications',
                'view_results', 'enter_results', 'edit_results', 'publish_results',
                'view_workers',
                'view_reports', 'generate_reports',
                'view_student_welfare',
            ],

            'deputy_principal_account' => [
                'view_dashboard',
                'view_finance', 'manage_finance',
                'view_payments', 'record_payments', 'manage_payments',
                'view_financial_reports',
                'view_procurement', 'manage_procurement',
                'approve_procurement',
                'view_reports', 'generate_reports',
            ],

            'secretary' => [
                'view_dashboard',
                'view_users',
                'view_students',
                'view_workers',
                'view_applications',
                'view_academic_calendar',
                'view_reports',
            ],

            // B. ACADEMIC DEPARTMENT

            'academic_officer' => [
                'view_dashboard',
                'view_students', 'manage_students',
                'view_departments',
                'view_academic_structure', 'manage_academic_structure',
                'view_academic_calendar', 'manage_academic_calendar',
                'view_applications', 'manage_applications',
                'approve_applications', 'reject_applications',
                'view_results', 'enter_results', 'edit_results',
                'view_reports', 'generate_reports',
            ],

            'department_head' => [
                'view_dashboard',
                'view_students', 'manage_students',
                'view_workers',
                'view_academic_structure',
                'view_academic_calendar',
                'view_results', 'enter_results', 'edit_results',
                'publish_results',
                'view_reports', 'generate_reports',
            ],

            'examination_officer' => [
                'view_dashboard',
                'view_students',
                'view_academic_structure',
                'view_academic_calendar',
                'view_results', 'enter_results',
                'edit_results', 'publish_results',
                'view_reports', 'generate_reports',
            ],

            'quality_assurance_officer' => [
                'view_dashboard',
                'view_students',
                'view_workers',
                'view_departments',
                'view_academic_structure',
                'view_results',
                'view_student_welfare',
                'view_reports', 'generate_reports',
            ],

            'clinical_coordinator' => [
                'view_dashboard',
                'view_students', 'manage_students',
                'view_workers',
                'view_academic_structure',
                'view_academic_calendar',
                'view_results',
                'view_reports', 'generate_reports',
            ],

            'lecturer_worker' => [
                'view_dashboard',
                'view_students',
                'view_academic_structure',
                'view_academic_calendar',
                'view_results', 'enter_results',
            ],

            // C. STUDENT ADMINISTRATION

            'registrar' => [
                'view_dashboard',
                'view_students', 'create_students',
                'edit_students', 'manage_students',
                'view_applications', 'manage_applications',
                'approve_applications', 'reject_applications',
                'view_academic_calendar',
                'view_reports', 'generate_reports',
            ],

            'admin_staff' => [
                'view_dashboard',
                'view_users', 'create_users', 'edit_users',
                'view_students', 'create_students',
                'edit_students', 'manage_students',
                'view_workers',
                'view_applications',
                'view_reports',
            ],

            'dean_of_students' => [
                'view_dashboard',
                'view_students',
                'view_student_welfare', 'manage_student_welfare',
                'view_hostels',
                'view_reports', 'generate_reports',
            ],

            'counsellor' => [
                'view_dashboard',
                'view_students',
                'view_student_welfare',
                'manage_student_welfare',
                'manage_counselling_records',
            ],

            'applicant' => [
                'view_dashboard',
                'view_applications',
            ],

            'student' => [
                'view_dashboard',
                'view_results',
                'view_academic_calendar',
                'view_library',
                'view_hostels',
            ],

            'parent_guardian' => [
                'view_dashboard',
                'view_students',
                'view_results',
            ],

            // D. FINANCE AND RESOURCES

            'bursar_accountant' => [
                'view_dashboard',
                'view_finance', 'manage_finance',
                'view_payments', 'record_payments',
                'manage_payments',
                'view_financial_reports',
                'view_reports', 'generate_reports',
            ],

            'procurement_officer' => [
                'view_dashboard',
                'view_procurement', 'manage_procurement',
                'view_finance',
                'view_reports',
            ],

            'librarian' => [
                'view_dashboard',
                'view_library', 'manage_library',
                'manage_library_loans',
                'view_students',
            ],

            'human_resource_officer' => [
                'view_dashboard',
                'view_workers', 'create_workers',
                'edit_workers', 'delete_workers',
                'manage_workers',
                'view_hr', 'manage_hr',
                'view_reports', 'generate_reports',
            ],

            // E. HOSTEL MANAGEMENT

            'patron_boys_hostel' => [
                'view_dashboard',
                'view_hostels', 'manage_hostels',
                'manage_hostel_allocations',
                'view_hostel_reports',
                'view_students',
            ],

            'matron_girls_hostel' => [
                'view_dashboard',
                'view_hostels', 'manage_hostels',
                'manage_hostel_allocations',
                'view_hostel_reports',
                'view_students',
            ],

            // F. NON-ACADEMIC STAFF

            'non_academic_staff' => [
                'view_dashboard',
            ],
        ];

        foreach ($rolePermissions as $roleSlug => $permissionSlugs) {
            $role = Role::where('slug', $roleSlug)->first();

            if (!$role) {
                continue;
            }

            if ($roleSlug === 'super_admin') {
                $permissionIds = $permissions->values()->all();
            } else {
                $permissionIds = collect($permissionSlugs)
                    ->map(fn ($slug) => $permissions->get($slug))
                    ->filter()
                    ->unique()
                    ->values()
                    ->all();
            }

            $role->permissions()->sync($permissionIds);
        }
    }
}

