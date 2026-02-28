<?php
/* ========================================
   GESTION DES ABSENCES
   Fonctions: CRUD absences, justifications, rapports par eleve
   ======================================== */
require_once __DIR__ . '/../config/connexion.php';
/* Recuperer toutes les absences d'un eleve dans une plage de dates */
function getAbsencesEleve($eleve_id, $dateDebut = null, $dateFin = null) {
    global $pdo;
    $query = "SELECT a.*, c.nom_classe FROM absences a LEFT JOIN classes c ON a.classe_id = c.id WHERE a.eleve_id = ?";
    $params = [$eleve_id];
    if ($dateDebut) {
        $query .= " AND a.date_absence >= ?";
        $params[] = $dateDebut;
    }
    if ($dateFin) {
        $query .= " AND a.date_absence <= ?";
        $params[] = $dateFin;
    }
    $query .= " ORDER BY a.date_absence DESC";
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    return $stmt->fetchAll();
}
// Obtenir une absence par ID
function getAbsenceById($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT a.*, c.nom_classe, CONCAT(u.nom, ' ', u.prenom) as enseignant_nom FROM absences a LEFT JOIN classes c ON a.classe_id = c.id LEFT JOIN users u ON a.enseignant_id = u.id WHERE a.id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}
// Créer une absence
function createAbsence($eleve_id, $classe_id, $date_absence, $enseignant_id, $justifiee = false, $justification = '') {
    global $pdo;
    try {
        $stmt = $pdo->prepare("INSERT INTO absences (eleve_id, classe_id, date_absence, enseignant_id, justifiee, justification) VALUES (?, ?, ?, ?, ?, ?)");
        // Cast boolean justifiee to integer to avoid SQL strict-mode type errors
        $stmt->execute([$eleve_id, $classe_id, $date_absence, $enseignant_id, (int)$justifiee, $justification]);
        return ['success' => true, 'id' => $pdo->lastInsertId()];
    } catch (PDOException $e) {
        error_log("Erreur création absence: " . $e->getMessage());
        return ['success' => false, 'message' => 'Erreur lors de la création'];
    }
}
// Mettre à jour une absence
function updateAbsence($id, $justifiee, $justification = '') {
    global $pdo;
    try {
        $stmt = $pdo->prepare("UPDATE absences SET justifiee = ?, justification = ? WHERE id = ?");
        $stmt->execute([(int)$justifiee, $justification, $id]);
        return ['success' => true];
    } catch (PDOException $e) {
        error_log("Erreur mise à jour absence: " . $e->getMessage());
        return ['success' => false, 'message' => 'Erreur lors de la mise à jour'];
    }
}
// Supprimer une absence
function deleteAbsence($id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("DELETE FROM absences WHERE id = ?");
        $stmt->execute([$id]);
        return ['success' => true];
    } catch (PDOException $e) {
        error_log("Erreur suppression absence: " . $e->getMessage());
        return ['success' => false, 'message' => 'Erreur lors de la suppression'];
    }
}
// Obtenir les absences d'une classe
function getAbsencesClasse($classe_id, $dateDebut = null, $dateFin = null) {
    global $pdo;
    $query = "SELECT a.*, CONCAT(u.nom, ' ', u.prenom) as eleve_nom FROM absences a LEFT JOIN users u ON a.eleve_id = u.id WHERE a.classe_id = ?";
    $params = [$classe_id];
    if ($dateDebut) {
        $query .= " AND a.date_absence >= ?";
        $params[] = $dateDebut;
    }
    if ($dateFin) {
        $query .= " AND a.date_absence <= ?";
        $params[] = $dateFin;
    }
    $query .= " ORDER BY a.date_absence DESC, u.nom";
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    return $stmt->fetchAll();
}
// Obtenir les absences pour un enseignant (absences saisies par cet enseignant)
function getAbsencesByEnseignant($enseignant_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT a.*, u.nom, u.prenom, c.nom_classe FROM absences a LEFT JOIN users u ON a.eleve_id = u.id LEFT JOIN classes c ON a.classe_id = c.id WHERE a.enseignant_id = ? ORDER BY a.date_absence DESC");
    $stmt->execute([$enseignant_id]);
    return $stmt->fetchAll();
}
// Compter les absences non justifiées d'un élève
function countAbsencesNonJustifiees($eleve_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM absences WHERE eleve_id = ? AND justifiee = 0");
    $stmt->execute([$eleve_id]);
    $result = $stmt->fetch();
    return $result['count'];
}
// Compter les absences justifiées d'un élève
function countAbsencesJustifiees($eleve_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM absences WHERE eleve_id = ? AND justifiee = 1");
    $stmt->execute([$eleve_id]);
    $result = $stmt->fetch();
    return $result['count'];
}
?>
