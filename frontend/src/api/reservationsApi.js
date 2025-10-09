/**
 * API Service pour les Réservations
 * CRUD complet pour la gestion des réservations
 */

import httpClient from './httpClient.js';

const ENDPOINT = 'api/reservations/';  // ⚠️ IMPORTANT: Le slash final évite une redirection 301

/**
 * Récupérer toutes les réservations avec filtres optionnels
 */
export async function getReservations(filters = {}) {
    try {
        const response = await httpClient.get(ENDPOINT, filters);
        return response.data || response;
    } catch (error) {
        throw new Error(error.message || 'Erreur lors de la récupération des réservations');
    }
}

/**
 * Récupérer une réservation par ID
 */
export async function getReservation(id) {
    try {
        const response = await httpClient.get(`${ENDPOINT}/${id}`);
        return response.data || response;
    } catch (error) {
        if (error.status === 404) {
            throw new Error('Réservation non trouvée');
        }
        throw new Error(error.message || 'Erreur lors de la récupération de la réservation');
    }
}

/**
 * Créer une nouvelle réservation
 */
export async function createReservation(data) {
    try {
        const response = await httpClient.post(ENDPOINT, data);
        return response.data || response;
    } catch (error) {
        if (error.status === 422 || error.status === 400) {
            const validationErrors = error.data?.errors || {};
            throw {
                message: 'Erreur de validation',
                errors: validationErrors
            };
        }
        if (error.status === 409) {
            throw new Error('Conflit de réservation : la ressource n\'est pas disponible pour cette période');
        }
        throw new Error(error.message || 'Erreur lors de la création de la réservation');
    }
}

/**
 * Mettre à jour une réservation
 */
export async function updateReservation(id, data) {
    try {
        // Utilise query string pour éviter les problèmes de routing
        const response = await httpClient.put(`${ENDPOINT}?id=${id}`, data);
        return response.data || response;
    } catch (error) {
        if (error.status === 422 || error.status === 400) {
            const validationErrors = error.data?.errors || {};
            throw {
                message: 'Erreur de validation',
                errors: validationErrors
            };
        }
        if (error.status === 404) {
            throw new Error('Réservation non trouvée');
        }
        throw new Error(error.message || 'Erreur lors de la mise à jour de la réservation');
    }
}

/**
 * Supprimer une réservation
 */
export async function deleteReservation(id) {
    try {
        // Utilise query string pour éviter les problèmes de routing
        await httpClient.delete(`${ENDPOINT}?id=${id}`);
        return { success: true };
    } catch (error) {
        if (error.status === 404) {
            throw new Error('Réservation non trouvée');
        }
        throw new Error(error.message || 'Erreur lors de la suppression de la réservation');
    }
}

/**
 * Confirmer une réservation avec un token
 */
export async function confirmReservation(token) {
    try {
        const response = await httpClient.post(`${ENDPOINT}/confirm/${token}`, null, { skipAuth: true });
        return response.data || response;
    } catch (error) {
        throw new Error(error.message || 'Erreur lors de la confirmation de la réservation');
    }
}

/**
 * Obtenir les statistiques des réservations
 */
export async function getReservationsStats() {
    try {
        const response = await httpClient.get(`${ENDPOINT}/stats`);
        return response.data || response;
    } catch (error) {
        throw new Error(error.message || 'Erreur lors de la récupération des statistiques');
    }
}
