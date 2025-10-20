<?php
/**
 * Test verbose de la création de chambre
 */

error_log("========== DÉBUT CREATE_TEST_VERBOSE ==========");

require_once __DIR__ . '/../bootstrap.php';
error_log("Bootstrap chargé");

require_once __DIR__ . '/../../controllers/ChambreController.php';
error_log("ChambreController chargé");

// Vérifier que c'est bien une requête POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    error_log("Méthode non autorisée: " . $_SERVER['REQUEST_METHOD']);
    Response::methodNotAllowed();
}

error_log("Méthode POST confirmée");

// Créer le contrôleur
error_log("Création du contrôleur...");
$controller = new ChambreController();
error_log("Contrôleur créé");

// Récupérer le payload
error_log("Récupération du payload...");
$payload = getJsonInput();
error_log("Payload reçu: " . json_encode($payload));

// Appeler la méthode store
error_log("Appel de controller->store()...");
$result = $controller->store($payload);
error_log("store() terminé");

error_log("========== FIN CREATE_TEST_VERBOSE ==========");
?>






