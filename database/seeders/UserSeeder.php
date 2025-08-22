<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::create([
            'name' => 'Administrateur',
            'email' => 'admin@mardev.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // Sample users for students and teachers
        $users = [
            ['name' => 'Jean Dupont', 'email' => 'jean.dupont@student.mardev.com'],
            ['name' => 'Marie Martin', 'email' => 'marie.martin@student.mardev.com'],
            ['name' => 'Pierre Bernard', 'email' => 'pierre.bernard@student.mardev.com'],
            ['name' => 'Sophie Dubois', 'email' => 'sophie.dubois@student.mardev.com'],
            ['name' => 'Lucas Moreau', 'email' => 'lucas.moreau@student.mardev.com'],
            ['name' => 'Emma Petit', 'email' => 'emma.petit@student.mardev.com'],
            ['name' => 'Thomas Roux', 'email' => 'thomas.roux@student.mardev.com'],
            ['name' => 'Léa Fournier', 'email' => 'lea.fournier@student.mardev.com'],
            
            // Teachers
            ['name' => 'Dr. Michel Leroy', 'email' => 'michel.leroy@mardev.com'],
            ['name' => 'Prof. Anne Girard', 'email' => 'anne.girard@mardev.com'],
            ['name' => 'Dr. Paul Bonnet', 'email' => 'paul.bonnet@mardev.com'],
            ['name' => 'Prof. Claire Lambert', 'email' => 'claire.lambert@mardev.com'],
            ['name' => 'Dr. Marc Rousseau', 'email' => 'marc.rousseau@mardev.com'],
        ];

        foreach ($users as $userData) {
            User::create([
                'name' => $userData['name'],
                'email' => $userData['email'],
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]);
        }

        \App\Models\User::factory()->create([
            'name' => 'Teacher User',
            'email' => 'teacher@example.com',
            'password' => bcrypt('password'), // Le mot de passe est 'password'
            'is_admin' => false,
        ]);
    }
}