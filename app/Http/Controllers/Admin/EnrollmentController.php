<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Student;
use App\Models\Course;
use Illuminate\Http\Request;
use Carbon\Carbon;

class EnrollmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Enrollment::with(['student', 'course.teacher']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('student', function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%");
            })->orWhereHas('course', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $enrollments = $query->latest()->paginate(15);
        $courses = Course::where('status', 'active')->get();

        return view('admin.enrollments.index', compact('enrollments', 'courses'));
    }

    public function create(Request $request)
    {
        $students = Student::all(); // Enlever le filtre de statut pour voir tous les étudiants
        $courses = Course::where('status', 'active')->get();
        
        $selectedStudent = $request->student_id ? Student::find($request->student_id) : null;
        $selectedCourse = $request->course_id ? Course::find($request->course_id) : null;
    
        return view('admin.enrollments.create', compact('students', 'courses', 'selectedStudent', 'selectedCourse'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_id' => 'required|exists:courses,id',
            'enrollment_date' => 'required|date',
        ]);

        // Vérifier si l'étudiant n'est pas déjà inscrit à ce cours
        $existingEnrollment = Enrollment::where('student_id', $request->student_id)
            ->where('course_id', $request->course_id)
            ->first();

        if ($existingEnrollment) {
            return back()->withErrors(['course_id' => 'L\'étudiant est déjà inscrit à ce cours.']);
        }

        // Vérifier la capacité du cours
        $course = Course::find($request->course_id);
        $currentEnrollments = $course->enrollments()->where('status', 'enrolled')->count();

        if ($currentEnrollments >= $course->max_students) {
            return back()->withErrors(['course_id' => 'Le cours a atteint sa capacité maximale.']);
        }

        Enrollment::create([
            'student_id' => $request->student_id,
            'course_id' => $request->course_id,
            'enrollment_date' => $request->enrollment_date,
            'status' => 'enrolled',
        ]);

        return redirect()->route('admin.enrollments.index')
            ->with('success', 'Inscription créée avec succès.');
    }

    public function show(Enrollment $enrollment)
    {
        $enrollment->load(['student', 'course.teacher', 'course.schedules']);
        return view('admin.enrollments.show', compact('enrollment'));
    }

    public function edit(Enrollment $enrollment)
    {
        $students = Student::where('status', 'active')->get();
        $courses = Course::where('status', 'active')->get();
        return view('admin.enrollments.edit', compact('enrollment', 'students', 'courses'));
    }

    public function update(Request $request, Enrollment $enrollment)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_id' => 'required|exists:courses,id',
            'enrollment_date' => 'required|date',
            'status' => 'required|in:enrolled,completed,dropped',
        ]);

        $enrollment->update($request->all());

        return redirect()->route('admin.enrollments.index')
            ->with('success', 'Inscription mise à jour avec succès.');
    }

    public function destroy(Enrollment $enrollment)
    {
        $enrollment->delete();
        return redirect()->route('admin.enrollments.index')
            ->with('success', 'Inscription supprimée avec succès.');
    }

    public function bulkEnroll(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'student_ids' => 'required|array',
            'student_ids.*' => 'exists:students,id',
            'enrollment_date' => 'required|date',
        ]);

        $course = Course::find($request->course_id);
        $enrollmentDate = Carbon::parse($request->enrollment_date);
        $successCount = 0;
        $errors = [];

        foreach ($request->student_ids as $studentId) {
            // Vérifier si l'étudiant n'est pas déjà inscrit
            $existingEnrollment = Enrollment::where('student_id', $studentId)
                ->where('course_id', $request->course_id)
                ->first();

            if (!$existingEnrollment) {
                // Vérifier la capacité
                $currentEnrollments = $course->enrollments()->where('status', 'enrolled')->count();
                
                if ($currentEnrollments < $course->max_students) {
                    Enrollment::create([
                        'student_id' => $studentId,
                        'course_id' => $request->course_id,
                        'enrollment_date' => $enrollmentDate,
                        'status' => 'enrolled',
                    ]);
                    $successCount++;
                } else {
                    $errors[] = "Capacité maximale atteinte pour le cours.";
                    break;
                }
            }
        }

        $message = "$successCount étudiant(s) inscrit(s) avec succès.";
        if (!empty($errors)) {
            $message .= " Erreurs: " . implode(', ', $errors);
        }

        return redirect()->route('admin.enrollments.index')->with('success', $message);
    }
}