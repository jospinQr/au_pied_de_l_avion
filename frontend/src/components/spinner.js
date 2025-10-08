/**
 * Composant Spinner - Indicateur de chargement
 * Gestion des états de chargement globaux et locaux
 */

/**
 * Afficher l'overlay de chargement global
 */
export function showLoading() {
    const overlay = document.getElementById('loading-overlay');
    if (overlay) {
        overlay.classList.remove('d-none');
    }
}

/**
 * Masquer l'overlay de chargement global
 */
export function hideLoading() {
    const overlay = document.getElementById('loading-overlay');
    if (overlay) {
        overlay.classList.add('d-none');
    }
}

/**
 * Créer un spinner inline
 * @param {string} size - 'sm', 'md', 'lg'
 * @param {string} variant - 'primary', 'secondary', etc.
 */
export function createSpinner(size = 'md', variant = 'primary') {
    const sizeClass = size === 'sm' ? 'spinner-border-sm' : '';
    
    return `
        <div class="spinner-border ${sizeClass} text-${variant}" role="status">
            <span class="visually-hidden">Chargement...</span>
        </div>
    `;
}

/**
 * Créer un état de chargement pour un conteneur
 */
export function renderLoadingState(message = 'Chargement...') {
    return `
        <div class="text-center py-5">
            ${createSpinner('md', 'primary')}
            <p class="mt-3 text-muted">${escapeHtml(message)}</p>
        </div>
    `;
}

/**
 * Créer un état vide
 */
export function renderEmptyState(config = {}) {
    const {
        icon = 'bi-inbox',
        title = 'Aucune donnée',
        message = 'Aucun élément à afficher pour le moment.',
        actionLabel = null,
        onAction = null
    } = config;

    return `
        <div class="empty-state">
            <div class="empty-state-icon">
                <i class="bi ${icon}"></i>
            </div>
            <h3 class="empty-state-title">${escapeHtml(title)}</h3>
            <p class="empty-state-text">${escapeHtml(message)}</p>
            ${actionLabel ? `
                <button class="btn btn-primary" id="empty-state-action">
                    ${escapeHtml(actionLabel)}
                </button>
            ` : ''}
        </div>
    `;
}

/**
 * Créer un état d'erreur
 */
export function renderErrorState(config = {}) {
    const {
        title = 'Une erreur est survenue',
        message = 'Impossible de charger les données.',
        actionLabel = 'Réessayer',
        onAction = null
    } = config;

    return `
        <div class="empty-state">
            <div class="empty-state-icon text-danger">
                <i class="bi bi-exclamation-triangle"></i>
            </div>
            <h3 class="empty-state-title">${escapeHtml(title)}</h3>
            <p class="empty-state-text">${escapeHtml(message)}</p>
            ${actionLabel ? `
                <button class="btn btn-primary" id="error-state-action">
                    ${escapeHtml(actionLabel)}
                </button>
            ` : ''}
        </div>
    `;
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

export default { 
    showLoading, 
    hideLoading, 
    createSpinner, 
    renderLoadingState, 
    renderEmptyState,
    renderErrorState
};
