@extends('layouts.admin')

@section('title', 'Détails de l\'Étudiant')

@section('content')
<div class="row">
    <div class="col-md-4">
        <!-- Informations personnelles -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bi bi-person me-2"></i>Informations Personnelles
                </h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <div class="avatar-lg bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center">
                        {{ strtoupper(substr($student->first_name, 0, 1)) }}{{ strtoupper(substr($student->last_name, 0, 1)) }}
                    </div>
                    <h4 class="mt-2 mb-0">{{ $student->full_name }}</h4>
                    <p class="text-muted">{{ $student->student_number }}</p>
                </div>

                <table class="table table-sm">
                    <tr>
                        <td><strong>Email :</strong></td>
                        <td>{{ $student->email }}</td>
                    </tr>
                    <tr>
                        <td><strong>Téléphone :</strong></td>
                        <td>{{ $student->phone ?? 'Non renseigné' }}</td>
                    </tr>
                    <tr>
                        <td><strong>Date de naissance :</strong></td>
                        <td>{{ $student->birth_date ? $student->birth_date->format('d/m/Y') : 'Non renseignée' }}</td>
                    </tr>
                    <tr>
                        <td><strong>Filière :</strong></td>
                        <td><span class="badge bg-info">{{ $student->field_of_study }}</span></td>
                    </tr>
                    <tr>
                        <td><strong>Année :</strong></td>
                        <td>{{ $student->year_of_study }}ème année</td>
                    </tr>
                    <tr>
                        <td><strong>Statut :</strong></td>
                        <td>
                            @if($student->status == 'active')
                                <span class="badge bg-success">Actif</span>
                            @elseif($student->status == 'inactive')
                                <span class="badge bg-warning">Inactif</span>
                            @else
                                <span class="badge bg-secondary">Diplômé</span>
                            @endif
                        </td>
                    </tr>
                </table>

                @if($student->address)
                    <div class="mt-3">
                        <strong>Adresse :</strong>
                        <p class="text-muted">{{ $student->address }}</p>
                    </div>
                @endif

                <div class="d-grid gap-2 mt-3">
                    <a href="{{ route('admin.students.edit', $student) }}" class="btn btn-primary">
                        <i class="bi bi-pencil me-2"></i>Modifier
                    </a>
                    <a href="{{ route('admin.students.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Retour à la liste
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <!-- Cours inscrits -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="bi bi-book me-2"></i>Cours Inscrits ({{ $student->enrollments->count() }})
                </h5>
                <a href="{{ route('admin.enrollments.create') }}?student_id={{ $student->id }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus me-1"></i>Nouvelle Inscription
                </a>
            </div>
            <div class="card-body">
                @if($student->enrollments->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Code</th>
                                    <th>Cours</th>
                                    <th>Professeur</th>
                                    <th>Crédits</th>
                                    <th>Date d'inscription</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($student->enrollments as $enrollment)
                                <tr>
                                    <td><code>{{ $enrollment->course->code }}</code></td>
                                    <td>{{ $enrollment->course->name }}</td>
                                    <td>{{ $enrollment->course->teacher->full_name }}</td>
                                    <td>{{ $enrollment->course->credits }}</td>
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
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-book display-4 text-muted"></i>
                        <h5 class="mt-3">Aucun cours inscrit</h5>
                        <p class="text-muted">Cet étudiant n'est inscrit à aucun cours pour le moment.</p>
                        <a href="{{ route('admin.enrollments.create') }}?student_id={{ $student->id }}" class="btn btn-primary">
                            <i class="bi bi-plus me-2"></i>Inscrire à un cours
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Notes -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bi bi-award me-2"></i>Notes et Évaluations
                </h5>
            </div>
            <div class="card-body">
                @if($student->grades->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Cours</th>
                                    <th>Type d'évaluation</th>
                                    <th>Note</th>
                                    <th>Pourcentage</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($student->grades->sortByDesc('assessment_date') as $grade)
                                <tr>
                                    <td>{{ $grade->course->name }}</td>
                                    <td>{{ $grade->assessment_type }}</td>
                                    <td>
                                        <span class="fw-bold {{ $grade->grade >= 10 ? 'text-success' : 'text-danger' }}">
                                            {{ $grade->grade }}/{{ $grade->max_grade }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="progress" style="height: 20px;">
                                            <div class="progress-bar {{ $grade->percentage >= 50 ? 'bg-success' : 'bg-danger' }}" 
                                                 style="width: {{ $grade->percentage }}%">
                                                {{ number_format($grade->percentage, 1) }}%
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $grade->assessment_date->format('d/m/Y') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Moyenne générale -->
                    @php
                        $averageGrade = $student->grades->avg('grade');
                        $averagePercentage = ($averageGrade / 20) * 100;
                    @endphp
                    <div class="alert alert-info mt-3">
                        <div class="row align-items-center">
                            <div class="col">
                                <strong>Moyenne générale :</strong>
                            </div>
                            <div class="col-auto">
                                <span class="h5 mb-0 {{ $averageGrade >= 10 ? 'text-success' : 'text-danger' }}">
                                    {{ number_format($averageGrade, 2) }}/20
                                </span>
                                <small class="text-muted">({{ number_format($averagePercentage, 1) }}%)</small>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-award display-4 text-muted"></i>
                        <h5 class="mt-3">Aucune note disponible</h5>
                        <p class="text-muted">Aucune évaluation n'a encore été saisie pour cet étudiant.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
.avatar-lg {
    width: 80px;
    height: 80px;
    font-size: 24px;
    font-weight: bold;
}
</style>
@endsection