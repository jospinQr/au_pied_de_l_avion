<?php
/**
 * Test pour voir exactement ce que l'API retourne
 */

// Démarrer la session pour simuler une connexion
session_start();

// D'abord, se connecter
echo "========== ÉTAPE 1: CONNEXION ==========\n";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://localhost/AuPiedAvion/backend/api/auth/login.php');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
    'username' => 'superadmin',
    'password' => 'SuperAdmin2024!'
]));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HEADER, true);
curl_setopt($ch, CURLOPT_COOKIEJAR, 'cookies.txt');

$response = curl_exec($ch);
$headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
$headers = substr($response, 0, $headerSize);
$body = substr($response, $headerSize);

echo "Headers:\n$headers\n";
echo "Body:\n$body\n\n";
curl_close($ch);

// Ensuite, créer une chambre
echo "========== ÉTAPE 2: CRÉATION CHAMBRE ==========\n";

$chambreData = [
    'numero_chambre' => 'PHP-CURL-' . time(),
    'nom' => 'Chambre Test PHP Curl',
    'description' => 'Test direct depuis PHP',
    'capacite' => 2,
    'prix_nuit' => 125.00,
    'statut' => 'disponible',
    'equipements' => ['wifi', 'tv'],
    'superficie' => 28,
    'lit_type' => 'double',
    'vue_type' => 'jardin'
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://localhost/AuPiedAvion/backend/api/chambres');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($chambreData));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HEADER, true);
curl_setopt($ch, CURLOPT_COOKIEFILE, 'cookies.txt');

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
$headers = substr($response, 0, $headerSize);
$body = substr($response, $headerSize);

echo "HTTP Code: $httpCode\n\n";
echo "Headers:\n$headers\n";
echo "Body (raw):\n$body\n\n";

// Parser le JSON
$jsonResponse = json_decode($body, true);

echo "========== ANALYSE DE LA RÉPONSE ==========\n";
echo "Type de réponse: " . gettype($jsonResponse) . "\n";
echo "Clés: " . implode(', ', array_keys($jsonResponse ?: [])) . "\n\n";

if (isset($jsonResponse['data'])) {
    echo "Type de 'data': " . gettype($jsonResponse['data']) . "\n";
    echo "Est un array: " . (is_array($jsonResponse['data']) ? 'OUI' : 'NON') . "\n";
    echo "Est vide: " . (empty($jsonResponse['data']) ? 'OUI' : 'NON') . "\n";
    
    if (is_array($jsonResponse['data'])) {
        echo "Nombre d'éléments: " . count($jsonResponse['data']) . "\n";
        
        if (isset($jsonResponse['data'][0])) {
            echo "Premier élément (data[0]): " . json_encode($jsonResponse['data'][0]) . "\n";
        }
        
        if (isset($jsonResponse['data']['id'])) {
            echo "data['id']: " . $jsonResponse['data']['id'] . "\n";
        } else {
            echo "data['id']: NON DÉFINI\n";
        }
    }
}

echo "\nRéponse formatée:\n";
echo json_encode($jsonResponse, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";

curl_close($ch);

// Nettoyer
if (file_exists('cookies.txt')) {
    unlink('cookies.txt');
}
?>






