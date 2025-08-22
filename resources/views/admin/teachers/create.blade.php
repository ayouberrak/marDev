@extends('layouts.admin')

@section('title', 'Ajouter un Professeur')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bi bi-person-badge me-2"></i>Ajouter un Nouveau Professeur
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.teachers.store') }}">
                    @csrf

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="first_name" class="form-label">Prénom <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('first_name') is-invalid @enderror" 
                                   id="first_name" name="first_name" value="{{ old('first_name') }}" required>
                            @error('first_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="last_name" class="form-label">Nom <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('last_name') is-invalid @enderror" 
                                   id="last_name" name="last_name" value="{{ old('last_name') }}" required>
                            @error('last_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ old('email') }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">Téléphone</label>
                            <input type="tel" class="form-control @error('phone') is-invalid @enderror" 
                                   id="phone" name="phone" value="{{ old('phone') }}">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="specialty" class="form-label">Spécialité <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('specialty') is-invalid @enderror" 
                                   id="specialty" name="specialty" value="{{ old('specialty') }}" 
                                   placeholder="ex: Programmation Web, Mathématiques..." required>
                            @error('specialty')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="department" class="form-label">Département</label>
                            <select class="form-select @error('department') is-invalid @enderror" 
                                    id="department" name="department">
                                <option value="">Choisir un département</option>
                                <option value="Informatique" {{ old('department') == 'Informatique' ? 'selected' : '' }}>Informatique</option>
                                <option value="Mathématiques" {{ old('department') == 'Mathématiques' ? 'selected' : '' }}>Mathématiques</option>
                                <option value="Physique" {{ old('department') == 'Physique' ? 'selected' : '' }}>Physique</option>
                                <option value="Chimie" {{ old('department') == 'Chimie' ? 'selected' : '' }}>Chimie</option>
                                <option value="Biologie" {{ old('department') == 'Biologie' ? 'selected' : '' }}>Biologie</option>
                                <option value="Économie" {{ old('department') == 'Économie' ? 'selected' : '' }}>Économie</option>
                                <option value="Langues" {{ old('department') == 'Langues' ? 'selected' : '' }}>Langues</option>
                            </select>
                            @error('department')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="bio" class="form-label">Biographie</label>
                        <textarea class="form-control @error('bio') is-invalid @enderror" 
                                  id="bio" name="bio" rows="4" 
                                  placeholder="Décrivez l'expérience et les qualifications du professeur...">{{ old('bio') }}</textarea>
                        @error('bio')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Note :</strong> Un compte utilisateur sera automatiquement créé avec le mot de passe par défaut "password123". 
                        Le professeur pourra le modifier lors de sa première connexion.
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.teachers.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-2"></i>Retour
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Créer le Professeur
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection