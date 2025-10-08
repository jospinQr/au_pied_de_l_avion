<?php
require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../../controllers/ReservationController.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    Response::methodNotAllowed();
}

$controller = new ReservationController();
$token = $_GET['token'] ?? null;
if (!$token) { Response::validationError(['token' => ['token requis']]); }
$controller->confirm($token);
