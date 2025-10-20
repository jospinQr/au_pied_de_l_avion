/**
 * Page de Connexion Admin
 */
import authService from '../../services/authService.js';
import { showSuccess, showError } from '../../components/toast.js';
import { showLoading, hideLoading } from '../../components/spinner.js';

export default async function renderAdminLogin() {
    // Si déjà connecté et admin, rediriger vers le dashboard
    if (authService.isAuthenticated() && authService.isAdmin()) {
        window.location.hash = '/admin/dashboard';
        return;
    }

    const container = document.getElementById('app-content');
    container.innerHTML = `
        <section class="admin-login py-5">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-5 col-md-7">
                        <div class="card shadow-lg border-0">
                            <div class="card-body p-5">
                                <!-- Logo & Titre -->
                                <div class="text-center mb-4">
                                    <img src="./assets/logo.png" alt="Logo" class="mb-3" style="width: 80px;">
                                    <h2 class="mb-2">Administration</h2>
                                    <p class="text-muted">Connectez-vous pour accéder au panneau d'administration</p>
                                </div>

                                <!-- Formulaire de connexion -->
                                <form id="login-form">
                                    <div class="mb-3">
                                        <label for="username" class="form-label">
                                            <i class="bi bi-person me-2"></i>Nom d'utilisateur
                                        </label>
                                        <input 
                                            type="text" 
                                            class="form-control form-control-lg" 
                                            id="username" 
                                            name="username"
                                            autocomplete="username"
                                            required
                                        >
                                        <div class="invalid-feedback"></div>
                                    </div>

                                    <div class="mb-4">
                                        <label for="password" class="form-label">
                                            <i class="bi bi-lock me-2"></i>Mot de passe
                                        </label>
                                        <div class="input-group">
                                            <input 
                                                type="password" 
                                                class="form-control form-control-lg" 
                                                id="password" 
                                                name="password"
                                                autocomplete="current-password"
                                                required
                                            >
                                            <button 
                                                class="btn btn-outline-secondary" 
                                                type="button" 
                                                id="toggle-password"
                                                title="Afficher/Masquer le mot de passe"
                                            >
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        </div>
                                        <div class="invalid-feedback"></div>
                                    </div>

                                    <div class="mb-4">
                                        <div class="form-check">
                                            <input 
                                                class="form-check-input" 
                                                type="checkbox" 
                                                id="remember-me"
                                                name="remember"
                                            >
                                            <label class="form-check-label" for="remember-me">
                                                Se souvenir de moi
                                            </label>
                                        </div>
                                    </div>

                                    <button type="submit" class="btn btn-primary btn-lg w-100 mb-3">
                                        <i class="bi bi-box-arrow-in-right me-2"></i>Se connecter
                                    </button>

                                    <div class="text-center">
                                        <a href="#/" class="text-decoration-none">
                                            <i class="bi bi-arrow-left me-2"></i>Retour au site
                                        </a>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Info de test -->
                        ${window.__CONFIG__?.DEBUG ? `
                            <div class="alert alert-info mt-3" role="alert">
                                <i class="bi bi-info-circle me-2"></i>
                                <strong>Mode développement:</strong> admin / admin123
                            </div>
                        ` : ''}
                    </div>
                </div>
            </div>
        </section>
    `;

    // Initialiser les événements
    initLoginEvents();
}

/**
 * Initialiser les événements de la page de connexion
 */
function initLoginEvents() {
    const form = document.getElementById('login-form');
    const togglePassword = document.getElementById('toggle-password');
    const passwordInput = document.getElementById('password');

    // Toggle password visibility
    togglePassword?.addEventListener('click', () => {
        const type = passwordInput.type === 'password' ? 'text' : 'password';
        passwordInput.type = type;
        const icon = togglePassword.querySelector('i');
        icon.classList.toggle('bi-eye');
        icon.classList.toggle('bi-eye-slash');
    });

    // Gérer la soumission du formulaire
    form?.addEventListener('submit', async (e) => {
        e.preventDefault();
        await handleLogin(form);
    });
}

/**
 * Gérer la connexion
 */
async function handleLogin(form) {
    const formData = new FormData(form);
    const username = formData.get('username');
    const password = formData.get('password');

    // Validation basique
    if (!username || !password) {
        showError('Veuillez remplir tous les champs');
        return;
    }

    // Réinitialiser les erreurs
    clearFormErrors(form);

    showLoading();

    try {
        const response = await authService.login(username, password);
        
        hideLoading();
        showSuccess('Connexion réussie ! Redirection...');

        // Rediriger vers le dashboard après un court délai
        setTimeout(() => {
            window.location.hash = '/admin/dashboard';
        }, 500);

    } catch (error) {
        hideLoading();
        console.error('Erreur de connexion:', error);

        if (error.status === 401) {
            showError('Identifiants invalides');
            highlightFieldError(form, 'username');
            highlightFieldError(form, 'password');
        } else if (error.status === 429) {
            showError('Trop de tentatives de connexion. Veuillez réessayer plus tard.');
        } else {
            showError('Erreur de connexion. Veuillez réessayer.');
        }
    }
}

/**
 * Effacer les erreurs du formulaire
 */
function clearFormErrors(form) {
    form.querySelectorAll('.is-invalid').forEach(el => {
        el.classList.remove('is-invalid');
    });
}

/**
 * Mettre en évidence un champ avec une erreur
 */
function highlightFieldError(form, fieldName, message = '') {
    const field = form.querySelector(`[name="${fieldName}"]`);
    if (field) {
        field.classList.add('is-invalid');
        const feedback = field.parentElement.querySelector('.invalid-feedback');
        if (feedback && message) {
            feedback.textContent = message;
        }
    }
}
