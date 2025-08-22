@extends('layouts.teacher-dashboard-layout')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Saisir une nouvelle note</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Formulaire de saisie de note</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('teacher.grades.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="student_id">Étudiant:</label>
                    <select name="student_id" id="student_id" class="form-control" required>
                        <option value="">Sélectionner un étudiant</option>
                        @foreach($students as $student)
                            <option value="{{ $student->id }}">{{ $student->user->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="course_id">Cours:</label>
                    <select name="course_id" id="course_id" class="form-control" required>
                        <option value="">Sélectionner un cours</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}">{{ $course->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="grade_value">Note:</label>
                    <input type="number" name="grade" id="grade_value" class="form-control" step="0.01" min="0" max="20" required>
                </div>
                <div class="form-group">
                    <label for="assessment_type">Type d'évaluation:</label>
                    <input type="text" name="assessment_type" id="assessment_type" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="assessment_date">Date d'évaluation:</label>
                    <input type="date" name="assessment_date" id="assessment_date" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="comment">Commentaire (optionnel):</label>
                    <textarea name="comment" id="comment" class="form-control"></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Enregistrer la note</button>
                <a href="{{ route('teacher.dashboard') }}" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
</div>
@endsection