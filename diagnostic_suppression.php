<?php
/**
 * Diagnostic complet pour les problèmes de suppression
 */

echo "<h1>🔧 Diagnostic des problèmes de suppression</h1>";

echo "<h2>1. 📋 Informations système</h2>";
echo "<p><strong>PHP Version:</strong> " . phpversion() . "</p>";
echo "<p><strong>Serveur:</strong> " . $_SERVER['SERVER_SOFTWARE'] . "</p>";
echo "<p><strong>Méthode HTTP actuelle:</strong> " . $_SERVER['REQUEST_METHOD'] . "</p>";
echo "<p><strong>URL actuelle:</strong> " . $_SERVER['REQUEST_URI'] . "</p>";

echo "<h2>2. 🧪 Test de l'API de suppression de chambres</h2>";

// Test direct de l'API
$testId = 24; // ID de test
$baseUrl = 'http://localhost/AuPiedAvion/backend';

echo "<h3>Test avec ID: $testId</h3>";

// Test GET (vérifier existence)
echo "<h4>a) Vérification existence (GET)</h4>";
$getUrl = "$baseUrl/api/chambres/?id=$testId";
echo "URL: $getUrl<br>";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $getUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Accept: application/json']);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "Code HTTP: $httpCode<br>";
echo "Réponse: " . htmlspecialchars(substr($response, 0, 500)) . "<br>";

if ($httpCode === 200) {
    echo "<p style='color: green;'>✅ La chambre existe</p>";
} else {
    echo "<p style='color: red;'>❌ Problème avec la chambre (Code: $httpCode)</p>";
    echo "<p>Essayez avec un autre ID ou créez une chambre de test.</p>";
}

// Test DELETE
echo "<h4>b) Test suppression (DELETE)</h4>";
$deleteUrl = "$baseUrl/api/chambres/?id=$testId";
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
    echo "<p style='color: green;'>✅ Suppression réussie</p>";
} else {
    echo "<p style='color: red;'>❌ Erreur de suppression (Code: $httpCode)</p>";
}

// Test avec POST override
echo "<h4>c) Test suppression avec POST override</h4>";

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
    echo "<p style='color: green;'>✅ Suppression réussie avec override</p>";
} else {
    echo "<p style='color: red;'>❌ Erreur avec override (Code: $httpCode)</p>";
}

echo "<h2>3. 🔍 Vérification des fichiers critiques</h2>";

$files = [
    'backend/api/chambres/index.php' => 'Fichier principal API chambres',
    'backend/controllers/ChambreController.php' => 'Contrôleur chambres',
    'backend/models/Chambre.php' => 'Modèle chambres',
    'backend/utils/Response.php' => 'Classe Response',
    'backend/api/chambres/images.php' => 'API images'
];

foreach ($files as $file => $description) {
    if (file_exists($file)) {
        echo "<p style='color: green;'>✅ $description: $file</p>";
    } else {
        echo "<p style='color: red;'>❌ Manquant: $file</p>";
    }
}

echo "<h2>4. 📝 Recommandations</h2>";
echo "<ul>";
echo "<li><strong>Si DELETE fonctionne :</strong> Le problème vient du frontend (httpClient.js)</li>";
echo "<li><strong>Si DELETE ne fonctionne pas :</strong> Le problème vient du backend (API ou routing)</li>";
echo "<li><strong>Si POST override fonctionne :</strong> Utilisez cette méthode dans le frontend</li>";
echo "</ul>";

echo "<h2>5. 🛠️ Solutions possibles</h2>";
echo "<ol>";
echo "<li><strong>Corriger le routing Apache</strong> pour supporter DELETE</li>";
echo "<li><strong>Modifier le frontend</strong> pour utiliser POST + override</li>";
echo "<li><strong>Vérifier les permissions</strong> de la base de données</li>";
echo "<li><strong>Ajouter des logs</strong> pour tracer l'erreur exacte</li>";
echo "</ol>";

echo "<p><a href='voir_logs_erreur_delete.php' target='_blank'>📋 Voir les logs d'erreur en temps réel</a></p>";
?>
