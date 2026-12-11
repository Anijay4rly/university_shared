<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\Student;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ApplicationSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $students = Student::all()->take(5);
        $statuses = ['pending', 'under_review', 'accepted', 'rejected'];
        $courses = ['Computer Science', 'Business Administration', 'Electrical Engineering', 'Accounting', 'Mass Communication'];
        $levels = ['100', '200', '300', '400', '500'];
        $firstNames = ['James', 'Sarah', 'Michael', 'Grace', 'David'];
        $lastNames = ['Nkosi', 'Adebayo', 'Osei', 'Kamau', 'Ibrahim'];

        $index = 0;
        foreach ($students as $student) {
            $firstName = $firstNames[$index % count($firstNames)] ?? 'Applicant';
            $lastName = $lastNames[$index % count($lastNames)] ?? 'User';

            Application::create([
                'user_id' => $student->user_id,
                'application_number' => 'APP-' . strtoupper(substr($firstName, 0, 2)) . '-' . rand(10000, 99999),
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => $student->user->email ?? 'applicant@example.edu',
                'phone' => '+234 80' . rand(10000000, 99999999),
                'nida_number' => fake()->numerify('##############'),
                'date_of_birth' => fake()->dateTimeBetween('1995-01-01', '2005-01-01')->format('Y-m-d'),
                'gender' => ['Male', 'Female'][array_rand(['Male', 'Female'])],
                'course_applied' => $courses[array_rand($courses)],
                'level_applied' => $levels[array_rand($levels)],
                'address' => fake()->address(),
                'previous_school' => fake()->company(),
                'previous_grade' => ['A', 'B', 'C'][array_rand(['A', 'B', 'C'])],
                'documents' => [],
                'status' => $statuses[array_rand($statuses)],
                'admin_notes' => null,
            ]);

            $index++;
        }

        // Add a few more applications without student links
        for ($i = 0; $i < 3; $i++) {
            Application::create([
                'user_id' => null,
                'application_number' => 'APP-EXT' . rand(1000, 9999),
                'first_name' => $firstNames[array_rand($firstNames)],
                'last_name' => $lastNames[array_rand($lastNames)],
                'email' => fake()->unique()->safeEmail(),
                'phone' => '+234 80' . rand(10000000, 99999999),
                'nida_number' => fake()->numerify('##############'),
                'date_of_birth' => fake()->dateTimeBetween('1995-01-01', '2005-01-01')->format('Y-m-d'),
                'gender' => ['Male', 'Female'][array_rand(['Male', 'Female'])],
                'course_applied' => $courses[array_rand($courses)],
                'level_applied' => $levels[array_rand($levels)],
                'address' => fake()->address(),
                'previous_school' => fake()->company(),
                'previous_grade' => ['A', 'B', 'C'][array_rand(['A', 'B', 'C'])],
                'documents' => [],
                'status' => $statuses[array_rand($statuses)],
                'admin_notes' => null,
            ]);
        }
    }
}
