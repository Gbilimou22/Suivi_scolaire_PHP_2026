<?php
/* ========================================
   SCRIPT DE TEST - CONNEXION ÉLÈVE
   Vérifie rapidement si un mot de passe de test
   correspond à l'utilisateur indiqué (usage CLI).
   ======================================== */
require_once __DIR__ . '/../config/connexion.php';
require_once __DIR__ . '/../includes/fonctions_users.php';

$email = 'lucas.moreau@suivi.local';
$testPasswords = ['Password123', 'password', 'secret', 'Azerty123', 'Pass@123', 'Admin123', 'Test1234'];

$user = getUserByEmail($email);
if (!$user) {
    echo "Utilisateur introuvable pour $email\n";
    exit;
}

echo "Utilisateur trouvé: id={$user['id']} rôle={$user['role']} actif={$user['actif']}\n";
foreach ($testPasswords as $p) {
    if (password_verify($p, $user['password'])) {
        echo "Mot de passe trouvé: $p\n";
        exit;
    }
}

echo "Aucun mot de passe de test ne correspond. Il faut le mot de passe réel.\n";
var_export($user);
?>