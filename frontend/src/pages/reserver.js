/**
 * Page de Réservation - Formulaire de réservation en ligne
 */

import { getChambres } from '../api/chambresApi.js';
import { getSalles } from '../api/sallesApi.js';
import { createReservation } from '../api/reservationsApi.js';
import { showSuccess, showError, showValidationErrors } from '../components/toast.js';
import { showLoading, hideLoading } from '../components/spinner.js';

/**
 * Rendre la page de réservation
 */
export async function renderReserver() {
    const container = document.getElementById('app-content');
    
    // Récupérer les paramètres de l'URL
    const params = new URLSearchParams(window.location.hash.split('?')[1] || '');
    const chambreId = params.get('chambre');
    const salleId = params.get('salle');
    const dateDebut = params.get('date_debut');
    const dateFin = params.get('date_fin');
    const personnes = params.get('personnes');

    container.innerHTML = `
        <!-- Page Header -->
        <section class="page-header bg-primary-custom text-white py-5">
            <div class="container">
                <h1 class="display-4 mb-3">Réservation en Ligne</h1>
                <p class="lead">Réservez votre chambre ou salle en quelques clics</p>
            </div>
        </section>

        <!-- Booking Form -->
        <section class="section">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 mx-auto">
                        <div class="card shadow-custom border-0">
                            <div class="card-body p-4">
                                <form id="reservation-form" novalidate>
                                    <!-- Type de réservation -->
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">Type de réservation <span class="text-danger">*</span></label>
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <input type="radio" class="btn-check" name="type" id="type-chambre" value="chambre" ${!salleId ? 'checked' : ''}>
                                                <label class="btn btn-outline-primary w-100 py-3" for="type-chambre">
                                                    <i class="bi bi-door-open fs-3 d-block mb-2"></i>
                                                    Chambre
                                                </label>
                                            </div>
                                            <div class="col-md-6">
                                                <input type="radio" class="btn-check" name="type" id="type-salle" value="salle" ${salleId ? 'checked' : ''}>
                                                <label class="btn btn-outline-primary w-100 py-3" for="type-salle">
                                                    <i class="bi bi-building fs-3 d-block mb-2"></i>
                                                    Salle de réunion
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Sélection Chambre -->
                                    <div id="chambre-select-group" class="mb-3">
                                        <label for="chambre_id" class="form-label fw-bold">Sélectionner une chambre <span class="text-danger">*</span></label>
                                        <select class="form-select" id="chambre_id" name="chambre_id">
                                            <option value="">Chargement...</option>
                                        </select>
                                        <div class="invalid-feedback">Veuillez sélectionner une chambre</div>
                                    </div>

                                    <!-- Sélection Salle -->
                                    <div id="salle-select-group" class="mb-3 d-none">
                                        <label for="salle_id" class="form-label fw-bold">Sélectionner une salle <span class="text-danger">*</span></label>
                                        <select class="form-select" id="salle_id" name="salle_id">
                                            <option value="">Chargement...</option>
                                        </select>
                                        <div class="invalid-feedback">Veuillez sélectionner une salle</div>
                                    </div>

                                    <hr class="my-4">

                                    <!-- Dates -->
                                    <div class="row g-3 mb-3">
                                        <div class="col-md-6">
                                            <label for="date_debut" class="form-label fw-bold">Date et heure d'arrivée <span class="text-danger">*</span></label>
                                            <input type="datetime-local" class="form-control" id="date_debut" name="date_debut" 
                                                   value="${dateDebut || ''}" required>
                                            <div class="invalid-feedback">Veuillez entrer une date d'arrivée</div>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="date_fin" class="form-label fw-bold">Date et heure de départ <span class="text-danger">*</span></label>
                                            <input type="datetime-local" class="form-control" id="date_fin" name="date_fin" 
                                                   value="${dateFin || ''}" required>
                                            <div class="invalid-feedback">Veuillez entrer une date de départ</div>
                                        </div>
                                    </div>

                                    <!-- Nombre de personnes -->
                                    <div class="mb-3">
                                        <label for="nombre_personnes" class="form-label fw-bold">Nombre de personnes <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control" id="nombre_personnes" name="nombre_personnes" 
                                               min="1" max="50" value="${personnes || '2'}" required>
                                        <div class="invalid-feedback">Veuillez entrer un nombre de personnes valide</div>
                                    </div>

                                    <hr class="my-4">

                                    <!-- Informations client -->
                                    <h5 class="mb-3">Vos informations</h5>
                                    
                                    <div class="mb-3">
                                        <label for="nom_client" class="form-label fw-bold">Nom complet <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="nom_client" name="nom_client" 
                                               placeholder="Jean Dupont" required>
                                        <div class="invalid-feedback">Veuillez entrer votre nom</div>
                                    </div>

                                    <div class="row g-3 mb-3">
                                        <div class="col-md-6">
                                            <label for="email_client" class="form-label fw-bold">Email <span class="text-danger">*</span></label>
                                            <input type="email" class="form-control" id="email_client" name="email_client" 
                                                   placeholder="jean.dupont@exemple.fr" required>
                                            <div class="invalid-feedback">Veuillez entrer un email valide</div>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="telephone_client" class="form-label fw-bold">Téléphone</label>
                                            <input type="tel" class="form-control" id="telephone_client" name="telephone_client" 
                                                   placeholder="0612345678">
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="commentaire" class="form-label fw-bold">Demandes spéciales (optionnel)</label>
                                        <textarea class="form-control" id="commentaire" name="commentaire" rows="3" 
                                                  placeholder="Informations supplémentaires, demandes particulières..."></textarea>
                                    </div>

                                    <div id="price-estimate" class="alert alert-info mb-3 d-none">
                                        <h6 class="alert-heading">Estimation du prix</h6>
                                        <p class="mb-0 fs-4" id="estimated-price">--</p>
                                    </div>

                                    <div class="form-check mb-4">
                                        <input class="form-check-input" type="checkbox" id="accept-terms" required>
                                        <label class="form-check-label" for="accept-terms">
                                            J'accepte les <a href="#" class="text-primary">conditions générales</a> et la 
                                            <a href="#" class="text-primary">politique de confidentialité</a> <span class="text-danger">*</span>
                                        </label>
                                        <div class="invalid-feedback">Vous devez accepter les conditions</div>
                                    </div>

                                    <div class="d-grid gap-2">
                                        <button type="submit" class="btn btn-primary btn-lg">
                                            <i class="bi bi-check-circle me-2"></i>Confirmer la réservation
                                        </button>
                                        <a href="#/" class="btn btn-outline-secondary" data-link>Annuler</a>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="alert alert-light mt-4">
                            <h6><i class="bi bi-info-circle me-2"></i>Informations importantes</h6>
                            <ul class="mb-0 small">
                                <li>Votre réservation sera confirmée après traitement de votre demande</li>
                                <li>Vous recevrez un email de confirmation avec tous les détails</li>
                                <li>Annulation gratuite jusqu'à 48h avant l'arrivée</li>
                                <li>Pour toute question, contactez-nous au +243 81 234 5678</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    `;

    // Charger les données
    await loadOptions(chambreId, salleId);

    // Événements
    setupEventListeners();
}

/**
 * Charger les options de chambres et salles
 */
async function loadOptions(selectedChambreId, selectedSalleId) {
    try {
        const [chambres, salles] = await Promise.all([
            getChambres({ statut: 'disponible' }).catch(() => []),
            getSalles({ statut: 'disponible' }).catch(() => [])
        ]);

        // Remplir les select
        const chambreSelect = document.getElementById('chambre_id');
        const salleSelect = document.getElementById('salle_id');

        if (chambreSelect) {
            chambreSelect.innerHTML = `
                <option value="">-- Sélectionner une chambre --</option>
                ${chambres.map(c => `
                    <option value="${c.id}" data-prix="${c.prix_nuit}" ${c.id == selectedChambreId ? 'selected' : ''}>
                        ${escapeHtml(c.nom)} - ${formatPrice(c.prix_nuit)}/nuit (${c.capacite} pers.)
                    </option>
                `).join('')}
            `;
        }

        if (salleSelect) {
            salleSelect.innerHTML = `
                <option value="">-- Sélectionner une salle --</option>
                ${salles.map(s => `
                    <option value="${s.id}" data-prix="${s.prix_heure}">
                        ${escapeHtml(s.nom)} - ${formatPrice(s.prix_heure)}/heure (${s.capacite} pers.)
                    </option>
                `).join('')}
            `;
        }

    } catch (error) {
        console.error('Erreur lors du chargement des options:', error);
        showError('Erreur lors du chargement des options');
    }
}

/**
 * Configurer les événements
 */
function setupEventListeners() {
    // Basculer entre chambre et salle
    document.querySelectorAll('input[name="type"]').forEach(radio => {
        radio.addEventListener('change', (e) => {
            const isChambre = e.target.value === 'chambre';
            document.getElementById('chambre-select-group').classList.toggle('d-none', !isChambre);
            document.getElementById('salle-select-group').classList.toggle('d-none', isChambre);
            updatePriceEstimate();
        });
    });

    // Calculer le prix estimé
    ['date_debut', 'date_fin', 'chambre_id', 'salle_id'].forEach(id => {
        document.getElementById(id)?.addEventListener('change', updatePriceEstimate);
    });

    // Soumettre le formulaire
    document.getElementById('reservation-form')?.addEventListener('submit', handleSubmit);
}

/**
 * Mettre à jour l'estimation du prix
 */
function updatePriceEstimate() {
    const type = document.querySelector('input[name="type"]:checked')?.value;
    const dateDebut = document.getElementById('date_debut')?.value;
    const dateFin = document.getElementById('date_fin')?.value;
    const priceEstimate = document.getElementById('price-estimate');
    const estimatedPrice = document.getElementById('estimated-price');

    if (!type || !dateDebut || !dateFin) {
        priceEstimate?.classList.add('d-none');
        return;
    }

    const select = type === 'chambre' ? document.getElementById('chambre_id') : document.getElementById('salle_id');
    const selectedOption = select?.options[select.selectedIndex];
    const prix = parseFloat(selectedOption?.dataset.prix || 0);

    if (!prix) {
        priceEstimate?.classList.add('d-none');
        return;
    }

    const debut = new Date(dateDebut);
    const fin = new Date(dateFin);
    const diffTime = Math.abs(fin - debut);
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

    const total = prix * (type === 'chambre' ? diffDays : Math.ceil(diffTime / (1000 * 60 * 60)));

    if (estimatedPrice) {
        estimatedPrice.textContent = formatPrice(total);
        priceEstimate?.classList.remove('d-none');
    }
}

/**
 * Gérer la soumission du formulaire
 */
async function handleSubmit(e) {
    e.preventDefault();

    const form = e.target;
    if (!form.checkValidity()) {
        form.classList.add('was-validated');
        return;
    }

    const formData = new FormData(form);
    const type = formData.get('type');
    
    // Convertir les dates datetime-local vers le format MySQL (Y-m-d H:i:s)
    const convertDateTimeLocal = (datetimeLocal) => {
        if (!datetimeLocal) return null;
        // datetime-local format: "2025-10-09T14:30"
        // MySQL format: "2025-10-09 14:30:00"
        return datetimeLocal.replace('T', ' ') + ':00';
    };
    
    const data = {
        type: type,
        chambre_id: type === 'chambre' ? parseInt(formData.get('chambre_id')) || null : null,
        salle_id: type === 'salle' ? parseInt(formData.get('salle_id')) || null : null,
        date_debut: convertDateTimeLocal(formData.get('date_debut')),
        date_fin: convertDateTimeLocal(formData.get('date_fin')),
        nombre_personnes: parseInt(formData.get('nombre_personnes')),
        nom_client: formData.get('nom_client'),
        email_client: formData.get('email_client'),
        telephone: formData.get('telephone_client'),  // Backend attend 'telephone'
        commentaires: formData.get('commentaire'),     // Backend attend 'commentaires'
        prix_total: getPriceFromEstimate(),            // Backend attend 'prix_total'
        statut: 'en_attente'
    };

    try {
        showLoading();
        await createReservation(data);
        hideLoading();
        
        // Afficher un message de succès
        showSuccess('Réservation effectuée avec succès ! Vous allez recevoir un email de confirmation.');
        
        // Rediriger vers la page d'accueil après 2 secondes
        setTimeout(() => {
            window.location.hash = '#/';
        }, 2000);

    } catch (error) {
        hideLoading();
        if (error.errors) {
            showValidationErrors(error.errors);
        } else {
            showError(error.message || 'Erreur lors de la réservation');
        }
    }
}

/**
 * Récupérer le prix depuis l'estimation
 */
function getPriceFromEstimate() {
    const estimatedPrice = document.getElementById('estimated-price')?.textContent;
    if (!estimatedPrice || estimatedPrice === '--') return 0;
    return parseFloat(estimatedPrice.replace(/[^0-9,]/g, '').replace(',', '.'));
}

/**
 * Formater un prix
 */
function formatPrice(price) {
    if (!price) return '0 $';
    return new Intl.NumberFormat('en-US', { 
        style: 'currency', 
        currency: 'USD', 
        maximumFractionDigits: 0 
    }).format(price);
}

/**
 * Échapper les caractères HTML
 */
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

export default renderReserver;
