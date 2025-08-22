<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\Student;
use App\Models\Course;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    public function index()
    {
        $grades = Grade::with(['student', 'course'])->get();
        $courses = \App\Models\Course::all(); // Add this line to fetch all courses
        return view('teacher.grades.index', compact('grades', 'courses')); // Pass 'courses' to the view
    }

    public function create()
    {
        $students = Student::all();
        $courses = Course::all();
        return view('teacher.grades.create', compact('students', 'courses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_id' => 'required|exists:courses,id',
            'grade' => 'required|numeric|min:0|max:20',
            'assessment_type' => 'required|string|max:255',
            'assessment_date' => 'required|date', // Add validation for assessment_date
            'comment' => 'nullable|string'
        ]);

        Grade::create($validated);

        return redirect()->route('teacher.grades.index')
            ->with('success', 'Note ajoutée avec succès');
    }
}