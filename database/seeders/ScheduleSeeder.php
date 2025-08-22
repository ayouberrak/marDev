<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Schedule;
use App\Models\Course;
use App\Models\Teacher;

class ScheduleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Assurez-vous qu'il y a des cours et des professeurs existants
        $course = Course::first();
        $teacher = Teacher::first();

        if ($course && $teacher) {
            Schedule::create([
                'course_id' => $course->id,
                'teacher_id' => $teacher->id,
                'day_of_week' => 'Monday',
                'start_time' => '09:00:00',
                'end_time' => '10:00:00',
                'room_number' => 'A101',
            ]);
        } else {
            $this->command->info('Skipping ScheduleSeeder: No courses or teachers found. Please run CourseSeeder and TeacherSeeder first.');
        }
    }
}