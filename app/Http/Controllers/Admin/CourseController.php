<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Teacher;
use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $query = Course::with('teacher');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('teacher_id')) {
            $query->where('teacher_id', $request->teacher_id);
        }

        $courses = $query->paginate(15);
        $teachers = Teacher::where('status', 'active')->get();

        return view('admin.courses.index', compact('courses', 'teachers'));
    }

    public function create()
    {
        $teachers = Teacher::all();
        return view('admin.courses.create', compact('teachers'));
    }
    public function store(StoreCourseRequest $request)
    {
        Course::create($request->validated());

        return redirect()->route('admin.courses.index')
            ->with('success', 'Cours créé avec succès.');
    }

    public function show(Course $course)
    {
        $course->load(['teacher', 'enrollments.student', 'schedules']);
        return view('admin.courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        $teachers = Teacher::where('status', 'active')->get();
        return view('admin.courses.edit', compact('course', 'teachers'));
    }

    public function update(UpdateCourseRequest $request, Course $course)
    {
        $course->update($request->validated());

        return redirect()->route('admin.courses.index')
            ->with('success', 'Cours mis à jour avec succès.');
    }

    public function destroy(Course $course)
    {
        $course->delete();
        return redirect()->route('admin.courses.index')
            ->with('success', 'Cours supprimé avec succès.');
    }
}