<?php
/* ========================================
   SCRIPT DE DOCUMENTATION DES FICHIERS
   Ajoute des en-têtes et commentaires en français
   ======================================== */
$files_to_comment = [
    // Includes - Fonctions
    [
        'path' => '../includes/fonctions_users.php',
        'header' => '/* ========================================\n   GESTION DES UTILISATEURS\n   Fonctions pour CRUD users: admin, enseignant, parent, eleve\n   ======================================== */'
    ],
    [
        'path' => '../includes/fonctions_eleves.php',
        'header' => '/* ========================================\n   GESTION DES ELEVES\n   Fonctions: recuperer, lier, obtenir bulletins\n   ======================================== */'
    ],
    [
        'path' => '../includes/fonctions_matieres.php',
        'header' => '/* ========================================\n   GESTION DES MATIERES\n   Fonctions: CRUD matieres, attribution enseignants\n   ======================================== */'
    ],
    [
        'path' => '../includes/fonctions_notes.php',
        'header' => '/* ========================================\n   GESTION DES NOTES\n   Fonctions: CRUD notes, calcul moyennes\n   ======================================== */'
    ],
    [
        'path' => '../includes/fonctions_absences.php',
        'header' => '/* ========================================\n   GESTION DES ABSENCES\n   Fonctions: CRUD absences, justifications\n   ======================================== */'
    ],
    [
        'path' => '../includes/fonctions_classes.php',
        'header' => '/* ========================================\n   GESTION DES CLASSES\n   Fonctions: CRUD classes, inscriptions, annee scolaire\n   ======================================== */'
    ],
    [
        'path' => '../includes/fonctions_com.php',
        'header' => '/* ========================================\n   GESTION DES COMMUNICATIONS\n   Fonctions: CRUD communications, messages, devoirs\n   ======================================== */'
    ],
];
foreach ($files_to_comment as $file_info) {
    $path = __DIR__ . '/' . $file_info['path'];
    if (file_exists($path)) {
        $content = file_get_contents($path);
        // Verifier si le fichier commence deja par un commentaire de header
        if (!preg_match('/^<\?php\s*\/\*/', $content)) {
            // Remplacer le <?php initial par <?php + header
            $new_content = str_replace(
                '<?php',
                '<?php' . "\n" . $file_info['header'],
                $content,
                1
            );
            // Ecrire le fichier modifie
            if (file_put_contents($path, $new_content)) {
                echo "✓ Commente: " . $file_info['path'] . "\n";
            } else {
                echo "✗ Erreur: " . $file_info['path'] . "\n";
            }
        } else {
            echo "→ Deja commente: " . $file_info['path'] . "\n";
        }
    } else {
        echo "? Fichier non trouve: " . $file_info['path'] . "\n";
    }
}
echo "\nFichiers traites avec succes!\n";
?>
