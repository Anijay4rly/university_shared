<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            RoleSeeder::class,
            PermissionSeeder::class,
            RolePermissionSeeder::class,
            UserRoleSeeder::class,
            DepartmentSeeder::class,
            EducationLevelSeeder::class,
            ProgrammeSeeder::class,
            CourseSeeder::class,
            CourseProgrammeSeeder::class,
            StudentSeeder::class,
            WorkerSeeder::class,
            ResultSeeder::class,
            ApplicationSeeder::class,
            FeeStructureSeeder::class,
            PackageSeeder::class,
            IntegrationSeeder::class,
        ]);
    }
}
