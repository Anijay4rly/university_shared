<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $courses = [
            [
                'name'  => 'Introduction to Programming',
                'code'  => 'CS101',
                'credit'=> 3,
            ],
            [
                'name'  => 'Data Structures and Algorithms',
                'code'  => 'CS201',
                'credit'=> 4,
            ],
            [
                'name'  => 'Database Management Systems',
                'code'  => 'CS301',
                'credit'=> 3,
            ],
            [
                'name'  => 'Operating Systems',
                'code'  => 'CS302',
                'credit'=> 3,
            ],
            [
                'name'  => 'Software Engineering',
                'code'  => 'CS401',
                'credit'=> 3,
            ],
            [
                'name'  => 'Calculus I',
                'code'  => 'MTH101',
                'credit'=> 4,
            ],
            [
                'name'  => 'Discrete Mathematics',
                'code'  => 'MTH201',
                'credit'=> 3,
            ],
            [
                'name'  => 'Classical Mechanics',
                'code'  => 'PHY201',
                'credit'=> 3,
            ],
            [
                'name'  => 'Electromagnetism',
                'code'  => 'PHY301',
                'credit'=> 3,
            ],
            [
                'name'  => 'Network Security',
                'code'  => 'CYS401',
                'credit'=> 3,
            ],
        ];

        foreach ($courses as $course) {
            Course::create($course);
        }
    }
}
