@extends('layouts.teacher-dashboard-layout')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Notes et Évaluations</h1>
        <a href="{{ route('teacher.grades.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Ajouter une Note
        </a>
    </div>

    <!-- Filtres -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="form-group">
                <input type="text" class="form-control" placeholder="Rechercher Étudiant" id="searchStudent">
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <select class="form-control" id="coursFilter">
                    <option value="">Tous les cours</option>
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}">{{ $course->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <select class="form-control" id="typeFilter">
                    <option value="">Tous les types</option>
                    <option value="exam">Examen</option>
                    <option value="quiz">Quiz</option>
                    <option value="devoir">Devoir</option>
                </select>
            </div>
        </div>
        <div class="col-md-2">
            <button class="btn btn-outline-primary w-100" id="filterBtn">
                <i class="fas fa-search"></i> Filtrer
            </button>
        </div>
    </div>

    <!-- Cartes statistiques -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Notes</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $grades->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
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
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Moyenne Générale</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($grades->avg('grade'), 2) }}/20</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chart-line fa-2x text-gray-300"></i>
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
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Notes ≥ 10</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $grades->where('grade', '>=', 10)->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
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
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Notes < 10</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $grades->where('grade', '<', 10)->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des Notes -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Liste des Notes ({{ $grades->count() }})</h6>
        </div>
        <div class="card-body">
            @if($grades->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Étudiant</th>
                                <th>Cours</th>
                                <th>Note</th>
                                <th>Type</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($grades as $grade)
                                <tr>
                                    <td>{{ $grade->student->user->name }}</td>
                                    <td>{{ $grade->course->name }}</td>
                                    <td>{{ $grade->grade }}/20</td>
                                    <td>{{ $grade->type ?? 'Non spécifié' }}</td>
                                    <td>{{ $grade->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        <a href="#" class="btn btn-sm btn-primary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="#" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <img src="/images/empty-grades.svg" alt="Aucune note" class="mb-3" style="max-width: 200px">
                    <h4 class="text-gray-500">Aucune note trouvée</h4>
                    <p class="text-gray-400">Commencez par ajouter votre première note.</p>
                    <a href="{{ route('teacher.grades.create') }}" class="btn btn-primary mt-3">
                        <i class="fas fa-plus"></i> Ajouter une Note
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Initialisation des filtres
    $('#searchStudent, #coursFilter, #typeFilter').on('change', function() {
        // Logique de filtrage à implémenter
    });

    $('#filterBtn').on('click', function() {
        // Logique de filtrage à implémenter
    });
});
</script>
@endpush