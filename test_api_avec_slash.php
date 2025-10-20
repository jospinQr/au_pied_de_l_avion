<?php
/**
 * Test avec le slash final
 */

echo "========== TEST AVEC SLASH FINAL ==========\n\n";

// Connexion
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://localhost/AuPiedAvion/backend/api/auth/login.php');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
    'username' => 'superadmin',
    'password' => 'SuperAdmin2024!'
]));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_COOKIEJAR, 'cookies.txt');

$response = curl_exec($ch);
curl_close($ch);

echo "✅ Connexion OK\n\n";

// Création avec SLASH FINAL
$chambreData = [
    'numero_chambre' => 'TEST-SLASH-' . time(),
    'nom' => 'Test avec Slash',
    'description' => 'Test correction',
    'capacite' => 2,
    'prix_nuit' => 100.00,
    'statut' => 'disponible',
    'equipements' => ['wifi'],
    'superficie' => 20,
    'lit_type' => 'double',
    'vue_type' => 'jardin'
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://localhost/AuPiedAvion/backend/api/chambres/');  // AVEC SLASH
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($chambreData));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_COOKIEFILE, 'cookies.txt');
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);  // Suivre les redirections

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP Code: $httpCode\n\n";

$jsonResponse = json_decode($response, true);

echo "========== ANALYSE ==========\n";
if ($jsonResponse) {
    echo "Success: " . ($jsonResponse['success'] ? 'true' : 'false') . "\n";
    echo "Status: " . $jsonResponse['status'] . "\n";
    echo "Message: " . $jsonResponse['message'] . "\n\n";
    
    if (isset($jsonResponse['data'])) {
        echo "Type de data: " . gettype($jsonResponse['data']) . "\n";
        echo "Est un array: " . (is_array($jsonResponse['data']) ? 'OUI' : 'NON') . "\n";
        
        if (is_array($jsonResponse['data']) && isset($jsonResponse['data']['id'])) {
            echo "✅ ✅ ✅ data['id'] = " . $jsonResponse['data']['id'] . "\n";
            echo "✅ ✅ ✅ C'EST UN OBJET CHAMBRE, PAS UN ARRAY!\n";
        } else if (is_array($jsonResponse['data']) && isset($jsonResponse['data'][0])) {
            echo "❌ C'est un array de chambres (data[0] existe)\n";
            echo "Nombre d'éléments: " . count($jsonResponse['data']) . "\n";
        }
    }
} else {
    echo "❌ Réponse non JSON\n";
    echo "Réponse brute: " . substr($response, 0, 200) . "\n";
}

echo "\nRéponse complète:\n";
echo json_encode($jsonResponse, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";

// Nettoyer
if (file_exists('cookies.txt')) {
    unlink('cookies.txt');
}
?>






