/**
 * Page de Gestion des Chambres (Admin)
 */
import authService from '../../services/authService.js';
import { getChambres, createChambre, updateChambre, deleteChambre } from '../../api/chambresApi.js';
import { showSuccess, showError } from '../../components/toast.js';
import { showLoading, hideLoading } from '../../components/spinner.js';
import { ImageUploader } from '../../components/imageUploader.js';

let chambresData = [];
let editingChambre = null;
let imageUploader = null;

export default async function renderAdminChambres() {
    // Vérifier les permissions
    try {
        authService.requireAdmin();
    } catch (error) {
        return;
    }

    const container = document.getElementById('app-content');
    container.innerHTML = `
        ${renderAdminHeader('Gestion des Chambres', 'bi-door-closed')}
        
        <section class="admin-chambres py-4" style="background-color: #f8f9fa; min-height: calc(100vh - 200px);">
            <div class="container-fluid">
                <!-- Barre d'actions -->
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <div class="input-group">
                                    <span class="input-group-text bg-white">
                                        <i class="bi bi-search"></i>
                                    </span>
                                    <input 
                                        type="text" 
                                        class="form-control" 
                                        id="search-input" 
                                        placeholder="Rechercher une chambre..."
                                    >
                                </div>
                            </div>
                            <div class="col-md-6 text-end mt-3 mt-md-0">
                                <button class="btn btn-primary" id="add-chambre-btn">
                                    <i class="bi bi-plus-circle me-2"></i>
                                    Ajouter une Chambre
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tableau des chambres -->
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <div id="chambres-table-container">
                            ${renderLoadingState()}
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Modal Formulaire -->
        ${renderChambreModal()}
    `;

    // Charger les chambres
    await loadChambres();
    
    // Initialiser les événements
    initChambresEvents();
}

/**
 * Charger les chambres
 */
async function loadChambres() {
    const tableContainer = document.getElementById('chambres-table-container');
    
    try {
        chambresData = await getChambres();
        tableContainer.innerHTML = renderChambresTable(chambresData);
        initTableEvents();
    } catch (error) {
        console.error('Erreur lors du chargement des chambres:', error);
        tableContainer.innerHTML = `
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle me-2"></i>
                Erreur lors du chargement des chambres
            </div>
        `;
    }
}

/**
 * Rendre l'en-tête admin
 */
function renderAdminHeader(title, icon) {
    const user = authService.getUser();
    return `
        <div class="admin-header bg-primary text-white py-3 shadow-sm">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col">
                        <h4 class="mb-0">
                            <i class="bi ${icon} me-2"></i>
                            ${title}
                        </h4>
                    </div>
                    <div class="col-auto">
                        <div class="btn-group">
                            <a href="#/admin/dashboard" class="btn btn-light" data-link>
                                <i class="bi bi-speedometer2 me-2"></i>Dashboard
                            </a>
                            <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle me-2"></i>
                                ${user?.username || 'Admin'}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="#/admin/chambres" data-link><i class="bi bi-door-closed me-2"></i>Chambres</a></li>
                                <li><a class="dropdown-item" href="#/admin/reservations" data-link><i class="bi bi-calendar-check me-2"></i>Réservations</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><button class="dropdown-item text-danger" id="logout-btn"><i class="bi bi-box-arrow-right me-2"></i>Déconnexion</button></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
}

/**
 * Rendre le tableau des chambres
 */
function renderChambresTable(chambres) {
    if (!chambres || chambres.length === 0) {
        return `
            <div class="text-center text-muted py-5">
                <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                <p class="lead">Aucune chambre trouvée</p>
                <button class="btn btn-primary" id="add-chambre-btn-empty">
                    <i class="bi bi-plus-circle me-2"></i>Ajouter une Chambre
                </button>
            </div>
        `;
    }

    return `
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 80px;">N°</th>
                        <th>Nom</th>
                        <th>Type de Lit</th>
                        <th>Capacité</th>
                        <th>Prix/Nuit</th>
                        <th>Statut</th>
                        <th style="width: 150px;" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    ${chambres.map(chambre => `
                        <tr>
                            <td><strong>#${chambre.numero_chambre}</strong></td>
                            <td>
                                <div>
                                    <strong>${escapeHtml(chambre.nom)}</strong>
                                    ${chambre.description ? `<br><small class="text-muted">${escapeHtml(chambre.description.substring(0, 50))}${chambre.description.length > 50 ? '...' : ''}</small>` : ''}
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-info">
                                    ${getLitTypeLabel(chambre.lit_type)}
                                </span>
                            </td>
                            <td>
                                <i class="bi bi-people me-1"></i>
                                ${chambre.capacite} pers.
                            </td>
                            <td><strong>${parseFloat(chambre.prix_nuit).toFixed(2)} $</strong></td>
                            <td>${renderStatutBadge(chambre.statut)}</td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <button class="btn btn-outline-primary btn-edit" data-id="${chambre.id}" title="Modifier">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button class="btn btn-outline-danger btn-delete" data-id="${chambre.id}" title="Supprimer">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    `).join('')}
                </tbody>
            </table>
        </div>
        <div class="mt-3 text-muted">
            <small>Total: <strong>${chambres.length}</strong> chambre(s)</small>
        </div>
    `;
}

/**
 * Rendre le modal de formulaire
 */
function renderChambreModal() {
    return `
        <div class="modal fade" id="chambreModal" tabindex="-1">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="chambreModalTitle">
                            <i class="bi bi-plus-circle me-2"></i>
                            Ajouter une Chambre
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    
                    <!-- Onglets -->
                    <ul class="nav nav-tabs px-3 pt-3" id="chambreModalTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="infos-tab" data-bs-toggle="tab" data-bs-target="#infos-pane" type="button" role="tab">
                                <i class="bi bi-info-circle me-2"></i>Informations
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="images-tab" data-bs-toggle="tab" data-bs-target="#images-pane" type="button" role="tab" disabled>
                                <i class="bi bi-images me-2"></i>Images <span id="images-count-badge" class="badge bg-secondary ms-1">0</span>
                            </button>
                        </li>
                    </ul>
                    
                    <form id="chambre-form">
                        <div class="modal-body">
                            <div class="tab-content" id="chambreModalTabContent">
                                <!-- Onglet Informations -->
                                <div class="tab-pane fade show active" id="infos-pane" role="tabpanel">
                                    <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="nom" class="form-label">Nom de la chambre *</label>
                                    <input type="text" class="form-control" id="nom" name="nom" required>
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col-md-6">
                                    <label for="numero_chambre" class="form-label">Numéro *</label>
                                    <input type="text" class="form-control" id="numero_chambre" name="numero_chambre" required>
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col-12">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                                </div>
                                <div class="col-md-4">
                                    <label for="lit_type" class="form-label">Type de lit *</label>
                                    <select class="form-select" id="lit_type" name="lit_type" required>
                                        <option value="">Sélectionner...</option>
                                        <option value="simple">Simple</option>
                                        <option value="double">Double</option>
                                        <option value="queen">Queen</option>
                                        <option value="king">King</option>
                                    </select>
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col-md-4">
                                    <label for="capacite" class="form-label">Capacité *</label>
                                    <input type="number" class="form-control" id="capacite" name="capacite" min="1" max="10" required>
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col-md-4">
                                    <label for="prix_nuit" class="form-label">Prix/Nuit ($) *</label>
                                    <input type="number" class="form-control" id="prix_nuit" name="prix_nuit" step="0.01" min="0" required>
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col-md-4">
                                    <label for="vue_type" class="form-label">Vue</label>
                                    <select class="form-select" id="vue_type" name="vue_type">
                                        <option value="">Aucune</option>
                                        <option value="jardin">Jardin</option>
                                        <option value="mer">Mer</option>
                                        <option value="ville">Ville</option>
                                        <option value="montagne">Montagne</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="superficie" class="form-label">Superficie (m²)</label>
                                    <input type="number" class="form-control" id="superficie" name="superficie" min="0">
                                </div>
                                <div class="col-md-4">
                                    <label for="statut" class="form-label">Statut *</label>
                                    <select class="form-select" id="statut" name="statut" required>
                                        <option value="disponible">Disponible</option>
                                        <option value="occupee">Occupée</option>
                                        <option value="maintenance">Maintenance</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Équipements</label>
                                    <div class="row g-2">
                                        <div class="col-md-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="eq_wifi" name="equipements[]" value="wifi">
                                                <label class="form-check-label" for="eq_wifi">Wi-Fi</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="eq_tv" name="equipements[]" value="tv">
                                                <label class="form-check-label" for="eq_tv">TV</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="eq_climatisation" name="equipements[]" value="climatisation">
                                                <label class="form-check-label" for="eq_climatisation">Climatisation</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="eq_minibar" name="equipements[]" value="minibar">
                                                <label class="form-check-label" for="eq_minibar">Minibar</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="eq_coffre" name="equipements[]" value="coffre">
                                                <label class="form-check-label" for="eq_coffre">Coffre-fort</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="eq_balcon" name="equipements[]" value="balcon">
                                                <label class="form-check-label" for="eq_balcon">Balcon</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    
                        <!-- Onglet Images -->
                        <div class="tab-pane fade" id="images-pane" role="tabpanel" aria-labelledby="images-tab">
                            <div id="chambre-image-uploader-container">
                                <div class="text-center text-muted py-5">
                                    <i class="bi bi-info-circle fs-1 d-block mb-3"></i>
                                    <p>Veuillez d'abord enregistrer la chambre pour ajouter des images</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-2"></i>Fermer
                    </button>
                    <button type="submit" class="btn btn-primary" id="save-chambre-btn">
                        <i class="bi bi-check-circle me-2"></i>
                        <span id="submit-btn-text">Ajouter</span>
                    </button>
                </div>
            </form>
                </div>
            </div>
        </div>
    `;
}

/**
 * Initialiser les événements
 */
function initChambresEvents() {
    // Bouton ajouter
    document.getElementById('add-chambre-btn')?.addEventListener('click', () => openChambreModal());
    document.getElementById('add-chambre-btn-empty')?.addEventListener('click', () => openChambreModal());

    // Recherche
    document.getElementById('search-input')?.addEventListener('input', (e) => {
        const search = e.target.value.toLowerCase();
        const filtered = chambresData.filter(c => 
            c.nom?.toLowerCase().includes(search) ||
            c.numero_chambre?.toLowerCase().includes(search) ||
            c.description?.toLowerCase().includes(search)
        );
        document.getElementById('chambres-table-container').innerHTML = renderChambresTable(filtered);
        initTableEvents();
    });

    // Formulaire
    document.getElementById('chambre-form')?.addEventListener('submit', handleFormSubmit);
    
    // Gestion de l'onglet Images
    document.getElementById('images-tab')?.addEventListener('click', async (e) => {
        const btn = e.target.closest('button');
        if (btn && btn.disabled) {
            e.preventDefault();
            e.stopPropagation();
            showError('Veuillez d\'abord enregistrer la chambre dans l\'onglet "Informations"');
            return false;
        }
        
        // Si l'onglet est activé et qu'on a une chambre en cours d'édition
        if (!btn.disabled && editingChambre) {
            console.log('Clic sur onglet images, chambre en cours:', editingChambre.id);
            
            // Vérifier si l'uploader existe et a le bon chambreId
            const currentChambreId = imageUploader?.getChambreId();
            console.log('ChambreId actuel de l\'uploader:', currentChambreId);
            
            if (!imageUploader || currentChambreId !== editingChambre.id) {
                console.log('Réinitialisation de l\'uploader nécessaire');
                // Attendre un peu pour que l'onglet soit actif
                setTimeout(async () => {
                    await initImageUploader(editingChambre.id);
                }, 100);
            } else {
                console.log('Uploader déjà initialisé avec le bon chambreId');
            }
        }
    });

    // Déconnexion
    document.getElementById('logout-btn')?.addEventListener('click', async () => {
        try {
            await authService.logout();
            showSuccess('Déconnexion réussie');
            setTimeout(() => window.location.hash = '/admin/login', 500);
        } catch (error) {
            showError('Erreur lors de la déconnexion');
        }
    });
}

/**
 * Initialiser les événements du tableau
 */
function initTableEvents() {
    // Boutons modifier
    document.querySelectorAll('.btn-edit').forEach(btn => {
        btn.addEventListener('click', () => {
            const id = parseInt(btn.dataset.id);
            const chambre = chambresData.find(c => c.id === id);
            if (chambre) openChambreModal(chambre);
        });
    });

    // Boutons supprimer
    document.querySelectorAll('.btn-delete').forEach(btn => {
        btn.addEventListener('click', () => handleDelete(parseInt(btn.dataset.id)));
    });
}

/**
 * Ouvrir le modal
 */
async function openChambreModal(chambre = null) {
    editingChambre = chambre;
    const modal = new bootstrap.Modal(document.getElementById('chambreModal'));
    const form = document.getElementById('chambre-form');
    const title = document.getElementById('chambreModalTitle');
    const submitText = document.getElementById('submit-btn-text');

    // Réinitialiser le formulaire
    form.reset();
    clearFormErrors(form);
    delete form.dataset.wasUpdate;

    // Réinitialiser l'onglet actif
    const infosTab = document.getElementById('infos-tab');
    const imagesTab = document.getElementById('images-tab');
    const infosPane = document.getElementById('infos-pane');
    const imagesPane = document.getElementById('images-pane');
    
    infosTab.classList.add('active');
    imagesTab.classList.remove('active');
    infosPane.classList.add('show', 'active');
    imagesPane.classList.remove('show', 'active');

    if (chambre) {
        // Mode édition
        title.innerHTML = '<i class="bi bi-pencil me-2"></i>Modifier la Chambre';
        submitText.textContent = 'Enregistrer';
        
        // Remplir le formulaire
        form.elements['nom'].value = chambre.nom || '';
        form.elements['numero_chambre'].value = chambre.numero_chambre || '';
        form.elements['description'].value = chambre.description || '';
        form.elements['lit_type'].value = chambre.lit_type || '';
        form.elements['capacite'].value = chambre.capacite || '';
        form.elements['prix_nuit'].value = chambre.prix_nuit || '';
        form.elements['vue_type'].value = chambre.vue_type || '';
        form.elements['superficie'].value = chambre.superficie || '';
        form.elements['statut'].value = chambre.statut || 'disponible';

        // Équipements
        const equipements = chambre.equipements ? JSON.parse(chambre.equipements) : [];
        document.querySelectorAll('input[name="equipements[]"]').forEach(checkbox => {
            checkbox.checked = equipements.includes(checkbox.value);
        });

        // Activer l'onglet images et initialiser l'uploader
        imagesTab.disabled = false;
        await initImageUploader(chambre.id);
    } else {
        // Mode création
        title.innerHTML = '<i class="bi bi-plus-circle me-2"></i>Ajouter une Chambre';
        submitText.textContent = 'Ajouter';
        
        // Désactiver l'onglet images
        imagesTab.disabled = true;
        
        // Afficher le message d'info pour les images
        const container = document.getElementById('chambre-image-uploader-container');
        container.innerHTML = `
            <div class="text-center text-muted py-5">
                <i class="bi bi-info-circle fs-1 d-block mb-3"></i>
                <p class="lead">Enregistrez d'abord la chambre</p>
                <p class="text-muted">Après l'enregistrement, vous pourrez ajouter des images depuis l'onglet "Images"</p>
            </div>
        `;
        document.getElementById('images-count-badge').textContent = '0';
    }

    modal.show();
}

/**
 * Initialiser l'uploader d'images
 */
async function initImageUploader(chambreId) {
    if (!chambreId) {
        console.error('initImageUploader: chambreId est invalide:', chambreId);
        return;
    }
    
    console.log('Initialisation de l\'ImageUploader avec chambreId:', chambreId);
    
    const container = document.getElementById('chambre-image-uploader-container');
    if (!container) {
        console.error('Container image-uploader non trouvé');
        return;
    }
    
    container.innerHTML = '<div id="image-uploader-widget"></div>';
    
    // Détruire l'ancien uploader s'il existe
    if (imageUploader) {
        imageUploader = null;
    }
    
    imageUploader = new ImageUploader('image-uploader-widget', {
        chambreId: chambreId,
        maxFiles: 10,
        maxSizeMB: 5,
        onChange: (images) => {
            // Mettre à jour le badge de compteur
            const badge = document.getElementById('images-count-badge');
            if (badge) {
                badge.textContent = images.length;
            }
        }
    });
    
    // Charger les images existantes
    try {
        await imageUploader.loadImages(chambreId);
        const badge = document.getElementById('images-count-badge');
        if (badge) {
            badge.textContent = imageUploader.getImages().length;
        }
    } catch (error) {
        console.error('Erreur lors du chargement des images:', error);
    }
}

/**
 * Gérer la soumission du formulaire
 */
async function handleFormSubmit(e) {
    e.preventDefault();
    
    const form = e.target;
    const formData = new FormData(form);
    
    // Collecter les équipements cochés
    const equipements = [];
    formData.getAll('equipements[]').forEach(eq => equipements.push(eq));
    
    const data = {
        nom: formData.get('nom'),
        numero_chambre: formData.get('numero_chambre'),
        description: formData.get('description') || null,
        lit_type: formData.get('lit_type'),
        capacite: parseInt(formData.get('capacite')),
        prix_nuit: parseFloat(formData.get('prix_nuit')),
        vue_type: formData.get('vue_type') || null,
        superficie: formData.get('superficie') ? parseFloat(formData.get('superficie')) : null,
        statut: formData.get('statut'),
        equipements: equipements,
        image_url: null  // Sera mis à jour automatiquement lors de l'upload de la première image
    };

    clearFormErrors(form);
    showLoading();

    try {
        let chambreId;
        let isNewChambre = false;
        
        if (editingChambre) {
            await updateChambre(editingChambre.id, data);
            chambreId = editingChambre.id;
            showSuccess('Chambre modifiée avec succès');
        } else {
            const result = await createChambre(data);
            console.log('=== RÉSULTAT CRÉATION CHAMBRE ===');
            console.log('Type:', typeof result);
            console.log('Contenu complet:', JSON.stringify(result, null, 2));
            console.log('result.id:', result.id);
            console.log('result.data:', result.data);
            console.log('result.data?.id:', result.data?.id);
            
            // Extraire l'ID de différentes structures possibles
            chambreId = result.id || result.data?.id;
            
            if (!chambreId) {
                console.error('❌ IMPOSSIBLE DE RÉCUPÉRER L\'ID');
                console.error('Structure reçue:', result);
                console.error('Clés disponibles:', Object.keys(result));
                throw new Error('Erreur: ID de chambre non récupéré. Vérifiez la console pour plus de détails.');
            }
            
            console.log('✅ Chambre créée avec ID:', chambreId);
            
            // Créer un objet chambre temporaire pour editingChambre
            editingChambre = {
                id: chambreId,
                ...data
            };
            
            isNewChambre = true;
            showSuccess('Chambre ajoutée avec succès ! Vous pouvez maintenant ajouter des images.');
        }

        hideLoading();
        
        // Recharger la liste des chambres
        await loadChambres();
        
        // Si c'est une nouvelle chambre, initialiser l'uploader et basculer sur l'onglet images
        if (isNewChambre && !form.dataset.wasUpdate) {
            const submitBtn = document.getElementById('submit-btn-text');
            submitBtn.textContent = 'Enregistrer';
            
            // Marquer comme mise à jour pour les prochaines soumissions
            form.dataset.wasUpdate = 'true';
            
            // Activer l'onglet images
            const imagesTabBtn = document.getElementById('images-tab');
            imagesTabBtn.disabled = false;
            
            // Sauvegarder l'ID de la chambre dans le formulaire pour référence
            form.dataset.chambreId = chambreId;
            
            // Initialiser l'uploader d'images
            console.log('Initialisation de l\'uploader avec chambreId:', chambreId);
            await initImageUploader(chambreId);
            
            // Basculer automatiquement sur l'onglet images
            const imagesTab = new bootstrap.Tab(imagesTabBtn);
            imagesTab.show();
            
            // Afficher un message d'aide
            setTimeout(() => {
                showSuccess('Vous pouvez maintenant ajouter des images à la chambre');
            }, 500);
        }

    } catch (error) {
        hideLoading();
        console.error('Erreur:', error);
        
        if (error.errors) {
            // Afficher les erreurs de validation
            Object.keys(error.errors).forEach(field => {
                const input = form.elements[field];
                if (input) {
                    input.classList.add('is-invalid');
                    const feedback = input.parentElement.querySelector('.invalid-feedback');
                    if (feedback) {
                        feedback.textContent = error.errors[field][0];
                    }
                }
            });
            showError('Veuillez corriger les erreurs du formulaire');
        } else {
            showError(error.message || 'Erreur lors de l\'enregistrement');
        }
    }
}

/**
 * Gérer la suppression
 */
async function handleDelete(id) {
    const chambre = chambresData.find(c => c.id === id);
    if (!chambre) return;

    if (!confirm(`Êtes-vous sûr de vouloir supprimer la chambre "${chambre.nom}" ?`)) {
        return;
    }

    showLoading();

    try {
        await deleteChambre(id);
        showSuccess('Chambre supprimée avec succès');
        await loadChambres();
    } catch (error) {
        console.error('Erreur:', error);
        showError(error.message || 'Erreur lors de la suppression');
    } finally {
        hideLoading();
    }
}

/**
 * Utilitaires
 */
function renderLoadingState() {
    return `
        <div class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Chargement...</span>
            </div>
        </div>
    `;
}

function renderStatutBadge(statut) {
    const statusMap = {
        'disponible': { label: 'Disponible', class: 'success', icon: 'check-circle' },
        'occupee': { label: 'Occupée', class: 'danger', icon: 'x-circle' },
        'maintenance': { label: 'Maintenance', class: 'warning', icon: 'tools' }
    };
    const status = statusMap[statut] || { label: statut, class: 'secondary', icon: 'question-circle' };
    return `<span class="badge bg-${status.class}"><i class="bi bi-${status.icon} me-1"></i>${status.label}</span>`;
}

function getLitTypeLabel(type) {
    const types = {
        'simple': 'Simple',
        'double': 'Double',
        'queen': 'Queen',
        'king': 'King'
    };
    return types[type] || type;
}

function clearFormErrors(form) {
    form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
}

function escapeHtml(text) {
    if (!text) return '';
    const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
    return String(text).replace(/[&<>"']/g, m => map[m]);
}
