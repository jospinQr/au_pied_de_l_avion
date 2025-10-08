<?php
/**
 * Script de test simple pour l'API
 * AuPiedAvion - Centre d'accueil / Hôtel
 */

echo "<h1>Test API AuPiedAvion</h1>";

// Test de connexion à la base de données
try {
    require_once 'config/database.php';
    $db = new Database();
    $pdo = $db->getConnection();
    echo "<p style='color: green;'>✅ Connexion à la base de données : OK</p>";
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Erreur base de données : " . $e->getMessage() . "</p>";
}

// Test des modèles
try {
    require_once 'models/Chambre.php';
    $chambre = new Chambre();
    echo "<p style='color: green;'>✅ Modèle Chambre : OK</p>";
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Erreur modèle Chambre : " . $e->getMessage() . "</p>";
}

try {
    require_once 'models/Salle.php';
    $salle = new Salle();
    echo "<p style='color: green;'>✅ Modèle Salle : OK</p>";
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Erreur modèle Salle : " . $e->getMessage() . "</p>";
}

try {
    require_once 'models/Reservation.php';
    $reservation = new Reservation();
    echo "<p style='color: green;'>✅ Modèle Reservation : OK</p>";
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Erreur modèle Reservation : " . $e->getMessage() . "</p>";
}

try {
    require_once 'models/User.php';
    $user = new User();
    echo "<p style='color: green;'>✅ Modèle User : OK</p>";
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Erreur modèle User : " . $e->getMessage() . "</p>";
}

echo "<h2>URLs de test de l'API :</h2>";
echo "<h3>Authentification :</h3>";
echo "<ul>";
echo "<li><strong>POST</strong> /api/auth/login - Connexion admin</li>";
echo "<li><strong>POST</strong> /api/auth/logout - Déconnexion</li>";
echo "<li><strong>GET</strong> /api/auth/me - Utilisateur connecté</li>";
echo "</ul>";

echo "<h3>Chambres :</h3>";
echo "<ul>";
echo "<li><strong>GET</strong> /api/chambres - Liste des chambres</li>";
echo "<li><strong>GET</strong> /api/chambres/available?date_debut=2024-01-01&date_fin=2024-01-02 - Chambres disponibles</li>";
echo "<li><strong>POST</strong> /api/chambres/create - Créer une chambre (admin)</li>";
echo "<li><strong>PUT</strong> /api/chambres/update?id=1 - Modifier une chambre (admin)</li>";
echo "<li><strong>DELETE</strong> /api/chambres/delete?id=1 - Supprimer une chambre (admin)</li>";
echo "</ul>";

echo "<h3>Salles :</h3>";
echo "<ul>";
echo "<li><strong>GET</strong> /api/salles - Liste des salles</li>";
echo "<li><strong>GET</strong> /api/salles/available?date_debut=2024-01-01&date_fin=2024-01-01 - Salles disponibles</li>";
echo "<li><strong>POST</strong> /api/salles/create - Créer une salle (admin)</li>";
echo "<li><strong>PUT</strong> /api/salles/update?id=1 - Modifier une salle (admin)</li>";
echo "<li><strong>DELETE</strong> /api/salles/delete?id=1 - Supprimer une salle (admin)</li>";
echo "</ul>";

echo "<h3>Réservations :</h3>";
echo "<ul>";
echo "<li><strong>GET</strong> /api/reservations - Liste des réservations</li>";
echo "<li><strong>POST</strong> /api/reservations/create - Créer une réservation</li>";
echo "<li><strong>PUT</strong> /api/reservations/update?id=1 - Modifier une réservation (admin)</li>";
echo "<li><strong>DELETE</strong> /api/reservations/delete?id=1 - Supprimer une réservation (admin)</li>";
echo "<li><strong>GET</strong> /api/reservations/confirm?token=xxx - Confirmer une réservation</li>";
echo "</ul>";

echo "<h2>Exemples de données JSON :</h2>";

echo "<h3>Connexion admin :</h3>";
echo "<pre>POST /api/auth/login
{
    \"username\": \"admin\",
    \"password\": \"admin123\"
}</pre>";

echo "<h3>Créer une chambre :</h3>";
echo "<pre>POST /api/chambres/create
{
    \"nom\": \"Chambre Test\",
    \"description\": \"Chambre de test\",
    \"capacite\": 2,
    \"prix_nuit\": 89.00,
    \"statut\": \"disponible\",
    \"equipements\": [\"WiFi\", \"TV\", \"Climatisation\"],
    \"superficie\": 25,
    \"lit_type\": \"double\",
    \"vue_type\": \"jardin\"
}</pre>";

echo "<h3>Créer une réservation :</h3>";
echo "<pre>POST /api/reservations/create
{
    \"type\": \"chambre\",
    \"chambre_id\": 1,
    \"nom_client\": \"Jean Dupont\",
    \"email_client\": \"jean@example.com\",
    \"telephone\": \"0123456789\",
    \"date_debut\": \"2024-01-01 14:00:00\",
    \"date_fin\": \"2024-01-03 11:00:00\",
    \"nombre_personnes\": 2,
    \"commentaires\": \"Réservation de test\"
}</pre>";

echo "<p><strong>Note :</strong> Assurez-vous que la base de données est créée avec le fichier database/schema.sql</p>";
?>
