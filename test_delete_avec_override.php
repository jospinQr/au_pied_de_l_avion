<?php
/**
 * Test de suppression avec X-HTTP-Method-Override
 */

echo "==========================================\n";
echo "   TEST DELETE avec Override Header\n";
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

// Créer une chambre de test
echo "1. Création d'une chambre de test...\n";
$chambreData = [
    'numero_chambre' => 'OVERRIDE-' . time(),
    'nom' => 'Chambre Override Test',
    'description' => 'Test',
    'capacite' => 1,
    'prix_nuit' => 50.00,
    'statut' => 'disponible',
    'equipements' => ['wifi'],
    'superficie' => 15,
    'lit_type' => 'simple',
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
curl_close($ch);

$data = json_decode($response, true);
$chambreId = $data['data']['id'] ?? null;

if ($chambreId) {
    echo "  ✅ Chambre créée avec ID: $chambreId\n\n";
} else {
    echo "  ❌ Erreur lors de la création\n";
    exit(1);
}

// Supprimer avec POST + X-HTTP-Method-Override: DELETE
echo "2. Suppression avec X-HTTP-Method-Override...\n";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://localhost/AuPiedAvion/backend/api/chambres/' . $chambreId);
curl_setopt($ch, CURLOPT_POST, true);  // Utilise POST
curl_setopt($ch, CURLOPT_POSTFIELDS, '{}');
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'X-HTTP-Method-Override: DELETE'  // Mais indique que c'est un DELETE
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_COOKIEFILE, 'cookies.txt');
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "  HTTP Code: $httpCode\n";

if ($httpCode == 200) {
    echo "  ✅ ✅ ✅ SUPPRESSION RÉUSSIE!\n";
    echo "  Réponse: $response\n";
} else {
    echo "  ❌ Erreur $httpCode\n";
    echo "  Réponse: $response\n";
}

echo "\n";

// Vérifier dans la base
echo "3. Vérification dans la base de données...\n";
require_once 'backend/config/database.php';
$database = new Database();
$conn = $database->getConnection();

$stmt = $conn->prepare("SELECT COUNT(*) as cnt FROM chambres WHERE id = :id");
$stmt->bindParam(':id', $chambreId);
$stmt->execute();
$result = $stmt->fetch(PDO::FETCH_ASSOC);

if ($result['cnt'] == 0) {
    echo "  ✅ ✅ ✅ Chambre bien supprimée de la base!\n";
} else {
    echo "  ⚠️ La chambre existe encore!\n";
}

echo "\n==========================================\n";

@unlink('cookies.txt');
?>

