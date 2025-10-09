<?php
require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../../controllers/ChambreController.php';

$controller = new ChambreController();

// Log pour débogage
error_log("=== CHAMBRES INDEX.PHP ===");
error_log("Méthode HTTP: " . $_SERVER['REQUEST_METHOD']);
error_log("REQUEST_URI: " . ($_SERVER['REQUEST_URI'] ?? 'NON DÉFINI'));

switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        // Si un ID est fourni, récupérer une chambre spécifique
        if (isset($_GET['id'])) {
            error_log("→ Appel GET show(id={$_GET['id']})");
            $controller->show($_GET['id']);
        } else {
            error_log("→ Appel GET index()");
            $controller->index($_GET);
        }
        break;
        
    case 'POST':
        error_log("→ Appel POST store()");
        $payload = getJsonInput();
        error_log("Payload reçu: " . json_encode($payload));
        $controller->store($payload);
        break;
        
    case 'PUT':
        // Mise à jour d'une chambre
        if (!isset($_GET['id'])) {
            Response::validationError(['id' => ['ID requis pour la mise à jour']]);
        }
        error_log("→ Appel PUT update(id={$_GET['id']})");
        $payload = getJsonInput();
        $controller->update($_GET['id'], $payload);
        break;
        
    case 'DELETE':
        // Suppression d'une chambre
        if (!isset($_GET['id'])) {
            Response::validationError(['id' => ['ID requis pour la suppression']]);
        }
        error_log("→ Appel DELETE destroy(id={$_GET['id']})");
        $controller->destroy($_GET['id']);
        break;
        
    default:
        error_log("→ Méthode non autorisée: " . $_SERVER['REQUEST_METHOD']);
        Response::methodNotAllowed();
}
