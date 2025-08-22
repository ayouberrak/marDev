<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $teacher = auth()->guard('teacher')->user();
        $courses = $teacher->courses;
        return view('teacher.dashboard', compact('teacher', 'courses'));
    }
}