<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Programme;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProgrammeSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $cs = Department::where('code', 'CSC')->first();
        $mth = Department::where('code', 'MTH')->first();
        $phy = Department::where('code', 'PHY')->first();

        $programmes = [
            [
                'name'        => 'Computer Science',
                'code'        => 'CSC',
                'description' => 'Bachelor of Science in Computer Science',
                'department_id'=> $cs ? $cs->id : null,
            ],
            [
                'name'        => 'Software Engineering',
                'code'        => 'SWE',
                'description' => 'Bachelor of Science in Software Engineering',
                'department_id'=> $cs ? $cs->id : null,
            ],
            [
                'name'        => 'Mathematics',
                'code'        => 'MTH',
                'description' => 'Bachelor of Science in Mathematics',
                'department_id'=> $mth ? $mth->id : null,
            ],
            [
                'name'        => 'Physics',
                'code'        => 'PHY',
                'description' => 'Bachelor of Science in Physics',
                'department_id'=> $phy ? $phy->id : null,
            ],
            [
                'name'        => 'Cybersecurity',
                'code'        => 'CYS',
                'description' => 'Bachelor of Science in Cybersecurity',
                'department_id'=> $cs ? $cs->id : null,
            ],
        ];

        foreach ($programmes as $programme) {
            Programme::create($programme);
        }
    }
}
