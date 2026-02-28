<?php
/* ========================================
   PAGE DE PROFIL UTILISATEUR
   Affiche les informations et la photo de profil
   ======================================== */
require_once 'config/connexion.php';
require_once 'includes/authentification.php';
require_once 'includes/fonctions_users.php';

$userId = $_GET['id'] ?? $_SESSION['user_id'] ?? null;
if (!$userId) {
    header("Location: index.php");
    exit;
}

$user = getUserById($userId);
if (!$user) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - <?= htmlspecialchars($user['prenom'] . ' ' . $user['nom']) ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <div style="max-width: 600px; margin: 50px auto;">
            <div style="background: white; border-radius: 24px; padding: 40px; box-shadow: var(--shadow-xl); text-align: center;">
                <?php if(!empty($user['photo_profil'])): ?>
                    <img src="<?= getPhotoProfilUrl($user['photo_profil']) ?>" 
                         alt="Photo de profil" 
                         style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover; border: 4px solid #4f46e5; margin-bottom: 20px;">
                <?php else: ?>
                    <div style="width: 150px; height: 150px; border-radius: 50%; background: linear-gradient(135deg, #4f46e5, #7e22ce); margin: 0 auto 20px; display: flex; align-items: center; justify-content: center; color: white; font-size: 48px; font-weight: 700;">
                        <?= strtoupper(substr($user['prenom'], 0, 1) . substr($user['nom'], 0, 1)) ?>
                    </div>
                <?php endif; ?>
                
                <h1 style="font-size: 28px; margin-bottom: 8px;"><?= htmlspecialchars($user['prenom'] . ' ' . $user['nom']) ?></h1>
                <p style="color: var(--gray-500); margin-bottom: 16px;"><?= htmlspecialchars($user['email']) ?></p>
                
                <span style="display: inline-block; padding: 6px 16px; background: #f3e8ff; color: #6b21a5; border-radius: 20px; font-weight: 600;">
                    <?= $user['role'] ?>
                </span>
            </div>
        </div>
    </div>
</body>
</html>