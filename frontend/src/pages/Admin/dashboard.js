/**
 * Dashboard Admin
 */
import authService from '../../services/authService.js';
import { showError, showSuccess } from '../../components/toast.js';
import { showLoading, hideLoading } from '../../components/spinner.js';
import httpClient from '../../api/httpClient.js';

export default async function renderAdminDashboard() {
    // Vérifier les permissions
    try {
        authService.requireAdmin();
    } catch (error) {
        return;
    }

    showLoading();

    const container = document.getElementById('app-content');
    
    try {
        // Charger les statistiques
        const stats = await loadStats();
        
        container.innerHTML = `
            ${renderAdminHeader()}
            
            <section class="admin-dashboard py-4" style="background-color: #f8f9fa; min-height: calc(100vh - 200px);">
                <div class="container-fluid">
                    <!-- Statistiques principales -->
                    <div class="row g-4 mb-4">
                        ${renderStatCard('Chambres', stats.chambres || 0, 'bi-door-closed', 'primary', '/admin/chambres')}
                        ${renderStatCard('Réservations', stats.reservations || 0, 'bi-calendar-check', 'success', '/admin/reservations')}
                        ${renderStatCard('En attente', stats.reservations_en_attente || 0, 'bi-clock-history', 'warning', '/admin/reservations?filter=en_attente')}
                        ${renderStatCard('Aujourd\'hui', stats.reservations_aujourdhui || 0, 'bi-calendar-event', 'info', '/admin/reservations?filter=today')}
                    </div>

                    <!-- Actions rapides -->
                    <div class="row g-4 mb-4">
                        <div class="col-lg-8">
                            <div class="card shadow-sm border-0 h-100">
                                <div class="card-header bg-white border-0 py-3">
                                    <h5 class="mb-0">
                                        <i class="bi bi-lightning-charge text-warning me-2"></i>
                                        Actions Rapides
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <a href="#/admin/chambres" class="action-card" data-link>
                                                <div class="d-flex align-items-center p-3 border rounded hover-shadow">
                                                    <div class="icon-circle bg-primary bg-opacity-10 text-primary me-3">
                                                        <i class="bi bi-plus-circle fs-4"></i>
                                                    </div>
                                                    <div>
                                                        <h6 class="mb-0">Ajouter une chambre</h6>
                                                        <small class="text-muted">Créer une nouvelle chambre</small>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-md-6">
                                            <a href="#/admin/reservations" class="action-card" data-link>
                                                <div class="d-flex align-items-center p-3 border rounded hover-shadow">
                                                    <div class="icon-circle bg-success bg-opacity-10 text-success me-3">
                                                        <i class="bi bi-list-check fs-4"></i>
                                                    </div>
                                                    <div>
                                                        <h6 class="mb-0">Gérer les réservations</h6>
                                                        <small class="text-muted">Voir toutes les réservations</small>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-md-6">
                                            <a href="#/chambres" class="action-card" data-link>
                                                <div class="d-flex align-items-center p-3 border rounded hover-shadow">
                                                    <div class="icon-circle bg-info bg-opacity-10 text-info me-3">
                                                        <i class="bi bi-eye fs-4"></i>
                                                    </div>
                                                    <div>
                                                        <h6 class="mb-0">Voir le site public</h6>
                                                        <small class="text-muted">Accéder au site web</small>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-md-6">
                                            <button class="action-card w-100 border-0 bg-transparent" onclick="window.location.reload()">
                                                <div class="d-flex align-items-center p-3 border rounded hover-shadow">
                                                    <div class="icon-circle bg-secondary bg-opacity-10 text-secondary me-3">
                                                        <i class="bi bi-arrow-clockwise fs-4"></i>
                                                    </div>
                                                    <div class="text-start">
                                                        <h6 class="mb-0">Actualiser</h6>
                                                        <small class="text-muted">Recharger les données</small>
                                                    </div>
                                                </div>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Informations utilisateur -->
                        <div class="col-lg-4">
                            <div class="card shadow-sm border-0 h-100">
                                <div class="card-header bg-white border-0 py-3">
                                    <h5 class="mb-0">
                                        <i class="bi bi-person-circle me-2"></i>
                                        Mon Compte
                                    </h5>
                                </div>
                                <div class="card-body">
                                    ${renderUserInfo()}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Réservations récentes -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card shadow-sm border-0">
                                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0">
                                        <i class="bi bi-clock-history me-2"></i>
                                        Réservations Récentes
                                    </h5>
                                    <a href="#/admin/reservations" class="btn btn-sm btn-outline-primary" data-link>
                                        Voir tout <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                </div>
                                <div class="card-body">
                                    <div id="recent-reservations">
                                        ${renderRecentReservations(stats.recent_reservations || [])}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        `;

        hideLoading();

    } catch (error) {
        hideLoading();
        console.error('Erreur lors du chargement du dashboard:', error);
        container.innerHTML = `
            ${renderAdminHeader()}
            <div class="container py-5">
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    Erreur lors du chargement du tableau de bord
                </div>
            </div>
        `;
    }
}

/**
 * Charger les statistiques
 */
async function loadStats() {
    try {
        // Charger les chambres
        const chambresResponse = await httpClient.get('api/chambres/');
        const chambres = chambresResponse.data || chambresResponse || [];
        
        console.log('📊 Chambres chargées:', chambres.length);

        // Charger les réservations
        const reservationsResponse = await httpClient.get('api/reservations/');
        const reservations = reservationsResponse.data || reservationsResponse || [];
        
        console.log('📊 Réservations chargées:', reservations.length);

        // Calculer les statistiques
        const today = new Date().toISOString().split('T')[0];
        const reservations_en_attente = reservations.filter(r => r.statut === 'en_attente').length;
        const reservations_aujourdhui = reservations.filter(r => {
            const dateDebut = r.date_debut?.split(' ')[0];
            return dateDebut === today;
        }).length;

        // Réservations récentes (5 dernières)
        const recent_reservations = reservations
            .sort((a, b) => new Date(b.created_at || 0) - new Date(a.created_at || 0))
            .slice(0, 5);

        return {
            chambres: chambres.length,
            reservations: reservations.length,
            reservations_en_attente,
            reservations_aujourdhui,
            recent_reservations
        };
    } catch (error) {
        console.error('Erreur lors du chargement des statistiques:', error);
        return {};
    }
}

/**
 * Rendre l'en-tête admin
 */
function renderAdminHeader() {
    const user = authService.getUser();
    return `
        <div class="admin-header bg-primary text-white py-3 shadow-sm">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col">
                        <h4 class="mb-0">
                            <i class="bi bi-speedometer2 me-2"></i>
                            Tableau de Bord
                        </h4>
                    </div>
                    <div class="col-auto">
                        <div class="dropdown">
                            <button class="btn btn-light dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle me-2"></i>
                                ${user?.username || 'Admin'}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="#/admin/dashboard" data-link><i class="bi bi-speedometer2 me-2"></i>Tableau de bord</a></li>
                                <li><a class="dropdown-item" href="#/admin/chambres" data-link><i class="bi bi-door-closed me-2"></i>Chambres</a></li>
                                <li><a class="dropdown-item" href="#/admin/reservations" data-link><i class="bi bi-calendar-check me-2"></i>Réservations</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="#/" data-link><i class="bi bi-house me-2"></i>Site public</a></li>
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
 * Rendre une carte de statistique
 */
function renderStatCard(title, value, icon, color, link) {
    return `
        <div class="col-xl-3 col-md-6">
            <a href="#${link}" class="text-decoration-none" data-link>
                <div class="card shadow-sm border-0 stat-card hover-shadow">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-1 text-uppercase small">${title}</p>
                                <h3 class="mb-0 fw-bold">${value}</h3>
                            </div>
                            <div class="icon-circle bg-${color} bg-opacity-10 text-${color}">
                                <i class="bi ${icon} fs-2"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    `;
}

/**
 * Rendre les informations utilisateur
 */
function renderUserInfo() {
    const user = authService.getUser();
    return `
        <div class="text-center mb-3">
            <div class="icon-circle bg-primary bg-opacity-10 text-primary mx-auto mb-3" style="width: 80px; height: 80px;">
                <i class="bi bi-person-fill" style="font-size: 2.5rem;"></i>
            </div>
            <h6 class="mb-1">${user?.username || 'Administrateur'}</h6>
            <span class="badge bg-primary">${user?.role || 'admin'}</span>
        </div>
        <div class="list-group list-group-flush">
            <div class="list-group-item px-0 d-flex justify-content-between">
                <span class="text-muted">Statut</span>
                <span class="badge bg-success">En ligne</span>
            </div>
            <div class="list-group-item px-0">
                <button class="btn btn-outline-danger w-100" id="logout-btn-sidebar">
                    <i class="bi bi-box-arrow-right me-2"></i>
                    Se déconnecter
                </button>
            </div>
        </div>
    `;
}

/**
 * Rendre les réservations récentes
 */
function renderRecentReservations(reservations) {
    if (!reservations || reservations.length === 0) {
        return `
            <div class="text-center text-muted py-4">
                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                <p>Aucune réservation récente</p>
            </div>
        `;
    }

    return `
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Client</th>
                        <th>Type</th>
                        <th>Dates</th>
                        <th>Statut</th>
                        <th>Montant</th>
                    </tr>
                </thead>
                <tbody>
                    ${reservations.map(r => `
                        <tr>
                            <td><strong>#${r.id}</strong></td>
                            <td>
                                <div>
                                    <div class="fw-semibold">${escapeHtml(r.nom_client)}</div>
                                    <small class="text-muted">${escapeHtml(r.email_client)}</small>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-${r.type === 'chambre' ? 'primary' : 'info'}">
                                    <i class="bi bi-${r.type === 'chambre' ? 'door-closed' : 'building'} me-1"></i>
                                    ${r.type === 'chambre' ? 'Chambre' : 'Salle'}
                                </span>
                            </td>
                            <td>
                                <small>
                                    ${formatDate(r.date_debut)} <br>
                                    <i class="bi bi-arrow-right"></i> ${formatDate(r.date_fin)}
                                </small>
                            </td>
                            <td>${renderStatusBadge(r.statut)}</td>
                            <td><strong>${r.montant_total ? parseFloat(r.montant_total).toFixed(2) : '0.00'} $</strong></td>
                        </tr>
                    `).join('')}
                </tbody>
            </table>
        </div>
    `;
}

/**
 * Rendre le badge de statut
 */
function renderStatusBadge(statut) {
    const statusMap = {
        'en_attente': { label: 'En attente', class: 'warning', icon: 'clock-history' },
        'confirmee': { label: 'Confirmée', class: 'success', icon: 'check-circle' },
        'annulee': { label: 'Annulée', class: 'danger', icon: 'x-circle' }
    };

    const status = statusMap[statut] || { label: statut, class: 'secondary', icon: 'question-circle' };
    return `<span class="badge bg-${status.class}"><i class="bi bi-${status.icon} me-1"></i>${status.label}</span>`;
}

/**
 * Formater une date
 */
function formatDate(dateString) {
    if (!dateString) return '-';
    const date = new Date(dateString);
    return date.toLocaleDateString('fr-FR', { day: '2-digit', month: '2-digit', year: 'numeric' });
}

/**
 * Échapper HTML
 */
function escapeHtml(text) {
    if (!text) return '';
    const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
    return String(text).replace(/[&<>"']/g, m => map[m]);
}

// Initialiser les événements après le rendu
setTimeout(() => {
    // Boutons de déconnexion
    document.querySelectorAll('#logout-btn, #logout-btn-sidebar').forEach(btn => {
        btn?.addEventListener('click', async () => {
            try {
                await authService.logout();
                showSuccess('Déconnexion réussie');
                setTimeout(() => {
                    window.location.hash = '/admin/login';
                }, 500);
            } catch (error) {
                showError('Erreur lors de la déconnexion');
            }
        });
    });
}, 100);
