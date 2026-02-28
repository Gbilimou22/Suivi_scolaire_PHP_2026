<?php
/* ========================================
   PAGE DE CONNEXION
   Authentification des utilisateurs (admin, enseignant, parent, eleve)
   Verification de l'email et mot de passe, redirection selon le role
   ======================================== */
require_once 'config/connexion.php';
require_once 'includes/authentification.php';
require_once 'includes/fonctions_users.php';
/* Verifier si l'utilisateur est deja connecte (redirection auto) */
if (isConnected()) {
    header("Location: index.php");
    exit;
}
$error = '';
/* Traiter le formulaire POST */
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
            /* Redirection selon le role de l'utilisateur */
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
    <title>Connexion - Suivi Scolaire</title>
    <link rel="stylesheet" href="assets/css/style_login_reg.css">
    
</head>
<body class="login-page">
    <div class="login-container">
        <h1>📚  Suivi Scolaire 📚 </h1>
        <h2>Connexion</h2>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>
        <form method="POST" class="login-form">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary">Se connecter</button>
        </form>
        <p class="login-footer">
            Pas de compte? <a href="register.php">S'inscrire</a>
        </p>
    </div>
</body>
</html>
