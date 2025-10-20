/**
 * Composant d'Upload d'Images
 * Gestion de l'upload, prévisualisation et réorganisation des images
 */
import httpClient from '../api/httpClient.js';
import { showSuccess, showError } from './toast.js';
import { showLoading, hideLoading } from './spinner.js';

export class ImageUploader {
    constructor(containerId, options = {}) {
        this.container = document.getElementById(containerId);
        this.chambreId = options.chambreId || null;
        this.images = options.images || [];
        this.maxFiles = options.maxFiles || 10;
        this.maxSizeMB = options.maxSizeMB || 5;
        this.onChange = options.onChange || (() => {});
        
        console.log('ImageUploader créé avec chambreId:', this.chambreId);
        
        if (!this.chambreId) {
            console.warn('⚠️ ImageUploader créé sans chambreId - l\'upload sera désactivé');
        }
        
        this.render();
        this.initEvents();
    }

    /**
     * Rendre le composant
     */
    render() {
        if (!this.container) return;

        this.container.innerHTML = `
            <div class="image-uploader">
                <!-- Zone de drop -->
                <div class="upload-zone border-2 border-dashed rounded p-4 text-center" id="upload-zone">
                    <div class="upload-icon text-primary mb-3">
                        <i class="bi bi-cloud-arrow-up" style="font-size: 3rem;"></i>
                    </div>
                    <h5>Glissez-déposez des images ici</h5>
                    <p class="text-muted mb-3">ou</p>
                    <label for="image-input" class="btn btn-outline-primary">
                        <i class="bi bi-folder2-open me-2"></i>
                        Parcourir les fichiers
                    </label>
                    <input 
                        type="file" 
                        id="image-input" 
                        class="d-none" 
                        accept="image/jpeg,image/jpg,image/png,image/gif,image/webp" 
                        multiple
                    >
                    <div class="mt-3">
                        <small class="text-muted">
                            Formats acceptés: JPG, PNG, GIF, WEBP | Max ${this.maxSizeMB}MB par fichier
                        </small>
                    </div>
                </div>

                <!-- Galerie d'images -->
                <div class="images-gallery mt-4" id="images-gallery">
                    ${this.renderGallery()}
                </div>
            </div>
        `;
    }

    /**
     * Rendre la galerie d'images
     */
    renderGallery() {
        if (this.images.length === 0) {
            return `
                <div class="text-center text-muted py-4">
                    <i class="bi bi-images fs-1 d-block mb-2"></i>
                    <p>Aucune image uploadée</p>
                </div>
            `;
        }

        return `
            <div class="row g-3">
                ${this.images.map((img, index) => this.renderImageCard(img, index)).join('')}
            </div>
        `;
    }

    /**
     * Rendre une carte d'image
     */
    renderImageCard(image, index) {
        const imagePath = image.image_thumbnail || image.image_path;
        const baseUrl = window.__CONFIG__?.API_BASE_URL?.replace('/backend/', '') || '/';
        const imageUrl = `${baseUrl}${imagePath}`;

        return `
            <div class="col-md-4 col-lg-3" data-image-index="${index}">
                <div class="image-card position-relative border rounded overflow-hidden">
                    <img 
                        src="${imageUrl}" 
                        alt="${escapeHtml(image.alt_text || 'Image chambre')}" 
                        class="w-100" 
                        style="height: 200px; object-fit: cover;"
                    >
                    <div class="image-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center">
                        <div class="btn-group">
                            ${!image.is_primary ? `
                                <button 
                                    class="btn btn-sm btn-primary set-primary-btn" 
                                    data-image-id="${image.id}"
                                    title="Définir comme image principale"
                                >
                                    <i class="bi bi-star"></i>
                                </button>
                            ` : ''}
                            <button 
                                class="btn btn-sm btn-danger delete-image-btn" 
                                data-image-id="${image.id}"
                                title="Supprimer"
                            >
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                    ${image.is_primary ? `
                        <div class="position-absolute top-0 start-0 m-2">
                            <span class="badge bg-warning">
                                <i class="bi bi-star-fill"></i> Principale
                            </span>
                        </div>
                    ` : ''}
                </div>
            </div>
        `;
    }

    /**
     * Initialiser les événements
     */
    initEvents() {
        const uploadZone = document.getElementById('upload-zone');
        const imageInput = document.getElementById('image-input');

        // Upload via input file
        imageInput?.addEventListener('change', (e) => {
            this.handleFiles(e.target.files);
        });

        // Drag & drop
        uploadZone?.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadZone.classList.add('border-primary', 'bg-light');
        });

        uploadZone?.addEventListener('dragleave', () => {
            uploadZone.classList.remove('border-primary', 'bg-light');
        });

        uploadZone?.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadZone.classList.remove('border-primary', 'bg-light');
            this.handleFiles(e.dataTransfer.files);
        });

        // Événements sur les boutons de la galerie
        this.initGalleryEvents();
    }

    /**
     * Initialiser les événements de la galerie
     */
    initGalleryEvents() {
        // Bouton définir comme principale
        document.querySelectorAll('.set-primary-btn').forEach(btn => {
            btn.addEventListener('click', async () => {
                const imageId = parseInt(btn.dataset.imageId);
                await this.setPrimaryImage(imageId);
            });
        });

        // Bouton supprimer
        document.querySelectorAll('.delete-image-btn').forEach(btn => {
            btn.addEventListener('click', async () => {
                const imageId = parseInt(btn.dataset.imageId);
                await this.deleteImage(imageId);
            });
        });
    }

    /**
     * Gérer les fichiers sélectionnés
     */
    async handleFiles(files) {
        console.log('handleFiles appelé, chambreId:', this.chambreId, 'nombre de fichiers:', files.length);
        
        if (!this.chambreId) {
            console.error('❌ Pas de chambreId défini dans l\'uploader');
            showError('Veuillez d\'abord enregistrer la chambre avant d\'ajouter des images');
            return;
        }

        const fileArray = Array.from(files);
        console.log('Fichiers à uploader:', fileArray.map(f => f.name));
        
        // Vérifier le nombre de fichiers
        if (this.images.length + fileArray.length > this.maxFiles) {
            showError(`Vous ne pouvez pas uploader plus de ${this.maxFiles} images`);
            return;
        }

        // Upload de chaque fichier
        for (const file of fileArray) {
            await this.uploadFile(file);
        }
    }

    /**
     * Uploader un fichier
     */
    async uploadFile(file) {
        // Validation
        if (!file.type.startsWith('image/')) {
            showError(`${file.name} n'est pas une image`);
            return;
        }

        const maxSize = this.maxSizeMB * 1024 * 1024;
        if (file.size > maxSize) {
            showError(`${file.name} est trop volumineux (max ${this.maxSizeMB}MB)`);
            return;
        }

        showLoading();

        const formData = new FormData();
        formData.append('image', file);
        formData.append('chambre_id', this.chambreId);
        formData.append('is_primary', this.images.length === 0 ? '1' : '0');

        try {
            const response = await httpClient.postFormData('api/chambres/images.php', formData);
            
            // Extraire les données (structure encapsulée)
            const data = response.data || response;
            
            // Ajouter l'image à la liste
            this.images.push({
                id: data.id,
                chambre_id: this.chambreId,
                image_path: data.image_path,
                image_thumbnail: data.image_thumbnail,
                is_primary: this.images.length === 0
            });

            // Rafraîchir la galerie
            this.refreshGallery();
            
            showSuccess('Image uploadée avec succès');
            this.onChange(this.images);

        } catch (error) {
            console.error('Erreur upload:', error);
            showError(error.message || 'Erreur lors de l\'upload');
        } finally {
            hideLoading();
        }
    }

    /**
     * Définir une image comme principale
     */
    async setPrimaryImage(imageId) {
        if (!confirm('Définir cette image comme image principale ?')) {
            return;
        }

        showLoading();

        try {
            await httpClient.put('api/chambres/images.php', {
                id: imageId,
                is_primary: true
            });

            // Mettre à jour localement
            this.images.forEach(img => {
                img.is_primary = img.id === imageId;
            });

            this.refreshGallery();
            showSuccess('Image principale mise à jour');
            this.onChange(this.images);

        } catch (error) {
            console.error('Erreur:', error);
            showError('Erreur lors de la mise à jour');
        } finally {
            hideLoading();
        }
    }

    /**
     * Supprimer une image
     */
    async deleteImage(imageId) {
        if (!confirm('Êtes-vous sûr de vouloir supprimer cette image ?')) {
            return;
        }

        showLoading();

        try {
            await httpClient.delete('api/chambres/images.php', { id: imageId });

            // Retirer de la liste
            this.images = this.images.filter(img => img.id !== imageId);

            this.refreshGallery();
            showSuccess('Image supprimée');
            this.onChange(this.images);

        } catch (error) {
            console.error('Erreur:', error);
            showError('Erreur lors de la suppression');
        } finally {
            hideLoading();
        }
    }

    /**
     * Rafraîchir la galerie
     */
    refreshGallery() {
        const gallery = document.getElementById('images-gallery');
        if (gallery) {
            gallery.innerHTML = this.renderGallery();
            this.initGalleryEvents();
        }
    }

    /**
     * Charger les images existantes
     */
    async loadImages(chambreId) {
        if (chambreId) {
            this.chambreId = chambreId;
            console.log('loadImages: chambreId mis à jour:', this.chambreId);
        }
        
        if (!this.chambreId) {
            console.warn('loadImages: Pas de chambreId disponible');
            return;
        }
        
        try {
            const response = await httpClient.get('api/chambres/images.php', { chambre_id: this.chambreId });
            // Extraire les données (structure encapsulée)
            this.images = response.data || response || [];
            console.log('Images chargées:', this.images.length);
            this.refreshGallery();
        } catch (error) {
            console.error('Erreur chargement images:', error);
            this.images = [];
        }
    }

    /**
     * Mettre à jour le chambreId
     */
    setChambreId(chambreId) {
        console.log('setChambreId appelé:', chambreId);
        this.chambreId = chambreId;
    }

    /**
     * Récupérer le chambreId
     */
    getChambreId() {
        return this.chambreId;
    }

    /**
     * Récupérer les images
     */
    getImages() {
        return this.images;
    }
}

/**
 * Échapper HTML
 */
function escapeHtml(text) {
    if (!text) return '';
    const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
    return String(text).replace(/[&<>"']/g, m => map[m]);
}

