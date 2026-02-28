<?php
/* ========================================
   GESTION DE L'AUTHENTIFICATION ET SESSION
   ======================================== */
session_start();
/* Vérifier que la session n'a pas dépassé le timeout
   Si oui, nettoyer et renvoyer false */
function checkSessionTimeout() {
    $timeout = defined('SESSION_TIMEOUT') ? SESSION_TIMEOUT : 3600;
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $timeout)) {
        session_unset();
        session_destroy();
        return false;
    }
    $_SESSION['last_activity'] = time();
    return true;
}
/* Enregistrer l'utilisateur dans la session
   Stocke ID, rôle, nom, prénom, email */
function connecterUtilisateur($user) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['nom'] = $user['nom'];
    $_SESSION['prenom'] = $user['prenom'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['last_activity'] = time();
}
/* Détruire la session et rediriger vers l'accueil */
function deconnecterUtilisateur() {
    session_unset();
    session_destroy();
    header("Location: " . (defined('APP_URL') ? APP_URL : 'index.php'));
    exit;
}
/* Vérifier les permissions: l'utilisateur est-il connecté ET a-t-il le bon rôle? */
function verifierAcces($roles = []) {
    if (!checkSessionTimeout()) {
        header("Location: " . dirname(__FILE__) . "/../login.php");
        exit;
    }
    if (!isset($_SESSION['role'])) {
        header("Location: " . dirname(__FILE__) . "/../login.php");
        exit;
    }
    if (!empty($roles) && !in_array($_SESSION['role'], (array)$roles)) {
        die("Accès refusé. Vous n'avez pas les permissions nécessaires.");
    }
}
/* Vérifier si l'utilisateur a une session valide (connecté + pas en timeout) */
function isConnected() {
    return isset($_SESSION['user_id']) && checkSessionTimeout();
}
/* Récupérer les infos de l'utilisateur actuel depuis la session */
function getCurrentUser() {
    if (isConnected()) {
        return [
            'id' => $_SESSION['user_id'],
            'role' => $_SESSION['role'],
            'nom' => $_SESSION['nom'],
            'prenom' => $_SESSION['prenom'],
            'email' => $_SESSION['email']
        ];
    }
    return null;
}
/* Générer un token CSRF unique et le stocker en session */
function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
/* Vérifier qu'un token CSRF correspond à celui de la session */
function verifyCSRFToken($token) {
    return !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
?>