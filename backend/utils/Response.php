<?php
/**
 * Classe pour gérer les réponses API
 * AuPiedAvion - Centre d'accueil / Hôtel
 */

class Response {
    
    /**
     * Envoyer une réponse JSON avec code de statut HTTP
     */
    public static function json($data, $statusCode = 200, $message = null) {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        
        $response = [
            'success' => $statusCode >= 200 && $statusCode < 300,
            'status' => $statusCode,
            'data' => $data
        ];
        
        if ($message !== null) {
            $response['message'] = $message;
        }
        
        echo json_encode($response, JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    /**
     * Réponse de succès
     */
    public static function success($data = null, $message = 'Opération réussie', $statusCode = 200) {
        self::json($data, $statusCode, $message);
    }
    
    /**
     * Réponse d'erreur
     */
    public static function error($message = 'Erreur', $statusCode = 400, $data = null) {
        self::json($data, $statusCode, $message);
    }
    
    /**
     * Réponse de validation d'erreur
     */
    public static function validationError($errors, $message = 'Erreurs de validation') {
        self::json(['errors' => $errors], 422, $message);
    }
    
    /**
     * Réponse non autorisée
     */
    public static function unauthorized($message = 'Non autorisé') {
        self::json(null, 401, $message);
    }
    
    /**
     * Réponse interdite
     */
    public static function forbidden($message = 'Accès interdit') {
        self::json(null, 403, $message);
    }
    
    /**
     * Réponse non trouvée
     */
    public static function notFound($message = 'Ressource non trouvée') {
        self::json(null, 404, $message);
    }
    
    /**
     * Réponse de conflit
     */
    public static function conflict($message = 'Conflit', $data = null) {
        self::json($data, 409, $message);
    }
    
    /**
     * Réponse de serveur interne
     */
    public static function serverError($message = 'Erreur interne du serveur') {
        self::json(null, 500, $message);
    }
    
    /**
     * Réponse de méthode non autorisée
     */
    public static function methodNotAllowed($message = 'Méthode non autorisée') {
        self::json(null, 405, $message);
    }
    
    /**
     * Réponse de trop de requêtes
     */
    public static function tooManyRequests($message = 'Trop de requêtes') {
        self::json(null, 429, $message);
    }
    
    /**
     * Réponse de pagination
     */
    public static function paginated($data, $pagination, $message = 'Données récupérées avec succès') {
        $response = [
            'items' => $data,
            'pagination' => $pagination
        ];
        self::json($response, 200, $message);
    }
    
    /**
     * Réponse de création
     */
    public static function created($data, $message = 'Ressource créée avec succès') {
        self::json($data, 201, $message);
    }
    
    /**
     * Réponse de mise à jour
     */
    public static function updated($data, $message = 'Ressource mise à jour avec succès') {
        self::json($data, 200, $message);
    }
    
    /**
     * Réponse de suppression
     */
    public static function deleted($message = 'Ressource supprimée avec succès') {
        self::json(null, 200, $message);
    }
}
?>
