<?php
require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../../controllers/ChambreController.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    Response::methodNotAllowed();
}
$controller = new ChambreController();
$payload = getJsonInput();
$controller->store($payload);
