<?php
/**
 * Configuration générale de l'application
 * AuPiedAvion - Centre d'accueil / Hôtel
 */

// Configuration de l'application
define('APP_NAME', 'AuPiedAvion');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'http://localhost/AuPiedAvion');

// Configuration de la base de données
define('DB_HOST', 'localhost');
define('DB_NAME', 'aupiedavion');
define('DB_USER', 'root');
define('DB_PASS', '');

// Configuration de sécurité
define('JWT_SECRET', 'votre_cle_secrete_jwt_ici_changez_la');
define('SESSION_LIFETIME', 3600); // 1 heure
define('PASSWORD_MIN_LENGTH', 8);

// Configuration CORS
define('CORS_ALLOWED_ORIGINS', [
    'http://localhost:3000',
    'http://localhost:3001',
    'http://127.0.0.1:3000',
    'http://127.0.0.1:3001'
]);

// Configuration des uploads
define('UPLOAD_DIR', '../assets/uploads/');
define('UPLOAD_MAX_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_IMAGE_TYPES', ['jpg', 'jpeg', 'png', 'gif', 'webp']);

// Configuration email
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'votre_email@gmail.com');
define('SMTP_PASSWORD', 'votre_mot_de_passe_app');
define('FROM_EMAIL', 'noreply@aupiedavion.com');
define('FROM_NAME', 'AuPiedAvion');

// Configuration des réservations
define('RESERVATION_ADVANCE_DAYS', 365); // Réservations jusqu'à 1 an à l'avance
define('RESERVATION_MIN_DAYS', 1); // Minimum 1 jour avant
define('CANCELLATION_HOURS', 24); // Annulation possible jusqu'à 24h avant

// Configuration des chambres
define('DEFAULT_CHAMBRE_CAPACITE', 2);
define('DEFAULT_CHAMBRE_PRIX', 89.00);

// Configuration des salles
define('DEFAULT_SALLE_CAPACITE', 10);
define('DEFAULT_SALLE_PRIX', 45.00);

// Configuration du site
define('SITE_EMAIL', 'contact@aupiedavion.com');
define('SITE_PHONE', '+33 1 23 45 67 89');
define('SITE_ADDRESS', '123 Avenue de la Paix, 75000 Paris');

// Timezone
date_default_timezone_set('Europe/Paris');

// Headers de sécurité
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');

// Configuration des erreurs (à désactiver en production)
if (defined('DEBUG') && DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}
?>
