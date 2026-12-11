<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Programme;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CourseProgrammeSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $semesters = ['Fall 2024', 'Spring 2025', 'Fall 2025', 'Spring 2026'];

        $assignments = [
            // Computer Science programme
            ['course_code' => 'CS101', 'programme_code' => 'CSC', 'semester' => 'Fall 2024'],
            ['course_code' => 'CS201', 'programme_code' => 'CSC', 'semester' => 'Spring 2025'],
            ['course_code' => 'CS301', 'programme_code' => 'CSC', 'semester' => 'Fall 2025'],
            ['course_code' => 'CS302', 'programme_code' => 'CSC', 'semester' => 'Spring 2025'],
            ['course_code' => 'CS401', 'programme_code' => 'CSC', 'semester' => 'Fall 2025'],
            // Software Engineering programme
            ['course_code' => 'CS101', 'programme_code' => 'SWE', 'semester' => 'Fall 2024'],
            ['course_code' => 'CS201', 'programme_code' => 'SWE', 'semester' => 'Spring 2025'],
            ['course_code' => 'CS401', 'programme_code' => 'SWE', 'semester' => 'Fall 2025'],
            // Mathematics programme
            ['course_code' => 'MTH101', 'programme_code' => 'MTH', 'semester' => 'Fall 2024'],
            ['course_code' => 'MTH201', 'programme_code' => 'MTH', 'semester' => 'Spring 2025'],
            // Physics programme
            ['course_code' => 'PHY201', 'programme_code' => 'PHY', 'semester' => 'Fall 2024'],
            ['course_code' => 'PHY301', 'programme_code' => 'PHY', 'semester' => 'Spring 2025'],
            // Cybersecurity programme
            ['course_code' => 'CS301', 'programme_code' => 'CYS', 'semester' => 'Fall 2025'],
            ['course_code' => 'CYS401', 'programme_code' => 'CYS', 'semester' => 'Spring 2025'],
        ];

        foreach ($assignments as $a) {
            $course = Course::where('code', $a['course_code'])->first();
            $programme = Programme::where('code', $a['programme_code'])->first();
            if ($course && $programme) {
                $course->programmes()->attach($programme->id, [
                    'semester' => $a['semester'],
                ]);
            }
        }
    }
}
