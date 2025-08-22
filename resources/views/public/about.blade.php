@extends('layouts.public')

@section('title', 'À Propos - MarDev')

@section('content')
<!-- Hero Section -->
<section class="hero-gradient text-white section-padding">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">
                    À Propos de <span class="text-warning">MarDev</span>
                </h1>
                <p class="lead mb-4">
                    Nous révolutionnons la gestion scolaire avec une plateforme moderne, 
                    intuitive et complète, conçue pour simplifier la vie des établissements d'enseignement.
                </p>
            </div>
            <div class="col-lg-6 text-center">
                <div class="bg-white bg-opacity-10 rounded-3 p-5">
                    <i class="bi bi-building display-1 text-warning"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mission Section -->
<section class="section-padding">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4">
                <h2 class="display-5 fw-bold mb-4 text-gradient">Notre Mission</h2>
                <p class="lead text-muted mb-4">
                    Simplifier et moderniser la gestion des établissements scolaires en offrant 
                    une solution technologique complète, accessible et efficace.
                </p>
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                <i class="bi bi-lightbulb"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold">Innovation</h6>
                                <p class="text-muted small">Technologies modernes et interface intuitive</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                <i class="bi bi-people"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold">Collaboration</h6>
                                <p class="text-muted small">Faciliter la communication entre tous les acteurs</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                <i class="bi bi-shield-check"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold">Sécurité</h6>
                                <p class="text-muted small">Protection des données et confidentialité</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <div class="bg-warning text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                <i class="bi bi-graph-up"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold">Performance</h6>
                                <p class="text-muted small">Optimisation des processus administratifs</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="bg-light rounded-3 p-5 text-center">
                    <i class="bi bi-target display-1 text-primary mb-4"></i>
                    <h4 class="fw-bold mb-3">Notre Vision</h4>
                    <p class="text-muted">
                        Devenir la référence mondiale en matière de solutions de gestion scolaire, 
                        en permettant aux établissements de se concentrer sur l'essentiel : l'éducation.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Values Section -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-lg-8 mx-auto">
                <h2 class="display-5 fw-bold mb-3 text-gradient">Nos Valeurs</h2>
                <p class="lead text-muted">
                    Les principes qui guident notre travail au quotidien
                </p>
            </div>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="card card-hover h-100 text-center p-4">
                    <div class="card-body">
                        <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                            <i class="bi bi-heart text-primary fs-2"></i>
                        </div>
                        <h5 class="card-title fw-bold">Passion</h5>
                        <p class="card-text text-muted">
                            Nous sommes passionnés par l'éducation et la technologie, 
                            et nous mettons cette passion au service de nos utilisateurs.
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="card card-hover h-100 text-center p-4">
                    <div class="card-body">
                        <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                            <i class="bi bi-gem text-success fs-2"></i>
                        </div>
                        <h5 class="card-title fw-bold">Excellence</h5>
                        <p class="card-text text-muted">
                            Nous visons l'excellence dans tout ce que nous faisons, 
                            de la conception à l'implémentation de nos solutions.
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="card card-hover h-100 text-center p-4">
                    <div class="card-body">
                        <div class="bg-info bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                            <i class="bi bi-handshake text-info fs-2"></i>
                        </div>
                        <h5 class="card-title fw-bold">Intégrité</h5>
                        <p class="card-text text-muted">
                            Nous agissons avec transparence et honnêteté, 
                            en respectant nos engagements envers nos clients.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="section-padding">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-lg-8 mx-auto">
                <h2 class="display-5 fw-bold mb-3 text-gradient">Notre Équipe Pédagogique</h2>
                <p class="lead text-muted">
                    Rencontrez nos professeurs experts qui font la richesse de MarDev
                </p>
            </div>
        </div>
        
        <div class="row g-4">
            @foreach($teachers as $teacher)
            <div class="col-lg-3 col-md-6">
                <div class="card card-hover h-100 text-center">
                    <div class="card-body p-4">
                        <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                            <span class="fs-4 fw-bold">
                                {{ strtoupper(substr($teacher->first_name, 0, 1)) }}{{ strtoupper(substr($teacher->last_name, 0, 1)) }}
                            </span>
                        </div>
                        <h5 class="card-title fw-bold">{{ $teacher->full_name }}</h5>
                        <p class="text-primary fw-bold">{{ $teacher->specialty }}</p>
                        <p class="text-muted small">{{ $teacher->department }}</p>
                        @if($teacher->bio)
                            <p class="card-text text-muted small">{{ Str::limit($teacher->bio, 100) }}</p>
                        @endif
                        <div class="mt-3">
                            <span class="badge bg-light text-dark">{{ $teacher->courses->count() }} cours</span>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- History Section -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="bg-white rounded-3 p-5">
                    <div class="row text-center">
                        <div class="col-6 mb-4">
                            <h3 class="fw-bold text-primary">2020</h3>
                            <p class="text-muted small">Création de MarDev</p>
                        </div>
                        <div class="col-6 mb-4">
                            <h3 class="fw-bold text-success">50+</h3>
                            <p class="text-muted small">Établissements partenaires</p>
                        </div>
                        <div class="col-6">
                            <h3 class="fw-bold text-info">10k+</h3>
                            <p class="text-muted small">Utilisateurs actifs</p>
                        </div>
                        <div class="col-6">
                            <h3 class="fw-bold text-warning">99%</h3>
                            <p class="text-muted small">Satisfaction client</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <h2 class="display-5 fw-bold mb-4 text-gradient">Notre Histoire</h2>
                <p class="lead text-muted mb-4">
                    Fondée en 2020 par une équipe d'experts en éducation et technologie, 
                    MarDev est née de la volonté de simplifier la gestion scolaire.
                </p>
                <div class="timeline">
                    <div class="d-flex mb-3">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                            <i class="bi bi-lightbulb"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold">2020 - Conception</h6>
                            <p class="text-muted small">Identification des besoins et développement de la première version</p>
                        </div>
                    </div>
                    <div class="d-flex mb-3">
                        <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                            <i class="bi bi-rocket"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold">2021 - Lancement</h6>
                            <p class="text-muted small">Mise en ligne de la plateforme et premiers clients</p>
                        </div>
                    </div>
                    <div class="d-flex mb-3">
                        <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                            <i class="bi bi-graph-up"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold">2022-2024 - Expansion</h6>
                            <p class="text-muted small">Croissance rapide et nouvelles fonctionnalités</p>
                        </div>
                    </div>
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
                <h2 class="display-5 fw-bold mb-4">Rejoignez l'Aventure MarDev</h2>
                <p class="lead mb-4">
                    Découvrez comment notre plateforme peut transformer la gestion de votre établissement
                </p>
                <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center">
                    <a href="{{ route('register') }}" class="btn btn-warning btn-custom">
                        <i class="bi bi-person-plus me-2"></i>Créer un Compte
                    </a>
                    <a href="{{ route('public.contact') }}" class="btn btn-outline-light btn-custom">
                        <i class="bi bi-envelope me-2"></i>Nous Contacter
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection