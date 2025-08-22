<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AbsenceController extends Controller
{
    public function index()
    {
        return view('teacher.absences.index');
    }

    public function create()
    {
        // You might need to pass data like students and courses to the view
        return view('teacher.absences.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_id' => 'required|exists:courses,id',
            'date' => 'required|date',
            'reason' => 'nullable|string'
        ]);

        // Logique pour enregistrer l'absence

        return redirect()->route('teacher.absences.index')
            ->with('success', 'Absence enregistrée');
    }
}