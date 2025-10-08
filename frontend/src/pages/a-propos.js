/**
 * Page À Propos - Présentation de l'hôtel
 */

export async function renderAPropos() {
    const container = document.getElementById('app-content');
    
    container.innerHTML = `
        <!-- Page Header -->
        <section class="page-header bg-primary-custom text-white py-5">
            <div class="container">
                <h1 class="display-4 mb-3">À Propos de Nous</h1>
                <p class="lead">Découvrez l'histoire et les valeurs de Au Pied de l'Avion</p>
            </div>
        </section>

        <!-- Notre Histoire -->
        <section class="section">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6 mb-4 mb-lg-0">
                        <h2 class="mb-4">Notre Histoire</h2>
                        <p class="lead text-muted mb-4">
                            Depuis plus de 20 ans, Au Pied de l'Avion accueille voyageurs d'affaires et touristes 
                            dans un cadre chaleureux et moderne.
                        </p>
                        <p class="mb-3">
                            Fondé en 2003, notre établissement s'est progressivement imposé comme une référence 
                            dans l'hôtellerie de qualité. Situé à proximité de l'aéroport, nous offrons un 
                            emplacement idéal pour tous types de séjours.
                        </p>
                        <p class="mb-3">
                            Au fil des années, nous avons su allier tradition et modernité, en proposant des 
                            chambres rénovées avec tout le confort moderne, tout en préservant l'âme et le 
                            charme qui ont fait notre réputation.
                        </p>
                        <p>
                            Notre équipe passionnée met tout en œuvre pour vous offrir une expérience 
                            mémorable, que vous soyez en voyage d'affaires, en famille ou en escapade romantique.
                        </p>
                    </div>
                    <div class="col-lg-6">
                        <img src="https://images.unsplash.com/photo-1555854877-bab0e564b8d5?w=800&h=600&fit=crop" 
                             alt="Histoire de l'hôtel" class="img-fluid rounded shadow-custom">
                    </div>
                </div>
            </div>
        </section>

        <!-- Nos Valeurs -->
        <section class="section section-bg-cream">
            <div class="container">
                <h2 class="section-title">Nos Valeurs</h2>
                <p class="section-subtitle">
                    Les principes qui guident notre engagement envers vous chaque jour
                </p>
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="feature-box">
                            <div class="feature-icon">
                                <i class="bi bi-heart"></i>
                            </div>
                            <h4 class="feature-title">Hospitalité</h4>
                            <p class="feature-text">
                                Un accueil chaleureux et personnalisé pour chaque client, 
                                car votre confort est notre priorité.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="feature-box">
                            <div class="feature-icon">
                                <i class="bi bi-star"></i>
                            </div>
                            <h4 class="feature-title">Excellence</h4>
                            <p class="feature-text">
                                Un service de qualité irréprochable et une attention 
                                constante aux détails pour votre satisfaction.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="feature-box">
                            <div class="feature-icon">
                                <i class="bi bi-leaf"></i>
                            </div>
                            <h4 class="feature-title">Durabilité</h4>
                            <p class="feature-text">
                                Un engagement fort pour l'environnement avec des pratiques 
                                éco-responsables au quotidien.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Notre Équipe -->
        <section class="section">
            <div class="container">
                <h2 class="section-title">Notre Équipe</h2>
                <p class="section-subtitle">
                    Des professionnels dévoués à votre service
                </p>
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="text-center">
                            <div class="mb-3">
                                <div class="bg-primary-custom text-white d-inline-flex align-items-center justify-content-center" 
                                     style="width: 120px; height: 120px; border-radius: 50%; font-size: 3rem; font-weight: bold;">
                                    PD
                                </div>
                            </div>
                            <h5>Pierre Dubois</h5>
                            <p class="text-muted">Directeur Général</p>
                            <p class="small">
                                Avec plus de 15 ans d'expérience dans l'hôtellerie de luxe, 
                                Pierre dirige notre établissement avec passion et dévouement.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center">
                            <div class="mb-3">
                                <div class="bg-primary-custom text-white d-inline-flex align-items-center justify-content-center" 
                                     style="width: 120px; height: 120px; border-radius: 50%; font-size: 3rem; font-weight: bold;">
                                    ML
                                </div>
                            </div>
                            <h5>Marie Laurent</h5>
                            <p class="text-muted">Responsable Réception</p>
                            <p class="small">
                                Marie et son équipe assurent votre accueil 24/7 avec 
                                professionnalisme et sourire.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center">
                            <div class="mb-3">
                                <div class="bg-primary-custom text-white d-inline-flex align-items-center justify-content-center" 
                                     style="width: 120px; height: 120px; border-radius: 50%; font-size: 3rem; font-weight: bold;">
                                    JM
                                </div>
                            </div>
                            <h5>Jean Martin</h5>
                            <p class="text-muted">Chef de Cuisine</p>
                            <p class="small">
                                Jean élabore chaque jour un petit-déjeuner varié et savoureux 
                                pour bien commencer votre journée.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Chiffres Clés -->
        <section class="section section-bg-cream">
            <div class="container">
                <h2 class="section-title mb-5">En Quelques Chiffres</h2>
                <div class="row text-center g-4">
                    <div class="col-md-3 col-sm-6">
                        <div class="mb-3">
                            <div class="display-3 fw-bold text-primary-custom">20+</div>
                        </div>
                        <h5>Années d'Expérience</h5>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="mb-3">
                            <div class="display-3 fw-bold text-primary-custom">50+</div>
                        </div>
                        <h5>Chambres</h5>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="mb-3">
                            <div class="display-3 fw-bold text-primary-custom">10k+</div>
                        </div>
                        <h5>Clients Satisfaits</h5>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="mb-3">
                            <div class="display-3 fw-bold text-primary-custom">4.8</div>
                        </div>
                        <h5>Note Moyenne</h5>
                    </div>
                </div>
            </div>
        </section>

        <!-- Certifications & Récompenses -->
        <section class="section">
            <div class="container">
                <h2 class="section-title">Nos Certifications</h2>
                <p class="section-subtitle">
                    Reconnus pour notre engagement qualité
                </p>
                <div class="row g-4 justify-content-center">
                    <div class="col-md-3 col-sm-6 text-center">
                        <div class="p-4">
                            <i class="bi bi-award-fill display-3 text-primary-custom mb-3"></i>
                            <h6>Hôtel 4 Étoiles</h6>
                            <p class="small text-muted">Classement officiel</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 text-center">
                        <div class="p-4">
                            <i class="bi bi-shield-check display-3 text-success mb-3"></i>
                            <h6>Hygiène & Sécurité</h6>
                            <p class="small text-muted">Normes sanitaires</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 text-center">
                        <div class="p-4">
                            <i class="bi bi-globe display-3 text-info mb-3"></i>
                            <h6>Éco-Responsable</h6>
                            <p class="small text-muted">Démarche environnementale</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 text-center">
                        <div class="p-4">
                            <i class="bi bi-heart-fill display-3 text-danger mb-3"></i>
                            <h6>Accueil Qualité</h6>
                            <p class="small text-muted">Service d'excellence</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA -->
        <section class="section bg-primary-custom text-white">
            <div class="container text-center">
                <h2 class="mb-4" style="color: white;">Venez Vivre l'Expérience Au Pied de l'Avion</h2>
                <p class="lead mb-4" style="color: rgba(255,255,255,0.9);">
                    Réservez dès maintenant et découvrez notre hospitalité légendaire
                </p>
                <a href="#/reserver" class="btn btn-light btn-lg me-2" data-link>
                    <i class="bi bi-calendar-check me-2"></i>Réserver
                </a>
                <a href="#/contact" class="btn btn-outline-light btn-lg" data-link>
                    <i class="bi bi-envelope me-2"></i>Nous Contacter
                </a>
            </div>
        </section>
    `;
}

export default renderAPropos;
