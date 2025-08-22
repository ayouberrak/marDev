@extends('layouts.admin')

@section('title', 'Emploi du Temps')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Emploi du Temps</h1>
    <a href="{{ route('admin.schedules.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Ajouter un Horaire
    </a>
</div>

<!-- Vue Calendrier -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="card-title mb-0">
            <i class="bi bi-calendar3 me-2"></i>Planning Hebdomadaire
        </h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered schedule-table">
                <thead class="table-light">
                    <tr>
                        <th style="width: 120px;">Horaires</th>
                        <th>Lundi</th>
                        <th>Mardi</th>
                        <th>Mercredi</th>
                        <th>Jeudi</th>
                        <th>Vendredi</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $timeSlots = [
                            '08:00-10:00' => '08:00 - 10:00',
                            '10:15-12:15' => '10:15 - 12:15',
                            '14:00-16:00' => '14:00 - 16:00',
                            '16:15-18:15' => '16:15 - 18:15'
                        ];
                        $days = ['monday' => 'Lundi', 'tuesday' => 'Mardi', 'wednesday' => 'Mercredi', 'thursday' => 'Jeudi', 'friday' => 'Vendredi'];
                    @endphp
                    
                    @foreach($timeSlots as $slot => $slotLabel)
                    <tr>
                        <td class="fw-bold text-center align-middle bg-light">{{ $slotLabel }}</td>
                        @foreach(array_keys($days) as $day)
                        <td class="schedule-cell">
                            @if(isset($weeklySchedule[$day][$slot]))
                                @foreach($weeklySchedule[$day][$slot] as $schedule)
                                <div class="schedule-item mb-2 p-2 rounded border-start border-4 border-primary bg-light">
                                    <div class="fw-bold text-primary">{{ $schedule->course->code }}</div>
                                    <div class="small">{{ $schedule->course->name }}</div>
                                    <div class="small text-muted">
                                        <i class="bi bi-person me-1"></i>{{ $schedule->course->teacher->full_name }}
                                    </div>
                                    <div class="small text-muted">
                                        <i class="bi bi-geo-alt me-1"></i>{{ $schedule->room ?? 'Salle non définie' }}
                                    </div>
                                    <div class="mt-1">
                                        <span class="badge bg-{{ $schedule->type == 'lecture' ? 'primary' : ($schedule->type == 'lab' ? 'success' : 'warning') }}">
                                            {{ ucfirst($schedule->type) }}
                                        </span>
                                    </div>
                                    <div class="mt-1">
                                        <a href="{{ route('admin.schedules.edit', $schedule) }}" class="btn btn-sm btn-outline-primary me-1">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.schedules.destroy', $schedule) }}" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                    onclick="return confirm('Supprimer cet horaire ?')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                                @endforeach
                            @endif
                        </td>
                        @endforeach
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Filtres et Liste -->
<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">Liste des Horaires</h5>
    </div>
    <div class="card-body">
        <!-- Filtres -->
        <form method="GET" action="{{ route('admin.schedules.index') }}" class="row g-3 mb-4">
            <div class="col-md-4">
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
                <label for="day_of_week" class="form-label">Jour</label>
                <select class="form-select" id="day_of_week" name="day_of_week">
                    <option value="">Tous les jours</option>
                    <option value="monday" {{ request('day_of_week') == 'monday' ? 'selected' : '' }}>Lundi</option>
                    <option value="tuesday" {{ request('day_of_week') == 'tuesday' ? 'selected' : '' }}>Mardi</option>
                    <option value="wednesday" {{ request('day_of_week') == 'wednesday' ? 'selected' : '' }}>Mercredi</option>
                    <option value="thursday" {{ request('day_of_week') == 'thursday' ? 'selected' : '' }}>Jeudi</option>
                    <option value="friday" {{ request('day_of_week') == 'friday' ? 'selected' : '' }}>Vendredi</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-outline-primary flex-grow-1">
                        <i class="bi bi-search me-1"></i>Filtrer
                    </button>
                    <a href="{{ route('admin.schedules.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle"></i>
                    </a>
                </div>
            </div>
        </form>

        @if($schedules->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Cours</th>
                            <th>Professeur</th>
                            <th>Jour</th>
                            <th>Horaire</th>
                            <th>Salle</th>
                            <th>Type</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($schedules as $schedule)
                        <tr>
                            <td>
                                <div>
                                    <div class="fw-bold">{{ $schedule->course->name }}</div>
                                    <small class="text-muted">{{ $schedule->course->code }}</small>
                                </div>
                            </td>
                            <td>{{ $schedule->course->teacher->full_name }}</td>
                            <td>
                                @php
                                    $dayNames = [
                                        'monday' => 'Lundi',
                                        'tuesday' => 'Mardi', 
                                        'wednesday' => 'Mercredi',
                                        'thursday' => 'Jeudi',
                                        'friday' => 'Vendredi',
                                        'saturday' => 'Samedi',
                                        'sunday' => 'Dimanche'
                                    ];
                                @endphp
                                {{ $dayNames[$schedule->day_of_week] }}
                            </td>
                            <td>
                                <span class="badge bg-secondary">
                                    {{ substr($schedule->start_time, 0, 5) }} - {{ substr($schedule->end_time, 0, 5) }}
                                </span>
                            </td>
                            <td>{{ $schedule->room ?? 'Non définie' }}</td>
                            <td>
                                <span class="badge bg-{{ $schedule->type == 'lecture' ? 'primary' : ($schedule->type == 'lab' ? 'success' : 'warning') }}">
                                    {{ ucfirst($schedule->type) }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.schedules.show', $schedule) }}" 
                                       class="btn btn-sm btn-outline-info" title="Voir">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.schedules.edit', $schedule) }}" 
                                       class="btn btn-sm btn-outline-primary" title="Modifier">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.schedules.destroy', $schedule) }}" 
                                          class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet horaire ?')">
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
                {{ $schedules->links() }}
            </div>
        @else
            <div class="text-center py-4">
                <i class="bi bi-calendar3 display-1 text-muted"></i>
                <h4 class="mt-3">Aucun horaire trouvé</h4>
                <p class="text-muted">Commencez par ajouter votre premier horaire.</p>
                <a href="{{ route('admin.schedules.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>Ajouter un Horaire
                </a>
            </div>
        @endif
    </div>
</div>

<style>
.schedule-table {
    font-size: 0.9rem;
}

.schedule-cell {
    min-height: 120px;
    vertical-align: top;
    padding: 8px;
}

.schedule-item {
    min-height: 100px;
    position: relative;
}

.schedule-item:last-child {
    margin-bottom: 0 !important;
}

@media (max-width: 768px) {
    .schedule-table {
        font-size: 0.8rem;
    }
    
    .schedule-cell {
        min-height: 80px;
    }
    
    .schedule-item {
        min-height: 60px;
    }
}
</style>
@endsection