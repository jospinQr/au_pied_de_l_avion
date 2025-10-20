<?php
/**
 * Script de test pour diagnostiquer la suppression d'images
 */

// Configuration
$baseUrl = 'http://localhost/AuPiedAvion/backend';
$testImageId = 1; // ID de l'image à supprimer (changez selon vos données)

echo "<h2>🧪 Test de suppression d'image ID: $testImageId</h2>";

// Test 1: Vérifier si l'image existe
echo "<h3>1. Vérification de l'existence de l'image</h3>";
$checkUrl = "$baseUrl/api/chambres/images.php?id=$testImageId";
echo "URL: $checkUrl<br>";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $checkUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Accept: application/json'
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "Code HTTP: $httpCode<br>";
echo "Réponse: " . htmlspecialchars($response) . "<br>";

if ($httpCode !== 200) {
    echo "<p style='color: red;'>❌ L'image n'existe pas ou erreur de récupération</p>";
    exit;
}

echo "<p style='color: green;'>✅ L'image existe</p>";

// Test 2: Test de suppression avec DELETE
echo "<h3>2. Test de suppression avec méthode DELETE</h3>";
$deleteUrl = "$baseUrl/api/chambres/images.php";
echo "URL: $deleteUrl<br>";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $deleteUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['id' => $testImageId]));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Accept: application/json',
    'Content-Type: application/json'
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

echo "Code HTTP: $httpCode<br>";
if ($error) {
    echo "Erreur cURL: $error<br>";
}
echo "Réponse: " . htmlspecialchars($response) . "<br>";

if ($httpCode === 200) {
    echo "<p style='color: green;'>✅ Suppression réussie avec DELETE</p>";
} else {
    echo "<p style='color: red;'>❌ Erreur avec DELETE: $httpCode</p>";
}

// Test 3: Test de suppression avec POST + X-HTTP-Method-Override
echo "<h3>3. Test de suppression avec POST + X-HTTP-Method-Override</h3>";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $deleteUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['id' => $testImageId]));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Accept: application/json',
    'Content-Type: application/json',
    'X-HTTP-Method-Override: DELETE'
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

echo "Code HTTP: $httpCode<br>";
if ($error) {
    echo "Erreur cURL: $error<br>";
}
echo "Réponse: " . htmlspecialchars($response) . "<br>";

if ($httpCode === 200) {
    echo "<p style='color: green;'>✅ Suppression réussie avec POST override</p>";
} else {
    echo "<p style='color: red;'>❌ Erreur avec POST override: $httpCode</p>";
}

echo "<h3>4. Informations de débogage</h3>";
echo "<p>Si vous obtenez des erreurs, vérifiez :</p>";
echo "<ul>";
echo "<li>Les logs Apache dans C:\\xampp\\apache\\logs\\error.log</li>";
echo "<li>Les logs PHP dans C:\\xampp\\php\\logs\\php_error_log</li>";
echo "<li>Que l'ID de l'image existe vraiment en base de données</li>";
echo "</ul>";
?>
