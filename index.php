<?php
/* ========================================
   PAGE D'ACCUEIL / REDIRECTION
   Point d'entree de l'application
   Redirige vers login ou vers le dashboard selon l'authentification
   ======================================== */
require_once 'config/connexion.php';
require_once 'includes/authentification.php';
require_once 'includes/fonctions_users.php';
require_once 'includes/fonctions_classes.php';
require_once 'includes/fonctions_notes.php';
require_once 'includes/fonctions_absences.php';
require_once 'includes/fonctions_matieres.php';
require_once 'includes/fonctions_eleves.php';
require_once 'includes/fonctions_com.php';
// Si déjà connecté, redirection au dashboard
if (isConnected()) {
    $user = getCurrentUser();
    switch($user['role']) {
        case 'ADMIN':
            header('Location: admin/dashboard.php');
            break;
        case 'ENSEIGNANT':
            header('Location: enseignant/dashboard.php');
            break;
        case 'PARENT':
            header('Location: parent/dashboard.php');
            break;
        case 'ELEVE':
            header('Location: eleve/dashboard.php');
            break;
    }
    exit;
}
$error = '';
// Traiter la soumission du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if (empty($email) || empty($password)) {
        $error = 'Veuillez remplir tous les champs';
    } elseif (!validateEmail($email)) {
        $error = 'Email invalide';
    } else {
        $user = getUserByEmail($email);
        if ($user && password_verify($password, $user['password']) && $user['actif']) {
            connecterUtilisateur($user);
            // Redirection selon rôle
            switch($user['role']) {
                case 'ADMIN':
                    header('Location: admin/dashboard.php');
                    break;
                case 'ENSEIGNANT':
                    header('Location: enseignant/dashboard.php');
                    break;
                case 'PARENT':
                    header('Location: parent/dashboard.php');
                    break;
                case 'ELEVE':
                    header('Location: eleve/dashboard.php');
                    break;
            }
            exit;
        } else {
            $error = 'Email ou mot de passe incorrect';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - Suivi Scolaire</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/style-override.css">
</head>
<body class="login-page">
    <div class="login-container">
        <h1>📚 Suivi Scolaire</h1>
        <h2>Bienvenue</h2>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= escape($error) ?></div>
        <?php endif; ?>
        <form method="POST" class="login-form" id="loginForm">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required autofocus>
            </div>
            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary">Se connecter</button>
        </form>
        <hr>
        <p class="login-footer">
            Vous n'avez pas de compte? <a href="register.php">S'inscrire ici</a>
        </p>
        <div>
            <p><strong>Comptes de test:</strong></p>
            <small>
                Admin: admin@scolaire.com<br>
                Enseignant: enseignant@scolaire.com<br>
                Parent: parent1@gmail.com<br>
                Élève: cat@gmail.com<br>
                <em>Mot de passe: Admin123</em><br>
                <em>Mot de passe: E12345678e</em><br>
                <em>Mot de passe: P12345678p</em><br>
                <em>Mot de passe: Cat12345678</em><br>
            </small>
        </div>
    </div>
    <script src="assets/js/script.js"></script>
</body>
</html>