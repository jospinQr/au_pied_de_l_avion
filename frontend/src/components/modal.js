/**
 * Composant Modal - Fenêtres modales réutilisables
 * Création dynamique de modales Bootstrap pour CRUD
 */

/**
 * Créer une modale dynamique
 * @param {Object} config - Configuration de la modale
 * @returns {Object} Instance de la modale avec méthodes show/hide
 */
export function createModal(config = {}) {
    const {
        id = `modal-${Date.now()}`,
        title = 'Modal',
        body = '',
        size = '', // '', 'modal-sm', 'modal-lg', 'modal-xl'
        footer = null,
        backdrop = true,
        keyboard = true,
        focus = true,
        centered = false,
        scrollable = false,
        onShow = null,
        onHide = null,
        onHidden = null
    } = config;

    // Créer le HTML de la modale
    const modalHTML = `
        <div class="modal fade" id="${id}" tabindex="-1" aria-labelledby="${id}-label" aria-hidden="true" 
             data-bs-backdrop="${backdrop === false ? 'static' : 'true'}" 
             data-bs-keyboard="${keyboard}">
            <div class="modal-dialog ${size} ${centered ? 'modal-dialog-centered' : ''} ${scrollable ? 'modal-dialog-scrollable' : ''}">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="${id}-label">${escapeHtml(title)}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <div class="modal-body">
                        ${body}
                    </div>
                    ${footer !== null ? `
                    <div class="modal-footer">
                        ${footer}
                    </div>
                    ` : ''}
                </div>
            </div>
        </div>
    `;

    // Insérer la modale dans le body
    document.body.insertAdjacentHTML('beforeend', modalHTML);

    // Récupérer l'élément modale
    const modalElement = document.getElementById(id);

    // Initialiser la modale Bootstrap
    const modal = new bootstrap.Modal(modalElement, {
        backdrop: backdrop,
        keyboard: keyboard,
        focus: focus
    });

    // Événements
    if (onShow) {
        modalElement.addEventListener('show.bs.modal', onShow);
    }

    if (onHide) {
        modalElement.addEventListener('hide.bs.modal', onHide);
    }

    // Supprimer la modale du DOM après sa fermeture
    modalElement.addEventListener('hidden.bs.modal', () => {
        if (onHidden) onHidden();
        modalElement.remove();
    });

    return {
        element: modalElement,
        show: () => modal.show(),
        hide: () => modal.hide(),
        toggle: () => modal.toggle(),
        update: (newConfig) => {
            if (newConfig.title) {
                modalElement.querySelector('.modal-title').textContent = newConfig.title;
            }
            if (newConfig.body) {
                modalElement.querySelector('.modal-body').innerHTML = newConfig.body;
            }
            if (newConfig.footer !== undefined) {
                const footerElement = modalElement.querySelector('.modal-footer');
                if (newConfig.footer === null) {
                    if (footerElement) footerElement.remove();
                } else {
                    if (footerElement) {
                        footerElement.innerHTML = newConfig.footer;
                    } else {
                        modalElement.querySelector('.modal-content').insertAdjacentHTML('beforeend', `
                            <div class="modal-footer">${newConfig.footer}</div>
                        `);
                    }
                }
            }
        }
    };
}

/**
 * Créer une modale de confirmation
 */
export function createConfirmModal(config = {}) {
    const {
        title = 'Confirmation',
        message = 'Êtes-vous sûr ?',
        confirmText = 'Confirmer',
        cancelText = 'Annuler',
        confirmClass = 'btn-primary',
        onConfirm = null,
        onCancel = null
    } = config;

    const footer = `
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            ${escapeHtml(cancelText)}
        </button>
        <button type="button" class="btn ${confirmClass}" id="confirm-btn">
            ${escapeHtml(confirmText)}
        </button>
    `;

    const modal = createModal({
        title,
        body: `<p>${escapeHtml(message)}</p>`,
        footer,
        size: 'modal-sm',
        centered: true,
        backdrop: 'static'
    });

    // Gérer le clic sur le bouton de confirmation
    const confirmBtn = modal.element.querySelector('#confirm-btn');
    confirmBtn.addEventListener('click', () => {
        if (onConfirm) onConfirm();
        modal.hide();
    });

    // Gérer l'annulation
    if (onCancel) {
        modal.element.addEventListener('hidden.bs.modal', () => {
            if (!confirmBtn.disabled) {
                onCancel();
            }
        });
    }

    return modal;
}

/**
 * Créer une modale de formulaire
 */
export function createFormModal(config = {}) {
    const {
        title = 'Formulaire',
        fields = [],
        submitText = 'Enregistrer',
        cancelText = 'Annuler',
        onSubmit = null,
        initialData = {}
    } = config;

    // Générer le HTML du formulaire
    const formFields = fields.map(field => generateFormField(field, initialData)).join('');
    
    const body = `
        <form id="dynamic-form" novalidate>
            ${formFields}
        </form>
    `;

    const footer = `
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            ${escapeHtml(cancelText)}
        </button>
        <button type="submit" form="dynamic-form" class="btn btn-primary">
            ${escapeHtml(submitText)}
        </button>
    `;

    const modal = createModal({
        title,
        body,
        footer,
        size: 'modal-lg',
        backdrop: 'static'
    });

    // Gérer la soumission du formulaire
    const form = modal.element.querySelector('#dynamic-form');
    form.addEventListener('submit', (e) => {
        e.preventDefault();
        
        // Valider le formulaire
        if (!form.checkValidity()) {
            form.classList.add('was-validated');
            return;
        }

        // Récupérer les données du formulaire
        const formData = new FormData(form);
        const data = Object.fromEntries(formData.entries());

        if (onSubmit) {
            onSubmit(data, modal);
        }
    });

    return modal;
}

/**
 * Générer le HTML d'un champ de formulaire
 */
function generateFormField(field, initialData = {}) {
    const {
        name,
        label,
        type = 'text',
        placeholder = '',
        required = false,
        options = [],
        attributes = {}
    } = field;

    const value = initialData[name] || '';
    const requiredAttr = required ? 'required' : '';
    const attrs = Object.entries(attributes).map(([k, v]) => `${k}="${escapeHtml(v)}"`).join(' ');

    let inputHTML = '';

    switch (type) {
        case 'textarea':
            inputHTML = `
                <textarea class="form-control" id="${name}" name="${name}" 
                          placeholder="${escapeHtml(placeholder)}" ${requiredAttr} ${attrs}>${escapeHtml(value)}</textarea>
            `;
            break;
        
        case 'select':
            const optionsHTML = options.map(opt => {
                const optValue = typeof opt === 'object' ? opt.value : opt;
                const optLabel = typeof opt === 'object' ? opt.label : opt;
                const selected = value === optValue ? 'selected' : '';
                return `<option value="${escapeHtml(optValue)}" ${selected}>${escapeHtml(optLabel)}</option>`;
            }).join('');
            inputHTML = `
                <select class="form-select" id="${name}" name="${name}" ${requiredAttr} ${attrs}>
                    <option value="">-- Sélectionner --</option>
                    ${optionsHTML}
                </select>
            `;
            break;
        
        default:
            inputHTML = `
                <input type="${type}" class="form-control" id="${name}" name="${name}" 
                       value="${escapeHtml(value)}" placeholder="${escapeHtml(placeholder)}" 
                       ${requiredAttr} ${attrs}>
            `;
    }

    return `
        <div class="mb-3">
            <label for="${name}" class="form-label">
                ${escapeHtml(label)}
                ${required ? '<span class="text-danger">*</span>' : ''}
            </label>
            ${inputHTML}
            <div class="invalid-feedback">
                Veuillez remplir ce champ.
            </div>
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

export default { createModal, createConfirmModal, createFormModal };
