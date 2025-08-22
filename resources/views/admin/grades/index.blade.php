@extends('layouts.admin')

@section('title', 'Gestion des Notes')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Notes et Évaluations</h1>
    <a href="{{ route('admin.grades.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Ajouter une Note
    </a>
</div>

<!-- Filtres -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.grades.index') }}" class="row g-3">
            <div class="col-md-3">
                <label for="search" class="form-label">Rechercher Étudiant</label>
                <input type="text" class="form-control" id="search" name="search" 
                       value="{{ request('search') }}" placeholder="Nom, prénom...">
            </div>
            <div class="col-md-3">
                <label for="course_id" class="form-label">Cours</label>
                <select class="form-select" id="course_id" name="course_id">
                    <option value="">Tous les cours</option>
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}" {{ request('course_id') == $course->id ? 'selected' : '' }}>
                            {{ $course->code }} - {{ $course->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="assessment_type" class="form-label">Type d'évaluation</label>
                <select class="form-select" id="assessment_type" name="assessment_type">
                    <option value="">Tous les types</option>
                    @foreach($assessmentTypes as $type)
                        <option value="{{ $type }}" {{ request('assessment_type') == $type ? 'selected' : '' }}>
                            {{ $type }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-outline-primary flex-grow-1">
                        <i class="bi bi-search me-1"></i>Filtrer
                    </button>
                    <a href="{{ route('admin.grades.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Statistiques rapides -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Total Notes</h6>
                        <h4>{{ $grades->total() }}</h4>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-award fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Moyenne Générale</h6>
                        <h4>{{ number_format($grades->avg('grade') ?? 0, 2) }}/20</h4>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-graph-up fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Notes ≥ 10</h6>
                        <h4>{{ $grades->where('grade', '>=', 10)->count() }}</h4>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-check-circle fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Notes < 10</h6>
                        <h4>{{ $grades->where('grade', '<', 10)->count() }}</h4>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-exclamation-triangle fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Liste des notes -->
<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">Liste des Notes ({{ $grades->total() }})</h5>
    </div>
    <div class="card-body">
        @if($grades->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Étudiant</th>
                            <th>Cours</th>
                            <th>Type d'évaluation</th>
                            <th>Note</th>
                            <th>Pourcentage</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($grades as $grade)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                        {{ strtoupper(substr($grade->student->first_name, 0, 1)) }}{{ strtoupper(substr($grade->student->last_name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="fw-bold">{{ $grade->student->full_name }}</div>
                                        <small class="text-muted">{{ $grade->student->student_number }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div>
                                    <div class="fw-bold">{{ $grade->course->name }}</div>
                                    <small class="text-muted">{{ $grade->course->code }}</small>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-secondary">{{ $grade->assessment_type }}</span>
                            </td>
                            <td>
                                <span class="fw-bold fs-5 {{ $grade->grade >= 10 ? 'text-success' : 'text-danger' }}">
                                    {{ $grade->grade }}/{{ $grade->max_grade }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="progress me-2" style="width: 100px; height: 20px;">
                                        <div class="progress-bar {{ $grade->percentage >= 50 ? 'bg-success' : 'bg-danger' }}" 
                                             style="width: {{ $grade->percentage }}%">
                                        </div>
                                    </div>
                                    <span class="small">{{ number_format($grade->percentage, 1) }}%</span>
                                </div>
                            </td>
                            <td>{{ $grade->assessment_date->format('d/m/Y') }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.grades.show', $grade) }}" 
                                       class="btn btn-sm btn-outline-info" title="Voir">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.grades.edit', $grade) }}" 
                                       class="btn btn-sm btn-outline-primary" title="Modifier">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.grades.destroy', $grade) }}" 
                                          class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette note ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center">
                {{ $grades->links() }}
            </div>
        @else
            <div class="text-center py-4">
                <i class="bi bi-award display-1 text-muted"></i>
                <h4 class="mt-3">Aucune note trouvée</h4>
                <p class="text-muted">Commencez par ajouter votre première note.</p>
                <a href="{{ route('admin.grades.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>Ajouter une Note
                </a>
            </div>
        @endif
    </div>
</div>

<style>
.avatar-sm {
    width: 40px;
    height: 40px;
    font-size: 14px;
    font-weight: bold;
}
</style>
@endsection