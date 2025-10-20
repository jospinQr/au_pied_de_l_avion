/**
 * Composant Toast - Notifications utilisateur
 * Affiche des messages de succès, erreur, warning, info
 */

/**
 * Afficher une notification toast
 * @param {string} message - Le message à afficher
 * @param {string} type - Type de toast: 'success', 'error', 'warning', 'info'
 * @param {number} duration - Durée d'affichage en ms (0 = permanent)
 */
export function showToast(message, type = 'info', duration = 5000) {
    const placeholder = document.getElementById('toast-placeholder');
    if (!placeholder) {
        console.error('Toast placeholder not found');
        return;
    }

    // Définir l'icône et le titre selon le type
    const config = {
        success: {
            icon: 'bi-check-circle-fill',
            title: 'Succès',
            bg: 'success'
        },
        error: {
            
            icon: 'bi-x-circle-fill',
            title: 'Erreur',
            bg: 'danger'
        },
        warning: {
            icon: 'bi-exclamation-triangle-fill',
            title: 'Attention',
            bg: 'warning'
        },
        info: {
            icon: 'bi-info-circle-fill',
            title: 'Information',
            bg: 'info'
        }
    };

    const toastConfig = config[type] || config.info;
    const toastId = `toast-${Date.now()}`;

    // Créer le HTML du toast
    const toastHTML = `
        <div id="${toastId}" class="toast toast-${type}" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header bg-${toastConfig.bg} text-white">
                <i class="bi ${toastConfig.icon} me-2"></i>
                <strong class="me-auto">${toastConfig.title}</strong>
                <small class="text-white-50">À l'instant</small>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Fermer"></button>
            </div>
            <div class="toast-body">
                ${escapeHtml(message)}
            </div>
        </div>
    `;

    // Insérer le toast dans le placeholder
    placeholder.insertAdjacentHTML('beforeend', toastHTML);

    // Récupérer l'élément toast créé
    const toastElement = document.getElementById(toastId);
    
    // Initialiser le toast Bootstrap
    const toast = new bootstrap.Toast(toastElement, {
        autohide: duration > 0,
        delay: duration
    });

    // Afficher le toast
    toast.show();

    // Supprimer le toast du DOM après sa fermeture
    toastElement.addEventListener('hidden.bs.toast', () => {
        toastElement.remove();
    });

    return toast;
}

/**
 * Afficher un toast de succès
 */
export function showSuccess(message, duration = 5000) {
    return showToast(message, 'success', duration);
}

/**
 * Afficher un toast d'erreur
 */
export function showError(message, duration = 7000) {
    return showToast(message, 'error', duration);
}

/**
 * Afficher un toast d'avertissement
 */
export function showWarning(message, duration = 6000) {
    return showToast(message, 'warning', duration);
}

/**
 * Afficher un toast d'information
 */
export function showInfo(message, duration = 5000) {
    return showToast(message, 'info', duration);
}

/**
 * Afficher des erreurs de validation
 * @param {Object} errors - Objet contenant les erreurs de validation
 */
export function showValidationErrors(errors) {
    if (!errors || typeof errors !== 'object') {
        showError('Erreur de validation');
        return;
    }

    // Créer une liste des erreurs
    const errorMessages = Object.entries(errors)
        .map(([field, messages]) => {
            const messageList = Array.isArray(messages) ? messages : [messages];
            return messageList.map(msg => `<strong>${field}</strong>: ${msg}`).join('<br>');
        })
        .join('<br>');

    showError(errorMessages, 10000);
}

/**
 * Échapper les caractères HTML pour éviter les injections XSS
 */
function escapeHtml(text) {
    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return text.replace(/[&<>"']/g, m => map[m]);
}
