<?php
/**
 * Script de test pour diagnostiquer la suppression de chambres
 */

// Configuration
$baseUrl = 'http://localhost/AuPiedAvion/backend';
$testChambreId = 24; // ID de la chambre à supprimer

echo "<h2>🧪 Test de suppression de chambre ID: $testChambreId</h2>";

// Test 1: Vérifier si la chambre existe
echo "<h3>1. Vérification de l'existence de la chambre</h3>";
$checkUrl = "$baseUrl/api/chambres/?id=$testChambreId";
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
    echo "<p style='color: red;'>❌ La chambre n'existe pas ou erreur de récupération</p>";
    exit;
}

echo "<p style='color: green;'>✅ La chambre existe</p>";

// Test 2: Test de suppression avec DELETE
echo "<h3>2. Test de suppression avec méthode DELETE</h3>";
$deleteUrl = "$baseUrl/api/chambres/?id=$testChambreId";
echo "URL: $deleteUrl<br>";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $deleteUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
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

// Test 4: Vérification des logs Apache
echo "<h3>4. Informations de débogage</h3>";
echo "<p>Vérifiez les logs Apache dans :</p>";
echo "<ul>";
echo "<li>C:\\xampp\\apache\\logs\\error.log</li>";
echo "<li>C:\\xampp\\apache\\logs\\access.log</li>";
echo "</ul>";

echo "<h3>5. Test de l'endpoint de suppression direct</h3>";
$directDeleteUrl = "$baseUrl/api/chambres/delete.php?id=$testChambreId";
echo "URL directe: $directDeleteUrl<br>";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $directDeleteUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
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
    echo "<p style='color: green;'>✅ Suppression réussie avec endpoint direct</p>";
} else {
    echo "<p style='color: red;'>❌ Erreur avec endpoint direct: $httpCode</p>";
}
?>