<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Course;
use App\Models\Programme;
use App\Models\Semester;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CourseProgrammeSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Ensure academic years exist
        $ay1 = AcademicYear::firstOrCreate(
            ['year' => '2024/2025'],
            [
                'start_date' => '2024-09-01',
                'end_date'   => '2025-08-31',
                'is_active'  => true,
            ]
        );

        $ay2 = AcademicYear::firstOrCreate(
            ['year' => '2025/2026'],
            [
                'start_date' => '2025-09-01',
                'end_date'   => '2026-08-31',
                'is_active'  => false,
            ]
        );

        // Create semesters within academic years
        $semesters = [
            ['ay' => $ay1, 'name' => 'First Semester', 'type' => 'first', 'start' => '2024-09-01', 'end' => '2025-01-31'],
            ['ay' => $ay1, 'name' => 'Second Semester', 'type' => 'second', 'start' => '2025-02-01', 'end' => '2025-06-30'],
            ['ay' => $ay2, 'name' => 'First Semester', 'type' => 'first', 'start' => '2025-09-01', 'end' => '2026-01-31'],
            ['ay' => $ay2, 'name' => 'Second Semester', 'type' => 'second', 'start' => '2026-02-01', 'end' => '2026-06-30'],
        ];

        $semesterIds = [];
        foreach ($semesters as $s) {
            $sem = Semester::firstOrCreate(
                ['academic_year_id' => $s['ay']->id, 'name' => $s['name']],
                [
                    'semester_type' => $s['type'],
                    'start_date'    => $s['start'],
                    'end_date'      => $s['end'],
                    'is_active'     => $s['ay']->is_active && $s['type'] === 'first',
                ]
            );
            $semesterIds[$s['name']] = $sem->id;
        }

        $assignments = [
            // Computer Science programme
            ['course_code' => 'CS101', 'programme_code' => 'CSC', 'semester' => 'First Semester'],
            ['course_code' => 'CS201', 'programme_code' => 'CSC', 'semester' => 'Second Semester'],
            ['course_code' => 'CS301', 'programme_code' => 'CSC', 'semester' => 'First Semester'],
            ['course_code' => 'CS302', 'programme_code' => 'CSC', 'semester' => 'Second Semester'],
            ['course_code' => 'CS401', 'programme_code' => 'CSC', 'semester' => 'First Semester'],
            // Software Engineering programme
            ['course_code' => 'CS101', 'programme_code' => 'SWE', 'semester' => 'First Semester'],
            ['course_code' => 'CS201', 'programme_code' => 'SWE', 'semester' => 'Second Semester'],
            ['course_code' => 'CS401', 'programme_code' => 'SWE', 'semester' => 'First Semester'],
            // Mathematics programme
            ['course_code' => 'MTH101', 'programme_code' => 'MTH', 'semester' => 'First Semester'],
            ['course_code' => 'MTH201', 'programme_code' => 'MTH', 'semester' => 'Second Semester'],
            // Physics programme
            ['course_code' => 'PHY201', 'programme_code' => 'PHY', 'semester' => 'First Semester'],
            ['course_code' => 'PHY301', 'programme_code' => 'PHY', 'semester' => 'Second Semester'],
            // Cybersecurity programme
            ['course_code' => 'CS301', 'programme_code' => 'CYS', 'semester' => 'First Semester'],
            ['course_code' => 'CYS401', 'programme_code' => 'CYS', 'semester' => 'Second Semester'],
        ];

        foreach ($assignments as $a) {
            $course = Course::where('code', $a['course_code'])->first();
            $programme = Programme::where('code', $a['programme_code'])->first();
            if ($course && $programme && isset($semesterIds[$a['semester']])) {
                $course->programmes()->attach($programme->id, [
                    'semester_id' => $semesterIds[$a['semester']],
                ]);
            }
        }
    }
}
