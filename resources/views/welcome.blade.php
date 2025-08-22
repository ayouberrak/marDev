<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'MarDev') }} - Plateforme de Gestion Scolaire</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        
        .feature-card {
            transition: transform 0.3s ease;
            border: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
        }
        
        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
        }
        
        .btn-custom {
            padding: 12px 30px;
            font-weight: 500;
            border-radius: 25px;
            transition: all 0.3s ease;
        }
        
        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <span class="text-danger">Mar</span><span class="text-dark">Dev</span>
            </a>
            
            <div class="navbar-nav ms-auto">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary me-2">
                            <i class="bi bi-speedometer2 me-1"></i>Tableau de bord
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-primary me-2">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Connexion
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-primary">
                                <i class="bi bi-person-plus me-1"></i>Inscription
                            </a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section text-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-4">
                        Bienvenue sur <span class="text-warning">MarDev</span>
                    </h1>
                    <p class="lead mb-4">
                        Plateforme moderne de gestion scolaire pour simplifier l'administration 
                        des étudiants, professeurs, cours et évaluations.
                    </p>
                    <div class="d-flex flex-column flex-sm-row gap-3">
                        @auth
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-warning btn-custom">
                                <i class="bi bi-speedometer2 me-2"></i>Accéder au Tableau de Bord
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-warning btn-custom">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Se Connecter
                            </a>
                            <a href="{{ route('register') }}" class="btn btn-outline-light btn-custom">
                                <i class="bi bi-person-plus me-2"></i>Créer un Compte
                            </a>
                        @endauth
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <div class="position-relative">
                        <i class="bi bi-mortarboard display-1 text-warning opacity-75"></i>
                        <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center">
                            <div class="bg-white bg-opacity-10 rounded-circle p-4">
                                <i class="bi bi-graph-up display-4"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-lg-8 mx-auto">
                    <h2 class="display-5 fw-bold mb-3">Fonctionnalités Principales</h2>
                    <p class="lead text-muted">
                        Une solution complète pour la gestion de votre établissement scolaire
                    </p>
                </div>
            </div>
            
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="card feature-card h-100 text-center p-4">
                        <div class="card-body">
                            <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="bi bi-people text-primary fs-4"></i>
                            </div>
                            <h5 class="card-title">Gestion des Étudiants</h5>
                            <p class="card-text text-muted">
                                Inscriptions, profils, suivi académique et gestion des filières
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="card feature-card h-100 text-center p-4">
                        <div class="card-body">
                            <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="bi bi-person-badge text-success fs-4"></i>
                            </div>
                            <h5 class="card-title">Gestion des Professeurs</h5>
                            <p class="card-text text-muted">
                                Profils enseignants, spécialités et assignation des cours
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="card feature-card h-100 text-center p-4">
                        <div class="card-body">
                            <div class="bg-info bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="bi bi-book text-info fs-4"></i>
                            </div>
                            <h5 class="card-title">Gestion des Cours</h5>
                            <p class="card-text text-muted">
                                Création de cours, crédits, inscriptions et planification
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="card feature-card h-100 text-center p-4">
                        <div class="card-body">
                            <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="bi bi-award text-warning fs-4"></i>
                            </div>
                            <h5 class="card-title">Évaluations & Notes</h5>
                            <p class="card-text text-muted">
                                Saisie des notes, calcul des moyennes et suivi des performances
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="py-5">
        <div class="container">
            <div class="row text-center">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="d-flex flex-column align-items-center">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                            <i class="bi bi-people fs-3"></i>
                        </div>
                        <h3 class="fw-bold text-primary">{{ \App\Models\Student::count() }}</h3>
                        <p class="text-muted">Étudiants Inscrits</p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="d-flex flex-column align-items-center">
                        <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                            <i class="bi bi-person-badge fs-3"></i>
                        </div>
                        <h3 class="fw-bold text-success">{{ \App\Models\Teacher::count() }}</h3>
                        <p class="text-muted">Professeurs</p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="d-flex flex-column align-items-center">
                        <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                            <i class="bi bi-book fs-3"></i>
                        </div>
                        <h3 class="fw-bold text-info">{{ \App\Models\Course::count() }}</h3>
                        <p class="text-muted">Cours Disponibles</p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="d-flex flex-column align-items-center">
                        <div class="bg-warning text-white rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                            <i class="bi bi-clipboard-check fs-3"></i>
                        </div>
                        <h3 class="fw-bold text-warning">{{ \App\Models\Enrollment::count() }}</h3>
                        <p class="text-muted">Inscriptions Actives</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h5 class="mb-0">
                        <span class="text-danger">Mar</span><span class="text-white">Dev</span>
                    </h5>
                    <p class="mb-0 text-muted">Plateforme de gestion scolaire moderne</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-0 text-muted">
                        © {{ date('Y') }} MarDev. Tous droits réservés.
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>