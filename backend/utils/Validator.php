<?php
/**
 * Classe pour valider les données
 * AuPiedAvion - Centre d'accueil / Hôtel
 */

class Validator {
    
    private $errors = [];
    
    /**
     * Valider une règle
     */
    public function validate($field, $value, $rules) {
        foreach ($rules as $rule) {
            $this->applyRule($field, $value, $rule);
        }
    }
    
    /**
     * Appliquer une règle de validation
     */
    private function applyRule($field, $value, $rule) {
        $ruleParts = explode(':', $rule);
        $ruleName = $ruleParts[0];
        $ruleValue = isset($ruleParts[1]) ? $ruleParts[1] : null;
        
        switch ($ruleName) {
            case 'required':
                if (empty($value) && $value !== '0') {
                    $this->addError($field, "Le champ {$field} est obligatoire");
                }
                break;
                
            case 'email':
                if (!empty($value) && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->addError($field, "Le champ {$field} doit être un email valide");
                }
                break;
                
            case 'min':
                if (!empty($value) && strlen($value) < $ruleValue) {
                    $this->addError($field, "Le champ {$field} doit contenir au moins {$ruleValue} caractères");
                }
                break;
                
            case 'max':
                if (!empty($value) && strlen($value) > $ruleValue) {
                    $this->addError($field, "Le champ {$field} ne peut pas dépasser {$ruleValue} caractères");
                }
                break;
                
            case 'numeric':
                if (!empty($value) && !is_numeric($value)) {
                    $this->addError($field, "Le champ {$field} doit être numérique");
                }
                break;
                
            case 'integer':
                if (!empty($value) && !is_int($value) && !ctype_digit($value)) {
                    $this->addError($field, "Le champ {$field} doit être un entier");
                }
                break;
                
            case 'decimal':
                if (!empty($value) && !is_numeric($value)) {
                    $this->addError($field, "Le champ {$field} doit être un nombre décimal");
                }
                break;
                
            case 'date':
                if (!empty($value) && !$this->isValidDate($value)) {
                    $this->addError($field, "Le champ {$field} doit être une date valide");
                }
                break;
                
            case 'datetime':
                if (!empty($value) && !$this->isValidDateTime($value)) {
                    $this->addError($field, "Le champ {$field} doit être une date et heure valides");
                }
                break;
                
            case 'phone':
                if (!empty($value) && !$this->isValidPhone($value)) {
                    $this->addError($field, "Le champ {$field} doit être un numéro de téléphone valide");
                }
                break;
                
            case 'in':
                $values = explode(',', $ruleValue);
                if (!empty($value) && !in_array($value, $values)) {
                    $this->addError($field, "Le champ {$field} doit être l'une des valeurs suivantes : " . implode(', ', $values));
                }
                break;
                
            case 'unique':
                if (!empty($value) && $this->isNotUnique($field, $value, $ruleValue)) {
                    $this->addError($field, "Le champ {$field} doit être unique");
                }
                break;
                
            case 'exists':
                if (!empty($value) && !$this->exists($field, $value, $ruleValue)) {
                    $this->addError($field, "Le champ {$field} n'existe pas");
                }
                break;
        }
    }
    
    /**
     * Ajouter une erreur
     */
    private function addError($field, $message) {
        if (!isset($this->errors[$field])) {
            $this->errors[$field] = [];
        }
        $this->errors[$field][] = $message;
    }
    
    /**
     * Vérifier si la validation a échoué
     */
    public function fails() {
        return !empty($this->errors);
    }
    
    /**
     * Obtenir les erreurs
     */
    public function errors() {
        return $this->errors;
    }
    
    /**
     * Obtenir la première erreur d'un champ
     */
    public function firstError($field) {
        return isset($this->errors[$field]) ? $this->errors[$field][0] : null;
    }
    
    /**
     * Vérifier si une date est valide
     */
    private function isValidDate($date) {
        $d = DateTime::createFromFormat('Y-m-d', $date);
        return $d && $d->format('Y-m-d') === $date;
    }
    
    /**
     * Vérifier si une date et heure sont valides
     */
    private function isValidDateTime($datetime) {
        $d = DateTime::createFromFormat('Y-m-d H:i:s', $datetime);
        return $d && $d->format('Y-m-d H:i:s') === $datetime;
    }
    
    /**
     * Vérifier si un numéro de téléphone est valide
     */
    private function isValidPhone($phone) {
        $phone = preg_replace('/[^0-9+]/', '', $phone);
        return preg_match('/^(\+33|0)[1-9](\d{8})$/', $phone);
    }
    
    /**
     * Vérifier si une valeur n'est pas unique
     */
    private function isNotUnique($field, $value, $table) {
        // Cette méthode devrait être implémentée avec une connexion à la base de données
        // Pour l'instant, on retourne false
        return false;
    }
    
    /**
     * Vérifier si une valeur existe
     */
    private function exists($field, $value, $table) {
        // Cette méthode devrait être implémentée avec une connexion à la base de données
        // Pour l'instant, on retourne true
        return true;
    }
    
    /**
     * Nettoyer les données
     */
    public static function sanitize($data) {
        if (is_array($data)) {
            return array_map([self::class, 'sanitize'], $data);
        }
        return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
    }
    
    /**
     * Valider les données d'une chambre
     */
    public function validateChambre($data) {
        $this->validate('nom', $data['nom'] ?? '', ['required', 'max:100']);
        $this->validate('capacite', $data['capacite'] ?? '', ['required', 'integer', 'min:1']);
        $this->validate('prix_nuit', $data['prix_nuit'] ?? '', ['required', 'decimal', 'min:0']);
        $this->validate('statut', $data['statut'] ?? '', ['in:disponible,occupee,maintenance']);
        $this->validate('lit_type', $data['lit_type'] ?? '', ['in:simple,double,twin,king']);
        $this->validate('vue_type', $data['vue_type'] ?? '', ['in:jardin,mer,ville,montagne']);
        
        return !$this->fails();
    }
    
    /**
     * Valider les données d'une salle
     */
    public function validateSalle($data) {
        $this->validate('nom', $data['nom'] ?? '', ['required', 'max:100']);
        $this->validate('capacite', $data['capacite'] ?? '', ['required', 'integer', 'min:1']);
        $this->validate('prix_heure', $data['prix_heure'] ?? '', ['required', 'decimal', 'min:0']);
        $this->validate('configuration', $data['configuration'] ?? '', ['in:theatre,classe,u_shape,cabaret,reception']);
        
        return !$this->fails();
    }
    
    /**
     * Valider les données d'une réservation
     */
    public function validateReservation($data) {
        $this->validate('type', $data['type'] ?? '', ['required', 'in:chambre,salle']);
        $this->validate('nom_client', $data['nom_client'] ?? '', ['required', 'max:100']);
        $this->validate('email_client', $data['email_client'] ?? '', ['required', 'email']);
        $this->validate('telephone', $data['telephone'] ?? '', ['phone']);
        $this->validate('date_debut', $data['date_debut'] ?? '', ['required', 'datetime']);
        $this->validate('date_fin', $data['date_fin'] ?? '', ['required', 'datetime']);
        $this->validate('nombre_personnes', $data['nombre_personnes'] ?? '', ['integer', 'min:1']);
        $this->validate('statut', $data['statut'] ?? '', ['in:en_attente,confirmee,annulee,terminee']);
        
        return !$this->fails();
    }
    
    /**
     * Valider les données de connexion
     */
    public function validateLogin($data) {
        $this->validate('username', $data['username'] ?? '', ['required']);
        $this->validate('password', $data['password'] ?? '', ['required', 'min:6']);
        
        return !$this->fails();
    }
}
?>
