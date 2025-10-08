/**
 * Main - Point d'entrée de l'application
 * Gestion du routing hash-based et initialisation du site web
 */

import renderHome from './pages/home.js';
import renderChambresPublic from './pages/chambres-public.js';
import renderSallesPublic from './pages/salles-public.js';
import renderRestaurantBar from './pages/restaurant-bar.js';
import renderFormation from './pages/formation.js';
import renderReserver from './pages/reserver.js';
import renderAPropos from './pages/a-propos.js';
import renderContact from './pages/contact.js';
import { showError } from './components/toast.js';
import { hideLoading } from './components/spinner.js';

/**
 * Routes de l'application
 */
const routes = {
    '/': {
        title: 'Accueil',
        render: renderHome
    },
    '/chambres': {
        title: 'Nos Chambres',
        render: renderChambresPublic
    },
    '/salles': {
        title: 'Salles de Réunion',
        render: renderSallesPublic
    },
    '/restaurant': {
        title: 'Restaurant & Bar',
        render: renderRestaurantBar
    },
    '/formation': {
        title: 'Formation Hôtelière',
        render: renderFormation
    },
    '/reserver': {
        title: 'Réservation',
        render: renderReserver
    },
    '/a-propos': {
        title: 'À Propos',
        render: renderAPropos
    },
    '/contact': {
        title: 'Contact',
        render: renderContact
    }
};

/**
 * Obtenir le chemin actuel depuis le hash
 */
function getCurrentPath() {
    const hash = window.location.hash.slice(1) || '/';
    return hash.split('?')[0]; // Ignorer les paramètres de requête
}

/**
 * Naviguer vers une route
 */
async function navigateTo(path) {
    const route = routes[path];

    if (!route) {
        // Route 404
        render404();
        return;
    }

    try {
        // Mettre à jour le titre de la page
        document.title = `${route.title} - Au Pied de l'Avion`;

        // Mettre à jour la navigation active
        updateActiveNav(path);

        // Scroll vers le haut
        window.scrollTo({ top: 0, behavior: 'smooth' });

        // Rendre la page
        await route.render();

    } catch (error) {
        console.error('Erreur lors de la navigation:', error);
        showError('Erreur lors du chargement de la page');
        renderError(error);
    } finally {
        // S'assurer que le loading est caché
        hideLoading();
    }
}

/**
 * Mettre à jour le lien actif dans la navigation
 */
function updateActiveNav(path) {
    // Supprimer la classe active de tous les liens
    document.querySelectorAll('.nav-link').forEach(link => {
        link.classList.remove('active');
    });
    
    // Supprimer la classe active des items du dropdown
    document.querySelectorAll('.dropdown-item').forEach(item => {
        item.classList.remove('active');
    });

    // Ajouter la classe active au lien correspondant
    const activeLink = document.querySelector(`a[href="#${path}"]`);
    if (activeLink) {
        if (activeLink.classList.contains('dropdown-item')) {
            // Si c'est un item du dropdown, activer aussi le dropdown parent
            activeLink.classList.add('active');
            const dropdownToggle = document.getElementById('servicesDropdown');
            if (dropdownToggle) {
                dropdownToggle.classList.add('active');
            }
        } else if (!activeLink.classList.contains('btn')) {
            activeLink.classList.add('active');
        }
    }
}

/**
 * Rendre la page 404
 */
function render404() {
    const container = document.getElementById('app-content');
    container.innerHTML = `
        <section class="section">
            <div class="container">
                <div class="empty-state py-5">
                    <div class="empty-state-icon text-warning" style="font-size: 6rem;">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>
                    <h1 class="display-1 fw-bold text-primary-custom">404</h1>
                    <h2 class="mb-3">Page Non Trouvée</h2>
                    <p class="lead text-muted mb-4">
                        Désolé, la page que vous recherchez n'existe pas ou a été déplacée.
                    </p>
                    <a href="#/" class="btn btn-primary btn-lg" data-link>
                        <i class="bi bi-house me-2"></i>Retour à l'Accueil
                    </a>
                </div>
            </div>
        </section>
    `;
    document.title = '404 - Page Non Trouvée - Au Pied d\'Avion';
    hideLoading();
}

/**
 * Rendre une page d'erreur
 */
function renderError(error) {
    const container = document.getElementById('app-content');
    container.innerHTML = `
        <section class="section">
            <div class="container">
                <div class="empty-state py-5">
                    <div class="empty-state-icon text-danger" style="font-size: 6rem;">
                        <i class="bi bi-x-circle"></i>
                    </div>
                    <h1 class="mb-3">Une Erreur est Survenue</h1>
                    <p class="lead text-muted mb-4">
                        ${escapeHtml(error.message || 'Erreur inconnue')}
                    </p>
                    <button class="btn btn-primary btn-lg" onclick="window.location.reload()">
                        <i class="bi bi-arrow-clockwise me-2"></i>Recharger la Page
                    </button>
                </div>
            </div>
        </section>
    `;
}

/**
 * Gérer le changement de hash (navigation)
 */
function handleHashChange() {
    const path = getCurrentPath();
    navigateTo(path);
}

/**
 * Gérer les clics sur les liens avec data-link
 */
function handleLinkClicks(e) {
    const link = e.target.closest('a[data-link]');
    if (!link) return;

    // Fermer le dropdown si ouvert
    const openDropdowns = document.querySelectorAll('.dropdown-menu.show');
    openDropdowns.forEach(dropdown => {
        const bsDropdown = bootstrap.Dropdown.getInstance(dropdown.previousElementSibling);
        if (bsDropdown) {
            bsDropdown.hide();
        }
    });

    // Fermer le menu mobile si ouvert
    const navbar = document.getElementById('navbarNav');
    if (navbar && navbar.classList.contains('show')) {
        const bsCollapse = bootstrap.Collapse.getInstance(navbar);
        if (bsCollapse) {
            bsCollapse.hide();
        }
    }
}

/**
 * Initialiser l'application
 */
function init() {
    console.log('%c🏨 Au Pied d\'Avion - Site Web', 'font-size: 20px; font-weight: bold; color: #28a745;');
    console.log('%cInitialisation...', 'color: #6c757d;');

    // S'assurer que l'overlay de chargement est caché au démarrage
    hideLoading();

    // Vérifier la configuration
    if (!window.__CONFIG__?.API_BASE_URL) {
        console.warn('⚠️ API_BASE_URL non configurée');
    } else {
        console.log('📡 API:', window.__CONFIG__.API_BASE_URL);
    }

    // Écouter les changements de hash
    window.addEventListener('hashchange', handleHashChange);

    // Écouter les clics sur les liens
    document.addEventListener('click', handleLinkClicks);

    // Gérer les erreurs globales
    window.addEventListener('error', (event) => {
        console.error('Erreur globale:', event.error);
        if (window.__CONFIG__?.DEBUG) {
            showError(`Erreur: ${event.error?.message || 'Erreur inconnue'}`);
        }
    });

    // Gérer les promesses non gérées
    window.addEventListener('unhandledrejection', (event) => {
        console.error('Promesse non gérée:', event.reason);
        if (window.__CONFIG__?.DEBUG) {
            showError(`Erreur async: ${event.reason?.message || 'Erreur inconnue'}`);
        }
    });

    // Effet glassmorphism au scroll pour la navbar
    let lastScroll = 0;
    window.addEventListener('scroll', () => {
        const navbar = document.querySelector('.navbar');
        const currentScroll = window.pageYOffset;

        if (currentScroll > 50) {
            navbar?.classList.add('scrolled');
        } else {
            navbar?.classList.remove('scrolled');
        }

        lastScroll = currentScroll;
    });

    // Charger la route initiale
    handleHashChange();

    console.log('%c✅ Application initialisée avec succès', 'color: #28a745; font-weight: bold;');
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

// Initialiser l'application quand le DOM est prêt
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
} else {
    init();
}

// Exporter pour utilisation externe si nécessaire
export { navigateTo, getCurrentPath, routes };