<?php
/**
 * Page d'accueil de l'API AuPiedAvion
 */

echo "<!DOCTYPE html>";
echo "<html lang='fr'>";
echo "<head>";
echo "<meta charset='UTF-8'>";
echo "<meta name='viewport' content='width=device-width, initial-scale=1.0'>";
echo "<title>API AuPiedAvion</title>";
echo "<style>";
echo "body { font-family: Arial, sans-serif; margin: 40px; background: #f5f5f5; }";
echo ".container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }";
echo "h1 { color: #2c3e50; border-bottom: 3px solid #3498db; padding-bottom: 10px; }";
echo ".status { padding: 10px; margin: 10px 0; border-radius: 5px; }";
echo ".success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }";
echo ".error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }";
echo ".info { background: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; }";
echo "a { color: #3498db; text-decoration: none; }";
echo "a:hover { text-decoration: underline; }";
echo ".endpoint { background: #f8f9fa; padding: 10px; margin: 5px 0; border-left: 4px solid #3498db; }";
echo "</style>";
echo "</head>";
echo "<body>";

echo "<div class='container'>";
echo "<h1>🏨 API AuPiedAvion</h1>";

// Test de connexion à la base de données
echo "<h2>📊 Statut du système</h2>";

try {
    require_once 'config/database.php';
    $db = new Database();
    $pdo = $db->getConnection();
    echo "<div class='status success'>✅ Connexion à la base de données : OK</div>";
} catch (Exception $e) {
    echo "<div class='status error'>❌ Erreur base de données : " . htmlspecialchars($e->getMessage()) . "</div>";
}

// Test des modèles
echo "<h2>🔧 Test des modèles</h2>";

$models = ['Chambre', 'Salle', 'Reservation', 'User'];
foreach ($models as $model) {
    try {
        require_once "models/{$model}.php";
        $instance = new $model();
        echo "<div class='status success'>✅ Modèle {$model} : OK</div>";
    } catch (Exception $e) {
        echo "<div class='status error'>❌ Erreur modèle {$model} : " . htmlspecialchars($e->getMessage()) . "</div>";
    }
}

echo "<h2>🌐 Endpoints disponibles</h2>";

echo "<h3>Authentification</h3>";
echo "<div class='endpoint'><strong>POST</strong> /api/auth/login - Connexion admin</div>";
echo "<div class='endpoint'><strong>POST</strong> /api/auth/logout - Déconnexion</div>";
echo "<div class='endpoint'><strong>GET</strong> /api/auth/me - Utilisateur connecté</div>";

echo "<h3>Chambres</h3>";
echo "<div class='endpoint'><strong>GET</strong> /api/chambres - Liste des chambres</div>";
echo "<div class='endpoint'><strong>GET</strong> /api/chambres/available - Chambres disponibles</div>";
echo "<div class='endpoint'><strong>POST</strong> /api/chambres/create - Créer une chambre (admin)</div>";

echo "<h3>Salles</h3>";
echo "<div class='endpoint'><strong>GET</strong> /api/salles - Liste des salles</div>";
echo "<div class='endpoint'><strong>GET</strong> /api/salles/available - Salles disponibles</div>";
echo "<div class='endpoint'><strong>POST</strong> /api/salles/create - Créer une salle (admin)</div>";

echo "<h3>Réservations</h3>";
echo "<div class='endpoint'><strong>GET</strong> /api/reservations - Liste des réservations</div>";
echo "<div class='endpoint'><strong>POST</strong> /api/reservations/create - Créer une réservation</div>";
echo "<div class='endpoint'><strong>GET</strong> /api/reservations/confirm - Confirmer une réservation</div>";

echo "<h2>🧪 Tests rapides</h2>";
echo "<p><a href='test_api.php' target='_blank'>🔗 Page de test complète</a></p>";
echo "<p><a href='api/chambres' target='_blank'>🔗 Test API Chambres</a></p>";
echo "<p><a href='api/salles' target='_blank'>🔗 Test API Salles</a></p>";

echo "<h2>📝 Instructions</h2>";
echo "<div class='status info'>";
echo "<strong>1.</strong> Assurez-vous que la base de données est créée avec le fichier database/schema.sql<br>";
echo "<strong>2.</strong> Utilisez Postman ou cURL pour tester les endpoints<br>";
echo "<strong>3.</strong> Les identifiants admin par défaut sont : admin / admin123<br>";
echo "</div>";

echo "</div>";
echo "</body>";
echo "</html>";
?>
