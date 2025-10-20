<?php
require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../../utils/Security.php';
require_once __DIR__ . '/../../utils/Response.php';

// Vérifier que l'utilisateur est admin
Security::requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    Response::methodNotAllowed();
}

// Récupérer le chemin de l'image
$input = getJsonInput();
$imagePath = $input['path'] ?? '';

if (empty($imagePath)) {
    Response::validationError(['path' => ['Le chemin de l\'image est requis']]);
}

// Vérifier que le fichier existe
$fullPath = __DIR__ . '/../../../' . $imagePath;
if (!file_exists($fullPath)) {
    Response::notFound('Image non trouvée');
}

// Supprimer l'image principale
if (!unlink($fullPath)) {
    Response::serverError('Impossible de supprimer l\'image');
}

// Supprimer la miniature si elle existe
$filename = basename($imagePath);
$thumbPath = dirname($fullPath) . '/thumb_' . $filename;
if (file_exists($thumbPath)) {
    @unlink($thumbPath);
}

Response::success(null, 'Image supprimée avec succès');

