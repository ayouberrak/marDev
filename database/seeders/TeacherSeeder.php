<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class TeacherSeeder extends Seeder
{
    public function run(): void
    {
        $teacherUsers = User::whereIn('email', [
            'michel.leroy@mardev.com',
            'anne.girard@mardev.com',
            'paul.bonnet@mardev.com',
            'claire.lambert@mardev.com',
            'marc.rousseau@mardev.com',
        ])->get();

        $teachers = [
            [
                'first_name' => 'Michel',
                'last_name' => 'Leroy',
                'email' => 'michel.leroy@mardev.com',
                'phone' => '0145678901',
                'specialty' => 'Programmation Web',
                'department' => 'Informatique',
                'bio' => 'Docteur en informatique, spécialisé en développement web et bases de données.',
            ],
            [
                'first_name' => 'Anne',
                'last_name' => 'Girard',
                'email' => 'anne.girard@mardev.com',
                'phone' => '0145678902',
                'specialty' => 'Algèbre Linéaire',
                'department' => 'Mathématiques',
                'bio' => 'Professeure de mathématiques, experte en algèbre et analyse numérique.',
            ],
            [
                'first_name' => 'Paul',
                'last_name' => 'Bonnet',
                'email' => 'paul.bonnet@mardev.com',
                'phone' => '0145678903',
                'specialty' => 'Algorithmes et Structures de Données',
                'department' => 'Informatique',
                'bio' => 'Docteur en informatique théorique, spécialisé en complexité algorithmique.',
            ],
            [
                'first_name' => 'Claire',
                'last_name' => 'Lambert',
                'email' => 'claire.lambert@mardev.com',
                'phone' => '0145678904',
                'specialty' => 'Mécanique Quantique',
                'department' => 'Physique',
                'bio' => 'Professeure de physique, recherche en mécanique quantique et optique.',
            ],
            [
                'first_name' => 'Marc',
                'last_name' => 'Rousseau',
                'email' => 'marc.rousseau@mardev.com',
                'phone' => '0145678905',
                'specialty' => 'Réseaux et Sécurité',
                'department' => 'Informatique',
                'bio' => 'Expert en cybersécurité et administration de réseaux informatiques.',
            ],
        ];

        foreach ($teachers as $index => $teacherData) {
            $user = $teacherUsers[$index];
            $year = date('Y');
            $number = str_pad($index + 1, 4, '0', STR_PAD_LEFT);
            
            \App\Models\Teacher::create([
                'user_id' => 2, // L'ID de l'utilisateur associé
                'name' => 'Professeur Jean',
                'email' => 'prof@example.com',
                'password' => bcrypt('password'),
            ]);
        }
    }
}

