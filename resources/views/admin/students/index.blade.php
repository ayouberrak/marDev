@extends('layouts.admin')

@section('title', 'Gestion des Étudiants')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Étudiants</h1>
    <a href="{{ route('admin.students.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Ajouter un Étudiant
    </a>
</div>

<!-- Filtres -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.students.index') }}" class="row g-3">
            <div class="col-md-4">
                <label for="search" class="form-label">Rechercher</label>
                <input type="text" class="form-control" id="search" name="search" 
                       value="{{ request('search') }}" placeholder="Nom, prénom, email...">
            </div>
            <div class="col-md-3">
                <label for="field_of_study" class="form-label">Filière</label>
                <select class="form-select" id="field_of_study" name="field_of_study">
                    <option value="">Toutes les filières</option>
                    @foreach($fields_of_study as $field)
                        <option value="{{ $field }}" {{ request('field_of_study') == $field ? 'selected' : '' }}>
                            {{ $field }}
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
                    <a href="{{ route('admin.students.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle me-1"></i>Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Liste des étudiants -->
<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">Liste des Étudiants ({{ $students->total() }})</h5>
    </div>
    <div class="card-body">
        @if($students->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>N° Étudiant</th>
                            <th>Nom Complet</th>
                            <th>Email</th>
                            <th>Filière</th>
                            <th>Année</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $student)
                        <tr>
                            <td><code>{{ $student->student_number }}</code></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                        {{ strtoupper(substr($student->first_name, 0, 1)) }}{{ strtoupper(substr($student->last_name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="fw-bold">{{ $student->full_name }}</div>
                                        <small class="text-muted">{{ $student->phone }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $student->email }}</td>
                            <td>
                                <span class="badge bg-info">{{ $student->field_of_study }}</span>
                            </td>
                            <td>{{ $student->year_of_study }}ème année</td>
                            <td>
                                @if($student->status == 'active')
                                    <span class="badge bg-success">Actif</span>
                                @elseif($student->status == 'inactive')
                                    <span class="badge bg-warning">Inactif</span>
                                @else
                                    <span class="badge bg-secondary">Diplômé</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.students.show', $student) }}" 
                                       class="btn btn-sm btn-outline-info" title="Voir">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.students.edit', $student) }}" 
                                       class="btn btn-sm btn-outline-primary" title="Modifier">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.students.destroy', $student) }}" 
                                          class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet étudiant ?')">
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
                {{ $students->links() }}
            </div>
        @else
            <div class="text-center py-4">
                <i class="bi bi-people display-1 text-muted"></i>
                <h4 class="mt-3">Aucun étudiant trouvé</h4>
                <p class="text-muted">Commencez par ajouter votre premier étudiant.</p>
                <a href="{{ route('admin.students.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>Ajouter un Étudiant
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