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
            // 1. System Operations
            ['name' => 'System Admin', 'email' => 'admin@ua.edu.ph', 'role' => 'admin'],
            ['name' => 'IT Support', 'email' => 'it@ua.edu.ph', 'role' => 'it'],
            
            // 2. The Academic Pipeline
            ['name' => 'Faculty Member', 'email' => 'faculty@ua.edu.ph', 'role' => 'faculty'],
            ['name' => 'Program Head', 'email' => 'head@ua.edu.ph', 'role' => 'head'],
            ['name' => 'College Dean', 'email' => 'dean@ua.edu.ph', 'role' => 'dean'],
            
            // 3. The Administrative Pipeline
            ['name' => 'Office Staff', 'email' => 'staff@ua.edu.ph', 'role' => 'staff'],
            ['name' => 'Office Supervisor', 'email' => 'supervisor@ua.edu.ph', 'role' => 'supervisor'],
            ['name' => 'Department Director', 'email' => 'director@ua.edu.ph', 'role' => 'director'],
            
            // 4. Executive & HR
            ['name' => 'HR Personnel', 'email' => 'hr@ua.edu.ph', 'role' => 'hr'],
            ['name' => 'VP Academic', 'email' => 'vp@ua.edu.ph', 'role' => 'vp'],
            ['name' => 'University President', 'email' => 'president@ua.edu.ph', 'role' => 'president'],
        ];

        foreach ($users as $userData) {
            User::updateOrCreate(
                ['email' => $userData['email']], // Look for existing user by email
                [
                    'name' => $userData['name'],
                    'role' => $userData['role'],
                    'password' => Hash::make('password'), // Universal test password
                    'email_verified_at' => now(),
                ]
            );
        }

        $this->command->info('✅ Organizational Chart successfully seeded! All 11 roles are ready to use. Password is: password');
    }
}