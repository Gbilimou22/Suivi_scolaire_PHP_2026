<?php
/* ========================================
	SCRIPT DE TEST - CREATION D'ABSENCE
	Utilisé en CLI pour tester la fonction createAbsence
	- Fournit des valeurs d'exemple
	- Affiche le résultat de l'opération
	======================================== */
require_once __DIR__ . '/../config/connexion.php';
require_once __DIR__ . '/../includes/fonctions_absences.php';

// Valeurs de test (présentes dans le jeu de données d'exemple)
$eleve_id = 4;
$classe_id = 1;
$date_absence = '2025-10-01';
$enseignant_id = 2;
$justifiee = false;
$justification = 'Test CLI absence';

// Appel de la fonction métier et affichage du résultat
$res = createAbsence($eleve_id, $classe_id, $date_absence, $enseignant_id, $justifiee, $justification);
echo "Result:\n";
var_export($res);
echo "\n";
?>
