/**
 * API Service pour les Chambres
 * CRUD complet pour la gestion des chambres
 */

import httpClient from './httpClient.js';

const ENDPOINT = 'api/chambres/';  // ⚠️ IMPORTANT: Le slash final évite une redirection 301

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
        console.log('📤 createChambre - Envoi des données:', data);
        const response = await httpClient.post(ENDPOINT, data);
        
        console.log('📥 createChambre - Réponse complète:', response);
        console.log('📥 createChambre - Type de response:', typeof response);
        console.log('📥 createChambre - response.data:', response.data);
        console.log('📥 createChambre - Type de response.data:', typeof response.data);
        console.log('📥 createChambre - Est un array:', Array.isArray(response.data));
        
        // Vérifier que response.data existe et contient un ID
        if (response && response.data && typeof response.data === 'object' && !Array.isArray(response.data)) {
            console.log('✅ Structure valide, retourne response.data');
            return response.data;
        }
        
        // Si response.data est invalide mais que response contient directement les données
        if (response && response.id) {
            console.log('⚠️ ID trouvé directement dans response');
            return response;
        }
        
        // Dernière tentative - retourner la réponse telle quelle
        console.warn('⚠️ Structure de réponse inattendue, retour de response tel quel');
        return response;
        
    } catch (error) {
        console.error('❌ Erreur dans createChambre:', error);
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
        // Utilise query string pour éviter les problèmes de routing avec PUT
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
        // Utilise query string pour éviter les problèmes de routing avec DELETE
        await httpClient.delete(`${ENDPOINT}?id=${id}`);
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
