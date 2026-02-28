<?php
/* ========================================
   JUSTIFIER UNE ABSENCE (PARENT)
   Traitement de la justification d'absence
   ======================================== */
require_once '../includes/authentification.php';
require_once '../includes/fonctions_absences.php';
verifierAcces('PARENT');
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $absence_id = $_POST['absence_id'] ?? null;
    $justification = $_POST['justification'] ?? '';
    if(!$absence_id || trim($justification) === ''){
        header('Location: dashboard.php?error=1');
        exit;
    }
    // On marque l'absence comme justifiée (parent fournit la justification)
    $res = updateAbsence($absence_id, 1, $justification);
    if($res['success']){
        header('Location: dashboard.php?justified=1');
    } else {
        header('Location: dashboard.php?error=1');
    }
    exit;
}
header('Location: dashboard.php');
exit;
?>
