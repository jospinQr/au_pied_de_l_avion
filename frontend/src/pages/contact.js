/**
 * Page Contact - Formulaire de contact et informations
 */

import { showSuccess, showError } from '../components/toast.js';

/**
 * Rendre la page de contact
 */
export async function renderContact() {
    const container = document.getElementById('app-content');
    
    container.innerHTML = `
        <!-- Page Header -->
        <section class="page-header bg-primary-custom text-white py-5">
            <div class="container">
                <h1 class="display-4 mb-3">Contactez-Nous</h1>
                <p class="lead">Une question ? Besoin d'informations ? Nous sommes là pour vous aider</p>
            </div>
        </section>

        <!-- Contact Section -->
        <section class="section">
            <div class="container">
                <div class="row g-4">
                    <!-- Formulaire de Contact -->
                    <div class="col-lg-7">
                        <div class="card shadow-custom border-0 h-100">
                            <div class="card-body p-4">
                                <h3 class="mb-4">Envoyez-nous un Message</h3>
                                <form id="contact-form" novalidate>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label for="contact-nom" class="form-label fw-bold">
                                                Nom <span class="text-danger">*</span>
                                            </label>
                                            <input type="text" class="form-control" id="contact-nom" 
                                                   placeholder="Votre nom" required>
                                            <div class="invalid-feedback">Veuillez entrer votre nom</div>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="contact-prenom" class="form-label fw-bold">
                                                Prénom <span class="text-danger">*</span>
                                            </label>
                                            <input type="text" class="form-control" id="contact-prenom" 
                                                   placeholder="Votre prénom" required>
                                            <div class="invalid-feedback">Veuillez entrer votre prénom</div>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="contact-email" class="form-label fw-bold">
                                                Email <span class="text-danger">*</span>
                                            </label>
                                            <input type="email" class="form-control" id="contact-email" 
                                                   placeholder="votre@email.fr" required>
                                            <div class="invalid-feedback">Veuillez entrer un email valide</div>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="contact-telephone" class="form-label fw-bold">
                                                Téléphone
                                            </label>
                                            <input type="tel" class="form-control" id="contact-telephone" 
                                                   placeholder="0612345678">
                                        </div>
                                        <div class="col-12">
                                            <label for="contact-sujet" class="form-label fw-bold">
                                                Sujet <span class="text-danger">*</span>
                                            </label>
                                            <select class="form-select" id="contact-sujet" required>
                                                <option value="">-- Sélectionner --</option>
                                                <option value="reservation">Réservation</option>
                                                <option value="information">Demande d'information</option>
                                                <option value="evenement">Organisation d'événement</option>
                                                <option value="reclamation">Réclamation</option>
                                                <option value="autre">Autre</option>
                                            </select>
                                            <div class="invalid-feedback">Veuillez sélectionner un sujet</div>
                                        </div>
                                        <div class="col-12">
                                            <label for="contact-message" class="form-label fw-bold">
                                                Message <span class="text-danger">*</span>
                                            </label>
                                            <textarea class="form-control" id="contact-message" rows="5" 
                                                      placeholder="Votre message..." required></textarea>
                                            <div class="invalid-feedback">Veuillez entrer votre message</div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" 
                                                       id="contact-consent" required>
                                                <label class="form-check-label" for="contact-consent">
                                                    J'accepte que mes données soient utilisées pour me recontacter 
                                                    <span class="text-danger">*</span>
                                                </label>
                                                <div class="invalid-feedback">Vous devez accepter ce consentement</div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <button type="submit" class="btn btn-primary btn-lg w-100">
                                                <i class="bi bi-send me-2"></i>Envoyer le Message
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Informations de Contact -->
                    <div class="col-lg-5">
                        <div class="contact-info-box">
                            <h3 class="mb-4">Nos Coordonnées</h3>
                            
                            <div class="contact-item">
                                <div class="contact-icon">
                                    <i class="bi bi-geo-alt"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Adresse</h6>
                                    <p class="mb-0 text-muted">
                                        Avenue de l'Aviation<br>
                                        Kinshasa, RDC (République Démocratique du Congo)
                                    </p>
                                </div>
                            </div>

                            <div class="contact-item">
                                <div class="contact-icon">
                                    <i class="bi bi-telephone"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Téléphone</h6>
                                    <p class="mb-0 text-muted">
                                        <a href="tel:+243812345678" class="text-decoration-none text-muted">
                                            +243 81 234 5678
                                        </a>
                                    </p>
                                </div>
                            </div>

                            <div class="contact-item">
                                <div class="contact-icon">
                                    <i class="bi bi-envelope"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Email</h6>
                                    <p class="mb-0 text-muted">
                                        <a href="mailto:contact@aupiedavion.cd" class="text-decoration-none text-muted">
                                            contact@aupiedavion.cd
                                        </a>
                                    </p>
                                </div>
                            </div>

                            <div class="contact-item">
                                <div class="contact-icon">
                                    <i class="bi bi-clock"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Horaires</h6>
                                    <p class="mb-0 text-muted">
                                        Réception : 24/7<br>
                                        Bureau : Lun-Ven 9h-18h
                                    </p>
                                </div>
                            </div>

                            <hr class="my-4">

                            <h6 class="mb-3">Suivez-nous</h6>
                            <div class="social-links">
                                <a href="#" class="text-primary-custom me-3" aria-label="Facebook">
                                    <i class="bi bi-facebook fs-3"></i>
                                </a>
                                <a href="#" class="text-primary-custom me-3" aria-label="Instagram">
                                    <i class="bi bi-instagram fs-3"></i>
                                </a>
                                <a href="#" class="text-primary-custom me-3" aria-label="Twitter">
                                    <i class="bi bi-twitter fs-3"></i>
                                </a>
                                <a href="#" class="text-primary-custom" aria-label="LinkedIn">
                                    <i class="bi bi-linkedin fs-3"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Map Section -->
        <section class="section-bg-cream py-5">
            <div class="container">
                <h3 class="text-center mb-4">Comment nous Trouver</h3>
                <div class="ratio ratio-21x9 rounded overflow-hidden shadow-custom">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2624.9914406081493!2d2.292292615674297!3d48.85837007928746!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47e66fec70fb1d8f%3A0x40b82c3688c9460!2sTour%20Eiffel!5e0!3m2!1sfr!2sfr!4v1234567890" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy" 
                            referrerpolicy="no-referrer-when-downgrade"
                            title="Carte de localisation de l'hôtel">
                    </iframe>
                </div>
                <div class="text-center mt-4">
                    <a href="https://www.google.com/maps" target="_blank" rel="noopener" class="btn btn-outline-primary">
                        <i class="bi bi-map me-2"></i>Ouvrir dans Google Maps
                    </a>
                </div>
            </div>
        </section>

        <!-- FAQ Section -->
        <section class="section">
            <div class="container">
                <h2 class="section-title">Questions Fréquentes</h2>
                <p class="section-subtitle">Trouvez rapidement les réponses à vos questions</p>
                
                <div class="row">
                    <div class="col-lg-8 mx-auto">
                        <div class="accordion" id="faqAccordion">
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                        Quels sont les horaires d'arrivée et de départ ?
                                    </button>
                                </h2>
                                <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        L'enregistrement se fait à partir de 14h et le départ avant 11h. 
                                        Des horaires flexibles peuvent être arrangés sur demande.
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                        Le petit-déjeuner est-il inclus ?
                                    </button>
                                </h2>
                                <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Le petit-déjeuner buffet est disponible moyennant un supplément de 15$ par personne. 
                                        Il est servi de 7h à 10h30 en semaine et jusqu'à 11h le week-end.
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                        Le parking est-il gratuit ?
                                    </button>
                                </h2>
                                <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Oui, le parking privé est gratuit pour tous nos clients. 
                                        Il est sécurisé et accessible 24/7.
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                        Acceptez-vous les animaux de compagnie ?
                                    </button>
                                </h2>
                                <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Les animaux de compagnie de petite taille sont acceptés moyennant un supplément 
                                        de 10$ par nuit. Merci de nous prévenir lors de votre réservation.
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                                        Quelle est votre politique d'annulation ?
                                    </button>
                                </h2>
                                <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Annulation gratuite jusqu'à 48h avant l'arrivée. Au-delà, la première nuit 
                                        sera facturée. En cas de non-présentation, la totalité du séjour sera débitée.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    `;

    // Gérer le formulaire de contact
    document.getElementById('contact-form')?.addEventListener('submit', handleContactSubmit);
}

/**
 * Gérer la soumission du formulaire de contact
 */
function handleContactSubmit(e) {
    e.preventDefault();

    const form = e.target;
    if (!form.checkValidity()) {
        form.classList.add('was-validated');
        return;
    }

    // Simuler l'envoi du message
    const nom = document.getElementById('contact-nom').value;
    const prenom = document.getElementById('contact-prenom').value;
    const email = document.getElementById('contact-email').value;
    const sujet = document.getElementById('contact-sujet').value;
    const message = document.getElementById('contact-message').value;

    // Dans un cas réel, vous enverriez ces données à votre backend
    console.log('Message envoyé:', { nom, prenom, email, sujet, message });

    // Afficher un message de succès
    showSuccess('Votre message a été envoyé avec succès ! Nous vous répondrons dans les plus brefs délais.');

    // Réinitialiser le formulaire
    form.reset();
    form.classList.remove('was-validated');
}

export default renderContact;
