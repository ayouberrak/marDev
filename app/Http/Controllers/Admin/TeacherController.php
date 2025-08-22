<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use App\Models\User;
use App\Http\Requests\StoreTeacherRequest;
use App\Http\Requests\UpdateTeacherRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        $query = Teacher::with('user');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('specialty', 'like', "%{$search}%");
            });
        }

        $teachers = $query->paginate(15);
        return view('admin.teachers.index', compact('teachers'));
    }

    public function create()
    {
        return view('admin.teachers.create');
    }

    public function store(StoreTeacherRequest $request)
    {
        $user = User::create([
            'name' => $request->first_name . ' ' . $request->last_name,
            'email' => $request->email,
            'password' => Hash::make('password123'),
        ]);

        Teacher::create([
            'user_id' => $user->id,
            'employee_number' => $this->generateEmployeeNumber(),
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'specialty' => $request->specialty,
            'department' => $request->department,
            'bio' => $request->bio,
        ]);

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Professeur créé avec succès.');
    }

    public function show(Teacher $teacher)
    {
        $teacher->load('courses.enrollments');
        return view('admin.teachers.show', compact('teacher'));
    }

    public function edit(Teacher $teacher)
    {
        return view('admin.teachers.edit', compact('teacher'));
    }

    public function update(UpdateTeacherRequest $request, Teacher $teacher)
    {
        $teacher->update($request->validated());

        $teacher->user->update([
            'name' => $request->first_name . ' ' . $request->last_name,
            'email' => $request->email,
        ]);

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Professeur mis à jour avec succès.');
    }

    public function destroy(Teacher $teacher)
    {
        $teacher->user->delete();
        return redirect()->route('admin.teachers.index')
            ->with('success', 'Professeur supprimé avec succès.');
    }

    private function generateEmployeeNumber()
    {
        $year = date('Y');
        $lastTeacher = Teacher::whereYear('created_at', $year)
            ->orderBy('id', 'desc')
            ->first();

        $number = $lastTeacher ? (int)substr($lastTeacher->employee_number, -4) + 1 : 1;
        return 'T' . $year . str_pad($number, 4, '0', STR_PAD_LEFT);
    }
}