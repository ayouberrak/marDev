@extends('layouts.admin')

@section('title', 'Gestion des Cours')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Cours</h1>
    <a href="{{ route('admin.courses.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Créer un Cours
    </a>
</div>

<!-- Filtres -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.courses.index') }}" class="row g-3">
            <div class="col-md-4">
                <label for="search" class="form-label">Rechercher</label>
                <input type="text" class="form-control" id="search" name="search" 
                       value="{{ request('search') }}" placeholder="Nom du cours, code...">
            </div>
            <div class="col-md-3">
                <label for="teacher_id" class="form-label">Professeur</label>
                <select class="form-select" id="teacher_id" name="teacher_id">
                    <option value="">Tous les professeurs</option>
                    @foreach($teachers as $teacher)
                        <option value="{{ $teacher->id }}" {{ request('teacher_id') == $teacher->id ? 'selected' : '' }}>
                            {{ $teacher->full_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">&nbsp;</label>
                <div class="d-grid">
                    <button type="submit" class="btn btn-outline-primary">
                        <i class="bi bi-search me-1"></i>Filtrer
                    </button>
                </div>
            </div>
            <div class="col-md-2">
                <label class="form-label">&nbsp;</label>
                <div class="d-grid">
                    <a href="{{ route('admin.courses.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle me-1"></i>Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Liste des cours -->
<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">Liste des Cours ({{ $courses->total() }})</h5>
    </div>
    <div class="card-body">
        @if($courses->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Nom du Cours</th>
                            <th>Professeur</th>
                            <th>Crédits</th>
                            <th>Heures/Semaine</th>
                            <th>Inscrits</th>
                            <th>Semestre</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($courses as $course)
                        <tr>
                            <td><code class="bg-light px-2 py-1 rounded">{{ $course->code }}</code></td>
                            <td>
                                <div>
                                    <div class="fw-bold">{{ $course->name }}</div>
                                    @if($course->description)
                                        <small class="text-muted">{{ Str::limit($course->description, 50) }}</small>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                        {{ strtoupper(substr($course->teacher->first_name, 0, 1)) }}{{ strtoupper(substr($course->teacher->last_name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="fw-bold">{{ $course->teacher->full_name }}</div>
                                        <small class="text-muted">{{ $course->teacher->specialty }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-primary">{{ $course->credits }} crédits</span>
                            </td>
                            <td>{{ $course->hours_per_week }}h</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <span class="badge bg-info me-2">{{ $course->enrolled_students_count }}/{{ $course->max_students }}</span>
                                    <div class="progress flex-grow-1" style="height: 8px;">
                                        <div class="progress-bar" style="width: {{ ($course->enrolled_students_count / $course->max_students) * 100 }}%"></div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $course->semester }}</td>
                            <td>
                                @if($course->status == 'active')
                                    <span class="badge bg-success">Actif</span>
                                @else
                                    <span class="badge bg-warning">Inactif</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.courses.show', $course) }}" 
                                       class="btn btn-sm btn-outline-info" title="Voir">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.courses.edit', $course) }}" 
                                       class="btn btn-sm btn-outline-primary" title="Modifier">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="{{ route('admin.courses.grades', $course) }}" 
                                       class="btn btn-sm btn-outline-warning" title="Notes">
                                        <i class="bi bi-award"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.courses.destroy', $course) }}" 
                                          class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce cours ?')">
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
                {{ $courses->links() }}
            </div>
        @else
            <div class="text-center py-4">
                <i class="bi bi-book display-1 text-muted"></i>
                <h4 class="mt-3">Aucun cours trouvé</h4>
                <p class="text-muted">Commencez par créer votre premier cours.</p>
                <a href="{{ route('admin.courses.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>Créer un Cours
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