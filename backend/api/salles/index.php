<?php
require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../../controllers/SalleController.php';

$controller = new SalleController();

switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        // Si un ID est fourni, récupérer une salle spécifique
        if (isset($_GET['id'])) {
            $controller->show($_GET['id']);
        } else {
            $controller->index($_GET);
        }
        break;
        
    case 'POST':
        $payload = getJsonInput();
        $controller->store($payload);
        break;
        
    case 'PUT':
        // Mise à jour d'une salle
        if (!isset($_GET['id'])) {
            Response::validationError(['id' => ['ID requis pour la mise à jour']]);
        }
        $payload = getJsonInput();
        $controller->update($_GET['id'], $payload);
        break;
        
    case 'DELETE':
        // Suppression d'une salle
        if (!isset($_GET['id'])) {
            Response::validationError(['id' => ['ID requis pour la suppression']]);
        }
        $controller->destroy($_GET['id']);
        break;
        
    default:
        Response::methodNotAllowed();
}
