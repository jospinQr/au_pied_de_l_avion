/**
 * Page de Gestion des Réservations (Admin)
 */
import authService from '../../services/authService.js';
import { getReservations, updateReservation, deleteReservation } from '../../api/reservationsApi.js';
import { showSuccess, showError } from '../../components/toast.js';
import { showLoading, hideLoading } from '../../components/spinner.js';

let reservationsData = [];
let currentFilter = 'all';

export default async function renderAdminReservations() {
    // Vérifier les permissions
    try {
        authService.requireAdmin();
    } catch (error) {
        return;
    }

    const container = document.getElementById('app-content');
    container.innerHTML = `
        ${renderAdminHeader('Gestion des Réservations', 'bi-calendar-check')}
        
        <section class="admin-reservations py-4" style="background-color: #f8f9fa; min-height: calc(100vh - 200px);">
            <div class="container-fluid">
                <!-- Statistiques -->
                <div class="row g-3 mb-4">
                    <div class="col-md-3">
                        <div class="card shadow-sm border-0 filter-card" data-filter="all">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <p class="text-muted mb-1 small">Total</p>
                                        <h4 class="mb-0" id="stat-total">-</h4>
                                    </div>
                                    <div class="icon-circle bg-primary bg-opacity-10 text-primary">
                                        <i class="bi bi-calendar-check fs-4"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card shadow-sm border-0 filter-card" data-filter="en_attente">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <p class="text-muted mb-1 small">En attente</p>
                                        <h4 class="mb-0 text-warning" id="stat-en-attente">-</h4>
                                    </div>
                                    <div class="icon-circle bg-warning bg-opacity-10 text-warning">
                                        <i class="bi bi-clock-history fs-4"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card shadow-sm border-0 filter-card" data-filter="confirmee">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <p class="text-muted mb-1 small">Confirmées</p>
                                        <h4 class="mb-0 text-success" id="stat-confirmee">-</h4>
                                    </div>
                                    <div class="icon-circle bg-success bg-opacity-10 text-success">
                                        <i class="bi bi-check-circle fs-4"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card shadow-sm border-0 filter-card" data-filter="annulee">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <p class="text-muted mb-1 small">Annulées</p>
                                        <h4 class="mb-0 text-danger" id="stat-annulee">-</h4>
                                    </div>
                                    <div class="icon-circle bg-danger bg-opacity-10 text-danger">
                                        <i class="bi bi-x-circle fs-4"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Barre de filtres et recherche -->
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body">
                        <div class="row align-items-center g-3">
                            <div class="col-md-4">
                                <div class="input-group">
                                    <span class="input-group-text bg-white">
                                        <i class="bi bi-search"></i>
                                    </span>
                                    <input 
                                        type="text" 
                                        class="form-control" 
                                        id="search-input" 
                                        placeholder="Rechercher (nom, email, téléphone...)"
                                    >
                                </div>
                            </div>
                            <div class="col-md-3">
                                <select class="form-select" id="type-filter">
                                    <option value="">Tous les types</option>
                                    <option value="chambre">Chambres</option>
                                    <option value="salle">Salles</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <select class="form-select" id="statut-filter">
                                    <option value="">Tous les statuts</option>
                                    <option value="en_attente">En attente</option>
                                    <option value="confirmee">Confirmées</option>
                                    <option value="annulee">Annulées</option>
                                </select>
                            </div>
                            <div class="col-md-2 text-end">
                                <button class="btn btn-outline-secondary" id="reset-filters-btn">
                                    <i class="bi bi-arrow-clockwise me-1"></i>
                                    Réinitialiser
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tableau des réservations -->
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <div id="reservations-table-container">
                            ${renderLoadingState()}
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Modal Détails -->
        ${renderDetailsModal()}
    `;

    // Charger les réservations
    await loadReservations();
    
    // Initialiser les événements
    initReservationsEvents();
}

/**
 * Charger les réservations
 */
async function loadReservations() {
    const tableContainer = document.getElementById('reservations-table-container');
    
    try {
        reservationsData = await getReservations();
        
        // Mettre à jour les statistiques
        updateStats();
        
        // Afficher le tableau
        tableContainer.innerHTML = renderReservationsTable(reservationsData);
        initTableEvents();
    } catch (error) {
        console.error('Erreur lors du chargement des réservations:', error);
        tableContainer.innerHTML = `
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle me-2"></i>
                Erreur lors du chargement des réservations
            </div>
        `;
    }
}

/**
 * Mettre à jour les statistiques
 */
function updateStats() {
    const stats = {
        total: reservationsData.length,
        en_attente: reservationsData.filter(r => r.statut === 'en_attente').length,
        confirmee: reservationsData.filter(r => r.statut === 'confirmee').length,
        annulee: reservationsData.filter(r => r.statut === 'annulee').length
    };

    document.getElementById('stat-total').textContent = stats.total;
    document.getElementById('stat-en-attente').textContent = stats.en_attente;
    document.getElementById('stat-confirmee').textContent = stats.confirmee;
    document.getElementById('stat-annulee').textContent = stats.annulee;
}

/**
 * Rendre l'en-tête admin
 */
function renderAdminHeader(title, icon) {
    const user = authService.getUser();
    return `
        <div class="admin-header bg-primary text-white py-3 shadow-sm">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col">
                        <h4 class="mb-0">
                            <i class="bi ${icon} me-2"></i>
                            ${title}
                        </h4>
                    </div>
                    <div class="col-auto">
                        <div class="btn-group">
                            <a href="#/admin/dashboard" class="btn btn-light" data-link>
                                <i class="bi bi-speedometer2 me-2"></i>Dashboard
                            </a>
                            <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle me-2"></i>
                                ${user?.username || 'Admin'}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="#/admin/chambres" data-link><i class="bi bi-door-closed me-2"></i>Chambres</a></li>
                                <li><a class="dropdown-item" href="#/admin/reservations" data-link><i class="bi bi-calendar-check me-2"></i>Réservations</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><button class="dropdown-item text-danger" id="logout-btn"><i class="bi bi-box-arrow-right me-2"></i>Déconnexion</button></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
}

/**
 * Rendre le tableau des réservations
 */
function renderReservationsTable(reservations) {
    if (!reservations || reservations.length === 0) {
        return `
            <div class="text-center text-muted py-5">
                <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                <p class="lead">Aucune réservation trouvée</p>
            </div>
        `;
    }

    return `
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 60px;">ID</th>
                        <th>Client</th>
                        <th>Type</th>
                        <th>Ressource</th>
                        <th>Dates</th>
                        <th>Montant</th>
                        <th>Statut</th>
                        <th style="width: 180px;" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    ${reservations.map(resa => `
                        <tr>
                            <td><strong>#${resa.id}</strong></td>
                            <td>
                                <div>
                                    <div class="fw-semibold">${escapeHtml(resa.nom_client)}</div>
                                    <small class="text-muted">${escapeHtml(resa.email_client)}</small>
                                    ${resa.telephone_client ? `<br><small class="text-muted"><i class="bi bi-telephone me-1"></i>${escapeHtml(resa.telephone_client)}</small>` : ''}
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-${resa.type === 'chambre' ? 'primary' : 'info'}">
                                    <i class="bi bi-${resa.type === 'chambre' ? 'door-closed' : 'building'} me-1"></i>
                                    ${resa.type === 'chambre' ? 'Chambre' : 'Salle'}
                                </span>
                            </td>
                            <td>
                                ${resa.type === 'chambre' ? 
                                    (resa.chambre_numero ? `#${resa.chambre_numero}` : '-') : 
                                    (resa.salle_nom || '-')
                                }
                            </td>
                            <td>
                                <small>
                                    <i class="bi bi-calendar-event me-1"></i>
                                    ${formatDate(resa.date_debut)}<br>
                                    <i class="bi bi-arrow-right me-1"></i>
                                    ${formatDate(resa.date_fin)}
                                </small>
                            </td>
                            <td><strong>${parseFloat(resa.montant_total || 0).toFixed(2)} $</strong></td>
                            <td>${renderStatusBadge(resa.statut)}</td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <button class="btn btn-outline-info btn-view" data-id="${resa.id}" title="Voir détails">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    ${resa.statut === 'en_attente' ? `
                                        <button class="btn btn-outline-success btn-confirm" data-id="${resa.id}" title="Confirmer">
                                            <i class="bi bi-check"></i>
                                        </button>
                                    ` : ''}
                                    ${resa.statut !== 'annulee' ? `
                                        <button class="btn btn-outline-warning btn-cancel" data-id="${resa.id}" title="Annuler">
                                            <i class="bi bi-x"></i>
                                        </button>
                                    ` : ''}
                                    <button class="btn btn-outline-danger btn-delete" data-id="${resa.id}" title="Supprimer">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    `).join('')}
                </tbody>
            </table>
        </div>
        <div class="mt-3 text-muted">
            <small>Total: <strong>${reservations.length}</strong> réservation(s)</small>
        </div>
    `;
}

/**
 * Rendre le modal de détails
 */
function renderDetailsModal() {
    return `
        <div class="modal fade" id="detailsModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="bi bi-info-circle me-2"></i>
                            Détails de la Réservation
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body" id="details-content">
                        <!-- Contenu dynamique -->
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            Fermer
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;
}

/**
 * Initialiser les événements
 */
function initReservationsEvents() {
    // Filtres rapides (cartes de statistiques)
    document.querySelectorAll('.filter-card').forEach(card => {
        card.addEventListener('click', () => {
            const filter = card.dataset.filter;
            currentFilter = filter;
            
            // Mise à jour visuelle
            document.querySelectorAll('.filter-card').forEach(c => c.classList.remove('border-primary', 'border-3'));
            card.classList.add('border-primary', 'border-3');
            
            // Appliquer le filtre
            applyFilters();
        });
    });

    // Recherche
    document.getElementById('search-input')?.addEventListener('input', applyFilters);
    document.getElementById('type-filter')?.addEventListener('change', applyFilters);
    document.getElementById('statut-filter')?.addEventListener('change', applyFilters);

    // Réinitialiser
    document.getElementById('reset-filters-btn')?.addEventListener('click', () => {
        document.getElementById('search-input').value = '';
        document.getElementById('type-filter').value = '';
        document.getElementById('statut-filter').value = '';
        currentFilter = 'all';
        document.querySelectorAll('.filter-card').forEach(c => c.classList.remove('border-primary', 'border-3'));
        applyFilters();
    });

    // Déconnexion
    document.getElementById('logout-btn')?.addEventListener('click', async () => {
        try {
            await authService.logout();
            showSuccess('Déconnexion réussie');
            setTimeout(() => window.location.hash = '/admin/login', 500);
        } catch (error) {
            showError('Erreur lors de la déconnexion');
        }
    });
}

/**
 * Initialiser les événements du tableau
 */
function initTableEvents() {
    // Boutons voir détails
    document.querySelectorAll('.btn-view').forEach(btn => {
        btn.addEventListener('click', () => {
            const id = parseInt(btn.dataset.id);
            const resa = reservationsData.find(r => r.id === id);
            if (resa) showDetails(resa);
        });
    });

    // Boutons confirmer
    document.querySelectorAll('.btn-confirm').forEach(btn => {
        btn.addEventListener('click', () => handleStatusChange(parseInt(btn.dataset.id), 'confirmee'));
    });

    // Boutons annuler
    document.querySelectorAll('.btn-cancel').forEach(btn => {
        btn.addEventListener('click', () => handleStatusChange(parseInt(btn.dataset.id), 'annulee'));
    });

    // Boutons supprimer
    document.querySelectorAll('.btn-delete').forEach(btn => {
        btn.addEventListener('click', () => handleDelete(parseInt(btn.dataset.id)));
    });
}

/**
 * Appliquer les filtres
 */
function applyFilters() {
    const searchTerm = document.getElementById('search-input')?.value.toLowerCase() || '';
    const typeFilter = document.getElementById('type-filter')?.value || '';
    const statutFilter = document.getElementById('statut-filter')?.value || '';

    let filtered = reservationsData;

    // Filtre rapide (statut)
    if (currentFilter !== 'all') {
        filtered = filtered.filter(r => r.statut === currentFilter);
    }

    // Filtre par type
    if (typeFilter) {
        filtered = filtered.filter(r => r.type === typeFilter);
    }

    // Filtre par statut
    if (statutFilter) {
        filtered = filtered.filter(r => r.statut === statutFilter);
    }

    // Recherche
    if (searchTerm) {
        filtered = filtered.filter(r =>
            r.nom_client?.toLowerCase().includes(searchTerm) ||
            r.email_client?.toLowerCase().includes(searchTerm) ||
            r.telephone_client?.toLowerCase().includes(searchTerm) ||
            r.id?.toString().includes(searchTerm)
        );
    }

    // Mettre à jour le tableau
    document.getElementById('reservations-table-container').innerHTML = renderReservationsTable(filtered);
    initTableEvents();
}

/**
 * Afficher les détails
 */
function showDetails(resa) {
    const modal = new bootstrap.Modal(document.getElementById('detailsModal'));
    const content = document.getElementById('details-content');

    content.innerHTML = `
        <div class="row g-4">
            <div class="col-md-6">
                <h6 class="text-muted mb-3">Informations Client</h6>
                <div class="mb-2"><strong>Nom:</strong> ${escapeHtml(resa.nom_client)}</div>
                <div class="mb-2"><strong>Email:</strong> ${escapeHtml(resa.email_client)}</div>
                ${resa.telephone_client ? `<div class="mb-2"><strong>Téléphone:</strong> ${escapeHtml(resa.telephone_client)}</div>` : ''}
            </div>
            <div class="col-md-6">
                <h6 class="text-muted mb-3">Informations Réservation</h6>
                <div class="mb-2"><strong>ID:</strong> #${resa.id}</div>
                <div class="mb-2"><strong>Type:</strong> ${resa.type === 'chambre' ? 'Chambre' : 'Salle'}</div>
                <div class="mb-2"><strong>Statut:</strong> ${renderStatusBadge(resa.statut)}</div>
            </div>
            <div class="col-12">
                <h6 class="text-muted mb-3">Dates et Tarification</h6>
                <div class="mb-2"><strong>Début:</strong> ${formatDateTime(resa.date_debut)}</div>
                <div class="mb-2"><strong>Fin:</strong> ${formatDateTime(resa.date_fin)}</div>
                <div class="mb-2"><strong>Nombre de personnes:</strong> ${resa.nombre_personnes || '-'}</div>
                <div class="mb-2"><strong>Montant total:</strong> <span class="text-success fs-5">${parseFloat(resa.montant_total || 0).toFixed(2)} $</span></div>
            </div>
            ${resa.demandes_speciales ? `
                <div class="col-12">
                    <h6 class="text-muted mb-3">Demandes Spéciales</h6>
                    <p class="bg-light p-3 rounded">${escapeHtml(resa.demandes_speciales)}</p>
                </div>
            ` : ''}
            <div class="col-12">
                <h6 class="text-muted mb-3">Méta-données</h6>
                <small class="text-muted">
                    <div>Créée le: ${formatDateTime(resa.created_at)}</div>
                    ${resa.confirmation_token ? `<div>Token: ${resa.confirmation_token}</div>` : ''}
                </small>
            </div>
        </div>
    `;

    modal.show();
}

/**
 * Changer le statut
 */
async function handleStatusChange(id, newStatus) {
    const resa = reservationsData.find(r => r.id === id);
    if (!resa) return;

    const statusLabels = {
        'confirmee': 'confirmer',
        'annulee': 'annuler'
    };

    if (!confirm(`Êtes-vous sûr de vouloir ${statusLabels[newStatus]} cette réservation ?`)) {
        return;
    }

    showLoading();

    try {
        await updateReservation(id, { statut: newStatus });
        showSuccess(`Réservation ${statusLabels[newStatus]}e avec succès`);
        await loadReservations();
    } catch (error) {
        console.error('Erreur:', error);
        showError(error.message || 'Erreur lors de la mise à jour');
    } finally {
        hideLoading();
    }
}

/**
 * Supprimer une réservation
 */
async function handleDelete(id) {
    const resa = reservationsData.find(r => r.id === id);
    if (!resa) return;

    if (!confirm(`Êtes-vous sûr de vouloir supprimer définitivement cette réservation ?\n\nClient: ${resa.nom_client}\nID: #${resa.id}`)) {
        return;
    }

    showLoading();

    try {
        await deleteReservation(id);
        showSuccess('Réservation supprimée avec succès');
        await loadReservations();
    } catch (error) {
        console.error('Erreur:', error);
        showError(error.message || 'Erreur lors de la suppression');
    } finally {
        hideLoading();
    }
}

/**
 * Utilitaires
 */
function renderLoadingState() {
    return `
        <div class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Chargement...</span>
            </div>
        </div>
    `;
}

function renderStatusBadge(statut) {
    const statusMap = {
        'en_attente': { label: 'En attente', class: 'warning', icon: 'clock-history' },
        'confirmee': { label: 'Confirmée', class: 'success', icon: 'check-circle' },
        'annulee': { label: 'Annulée', class: 'danger', icon: 'x-circle' }
    };
    const status = statusMap[statut] || { label: statut, class: 'secondary', icon: 'question-circle' };
    return `<span class="badge bg-${status.class}"><i class="bi bi-${status.icon} me-1"></i>${status.label}</span>`;
}

function formatDate(dateString) {
    if (!dateString) return '-';
    const date = new Date(dateString);
    return date.toLocaleDateString('fr-FR', { day: '2-digit', month: '2-digit', year: 'numeric' });
}

function formatDateTime(dateString) {
    if (!dateString) return '-';
    const date = new Date(dateString);
    return date.toLocaleString('fr-FR', { 
        day: '2-digit', 
        month: '2-digit', 
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

function escapeHtml(text) {
    if (!text) return '';
    const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
    return String(text).replace(/[&<>"']/g, m => map[m]);
}
