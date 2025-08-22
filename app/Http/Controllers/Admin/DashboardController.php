<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'students_count' => Student::where('status', 'active')->count(),
            'teachers_count' => Teacher::where('status', 'active')->count(),
            'courses_count' => Course::where('status', 'active')->count(),
            'enrollments_count' => Enrollment::where('status', 'enrolled')->count(),
        ];

        $recent_enrollments = Enrollment::with(['student', 'course'])
            ->latest()
            ->take(5)
            ->get();

        $courses_by_enrollment = Course::withCount('enrollments')
            ->orderBy('enrollments_count', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recent_enrollments', 'courses_by_enrollment'));
    }
}