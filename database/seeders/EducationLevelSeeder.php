<?php

namespace Database\Seeders;

use App\Models\EducationLevel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EducationLevelSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $levels = [
            [
                'name'        => 'NTA 4',
                'code'        => 'NTA4',
                'level'       => 4,
                'description' => 'National Technical Award Level 4 - Basic Technician Certificate',
            ],
            [
                'name'        => 'NTA 5',
                'code'        => 'NTA5',
                'level'       => 5,
                'description' => 'National Technical Award Level 5 - Ordinary Diploma',
            ],
            [
                'name'        => 'NTA 6',
                'code'        => 'NTA6',
                'level'       => 6,
                'description' => 'National Technical Award Level 6 - Higher Diploma',
            ],
            [
                'name'        => 'NTA 7',
                'code'        => 'NTA7',
                'level'       => 7,
                'description' => 'National Technical Award Level 7 - Bachelor Degree',
            ],
        ];

        foreach ($levels as $level) {
            EducationLevel::create($level);
        }
    }
}
