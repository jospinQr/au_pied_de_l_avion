<?php
require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../../controllers/AuthController.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    Response::methodNotAllowed();
}

$controller = new AuthController();
$controller->logout();
