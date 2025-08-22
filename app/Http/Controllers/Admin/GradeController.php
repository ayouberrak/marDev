<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\Student;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    public function index(Request $request)
    {
        $query = Grade::with(['student', 'course']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('student', function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }

        if ($request->filled('assessment_type')) {
            $query->where('assessment_type', $request->assessment_type);
        }

        $grades = $query->latest('assessment_date')->paginate(15);
        $courses = Course::where('status', 'active')->get();
        $assessmentTypes = Grade::distinct()->pluck('assessment_type');

        return view('admin.grades.index', compact('grades', 'courses', 'assessmentTypes'));
    }

    public function create(Request $request)
    {
        $courses = Course::where('status', 'active')->get();
        $selectedCourse = $request->course_id ? Course::find($request->course_id) : null;
        $students = Student::all();

        return view('admin.grades.create', compact('courses', 'selectedCourse', 'students'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_id' => 'required|exists:courses,id',
            'assessment_type' => 'required|string|max:255',
            'grade' => 'required|numeric|min:0|max:20',
            'max_grade' => 'required|numeric|min:1|max:20',
            'assessment_date' => 'required|date',
            'comments' => 'nullable|string',
        ]);

        // Vérifier que l'étudiant est inscrit au cours
        $enrollment = Enrollment::where('student_id', $request->student_id)
            ->where('course_id', $request->course_id)
            ->where('status', 'enrolled')
            ->first();

        if (!$enrollment) {
            return back()->withErrors(['student_id' => 'L\'étudiant n\'est pas inscrit à ce cours.']);
        }

        Grade::create($request->all());

        return redirect()->route('admin.grades.index')
            ->with('success', 'Note ajoutée avec succès.');
    }

    public function show(Grade $grade)
    {
        $grade->load(['student', 'course.teacher']);
        return view('admin.grades.show', compact('grade'));
    }

    public function edit(Grade $grade)
    {
        $courses = Course::where('status', 'active')->get();
        $students = Student::whereHas('enrollments', function($q) use ($grade) {
            $q->where('course_id', $grade->course_id)->where('status', 'enrolled');
        })->get();

        return view('admin.grades.edit', compact('grade', 'courses', 'students'));
    }

    public function update(Request $request, Grade $grade)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_id' => 'required|exists:courses,id',
            'assessment_type' => 'required|string|max:255',
            'grade' => 'required|numeric|min:0|max:20',
            'max_grade' => 'required|numeric|min:1|max:20',
            'assessment_date' => 'required|date',
            'comments' => 'nullable|string',
        ]);

        $grade->update($request->all());

        return redirect()->route('admin.grades.index')
            ->with('success', 'Note mise à jour avec succès.');
    }

    public function destroy(Grade $grade)
    {
        $grade->delete();
        return redirect()->route('admin.grades.index')
            ->with('success', 'Note supprimée avec succès.');
    }

    public function courseGrades(Course $course)
    {
        $enrollments = Enrollment::where('course_id', $course->id)
            ->where('status', 'enrolled')
            ->with(['student', 'student.grades' => function($q) use ($course) {
                $q->where('course_id', $course->id);
            }])
            ->get();

        $assessmentTypes = Grade::where('course_id', $course->id)
            ->distinct()
            ->pluck('assessment_type');

        return view('admin.grades.course-grades', compact('course', 'enrollments', 'assessmentTypes'));
    }
}