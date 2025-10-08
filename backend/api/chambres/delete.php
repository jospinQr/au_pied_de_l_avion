<?php
require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../../controllers/ChambreController.php';

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE' && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    Response::methodNotAllowed();
}

$controller = new ChambreController();
$id = $_GET['id'] ?? null;
if (!$id) { Response::validationError(['id' => ['id requis']]); }
$controller->destroy($id);
