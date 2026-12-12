<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            // A. College Management
            ['name' => 'Super Admin', 'slug' => 'super_admin', 'description' => 'Full system access'],
            ['name' => 'Principal / Rector', 'slug' => 'principal_rector', 'description' => 'Head of the college'],
            ['name' => 'Deputy Principal Academic', 'slug' => 'deputy_principal_academic', 'description' => 'Oversees academic administration'],
            ['name' => 'Deputy Principal Account', 'slug' => 'deputy_principal_account', 'description' => 'Oversees finance and accounts'],
            ['name' => 'Secretary', 'slug' => 'secretary', 'description' => 'Manages executive office and correspondence'],

            // B. Academic Department
            ['name' => 'Academic Officer', 'slug' => 'academic_officer', 'description' => 'Manages academic affairs'],
            ['name' => 'Department Head (HOD)', 'slug' => 'department_head', 'description' => 'Manages an academic department'],
            ['name' => 'Examination Officer', 'slug' => 'examination_officer', 'description' => 'Manages examinations and results'],
            ['name' => 'Quality Assurance Officer', 'slug' => 'quality_assurance_officer', 'description' => 'Monitors academic quality'],
            ['name' => 'Clinical Coordinator', 'slug' => 'clinical_coordinator', 'description' => 'Coordinates clinical training'],
            ['name' => 'Lecturer / Worker', 'slug' => 'lecturer_worker', 'description' => 'Teaching and assigned staff duties'],

            // C. Student Administration
            ['name' => 'Registrar', 'slug' => 'registrar', 'description' => 'Manages student registration'],
            ['name' => 'Administrative Staff', 'slug' => 'admin_staff', 'description' => 'Handles administrative services'],
            ['name' => 'Dean of Students', 'slug' => 'dean_of_students', 'description' => 'Oversees student welfare'],
            ['name' => 'Counsellor', 'slug' => 'counsellor', 'description' => 'Provides confidential student counselling'],
            ['name' => 'Applicant', 'slug' => 'applicant', 'description' => 'Applicant awaiting admission'],
            ['name' => 'Student', 'slug' => 'student', 'description' => 'Registered student'],
            ['name' => 'Parent / Guardian', 'slug' => 'parent_guardian', 'description' => 'Parent or guardian of a student'],

            // D. Finance and Resources
            ['name' => 'Bursar / Accountant', 'slug' => 'bursar_accountant', 'description' => 'Manages financial records'],
            ['name' => 'Procurement Officer', 'slug' => 'procurement_officer', 'description' => 'Manages procurement activities'],
            ['name' => 'Librarian', 'slug' => 'librarian', 'description' => 'Manages library services'],
            ['name' => 'Human Resource Officer', 'slug' => 'human_resource_officer', 'description' => 'Manages human resources'],

            // E. Hostel Management
            ['name' => "Patron – Boys' Hostel", 'slug' => 'patron_boys_hostel', 'description' => 'Manages boys hostel'],
            ['name' => "Matron – Girls' Hostel", 'slug' => 'matron_girls_hostel', 'description' => 'Manages girls hostel'],

            // F. Non-Academic Staff
            ['name' => 'Non-Academic Staff', 'slug' => 'non_academic_staff', 'description' => 'General non-academic staff'],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['slug' => $role['slug']],
                array_merge($role, ['guard_name' => 'web'])
            );
        }
    }
}
