<?php
/* ========================================
   GESTION DES NOTES
   Fonctions: CRUD notes, calcul moyennes par eleve et matiere
   ======================================== */
require_once __DIR__ . '/../config/connexion.php';
/* Recuperer toutes les notes pour un eleve et une matiere */
function getNotesEleve($eleve_id, $matiere_id = null) {
    global $pdo;
    $query = "SELECT n.*, m.nom as matiere_nom FROM notes n LEFT JOIN matieres m ON n.matiere_id = m.id WHERE n.eleve_id = ?";
    $params = [$eleve_id];
    if ($matiere_id) {
        $query .= " AND n.matiere_id = ?";
        $params[] = $matiere_id;
    }
    $query .= " ORDER BY n.date_notation DESC";
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    return $stmt->fetchAll();
}
// Obtenir une note par ID
function getNoteById($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT n.*, m.nom as matiere_nom FROM notes n LEFT JOIN matieres m ON n.matiere_id = m.id WHERE n.id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}
// Créer une note
function createNote($eleve_id, $matiere_id, $valeur, $coefficient = 1, $observation = '') {
    global $pdo;
    // Valider la note (0-20)
    if ($valeur < 0 || $valeur > 20) {
        return ['success' => false, 'message' => 'La note doit être entre 0 et 20'];
    }
    try {
        $stmt = $pdo->prepare("INSERT INTO notes (eleve_id, matiere_id, valeur, coefficient, observation) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$eleve_id, $matiere_id, $valeur, $coefficient, $observation]);
        return ['success' => true, 'id' => $pdo->lastInsertId()];
    } catch (PDOException $e) {
        error_log("Erreur création note: " . $e->getMessage());
        return ['success' => false, 'message' => 'Erreur lors de la création'];
    }
}
// Mettre à jour une note
function updateNote($id, $valeur, $coefficient = 1, $observation = '') {
    global $pdo;
    if ($valeur < 0 || $valeur > 20) {
        return ['success' => false, 'message' => 'La note doit être entre 0 et 20'];
    }
    try {
        $stmt = $pdo->prepare("UPDATE notes SET valeur = ?, coefficient = ?, observation = ? WHERE id = ?");
        $stmt->execute([$valeur, $coefficient, $observation, $id]);
        return ['success' => true];
    } catch (PDOException $e) {
        error_log("Erreur mise à jour note: " . $e->getMessage());
        return ['success' => false, 'message' => 'Erreur lors de la mise à jour'];
    }
}
// Supprimer une note
function deleteNote($id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("DELETE FROM notes WHERE id = ?");
        $stmt->execute([$id]);
        return ['success' => true];
    } catch (PDOException $e) {
        error_log("Erreur suppression note: " . $e->getMessage());
        return ['success' => false, 'message' => 'Erreur lors de la suppression'];
    }
}
// Calculer la moyenne d'un élève
function calculateMoyenne($eleve_id, $matiere_id = null) {
    global $pdo;
    $query = "SELECT SUM(n.valeur * n.coefficient) / SUM(n.coefficient) as moyenne FROM notes n WHERE n.eleve_id = ?";
    $params = [$eleve_id];
    if ($matiere_id) {
        $query .= " AND n.matiere_id = ?";
        $params[] = $matiere_id;
    }
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $result = $stmt->fetch();
    return $result['moyenne'] ? round($result['moyenne'], 2) : 0;
}
// Obtenir les notes d'une classe
function getNotesClasse($classe_id, $matiere_id = null) {
    global $pdo;
    $query = "SELECT n.*, CONCAT(u.nom, ' ', u.prenom) as eleve_nom, m.nom as matiere_nom FROM notes n LEFT JOIN users u ON n.eleve_id = u.id LEFT JOIN matieres m ON n.matiere_id = m.id INNER JOIN eleves_classes ec ON n.eleve_id = ec.eleve_id WHERE ec.classe_id = ?";
    $params = [$classe_id];
    if ($matiere_id) {
        $query .= " AND n.matiere_id = ?";
        $params[] = $matiere_id;
    }
    $query .= " ORDER BY u.nom, u.prenom, m.nom";
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    return $stmt->fetchAll();
}
// Obtenir les notes pour un enseignant (toutes les matières qu'il/elle enseigne)
function getNotesByEnseignant($enseignant_id) {
    global $pdo;
    $query = "SELECT n.*, CONCAT(u.nom, ' ', u.prenom) as eleve_nom, m.nom as matiere_nom FROM notes n LEFT JOIN users u ON n.eleve_id = u.id LEFT JOIN matieres m ON n.matiere_id = m.id WHERE m.enseignant_id = ? ORDER BY u.nom, u.prenom, m.nom";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$enseignant_id]);
    return $stmt->fetchAll();
}
?>
