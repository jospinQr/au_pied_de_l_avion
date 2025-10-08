/**
 * Page d'accueil - Site Web Au Pied de l'Avion
 * Hero section, présentation, chambres en vedette, services, témoignages
 */

import { getChambres } from '../api/chambresApi.js';
import { showError } from '../components/toast.js';

/**
 * Rendre la page d'accueil
 */
export async function renderHome() {
    const container = document.getElementById('app-content');
    
    // Hero Section
    container.innerHTML = `
        <!-- Hero Section -->
        <section class="hero-section">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="hero-logo-left">
                            <img src="./assets/logo.png" 
                                 alt="Hôtel Au Pied de l'Avion" class="hero-logo">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="hero-content fade-in-up">
                            <h1 class="hero-title">Bienvenue Au Pied de l'Avion</h1>
                            <p class="hero-subtitle">Votre havre de paix alliant confort moderne et service personnalisé</p>
                            <div class="hero-cta">
                                <a href="#/reserver" class="btn btn-primary btn-lg" data-link>
                                    <i class="bi bi-calendar-check me-2"></i>Réserver maintenant
                                </a>
                                <a href="#/chambres" class="btn btn-outline-light btn-lg" data-link>
                                    <i class="bi bi-door-open me-2"></i>Découvrir nos chambres
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Booking Widget -->
        <section class="container mb-5">
            <div class="booking-widget fade-in">
                <h3 class="text-center mb-4">Vérifier la disponibilité</h3>
                <form class="booking-form row g-3" id="quick-booking-form">
                    <div class="col-md-3">
                        <label for="check-in" class="form-label">Arrivée</label>
                        <input type="date" class="form-control" id="check-in" required>
                    </div>
                    <div class="col-md-3">
                        <label for="check-out" class="form-label">Départ</label>
                        <input type="date" class="form-control" id="check-out" required>
                    </div>
                    <div class="col-md-2">
                        <label for="guests" class="form-label">Personnes</label>
                        <select class="form-select" id="guests">
                            <option value="1">1 personne</option>
                            <option value="2" selected>2 personnes</option>
                            <option value="3">3 personnes</option>
                            <option value="4">4 personnes</option>
                            <option value="5">5+ personnes</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="room-type" class="form-label">Type</label>
                        <select class="form-select" id="room-type">
                            <option value="">Tous types</option>
                            <option value="simple">Simple</option>
                            <option value="double">Double</option>
                            <option value="suite">Suite</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label d-block">&nbsp;</label>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search me-1"></i>Rechercher
                        </button>
                    </div>
                </form>
            </div>
        </section>

        <!-- About Section -->
        <section class="section">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6 mb-4 mb-lg-0">
                        <img src="./assets/images/salon.png" 
                             alt="Intérieur de l'hôtel" class="img-fluid rounded shadow-custom">
                    </div>
                    <div class="col-lg-6">
                        <h2 class="section-title text-start mb-3">Un séjour inoubliable vous attend</h2>
                        <p class="text-muted mb-3">
                            Au Pied de l'Avion est bien plus qu'un simple hôtel. C'est un lieu où le confort rencontre l'élégance, 
                            où chaque détail est pensé pour votre bien-être. Situé dans un cadre exceptionnel, notre établissement 
                            offre une expérience unique alliant modernité et charme authentique.
                        </p>
                        <p class="text-muted mb-4">
                            Que vous voyagiez pour affaires ou pour le plaisir, notre équipe dévouée est là pour rendre votre 
                            séjour mémorable. Découvrez nos chambres élégantes, nos espaces de réunion modernes et nos services 
                            haut de gamme.
                        </p>
                        <a href="#/a-propos" class="btn btn-primary" data-link>
                            <i class="bi bi-info-circle me-2"></i>En savoir plus
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Featured Rooms Section -->
        <section class="section section-bg-cream">
            <div class="container">
                <h2 class="section-title">Nos Chambres en Vedette</h2>
                <p class="section-subtitle">
                    Découvrez une sélection de nos plus belles chambres, conçues pour votre confort et votre détente
                </p>
                <div id="featured-rooms" class="row g-4">
                    <!-- Les chambres seront injectées ici -->
                    <div class="col-12 text-center">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Chargement...</span>
                        </div>
                    </div>
                </div>
                <div class="text-center mt-5">
                    <a href="#/chambres" class="btn btn-outline-primary btn-lg" data-link>
                        Voir toutes nos chambres
                        <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </section>

        <!-- Services Section -->
        <section class="section">
            <div class="container">
                <h2 class="section-title">Nos Services</h2>
                <p class="section-subtitle">
                    Des équipements modernes et des services de qualité pour un séjour parfait
                </p>
                <div class="features-grid">
                    <div class="feature-box fade-in">
                        <div class="feature-icon">
                            <i class="bi bi-wifi"></i>
                        </div>
                        <h4 class="feature-title">Wi-Fi Gratuit</h4>
                        <p class="feature-text">Connexion haut débit dans tout l'établissement</p>
                    </div>
                    <div class="feature-box fade-in">
                        <div class="feature-icon">
                            <i class="bi bi-p-square"></i>
                        </div>
                        <h4 class="feature-title">Parking Privé</h4>
                        <p class="feature-text">Stationnement sécurisé gratuit pour nos clients</p>
                    </div>
                    <div class="feature-box fade-in">
                        <div class="feature-icon">
                            <i class="bi bi-cup-hot"></i>
                        </div>
                        <h4 class="feature-title">Petit-déjeuner</h4>
                        <p class="feature-text">Buffet continental servi chaque matin</p>
                    </div>
                    <div class="feature-box fade-in">
                        <div class="feature-icon">
                            <i class="bi bi-building"></i>
                        </div>
                        <h4 class="feature-title">Salles de Réunion</h4>
                        <p class="feature-text">Espaces modernes pour vos événements professionnels</p>
                    </div>
                    <div class="feature-box fade-in">
                        <div class="feature-icon">
                            <i class="bi bi-clock-history"></i>
                        </div>
                        <h4 class="feature-title">Réception 24/7</h4>
                        <p class="feature-text">Notre équipe à votre service jour et nuit</p>
                    </div>
                    <div class="feature-box fade-in">
                        <div class="feature-icon">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <h4 class="feature-title">Sécurité</h4>
                        <p class="feature-text">Établissement sécurisé avec surveillance 24/7</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Testimonials Section -->
        <section class="section section-bg-cream">
            <div class="container">
                <h2 class="section-title">Ce que disent nos clients</h2>
                <p class="section-subtitle">
                    L'avis de ceux qui ont séjourné chez nous compte énormément
                </p>
                <div class="row g-4">
                    ${renderTestimonials()}
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="section bg-primary-custom text-white">
            <div class="container text-center">
                <h2 class="mb-4" style="color: white;">Prêt pour une expérience inoubliable ?</h2>
                <p class="lead mb-4" style="color: rgba(255,255,255,0.9);">
                    Réservez dès maintenant et profitez de nos offres spéciales
                </p>
                <a href="#/reserver" class="btn btn-light btn-lg" data-link>
                    <i class="bi bi-calendar-check me-2"></i>Réserver maintenant
                </a>
            </div>
        </section>
    `;

    // Charger les chambres en vedette
    await loadFeaturedRooms();

    // Gérer le formulaire de recherche rapide
    document.getElementById('quick-booking-form')?.addEventListener('submit', handleQuickBooking);
}

/**
 * Charger les chambres en vedette
 */
async function loadFeaturedRooms() {
    try {
        const chambres = await getChambres({ statut: 'disponible' });
        const featured = chambres.slice(0, 3); // Prendre les 3 premières
        
        const container = document.getElementById('featured-rooms');
        if (!container) return;

        if (featured.length === 0) {
            container.innerHTML = `
                <div class="col-12 text-center py-5">
                    <p class="text-muted">Aucune chambre disponible pour le moment.</p>
                </div>
            `;
            return;
        }

        container.innerHTML = featured.map(room => `
            <div class="col-md-6 col-lg-4">
                <div class="room-card">
                    <img src="${room.image_url || 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800&h=600&fit=crop'}" 
                         alt="${escapeHtml(room.nom)}" 
                         class="room-card-img">
                    <div class="room-card-body">
                        <h3 class="room-card-title">${escapeHtml(room.nom)}</h3>
                        <p class="room-card-text">${escapeHtml(room.description || '').substring(0, 100)}...</p>
                        <div class="room-features">
                            <span class="room-feature">
                                <i class="bi bi-people"></i>
                                ${room.capacite} pers.
                            </span>
                            <span class="room-feature">
                                <i class="bi bi-arrows-angle-expand"></i>
                                ${room.superficie || 'N/A'} m²
                            </span>
                            ${room.lit_type ? `
                                <span class="room-feature">
                                    <i class="bi bi-moon"></i>
                                    ${getLitTypeLabel(room.lit_type)}
                                </span>
                            ` : ''}
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="room-price">${formatPrice(room.prix_nuit)}</div>
                                <div class="room-price-unit">par nuit</div>
                            </div>
                            <a href="#/reserver?chambre=${room.id}" class="btn btn-primary" data-link>
                                Réserver
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        `).join('');

    } catch (error) {
        console.error('Erreur lors du chargement des chambres:', error);
        const container = document.getElementById('featured-rooms');
        if (container) {
            container.innerHTML = `
                <div class="col-12 text-center py-5">
                    <p class="text-danger">Erreur lors du chargement des chambres.</p>
                </div>
            `;
        }
    }
}

/**
 * Gérer la recherche rapide
 */
function handleQuickBooking(e) {
    e.preventDefault();
    
    const checkIn = document.getElementById('check-in').value;
    const checkOut = document.getElementById('check-out').value;
    const guests = document.getElementById('guests').value;
    const roomType = document.getElementById('room-type').value;

    // Rediriger vers la page de réservation avec les paramètres
    const params = new URLSearchParams({
        date_debut: checkIn,
        date_fin: checkOut,
        personnes: guests,
        ...(roomType && { type: roomType })
    });

    window.location.hash = `#/reserver?${params.toString()}`;
}

/**
 * Rendre les témoignages
 */
function renderTestimonials() {
    const testimonials = [
        {
            text: "Un séjour absolument parfait ! Les chambres sont magnifiques, le personnel est aux petits soins et le petit-déjeuner est délicieux. Je recommande vivement !",
            author: "Marie Dubois",
            location: "Paris, France",
            rating: 5
        },
        {
            text: "Excellent rapport qualité-prix. L'hôtel est bien situé, très propre et le staff est très accueillant. Nous reviendrons sans hésiter.",
            author: "Jean Martin",
            location: "Lyon, France",
            rating: 5
        },
        {
            text: "Parfait pour un séjour professionnel. Les salles de réunion sont très bien équipées et le Wi-Fi est rapide. Service impeccable.",
            author: "Sophie Laurent",
            location: "Marseille, France",
            rating: 5
        }
    ];

    return testimonials.map(t => `
        <div class="col-md-4">
            <div class="testimonial-card">
                <div class="testimonial-stars mb-2">
                    ${'<i class="bi bi-star-fill"></i>'.repeat(t.rating)}
                </div>
                <p class="testimonial-text">"${escapeHtml(t.text)}"</p>
                <div class="testimonial-author">
                    <div class="testimonial-avatar bg-primary-custom text-white d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; border-radius: 50%; font-size: 1.5rem; font-weight: bold;">
                        ${t.author.charAt(0)}
                    </div>
                    <div>
                        <div class="testimonial-name">${escapeHtml(t.author)}</div>
                        <div class="testimonial-location">${escapeHtml(t.location)}</div>
                    </div>
                </div>
            </div>
        </div>
    `).join('');
}

/**
 * Obtenir le label du type de lit
 */
function getLitTypeLabel(type) {
    const labels = {
        'simple': 'Lit simple',
        'double': 'Lit double',
        'queen': 'Queen size',
        'king': 'King size',
        'superpose': 'Lits superposés'
    };
    return labels[type] || type;
}

/**
 * Formater un prix
 */
function formatPrice(price) {
    if (!price) return '0 €';
    return new Intl.NumberFormat('fr-FR', { style: 'currency', currency: 'EUR', maximumFractionDigits: 0 }).format(price);
}

/**
 * Échapper les caractères HTML
 */
function escapeHtml(text) {
    if (text === null || text === undefined) return '';
    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return String(text).replace(/[&<>"']/g, m => map[m]);
}

export default renderHome;
