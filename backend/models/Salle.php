<?php
/**
 * Modèle Salle
 * AuPiedAvion - Centre d'accueil / Hôtel
 */

class Salle {
    private $db;
    private $table = 'salles';
    
    public function __construct() {
        // Utiliser la connexion globale si elle existe, sinon créer une nouvelle connexion
        if (isset($GLOBALS['db'])) {
            $this->db = $GLOBALS['db'];
        } else {
            require_once __DIR__ . '/../config/database.php';
            $database = new Database();
            $this->db = $database->getConnection();
        }
    }
    
    /**
     * Créer une nouvelle salle
     */
    public function create($data) {
        $sql = "INSERT INTO {$this->table} 
                (nom, description, capacite, prix_heure, image_url, equipements, superficie, configuration) 
                VALUES (:nom, :description, :capacite, :prix_heure, :image_url, :equipements, :superficie, :configuration)";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':nom', $data['nom']);
        $stmt->bindParam(':description', $data['description']);
        $stmt->bindParam(':capacite', $data['capacite']);
        $stmt->bindParam(':prix_heure', $data['prix_heure']);
        $stmt->bindParam(':image_url', $data['image_url']);
        $stmt->bindParam(':equipements', $data['equipements']);
        $stmt->bindParam(':superficie', $data['superficie']);
        $stmt->bindParam(':configuration', $data['configuration']);
        
        return $stmt->execute();
    }
    
    /**
     * Obtenir une salle par ID
     */
    public function findById($id) {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        return $stmt->fetch();
    }
    
    /**
     * Obtenir toutes les salles
     */
    public function findAll($filters = [], $limit = null, $offset = 0) {
        $sql = "SELECT * FROM {$this->table} WHERE 1=1";
        $params = [];
        
        // Filtres
        if (isset($filters['capacite_min'])) {
            $sql .= " AND capacite >= :capacite_min";
            $params[':capacite_min'] = $filters['capacite_min'];
        }
        
        if (isset($filters['prix_max'])) {
            $sql .= " AND prix_heure <= :prix_max";
            $params[':prix_max'] = $filters['prix_max'];
        }
        
        if (isset($filters['configuration'])) {
            $sql .= " AND configuration = :configuration";
            $params[':configuration'] = $filters['configuration'];
        }
        
        $sql .= " ORDER BY prix_heure ASC";
        
        if ($limit) {
            $sql .= " LIMIT :limit OFFSET :offset";
        }
        
        $stmt = $this->db->prepare($sql);
        
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        
        if ($limit) {
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        }
        
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Obtenir les salles disponibles pour un créneau
     */
    public function findAvailable($dateDebut, $dateFin, $filters = []) {
        $sql = "SELECT s.* FROM {$this->table} s 
                WHERE s.id NOT IN (
                    SELECT DISTINCT r.salle_id 
                    FROM reservations r 
                    WHERE r.type = 'salle' 
                    AND r.statut IN ('en_attente', 'confirmee')
                    AND (
                        (r.date_debut <= :date_debut AND r.date_fin > :date_debut) OR
                        (r.date_debut < :date_fin AND r.date_fin >= :date_fin) OR
                        (r.date_debut >= :date_debut AND r.date_fin <= :date_fin)
                    )
                )";
        
        $params = [
            ':date_debut' => $dateDebut,
            ':date_fin' => $dateFin
        ];
        
        // Filtres additionnels
        if (isset($filters['capacite_min'])) {
            $sql .= " AND s.capacite >= :capacite_min";
            $params[':capacite_min'] = $filters['capacite_min'];
        }
        
        if (isset($filters['prix_max'])) {
            $sql .= " AND s.prix_heure <= :prix_max";
            $params[':prix_max'] = $filters['prix_max'];
        }
        
        $sql .= " ORDER BY s.prix_heure ASC";
        
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Mettre à jour une salle
     */
    public function update($id, $data) {
        $fields = [];
        $params = [':id' => $id];
        
        foreach ($data as $key => $value) {
            if ($key !== 'id') {
                $fields[] = "{$key} = :{$key}";
                $params[":{$key}"] = $value;
            }
        }
        
        $sql = "UPDATE {$this->table} SET " . implode(', ', $fields) . " WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        
        return $stmt->execute($params);
    }
    
    /**
     * Supprimer une salle
     */
    public function delete($id) {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }
    
    /**
     * Compter le nombre de salles
     */
    public function count($filters = []) {
        $sql = "SELECT COUNT(*) as total FROM {$this->table} WHERE 1=1";
        $params = [];
        
        if (isset($filters['configuration'])) {
            $sql .= " AND configuration = :configuration";
            $params[':configuration'] = $filters['configuration'];
        }
        
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        
        $stmt->execute();
        $result = $stmt->fetch();
        return $result['total'];
    }
    
    /**
     * Obtenir les salles les plus réservées
     */
    public function getMostPopular($limit = 5) {
        $sql = "SELECT s.*, COUNT(r.id) as reservations_count
                FROM {$this->table} s
                LEFT JOIN reservations r ON s.id = r.salle_id AND r.type = 'salle'
                GROUP BY s.id
                ORDER BY reservations_count DESC, s.prix_heure ASC
                LIMIT :limit";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
    
    /**
     * Vérifier si une salle est disponible
     */
    public function isAvailable($id, $dateDebut, $dateFin) {
        $sql = "SELECT COUNT(*) as count 
                FROM reservations 
                WHERE salle_id = :salle_id 
                AND type = 'salle' 
                AND statut IN ('en_attente', 'confirmee')
                AND (
                    (date_debut <= :date_debut AND date_fin > :date_debut) OR
                    (date_debut < :date_fin AND date_fin >= :date_fin) OR
                    (date_debut >= :date_debut AND date_fin <= :date_fin)
                )";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':salle_id', $id);
        $stmt->bindParam(':date_debut', $dateDebut);
        $stmt->bindParam(':date_fin', $dateFin);
        $stmt->execute();
        
        $result = $stmt->fetch();
        return $result['count'] == 0;
    }
    
    /**
     * Calculer le prix pour un créneau en heures
     */
    public function calculatePrice($id, $dateDebut, $dateFin) {
        $salle = $this->findById($id);
        if (!$salle) {
            return 0;
        }
        
        $debut = new DateTime($dateDebut);
        $fin = new DateTime($dateFin);
        $diffSeconds = $fin->getTimestamp() - $debut->getTimestamp();
        $hours = max(1, ceil($diffSeconds / 3600));
        
        return $salle['prix_heure'] * $hours;
    }
}
?>
