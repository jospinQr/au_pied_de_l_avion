/**
 * Service d'Authentification
 * Gère la logique d'authentification et les permissions
 */
import authApi from '../api/authApi.js';

class AuthService {
    constructor() {
        this.user = null;
        this.initialized = false;
    }

    /**
     * Initialiser le service (vérifier l'authentification au démarrage)
     */
    async init() {
        if (this.initialized) return;
        
        try {
            const response = await authApi.me();
            this.user = response.user;
            this.initialized = true;
        } catch (error) {
            console.error('Erreur lors de l\'initialisation de l\'auth:', error);
            this.user = null;
            this.initialized = true;
        }
    }

    /**
     * Connexion
     */
    async login(username, password) {
        const response = await authApi.login({ username, password });
        this.user = response.user;
        return response;
    }

    /**
     * Déconnexion
     */
    async logout() {
        await authApi.logout();
        this.user = null;
    }

    /**
     * Vérifier si l'utilisateur est connecté
     */
    isAuthenticated() {
        return this.user !== null;
    }

    /**
     * Vérifier si l'utilisateur est admin
     */
    isAdmin() {
        return this.user && (this.user.role === 'admin' || this.user.role === 'super_admin');
    }

    /**
     * Récupérer l'utilisateur actuel
     */
    getUser() {
        return this.user;
    }

    /**
     * Exiger l'authentification (rediriger vers login si non connecté)
     */
    requireAuth() {
        if (!this.isAuthenticated()) {
            window.location.hash = '/admin/login';
            throw new Error('Authentification requise');
        }
    }

    /**
     * Exiger le rôle admin (rediriger si non admin)
     */
    requireAdmin() {
        if (!this.isAuthenticated()) {
            window.location.hash = '/admin/login';
            throw new Error('Authentification requise');
        }
        if (!this.isAdmin()) {
            window.location.hash = '/';
            throw new Error('Accès non autorisé');
        }
    }
}

// Instance singleton
const authService = new AuthService();

export default authService;
