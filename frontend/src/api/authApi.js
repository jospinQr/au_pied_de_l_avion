/**
 * API Client pour l'Authentification
 */
import httpClient from './httpClient.js';

const authApi = {
    /**
     * Connexion de l'utilisateur
     * @param {Object} credentials - { username, password }
     * @returns {Promise<Object>} Utilisateur connecté
     */
    async login(credentials) {
        const response = await httpClient.post('api/auth/login.php', credentials);
        if (response.data && response.data.user) {
            // Stocker les informations de l'utilisateur dans localStorage
            localStorage.setItem('user', JSON.stringify(response.data.user));
        }
        return response.data;
    },

    /**
     * Déconnexion de l'utilisateur
     * @returns {Promise<Object>}
     */
    async logout() {
        const response = await httpClient.post('api/auth/logout.php');
        localStorage.removeItem('user');
        return response;
    },

    /**
     * Récupérer les informations de l'utilisateur connecté
     * @returns {Promise<Object>}
     */
    async me() {
        try {
            const response = await httpClient.get('api/auth/me.php');
            if (response.data && response.data.user) {
                localStorage.setItem('user', JSON.stringify(response.data.user));
            } else {
                localStorage.removeItem('user');
            }
            return response.data;
        } catch (error) {
            localStorage.removeItem('user');
            throw error;
        }
    },

    /**
     * Vérifier si l'utilisateur est connecté (depuis localStorage)
     * @returns {boolean}
     */
    isAuthenticated() {
        const user = localStorage.getItem('user');
        return user !== null && user !== 'null';
    },

    /**
     * Récupérer l'utilisateur depuis localStorage
     * @returns {Object|null}
     */
    getUser() {
        const user = localStorage.getItem('user');
        if (!user || user === 'null') return null;
        try {
            return JSON.parse(user);
        } catch {
            return null;
        }
    },

    /**
     * Vérifier si l'utilisateur est admin
     * @returns {boolean}
     */
    isAdmin() {
        const user = this.getUser();
        return user && (user.role === 'admin' || user.role === 'super_admin');
    }
};

export default authApi;
