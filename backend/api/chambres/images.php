<?php
require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../../models/ChambreImage.php';
require_once __DIR__ . '/../../utils/Response.php';

$model = new ChambreImage();
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        // Récupérer les images d'une chambre
        $chambreId = isset($_GET['chambre_id']) ? (int)$_GET['chambre_id'] : null;
        
        if (!$chambreId) {
            Response::validationError(['chambre_id' => ['L\'ID de la chambre est requis']]);
        }
        
        $images = $model->findByChambreId($chambreId);
        Response::success($images);
        break;
        
    case 'POST':
        // Upload d'une nouvelle image
        try {
            Security::requireAdmin();
        } catch (Exception $e) {
            Response::unauthorized('Authentification requise pour uploader des images');
        }
        
        if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            Response::validationError(['image' => ['Veuillez sélectionner une image valide']]);
        }
        
        $file = $_FILES['image'];
        $chambreId = isset($_POST['chambre_id']) ? (int)$_POST['chambre_id'] : null;
        $isPrimary = isset($_POST['is_primary']) ? (bool)$_POST['is_primary'] : false;
        $ordre = isset($_POST['ordre']) ? (int)$_POST['ordre'] : 0;
        $altText = isset($_POST['alt_text']) ? $_POST['alt_text'] : '';
        
        if (!$chambreId) {
            Response::validationError(['chambre_id' => ['L\'ID de la chambre est requis']]);
        }
        
        // Validation du fichier
        $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        $maxSize = 5 * 1024 * 1024; // 5 MB
        
        if (!in_array($file['type'], $allowedTypes)) {
            Response::validationError(['image' => ['Format non supporté. Utilisez JPG, PNG, GIF ou WEBP']]);
        }
        
        if ($file['size'] > $maxSize) {
            Response::validationError(['image' => ['L\'image est trop volumineuse (max 5MB)']]);
        }
        
        // Créer le dossier si nécessaire
        $uploadDir = __DIR__ . '/../../../assets/uploads/chambres/';
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        // Générer un nom unique
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'chambre_' . $chambreId . '_' . uniqid() . '.' . $extension;
        $destination = $uploadDir . $filename;
        
        // Déplacer le fichier
        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            Response::serverError('Erreur lors de l\'upload');
        }
        
        // Créer une miniature
        $thumbnailFilename = 'thumb_' . $filename;
        try {
            createThumbnail($destination, $uploadDir . $thumbnailFilename, 400, 300);
        } catch (Exception $e) {
            error_log('Erreur création miniature: ' . $e->getMessage());
            $thumbnailFilename = $filename; // Utiliser l'image originale si échec
        }
        
        // Enregistrer dans la base de données
        $imageData = [
            'chambre_id' => $chambreId,
            'image_path' => 'assets/uploads/chambres/' . $filename,
            'image_thumbnail' => 'assets/uploads/chambres/' . $thumbnailFilename,
            'is_primary' => $isPrimary,
            'ordre' => $ordre,
            'alt_text' => $altText
        ];
        
        $imageId = $model->create($imageData);
        
        if (!$imageId) {
            Response::serverError('Erreur lors de l\'enregistrement');
        }
        
        // S'assurer que le champ image_url de la chambre est mis à jour
        // même si ce n'est pas l'image principale
        updateChambreImageUrl($chambreId, $imageData['image_path']);
        
        Response::created([
            'id' => $imageId,
            'image_path' => $imageData['image_path'],
            'image_thumbnail' => $imageData['image_thumbnail']
        ], 'Image uploadée avec succès');
        break;
        
    case 'DELETE':
        Security::requireAdmin();
        
        $input = getJsonInput();
        $imageId = isset($input['id']) ? (int)$input['id'] : null;
        
        if (!$imageId) {
            Response::validationError(['id' => ['L\'ID de l\'image est requis']]);
        }
        
        // Récupérer l'image pour supprimer les fichiers
        $image = $model->findById($imageId);
        if (!$image) {
            Response::notFound('Image non trouvée');
        }
        
        // Supprimer les fichiers physiques
        $fullPath = __DIR__ . '/../../../' . $image['image_path'];
        if (file_exists($fullPath)) {
            @unlink($fullPath);
        }
        
        if ($image['image_thumbnail']) {
            $thumbPath = __DIR__ . '/../../../' . $image['image_thumbnail'];
            if (file_exists($thumbPath)) {
                @unlink($thumbPath);
            }
        }
        
        // Supprimer de la base de données
        if (!$model->delete($imageId)) {
            Response::serverError('Erreur lors de la suppression');
        }
        
        Response::success(null, 'Image supprimée avec succès');
        break;
        
    case 'PUT':
        Security::requireAdmin();
        
        $input = getJsonInput();
        $imageId = isset($input['id']) ? (int)$input['id'] : null;
        
        if (!$imageId) {
            Response::validationError(['id' => ['L\'ID de l\'image est requis']]);
        }
        
        // Définir comme image principale
        if (isset($input['is_primary']) && $input['is_primary']) {
            $image = $model->findById($imageId);
            if (!$image) {
                Response::notFound('Image non trouvée');
            }
            
            if (!$model->setPrimary($imageId, $image['chambre_id'])) {
                Response::serverError('Erreur lors de la mise à jour');
            }
            
            Response::success(null, 'Image définie comme principale');
        }
        
        // Mettre à jour l'ordre
        if (isset($input['ordre'])) {
            if (!$model->updateOrder($imageId, $input['ordre'])) {
                Response::serverError('Erreur lors de la mise à jour de l\'ordre');
            }
            
            Response::success(null, 'Ordre mis à jour');
        }
        
        Response::validationError(['action' => ['Action non reconnue']]);
        break;
        
    default:
        Response::methodNotAllowed();
}

/**
 * Créer une miniature
 */
function createThumbnail($source, $destination, $width, $height) {
    list($origWidth, $origHeight, $type) = getimagesize($source);
    
    $ratio = min($width / $origWidth, $height / $origHeight);
    $newWidth = (int)($origWidth * $ratio);
    $newHeight = (int)($origHeight * $ratio);
    
    switch ($type) {
        case IMAGETYPE_JPEG:
            $sourceImage = imagecreatefromjpeg($source);
            break;
        case IMAGETYPE_PNG:
            $sourceImage = imagecreatefrompng($source);
            break;
        case IMAGETYPE_GIF:
            $sourceImage = imagecreatefromgif($source);
            break;
        case IMAGETYPE_WEBP:
            $sourceImage = imagecreatefromwebp($source);
            break;
        default:
            throw new Exception('Type d\'image non supporté');
    }
    
    $destImage = imagecreatetruecolor($newWidth, $newHeight);
    
    if ($type == IMAGETYPE_PNG || $type == IMAGETYPE_GIF) {
        imagealphablending($destImage, false);
        imagesavealpha($destImage, true);
        $transparent = imagecolorallocatealpha($destImage, 255, 255, 255, 127);
        imagefilledrectangle($destImage, 0, 0, $newWidth, $newHeight, $transparent);
    }
    
    imagecopyresampled($destImage, $sourceImage, 0, 0, 0, 0, $newWidth, $newHeight, $origWidth, $origHeight);
    
    switch ($type) {
        case IMAGETYPE_JPEG:
            imagejpeg($destImage, $destination, 85);
            break;
        case IMAGETYPE_PNG:
            imagepng($destImage, $destination, 8);
            break;
        case IMAGETYPE_GIF:
            imagegif($destImage, $destination);
            break;
        case IMAGETYPE_WEBP:
            imagewebp($destImage, $destination, 85);
            break;
    }
    
    imagedestroy($sourceImage);
    imagedestroy($destImage);
}

/**
 * Mettre à jour le champ image_url de la table chambres
 */
function updateChambreImageUrl($chambreId, $imagePath) {
    try {
        $database = new Database();
        $conn = $database->getConnection();
        
        $query = "UPDATE chambres 
                  SET image_url = :image_path 
                  WHERE id = :chambre_id";
        
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':image_path', $imagePath, PDO::PARAM_STR);
        $stmt->bindParam(':chambre_id', $chambreId, PDO::PARAM_INT);
        
        return $stmt->execute();
    } catch (Exception $e) {
        error_log('Erreur updateChambreImageUrl: ' . $e->getMessage());
        return false;
    }
}

