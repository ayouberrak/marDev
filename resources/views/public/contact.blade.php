@extends('layouts.public')

@section('title', 'Contact - MarDev')

@section('content')
<!-- Hero Section -->
<section class="hero-gradient text-white section-padding">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">
                    Contactez <span class="text-warning">MarDev</span>
                </h1>
                <p class="lead mb-4">
                    Notre équipe est là pour vous accompagner. N'hésitez pas à nous contacter 
                    pour toute question, démonstration ou support technique.
                </p>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center">
                            <div class="bg-white bg-opacity-20 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                <i class="bi bi-clock text-warning"></i>
                            </div>
                            <div>
                                <div class="fw-bold">Réponse rapide</div>
                                <small>Sous 24h ouvrées</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center">
                            <div class="bg-white bg-opacity-20 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                <i class="bi bi-headset text-warning"></i>
                            </div>
                            <div>
                                <div class="fw-bold">Support expert</div>
                                <small>Équipe dédiée</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <div class="bg-white bg-opacity-10 rounded-3 p-5">
                    <i class="bi bi-envelope display-1 text-warning"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Form & Info Section -->
<section class="section-padding">
    <div class="container">
        <div class="row g-5">
            <!-- Contact Form -->
            <div class="col-lg-8">
                <div class="card card-hover">
                    <div class="card-body p-5">
                        <h3 class="fw-bold mb-4 text-gradient">Envoyez-nous un message</h3>
                        
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('public.contact.submit') }}">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label fw-bold">Nom complet <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name') }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="email" class="form-label fw-bold">Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                           id="email" name="email" value="{{ old('email') }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label for="subject" class="form-label fw-bold">Sujet <span class="text-danger">*</span></label>
                                    <select class="form-select @error('subject') is-invalid @enderror" id="subject" name="subject" required>
                                        <option value="">Choisir un sujet</option>
                                        <option value="Demande d'information" {{ old('subject') == 'Demande d\'information' ? 'selected' : '' }}>Demande d'information</option>
                                        <option value="Demande de démonstration" {{ old('subject') == 'Demande de démonstration' ? 'selected' : '' }}>Demande de démonstration</option>
                                        <option value="Support technique" {{ old('subject') == 'Support technique' ? 'selected' : '' }}>Support technique</option>
                                        <option value="Partenariat" {{ old('subject') == 'Partenariat' ? 'selected' : '' }}>Partenariat</option>
                                        <option value="Autre" {{ old('subject') == 'Autre' ? 'selected' : '' }}>Autre</option>
                                    </select>
                                    @error('subject')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label for="message" class="form-label fw-bold">Message <span class="text-danger">*</span></label>
                                    <textarea class="form-control @error('message') is-invalid @enderror" 
                                              id="message" name="message" rows="6" 
                                              placeholder="Décrivez votre demande en détail..." required>{{ old('message') }}</textarea>
                                    @error('message')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="newsletter" name="newsletter" value="1" {{ old('newsletter') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="newsletter">
                                            Je souhaite recevoir les actualités de MarDev
                                        </label>
                                    </div>
                                </div>
                                
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary btn-custom">
                                        <i class="bi bi-send me-2"></i>Envoyer le message
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Contact Info -->
            <div class="col-lg-4">
                <!-- Contact Details -->
                <div class="card card-hover mb-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4">Informations de contact</h5>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px;">
                                <i class="bi bi-geo-alt"></i>
                            </div>
                            <div>
                                <div class="fw-bold">Adresse</div>
                                <p class="text-muted mb-0">123 Rue de l'Éducation<br> Safi, Maroc</p>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px;">
                                <i class="bi bi-telephone"></i>
                            </div>
                            <div>
                                <div class="fw-bold">Téléphone</div>
                                <p class="text-muted mb-0">+212 06 00 00 00 00</p>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px;">
                                <i class="bi bi-envelope"></i>
                            </div>
                            <div>
                                <div class="fw-bold">Email</div>
                                <p class="text-muted mb-0">contact@mardev.com</p>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start">
                            <div class="bg-warning text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px;">
                                <i class="bi bi-clock"></i>
                            </div>
                            <div>
                                <div class="fw-bold">Horaires</div>
                                <p class="text-muted mb-0">
                                    Lun - Ven: 9h00 - 18h00<br>
                                    Sam: 9h00 - 12h00
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div class="card card-hover mb-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4">Liens rapides</h5>
                        <div class="d-grid gap-2">
                            <a href="{{ route('register') }}" class="btn btn-outline-primary">
                                <i class="bi bi-person-plus me-2"></i>Créer un compte
                            </a>
                            <a href="{{ route('public.courses') }}" class="btn btn-outline-info">
                                <i class="bi bi-book me-2"></i>Voir les cours
                            </a>
                            <a href="{{ route('public.about') }}" class="btn btn-outline-success">
                                <i class="bi bi-info-circle me-2"></i>À propos
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Social Media -->
                <div class="card card-hover">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4">Suivez-nous</h5>
                        <div class="d-flex gap-3">
                            <a href="#" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-facebook"></i>
                            </a>
                            <a href="#" class="btn btn-outline-info btn-sm">
                                <i class="bi bi-twitter"></i>
                            </a>
                            <a href="#" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-linkedin"></i>
                            </a>
                            <a href="#" class="btn btn-outline-danger btn-sm">
                                <i class="bi bi-instagram"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-lg-8 mx-auto">
                <h2 class="display-5 fw-bold mb-3 text-gradient">Questions Fréquentes</h2>
                <p class="lead text-muted">
                    Trouvez rapidement les réponses aux questions les plus courantes
                </p>
            </div>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="accordion" id="faqAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                Comment créer un compte sur MarDev ?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Pour créer un compte, cliquez sur le bouton "Inscription" en haut de la page et remplissez le formulaire avec vos informations. Vous recevrez un email de confirmation pour activer votre compte.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                MarDev est-il gratuit ?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                MarDev propose une version d'essai gratuite de 30 jours. Ensuite, différents plans tarifaires sont disponibles selon la taille de votre établissement et vos besoins.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                Puis-je importer mes données existantes ?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Oui, MarDev permet l'importation de données depuis la plupart des formats courants (Excel, CSV, etc.). Notre équipe peut vous accompagner dans cette migration.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                Quel support technique proposez-vous ?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Nous offrons un support technique complet par email, chat et téléphone. Une documentation détaillée et des tutoriels vidéo sont également disponibles.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section (Optional) -->
<section class="py-0">
    <div class="container-fluid p-0">
        <div class="bg-light p-5 text-center">
            <h4 class="fw-bold mb-3">Notre Localisation</h4>
            <p class="text-muted mb-4">Venez nous rendre visite dans nos bureaux a safi</p>
            <div class="bg-secondary rounded" style="height: 300px; display: flex; align-items: center; justify-content: center;">
                <div class="text-white">
                    <i class="bi bi-geo-alt display-4 mb-3"></i>
                    <h5>123 Rue de l'Éducation, safi</h5>
                    <p>Carte interactive disponible prochainement</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection