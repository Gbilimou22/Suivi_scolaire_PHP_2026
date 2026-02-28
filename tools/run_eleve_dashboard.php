<?php
/* ========================================
   OUTIL DE DEBUG - EXECUTION DU DASHBOARD ÉLÈVE
   But: simuler une session élève en CLI pour inclure
   et exécuter `eleve/dashboard.php` et capturer la sortie.

   Usage: php run_eleve_dashboard.php
   - Affiche le rendu (ou les erreurs) dans la console
   - Utile pour reproduire des bugs côté serveur
   ======================================== */
// Afficher les erreurs pour le debug local
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../config/connexion.php';
// Démarrer la session si nécessaire (comportement des includes)
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

// Simuler un élève connecté (ID d'exemple présent dans la seed)
$_SESSION['user_id'] = 4;
$_SESSION['role'] = 'ELEVE';
$_SESSION['nom'] = 'Moreau';
$_SESSION['prenom'] = 'Lucas';
$_SESSION['email'] = 'lucas.moreau@suivi.local';

// Se placer dans le répertoire comme le ferait le serveur
chdir(__DIR__ . '/../eleve');

// Capturer la sortie du dashboard
ob_start();
try {
    include 'dashboard.php';
} catch (Throwable $e) {
    echo "Exception capturée: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString();
}
$out = ob_get_clean();
echo "=== OUTPUT START ===\n";
echo $out;
echo "\n=== OUTPUT END ===\n";
?>
