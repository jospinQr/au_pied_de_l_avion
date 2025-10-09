/**
 * API Service pour les Salles
 * CRUD complet pour la gestion des salles de réunion
 */

import httpClient from './httpClient.js';

const ENDPOINT = 'api/salles/';  // ⚠️ IMPORTANT: Le slash final évite une redirection 301

/**
 * Récupérer toutes les salles avec filtres optionnels
 */
export async function getSalles(filters = {}) {
    try {
        const response = await httpClient.get(ENDPOINT, filters);
        return response.data || response;
    } catch (error) {
        throw new Error(error.message || 'Erreur lors de la récupération des salles');
    }
}

/**
 * Récupérer une salle par ID
 */
export async function getSalle(id) {
    try {
        const response = await httpClient.get(`${ENDPOINT}/${id}`);
        return response.data || response;
    } catch (error) {
        if (error.status === 404) {
            throw new Error('Salle non trouvée');
        }
        throw new Error(error.message || 'Erreur lors de la récupération de la salle');
    }
}

/**
 * Récupérer les salles disponibles pour une période
 */
export async function getSallesDisponibles(dateDebut, dateFin, filters = {}) {
    try {
        const params = {
            date_debut: dateDebut,
            date_fin: dateFin,
            ...filters
        };
        const response = await httpClient.get(`${ENDPOINT}/available`, params);
        return response.data || response;
    } catch (error) {
        throw new Error(error.message || 'Erreur lors de la vérification de disponibilité');
    }
}

/**
 * Créer une nouvelle salle
 */
export async function createSalle(data) {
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
        throw new Error(error.message || 'Erreur lors de la création de la salle');
    }
}

/**
 * Mettre à jour une salle
 */
export async function updateSalle(id, data) {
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
            throw new Error('Salle non trouvée');
        }
        throw new Error(error.message || 'Erreur lors de la mise à jour de la salle');
    }
}

/**
 * Supprimer une salle
 */
export async function deleteSalle(id) {
    try {
        // Utilise query string pour éviter les problèmes de routing
        await httpClient.delete(`${ENDPOINT}?id=${id}`);
        return { success: true };
    } catch (error) {
        if (error.status === 404) {
            throw new Error('Salle non trouvée');
        }
        throw new Error(error.message || 'Erreur lors de la suppression de la salle');
    }
}
