<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\EnrollmentController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\Admin\GradeController;
use App\Http\Controllers\Teacher\Auth\LoginController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\TeacherMiddleware;


Route::middleware(['auth', 'verified', 'is_admin'])->group(function () {
    Route::get('/admin/dashboard', [App\Http\Controllers\AdminController::class, 'index'])->name('admin.dashboard');
});
// Routes publiques
Route::get('/', [PublicController::class, 'home'])->name('public.home');
Route::get('/about', [PublicController::class, 'about'])->name('public.about');
Route::get('/courses', [PublicController::class, 'courses'])->name('public.courses');
Route::get('/contact', [PublicController::class, 'contact'])->name('public.contact');
Route::post('/contact', [PublicController::class, 'submitContact'])->name('public.contact.submit');

// Redirection après connexion vers le dashboard admin
Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Routes de profil utilisateur
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Routes Admin (nécessite une authentification)
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    // Tableau de bord
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    
    // Gestion des étudiants
    Route::resource('students', StudentController::class);
    
    // Gestion des professeurs
    Route::resource('teachers', TeacherController::class);
    
    // Gestion des cours
    Route::resource('courses', CourseController::class);
    
    // Gestion des inscriptions
    Route::resource('enrollments', EnrollmentController::class);
    Route::post('enrollments/bulk', [EnrollmentController::class, 'bulkEnroll'])->name('enrollments.bulk');
    
    // Gestion des emplois du temps
    Route::resource('schedules', ScheduleController::class);
    
    // Gestion des notes
    Route::resource('grades', GradeController::class);
    Route::get('courses/{course}/grades', [GradeController::class, 'courseGrades'])->name('courses.grades');
});

// Routes de Professeur
Route::middleware(['auth', 'role:teacher'])->name('teacher.')->prefix('teacher')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Teacher\DashboardController::class, 'index'])->name('dashboard');
    
    // Gestion des notes
    Route::resource('grades', App\Http\Controllers\Teacher\GradeController::class);
    
    // Gestion des absences
    Route::resource('absences', App\Http\Controllers\Teacher\AbsenceController::class);
    Route::get('/absences/create', [App\Http\Controllers\Teacher\AbsenceController::class, 'create'])->name('absences.create');
    Route::post('/absences', [App\Http\Controllers\Teacher\AbsenceController::class, 'store'])->name('absences.store');
    Route::get('/absences', [App\Http\Controllers\Teacher\AbsenceController::class, 'index'])->name('absences.index');
});
// Gestion des tests
Route::resource('tests', App\Http\Controllers\Teacher\TestController::class);
    
    // Messagerie avec les étudiants
    Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
    Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

Route::middleware(['auth', AdminMiddleware::class])->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
});

Route::middleware(['auth', TeacherMiddleware::class])->group(function () {
    Route::get('/teacher/dashboard', function () {
        return view('teacher.dashboard');
    })->name('teacher.dashboard');
});

// Route par défaut pour les utilisateurs connectés (par exemple, les étudiants)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
    
    // Messagerie avec les étudiants
    Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
    Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

Route::prefix('teacher')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('teacher.login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('teacher.logout');
});

// Messagerie avec les étudiants
Route::get('/messages', [App\Http\Controllers\Teacher\MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'show'])->name('messages.show');
Route::post('/messages/{student}', [App\Http\Controllers\Teacher\MessageController::class, 'store'])->name('messages.store');
// Remove this closing brace as it's unexpected and doesn't match any opening brace
// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';