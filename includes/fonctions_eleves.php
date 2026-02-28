<?php
/* ========================================
   GESTION DES ELEVES
   Fonctions: recuperer eleves, classes, parents, bulletins
   ======================================== */
require_once __DIR__ . '/../config/connexion.php';
/* Recuperer tous les eleves actifs */
function getEleves($actif = true) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE role = 'ELEVE' AND actif = ? ORDER BY nom, prenom");
    $stmt->execute([$actif]);
    return $stmt->fetchAll();
}
/* Recuperer un eleve via son ID */
function getEleveById($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ? AND role = 'ELEVE'");
    $stmt->execute([$id]);
    return $stmt->fetch();
}
// Obtenir les classes d'un élève
function getClassesEleve($eleve_id, $year = null) {
    global $pdo;
    if (!$year) {
        $year = getCurrentSchoolYear();
    }
    $stmt = $pdo->prepare("SELECT c.* FROM classes c INNER JOIN eleves_classes ec ON c.id = ec.classe_id WHERE ec.eleve_id = ? AND ec.annee_scolaire = ?");
    $stmt->execute([$eleve_id, $year]);
    return $stmt->fetchAll();
}
// Obtenir les parents d'un élève
function getParentsEleve($eleve_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT u.*, up.lien FROM users u INNER JOIN utilisateurs_parents up ON u.id = up.parent_id WHERE up.eleve_id = ?");
    $stmt->execute([$eleve_id]);
    return $stmt->fetchAll();
}
// Obtenir les élèves d'un parent
function getElevesParent($parent_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT u.* FROM users u INNER JOIN utilisateurs_parents up ON u.id = up.eleve_id WHERE up.parent_id = ? AND u.role = 'ELEVE'");
    $stmt->execute([$parent_id]);
    return $stmt->fetchAll();
}
// Ajouter un lien parent-élève
function addLienParentEleve($parent_id, $eleve_id, $lien = '') {
    global $pdo;
    try {
        $stmt = $pdo->prepare("INSERT INTO utilisateurs_parents (parent_id, eleve_id, lien) VALUES (?, ?, ?)");
        $stmt->execute([$parent_id, $eleve_id, $lien]);
        return ['success' => true];
    } catch (PDOException $e) {
        // Vérifier code SQLSTATE / numéro d'erreur pour doublon (1062)
        $errorInfo = $e->errorInfo;
        if (isset($errorInfo[1]) && $errorInfo[1] == 1062) {
            return ['success' => false, 'message' => 'Ce lien existe déjà'];
        }
        error_log("Erreur ajout lien parent-élève: " . $e->getMessage());
        return ['success' => false, 'message' => 'Erreur lors de l\'ajout'];
    }
}
// Supprimer un lien parent-élève
function removeLienParentEleve($parent_id, $eleve_id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("DELETE FROM utilisateurs_parents WHERE parent_id = ? AND eleve_id = ?");
        $stmt->execute([$parent_id, $eleve_id]);
        return ['success' => true];
    } catch (PDOException $e) {
        error_log("Erreur suppression lien parent-élève: " . $e->getMessage());
        return ['success' => false, 'message' => 'Erreur lors de la suppression'];
    }
}
// Obtenir les bulletins d'un élève
function getBulletinEleve($eleve_id, $classe_id) {
    global $pdo;
    $eleve = getEleveById($eleve_id);
    $classe = getClasseById($classe_id);
    if (!$eleve || !$classe) {
        return null;
    }
    $matieres = getMatieresClasse($classe_id);
    $notes = [];
    foreach ($matieres as $matiere) {
        $noteMatiere = getNotesEleve($eleve_id, $matiere['id']);
        $notes[$matiere['id']] = [
            'matiere' => $matiere,
            'notes' => $noteMatiere,
            'moyenne' => calculateMoyenne($eleve_id, $matiere['id'])
        ];
    }
    return [
        'eleve' => $eleve,
        'classe' => $classe,
        'matieres' => $notes,
        'moyenneGenerale' => calculateMoyenne($eleve_id)
    ];
}
?>
