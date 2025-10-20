/**
 * Page Salles - Catalogue public des salles de réunion
 */

import { getSalles } from '../api/sallesApi.js';
import { showError } from '../components/toast.js';
import { renderLoadingState } from '../components/spinner.js';

/**
 * Rendre la page salles de réunion
 */
export async function renderSallesPublic() {
    const container = document.getElementById('app-content');
    
    container.innerHTML = `
        <!-- Page Header -->
        <section class="page-header bg-primary-custom text-white py-5">
            <div class="container">
                <h1 class="display-4 mb-3">Salles de Réunion</h1>
                <p class="lead">Des espaces modernes et équipés pour vos événements professionnels</p>
            </div>
        </section>

        <!-- Salles Grid -->
        <section class="section">
            <div class="container">
                <div id="salles-grid" class="row g-4">
                    ${renderLoadingState('Chargement des salles...')}
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="section-bg-cream py-5">
            <div class="container text-center">
                <h2 class="mb-4">Besoin d'un espace personnalisé ?</h2>
                <p class="lead mb-4 text-muted">
                    Contactez-nous pour discuter de vos besoins spécifiques
                </p>
                <a href="#/contact" class="btn btn-primary btn-lg" data-link>
                    <i class="bi bi-envelope me-2"></i>Nous contacter
                </a>
            </div>
        </section>
    `;

    // Charger les salles
    await loadSalles();
}

/**
 * Charger les salles
 */
async function loadSalles() {
    try {
        const salles = await getSalles({ statut: 'disponible' });
        renderSallesGrid(salles);
    } catch (error) {
        console.error('Erreur lors du chargement des salles:', error);
        showError('Erreur lors du chargement des salles');
        const container = document.getElementById('salles-grid');
        if (container) {
            container.innerHTML = `
                <div class="col-12 text-center py-5">
                    <i class="bi bi-exclamation-triangle fs-1 text-danger"></i>
                    <h3 class="mt-3">Erreur de chargement</h3>
                    <p class="text-muted">Impossible de charger les salles</p>
                </div>
            `;
        }
    }
}

/**
 * Rendre la grille des salles
 */
function renderSallesGrid(salles) {
    const container = document.getElementById('salles-grid');
    if (!container) return;

    if (salles.length === 0) {
        container.innerHTML = `
            <div class="col-12 text-center py-5">
                <i class="bi bi-building fs-1 text-muted"></i>
                <h3 class="mt-3">Aucune salle disponible</h3>
                <p class="text-muted">Contactez-nous pour plus d'informations</p>
            </div>
        `;
        return;
    }

    container.innerHTML = salles.map(salle => `
        <div class="col-md-6 col-lg-4 fade-in">
            <div class="room-card h-100">
                <img src="${salle.image_url ? 'http://localhost/AuPiedAvion/' + salle.image_url : 'https://images.unsplash.com/photo-1497366216548-37526070297c?w=800&h=600&fit=crop'}" 
                     alt="${escapeHtml(salle.nom)}" 
                     class="room-card-img">
                <div class="room-card-body">
                    <h3 class="room-card-title">${escapeHtml(salle.nom)}</h3>
                    <p class="room-card-text">${escapeHtml(salle.description || 'Salle de réunion moderne et équipée')}</p>
                    
                    <div class="room-features mb-3">
                        <span class="room-feature">
                            <i class="bi bi-people"></i>
                            Jusqu'à ${salle.capacite} personnes
                        </span>
                        ${salle.superficie ? `
                            <span class="room-feature">
                                <i class="bi bi-arrows-angle-expand"></i>
                                ${salle.superficie} m²
                            </span>
                        ` : ''}
                    </div>

                    <div class="mb-3">
                        <small class="text-muted d-block mb-2">Équipements inclus :</small>
                        <div class="d-flex flex-wrap gap-2">
                            <small class="text-muted"><i class="bi bi-projector"></i> Vidéoprojecteur</small>
                            <small class="text-muted"><i class="bi bi-wifi"></i> Wi-Fi</small>
                            <small class="text-muted"><i class="bi bi-cup-hot"></i> Café/Thé</small>
                        </div>
                    </div>

                    <hr class="my-3">

                    <div class="mb-3">
                        <h6 class="mb-2">Tarifs</h6>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted">À l'heure</span>
                            <strong class="text-primary-custom">${formatPrice(salle.prix_heure)}</strong>
                        </div>
                        ${salle.prix_demi_journee ? `
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted">Demi-journée</span>
                                <strong class="text-primary-custom">${formatPrice(salle.prix_demi_journee)}</strong>
                            </div>
                        ` : ''}
                        ${salle.prix_journee ? `
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted">Journée</span>
                                <strong class="text-primary-custom">${formatPrice(salle.prix_journee)}</strong>
                            </div>
                        ` : ''}
                    </div>

                    <a href="#/reserver?salle=${salle.id}" class="btn btn-primary w-100" data-link>
                        <i class="bi bi-calendar-check me-1"></i>Réserver
                    </a>
                </div>
            </div>
        </div>
    `).join('');
}

/**
 * Formater un prix
 */
function formatPrice(price) {
    if (!price) return '0 $';
    return new Intl.NumberFormat('en-US', { 
        style: 'currency', 
        currency: 'USD', 
        maximumFractionDigits: 0 
    }).format(price);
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

export default renderSallesPublic;
