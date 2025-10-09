/**
 * Page Formation - Présentation
 * Page de présentation des formations en hôtellerie
 */

/**
 * Rendre la page Formation
 */
export async function renderFormation() {
    const container = document.getElementById('app-content');
    
    container.innerHTML = `
        <!-- Hero Section Formation -->
        <section class="hero-section" style="height: 60vh; min-height: 400px;">
            <div class="container h-100">
                <div class="row h-100 align-items-center">
                    <div class="col-12 text-center">
                        <div class="hero-content mx-auto" style="max-width: 800px;">
                            <h1 class="hero-title">Centre de Formation en Hôtellerie</h1>
                            <p class="hero-subtitle">Développez vos compétences avec des professionnels expérimentés</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Introduction -->
        <section class="section">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6 mb-4 mb-lg-0">
                        <img src="./assets/images/IMG_2527.PNG" 
                             alt="Formation" 
                             class="img-fluid rounded shadow-custom">
                    </div>
                    <div class="col-lg-6">
                        <h2 class="section-title text-start mb-3">Formez-vous aux métiers de l'hôtellerie</h2>
                        <p class="text-muted mb-3">
                            Au Pied de l'Avion vous propose un centre de formation dédié aux métiers de l'hôtellerie et 
                            de la restauration. Fort de notre expérience dans le secteur, nous mettons à votre disposition 
                            notre expertise et nos infrastructures pour vous former dans les meilleures conditions.
                        </p>
                        <p class="text-muted mb-4">
                            Nos formations sont dispensées par des professionnels en activité qui partagent leur savoir-faire 
                            et leurs bonnes pratiques. Que vous soyez débutant ou professionnel en reconversion, nous avons 
                            des programmes adaptés à vos besoins.
                        </p>
                        <div class="d-flex gap-3 flex-wrap">
                            <div class="badge bg-primary-custom text-white px-3 py-2">
                                <i class="bi bi-award me-2"></i>Formations certifiantes
                            </div>
                            <div class="badge bg-primary-custom text-white px-3 py-2">
                                <i class="bi bi-people me-2"></i>Formateurs experts
                            </div>
                            <div class="badge bg-primary-custom text-white px-3 py-2">
                                <i class="bi bi-building me-2"></i>Mise en situation réelle
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Nos Formations -->
        <section class="section section-bg-cream">
            <div class="container">
                <h2 class="section-title">Nos Formations</h2>
                <p class="section-subtitle">
                    Un catalogue complet de formations pour tous les niveaux
                </p>
                <div class="row g-4">
                    <!-- Formation Accueil -->
                    <div class="col-lg-4 col-md-6">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <div class="feature-icon mx-auto mb-3" style="width: 70px; height: 70px; font-size: 1.8rem;">
                                    <i class="bi bi-person-check"></i>
                                </div>
                                <h3 class="h5 text-center mb-3">Accueil & Réception</h3>
                                <p class="text-muted mb-3">
                                    Maîtrisez les techniques d'accueil, la gestion des réservations et la relation client.
                                </p>
                                <ul class="list-unstyled small text-muted">
                                    <li class="mb-2"><i class="bi bi-check-circle text-primary-custom me-2"></i>Techniques de communication</li>
                                    <li class="mb-2"><i class="bi bi-check-circle text-primary-custom me-2"></i>Gestion des réclamations</li>
                                    <li class="mb-2"><i class="bi bi-check-circle text-primary-custom me-2"></i>Logiciels de réservation</li>
                                    <li class="mb-2"><i class="bi bi-check-circle text-primary-custom me-2"></i>Anglais hôtelier</li>
                                </ul>
                                <hr>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted small"><i class="bi bi-clock me-1"></i>40 heures</span>
                                    <span class="text-primary-custom fw-bold">Niveau débutant</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Formation Service -->
                    <div class="col-lg-4 col-md-6">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <div class="feature-icon mx-auto mb-3" style="width: 70px; height: 70px; font-size: 1.8rem;">
                                    <i class="bi bi-cup-hot"></i>
                                </div>
                                <h3 class="h5 text-center mb-3">Service en Salle</h3>
                                <p class="text-muted mb-3">
                                    Apprenez les techniques de service, le dressage et la gestion d'une salle de restaurant.
                                </p>
                                <ul class="list-unstyled small text-muted">
                                    <li class="mb-2"><i class="bi bi-check-circle text-primary-custom me-2"></i>Techniques de service</li>
                                    <li class="mb-2"><i class="bi bi-check-circle text-primary-custom me-2"></i>Mise en place</li>
                                    <li class="mb-2"><i class="bi bi-check-circle text-primary-custom me-2"></i>Accords mets-vins</li>
                                    <li class="mb-2"><i class="bi bi-check-circle text-primary-custom me-2"></i>Gestion de rush</li>
                                </ul>
                                <hr>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted small"><i class="bi bi-clock me-1"></i>60 heures</span>
                                    <span class="text-primary-custom fw-bold">Tous niveaux</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Formation Cuisine -->
                    <div class="col-lg-4 col-md-6">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <div class="feature-icon mx-auto mb-3" style="width: 70px; height: 70px; font-size: 1.8rem;">
                                    <i class="bi bi-egg-fried"></i>
                                </div>
                                <h3 class="h5 text-center mb-3">Cuisine & Restauration</h3>
                                <p class="text-muted mb-3">
                                    Perfectionnez vos techniques culinaires et découvrez les bases de la gastronomie.
                                </p>
                                <ul class="list-unstyled small text-muted">
                                    <li class="mb-2"><i class="bi bi-check-circle text-primary-custom me-2"></i>Techniques de base</li>
                                    <li class="mb-2"><i class="bi bi-check-circle text-primary-custom me-2"></i>Hygiène HACCP</li>
                                    <li class="mb-2"><i class="bi bi-check-circle text-primary-custom me-2"></i>Gestion des stocks</li>
                                    <li class="mb-2"><i class="bi bi-check-circle text-primary-custom me-2"></i>Créativité culinaire</li>
                                </ul>
                                <hr>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted small"><i class="bi bi-clock me-1"></i>80 heures</span>
                                    <span class="text-primary-custom fw-bold">Intermédiaire</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Formation Gouvernante -->
                    <div class="col-lg-4 col-md-6">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <div class="feature-icon mx-auto mb-3" style="width: 70px; height: 70px; font-size: 1.8rem;">
                                    <i class="bi bi-stars"></i>
                                </div>
                                <h3 class="h5 text-center mb-3">Gouvernance & Entretien</h3>
                                <p class="text-muted mb-3">
                                    Maîtrisez les techniques d'entretien et de gestion des étages dans un hôtel.
                                </p>
                                <ul class="list-unstyled small text-muted">
                                    <li class="mb-2"><i class="bi bi-check-circle text-primary-custom me-2"></i>Techniques de nettoyage</li>
                                    <li class="mb-2"><i class="bi bi-check-circle text-primary-custom me-2"></i>Gestion du linge</li>
                                    <li class="mb-2"><i class="bi bi-check-circle text-primary-custom me-2"></i>Contrôle qualité</li>
                                    <li class="mb-2"><i class="bi bi-check-circle text-primary-custom me-2"></i>Management d'équipe</li>
                                </ul>
                                <hr>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted small"><i class="bi bi-clock me-1"></i>50 heures</span>
                                    <span class="text-primary-custom fw-bold">Tous niveaux</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Formation Management -->
                    <div class="col-lg-4 col-md-6">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <div class="feature-icon mx-auto mb-3" style="width: 70px; height: 70px; font-size: 1.8rem;">
                                    <i class="bi bi-briefcase"></i>
                                </div>
                                <h3 class="h5 text-center mb-3">Management Hôtelier</h3>
                                <p class="text-muted mb-3">
                                    Développez vos compétences en gestion et management d'établissement hôtelier.
                                </p>
                                <ul class="list-unstyled small text-muted">
                                    <li class="mb-2"><i class="bi bi-check-circle text-primary-custom me-2"></i>Gestion d'équipe</li>
                                    <li class="mb-2"><i class="bi bi-check-circle text-primary-custom me-2"></i>Comptabilité hôtelière</li>
                                    <li class="mb-2"><i class="bi bi-check-circle text-primary-custom me-2"></i>Marketing & communication</li>
                                    <li class="mb-2"><i class="bi bi-check-circle text-primary-custom me-2"></i>Yield management</li>
                                </ul>
                                <hr>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted small"><i class="bi bi-clock me-1"></i>100 heures</span>
                                    <span class="text-primary-custom fw-bold">Avancé</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Formation Bar -->
                    <div class="col-lg-4 col-md-6">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <div class="feature-icon mx-auto mb-3" style="width: 70px; height: 70px; font-size: 1.8rem;">
                                    <i class="bi bi-wine"></i>
                                </div>
                                <h3 class="h5 text-center mb-3">Barman & Sommelier</h3>
                                <p class="text-muted mb-3">
                                    Apprenez l'art du cocktail, du service des boissons et des accords vins.
                                </p>
                                <ul class="list-unstyled small text-muted">
                                    <li class="mb-2"><i class="bi bi-check-circle text-primary-custom me-2"></i>Techniques de cocktail</li>
                                    <li class="mb-2"><i class="bi bi-check-circle text-primary-custom me-2"></i>Connaissance des vins</li>
                                    <li class="mb-2"><i class="bi bi-check-circle text-primary-custom me-2"></i>Service au bar</li>
                                    <li class="mb-2"><i class="bi bi-check-circle text-primary-custom me-2"></i>Gestion de cave</li>
                                </ul>
                                <hr>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted small"><i class="bi bi-clock me-1"></i>45 heures</span>
                                    <span class="text-primary-custom fw-bold">Intermédiaire</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Nos Atouts -->
        <section class="section">
            <div class="container">
                <h2 class="section-title">Pourquoi nous choisir ?</h2>
                <p class="section-subtitle">
                    Des formations de qualité dans un environnement professionnel
                </p>
                <div class="row g-4">
                    <div class="col-md-6 col-lg-3">
                        <div class="feature-box text-center h-100">
                            <div class="feature-icon mx-auto">
                                <i class="bi bi-award"></i>
                            </div>
                            <h4 class="feature-title">Certifications</h4>
                            <p class="feature-text">Formations certifiantes reconnues par les professionnels du secteur</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="feature-box text-center h-100">
                            <div class="feature-icon mx-auto">
                                <i class="bi bi-person-workspace"></i>
                            </div>
                            <h4 class="feature-title">Pratique</h4>
                            <p class="feature-text">80% de pratique dans nos installations en conditions réelles</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="feature-box text-center h-100">
                            <div class="feature-icon mx-auto">
                                <i class="bi bi-calendar-check"></i>
                            </div>
                            <h4 class="feature-title">Flexibilité</h4>
                            <p class="feature-text">Sessions régulières adaptées à votre emploi du temps</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="feature-box text-center h-100">
                            <div class="feature-icon mx-auto">
                                <i class="bi bi-people"></i>
                            </div>
                            <h4 class="feature-title">Petits groupes</h4>
                            <p class="feature-text">Maximum 12 personnes pour un suivi personnalisé</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Modalités -->
        <section class="section section-bg-cream">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 mb-4 mb-lg-0">
                        <div class="contact-info-box h-100">
                            <h3 class="mb-4">
                                <i class="bi bi-info-circle text-primary-custom me-2"></i>
                                Modalités Pratiques
                            </h3>
                            <div class="contact-item">
                                <div class="contact-icon">
                                    <i class="bi bi-calendar-event"></i>
                                </div>
                                <div>
                                    <h5>Sessions</h5>
                                    <p class="text-muted mb-0">
                                        Sessions tous les mois<br>
                                        Formations en semaine ou weekend<br>
                                        Formules intensives disponibles
                                    </p>
                                </div>
                            </div>
                            <div class="contact-item">
                                <div class="contact-icon">
                                    <i class="bi bi-geo-alt"></i>
                                </div>
                                <div>
                                    <h5>Lieu</h5>
                                    <p class="text-muted mb-0">
                                        Centre de formation Au Pied de l'Avion<br>
                                        Salles équipées & espaces pratiques<br>
                                        Parking gratuit disponible
                                    </p>
                                </div>
                            </div>
                            <div class="contact-item">
                                <div class="contact-icon">
                                    <i class="bi bi-cash-coin"></i>
                                </div>
                                <div>
                                    <h5>Financement</h5>
                                    <p class="text-muted mb-0">
                                        Prise en charge CPF possible<br>
                                        Pôle Emploi & OPCO acceptés<br>
                                        Facilités de paiement
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="contact-info-box h-100">
                            <h3 class="mb-4">
                                <i class="bi bi-file-earmark-text text-primary-custom me-2"></i>
                                Inscription
                            </h3>
                            <p class="text-muted mb-3">
                                Pour vous inscrire à l'une de nos formations ou obtenir plus d'informations :
                            </p>
                            <div class="mb-4">
                                <h5 class="mb-3">Documents requis :</h5>
                                <ul class="list-unstyled">
                                    <li class="mb-2">
                                        <i class="bi bi-check-circle text-primary-custom me-2"></i>
                                        Pièce d'identité
                                    </li>
                                    <li class="mb-2">
                                        <i class="bi bi-check-circle text-primary-custom me-2"></i>
                                        CV à jour
                                    </li>
                                    <li class="mb-2">
                                        <i class="bi bi-check-circle text-primary-custom me-2"></i>
                                        Lettre de motivation
                                    </li>
                                    <li class="mb-2">
                                        <i class="bi bi-check-circle text-primary-custom me-2"></i>
                                        Justificatif de financement (si applicable)
                                    </li>
                                </ul>
                            </div>
                            <div class="d-grid gap-2">
                                <a href="#/contact" class="btn btn-primary btn-lg" data-link>
                                    <i class="bi bi-envelope me-2"></i>Demander un devis
                                </a>
                                <a href="tel:+243812345678" class="btn btn-outline-primary btn-lg">
                                    <i class="bi bi-telephone me-2"></i>+243 81 234 5678
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Témoignages -->
        <section class="section">
            <div class="container">
                <h2 class="section-title">Ils témoignent</h2>
                <p class="section-subtitle">
                    Les retours de nos stagiaires
                </p>
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="testimonial-card">
                            <div class="testimonial-stars mb-2">
                                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                            </div>
                            <p class="testimonial-text">
                                "Formation très complète et formateurs à l'écoute. J'ai pu obtenir mon poste de réceptionniste grâce aux compétences acquises ici."
                            </p>
                            <div class="testimonial-author">
                                <div class="testimonial-avatar bg-primary-custom text-white d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; border-radius: 50%; font-size: 1.5rem; font-weight: bold;">
                                    A
                                </div>
                                <div>
                                    <div class="testimonial-name">Amadou K.</div>
                                    <div class="testimonial-location">Formation Accueil</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="testimonial-card">
                            <div class="testimonial-stars mb-2">
                                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                            </div>
                            <p class="testimonial-text">
                                "Les mises en situation sont excellentes. On apprend vraiment dans les conditions du métier. Je recommande vivement !"
                            </p>
                            <div class="testimonial-author">
                                <div class="testimonial-avatar bg-primary-custom text-white d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; border-radius: 50%; font-size: 1.5rem; font-weight: bold;">
                                    S
                                </div>
                                <div>
                                    <div class="testimonial-name">Sarah B.</div>
                                    <div class="testimonial-location">Formation Service en Salle</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="testimonial-card">
                            <div class="testimonial-stars mb-2">
                                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                            </div>
                            <p class="testimonial-text">
                                "Formation professionnelle de qualité. Les petits groupes permettent un vrai échange avec les formateurs."
                            </p>
                            <div class="testimonial-author">
                                <div class="testimonial-avatar bg-primary-custom text-white d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; border-radius: 50%; font-size: 1.5rem; font-weight: bold;">
                                    M
                                </div>
                                <div>
                                    <div class="testimonial-name">Marc D.</div>
                                    <div class="testimonial-location">Formation Management</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="section bg-primary-custom text-white">
            <div class="container text-center">
                <h2 class="mb-4" style="color: white;">Prêt à démarrer votre formation ?</h2>
                <p class="lead mb-4" style="color: rgba(255,255,255,0.9);">
                    Contactez-nous pour plus d'informations ou pour vous inscrire à nos prochaines sessions
                </p>
                <div class="d-flex gap-3 justify-content-center flex-wrap">
                    <a href="#/contact" class="btn btn-light btn-lg" data-link>
                        <i class="bi bi-envelope me-2"></i>Demander des informations
                    </a>
                    <a href="tel:+243812345678" class="btn btn-outline-light btn-lg">
                        <i class="bi bi-telephone me-2"></i>Nous appeler
                    </a>
                </div>
            </div>
        </section>
    `;
}

export default renderFormation;
