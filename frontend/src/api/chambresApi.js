/**
 * API Service pour les Chambres
 * CRUD complet pour la gestion des chambres
 */

import httpClient from './httpClient.js';

const ENDPOINT = 'api/chambres';

/**
 * Récupérer toutes les chambres avec filtres optionnels
 */
export async function getChambres(filters = {}) {
    try {
        const response = await httpClient.get(ENDPOINT, filters);
        return response.data || response;
    } catch (error) {
        throw new Error(error.message || 'Erreur lors de la récupération des chambres');
    }
}

/**
 * Récupérer une chambre par ID
 */
export async function getChambre(id) {
    try {
        const response = await httpClient.get(`${ENDPOINT}/${id}`);
        return response.data || response;
    } catch (error) {
        if (error.status === 404) {
            throw new Error('Chambre non trouvée');
        }
        throw new Error(error.message || 'Erreur lors de la récupération de la chambre');
    }
}

/**
 * Récupérer les chambres disponibles pour une période
 */
export async function getChambresDisponibles(dateDebut, dateFin, filters = {}) {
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
 * Créer une nouvelle chambre
 */
export async function createChambre(data) {
    try {
        const response = await httpClient.post(ENDPOINT, data);
        return response.data || response;
    } catch (error) {
        if (error.status === 422 || error.status === 400) {
            // Erreur de validation
            const validationErrors = error.data?.errors || {};
            throw {
                message: 'Erreur de validation',
                errors: validationErrors
            };
        }
        throw new Error(error.message || 'Erreur lors de la création de la chambre');
    }
}

/**
 * Mettre à jour une chambre
 */
export async function updateChambre(id, data) {
    try {
        const response = await httpClient.put(`${ENDPOINT}/${id}`, data);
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
            throw new Error('Chambre non trouvée');
        }
        throw new Error(error.message || 'Erreur lors de la mise à jour de la chambre');
    }
}

/**
 * Supprimer une chambre
 */
export async function deleteChambre(id) {
    try {
        await httpClient.delete(`${ENDPOINT}/${id}`);
        return { success: true };
    } catch (error) {
        if (error.status === 404) {
            throw new Error('Chambre non trouvée');
        }
        throw new Error(error.message || 'Erreur lors de la suppression de la chambre');
    }
}

/**
 * Obtenir les statistiques des chambres
 */
export async function getChambresStats() {
    try {
        const response = await httpClient.get(`${ENDPOINT}/stats`);
        return response.data || response;
    } catch (error) {
        throw new Error(error.message || 'Erreur lors de la récupération des statistiques');
    }
}
