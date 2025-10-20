<?php
/**
 * Script simple pour vérifier la base de données
 */
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/config/database.php';

header('Content-Type: text/plain; charset=utf-8');

try {
    $database = new Database();
    $db = $database->getConnection();
    
    echo "=== VÉRIFICATION DE LA BASE DE DONNÉES ===\n\n";
    
    // 1. Vérifier la table chambre_images
    echo "1. Table chambre_images : ";
    $query = "SHOW TABLES LIKE 'chambre_images'";
    $stmt = $db->query($query);
    if ($stmt->rowCount() > 0) {
        echo "✅ EXISTE\n";
    } else {
        echo "❌ N'EXISTE PAS - VOUS DEVEZ APPLIQUER LA MIGRATION !\n";
        echo "\nACTION REQUISE:\n";
        echo "1. Ouvrez http://localhost/phpmyadmin\n";
        echo "2. Sélectionnez la base 'aupiedavion'\n";
        echo "3. Onglet 'SQL'\n";
        echo "4. Copiez le contenu de database/migration_complete.sql\n";
        echo "5. Exécutez\n";
        exit;
    }
    
    // 2. Vérifier la colonne numero_chambre
    echo "2. Colonne numero_chambre : ";
    $query = "SHOW COLUMNS FROM chambres LIKE 'numero_chambre'";
    $stmt = $db->query($query);
    if ($stmt->rowCount() > 0) {
        echo "✅ EXISTE\n";
    } else {
        echo "❌ N'EXISTE PAS - VOUS DEVEZ APPLIQUER LA MIGRATION !\n";
        exit;
    }
    
    // 3. Compter les chambres
    echo "3. Nombre de chambres : ";
    $query = "SELECT COUNT(*) as total FROM chambres";
    $stmt = $db->query($query);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo $result['total'] . "\n";
    
    if ($result['total'] == 0) {
        echo "\n⚠️ Aucune chambre dans la base de données.\n";
        echo "Vous devez d'abord ajouter une chambre avant de tester l'upload d'images.\n";
        exit;
    }
    
    // 4. Afficher la première chambre
    echo "\n4. Première chambre disponible:\n";
    $query = "SELECT id, numero_chambre, nom FROM chambres LIMIT 1";
    $stmt = $db->query($query);
    $chambre = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "   ID: " . $chambre['id'] . "\n";
    echo "   Numéro: " . $chambre['numero_chambre'] . "\n";
    echo "   Nom: " . $chambre['nom'] . "\n";
    
    // 5. Vérifier le dossier uploads
    echo "\n5. Dossier uploads : ";
    $uploadDir = __DIR__ . '/../assets/uploads/chambres/';
    if (file_exists($uploadDir)) {
        if (is_writable($uploadDir)) {
            echo "✅ EXISTE ET ACCESSIBLE EN ÉCRITURE\n";
        } else {
            echo "⚠️ EXISTE MAIS PAS ACCESSIBLE EN ÉCRITURE\n";
        }
    } else {
        echo "⚠️ N'EXISTE PAS (sera créé automatiquement)\n";
    }
    
    echo "\n✅ TOUT EST PRÊT POUR L'UPLOAD D'IMAGES !\n\n";
    echo "Maintenant, testez avec la page de test:\n";
    echo "http://localhost/AuPiedAvion/backend/test_upload.php\n";
    
} catch (Exception $e) {
    echo "❌ ERREUR: " . $e->getMessage() . "\n";
    echo "\nStack trace:\n" . $e->getTraceAsString() . "\n";
}
?>







