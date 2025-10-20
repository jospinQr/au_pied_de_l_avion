<?php
/**
 * Test direct de l'API de connexion
 */

echo "===========================================\n";
echo "Test Direct de l'API de Connexion\n";
echo "===========================================\n\n";

// Test 1: Simuler une requête POST à l'API
echo "[Test 1] Simulation de requête POST...\n";

$url = 'http://localhost/AuPiedAvion/backend/api/auth/login.php';
$data = json_encode([
    'username' => 'admin',
    'password' => 'admin123'
]);

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Content-Length: ' . strlen($data)
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

if ($error) {
    echo "✗ Erreur cURL: {$error}\n\n";
    exit(1);
}

echo "Code HTTP: {$httpCode}\n";
echo "Réponse:\n";
echo $response . "\n\n";

// Décoder la réponse
$responseData = json_decode($response, true);

if ($httpCode === 200 && isset($responseData['status']) && $responseData['status'] === 'success') {
    echo "✓ API de connexion fonctionne!\n";
    echo "  User: {$responseData['data']['user']['username']}\n";
    echo "  Role: {$responseData['data']['user']['role']}\n\n";
} else {
    echo "✗ L'API retourne une erreur:\n";
    if (isset($responseData['message'])) {
        echo "  Message: {$responseData['message']}\n";
    }
    echo "\n";
}

// Test 2: Vérifier que les headers sont corrects
echo "[Test 2] Vérification des headers CORS...\n";
$headers = get_headers($url);
echo "Headers de l'API:\n";
foreach ($headers as $header) {
    if (stripos($header, 'Access-Control') !== false || stripos($header, 'Content-Type') !== false) {
        echo "  {$header}\n";
    }
}
echo "\n";

// Test 3: Test avec credentials incorrects
echo "[Test 3] Test avec identifiants incorrects...\n";
$wrongData = json_encode([
    'username' => 'admin',
    'password' => 'wrongpassword'
]);

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $wrongData);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Content-Length: ' . strlen($wrongData)
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$responseData = json_decode($response, true);
echo "Code HTTP: {$httpCode}\n";

if ($httpCode === 401) {
    echo "✓ L'API rejette correctement les mauvais identifiants\n\n";
} else {
    echo "⚠️  Code HTTP inattendu pour des identifiants incorrects\n\n";
}

// Test 4: Vérifier bootstrap.php
echo "[Test 4] Vérification du fichier bootstrap.php...\n";
if (file_exists(__DIR__ . '/backend/api/bootstrap.php')) {
    echo "✓ bootstrap.php existe\n";
    
    // Vérifier le contenu
    $content = file_get_contents(__DIR__ . '/backend/api/bootstrap.php');
    if (strpos($content, 'session_start') !== false) {
        echo "✓ Sessions activées dans bootstrap.php\n";
    }
    if (strpos($content, 'Access-Control') !== false) {
        echo "✓ Headers CORS configurés\n";
    }
} else {
    echo "✗ bootstrap.php introuvable!\n";
}

echo "\n===========================================\n";
echo "Fin des tests\n";
echo "===========================================\n";
?>








