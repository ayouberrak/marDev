<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student; // Assurez-vous d'importer les modèles nécessaires
use App\Models\Teacher;
use App\Models\Course;

class AdminController extends Controller
{
    /**
     * Display the admin dashboard.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Récupérez les données nécessaires pour les statistiques
        $stats = [
            'students_count' => Student::count(),
            'teachers_count' => Teacher::count(),
            'courses_count' => Course::count(),
            // Ajoutez d'autres statistiques si nécessaire
        ];

        // Passez la variable $stats à la vue admin.dashboard
        return view('admin.dashboard', compact('stats'));
    }
}
