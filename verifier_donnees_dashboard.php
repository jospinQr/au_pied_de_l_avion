<?php
require_once 'backend/config/database.php';

echo "==========================================\n";
echo "   VÉRIFICATION DONNÉES DASHBOARD\n";
echo "==========================================\n\n";

try {
    $database = new Database();
    $conn = $database->getConnection();
    
    // Compter les chambres
    echo "📊 CHAMBRES:\n";
    $stmt = $conn->query("SELECT COUNT(*) as total FROM chambres");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "  Total: " . $result['total'] . " chambre(s)\n";
    
    if ($result['total'] > 0) {
        $stmt = $conn->query("SELECT id, nom, statut FROM chambres LIMIT 5");
        $chambres = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo "  Exemples:\n";
        foreach ($chambres as $c) {
            echo "    - ID: {$c['id']}, Nom: {$c['nom']}, Statut: {$c['statut']}\n";
        }
    }
    
    echo "\n";
    
    // Compter les réservations
    echo "📊 RÉSERVATIONS:\n";
    $stmt = $conn->query("SELECT COUNT(*) as total FROM reservations");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "  Total: " . $result['total'] . " réservation(s)\n";
    
    if ($result['total'] > 0) {
        $stmt = $conn->query("SELECT id, nom_client, statut, date_debut FROM reservations LIMIT 5");
        $reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo "  Exemples:\n";
        foreach ($reservations as $r) {
            echo "    - ID: {$r['id']}, Client: {$r['nom_client']}, Statut: {$r['statut']}, Date: {$r['date_debut']}\n";
        }
    }
    
    echo "\n";
    
    // Compter les salles
    echo "📊 SALLES:\n";
    $stmt = $conn->query("SELECT COUNT(*) as total FROM salles");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "  Total: " . $result['total'] . " salle(s)\n";
    
    echo "\n==========================================\n";
    
} catch (Exception $e) {
    echo "❌ ERREUR: " . $e->getMessage() . "\n";
}
?>






