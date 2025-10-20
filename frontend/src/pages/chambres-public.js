/**
 * Page Chambres - Catalogue public pour les clients
 * Vue catalogue avec filtres pour réserver une chambre
 */

import { getChambres, getChambresDisponibles } from '../api/chambresApi.js';
import { showError } from '../components/toast.js';
import { renderLoadingState } from '../components/spinner.js';

let allChambres = [];
let filteredChambres = [];

/**
 * Rendre la page catalogue des chambres
 */
export async function renderChambresPublic() {
    const container = document.getElementById('app-content');
    
    container.innerHTML = `
        <!-- Page Header -->
        <section class="page-header bg-primary-custom text-white py-5">
            <div class="container">
                <h1 class="display-4 mb-3">Nos Chambres</h1>
                <p class="lead">Découvrez nos chambres élégantes et confortables, conçues pour votre bien-être</p>
            </div>
        </section>

        <!-- Filters Section -->
        <section class="section-bg-cream py-4">
            <div class="container">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label for="filter-date-debut" class="form-label fw-bold">Arrivée</label>
                        <input type="date" class="form-control" id="filter-date-debut">
                    </div>
                    <div class="col-md-3">
                        <label for="filter-date-fin" class="form-label fw-bold">Départ</label>
                        <input type="date" class="form-control" id="filter-date-fin">
                    </div>
                    <div class="col-md-2">
                        <label for="filter-capacite" class="form-label fw-bold">Personnes</label>
                        <select class="form-select" id="filter-capacite">
                            <option value="">Toutes</option>
                            <option value="1">1 personne</option>
                            <option value="2">2 personnes</option>
                            <option value="3">3 personnes</option>
                            <option value="4">4+ personnes</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="filter-prix" class="form-label fw-bold">Prix max</label>
                        <input type="number" class="form-control" id="filter-prix" placeholder="$">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label d-block">&nbsp;</label>
                        <button type="button" class="btn btn-primary w-100" id="btn-apply-filters">
                            <i class="bi bi-search me-1"></i>Rechercher
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Chambres Grid -->
        <section class="section">
            <div class="container">
                <div id="chambres-grid" class="row g-4">
                    ${renderLoadingState('Chargement des chambres...')}
                </div>
                <div id="no-results" class="d-none text-center py-5">
                    <i class="bi bi-search fs-1 text-muted"></i>
                    <h3 class="mt-3">Aucune chambre trouvée</h3>
                    <p class="text-muted">Essayez de modifier vos critères de recherche</p>
                </div>
            </div>
        </section>
    `;

    // Charger les chambres
    await loadChambres();

    // Événements
    document.getElementById('btn-apply-filters')?.addEventListener('click', applyFilters);
}

/**
 * Charger toutes les chambres
 */
async function loadChambres() {
    try {
        allChambres = await getChambres({ statut: 'disponible' });
        filteredChambres = [...allChambres];
        renderChambresGrid(filteredChambres);
    } catch (error) {
        console.error('Erreur lors du chargement des chambres:', error);
        showError('Erreur lors du chargement des chambres');
        const container = document.getElementById('chambres-grid');
        if (container) {
            container.innerHTML = `
                <div class="col-12 text-center py-5">
                    <i class="bi bi-exclamation-triangle fs-1 text-danger"></i>
                    <h3 class="mt-3">Erreur de chargement</h3>
                    <p class="text-muted">Impossible de charger les chambres</p>
                    <button class="btn btn-primary" onclick="location.reload()">Réessayer</button>
                </div>
            `;
        }
    }
}

/**
 * Appliquer les filtres
 */
async function applyFilters() {
    const dateDebut = document.getElementById('filter-date-debut')?.value;
    const dateFin = document.getElementById('filter-date-fin')?.value;
    const capacite = document.getElementById('filter-capacite')?.value;
    const prixMax = document.getElementById('filter-prix')?.value;

    try {
        let chambres;

        // Si des dates sont sélectionnées, chercher les chambres disponibles
        if (dateDebut && dateFin) {
            const filters = {};
            if (capacite) filters.capacite_min = parseInt(capacite);
            if (prixMax) filters.prix_max = parseFloat(prixMax);
            
            chambres = await getChambresDisponibles(dateDebut, dateFin, filters);
        } else {
            // Sinon, filtrer localement
            chambres = allChambres.filter(chambre => {
                if (capacite && chambre.capacite < parseInt(capacite)) return false;
                if (prixMax && chambre.prix_nuit > parseFloat(prixMax)) return false;
                return true;
            });
        }

        filteredChambres = chambres;
        renderChambresGrid(chambres);
        
    } catch (error) {
        console.error('Erreur lors du filtrage:', error);
        showError('Erreur lors de la recherche');
    }
}

/**
 * Rendre la grille de chambres
 */
function renderChambresGrid(chambres) {
    const container = document.getElementById('chambres-grid');
    const noResults = document.getElementById('no-results');
    
    if (!container) return;

    if (chambres.length === 0) {
        container.classList.add('d-none');
        noResults?.classList.remove('d-none');
        return;
    }

    container.classList.remove('d-none');
    noResults?.classList.add('d-none');

    container.innerHTML = chambres.map(chambre => `
        <div class="col-md-6 col-lg-4 fade-in">
            <div class="room-card">
                <div class="position-relative">
                    <img src="${chambre.image_url ? 'http://localhost/AuPiedAvion/' + chambre.image_url : getDefaultImage()}" 
                         alt="${escapeHtml(chambre.nom)}" 
                         class="room-card-img">
                    <span class="badge badge-disponible position-absolute top-0 end-0 m-3">
                        Disponible
                    </span>
                </div>
                <div class="room-card-body">
                    <h3 class="room-card-title">${escapeHtml(chambre.nom)}</h3>
                    <p class="room-card-text">${escapeHtml(chambre.description || 'Chambre confortable et bien équipée')}</p>
                    
                    <div class="room-features mb-3">
                        <span class="room-feature">
                            <i class="bi bi-people"></i>
                            ${chambre.capacite} personne${chambre.capacite > 1 ? 's' : ''}
                        </span>
                        ${chambre.superficie ? `
                            <span class="room-feature">
                                <i class="bi bi-arrows-angle-expand"></i>
                                ${chambre.superficie} m²
                            </span>
                        ` : ''}
                        ${chambre.lit_type ? `
                            <span class="room-feature">
                                <i class="bi bi-moon"></i>
                                ${getLitTypeLabel(chambre.lit_type)}
                            </span>
                        ` : ''}
                        ${chambre.vue_type ? `
                            <span class="room-feature">
                                <i class="bi bi-eye"></i>
                                Vue ${chambre.vue_type}
                            </span>
                        ` : ''}
                    </div>

                    ${chambre.equipements ? renderEquipements(chambre.equipements) : ''}

                    <hr class="my-3">

                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="room-price">${formatPrice(chambre.prix_nuit)}</div>
                            <div class="room-price-unit">par nuit</div>
                        </div>
                        <a href="#/reserver?chambre=${chambre.id}" class="btn btn-primary" data-link>
                            <i class="bi bi-calendar-check me-1"></i>Réserver
                        </a>
                    </div>
                </div>
            </div>
        </div>
    `).join('');
}

/**
 * Rendre les équipements
 */
function renderEquipements(equipements) {
    try {
        const equip = typeof equipements === 'string' ? JSON.parse(equipements) : equipements;
        if (!Array.isArray(equip) || equip.length === 0) return '';

        const icons = {
            'wifi': 'bi-wifi',
            'tv': 'bi-tv',
            'climatisation': 'bi-snow',
            'minibar': 'bi-cup-straw',
            'coffre': 'bi-safe',
            'douche': 'bi-droplet',
            'baignoire': 'bi-droplet-fill'
        };

        return `
            <div class="mb-3">
                <small class="text-muted d-block mb-2">Équipements :</small>
                <div class="d-flex flex-wrap gap-2">
                    ${equip.slice(0, 5).map(item => {
                        const icon = icons[item.toLowerCase()] || 'bi-check-circle';
                        return `<small class="text-muted"><i class="bi ${icon}"></i> ${escapeHtml(item)}</small>`;
                    }).join('')}
                </div>
            </div>
        `;
    } catch (e) {
        return '';
    }
}

/**
 * Image par défaut selon le type de chambre
 */
function getDefaultImage() {
    const images = [
        'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800&h=600&fit=crop',
        'https://images.unsplash.com/photo-1590490360182-c33d57733427?w=800&h=600&fit=crop',
        'https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=800&h=600&fit=crop'
    ];
    return images[Math.floor(Math.random() * images.length)];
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

export default renderChambresPublic;
