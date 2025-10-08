<?php
/**
 * Endpoint de test pour créer une chambre sans authentification
 * À utiliser uniquement pour les tests de développement
 */

require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../../controllers/ChambreController.php';

// Vérifier que nous sommes en mode DEBUG
if (!defined('DEBUG') || !DEBUG) {
    Response::forbidden('Endpoint de test non disponible en production');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    Response::methodNotAllowed();
}

$controller = new ChambreController();
$payload = getJsonInput();

// Données par défaut si non fournies
$defaultData = [
    'nom' => 'Chambre Test',
    'description' => 'Chambre créée via endpoint de test',
    'capacite' => 2,
    'prix_nuit' => 95.00,
    'image_url' => '/assets/images/test.jpg',
    'statut' => 'disponible',
    'equipements' => ['WiFi', 'TV', 'Climatisation'],
    'superficie' => 25,
    'lit_type' => 'double',
    'vue_type' => 'jardin'
];

$payload = array_merge($defaultData, $payload);

// Valider les données
$validator = new Validator();
if (!$validator->validateChambre($payload) || $validator->fails()) {
    Response::validationError($validator->errors());
}

// Préparer les données
$payload['equipements'] = isset($payload['equipements']) ? json_encode($payload['equipements']) : null;

// Créer la chambre
$chambreModel = new Chambre();
$result = $chambreModel->create($payload);

if (!$result) {
    Response::serverError('Erreur lors de la création de la chambre');
}

// Récupérer la chambre créée
$newId = $GLOBALS['db']->lastInsertId();
$createdChambre = $chambreModel->findById($newId);

Response::created($createdChambre, 'Chambre créée avec succès (mode test)');
?>
