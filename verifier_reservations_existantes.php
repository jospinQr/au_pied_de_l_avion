<?php
require_once 'backend/config/database.php';

echo "==========================================\n";
echo "   VÉRIFICATION RÉSERVATIONS EXISTANTES\n";
echo "==========================================\n\n";

try {
    $database = new Database();
    $conn = $database->getConnection();
    
    // Compter les réservations
    $stmt = $conn->query("SELECT COUNT(*) as total FROM reservations");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    echo "Nombre total de réservations: " . $result['total'] . "\n\n";
    
    if ($result['total'] > 0) {
        echo "Liste des réservations:\n";
        echo str_repeat("-", 100) . "\n";
        
        $stmt = $conn->query("
            SELECT 
                id,
                type,
                COALESCE(chambre_id, salle_id) as resource_id,
                nom_client,
                date_debut,
                date_fin,
                statut
            FROM reservations
            ORDER BY date_debut DESC
            LIMIT 10
        ");
        
        $reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($reservations as $resa) {
            echo sprintf(
                "ID: %-3d | Type: %-8s | Resource: %-3d | Client: %-20s | %s → %s | Statut: %s\n",
                $resa['id'],
                $resa['type'],
                $resa['resource_id'],
                substr($resa['nom_client'], 0, 20),
                $resa['date_debut'],
                $resa['date_fin'],
                $resa['statut']
            );
        }
        
        echo "\n";
        echo "⚠️  Il existe des réservations qui peuvent causer des conflits.\n";
        echo "\nPour supprimer les réservations de test:\n";
        echo "  DELETE FROM reservations WHERE statut = 'en_attente';\n";
        
    } else {
        echo "✅ Aucune réservation existante - Pas de conflit possible.\n";
    }
    
} catch (Exception $e) {
    echo "❌ ERREUR: " . $e->getMessage() . "\n";
}
?>






