<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class StudentSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $studentRole = Role::where('slug', 'student')->first();
        $users = User::whereDoesntHave('student')->get();

        foreach ($users as $index => $user) {
            $student = Student::create([
                'user_id' => $user->id,
                'student_id' => 'STU' . str_pad($index + 1, 4, '0', STR_PAD_LEFT),
                'course' => match (($index) % 5) {
                    0 => 'Computer Science',
                    1 => 'Business Administration',
                    2 => 'Electrical Engineering',
                    3 => 'Accounting',
                    default => 'Mass Communication',
                },
                'level' => match (($index) % 4) {
                    0 => '100',
                    1 => '200',
                    2 => '300',
                    default => '400',
                },
                'department' => match (($index) % 3) {
                    0 => 'Science',
                    1 => 'Art',
                    default => 'Management',
                },
                'phone' => '+234 80' . rand(10000000, 99999999),
                'address' => fake()->address(),
                'date_of_birth' => fake()->dateTimeBetween('1995-01-01', '2005-01-01')->format('Y-m-d'),
                'next_of_kin' => fake()->name(),
                'next_of_kin_phone' => '+234 80' . rand(10000000, 99999999),
            ]);

            if ($studentRole && !$user->roles->contains($studentRole)) {
                $user->roles()->attach($studentRole);
            }
        }
    }
}
