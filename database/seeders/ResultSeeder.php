<?php

namespace Database\Seeders;

use App\Models\Result;
use App\Models\Semester;
use App\Models\Student;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ResultSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $students = Student::all();
        $courses = [
            ['CSC101', 'Introduction to Programming'],
            ['CSC102', 'Data Structures'],
            ['CSC201', 'Database Systems'],
            ['CSC202', 'Software Engineering'],
            ['GST101', 'Use of English'],
            ['MTH101', 'General Mathematics'],
            ['ACC101', 'Principles of Accounting'],
            ['BUS101', 'Introduction to Business'],
        ];
        $semesters = Semester::all();
        $sessions = ['2023/2024', '2024/2025'];
        $grades = ['A', 'B', 'C', 'D', 'E', 'F'];

        foreach ($students as $student) {
            foreach (array_rand($courses, 3) as $courseIndex) {
                $score = rand(40, 100);
                $grade = match (true) {
                    $score >= 70 => 'A',
                    $score >= 60 => 'B',
                    $score >= 50 => 'C',
                    $score >= 45 => 'D',
                    $score >= 40 => 'E',
                    default => 'F',
                };
                $sem = $semesters->random();

                Result::create([
                    'student_id'  => $student->id,
                    'semester_id' => $sem->id,
                    'course_code' => $courses[$courseIndex][0],
                    'course_title'=> $courses[$courseIndex][1],
                    'semester'    => $sem->name,
                    'session'     => $sessions[array_rand($sessions)],
                    'score'       => $score,
                    'grade'       => $grade,
                    'status'      => $score >= 45 ? 'passed' : 'failed',
                ]);
            }
        }
    }
}
