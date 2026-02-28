<?php
/* ========================================
   CONFIGURATION CENTRALE - Suivi Scolaire
   Gestion de la connexion BD et des paramètres globaux
   ======================================== */
// Configuration des erreurs et logs
error_reporting(E_ALL);
ini_set('display_errors', 0); // Pas d'affichage direct des erreurs
ini_set('log_errors', 1); // Log des erreurs dans error_log
/* ========================================
   PARAMÈTRES DE CONNEXION À LA BD
   ======================================== */
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_SOCKET', '/opt/lampp/var/mysql/mysql.sock');
define('DB_NAME', 'suivi_scolaire');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');
/* ========================================
   CONFIGURATION DE L'APPLICATION
   ======================================== */
define('APP_NAME', 'Suivi Scolaire');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'http://localhost/PROJET/SUIVI_SCOLAIRE/');
define('UPLOADS_DIR', __DIR__ . '/../uploads/');
define('MAX_UPLOAD_SIZE', 5242880); // 5MB
/* ========================================
   CONFIGURATION SESSION
   ======================================== */
define('SESSION_TIMEOUT', 3600); // 1 heure
define('REMEMBER_ME_DURATION', 604800); // 7 jours
/* ========================================
   CONNEXION PDO À LA BASE DE DONNÉES
   ======================================== */
try {
    $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";unix_socket=" . DB_SOCKET . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    error_log("Erreur de connexion BD: " . $e->getMessage());
    die("Erreur de connexion à la base de données. Veuillez contacter l'administrateur.");
}
/* ========================================
   FONCTIONS D'ÉCHAPPEMENT ET VALIDATION
   ======================================== */
/* Échappe les caractères HTML pour sécuriser l'affichage */
function escape($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}
/* Valide le format d'une adresse email */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}
// Fonction pour valider les mots de passe
function validatePassword($password) {
    // Minimum 8 caractères, au moins 1 majuscule, 1 minuscule, 1 chiffre
    return preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/', $password);
}
// Fonction pour hasher les mots de passe
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => 10]);
}
// Fonction pour vérifier les permissions
function checkPermission($requiredRole) {
    if (!isset($_SESSION['role'])) {
        return false;
    }
    return $_SESSION['role'] === $requiredRole;
}
// Fonction pour obtenir l'année scolaire actuelle
function getCurrentSchoolYear() {
    $month = date('n');
    $year = date('Y');
    if ($month < 9) {
        return ($year - 1) . '-' . $year;
    }
    return $year . '-' . ($year + 1);
}
?>