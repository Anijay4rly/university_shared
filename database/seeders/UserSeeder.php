<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $users = [
            [
                'name'     => 'System Administrator',
                'email'    => 'admin@university.edu',
                'password' => bcrypt('password123'),
            ],
            [
                'name'     => 'John Mensah',
                'email'    => 'j.mensah@university.edu',
                'password' => bcrypt('password123'),
            ],
            [
                'name'     => 'Sarah Adebayo',
                'email'    => 's.adebayo@university.edu',
                'password' => bcrypt('password123'),
            ],
            [
                'name'     => 'Michael Osei',
                'email'    => 'm.osei@university.edu',
                'password' => bcrypt('password123'),
            ],
            [
                'name'     => 'Grace Nkosi',
                'email'    => 'g.nkosi@university.edu',
                'password' => bcrypt('password123'),
            ],
            [
                'name'     => 'David Kamau',
                'email'    => 'd.kamau@university.edu',
                'password' => bcrypt('password123'),
            ],
            [
                'name'     => 'Fatima Ibrahim',
                'email'    => 'f.ibrahim@university.edu',
                'password' => bcrypt('password123'),
            ],
            [
                'name'     => 'Peter Ochieng',
                'email'    => 'p.ochieng@university.edu',
                'password' => bcrypt('password123'),
            ],
            [
                'name'     => 'Amina Diallo',
                'email'    => 'a.diallo@university.edu',
                'password' => bcrypt('password123'),
            ],
            [
                'name'     => 'Kwame Asare',
                'email'    => 'k.asare@university.edu',
                'password' => bcrypt('password123'),
            ],
        ];

        foreach ($users as $userData) {
            User::create($userData);
        }
    }
}
