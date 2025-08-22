<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Grade;
use App\Models\Enrollment;
use Faker\Factory as Faker;

class GradeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();
        $enrollments = Enrollment::all();

        if ($enrollments->isEmpty()) {
            $this->command->info('Skipping GradeSeeder: No enrollments found. Please run EnrollmentSeeder first.');
            return;
        }

        foreach ($enrollments as $enrollment) {
            // Create a grade for each enrollment
            Grade::create([
                'enrollment_id' => $enrollment->id,
                'grade' => $faker->randomFloat(2, 0, 20), // Generate a random grade between 0 and 20
                'comments' => $faker->sentence(),
            ]);
        }

        $this->command->info('Grades seeded successfully.');
    }
}