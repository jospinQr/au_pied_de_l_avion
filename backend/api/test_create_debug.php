<?php
/**
 * Endpoint de test pour déboguer la création de chambres
 */

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/../models/Chambre.php';

// Forcer le mode debug
header('Content-Type: application/json; charset=utf-8');

$response = [
    'debug' => true,
    'steps' => []
];

try {
    // Étape 1: Vérifier la connexion globale
    $response['steps'][] = [
        'step' => 1,
        'name' => 'Vérification de $GLOBALS[\'db\']',
        'isset' => isset($GLOBALS['db']),
        'type' => isset($GLOBALS['db']) ? gettype($GLOBALS['db']) : 'N/A'
    ];
    
    // Étape 2: Créer un modèle Chambre
    $chambreModel = new Chambre();
    $response['steps'][] = [
        'step' => 2,
        'name' => 'Création du modèle Chambre',
        'success' => true
    ];
    
    // Étape 3: Préparer les données de test
    $testData = [
        'numero_chambre' => 'API-TEST-' . time(),
        'nom' => 'Chambre Test API Debug',
        'description' => 'Test depuis l\'API',
        'capacite' => 2,
        'prix_nuit' => 150.00,
        'image_url' => null,
        'statut' => 'disponible',
        'equipements' => json_encode(['wifi', 'tv']),
        'superficie' => 30,
        'lit_type' => 'double',
        'vue_type' => 'jardin'
    ];
    
    $response['steps'][] = [
        'step' => 3,
        'name' => 'Données préparées',
        'data' => $testData
    ];
    
    // Étape 4: Créer la chambre
    $chambreId = $chambreModel->create($testData);
    
    $response['steps'][] = [
        'step' => 4,
        'name' => 'Création de la chambre',
        'id_returned' => $chambreId,
        'id_type' => gettype($chambreId),
        'id_bool' => (bool)$chambreId
    ];
    
    if (!$chambreId) {
        $response['error'] = 'ID non créé';
        $response['pdo_error'] = $GLOBALS['db']->errorInfo();
        echo json_encode($response, JSON_PRETTY_PRINT);
        exit;
    }
    
    // Étape 5: Récupérer la chambre
    $created = $chambreModel->findById($chambreId);
    
    $response['steps'][] = [
        'step' => 5,
        'name' => 'Récupération de la chambre',
        'result_type' => gettype($created),
        'result_is_array' => is_array($created),
        'result_is_empty' => empty($created),
        'result_bool' => (bool)$created
    ];
    
    if ($created) {
        $response['steps'][] = [
            'step' => 6,
            'name' => 'Détails de la chambre récupérée',
            'keys' => array_keys($created),
            'has_id' => isset($created['id']),
            'id_value' => $created['id'] ?? 'NOT_SET',
            'full_data' => $created
        ];
    } else {
        $response['steps'][] = [
            'step' => 6,
            'name' => 'Détails de la chambre récupérée',
            'error' => 'La chambre n\'a pas pu être récupérée',
            'result_value' => $created
        ];
    }
    
    // Étape 7: Tester Response::created()
    $response['steps'][] = [
        'step' => 7,
        'name' => 'Test de Response::created()',
        'about_to_call' => true
    ];
    
    // Au lieu d'appeler Response::created qui fait exit(), 
    // simulons ce qui se passerait
    $apiResponse = [
        'success' => true,
        'status' => 201,
        'data' => $created,
        'message' => 'Ressource créée avec succès'
    ];
    
    $response['steps'][] = [
        'step' => 8,
        'name' => 'Simulation de la réponse API',
        'api_response' => $apiResponse,
        'data_type' => gettype($apiResponse['data']),
        'data_is_array' => is_array($apiResponse['data']),
        'data_empty' => empty($apiResponse['data'])
    ];
    
    // Étape 9: Nettoyage
    $deleted = $chambreModel->delete($chambreId);
    $response['steps'][] = [
        'step' => 9,
        'name' => 'Nettoyage',
        'deleted' => $deleted
    ];
    
    $response['success'] = true;
    $response['conclusion'] = 'Test terminé avec succès';
    
} catch (Exception $e) {
    $response['success'] = false;
    $response['exception'] = [
        'message' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine(),
        'trace' => $e->getTraceAsString()
    ];
}

echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
?>






