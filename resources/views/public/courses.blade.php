@extends('layouts.public')

@section('title', 'Cours - MarDev')

@section('content')
<!-- Hero Section -->
<section class="hero-gradient text-white section-padding">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="display-4 fw-bold mb-4">
                    Catalogue des <span class="text-warning">Cours</span>
                </h1>
                <p class="lead mb-4">
                    Découvrez notre large gamme de cours dispensés par des professeurs experts. 
                    Trouvez la formation qui correspond à vos objectifs académiques.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <div class="bg-white bg-opacity-20 rounded px-3 py-2">
                        <i class="bi bi-book me-2"></i>{{ $courses->total() }} cours disponibles
                    </div>
                    <div class="bg-white bg-opacity-20 rounded px-3 py-2">
                        <i class="bi bi-people me-2"></i>Professeurs qualifiés
                    </div>
                    <div class="bg-white bg-opacity-20 rounded px-3 py-2">
                        <i class="bi bi-award me-2"></i>Certifications reconnues
                    </div>
                </div>
            </div>
            <div class="col-lg-4 text-center">
                <div class="bg-white bg-opacity-10 rounded-3 p-4">
                    <i class="bi bi-mortarboard display-1 text-warning"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Filters Section -->
<section class="py-4 bg-light border-bottom">
    <div class="container">
        <form method="GET" action="{{ route('public.courses') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label for="search" class="form-label fw-bold">Rechercher un cours</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control" id="search" name="search" 
                           value="{{ request('search') }}" placeholder="Nom, code, description...">
                </div>
            </div>
            
            <div class="col-md-3">
                <label for="semester" class="form-label fw-bold">Semestre</label>
                <select class="form-select" id="semester" name="semester">
                    <option value="">Tous les semestres</option>
                    @foreach($semesters as $semester)
                        <option value="{{ $semester }}" {{ request('semester') == $semester ? 'selected' : '' }}>
                            {{ $semester }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="col-md-2">
                <label for="credits" class="form-label fw-bold">Crédits</label>
                <select class="form-select" id="credits" name="credits">
                    <option value="">Tous</option>
                    @foreach($credits_options as $credit)
                        <option value="{{ $credit }}" {{ request('credits') == $credit ? 'selected' : '' }}>
                            {{ $credit }} crédits
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="col-md-3">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="bi bi-funnel me-1"></i>Filtrer
                    </button>
                    <a href="{{ route('public.courses') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</section>

<!-- Courses Grid -->
<section class="section-padding">
    <div class="container">
        @if($courses->count() > 0)
            <div class="row mb-4">
                <div class="col-md-6">
                    <h3 class="fw-bold">{{ $courses->total() }} cours trouvés</h3>
                    @if(request()->hasAny(['search', 'semester', 'credits']))
                        <p class="text-muted">
                            Résultats pour : 
                            @if(request('search'))
                                <span class="badge bg-primary">{{ request('search') }}</span>
                            @endif
                            @if(request('semester'))
                                <span class="badge bg-info">{{ request('semester') }}</span>
                            @endif
                            @if(request('credits'))
                                <span class="badge bg-success">{{ request('credits') }} crédits</span>
                            @endif
                        </p>
                    @endif
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="btn-group" role="group">
                        <input type="radio" class="btn-check" name="view" id="grid-view" checked>
                        <label class="btn btn-outline-secondary" for="grid-view">
                            <i class="bi bi-grid-3x3-gap"></i>
                        </label>
                        <input type="radio" class="btn-check" name="view" id="list-view">
                        <label class="btn btn-outline-secondary" for="list-view">
                            <i class="bi bi-list"></i>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Grid View -->
            <div id="courses-grid" class="row g-4">
                @foreach($courses as $course)
                <div class="col-lg-4 col-md-6">
                    <div class="card card-hover h-100">
                        <div class="card-header bg-white border-0 pb-0">
                            <div class="d-flex justify-content-between align-items-start">
                                <span class="badge bg-primary fs-6">{{ $course->code }}</span>
                                <div class="text-end">
                                    <span class="badge bg-success">{{ $course->credits }} crédits</span>
                                    <div class="small text-muted mt-1">{{ $course->hours_per_week }}h/semaine</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="card-body">
                            <h5 class="card-title fw-bold mb-3">{{ $course->name }}</h5>
                            
                            @if($course->description)
                                <p class="card-text text-muted mb-3">{{ Str::limit($course->description, 120) }}</p>
                            @endif
                            
                            <!-- Professor Info -->
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px;">
                                    <span class="fw-bold">
                                        {{ strtoupper(substr($course->teacher->first_name, 0, 1)) }}{{ strtoupper(substr($course->teacher->last_name, 0, 1)) }}
                                    </span>
                                </div>
                                <div>
                                    <div class="fw-bold">{{ $course->teacher->full_name }}</div>
                                    <small class="text-muted">{{ $course->teacher->specialty }}</small>
                                </div>
                            </div>
                            
                            <!-- Course Stats -->
                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <div class="bg-light rounded p-2 text-center">
                                        <div class="fw-bold text-primary">{{ $course->enrollments->count() }}</div>
                                        <small class="text-muted">Inscrits</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="bg-light rounded p-2 text-center">
                                        <div class="fw-bold text-info">{{ $course->max_students }}</div>
                                        <small class="text-muted">Places max</small>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Enrollment Progress -->
                            <div class="mb-3">
                                @php
                                    $enrollmentPercentage = $course->max_students > 0 ? ($course->enrollments->count() / $course->max_students) * 100 : 0;
                                @endphp
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <small class="text-muted">Disponibilité</small>
                                    <small class="text-muted">{{ number_format($enrollmentPercentage, 0) }}%</small>
                                </div>
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar {{ $enrollmentPercentage >= 80 ? 'bg-warning' : ($enrollmentPercentage >= 60 ? 'bg-info' : 'bg-success') }}" 
                                         style="width: {{ $enrollmentPercentage }}%"></div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="card-footer bg-white border-0">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-light text-dark">{{ $course->semester }}</span>
                                @auth
                                    <a href="{{ route('admin.courses.show', $course) }}" class="btn btn-primary btn-sm">
                                        <i class="bi bi-eye me-1"></i>Détails
                                    </a>
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-primary btn-sm">
                                        <i class="bi bi-box-arrow-in-right me-1"></i>Se connecter
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- List View (Hidden by default) -->
            <div id="courses-list" class="d-none">
                @foreach($courses as $course)
                <div class="card card-hover mb-3">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <div class="d-flex align-items-start">
                                    <div class="me-3">
                                        <span class="badge bg-primary fs-6">{{ $course->code }}</span>
                                        <div class="mt-1">
                                            <span class="badge bg-success">{{ $course->credits }} crédits</span>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5 class="fw-bold mb-2">{{ $course->name }}</h5>
                                        @if($course->description)
                                            <p class="text-muted mb-2">{{ Str::limit($course->description, 150) }}</p>
                                        @endif
                                        <div class="d-flex align-items-center">
                                            <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px;">
                                                <span class="small fw-bold">
                                                    {{ strtoupper(substr($course->teacher->first_name, 0, 1)) }}{{ strtoupper(substr($course->teacher->last_name, 0, 1)) }}
                                                </span>
                                            </div>
                                            <div>
                                                <div class="fw-bold">{{ $course->teacher->full_name }}</div>
                                                <small class="text-muted">{{ $course->teacher->specialty }}</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 text-md-end">
                                <div class="mb-2">
                                    <span class="badge bg-light text-dark">{{ $course->semester }}</span>
                                    <span class="badge bg-info">{{ $course->hours_per_week }}h/sem</span>
                                </div>
                                <div class="mb-2">
                                    <small class="text-muted">{{ $course->enrollments->count() }}/{{ $course->max_students }} inscrits</small>
                                </div>
                                @auth
                                    <a href="{{ route('admin.courses.show', $course) }}" class="btn btn-primary btn-sm">
                                        <i class="bi bi-eye me-1"></i>Voir détails
                                    </a>
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-primary btn-sm">
                                        <i class="bi bi-box-arrow-in-right me-1"></i>Se connecter
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-5">
                {{ $courses->links() }}
            </div>
        @else
            <!-- No Results -->
            <div class="text-center py-5">
                <i class="bi bi-search display-1 text-muted"></i>
                <h3 class="mt-4 mb-3">Aucun cours trouvé</h3>
                <p class="text-muted mb-4">
                    @if(request()->hasAny(['search', 'semester', 'credits']))
                        Aucun cours ne correspond à vos critères de recherche.
                    @else
                        Il n'y a actuellement aucun cours disponible.
                    @endif
                </p>
                @if(request()->hasAny(['search', 'semester', 'credits']))
                    <a href="{{ route('public.courses') }}" class="btn btn-primary">
                        <i class="bi bi-arrow-clockwise me-2"></i>Voir tous les cours
                    </a>
                @endif
            </div>
        @endif
    </div>
</section>

<!-- CTA Section -->
<section class="hero-gradient text-white section-padding">
    <div class="container text-center">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h2 class="display-5 fw-bold mb-4">Prêt à Commencer Votre Formation ?</h2>
                <p class="lead mb-4">
                    Inscrivez-vous dès maintenant et accédez à notre plateforme complète de gestion scolaire
                </p>
                <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center">
                    <a href="{{ route('register') }}" class="btn btn-warning btn-custom">
                        <i class="bi bi-person-plus me-2"></i>Créer un Compte
                    </a>
                    <a href="{{ route('public.contact') }}" class="btn btn-outline-light btn-custom">
                        <i class="bi bi-question-circle me-2"></i>Besoin d'aide ?
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const gridView = document.getElementById('grid-view');
    const listView = document.getElementById('list-view');
    const coursesGrid = document.getElementById('courses-grid');
    const coursesList = document.getElementById('courses-list');

    gridView.addEventListener('change', function() {
        if (this.checked) {
            coursesGrid.classList.remove('d-none');
            coursesList.classList.add('d-none');
        }
    });

    listView.addEventListener('change', function() {
        if (this.checked) {
            coursesGrid.classList.add('d-none');
            coursesList.classList.remove('d-none');
        }
    });
});
</script>
@endpush