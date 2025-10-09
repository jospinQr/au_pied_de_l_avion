<?php
/**
 * Modèle Chambre
 * AuPiedAvion - Centre d'accueil / Hôtel
 */

class Chambre {
    private $db;
    private $table = 'chambres';
    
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
     * Créer une nouvelle chambre
     */
    public function create($data) {
        $sql = "INSERT INTO {$this->table} 
                (numero_chambre, nom, description, capacite, prix_nuit, image_url, statut, equipements, superficie, lit_type, vue_type) 
                VALUES (:numero_chambre, :nom, :description, :capacite, :prix_nuit, :image_url, :statut, :equipements, :superficie, :lit_type, :vue_type)";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':numero_chambre', $data['numero_chambre']);
        $stmt->bindParam(':nom', $data['nom']);
        $stmt->bindParam(':description', $data['description']);
        $stmt->bindParam(':capacite', $data['capacite']);
        $stmt->bindParam(':prix_nuit', $data['prix_nuit']);
        $stmt->bindParam(':image_url', $data['image_url']);
        $stmt->bindParam(':statut', $data['statut']);
        $stmt->bindParam(':equipements', $data['equipements']);
        $stmt->bindParam(':superficie', $data['superficie']);
        $stmt->bindParam(':lit_type', $data['lit_type']);
        $stmt->bindParam(':vue_type', $data['vue_type']);
        
        if ($stmt->execute()) {
            return $this->db->lastInsertId();
        }
        return false;
    }
    
    /**
     * Obtenir une chambre par ID
     */
    public function findById($id) {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        return $stmt->fetch();
    }
    
    /**
     * Obtenir toutes les chambres
     */
    public function findAll($filters = [], $limit = null, $offset = 0) {
        $sql = "SELECT * FROM {$this->table} WHERE 1=1";
        $params = [];
        
        // Filtres
        if (isset($filters['statut'])) {
            $sql .= " AND statut = :statut";
            $params[':statut'] = $filters['statut'];
        }
        
        if (isset($filters['capacite_min'])) {
            $sql .= " AND capacite >= :capacite_min";
            $params[':capacite_min'] = $filters['capacite_min'];
        }
        
        if (isset($filters['prix_max'])) {
            $sql .= " AND prix_nuit <= :prix_max";
            $params[':prix_max'] = $filters['prix_max'];
        }
        
        if (isset($filters['lit_type'])) {
            $sql .= " AND lit_type = :lit_type";
            $params[':lit_type'] = $filters['lit_type'];
        }
        
        if (isset($filters['vue_type'])) {
            $sql .= " AND vue_type = :vue_type";
            $params[':vue_type'] = $filters['vue_type'];
        }
        
        $sql .= " ORDER BY prix_nuit ASC";
        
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
     * Obtenir les chambres disponibles pour une période
     */
    public function findAvailable($dateDebut, $dateFin, $filters = []) {
        $sql = "SELECT c.* FROM {$this->table} c 
                WHERE c.statut = 'disponible' 
                AND c.id NOT IN (
                    SELECT DISTINCT r.chambre_id 
                    FROM reservations r 
                    WHERE r.type = 'chambre' 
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
            $sql .= " AND c.capacite >= :capacite_min";
            $params[':capacite_min'] = $filters['capacite_min'];
        }
        
        if (isset($filters['prix_max'])) {
            $sql .= " AND c.prix_nuit <= :prix_max";
            $params[':prix_max'] = $filters['prix_max'];
        }
        
        $sql .= " ORDER BY c.prix_nuit ASC";
        
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Mettre à jour une chambre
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
     * Supprimer une chambre
     */
    public function delete($id) {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }
    
    /**
     * Changer le statut d'une chambre
     */
    public function updateStatus($id, $status) {
        $sql = "UPDATE {$this->table} SET statut = :status WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }
    
    /**
     * Compter le nombre de chambres
     */
    public function count($filters = []) {
        $sql = "SELECT COUNT(*) as total FROM {$this->table} WHERE 1=1";
        $params = [];
        
        if (isset($filters['statut'])) {
            $sql .= " AND statut = :statut";
            $params[':statut'] = $filters['statut'];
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
     * Obtenir les statistiques des chambres
     */
    public function getStats() {
        $sql = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN statut = 'disponible' THEN 1 ELSE 0 END) as disponibles,
                    SUM(CASE WHEN statut = 'occupee' THEN 1 ELSE 0 END) as occupees,
                    SUM(CASE WHEN statut = 'maintenance' THEN 1 ELSE 0 END) as maintenance,
                    AVG(prix_nuit) as prix_moyen,
                    MIN(prix_nuit) as prix_min,
                    MAX(prix_nuit) as prix_max
                FROM {$this->table}";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        
        return $stmt->fetch();
    }
    
    /**
     * Obtenir les chambres les plus populaires
     */
    public function getMostPopular($limit = 5) {
        $sql = "SELECT c.*, COUNT(r.id) as reservations_count
                FROM {$this->table} c
                LEFT JOIN reservations r ON c.id = r.chambre_id AND r.type = 'chambre'
                GROUP BY c.id
                ORDER BY reservations_count DESC, c.prix_nuit ASC
                LIMIT :limit";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
    
    /**
     * Vérifier si une chambre est disponible
     */
    public function isAvailable($id, $dateDebut, $dateFin) {
        $sql = "SELECT COUNT(*) as count 
                FROM reservations 
                WHERE chambre_id = :chambre_id 
                AND type = 'chambre' 
                AND statut IN ('en_attente', 'confirmee')
                AND (
                    (date_debut <= :date_debut AND date_fin > :date_debut) OR
                    (date_debut < :date_fin AND date_fin >= :date_fin) OR
                    (date_debut >= :date_debut AND date_fin <= :date_fin)
                )";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':chambre_id', $id);
        $stmt->bindParam(':date_debut', $dateDebut);
        $stmt->bindParam(':date_fin', $dateFin);
        $stmt->execute();
        
        $result = $stmt->fetch();
        return $result['count'] == 0;
    }
    
    /**
     * Obtenir le prix total pour une période
     */
    public function calculatePrice($id, $dateDebut, $dateFin) {
        $chambre = $this->findById($id);
        if (!$chambre) {
            return 0;
        }
        
        $debut = new DateTime($dateDebut);
        $fin = new DateTime($dateFin);
        $diff = $debut->diff($fin);
        $nights = $diff->days;
        
        return $chambre['prix_nuit'] * $nights;
    }
}
?>
