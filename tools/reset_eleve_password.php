<?php
/* ========================================
   OUTIL CLI - RÉINITIALISATION MOT DE PASSE ÉLÈVE
   Usage: php reset_eleve_password.php email@example.com NouveauMotDePasse
   - Hash le nouveau mot de passe et met à jour l'utilisateur en base
   - Destiné aux administrateurs pour réinitialisations rapides
   ======================================== */
require_once __DIR__ . '/../config/connexion.php';

$email = $argv[1] ?? 'lucas.moreau@suivi.local';
$newPass = $argv[2] ?? 'Eleve1234';

function hashPasswordLocal($password) {
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => 10]);
}

try {
    $hashed = hashPasswordLocal($newPass);
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = ?");
    $stmt->execute([$hashed, $email]);
    if ($stmt->rowCount() > 0) {
        echo "Mot de passe pour $email mis à jour vers '$newPass'\n";
    } else {
        echo "Aucune ligne mise à jour. Vérifiez que l'email existe.\n";
    }
} catch (PDOException $e) {
    echo "Erreur: " . $e->getMessage() . "\n";
}
?>
