<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use App\Models\Worker;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class WorkerSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $users = User::whereDoesntHave('worker')->get();

        $departments = ['ICT', 'Finance', 'Registry', 'Library', 'Maintenance', 'Security', 'Administration'];
        $positions = ['System Administrator', 'Accountant', 'Records Officer', 'Librarian', 'Technician', 'Security Officer', 'Admin Assistant'];

        foreach ($users as $index => $user) {
            Worker::create([
                'user_id' => $user->id,
                'employee_id' => 'EMP' . str_pad($index + 1, 4, '0', STR_PAD_LEFT),
                'department' => $departments[array_rand($departments)],
                'position' => $positions[array_rand($positions)],
                'phone' => '+234 80' . rand(10000000, 99999999),
                'address' => fake()->address(),
                'date_of_birth' => fake()->dateTimeBetween('1975-01-01', '1995-01-01')->format('Y-m-d'),
                'hire_date' => fake()->dateTimeBetween('2015-01-01', '2024-01-01')->format('Y-m-d'),
                'salary' => rand(40000, 150000),
            ]);
        }
    }
}
