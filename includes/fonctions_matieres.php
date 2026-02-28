<?php
/* ========================================
   GESTION DES MATIERES
   Fonctions: CRUD matieres, attribution enseignants aux matieres
   ======================================== */
require_once __DIR__ . '/../config/connexion.php';
/* Recuperer toutes les matieres, optionnellement par classe et annee scolaire */
function getMatieres($classe_id = null, $year = null) {
    global $pdo;
    if (!$year) {
        $year = getCurrentSchoolYear();
    }
    $query = "SELECT m.*, c.nom_classe, CONCAT(u.nom, ' ', u.prenom) as enseignant_nom FROM matieres m LEFT JOIN classes c ON m.classe_id = c.id LEFT JOIN users u ON m.enseignant_id = u.id WHERE m.annee_scolaire = ?";
    $params = [$year];
    if ($classe_id) {
        $query .= " AND m.classe_id = ?";
        $params[] = $classe_id;
    }
    $query .= " ORDER BY c.nom_classe, m.nom";
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    return $stmt->fetchAll();
}
/* Recuperer une matiere via son ID */
function getMatiereById($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT m.*, c.nom_classe, CONCAT(u.nom, ' ', u.prenom) as enseignant_nom FROM matieres m LEFT JOIN classes c ON m.classe_id = c.id LEFT JOIN users u ON m.enseignant_id = u.id WHERE m.id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}
// Créer une matière
function createMatiere($nom, $code, $enseignant_id, $classe_id, $year = null) {
    global $pdo;
    if (!$year) {
        $year = getCurrentSchoolYear();
    }
    try {
        $stmt = $pdo->prepare("INSERT INTO matieres (nom, code, enseignant_id, classe_id, annee_scolaire) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$nom, $code, $enseignant_id, $classe_id, $year]);
        return ['success' => true, 'id' => $pdo->lastInsertId()];
    } catch (PDOException $e) {
        error_log("Erreur création matière: " . $e->getMessage());
        return ['success' => false, 'message' => 'Erreur lors de la création'];
    }
}
// Mettre à jour une matière
function updateMatiere($id, $nom, $code, $enseignant_id, $classe_id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("UPDATE matieres SET nom = ?, code = ?, enseignant_id = ?, classe_id = ? WHERE id = ?");
        $stmt->execute([$nom, $code, $enseignant_id, $classe_id, $id]);
        return ['success' => true];
    } catch (PDOException $e) {
        error_log("Erreur mise à jour matière: " . $e->getMessage());
        return ['success' => false, 'message' => 'Erreur lors de la mise à jour'];
    }
}
// Supprimer une matière
function deleteMatiere($id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("DELETE FROM matieres WHERE id = ?");
        $stmt->execute([$id]);
        return ['success' => true];
    } catch (PDOException $e) {
        error_log("Erreur suppression matière: " . $e->getMessage());
        return ['success' => false, 'message' => 'Erreur lors de la suppression'];
    }
}
// Obtenir les matières d'une classe
function getMatieresClasse($classe_id, $year = null) {
    global $pdo;
    if (!$year) {
        $year = getCurrentSchoolYear();
    }
    $stmt = $pdo->prepare("SELECT m.* FROM matieres m WHERE m.classe_id = ? AND m.annee_scolaire = ? ORDER BY m.nom");
    $stmt->execute([$classe_id, $year]);
    return $stmt->fetchAll();
}
// Obtenir les matières d'un enseignant
function getMatieresByEnseignant($enseignant_id, $year = null) {
    global $pdo;
    if (!$year) {
        $year = getCurrentSchoolYear();
    }
    $stmt = $pdo->prepare("SELECT m.*, c.nom_classe, CONCAT(u.nom, ' ', u.prenom) as enseignant_nom FROM matieres m LEFT JOIN classes c ON m.classe_id = c.id LEFT JOIN users u ON m.enseignant_id = u.id WHERE m.enseignant_id = ? AND m.annee_scolaire = ? ORDER BY c.nom_classe, m.nom");
    $stmt->execute([$enseignant_id, $year]);
    return $stmt->fetchAll();
}
?>