@extends('layouts.teacher-dashboard-layout')

@section('content')
<div class="container-fluid">
    <h1 class="mt-4">Tableau de bord Professeur</h1>

    <div class="row mt-4">
        <!-- Stat Cards -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Mes Cours</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $courses->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-book fa-2x text-gray-300"></i>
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
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Notes à saisir</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $teacher->grades()->whereNull('grade')->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-edit fa-2x text-gray-300"></i>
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
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Messages non lus</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">0</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-comments fa-2x text-gray-300"></i>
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
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Tests à venir</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">0</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Quick Actions -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Actions rapides</h6>
                </div>
                <div class="card-body">
                    <a href="{{ route('teacher.grades.create') }}" class="btn btn-primary btn-icon-split mb-2">
                        <span class="icon text-white-50"><i class="fas fa-edit"></i></span>
                        <span class="text">Saisir des notes</span>
                    </a>
                    <a href="{{ route('teacher.absences.create') }}" class="btn btn-success btn-icon-split mb-2">
                        <span class="icon text-white-50"><i class="fas fa-user-times"></i></span>
                        <span class="text">Marquer des absences</span>
                    </a>
                    <a href="{{ route('teacher.tests.create') }}" class="btn btn-warning btn-icon-split mb-2">
                        <span class="icon text-white-50"><i class="fas fa-calendar-alt"></i></span>
                        <span class="text">Planifier un test</span>
                    </a>
                    <a href="{{ route('teacher.messages.index') }}" class="btn btn-info btn-icon-split mb-2">
                        <span class="icon text-white-50"><i class="fas fa-comments"></i></span>
                        <span class="text">Messages</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- My Courses -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Mes cours</h6>
                </div>
                <div class="card-body">
                    <div class="list-group">
                        @foreach($courses as $course)
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                {{ $course->name }}
                                <span class="badge badge-primary badge-pill">{{ $course->students->count() }} étudiants</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection