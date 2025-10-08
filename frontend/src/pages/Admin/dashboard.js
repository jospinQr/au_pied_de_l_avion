/**
 * Tableau de bord Admin - Au Pied de l'Avion
 * Vue d'ensemble des réservations, chambres et salles
 */

import { getReservations } from '../../api/reservationsApi.js';
import { getChambres } from '../../api/chambresApi.js';
import { getSalles } from '../../api/sallesApi.js';
import { showError, showSuccess } from '../../components/toast.js';

/**
 * Rendre le tableau de bord admin
 */
export async function renderAdminDashboard() {
    const container = document.getElementById('app-content');
    
    container.innerHTML = `
        <div class="admin-dashboard">
            <!-- Header Admin -->
            <div class="admin-header">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h1 class="admin-title">
                                <i class="bi bi-speedometer2 me-3"></i>
                                Tableau de bord Admin
                            </h1>
                            <p class="admin-subtitle">Gestion de l'hôtel Au Pied de l'Avion</p>
                        </div>
                        <div class="col-md-4 text-end">
                            <div class="admin-actions">
                                <button class="btn btn-primary me-2" onclick="refreshDashboard()">
                                    <i class="bi bi-arrow-clockwise me-1"></i>Actualiser
                                </button>
                                <a href="#/admin/chambres" class="btn btn-outline-primary" data-link>
                                    <i class="bi bi-plus-circle me-1"></i>Nouvelle chambre
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistiques -->
            <div class="container mt-4">
                <div class="row g-4" id="stats-cards">
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-icon bg-primary">
                                <i class="bi bi-calendar-check"></i>
                            </div>
                            <div class="stat-content">
                                <h3 class="stat-number" id="total-reservations">-</h3>
                                <p class="stat-label">Réservations totales</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-icon bg-success">
                                <i class="bi bi-door-open"></i>
                            </div>
                            <div class="stat-content">
                                <h3 class="stat-number" id="total-chambres">-</h3>
                                <p class="stat-label">Chambres disponibles</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-icon bg-warning">
                                <i class="bi bi-building"></i>
                            </div>
                            <div class="stat-content">
                                <h3 class="stat-number" id="total-salles">-</h3>
                                <p class="stat-label">Salles disponibles</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-icon bg-info">
                                <i class="bi bi-currency-euro"></i>
                            </div>
                            <div class="stat-content">
                                <h3 class="stat-number" id="revenue-today">-</h3>
                                <p class="stat-label">Revenus aujourd'hui</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Graphiques et tableaux -->
                <div class="row mt-5">
                    <!-- Réservations récentes -->
                    <div class="col-lg-8">
                        <div class="admin-card">
                            <div class="admin-card-header">
                                <h3 class="admin-card-title">
                                    <i class="bi bi-clock-history me-2"></i>
                                    Réservations récentes
                                </h3>
                                <a href="#/admin/reservations" class="btn btn-sm btn-outline-primary" data-link>
                                    Voir tout
                                </a>
                            </div>
                            <div class="admin-card-body">
                                <div id="recent-reservations">
                                    <div class="text-center py-4">
                                        <div class="spinner-border text-primary" role="status">
                                            <span class="visually-hidden">Chargement...</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Actions rapides -->
                    <div class="col-lg-4">
                        <div class="admin-card">
                            <div class="admin-card-header">
                                <h3 class="admin-card-title">
                                    <i class="bi bi-lightning me-2"></i>
                                    Actions rapides
                                </h3>
                            </div>
                            <div class="admin-card-body">
                                <div class="quick-actions">
                                    <a href="#/admin/chambres" class="quick-action-btn" data-link>
                                        <i class="bi bi-door-open"></i>
                                        <span>Gérer les chambres</span>
                                    </a>
                                    <a href="#/admin/salles" class="quick-action-btn" data-link>
                                        <i class="bi bi-building"></i>
                                        <span>Gérer les salles</span>
                                    </a>
                                    <a href="#/admin/reservations" class="quick-action-btn" data-link>
                                        <i class="bi bi-calendar-check"></i>
                                        <span>Voir les réservations</span>
                                    </a>
                                    <a href="#/admin/reports" class="quick-action-btn" data-link>
                                        <i class="bi bi-graph-up"></i>
                                        <span>Rapports</span>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Statut système -->
                        <div class="admin-card mt-4">
                            <div class="admin-card-header">
                                <h3 class="admin-card-title">
                                    <i class="bi bi-gear me-2"></i>
                                    Statut système
                                </h3>
                            </div>
                            <div class="admin-card-body">
                                <div class="system-status">
                                    <div class="status-item">
                                        <span class="status-label">Base de données</span>
                                        <span class="status-indicator bg-success" id="db-status">
                                            <i class="bi bi-check-circle"></i>
                                        </span>
                                    </div>
                                    <div class="status-item">
                                        <span class="status-label">API</span>
                                        <span class="status-indicator bg-success" id="api-status">
                                            <i class="bi bi-check-circle"></i>
                                        </span>
                                    </div>
                                    <div class="status-item">
                                        <span class="status-label">Stockage</span>
                                        <span class="status-indicator bg-success" id="storage-status">
                                            <i class="bi bi-check-circle"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;

    // Charger les données
    await loadDashboardData();
}

/**
 * Charger les données du tableau de bord
 */
async function loadDashboardData() {
    try {
        // Charger les réservations
        const reservations = await getReservations({ limit: 5 });
        const totalReservations = await getReservations();
        
        // Charger les chambres
        const chambres = await getChambres({ statut: 'disponible' });
        const totalChambres = await getChambres();
        
        // Charger les salles
        const salles = await getSalles({ statut: 'disponible' });
        const totalSalles = await getSalles();

        // Mettre à jour les statistiques
        updateStats({
            totalReservations: totalReservations.length,
            totalChambres: chambres.length,
            totalSalles: salles.length,
            revenueToday: calculateTodayRevenue(totalReservations)
        });

        // Afficher les réservations récentes
        displayRecentReservations(reservations);

    } catch (error) {
        console.error('Erreur lors du chargement des données:', error);
        showError('Erreur lors du chargement du tableau de bord');
    }
}

/**
 * Mettre à jour les statistiques
 */
function updateStats(stats) {
    document.getElementById('total-reservations').textContent = stats.totalReservations;
    document.getElementById('total-chambres').textContent = stats.totalChambres;
    document.getElementById('total-salles').textContent = stats.totalSalles;
    document.getElementById('revenue-today').textContent = `${stats.revenueToday} €`;
}

/**
 * Calculer les revenus d'aujourd'hui
 */
function calculateTodayRevenue(reservations) {
    const today = new Date().toISOString().split('T')[0];
    return reservations
        .filter(r => r.date_debut === today)
        .reduce((sum, r) => sum + (r.prix_total || 0), 0);
}

/**
 * Afficher les réservations récentes
 */
function displayRecentReservations(reservations) {
    const container = document.getElementById('recent-reservations');
    
    if (reservations.length === 0) {
        container.innerHTML = `
            <div class="text-center py-4">
                <i class="bi bi-calendar-x text-muted" style="font-size: 2rem;"></i>
                <p class="text-muted mt-2">Aucune réservation récente</p>
            </div>
        `;
        return;
    }

    container.innerHTML = reservations.map(reservation => `
        <div class="reservation-item">
            <div class="reservation-info">
                <div class="reservation-type">
                    <span class="badge ${reservation.type === 'chambre' ? 'bg-primary' : 'bg-warning'}">
                        ${reservation.type === 'chambre' ? 'Chambre' : 'Salle'}
                    </span>
                </div>
                <div class="reservation-details">
                    <h6 class="mb-1">${escapeHtml(reservation.nom_client || 'Client anonyme')}</h6>
                    <small class="text-muted">
                        ${formatDate(reservation.date_debut)} - ${formatDate(reservation.date_fin)}
                    </small>
                </div>
            </div>
            <div class="reservation-status">
                <span class="badge ${getStatusBadgeClass(reservation.statut)}">
                    ${getStatusLabel(reservation.statut)}
                </span>
                <div class="reservation-price">
                    ${formatPrice(reservation.prix_total)}
                </div>
            </div>
        </div>
    `).join('');
}

/**
 * Fonctions utilitaires
 */
function formatDate(dateString) {
    return new Date(dateString).toLocaleDateString('fr-FR');
}

function formatPrice(price) {
    if (!price) return '0 €';
    return new Intl.NumberFormat('fr-FR', { 
        style: 'currency', 
        currency: 'EUR',
        maximumFractionDigits: 0 
    }).format(price);
}

function getStatusBadgeClass(status) {
    const classes = {
        'confirme': 'bg-success',
        'en_attente': 'bg-warning',
        'annule': 'bg-danger',
        'termine': 'bg-secondary'
    };
    return classes[status] || 'bg-secondary';
}

function getStatusLabel(status) {
    const labels = {
        'confirme': 'Confirmé',
        'en_attente': 'En attente',
        'annule': 'Annulé',
        'termine': 'Terminé'
    };
    return labels[status] || status;
}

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

// Fonction globale pour actualiser le tableau de bord
window.refreshDashboard = loadDashboardData;

export default renderAdminDashboard;

