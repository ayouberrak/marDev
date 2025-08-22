<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Enrollment;
use App\Models\Student;
use App\Models\Course;

class EnrollmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Assurez-vous qu'il y a des étudiants et des cours existants
        $student = Student::first();
        $course = Course::first();

        if ($student && $course) {
            Enrollment::create([
                'student_id' => $student->id,
                'course_id' => $course->id,
                'enrollment_date' => now(),
                'status' => 'active',
            ]);
        } else {
            $this->command->info('Skipping EnrollmentSeeder: No students or courses found. Please run StudentSeeder and CourseSeeder first.');
        }
    }
}