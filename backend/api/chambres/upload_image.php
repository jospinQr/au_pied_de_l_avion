<?php
require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../../utils/Security.php';
require_once __DIR__ . '/../../utils/Response.php';

// Vérifier que l'utilisateur est admin
Security::requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    Response::methodNotAllowed();
}

// Vérifier qu'un fichier a été uploadé
if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
    Response::validationError(['image' => ['Veuillez sélectionner une image valide']]);
}

$file = $_FILES['image'];
$chambreId = isset($_POST['chambre_id']) ? (int)$_POST['chambre_id'] : null;

// Validation du fichier
$allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
$maxSize = 5 * 1024 * 1024; // 5 MB

if (!in_array($file['type'], $allowedTypes)) {
    Response::validationError(['image' => ['Format d\'image non supporté. Utilisez JPG, PNG, GIF ou WEBP']]);
}

if ($file['size'] > $maxSize) {
    Response::validationError(['image' => ['L\'image est trop volumineuse (max 5MB)']]);
}

// Créer le dossier de destination s'il n'existe pas
$uploadDir = __DIR__ . '/../../../assets/uploads/chambres/';
if (!file_exists($uploadDir)) {
    if (!mkdir($uploadDir, 0755, true)) {
        Response::serverError('Impossible de créer le dossier de destination');
    }
}

// Générer un nom de fichier unique
$extension = pathinfo($file['name'], PATHINFO_EXTENSION);
$filename = 'chambre_' . ($chambreId ? $chambreId . '_' : '') . uniqid() . '.' . $extension;
$destination = $uploadDir . $filename;

// Déplacer le fichier
if (!move_uploaded_file($file['tmp_name'], $destination)) {
   
    Response::serverError('Erreur lors de l\'upload du fichier');
}

// Créer une miniature (optionnel)
try {
    createThumbnail($destination, $uploadDir . 'thumb_' . $filename, 300, 200);
} catch (Exception $e) {
    // Continue même si la miniature échoue
    error_log('Erreur création miniature: ' . $e->getMessage());
}

// Retourner le chemin relatif
$relativePath = 'assets/uploads/chambres/' . $filename;
Response::success([
    'filename' => $filename,
    'path' => $relativePath,
    'url' => $_ENV['BASE_URL'] . $relativePath,
    'thumbnail' => 'assets/uploads/chambres/thumb_' . $filename
]);

/**
 * Créer une miniature
 */
function createThumbnail($source, $destination, $width, $height) {
    list($origWidth, $origHeight, $type) = getimagesize($source);
    
    // Calculer les nouvelles dimensions en conservant le ratio
    $ratio = min($width / $origWidth, $height / $origHeight);
    $newWidth = (int)($origWidth * $ratio);
    $newHeight = (int)($origHeight * $ratio);
    
    // Créer l'image source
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
    
    // Créer l'image de destination
    $destImage = imagecreatetruecolor($newWidth, $newHeight);
    
    // Préserver la transparence pour PNG et GIF
    if ($type == IMAGETYPE_PNG || $type == IMAGETYPE_GIF) {
        imagealphablending($destImage, false);
        imagesavealpha($destImage, true);
        $transparent = imagecolorallocatealpha($destImage, 255, 255, 255, 127);
        imagefilledrectangle($destImage, 0, 0, $newWidth, $newHeight, $transparent);
    }
    
    // Redimensionner
    imagecopyresampled($destImage, $sourceImage, 0, 0, 0, 0, $newWidth, $newHeight, $origWidth, $origHeight);
    
    // Sauvegarder
    switch ($type) {
        case IMAGETYPE_JPEG:
            imagejpeg($destImage, $destination, 90);
            break;
        case IMAGETYPE_PNG:
            imagepng($destImage, $destination, 9);
            break;
        case IMAGETYPE_GIF:
            imagegif($destImage, $destination);
            break;
        case IMAGETYPE_WEBP:
            imagewebp($destImage, $destination, 90);
            break;
    }
    
    // Libérer la mémoire
    imagedestroy($sourceImage);
    imagedestroy($destImage);
}

