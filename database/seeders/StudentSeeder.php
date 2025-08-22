<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer un utilisateur associé pour l'étudiant
        $user = User::create([
            'name' => 'John Doe Student',
            'email' => 'student@example.com',
            'password' => Hash::make('password'), // Remplacez 'password' par un mot de passe sécurisé
            'is_admin' => false, // Assurez-vous que ce n'est pas un admin
        ]);

        // Créer l'étudiant et l'associer à l'utilisateur créé
        Student::create([
            'user_id' => $user->id,
            'student_number' => 'STU12345',
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'student@example.com', // L'email peut être le même que l'utilisateur ou différent selon votre logique
            'phone' => '123-456-7890',
            'birth_date' => '2000-01-01', // Correction ici : 'birth_date' au lieu de 'date_of_birth'
            'field_of_study' => 'Computer Science',
            'year_of_study' => 3,
            'address' => '123 Main St',
            'status' => 'active',
        ]);

        // Vous pouvez ajouter d'autres étudiants ici si nécessaire
    }
}