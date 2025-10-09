<?php
/**
 * Modèle Reservation
 * AuPiedAvion - Centre d'accueil / Hôtel
 */

class Reservation {
    private $db;
    private $table = 'reservations';
    
    public function __construct() {
        // Utiliser la connexion globale si elle existe, sinon créer une nouvelle connexion
        if (isset($GLOBALS['db'])) {
            $this->db = $GLOBALS['db'];
        } else {
            require_once __DIR__ . '/../config/database.php';
            require_once __DIR__ . '/../utils/Security.php';
            $database = new Database();
            $this->db = $database->getConnection();
        }
    }

    /**
     * Créer une réservation
     */
    public function create($data) {
        $sql = "INSERT INTO {$this->table}
                (type, chambre_id, salle_id, nom_client, email_client, telephone, date_debut, date_fin, nombre_personnes, prix_total, statut, commentaires, token_confirmation)
                VALUES (:type, :chambre_id, :salle_id, :nom_client, :email_client, :telephone, :date_debut, :date_fin, :nombre_personnes, :prix_total, :statut, :commentaires, :token_confirmation)";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':type', $data['type']);
        $stmt->bindValue(':chambre_id', $data['chambre_id'] ?? null, PDO::PARAM_NULL | PDO::PARAM_INT);
        $stmt->bindValue(':salle_id', $data['salle_id'] ?? null, PDO::PARAM_NULL | PDO::PARAM_INT);
        $stmt->bindParam(':nom_client', $data['nom_client']);
        $stmt->bindParam(':email_client', $data['email_client']);
        $stmt->bindParam(':telephone', $data['telephone']);
        $stmt->bindParam(':date_debut', $data['date_debut']);
        $stmt->bindParam(':date_fin', $data['date_fin']);
        $stmt->bindValue(':nombre_personnes', $data['nombre_personnes'] ?? null, PDO::PARAM_NULL | PDO::PARAM_INT);
        $stmt->bindParam(':prix_total', $data['prix_total']);
        $stmt->bindParam(':statut', $data['statut']);
        $stmt->bindValue(':commentaires', $data['commentaires'] ?? null, PDO::PARAM_NULL | PDO::PARAM_STR);
        $stmt->bindParam(':token_confirmation', $data['token_confirmation']);
        
        $stmt->execute();
        return (int)$this->db->lastInsertId();
    }

    /**
     * Obtenir une réservation par ID
     */
    public function findById($id) {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }

    /**
     * Obtenir une réservation par token de confirmation
     */
    public function findByToken($token) {
        $sql = "SELECT * FROM {$this->table} WHERE token_confirmation = :token";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':token', $token);
        $stmt->execute();
        return $stmt->fetch();
    }

    /**
     * Obtenir des réservations avec filtres
     */
    public function findAll($filters = [], $limit = null, $offset = 0) {
        $sql = "SELECT * FROM {$this->table} WHERE 1=1";
        $params = [];

        if (isset($filters['type'])) {
            $sql .= " AND type = :type";
            $params[':type'] = $filters['type'];
        }
        if (isset($filters['statut'])) {
            $sql .= " AND statut = :statut";
            $params[':statut'] = $filters['statut'];
        }
        if (isset($filters['date_debut'])) {
            $sql .= " AND date_debut >= :date_debut";
            $params[':date_debut'] = $filters['date_debut'];
        }
        if (isset($filters['date_fin'])) {
            $sql .= " AND date_fin <= :date_fin";
            $params[':date_fin'] = $filters['date_fin'];
        }
        if (isset($filters['search'])) {
            $sql .= " AND (nom_client LIKE :search OR email_client LIKE :search)";
            $params[':search'] = '%'.$filters['search'].'%';
        }

        $sql .= " ORDER BY created_at DESC";

        if ($limit) {
            $sql .= " LIMIT :limit OFFSET :offset";
        }

        $stmt = $this->db->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v);
        }
        if ($limit) {
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        }
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Mettre à jour une réservation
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
        $sql = "UPDATE {$this->table} SET ".implode(', ', $fields)." WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    /**
     * Supprimer une réservation
     */
    public function delete($id) {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    /**
     * Confirmer une réservation via token
     */
    public function confirmByToken($token) {
        $sql = "UPDATE {$this->table} SET statut = 'confirmee' WHERE token_confirmation = :token";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':token', $token);
        return $stmt->execute();
    }

    /**
     * Annuler une réservation
     */
    public function cancel($id) {
        $sql = "UPDATE {$this->table} SET statut = 'annulee' WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    /**
     * Vérifier le chevauchement pour chambre/salle
     */
    public function hasConflict($type, $resourceId, $dateDebut, $dateFin) {
        // Log pour debug
        error_log("[hasConflict] Type: $type, ResourceID: $resourceId");
        error_log("[hasConflict] Date début: $dateDebut, Date fin: $dateFin");
        
        // Vérifier que resourceId n'est pas null
        if (!$resourceId) {
            error_log("[hasConflict] ❌ Resource ID est NULL!");
            return true; // Considérer comme conflit si pas de ressource
        }
        
        $field = $type === 'chambre' ? 'chambre_id' : 'salle_id';
        $sql = "SELECT COUNT(*) as cnt FROM {$this->table}
                WHERE type = :type AND {$field} = :rid
                AND statut IN ('en_attente', 'confirmee')
                AND ((date_debut <= :date_debut1 AND date_fin > :date_debut2)
                  OR (date_debut < :date_fin1 AND date_fin >= :date_fin2)
                  OR (date_debut >= :date_debut3 AND date_fin <= :date_fin3))";
        
        error_log("[hasConflict] SQL: " . $sql);
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':type', $type);
        $stmt->bindParam(':rid', $resourceId);
        $stmt->bindParam(':date_debut1', $dateDebut);
        $stmt->bindParam(':date_debut2', $dateDebut);
        $stmt->bindParam(':date_fin1', $dateFin);
        $stmt->bindParam(':date_fin2', $dateFin);
        $stmt->bindParam(':date_debut3', $dateDebut);
        $stmt->bindParam(':date_fin3', $dateFin);
        $stmt->execute();
        $row = $stmt->fetch();
        
        $hasConflict = ((int)$row['cnt']) > 0;
        error_log("[hasConflict] Nombre de conflits trouvés: " . $row['cnt']);
        error_log("[hasConflict] Résultat: " . ($hasConflict ? "CONFLIT" : "OK"));
        
        return $hasConflict;
    }

    /**
     * Calculer le prix total selon le type
     */
    public function computeTotalPrice($type, $resourceId, $dateDebut, $dateFin) {
        if ($type === 'chambre') {
            $sql = "SELECT prix_nuit FROM chambres WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id', $resourceId);
            $stmt->execute();
            $row = $stmt->fetch();
            if (!$row) { return 0; }
            $debut = new DateTime($dateDebut);
            $fin = new DateTime($dateFin);
            $diff = $debut->diff($fin);
            $nights = max(1, $diff->days);
            return $nights * (float)$row['prix_nuit'];
        } else {
            $sql = "SELECT prix_heure FROM salles WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id', $resourceId);
            $stmt->execute();
            $row = $stmt->fetch();
            if (!$row) { return 0; }
            $debut = new DateTime($dateDebut);
            $fin = new DateTime($dateFin);
            $diffSeconds = max(3600, $fin->getTimestamp() - $debut->getTimestamp());
            $hours = ceil($diffSeconds / 3600);
            return $hours * (float)$row['prix_heure'];
        }
    }

    /**
     * Créer une réservation sécurisée (avec vérifications)
     */
    public function createSafe($data) {
        $this->db->beginTransaction();
        try {
            // Log pour debug
            error_log("=== CREATE SAFE RESERVATION ===");
            error_log("Type: " . ($data['type'] ?? 'NULL'));
            error_log("Chambre ID: " . ($data['chambre_id'] ?? 'NULL'));
            error_log("Salle ID: " . ($data['salle_id'] ?? 'NULL'));
            error_log("Date début: " . ($data['date_debut'] ?? 'NULL'));
            error_log("Date fin: " . ($data['date_fin'] ?? 'NULL'));
            
            // Vérifier conflit
            $resourceId = $data['type'] === 'chambre' ? $data['chambre_id'] : $data['salle_id'];
            error_log("Resource ID pour vérification: " . $resourceId);
            
            if ($this->hasConflict($data['type'], $resourceId, $data['date_debut'], $data['date_fin'])) {
                error_log("❌ CONFLIT DÉTECTÉ!");
                $this->db->rollback();
                return ['error' => 'Le créneau demandé n\'est pas disponible'];
            }
            
            error_log("✅ Pas de conflit détecté");

            // Calculer prix
            $prixTotal = $this->computeTotalPrice($data['type'], $resourceId, $data['date_debut'], $data['date_fin']);
            $token = Security::generateConfirmationToken();

            $id = $this->create([
                'type' => $data['type'],
                'chambre_id' => $data['chambre_id'] ?? null,
                'salle_id' => $data['salle_id'] ?? null,
                'nom_client' => $data['nom_client'],
                'email_client' => $data['email_client'],
                'telephone' => $data['telephone'] ?? null,
                'date_debut' => $data['date_debut'],
                'date_fin' => $data['date_fin'],
                'nombre_personnes' => $data['nombre_personnes'] ?? null,
                'prix_total' => $prixTotal,
                'statut' => 'en_attente',
                'commentaires' => $data['commentaires'] ?? null,
                'token_confirmation' => $token,
            ]);

            $this->db->commit();
            return ['id' => $id, 'prix_total' => $prixTotal, 'token' => $token];
        } catch (Exception $e) {
            $this->db->rollback();
            return ['error' => 'Erreur lors de la création de la réservation'];
        }
    }

    /**
     * Compter les réservations
     */
    public function count($filters = []) {
        $sql = "SELECT COUNT(*) as total FROM {$this->table} WHERE 1=1";
        $params = [];
        if (isset($filters['type'])) { $sql .= " AND type = :type"; $params[':type'] = $filters['type']; }
        if (isset($filters['statut'])) { $sql .= " AND statut = :statut"; $params[':statut'] = $filters['statut']; }
        $stmt = $this->db->prepare($sql);
        foreach ($params as $k => $v) { $stmt->bindValue($k, $v); }
        $stmt->execute();
        $row = $stmt->fetch();
        return (int)$row['total'];
    }

    /**
     * Statistiques basiques
     */
    public function getStats() {
        $sql = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN type = 'chambre' THEN 1 ELSE 0 END) as total_chambres,
                    SUM(CASE WHEN type = 'salle' THEN 1 ELSE 0 END) as total_salles,
                    SUM(CASE WHEN statut = 'en_attente' THEN 1 ELSE 0 END) as en_attente,
                    SUM(CASE WHEN statut = 'confirmee' THEN 1 ELSE 0 END) as confirmees,
                    SUM(CASE WHEN statut = 'annulee' THEN 1 ELSE 0 END) as annulees,
                    SUM(CASE WHEN statut = 'terminee' THEN 1 ELSE 0 END) as terminees,
                    COALESCE(SUM(prix_total),0) as revenus_totaux
                FROM {$this->table}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetch();
    }
}
?>
