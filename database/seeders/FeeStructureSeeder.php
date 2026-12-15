<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\EducationLevel;
use App\Models\FeeStructure;
use App\Models\Programme;
use App\Models\Semester;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FeeStructureSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $admin = User::first();
        $academicYear = AcademicYear::where('is_active', true)->first() ?? AcademicYear::first();
        $semester = Semester::where('is_active', true)->first() ?? Semester::first();

        $feeStructures = [
            [
                'name'             => 'Tuition Fee',
                'fee_type'         => 'tuition',
                'programme_id'     => null,
                'education_level_id'=> null,
                'academic_year_id' => $academicYear?->id,
                'semester_id'      => null,
                'amount'           => 750000.00,
                'currency'         => 'TZS',
                'is_required'      => true,
                'is_recurring'     => true,
                'description'      => 'Standard tuition fee per semester for all programmes.',
                'is_active'        => true,
                'created_by'       => $admin?->id,
                'updated_by'       => $admin?->id,
            ],
            [
                'name'             => 'Registration Fee',
                'fee_type'         => 'registration',
                'programme_id'     => null,
                'education_level_id'=> null,
                'academic_year_id' => $academicYear?->id,
                'semester_id'      => null,
                'amount'           => 50000.00,
                'currency'         => 'TZS',
                'is_required'      => true,
                'is_recurring'     => false,
                'description'      => 'One-time registration fee for new students.',
                'is_active'        => true,
                'created_by'       => $admin?->id,
                'updated_by'       => $admin?->id,
            ],
            [
                'name'             => 'Examination Fee',
                'fee_type'         => 'examination',
                'programme_id'     => null,
                'education_level_id'=> null,
                'academic_year_id' => $academicYear?->id,
                'semester_id'      => $semester?->id,
                'amount'           => 75000.00,
                'currency'         => 'TZS',
                'is_required'      => true,
                'is_recurring'     => true,
                'description'      => 'Examination fee per semester.',
                'is_active'        => true,
                'created_by'       => $admin?->id,
                'updated_by'       => $admin?->id,
            ],
            [
                'name'             => 'Library Fee',
                'fee_type'         => 'library',
                'programme_id'     => null,
                'education_level_id'=> null,
                'academic_year_id' => $academicYear?->id,
                'semester_id'      => $semester?->id,
                'amount'           => 30000.00,
                'currency'         => 'TZS',
                'is_required'      => false,
                'is_recurring'     => true,
                'description'      => 'Optional library access fee per semester.',
                'is_active'        => true,
                'created_by'       => $admin?->id,
                'updated_by'       => $admin?->id,
            ],
            [
                'name'             => 'Accommodation Fee',
                'fee_type'         => 'accommodation',
                'programme_id'     => null,
                'education_level_id'=> null,
                'academic_year_id' => $academicYear?->id,
                'semester_id'      => null,
                'amount'           => 300000.00,
                'currency'         => 'TZS',
                'is_required'      => false,
                'is_recurring'     => true,
                'description'      => 'Hostel accommodation fee per semester (optional).',
                'is_active'        => true,
                'created_by'       => $admin?->id,
                'updated_by'       => $admin?->id,
            ],
            [
                'name'             => 'Medical Fee',
                'fee_type'         => 'medical',
                'programme_id'     => null,
                'education_level_id'=> null,
                'academic_year_id' => $academicYear?->id,
                'semester_id'      => null,
                'amount'           => 40000.00,
                'currency'         => 'TZS',
                'is_required'      => true,
                'is_recurring'     => false,
                'description'      => 'Annual medical cover fee.',
                'is_active'        => true,
                'created_by'       => $admin?->id,
                'updated_by'       => $admin?->id,
            ],
        ];

        foreach ($feeStructures as $fee) {
            FeeStructure::updateOrCreate(
                ['name' => $fee['name'], 'fee_type' => $fee['fee_type']],
                $fee
            );
        }
    }
}
