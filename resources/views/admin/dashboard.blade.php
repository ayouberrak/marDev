@extends('layouts.admin')

@section('title', 'Tableau de bord')

@section('content')
<div class="row">
    <!-- Stats Cards -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Étudiants Actifs
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['students_count'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-people fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Professeurs
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['teachers_count'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-person-badge fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Cours Actifs
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['courses_count'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-book fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Inscriptions
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['enrollments_count'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-clipboard-check fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Inscriptions récentes -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Inscriptions Récentes</h6>
            </div>
            <div class="card-body">
                @if($recent_enrollments->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Étudiant</th>
                                    <th>Cours</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recent_enrollments as $enrollment)
                                <tr>
                                    <td>{{ $enrollment->student->full_name }}</td>
                                    <td>{{ $enrollment->course->name }}</td>
                                    <td>{{ $enrollment->enrollment_date->format('d/m/Y') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted">Aucune inscription récente.</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Cours populaires -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Cours les Plus Populaires</h6>
            </div>
            <div class="card-body">
                @if($courses_by_enrollment->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Cours</th>
                                    <th>Professeur</th>
                                    <th>Inscrits</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($courses_by_enrollment as $course)
                                <tr>
                                    <td>{{ $course->name }}</td>
                                    <td>{{ $course->teacher->full_name }}</td>
                                    <td>
                                        <span class="badge bg-primary">{{ $course->enrollments_count }}</span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted">Aucun cours disponible.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Actions rapides -->
<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Actions Rapides</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('admin.students.create') }}" class="btn btn-primary btn-block">
                            <i class="bi bi-person-plus me-2"></i>
                            Ajouter un Étudiant
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('admin.teachers.create') }}" class="btn btn-success btn-block">
                            <i class="bi bi-person-badge me-2"></i>
                            Ajouter un Professeur
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('admin.courses.create') }}" class="btn btn-info btn-block">
                            <i class="bi bi-book me-2"></i>
                            Créer un Cours
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('admin.enrollments.create') }}" class="btn btn-warning btn-block">
                            <i class="bi bi-clipboard-plus me-2"></i>
                            Nouvelle Inscription
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.border-left-primary {
    border-left: 0.25rem solid #4e73df !important;
}
.border-left-success {
    border-left: 0.25rem solid #1cc88a !important;
}
.border-left-info {
    border-left: 0.25rem solid #36b9cc !important;
}
.border-left-warning {
    border-left: 0.25rem solid #f6c23e !important;
}
.btn-block {
    width: 100%;
}
</style>
@endsection