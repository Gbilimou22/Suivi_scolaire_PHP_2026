<?php
/* ========================================
   GESTION DES CLASSES
   Fonctions: CRUD classes, inscriptions eleves, annee scolaire
   ======================================== */
require_once __DIR__ . '/../config/connexion.php';
/* Recuperer toutes les classes d'une annee scolaire */
function getClasses($year = null, $actif = true) {
    global $pdo;
    if (!$year) {
        $year = getCurrentSchoolYear();
    }
    $stmt = $pdo->prepare("SELECT c.*, CONCAT(u.nom, ' ', u.prenom) as enseignant_nom FROM classes c LEFT JOIN users u ON c.enseignant_id = u.id WHERE c.annee_scolaire = ? AND c.actif = ? ORDER BY c.niveau, c.nom_classe");
    $stmt->execute([$year, $actif]);
    return $stmt->fetchAll();
}
// Obtenir une classe par ID
function getClasseById($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT c.*, CONCAT(u.nom, ' ', u.prenom) as enseignant_nom FROM classes c LEFT JOIN users u ON c.enseignant_id = u.id WHERE c.id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}
// Créer une classe
function createClasse($nom_classe, $niveau, $enseignant_id, $year = null) {
    global $pdo;
    if (!$year) {
        $year = getCurrentSchoolYear();
    }
    try {
        $stmt = $pdo->prepare("INSERT INTO classes (nom_classe, niveau, enseignant_id, annee_scolaire) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nom_classe, $niveau, $enseignant_id, $year]);
        return ['success' => true, 'id' => $pdo->lastInsertId()];
    } catch (PDOException $e) {
        error_log("Erreur création classe: " . $e->getMessage());
        return ['success' => false, 'message' => 'Erreur lors de la création'];
    }
}
// Mettre à jour une classe
function updateClasse($id, $nom_classe, $niveau, $enseignant_id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("UPDATE classes SET nom_classe = ?, niveau = ?, enseignant_id = ? WHERE id = ?");
        $stmt->execute([$nom_classe, $niveau, $enseignant_id, $id]);
        return ['success' => true];
    } catch (PDOException $e) {
        error_log("Erreur mise à jour classe: " . $e->getMessage());
        return ['success' => false, 'message' => 'Erreur lors de la mise à jour'];
    }
}
// Supprimer une classe
function deleteClasse($id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("UPDATE classes SET actif = 0 WHERE id = ?");
        $stmt->execute([$id]);
        return ['success' => true];
    } catch (PDOException $e) {
        error_log("Erreur suppression classe: " . $e->getMessage());
        return ['success' => false, 'message' => 'Erreur lors de la suppression'];
    }
}
// Obtenir les élèves d'une classe
function getElevesClasse($classe_id, $year = null) {
    global $pdo;
    if (!$year) {
        $year = getCurrentSchoolYear();
    }
    $stmt = $pdo->prepare("SELECT u.id, u.nom, u.prenom, u.email FROM users u INNER JOIN eleves_classes ec ON u.id = ec.eleve_id WHERE ec.classe_id = ? AND ec.annee_scolaire = ? ORDER BY u.nom, u.prenom");
    $stmt->execute([$classe_id, $year]);
    return $stmt->fetchAll();
}
// Ajouter un élève à une classe
function addEleveClasse($eleve_id, $classe_id, $year = null) {
    global $pdo;
    if (!$year) {
        $year = getCurrentSchoolYear();
    }
    try {
        $stmt = $pdo->prepare("INSERT INTO eleves_classes (eleve_id, classe_id, annee_scolaire) VALUES (?, ?, ?)");
        $stmt->execute([$eleve_id, $classe_id, $year]);
        return ['success' => true];
    } catch (PDOException $e) {
        if (strpos($e->getMessage(), 'Duplicate') !== false) {
            return ['success' => false, 'message' => 'Cet élève est déjà dans cette classe'];
        }
        error_log("Erreur ajout élève classe: " . $e->getMessage());
        return ['success' => false, 'message' => 'Erreur lors de l\'ajout'];
    }
}
// Retirer un élève d'une classe
function removeEleveClasse($eleve_id, $classe_id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("DELETE FROM eleves_classes WHERE eleve_id = ? AND classe_id = ?");
        $stmt->execute([$eleve_id, $classe_id]);
        return ['success' => true];
    } catch (PDOException $e) {
        error_log("Erreur suppression élève classe: " . $e->getMessage());
        return ['success' => false, 'message' => 'Erreur lors de la suppression'];
    }
}
// Compter les élèves d'une classe
function countElevesClasse($classe_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM eleves_classes WHERE classe_id = ?");
    $stmt->execute([$classe_id]);
    $result = $stmt->fetch();
    return $result['count'];
}
?>