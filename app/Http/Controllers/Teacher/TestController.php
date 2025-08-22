<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TestController extends Controller
{
    public function index()
    {
        return view('teacher.tests.index');
    }

    public function create()
    {
        return view('teacher.tests.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'course_id' => 'required|exists:courses,id',
            'date' => 'required|date',
            'description' => 'nullable|string'
        ]);

        // Logique pour créer un test

        return redirect()->route('teacher.tests.index')
            ->with('success', 'Test créé avec succès');
    }
}