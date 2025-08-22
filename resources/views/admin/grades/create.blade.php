@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Ajouter une note') }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('admin.grades.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="student_id" class="form-label">{{ __('Étudiant') }}</label>
                            <select class="form-control @error('student_id') is-invalid @enderror" id="student_id" name="student_id" required>
                                <option value="">{{ __('Sélectionner un étudiant') }}</option>
                                @foreach($students as $student)
                                    <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                                        {{ $student->first_name }} {{ $student->last_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('student_id')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="course_id" class="form-label">{{ __('Cours') }}</label>
                            <select class="form-control @error('course_id') is-invalid @enderror" id="course_id" name="course_id" required>
                                <option value="">{{ __('Sélectionner un cours') }}</option>
                                @foreach($courses as $course)
                                    <option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>
                                        {{ $course->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('course_id')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="grade" class="form-label">{{ __('Note') }}</label>
                            <input type="number" step="0.01" min="0" max="20" class="form-control @error('grade') is-invalid @enderror" id="grade" name="grade" value="{{ old('grade') }}" required>
                            @error('grade')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="comments" class="form-label">{{ __('Commentaire') }}</label>
                            <textarea class="form-control @error('comments') is-invalid @enderror" id="comments" name="comments" rows="3">{{ old('comments') }}</textarea>
                            @error('comments')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="assessment_type" class="form-label">{{ __('Type d\'évaluation') }}</label>
                            <input type="text" class="form-control @error('assessment_type') is-invalid @enderror" id="assessment_type" name="assessment_type" value="{{ old('assessment_type') }}" required>
                            @error('assessment_type')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="max_grade" class="form-label">{{ __('Note maximale') }}</label>
                            <input type="number" step="0.01" min="1" max="20" class="form-control @error('max_grade') is-invalid @enderror" id="max_grade" name="max_grade" value="{{ old('max_grade') }}" required>
                            @error('max_grade')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="assessment_date" class="form-label">{{ __('Date d\'évaluation') }}</label>
                            <input type="date" class="form-control @error('assessment_date') is-invalid @enderror" id="assessment_date" name="assessment_date" value="{{ old('assessment_date') }}" required>
                            @error('assessment_date')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary">
                                {{ __('Enregistrer la note') }}
                            </button>
                            <a href="{{ route('admin.grades.index') }}" class="btn btn-secondary">
                                {{ __('Annuler') }}
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection