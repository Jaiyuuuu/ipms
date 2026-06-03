<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $users = [
            // The Executive & HR Accounts
            ['name' => 'System Admin', 'email' => 'admin@ua.edu.ph', 'role' => 'admin'],
            ['name' => 'HR Personnel', 'email' => 'hr@ua.edu.ph', 'role' => 'hr'],
            ['name' => 'VP Academic', 'email' => 'vp@ua.edu.ph', 'role' => 'vp'],
            ['name' => 'University President', 'email' => 'president@ua.edu.ph', 'role' => 'president'],
            
            // The Academic Chain
            ['name' => 'Trishia Tamano', 'email' => 'faculty@ua.edu.ph', 'role' => 'faculty'],
            ['name' => 'Program Head', 'email' => 'head@ua.edu.ph', 'role' => 'head'],
            ['name' => 'College Dean', 'email' => 'dean@ua.edu.ph', 'role' => 'dean'],
        ];

        foreach ($users as $userData) {
            User::updateOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'password' => Hash::make('defense123'),
                    'role' => $userData['role'],
                ]
            );
        }
    }
}