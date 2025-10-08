<?php
require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../../controllers/ChambreController.php';

$controller = new ChambreController();

switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        $controller->index($_GET);
        break;
    case 'POST':
        $payload = getJsonInput();
        $controller->store($payload);
        break;
    default:
        Response::methodNotAllowed();
}
