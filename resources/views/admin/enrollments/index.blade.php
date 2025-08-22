@extends('layouts.admin')

@section('title', 'Gestion des Inscriptions')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Inscriptions</h1>
    <div class="btn-group">
        <a href="{{ route('admin.enrollments.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>Nouvelle Inscription
        </a>
        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#bulkEnrollModal">
            <i class="bi bi-people me-2"></i>Inscription en Masse
        </button>
    </div>
</div>

<!-- Filtres -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.enrollments.index') }}" class="row g-3">
            <div class="col-md-4">
                <label for="search" class="form-label">Rechercher</label>
                <input type="text" class="form-control" id="search" name="search" 
                       value="{{ request('search') }}" placeholder="Nom étudiant, cours...">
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
            <div class="col-md-2">
                <label for="status" class="form-label">Statut</label>
                <select class="form-select" id="status" name="status">
                    <option value="">Tous les statuts</option>
                    <option value="enrolled" {{ request('status') == 'enrolled' ? 'selected' : '' }}>Inscrit</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Terminé</option>
                    <option value="dropped" {{ request('status') == 'dropped' ? 'selected' : '' }}>Abandonné</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-outline-primary flex-grow-1">
                        <i class="bi bi-search me-1"></i>Filtrer
                    </button>
                    <a href="{{ route('admin.enrollments.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Liste des inscriptions -->
<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">Liste des Inscriptions ({{ $enrollments->total() }})</h5>
    </div>
    <div class="card-body">
        @if($enrollments->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Étudiant</th>
                            <th>Cours</th>
                            <th>Professeur</th>
                            <th>Date d'inscription</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($enrollments as $enrollment)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                        {{ strtoupper(substr($enrollment->student->first_name, 0, 1)) }}{{ strtoupper(substr($enrollment->student->last_name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="fw-bold">{{ $enrollment->student->full_name }}</div>
                                        <small class="text-muted">{{ $enrollment->student->student_number }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div>
                                    <div class="fw-bold">{{ $enrollment->course->name }}</div>
                                    <small class="text-muted">{{ $enrollment->course->code }} - {{ $enrollment->course->credits }} crédits</small>
                                </div>
                            </td>
                            <td>{{ $enrollment->course->teacher->full_name }}</td>
                            <td>{{ $enrollment->enrollment_date->format('d/m/Y') }}</td>
                            <td>
                                @if($enrollment->status == 'enrolled')
                                    <span class="badge bg-success">Inscrit</span>
                                @elseif($enrollment->status == 'completed')
                                    <span class="badge bg-primary">Terminé</span>
                                @else
                                    <span class="badge bg-warning">Abandonné</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.enrollments.show', $enrollment) }}" 
                                       class="btn btn-sm btn-outline-info" title="Voir">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.enrollments.edit', $enrollment) }}" 
                                       class="btn btn-sm btn-outline-primary" title="Modifier">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.enrollments.destroy', $enrollment) }}" 
                                          class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette inscription ?')">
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
                {{ $enrollments->links() }}
            </div>
        @else
            <div class="text-center py-4">
                <i class="bi bi-clipboard-check display-1 text-muted"></i>
                <h4 class="mt-3">Aucune inscription trouvée</h4>
                <p class="text-muted">Commencez par créer votre première inscription.</p>
                <a href="{{ route('admin.enrollments.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>Nouvelle Inscription
                </a>
            </div>
        @endif
    </div>
</div>

<!-- Modal Inscription en Masse -->
<div class="modal fade" id="bulkEnrollModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Inscription en Masse</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('admin.enrollments.bulk') }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="bulk_course_id" class="form-label">Cours <span class="text-danger">*</span></label>
                        <select class="form-select" id="bulk_course_id" name="course_id" required>
                            <option value="">Choisir un cours</option>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}">
                                    {{ $course->code }} - {{ $course->name }} ({{ $course->enrolled_students_count }}/{{ $course->max_students }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="bulk_enrollment_date" class="form-label">Date d'inscription <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="bulk_enrollment_date" name="enrollment_date" 
                               value="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Étudiants à inscrire <span class="text-danger">*</span></label>
                        <div class="border rounded p-3" style="max-height: 300px; overflow-y: auto;">
                            <div class="mb-2">
                                <input type="checkbox" id="select_all_students" class="form-check-input">
                                <label for="select_all_students" class="form-check-label fw-bold">Sélectionner tous</label>
                            </div>
                            <hr>
                            @foreach(\App\Models\Student::where('status', 'active')->get() as $student)
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input student-checkbox" 
                                           id="student_{{ $student->id }}" name="student_ids[]" value="{{ $student->id }}">
                                    <label for="student_{{ $student->id }}" class="form-check-label">
                                        {{ $student->full_name }} ({{ $student->student_number }}) - {{ $student->field_of_study }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-success">Inscrire les Étudiants</button>
                </div>
            </form>
        </div>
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

@push('scripts')
<script>
document.getElementById('select_all_students').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.student-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = this.checked;
    });
});
</script>
@endpush
@endsection