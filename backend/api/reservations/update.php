<?php
require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../../controllers/ReservationController.php';

if ($_SERVER['REQUEST_METHOD'] !== 'PUT' && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    Response::methodNotAllowed();
}

$controller = new ReservationController();
$payload = getJsonInput();
$id = $_GET['id'] ?? ($payload['id'] ?? null);
if (!$id) { Response::validationError(['id' => ['id requis']]); }
$controller->update($id, $payload);
