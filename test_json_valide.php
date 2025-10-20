<?php
/**
 * Tester si le JSON retourné est valide
 */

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
curl_exec($ch);
curl_close($ch);

// Création de chambre
$chambreData = [
    'numero_chambre' => 'JSON-TEST-' . time(),
    'nom' => 'Test Validation JSON',
    'description' => 'Test',
    'capacite' => 2,
    'prix_nuit' => 100.00,
    'statut' => 'disponible',
    'equipements' => ['wifi'],
    'superficie' => 20,
    'lit_type' => 'double',
    'vue_type' => 'jardin'
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://localhost/AuPiedAvion/backend/api/chambres/');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($chambreData));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_COOKIEFILE, 'cookies.txt');

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "==========================================\n";
echo "   TEST DE VALIDATION JSON\n";
echo "==========================================\n\n";

echo "HTTP Code: $httpCode\n\n";

echo "Réponse brute:\n";
echo "---START---\n";
echo $response;
echo "\n---END---\n\n";

// Vérifier le JSON
echo "==========================================\n";
echo "   VALIDATION JSON\n";
echo "==========================================\n\n";

$decoded = json_decode($response, true);

if (json_last_error() === JSON_ERROR_NONE) {
    echo "✅ ✅ ✅ JSON VALIDE!\n\n";
    echo "Contenu:\n";
    echo json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    echo "\n\n";
    
    if (isset($decoded['data']['id'])) {
        echo "✅ ID trouvé: " . $decoded['data']['id'] . "\n";
    }
} else {
    echo "❌ ❌ ❌ JSON INVALIDE!\n\n";
    echo "Erreur JSON: " . json_last_error_msg() . "\n";
    echo "Code erreur: " . json_last_error() . "\n\n";
    
    // Chercher des caractères invisibles
    echo "Premiers 100 caractères (hex):\n";
    echo bin2hex(substr($response, 0, 100)) . "\n\n";
    
    // Vérifier s'il y a du texte avant le JSON
    if (substr($response, 0, 1) !== '{') {
        echo "⚠️ ATTENTION: La réponse ne commence PAS par '{'\n";
        echo "Premier caractère: '" . substr($response, 0, 1) . "' (ASCII: " . ord(substr($response, 0, 1)) . ")\n";
    }
}

// Nettoyer
if (file_exists('cookies.txt')) {
    unlink('cookies.txt');
}
?>






