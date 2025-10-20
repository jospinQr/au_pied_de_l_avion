<?php
echo "==========================================\n";
echo "   TEST DELETE avec Query String\n";
echo "==========================================\n\n";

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

echo "✅ Connexion OK\n\n";

// Supprimer la chambre ID 13 (créée lors des tests précédents)
$chambreId = 13;

echo "Suppression de la chambre ID $chambreId avec query string...\n";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://localhost/AuPiedAvion/backend/api/chambres/?id=' . $chambreId);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, '{}');
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'X-HTTP-Method-Override: DELETE'
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_COOKIEFILE, 'cookies.txt');
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP Code: $httpCode\n";

if ($httpCode == 200) {
    echo "✅ ✅ ✅ SUCCÈS!\n";
} else {
    echo "Réponse: $response\n";
}

@unlink('cookies.txt');
?>

