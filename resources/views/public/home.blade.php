@extends('layouts.public')

@section('title', 'Accueil - MarDev')

@section('content')
<!-- Hero Section -->
<section class="hero-gradient text-white section-padding">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">
                    Révolutionnez la <span class="text-warning">Gestion Scolaire</span>
                </h1>
                <p class="lead mb-4">
                    MarDev simplifie l'administration de votre établissement avec une plateforme 
                    moderne, intuitive et complète pour gérer étudiants, professeurs et cours.
                </p>
                <div class="d-flex flex-column flex-sm-row gap-3">
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-warning btn-custom">
                            <i class="bi bi-speedometer2 me-2"></i>Tableau de Bord
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-warning btn-custom">
                            <i class="bi bi-rocket-takeoff me-2"></i>Commencer Maintenant
                        </a>
                        <a href="{{ route('public.courses') }}" class="btn btn-outline-light btn-custom">
                            <i class="bi bi-book me-2"></i>Découvrir les Cours
                        </a>
                    @endauth
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <div class="position-relative">
                    <div class="bg-white bg-opacity-10 rounded-3 p-5">
                        <i class="bi bi-mortarboard display-1 text-warning"></i>
                        <div class="row mt-4">
                            <div class="col-6">
                                <div class="bg-white bg-opacity-20 rounded p-3 mb-3">
                                    <i class="bi bi-people fs-4 text-warning"></i>
                                    <div class="fw-bold">{{ $stats['students_count'] }}</div>
                                    <small>Étudiants</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="bg-white bg-opacity-20 rounded p-3 mb-3">
                                    <i class="bi bi-person-badge fs-4 text-warning"></i>
                                    <div class="fw-bold">{{ $stats['teachers_count'] }}</div>
                                    <small>Professeurs</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-lg-8 mx-auto">
                <h2 class="display-5 fw-bold mb-3 text-gradient">Fonctionnalités Avancées</h2>
                <p class="lead text-muted">
                    Une solution complète pour moderniser la gestion de votre établissement
                </p>
            </div>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="card card-hover h-100 text-center p-4">
                    <div class="card-body">
                        <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                            <i class="bi bi-people text-primary fs-2"></i>
                        </div>
                        <h5 class="card-title fw-bold">Gestion des Étudiants</h5>
                        <p class="card-text text-muted">
                            Inscriptions simplifiées, profils détaillés, suivi académique personnalisé 
                            et gestion complète des filières d'études.
                        </p>
                        <a href="{{ route('public.courses') }}" class="btn btn-outline-primary">En savoir plus</a>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="card card-hover h-100 text-center p-4">
                    <div class="card-body">
                        <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                            <i class="bi bi-person-badge text-success fs-2"></i>
                        </div>
                        <h5 class="card-title fw-bold">Gestion des Professeurs</h5>
                        <p class="card-text text-muted">
                            Profils enseignants complets, gestion des spécialités, assignation 
                            automatique des cours et suivi des performances.
                        </p>
                        <a href="{{ route('public.about') }}" class="btn btn-outline-success">Découvrir l'équipe</a>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="card card-hover h-100 text-center p-4">
                    <div class="card-body">
                        <div class="bg-info bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                            <i class="bi bi-calendar3 text-info fs-2"></i>
                        </div>
                        <h5 class="card-title fw-bold">Planning Intelligent</h5>
                        <p class="card-text text-muted">
                            Emplois du temps automatisés, détection de conflits, gestion des salles 
                            et optimisation des ressources.
                        </p>
                        <a href="{{ route('login') }}" class="btn btn-outline-info">Voir le planning</a>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="card card-hover h-100 text-center p-4">
                    <div class="card-body">
                        <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                            <i class="bi bi-award text-warning fs-2"></i>
                        </div>
                        <h5 class="card-title fw-bold">Évaluations & Notes</h5>
                        <p class="card-text text-muted">
                            Saisie simplifiée des notes, calcul automatique des moyennes, 
                            bulletins personnalisés et analyses statistiques.
                        </p>
                        <a href="{{ route('register') }}" class="btn btn-outline-warning">Commencer</a>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="card card-hover h-100 text-center p-4">
                    <div class="card-body">
                        <div class="bg-danger bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                            <i class="bi bi-graph-up text-danger fs-2"></i>
                        </div>
                        <h5 class="card-title fw-bold">Analyses & Rapports</h5>
                        <p class="card-text text-muted">
                            Tableaux de bord interactifs, rapports détaillés, statistiques 
                            en temps réel et aide à la prise de décision.
                        </p>
                        <a href="{{ route('login') }}" class="btn btn-outline-danger">Voir les stats</a>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="card card-hover h-100 text-center p-4">
                    <div class="card-body">
                        <div class="bg-secondary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                            <i class="bi bi-shield-check text-secondary fs-2"></i>
                        </div>
                        <h5 class="card-title fw-bold">Sécurité & Confidentialité</h5>
                        <p class="card-text text-muted">
                            Protection des données personnelles, accès sécurisés, sauvegardes 
                            automatiques et conformité RGPD.
                        </p>
                        <a href="{{ route('public.contact') }}" class="btn btn-outline-secondary">Nous contacter</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Courses Preview Section -->
<section class="section-padding">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-lg-8 mx-auto">
                <h2 class="display-5 fw-bold mb-3 text-gradient">Cours Populaires</h2>
                <p class="lead text-muted">
                    Découvrez nos cours les plus demandés par les étudiants
                </p>
            </div>
        </div>
        
        <div class="row g-4">
            @foreach($featured_courses->take(3) as $course)
            <div class="col-lg-4 col-md-6">
                <div class="card card-hover h-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <span class="badge bg-primary">{{ $course->code }}</span>
                            <span class="badge bg-success">{{ $course->credits }} crédits</span>
                        </div>
                        <h5 class="card-title fw-bold">{{ $course->name }}</h5>
                        <p class="card-text text-muted">{{ Str::limit($course->description, 100) }}</p>
                        
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                {{ strtoupper(substr($course->teacher->first_name, 0, 1)) }}{{ strtoupper(substr($course->teacher->last_name, 0, 1)) }}
                            </div>
                            <div>
                                <div class="fw-bold">{{ $course->teacher->full_name }}</div>
                                <small class="text-muted">{{ $course->teacher->specialty }}</small>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                <i class="bi bi-people me-1"></i>{{ $course->enrollments_count }} inscrits
                            </small>
                            <small class="text-muted">{{ $course->semester }}</small>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="text-center mt-5">
            <a href="{{ route('public.courses') }}" class="btn btn-primary btn-custom">
                <i class="bi bi-book me-2"></i>Voir Tous les Cours
            </a>
        </div>
    </div>
</section>

<!-- Statistics Section -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="row text-center">
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="d-flex flex-column align-items-center">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 100px; height: 100px;">
                        <i class="bi bi-people display-6"></i>
                    </div>
                    <h3 class="fw-bold text-primary display-6">{{ $stats['students_count'] }}</h3>
                    <p class="text-muted fw-bold">Étudiants Actifs</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="d-flex flex-column align-items-center">
                    <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 100px; height: 100px;">
                        <i class="bi bi-person-badge display-6"></i>
                    </div>
                    <h3 class="fw-bold text-success display-6">{{ $stats['teachers_count'] }}</h3>
                    <p class="text-muted fw-bold">Professeurs Experts</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="d-flex flex-column align-items-center">
                    <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 100px; height: 100px;">
                        <i class="bi bi-book display-6"></i>
                    </div>
                    <h3 class="fw-bold text-info display-6">{{ $stats['courses_count'] }}</h3>
                    <p class="text-muted fw-bold">Cours Disponibles</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="d-flex flex-column align-items-center">
                    <div class="bg-warning text-white rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 100px; height: 100px;">
                        <i class="bi bi-clipboard-check display-6"></i>
                    </div>
                    <h3 class="fw-bold text-warning display-6">{{ $stats['enrollments_count'] }}</h3>
                    <p class="text-muted fw-bold">Inscriptions Actives</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="hero-gradient text-white section-padding">
    <div class="container text-center">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h2 class="display-5 fw-bold mb-4">Prêt à Moderniser Votre Établissement ?</h2>
                <p class="lead mb-4">
                    Rejoignez les centaines d'établissements qui font confiance à MarDev 
                    pour simplifier leur gestion scolaire.
                </p>
                <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center">
                    <a href="{{ route('register') }}" class="btn btn-warning btn-custom">
                        <i class="bi bi-rocket-takeoff me-2"></i>Commencer Gratuitement
                    </a>
                    <a href="{{ route('public.contact') }}" class="btn btn-outline-light btn-custom">
                        <i class="bi bi-telephone me-2"></i>Demander une Démo
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection