<?php
/**
 * Classe pour la sécurité
 * AuPiedAvion - Centre d'accueil / Hôtel
 */

class Security {
    
    /**
     * Hacher un mot de passe
     */
    public static function hashPassword($password) {
        return password_hash($password, PASSWORD_DEFAULT);
    }
    
    /**
     * Vérifier un mot de passe
     */
    public static function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }
    
    /**
     * Générer un token aléatoire
     */
    public static function generateToken($length = 32) {
        return bin2hex(random_bytes($length));
    }
    
    /**
     * Générer un token de confirmation
     */
    public static function generateConfirmationToken() {
        return self::generateToken(32);
    }
    
    /**
     * Démarrer une session sécurisée
     */
    public static function startSecureSession() {
        if (session_status() === PHP_SESSION_NONE) {
            // Configuration sécurisée des sessions
            ini_set('session.cookie_httponly', 1);
            ini_set('session.cookie_secure', isset($_SERVER['HTTPS']));
            ini_set('session.use_strict_mode', 1);
            ini_set('session.cookie_samesite', 'Strict');
            
            session_start();
            
            // Régénérer l'ID de session périodiquement
            if (!isset($_SESSION['last_regeneration'])) {
                $_SESSION['last_regeneration'] = time();
            } elseif (time() - $_SESSION['last_regeneration'] > 300) { // 5 minutes
                session_regenerate_id(true);
                $_SESSION['last_regeneration'] = time();
            }
        }
    }
    
    /**
     * Vérifier si l'utilisateur est connecté
     */
    public static function isLoggedIn() {
        self::startSecureSession();
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }
    
    /**
     * Obtenir l'ID de l'utilisateur connecté
     */
    public static function getUserId() {
        return $_SESSION['user_id'] ?? null;
    }
    
    /**
     * Obtenir le rôle de l'utilisateur connecté
     */
    public static function getUserRole() {
        return $_SESSION['user_role'] ?? null;
    }
    
    /**
     * Connecter un utilisateur
     */
    public static function login($userId, $role = 'admin') {
        self::startSecureSession();
        $_SESSION['user_id'] = $userId;
        $_SESSION['user_role'] = $role;
        $_SESSION['login_time'] = time();
    }
    
    /**
     * Déconnecter un utilisateur
     */
    public static function logout() {
        self::startSecureSession();
        session_destroy();
        session_start();
    }
    
    /**
     * Vérifier les permissions admin
     */
    public static function requireAdmin() {
        if (!self::isLoggedIn()) {
            Response::unauthorized('Connexion requise');
        }
        
        $role = self::getUserRole();
        if ($role !== 'admin' && $role !== 'super_admin') {
            Response::forbidden('Accès administrateur requis');
        }
    }
    
    /**
     * Vérifier les permissions super admin
     */
    public static function requireSuperAdmin() {
        if (!self::isLoggedIn()) {
            Response::unauthorized('Connexion requise');
        }
        
        if (self::getUserRole() !== 'super_admin') {
            Response::forbidden('Accès super administrateur requis');
        }
    }
    
    /**
     * Nettoyer les données d'entrée
     */
    public static function sanitizeInput($data) {
        if (is_array($data)) {
            return array_map([self::class, 'sanitizeInput'], $data);
        }
        return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
    }
    
    /**
     * Valider un CSRF token
     */
    public static function validateCSRF($token) {
        self::startSecureSession();
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }
    
    /**
     * Générer un CSRF token
     */
    public static function generateCSRF() {
        self::startSecureSession();
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = self::generateToken();
        }
        return $_SESSION['csrf_token'];
    }
    
    /**
     * Vérifier le rate limiting
     */
    public static function checkRateLimit($key, $maxAttempts = 5, $timeWindow = 300) {
        self::startSecureSession();
        $now = time();
        $attempts = $_SESSION['rate_limit'][$key] ?? [];
        
        // Nettoyer les tentatives anciennes
        $attempts = array_filter($attempts, function($timestamp) use ($now, $timeWindow) {
            return ($now - $timestamp) < $timeWindow;
        });
        
        if (count($attempts) >= $maxAttempts) {
            Response::tooManyRequests('Trop de tentatives. Veuillez réessayer plus tard.');
        }
        
        $attempts[] = $now;
        $_SESSION['rate_limit'][$key] = $attempts;
    }
    
    /**
     * Valider un email
     */
    public static function isValidEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
    
    /**
     * Valider un numéro de téléphone français
     */
    public static function isValidPhone($phone) {
        $phone = preg_replace('/[^0-9+]/', '', $phone);
        return preg_match('/^(\+33|0)[1-9](\d{8})$/', $phone);
    }
    
    /**
     * Échapper les données pour SQL
     */
    public static function escapeSql($data) {
        if (is_array($data)) {
            return array_map([self::class, 'escapeSql'], $data);
        }
        return addslashes($data);
    }
    
    /**
     * Vérifier la force d'un mot de passe
     */
    public static function checkPasswordStrength($password) {
        $errors = [];
        
        if (strlen($password) < 8) {
            $errors[] = 'Le mot de passe doit contenir au moins 8 caractères';
        }
        
        if (!preg_match('/[A-Z]/', $password)) {
            $errors[] = 'Le mot de passe doit contenir au moins une majuscule';
        }
        
        if (!preg_match('/[a-z]/', $password)) {
            $errors[] = 'Le mot de passe doit contenir au moins une minuscule';
        }
        
        if (!preg_match('/[0-9]/', $password)) {
            $errors[] = 'Le mot de passe doit contenir au moins un chiffre';
        }
        
        if (!preg_match('/[^A-Za-z0-9]/', $password)) {
            $errors[] = 'Le mot de passe doit contenir au moins un caractère spécial';
        }
        
        return $errors;
    }
    
    /**
     * Générer un mot de passe sécurisé
     */
    public static function generateSecurePassword($length = 12) {
        $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*';
        $password = '';
        
        for ($i = 0; $i < $length; $i++) {
            $password .= $chars[random_int(0, strlen($chars) - 1)];
        }
        
        return $password;
    }
    
    /**
     * Vérifier si une IP est bannie
     */
    public static function isIPBanned($ip) {
        // Cette méthode devrait vérifier dans une base de données
        // Pour l'instant, on retourne false
        return false;
    }
    
    /**
     * Logger une tentative de connexion échouée
     */
    public static function logFailedLogin($username, $ip) {
        $log = date('Y-m-d H:i:s') . " - Tentative de connexion échouée - Username: $username - IP: $ip" . PHP_EOL;
        file_put_contents('../logs/security.log', $log, FILE_APPEND | LOCK_EX);
    }
    
    /**
     * Logger une activité suspecte
     */
    public static function logSuspiciousActivity($activity, $ip, $details = '') {
        $log = date('Y-m-d H:i:s') . " - Activité suspecte - $activity - IP: $ip - Détails: $details" . PHP_EOL;
        file_put_contents('../logs/security.log', $log, FILE_APPEND | LOCK_EX);
    }
}
?>
