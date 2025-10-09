<?php
require_once __DIR__ . '/../config/database.php';

class ChambreImage {
    private $conn;
    private $table = 'chambre_images';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    /**
     * Récupérer toutes les images d'une chambre
     */
    public function findByChambreId($chambreId) {
        $query = "SELECT * FROM {$this->table} 
                  WHERE chambre_id = :chambre_id 
                  ORDER BY is_primary DESC, ordre ASC, created_at ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':chambre_id', $chambreId, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupérer l'image principale d'une chambre
     */
    public function getPrimaryImage($chambreId) {
        $query = "SELECT * FROM {$this->table} 
                  WHERE chambre_id = :chambre_id AND is_primary = 1 
                  LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':chambre_id', $chambreId, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Ajouter une image
     */
    public function create($data) {
        $query = "INSERT INTO {$this->table} 
                  (chambre_id, image_path, image_thumbnail, is_primary, ordre, alt_text) 
                  VALUES 
                  (:chambre_id, :image_path, :image_thumbnail, :is_primary, :ordre, :alt_text)";
        
        $stmt = $this->conn->prepare($query);
        
        $is_primary = $data['is_primary'] ?? false;
        $ordre = $data['ordre'] ?? 0;
        $alt_text = $data['alt_text'] ?? '';
        $image_thumbnail = $data['image_thumbnail'] ?? null;
        
        // Si c'est l'image principale, retirer le flag des autres images
        if ($is_primary) {
            $this->removePrimaryFlag($data['chambre_id']);
        }
        
        $stmt->bindParam(':chambre_id', $data['chambre_id'], PDO::PARAM_INT);
        $stmt->bindParam(':image_path', $data['image_path'], PDO::PARAM_STR);
        $stmt->bindParam(':image_thumbnail', $image_thumbnail, PDO::PARAM_STR);
        $stmt->bindParam(':is_primary', $is_primary, PDO::PARAM_BOOL);
        $stmt->bindParam(':ordre', $ordre, PDO::PARAM_INT);
        $stmt->bindParam(':alt_text', $alt_text, PDO::PARAM_STR);
        
        if ($stmt->execute()) {
            $imageId = $this->conn->lastInsertId();
            
            // Si c'est l'image principale, mettre à jour le champ image_url de la chambre
            if ($is_primary) {
                $this->updateChambreImageUrl($data['chambre_id'], $data['image_path']);
            }
            
            return $imageId;
        }
        return false;
    }

    /**
     * Définir une image comme principale
     */
    public function setPrimary($imageId, $chambreId) {
        // Retirer le flag primary de toutes les images
        $this->removePrimaryFlag($chambreId);
        
        // Définir cette image comme principale
        $query = "UPDATE {$this->table} 
                  SET is_primary = 1 
                  WHERE id = :id AND chambre_id = :chambre_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $imageId, PDO::PARAM_INT);
        $stmt->bindParam(':chambre_id', $chambreId, PDO::PARAM_INT);
        
        if ($stmt->execute()) {
            // Récupérer le path de cette image
            $image = $this->findById($imageId);
            if ($image) {
                $this->updateChambreImageUrl($chambreId, $image['image_path']);
            }
            return true;
        }
        return false;
    }

    /**
     * Retirer le flag primary de toutes les images d'une chambre
     */
    private function removePrimaryFlag($chambreId) {
        $query = "UPDATE {$this->table} 
                  SET is_primary = 0 
                  WHERE chambre_id = :chambre_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':chambre_id', $chambreId, PDO::PARAM_INT);
        
        return $stmt->execute();
    }

    /**
     * Supprimer une image
     */
    public function delete($imageId) {
        $query = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $imageId, PDO::PARAM_INT);
        return $stmt->execute();
    }

    /**
     * Mettre à jour l'ordre des images
     */
    public function updateOrder($imageId, $ordre) {
        $query = "UPDATE {$this->table} 
                  SET ordre = :ordre 
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $imageId, PDO::PARAM_INT);
        $stmt->bindParam(':ordre', $ordre, PDO::PARAM_INT);
        
        return $stmt->execute();
    }

    /**
     * Récupérer une image par son ID
     */
    public function findById($imageId) {
        $query = "SELECT * FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $imageId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Supprimer toutes les images d'une chambre
     */
    public function deleteByChambreId($chambreId) {
        $query = "DELETE FROM {$this->table} WHERE chambre_id = :chambre_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':chambre_id', $chambreId, PDO::PARAM_INT);
        return $stmt->execute();
    }
    
    /**
     * Mettre à jour le champ image_url de la table chambres
     */
    private function updateChambreImageUrl($chambreId, $imagePath) {
        $query = "UPDATE chambres 
                  SET image_url = :image_path 
                  WHERE id = :chambre_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':image_path', $imagePath, PDO::PARAM_STR);
        $stmt->bindParam(':chambre_id', $chambreId, PDO::PARAM_INT);
        
        return $stmt->execute();
    }
}

