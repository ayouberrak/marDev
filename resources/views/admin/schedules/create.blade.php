@extends('layouts.admin')

@section('title', 'Ajouter un Horaire')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bi bi-calendar-plus me-2"></i>Ajouter un Nouvel Horaire
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.schedules.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="course_id" class="form-label">Cours <span class="text-danger">*</span></label>
                        <select class="form-select @error('course_id') is-invalid @enderror" 
                                id="course_id" name="course_id" required>
                            <option value="">Choisir un cours</option>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}" 
                                        {{ old('course_id', $selectedCourse?->id) == $course->id ? 'selected' : '' }}>
                                    {{ $course->code }} - {{ $course->name }} ({{ $course->teacher->full_name }})
                                </option>
                            @endforeach
                        </select>
                        @error('course_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="day_of_week" class="form-label">Jour de la semaine <span class="text-danger">*</span></label>
                            <select class="form-select @error('day_of_week') is-invalid @enderror" 
                                    id="day_of_week" name="day_of_week" required>
                                <option value="">Choisir un jour</option>
                                <option value="monday" {{ old('day_of_week') == 'monday' ? 'selected' : '' }}>Lundi</option>
                                <option value="tuesday" {{ old('day_of_week') == 'tuesday' ? 'selected' : '' }}>Mardi</option>
                                <option value="wednesday" {{ old('day_of_week') == 'wednesday' ? 'selected' : '' }}>Mercredi</option>
                                <option value="thursday" {{ old('day_of_week') == 'thursday' ? 'selected' : '' }}>Jeudi</option>
                                <option value="friday" {{ old('day_of_week') == 'friday' ? 'selected' : '' }}>Vendredi</option>
                                <option value="saturday" {{ old('day_of_week') == 'saturday' ? 'selected' : '' }}>Samedi</option>
                                <option value="sunday" {{ old('day_of_week') == 'sunday' ? 'selected' : '' }}>Dimanche</option>
                            </select>
                            @error('day_of_week')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="type" class="form-label">Type de cours <span class="text-danger">*</span></label>
                            <select class="form-select @error('type') is-invalid @enderror" 
                                    id="type" name="type" required>
                                <option value="">Choisir un type</option>
                                <option value="lecture" {{ old('type') == 'lecture' ? 'selected' : '' }}>Cours magistral</option>
                                <option value="lab" {{ old('type') == 'lab' ? 'selected' : '' }}>Travaux pratiques</option>
                                <option value="tutorial" {{ old('type') == 'tutorial' ? 'selected' : '' }}>Travaux dirigés</option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="start_time" class="form-label">Heure de début <span class="text-danger">*</span></label>
                            <input type="time" class="form-control @error('start_time') is-invalid @enderror" 
                                   id="start_time" name="start_time" value="{{ old('start_time') }}" required>
                            @error('start_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="end_time" class="form-label">Heure de fin <span class="text-danger">*</span></label>
                            <input type="time" class="form-control @error('end_time') is-invalid @enderror" 
                                   id="end_time" name="end_time" value="{{ old('end_time') }}" required>
                            @error('end_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="room" class="form-label">Salle</label>
                        <input type="text" class="form-control @error('room') is-invalid @enderror" 
                               id="room" name="room" value="{{ old('room') }}" 
                               placeholder="ex: A101, Lab Informatique, Amphithéâtre...">
                        @error('room')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Note :</strong> Le système vérifiera automatiquement les conflits d'horaires pour la salle sélectionnée.
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.schedules.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-2"></i>Retour
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Créer l'Horaire
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Suggestions d'horaires prédéfinis
document.addEventListener('DOMContentLoaded', function() {
    const startTimeInput = document.getElementById('start_time');
    const endTimeInput = document.getElementById('end_time');
    
    // Créer des boutons de suggestion d'horaires
    const timeSlots = [
        { start: '08:00', end: '10:00', label: '08:00 - 10:00' },
        { start: '10:15', end: '12:15', label: '10:15 - 12:15' },
        { start: '14:00', end: '16:00', label: '14:00 - 16:00' },
        { start: '16:15', end: '18:15', label: '16:15 - 18:15' }
    ];
    
    const suggestionDiv = document.createElement('div');
    suggestionDiv.className = 'mb-3';
    suggestionDiv.innerHTML = '<label class="form-label">Créneaux suggérés :</label><div class="d-flex flex-wrap gap-2"></div>';
    
    const buttonContainer = suggestionDiv.querySelector('div');
    
    timeSlots.forEach(slot => {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'btn btn-outline-secondary btn-sm';
        button.textContent = slot.label;
        button.onclick = function() {
            startTimeInput.value = slot.start;
            endTimeInput.value = slot.end;
        };
        buttonContainer.appendChild(button);
    });
    
    // Insérer avant le champ "Salle"
    const roomField = document.querySelector('input[name="room"]').closest('.mb-3');
    roomField.parentNode.insertBefore(suggestionDiv, roomField);
});
</script>
@endpush
@endsection