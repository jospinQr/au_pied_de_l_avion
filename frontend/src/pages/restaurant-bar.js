/**
 * Page Restaurant/Bar - Présentation
 * Page de présentation du restaurant et bar de l'hôtel
 */

/**
 * Rendre la page Restaurant/Bar
 */
export async function renderRestaurantBar() {
    const container = document.getElementById('app-content');
    
    container.innerHTML = `
        <!-- Hero Section Restaurant -->
        <section class="hero-section" style="height: 60vh; min-height: 400px;">
            <div class="container h-100">
                <div class="row h-100 align-items-center">
                    <div class="col-12 text-center">
                        <div class="hero-content mx-auto" style="max-width: 800px;">
                            <h1 class="hero-title">Restaurant & Bar</h1>
                            <p class="hero-subtitle">Une expérience culinaire inoubliable dans un cadre chaleureux</p>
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
                        <h2 class="section-title text-start mb-3">Une cuisine authentique et savoureuse</h2>
                        <p class="text-muted mb-3">
                            Notre restaurant vous invite à découvrir une cuisine raffinée qui marie tradition et modernité. 
                            Nos chefs talentueux préparent chaque plat avec passion, en utilisant des produits frais et locaux 
                            pour vous offrir une expérience gastronomique exceptionnelle.
                        </p>
                        <p class="text-muted mb-4">
                            Que ce soit pour un petit-déjeuner copieux, un déjeuner d'affaires ou un dîner romantique, 
                            notre équipe est à votre service pour rendre chaque moment spécial.
                        </p>
                        <div class="d-flex gap-3">
                            <div class="feature-box" style="flex: 1; padding: 1.5rem;">
                                <div class="feature-icon mx-auto" style="width: 60px; height: 60px; font-size: 1.5rem;">
                                    <i class="bi bi-clock"></i>
                                </div>
                                <h5 class="mt-3">Horaires</h5>
                                <p class="text-muted mb-0 small">Lun-Dim<br>7h00 - 23h00</p>
                            </div>
                            <div class="feature-box" style="flex: 1; padding: 1.5rem;">
                                <div class="feature-icon mx-auto" style="width: 60px; height: 60px; font-size: 1.5rem;">
                                    <i class="bi bi-people"></i>
                                </div>
                                <h5 class="mt-3">Capacité</h5>
                                <p class="text-muted mb-0 small">Jusqu'à<br>80 personnes</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <img src="./assets/images/4.jpg" 
                             alt="Restaurant" 
                             class="img-fluid rounded shadow-custom">
                    </div>
                </div>
            </div>
        </section>

        <!-- Nos Services -->
        <section class="section section-bg-cream">
            <div class="container">
                <h2 class="section-title">Nos Services</h2>
                <p class="section-subtitle">
                    Des services adaptés à tous vos besoins
                </p>
                <div class="row g-4">
                    <div class="col-md-6 col-lg-3">
                        <div class="feature-box text-center h-100">
                            <div class="feature-icon mx-auto">
                                <i class="bi bi-cup-hot"></i>
                            </div>
                            <h4 class="feature-title">Petit-Déjeuner</h4>
                            <p class="feature-text">Buffet continental varié servi tous les matins de 7h à 10h30</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="feature-box text-center h-100">
                            <div class="feature-icon mx-auto">
                                <i class="bi bi-egg-fried"></i>
                            </div>
                            <h4 class="feature-title">Déjeuner</h4>
                            <p class="feature-text">Menu du jour et carte variée de 12h à 15h</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="feature-box text-center h-100">
                            <div class="feature-icon mx-auto">
                                <i class="bi bi-moon-stars"></i>
                            </div>
                            <h4 class="feature-title">Dîner</h4>
                            <p class="feature-text">Cuisine gastronomique de 19h à 22h30</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="feature-box text-center h-100">
                            <div class="feature-icon mx-auto">
                                <i class="bi bi-wine"></i>
                            </div>
                            <h4 class="feature-title">Bar</h4>
                            <p class="feature-text">Cocktails, vins et boissons jusqu'à 23h</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Menu Aperçu -->
        <section class="section">
            <div class="container">
                <h2 class="section-title">Notre Carte</h2>
                <p class="section-subtitle">
                    Une sélection de nos spécialités
                </p>
                <div class="row g-4">
                    <!-- Entrées -->
                    <div class="col-lg-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="feature-icon me-3" style="width: 50px; height: 50px; font-size: 1.2rem;">
                                        <i class="bi bi-bowl"></i>
                                    </div>
                                    <h3 class="h5 mb-0">Entrées</h3>
                                </div>
                                <ul class="list-unstyled">
                                    <li class="mb-3">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <strong>Salade Tropicale</strong>
                                                <p class="text-muted small mb-0">Fruits frais, avocat, crevettes</p>
                                            </div>
                                            <span class="text-primary-custom fw-bold">12€</span>
                                        </div>
                                    </li>
                                    <li class="mb-3">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <strong>Soupe du Jour</strong>
                                                <p class="text-muted small mb-0">Préparée avec des légumes frais</p>
                                            </div>
                                            <span class="text-primary-custom fw-bold">8€</span>
                                        </div>
                                    </li>
                                    <li class="mb-3">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <strong>Bruschetta Maison</strong>
                                                <p class="text-muted small mb-0">Tomates, basilic, huile d'olive</p>
                                            </div>
                                            <span class="text-primary-custom fw-bold">10€</span>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Plats Principaux -->
                    <div class="col-lg-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="feature-icon me-3" style="width: 50px; height: 50px; font-size: 1.2rem;">
                                        <i class="bi bi-egg-fried"></i>
                                    </div>
                                    <h3 class="h5 mb-0">Plats Principaux</h3>
                                </div>
                                <ul class="list-unstyled">
                                    <li class="mb-3">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <strong>Poulet Grillé</strong>
                                                <p class="text-muted small mb-0">Accompagné de légumes de saison</p>
                                            </div>
                                            <span class="text-primary-custom fw-bold">18€</span>
                                        </div>
                                    </li>
                                    <li class="mb-3">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <strong>Poisson du Jour</strong>
                                                <p class="text-muted small mb-0">Selon arrivage, sauce créole</p>
                                            </div>
                                            <span class="text-primary-custom fw-bold">22€</span>
                                        </div>
                                    </li>
                                    <li class="mb-3">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <strong>Plat Végétarien</strong>
                                                <p class="text-muted small mb-0">Curry de légumes, riz parfumé</p>
                                            </div>
                                            <span class="text-primary-custom fw-bold">16€</span>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Desserts & Boissons -->
                    <div class="col-lg-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="feature-icon me-3" style="width: 50px; height: 50px; font-size: 1.2rem;">
                                        <i class="bi bi-cup-straw"></i>
                                    </div>
                                    <h3 class="h5 mb-0">Desserts & Boissons</h3>
                                </div>
                                <ul class="list-unstyled">
                                    <li class="mb-3">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <strong>Tarte aux Fruits</strong>
                                                <p class="text-muted small mb-0">Fruits tropicaux frais</p>
                                            </div>
                                            <span class="text-primary-custom fw-bold">8€</span>
                                        </div>
                                    </li>
                                    <li class="mb-3">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <strong>Cocktail Maison</strong>
                                                <p class="text-muted small mb-0">Spécialité du chef barman</p>
                                            </div>
                                            <span class="text-primary-custom fw-bold">12€</span>
                                        </div>
                                    </li>
                                    <li class="mb-3">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <strong>Café Gourmand</strong>
                                                <p class="text-muted small mb-0">Café et mignardises</p>
                                            </div>
                                            <span class="text-primary-custom fw-bold">7€</span>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Galerie Photos -->
        <section class="section section-bg-cream">
            <div class="container">
                <h2 class="section-title">Notre Établissement</h2>
                <p class="section-subtitle">
                    Découvrez notre restaurant et bar en images
                </p>
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="gallery-item">
                            <img src="./assets/images/5.PNG" alt="Restaurant" class="w-100">
                            <div class="gallery-overlay">
                                <h5 class="gallery-title">Salle de Restaurant</h5>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="gallery-item">
                            <img src="./assets/images/6.PNG" alt="Bar" class="w-100">
                            <div class="gallery-overlay">
                                <h5 class="gallery-title">Le Bar</h5>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="gallery-item">
                            <img src="./assets/images/3.jpg" alt="Terrasse" class="w-100">
                            <div class="gallery-overlay">
                                <h5 class="gallery-title">Terrasse</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Informations Pratiques -->
        <section class="section">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 mb-4 mb-lg-0">
                        <div class="contact-info-box h-100">
                            <h3 class="mb-4">
                                <i class="bi bi-info-circle text-primary-custom me-2"></i>
                                Informations Pratiques
                            </h3>
                            <div class="contact-item">
                                <div class="contact-icon">
                                    <i class="bi bi-clock"></i>
                                </div>
                                <div>
                                    <h5>Horaires d'Ouverture</h5>
                                    <p class="text-muted mb-0">
                                        <strong>Restaurant :</strong> 7h00 - 23h00<br>
                                        <strong>Bar :</strong> 10h00 - 23h00<br>
                                        <strong>Petit-déjeuner :</strong> 7h00 - 10h30
                                    </p>
                                </div>
                            </div>
                            <div class="contact-item">
                                <div class="contact-icon">
                                    <i class="bi bi-telephone"></i>
                                </div>
                                <div>
                                    <h5>Réservations</h5>
                                    <p class="text-muted mb-0">
                                        +33 1 23 45 67 89<br>
                                        <a href="mailto:restaurant@aupiedavion.fr">restaurant@aupiedavion.fr</a>
                                    </p>
                                </div>
                            </div>
                            <div class="contact-item">
                                <div class="contact-icon">
                                    <i class="bi bi-star"></i>
                                </div>
                                <div>
                                    <h5>Menus Spéciaux</h5>
                                    <p class="text-muted mb-0">
                                        Menus végétariens et sans gluten disponibles sur demande
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="contact-info-box h-100">
                            <h3 class="mb-4">
                                <i class="bi bi-calendar-event text-primary-custom me-2"></i>
                                Événements Spéciaux
                            </h3>
                            <p class="text-muted mb-3">
                                Notre restaurant et bar sont également disponibles pour vos événements privés :
                            </p>
                            <ul class="list-unstyled">
                                <li class="mb-3">
                                    <i class="bi bi-check-circle text-primary-custom me-2"></i>
                                    <strong>Repas d'Affaires</strong> - Menus personnalisés pour vos réunions
                                </li>
                                <li class="mb-3">
                                    <i class="bi bi-check-circle text-primary-custom me-2"></i>
                                    <strong>Célébrations</strong> - Anniversaires, mariages, baptêmes
                                </li>
                                <li class="mb-3">
                                    <i class="bi bi-check-circle text-primary-custom me-2"></i>
                                    <strong>Cocktails & Réceptions</strong> - Formules sur mesure
                                </li>
                                <li class="mb-3">
                                    <i class="bi bi-check-circle text-primary-custom me-2"></i>
                                    <strong>Séminaires</strong> - Pauses café et déjeuners buffet
                                </li>
                            </ul>
                            <a href="#/contact" class="btn btn-primary" data-link>
                                <i class="bi bi-envelope me-2"></i>Nous Contacter
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="section bg-primary-custom text-white">
            <div class="container text-center">
                <h2 class="mb-4" style="color: white;">Venez découvrir notre cuisine !</h2>
                <p class="lead mb-4" style="color: rgba(255,255,255,0.9);">
                    Réservez votre table dès maintenant pour une expérience gastronomique unique
                </p>
                <div class="d-flex gap-3 justify-content-center flex-wrap">
                    <a href="tel:+33123456789" class="btn btn-light btn-lg">
                        <i class="bi bi-telephone me-2"></i>Réserver par téléphone
                    </a>
                    <a href="#/contact" class="btn btn-outline-light btn-lg" data-link>
                        <i class="bi bi-envelope me-2"></i>Nous écrire
                    </a>
                </div>
            </div>
        </section>
    `;
}

export default renderRestaurantBar;
