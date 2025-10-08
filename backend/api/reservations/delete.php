<?php
require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../../controllers/ReservationController.php';

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE' && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    Response::methodNotAllowed();
}

$controller = new ReservationController();
$id = $_GET['id'] ?? null;
if (!$id) { Response::validationError(['id' => ['id requis']]); }
$controller->destroy($id);
