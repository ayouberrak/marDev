@extends('layouts.teacher-dashboard-layout')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">{{ __('Marquer une Absence') }}</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">{{ __('Formulaire d\'Absence') }}</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('teacher.absences.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="student_id">{{ __('Étudiant') }}</label>
                    <select name="student_id" id="student_id" class="form-control @error('student_id') is-invalid @enderror" required>
                        <option value="">{{ __('Sélectionner un étudiant') }}</option>
                        {{-- Loop through students here --}}
                        {{-- @foreach($students as $student)
                            <option value="{{ $student->id }}">{{ $student->user->name }}</option>
                        @endforeach --}}
                    </select>
                    @error('student_id')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="course_id">{{ __('Cours') }}</label>
                    <select name="course_id" id="course_id" class="form-control @error('course_id') is-invalid @enderror" required>
                        <option value="">{{ __('Sélectionner un cours') }}</option>
                        {{-- Loop through courses here --}}
                        {{-- @foreach($courses as $course)
                            <option value="{{ $course->id }}">{{ $course->name }}</option>
                        @endforeach --}}
                    </select>
                    @error('course_id')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="date">{{ __('Date') }}</label>
                    <input type="date" name="date" id="date" class="form-control @error('date') is-invalid @enderror" value="{{ old('date') }}" required>
                    @error('date')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="reason">{{ __('Raison (Optionnel)') }}</label>
                    <textarea name="reason" id="reason" class="form-control @error('reason') is-invalid @enderror">{{ old('reason') }}</textarea>
                    @error('reason')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">{{ __('Enregistrer l\'Absence') }}</button>
                <a href="{{ route('teacher.absences.index') }}" class="btn btn-secondary">{{ __('Annuler') }}</a>
            </form>
        </div>
    </div>
</div>
@endsection