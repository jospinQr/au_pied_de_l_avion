/**
 * HTTP Client - Wrapper Fetch API réutilisable
 * Gère les requêtes HTTP avec baseURL, headers, timeout, erreurs
 */

class HttpClient {
    constructor(config = {}) {
        this.baseURL = config.baseURL || window.__CONFIG__?.API_BASE_URL || '';
        this.timeout = config.timeout || window.__CONFIG__?.API_TIMEOUT || 30000;
        this.headers = config.headers || {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        };
    }

    /**
     * Créer un timeout pour la requête fetch
     */
    createTimeout(ms) {
        return new Promise((_, reject) => {
            setTimeout(() => reject(new Error('Délai d\'attente dépassé')), ms);
        });
    }

    /**
     * Construire l'URL complète avec les paramètres de requête
     */
    buildURL(endpoint, params = {}) {
        const url = new URL(endpoint, this.baseURL);
        
        Object.keys(params).forEach(key => {
            if (params[key] !== null && params[key] !== undefined && params[key] !== '') {
                url.searchParams.append(key, params[key]);
            }
        });
        
        return url.toString();
    }

    /**
     * Gérer les erreurs HTTP
     */
    async handleResponse(response) {
        const contentType = response.headers.get('content-type');
        const isJson = contentType && contentType.includes('application/json');

        if (!response.ok) {
            let errorData;
            
            try {
                errorData = isJson ? await response.json() : await response.text();
            } catch (e) {
                errorData = { message: 'Erreur lors de la lecture de la réponse' };
            }

            const error = new Error(errorData.message || `Erreur HTTP ${response.status}`);
            error.status = response.status;
            error.data = errorData;
            
            throw error;
        }

        // Si la réponse est vide (204 No Content)
        if (response.status === 204) {
            return null;
        }

        try {
            return isJson ? await response.json() : await response.text();
        } catch (e) {
            throw new Error('Erreur lors du parsing de la réponse JSON');
        }
    }

    /**
     * Requête HTTP générique
     */
    async request(endpoint, options = {}) {
        const { 
            method = 'GET', 
            body = null, 
            params = {},
            headers = {},
            skipAuth = false 
        } = options;

        const url = this.buildURL(endpoint, params);
        
        // Construction des headers
        const requestHeaders = { ...this.headers, ...headers };
        
        // Ajouter le token d'authentification si disponible
        if (!skipAuth) {
            const token = localStorage.getItem('auth_token');
            if (token) {
                requestHeaders['Authorization'] = `Bearer ${token}`;
            }
        }

        // Configuration de la requête
        const requestConfig = {
            method,
            headers: requestHeaders,
            mode: 'cors',
            credentials: 'omit'
        };

        // Ajouter le body pour les méthodes POST, PUT, PATCH
        if (body && ['POST', 'PUT', 'PATCH'].includes(method)) {
            requestConfig.body = JSON.stringify(body);
        }

        try {
            // Lancer la requête avec timeout
            const fetchPromise = fetch(url, requestConfig);
            const timeoutPromise = this.createTimeout(this.timeout);
            
            const response = await Promise.race([fetchPromise, timeoutPromise]);
            
            return await this.handleResponse(response);
            
        } catch (error) {
            // Log en mode debug
            if (window.__CONFIG__?.DEBUG) {
                console.error('Erreur HTTP:', {
                    endpoint,
                    method,
                    error: error.message,
                    status: error.status,
                    data: error.data
                });
            }

            // Relancer l'erreur pour qu'elle soit gérée par l'appelant
            throw error;
        }
    }

    /**
     * Méthode GET
     */
    async get(endpoint, params = {}, options = {}) {
        return this.request(endpoint, { method: 'GET', params, ...options });
    }

    /**
     * Méthode POST
     */
    async post(endpoint, body = null, options = {}) {
        return this.request(endpoint, { method: 'POST', body, ...options });
    }

    /**
     * Méthode PUT
     */
    async put(endpoint, body = null, options = {}) {
        return this.request(endpoint, { method: 'PUT', body, ...options });
    }

    /**
     * Méthode PATCH
     */
    async patch(endpoint, body = null, options = {}) {
        return this.request(endpoint, { method: 'PATCH', body, ...options });
    }

    /**
     * Méthode DELETE
     */
    async delete(endpoint, options = {}) {
        return this.request(endpoint, { method: 'DELETE', ...options });
    }
}

// Instance par défaut exportée
const httpClient = new HttpClient();

export default httpClient;
export { HttpClient };
