<?php
echo "==========================================\n";
echo "   TEST API DASHBOARD\n";
echo "==========================================\n\n";

// Test 1: API Chambres
echo "📊 Test API Chambres:\n";
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://localhost/AuPiedAvion/backend/api/chambres/');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "  HTTP Code: $httpCode\n";
$data = json_decode($response, true);
if ($data) {
    echo "  Success: " . ($data['success'] ? 'true' : 'false') . "\n";
    echo "  Data type: " . gettype($data['data']) . "\n";
    echo "  Nombre d'éléments: " . count($data['data']) . "\n";
} else {
    echo "  ❌ Erreur de parsing JSON\n";
    echo "  Réponse: " . substr($response, 0, 200) . "\n";
}

echo "\n";

// Test 2: API Réservations
echo "📊 Test API Réservations:\n";
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://localhost/AuPiedAvion/backend/api/reservations/');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "  HTTP Code: $httpCode\n";
$data = json_decode($response, true);
if ($data) {
    echo "  Success: " . ($data['success'] ? 'true' : 'false') . "\n";
    echo "  Data type: " . gettype($data['data']) . "\n";
    echo "  Nombre d'éléments: " . count($data['data']) . "\n";
} else {
    echo "  ❌ Erreur de parsing JSON\n";
    echo "  Réponse: " . substr($response, 0, 200) . "\n";
}

echo "\n==========================================\n";
?>






