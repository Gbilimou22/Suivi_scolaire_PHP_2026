<?php
/* ========================================
   PAGE D'INSCRIPTION
   Enregistrement des nouveaux utilisateurs avec validation
   ======================================== */
require_once 'config/connexion.php';
require_once 'includes/authentification.php';
require_once 'includes/fonctions_users.php';
if (isConnected()) {
    header("Location: index.php");
    exit;
}
$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';
    $role = $_POST['role'] ?? 'ELEVE';
    if (empty($nom) || empty($prenom) || empty($email) || empty($password)) {
        $error = 'Veuillez remplir tous les champs';
    } elseif (!validateEmail($email)) {
        $error = 'Email invalide';
    } elseif ($password !== $password_confirm) {
        $error = 'Les mots de passe ne correspondent pas';
    } elseif (!validatePassword($password)) {
        $error = 'Le mot de passe doit contenir au moins 8 caractères, avec une majuscule, une minuscule et un chiffre';
    } else {
        // Récupérer la photo si fournie
        $photoFile = $_FILES['photo'] ?? null;
        $result = createUser($nom, $prenom, $email, $password, $role, $photoFile);
        if ($result['success']) {
            $success = 'Inscription réussie! Veuillez vous connecter.';
        } else {
            $error = $result['message'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Suivi Scolaire</title>
    <link rel="stylesheet" href="assets/css/style_login_reg.css">
</head>
<body class="register-page">
    <div class="register-container">
        <h1>📚 Suivi Scolaire 📚 </h1>
        <h2>Inscription</h2>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div>
            <p><a href="login.php" class="btn btn-primary">Se connecter</a></p>
        <?php else: ?>
            <form method="POST" class="register-form" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="nom">Nom</label>
                    <input type="text" id="nom" name="nom" required>
                </div>
                <div class="form-group">
                    <label for="prenom">Prénom</label>
                    <input type="text" id="prenom" name="prenom" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <div class="form-group">
                    <label for="password_confirm">Confirmer mot de passe</label>
                    <input type="password" id="password_confirm" name="password_confirm" required>
                </div>
                <div class="form-group">
                    <label for="photo">Photo de profil (optionnel)</label>
                    <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/gif">
                </div>
                <button type="submit" class="btn btn-primary">S'inscrire</button>
            </form>
        <?php endif; ?>
        <p class="register-footer">
            Déjà inscrit? <a href="login.php">Se connecter</a>
        </p>
    </div>
</body>
</html>
