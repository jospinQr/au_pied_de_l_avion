<?php
/**
 * Bootstrap pour l'API AuPiedAvion
 * Fichier d'initialisation pour tous les endpoints API
 */

// Démarrer la session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Configuration des erreurs pour le développement
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Inclure les configurations
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';

// Inclure les utilitaires
require_once __DIR__ . '/../utils/Response.php';
require_once __DIR__ . '/../utils/Security.php';
require_once __DIR__ . '/../utils/Validator.php';

// Configuration CORS
header('Access-Control-Allow-Origin: http://localhost');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Max-Age: 86400');

// Gérer les requêtes OPTIONS (preflight)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Support pour X-HTTP-Method-Override (pour contourner les limitations de DELETE/PUT)
if (isset($_SERVER['HTTP_X_HTTP_METHOD_OVERRIDE'])) {
    $_SERVER['REQUEST_METHOD'] = strtoupper($_SERVER['HTTP_X_HTTP_METHOD_OVERRIDE']);
}

// Support alternatif via _method dans le body pour POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = file_get_contents('php://input');
    if ($input) {
        $data = json_decode($input, true);
        if (isset($data['_method'])) {
            $_SERVER['REQUEST_METHOD'] = strtoupper($data['_method']);
            unset($data['_method']);
            // Remettre les données nettoyées dans php://input n'est pas possible,
            // mais on peut stocker dans une variable globale
            $GLOBALS['_override_input'] = json_encode($data);
        }
    }
}

// Headers de sécurité
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');

/**
 * Fonction pour récupérer les données JSON de la requête
 */
function getJsonInput() {
    // Si un override input existe (cas du _method), l'utiliser
    if (isset($GLOBALS['_override_input'])) {
        $input = $GLOBALS['_override_input'];
    } else {
        $input = file_get_contents('php://input');
    }
    
    if (empty($input)) {
        return [];
    }
    
    $data = json_decode($input, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        Response::error('JSON invalide', 400);
    }
    
    return $data ?: [];
}

/**
 * Fonction pour vérifier si l'utilisateur est authentifié
 */
function requireAuth() {
    $headers = getallheaders();
    $authHeader = $headers['Authorization'] ?? $headers['authorization'] ?? null;
    
    if (!$authHeader || !preg_match('/Bearer\s+(.*)$/i', $authHeader, $matches)) {
        Response::unauthorized('Token d\'authentification requis');
    }
    
    $token = $matches[1];
    
    try {
        // Ici vous pourriez valider le JWT token
        // Pour l'instant, on accepte tous les tokens non vides
        if (empty($token)) {
            Response::unauthorized('Token invalide');
        }
        
        return $token;
    } catch (Exception $e) {
        Response::unauthorized('Token invalide ou expiré');
    }
}

/**
 * Fonction pour vérifier les permissions admin
 */
function requireAdmin() {
    $token = requireAuth();
    
    // Ici vous pourriez vérifier si l'utilisateur a les permissions admin
    // Pour l'instant, on accepte tous les tokens authentifiés
    return true;
}

/**
 * Fonction pour valider les paramètres requis
 */
function validateRequired($data, $requiredFields) {
    $errors = [];
    
    foreach ($requiredFields as $field) {
        if (!isset($data[$field]) || empty($data[$field])) {
            $errors[$field] = "Le champ '$field' est requis";
        }
    }
    
    if (!empty($errors)) {
        Response::validationError($errors);
    }
}

/**
 * Fonction pour nettoyer les données d'entrée
 */
function sanitizeInput($data) {
    if (is_array($data)) {
        return array_map('sanitizeInput', $data);
    }
    
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

/**
 * Fonction pour formater une date
 */
function formatDate($date, $format = 'Y-m-d H:i:s') {
    if (is_string($date)) {
        $date = new DateTime($date);
    }
    
    return $date->format($format);
}

/**
 * Fonction pour calculer la pagination
 */
function calculatePagination($page, $limit, $total) {
    $page = max(1, (int)$page);
    $limit = max(1, min(100, (int)$limit)); // Limiter à 100 éléments max
    $totalPages = ceil($total / $limit);
    $offset = ($page - 1) * $limit;
    
    return [
        'page' => $page,
        'limit' => $limit,
        'total' => $total,
        'total_pages' => $totalPages,
        'offset' => $offset,
        'has_next' => $page < $totalPages,
        'has_prev' => $page > 1
    ];
}

/**
 * Fonction pour logger les erreurs
 */
function logError($message, $context = []) {
    $logFile = __DIR__ . '/../../logs/error.log';
    $logDir = dirname($logFile);
    
    if (!is_dir($logDir)) {
        mkdir($logDir, 0755, true);
    }
    
    $timestamp = date('Y-m-d H:i:s');
    $contextStr = !empty($context) ? ' ' . json_encode($context) : '';
    $logMessage = "[$timestamp] $message$contextStr" . PHP_EOL;
    
    file_put_contents($logFile, $logMessage, FILE_APPEND | LOCK_EX);
}

/**
 * Fonction pour générer un ID unique
 */
function generateUniqueId($prefix = '') {
    return $prefix . uniqid() . '_' . mt_rand(1000, 9999);
}

/**
 * Fonction pour valider un email
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Fonction pour valider un numéro de téléphone français
 */
function isValidPhone($phone) {
    $phone = preg_replace('/[^0-9+]/', '', $phone);
    return preg_match('/^(\+33|0)[1-9](\d{8})$/', $phone);
}

/**
 * Fonction pour formater un numéro de téléphone
 */
function formatPhone($phone) {
    $phone = preg_replace('/[^0-9+]/', '', $phone);
    
    if (preg_match('/^(\+33|0)(\d{9})$/', $phone, $matches)) {
        $number = $matches[2];
        return '+33 ' . substr($number, 0, 1) . ' ' . 
               substr($number, 1, 2) . ' ' . 
               substr($number, 3, 2) . ' ' . 
               substr($number, 5, 2) . ' ' . 
               substr($number, 7, 2);
    }
    
    return $phone;
}

// Initialisation de la base de données globale
try {
    $database = new Database();
    $GLOBALS['db'] = $database->getConnection();
} catch (Exception $e) {
    logError('Erreur de connexion à la base de données', ['error' => $e->getMessage()]);
    Response::serverError('Erreur de connexion à la base de données');
}

// Définir le mode DEBUG si nécessaire
if (!defined('DEBUG')) {
    define('DEBUG', true); // Changez à false en production
}

?>
