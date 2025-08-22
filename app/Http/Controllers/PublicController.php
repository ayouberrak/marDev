<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Teacher;
use App\Models\Student;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        $stats = [
            'students_count' => Student::where('status', 'active')->count(),
            'teachers_count' => Teacher::where('status', 'active')->count(),
            'courses_count' => Course::where('status', 'active')->count(),
            'enrollments_count' => Enrollment::where('status', 'enrolled')->count(),
        ];

        $featured_courses = Course::where('status', 'active')
            ->with('teacher')
            ->withCount('enrollments')
            ->orderBy('enrollments_count', 'desc')
            ->take(6)
            ->get();

        return view('public.home', compact('stats', 'featured_courses'));
    }

    public function about()
    {
        $teachers = Teacher::where('status', 'active')
            ->take(8)
            ->get();

        return view('public.about', compact('teachers'));
    }

    public function courses(Request $request)
    {
        $query = Course::where('status', 'active')->with(['teacher', 'enrollments']);

        // Filtres
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }

        if ($request->filled('credits')) {
            $query->where('credits', $request->credits);
        }

        $courses = $query->paginate(12);
        
        // Pour les filtres
        $semesters = Course::where('status', 'active')->distinct()->pluck('semester');
        $credits_options = Course::where('status', 'active')->distinct()->pluck('credits')->sort();

        return view('public.courses', compact('courses', 'semesters', 'credits_options'));
    }

    public function contact()
    {
        return view('public.contact');
    }

    public function submitContact(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10',
        ]);

        // Ici vous pouvez ajouter la logique pour envoyer l'email
        // ou sauvegarder le message dans la base de données

        return back()->with('success', 'Votre message a été envoyé avec succès. Nous vous répondrons dans les plus brefs délais.');
    }
}