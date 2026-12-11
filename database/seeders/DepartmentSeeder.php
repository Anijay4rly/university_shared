<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $departments = [
            [
                'name'        => 'Computer Science',
                'code'        => 'CSC',
                'description' => 'Department of Computer Science and Information Technology',
                'is_active'   => true,
            ],
            [
                'name'        => 'Mathematics',
                'code'        => 'MTH',
                'description' => 'Department of Mathematics and Statistics',
                'is_active'   => true,
            ],
            [
                'name'        => 'Physics',
                'code'        => 'PHY',
                'description' => 'Department of Physics',
                'is_active'   => true,
            ],
            [
                'name'        => 'Chemistry',
                'code'        => 'CHM',
                'description' => 'Department of Chemistry',
                'is_active'   => true,
            ],
            [
                'name'        => 'Biology',
                'code'        => 'BIO',
                'description' => 'Department of Biological Sciences',
                'is_active'   => true,
            ],
            [
                'name'        => 'English',
                'code'        => 'ENG',
                'description' => 'Department of English and Literary Studies',
                'is_active'   => true,
            ],
            [
                'name'        => 'Economics',
                'code'        => 'ECO',
                'description' => 'Department of Economics',
                'is_active'   => true,
            ],
            [
                'name'        => 'Accounting',
                'code'        => 'ACC',
                'description' => 'Department of Accounting and Finance',
                'is_active'   => true,
            ],
        ];

        foreach ($departments as $department) {
            Department::create($department);
        }
    }
}
