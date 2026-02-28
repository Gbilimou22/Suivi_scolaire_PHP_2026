<?php
/* ========================================
   GESTION DES COMMUNICATIONS
   Fonctions: CRUD communications, messages, devoirs, reunions
   ======================================== */
require_once __DIR__ . '/../config/connexion.php';
/* Recuperer toutes les communications */
function getCommunications($classe_id = null, $type = null, $limit = null) {
    global $pdo;
    $query = "SELECT c.*, CONCAT(u.nom, ' ', u.prenom) as auteur_nom FROM communications c LEFT JOIN users u ON c.auteur_id = u.id WHERE 1=1";
    $params = [];
    if ($classe_id) {
        $query .= " AND (c.classe_id = ? OR c.classe_id IS NULL)";
        $params[] = $classe_id;
    }
    if ($type) {
        $query .= " AND c.type = ?";
        $params[] = $type;
    }
    $query .= " ORDER BY c.date_creation DESC";
    if ($limit) {
        $query .= " LIMIT ?";
        $params[] = $limit;
    }
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    return $stmt->fetchAll();
}
// Obtenir une communication par ID
function getCommunicationById($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT c.*, CONCAT(u.nom, ' ', u.prenom) as auteur_nom FROM communications c LEFT JOIN users u ON c.auteur_id = u.id WHERE c.id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}
// Créer une communication
function createCommunication($titre, $contenu, $auteur_id, $classe_id = null, $type = 'INFO') {
    global $pdo;
    try {
        $stmt = $pdo->prepare("INSERT INTO communications (titre, contenu, auteur_id, classe_id, type) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$titre, $contenu, $auteur_id, $classe_id, $type]);
        return ['success' => true, 'id' => $pdo->lastInsertId()];
    } catch (PDOException $e) {
        error_log("Erreur création communication: " . $e->getMessage());
        return ['success' => false, 'message' => 'Erreur lors de la création'];
    }
}
// Mettre à jour une communication
function updateCommunication($id, $titre, $contenu, $type = 'INFO') {
    global $pdo;
    try {
        $stmt = $pdo->prepare("UPDATE communications SET titre = ?, contenu = ?, type = ? WHERE id = ?");
        $stmt->execute([$titre, $contenu, $type, $id]);
        return ['success' => true];
    } catch (PDOException $e) {
        error_log("Erreur mise à jour communication: " . $e->getMessage());
        return ['success' => false, 'message' => 'Erreur lors de la mise à jour'];
    }
}
// Supprimer une communication
function deleteCommunication($id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("DELETE FROM communications WHERE id = ?");
        $stmt->execute([$id]);
        return ['success' => true];
    } catch (PDOException $e) {
        error_log("Erreur suppression communication: " . $e->getMessage());
        return ['success' => false, 'message' => 'Erreur lors de la suppression'];
    }
}
// Obtenir les communications pour une classe
function getCommunicationsClasse($classe_id, $type = null) {
    global $pdo;
    $query = "SELECT c.*, CONCAT(u.nom, ' ', u.prenom) as auteur_nom FROM communications c LEFT JOIN users u ON c.auteur_id = u.id WHERE c.classe_id = ?";
    $params = [$classe_id];
    if ($type) {
        $query .= " AND c.type = ?";
        $params[] = $type;
    }
    $query .= " ORDER BY c.date_creation DESC";
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    return $stmt->fetchAll();
}
// Compter les communications d'une classe
function countCommunicationsClasse($classe_id, $type = null) {
    global $pdo;
    $query = "SELECT COUNT(*) as count FROM communications WHERE classe_id = ?";
    $params = [$classe_id];
    if ($type) {
        $query .= " AND type = ?";
        $params[] = $type;
    }
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $result = $stmt->fetch();
    return $result['count'];
}

/* ========================================
   FONCTIONS DE MESSAGERIE (Messages privés)
   - Table `messages` utilisée pour échanges privés entre users
   ======================================== */

/**
 * Crée la table messages si elle n'existe pas (safe)
 */
function ensureMessagesTable() {
    global $pdo;
    $sql = "CREATE TABLE IF NOT EXISTS messages (
        id INT PRIMARY KEY AUTO_INCREMENT,
        expediteur_id INT NOT NULL,
        destinataire_id INT NOT NULL,
        eleve_id INT DEFAULT NULL,
        sujet VARCHAR(255) NOT NULL,
        message TEXT NOT NULL,
        lu BOOLEAN DEFAULT FALSE,
        date_envoi TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (expediteur_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (destinataire_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (eleve_id) REFERENCES users(id) ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    try {
        $pdo->exec($sql);
    } catch (PDOException $e) {
        error_log('Erreur création table messages: ' . $e->getMessage());
    }
}

/**
 * Envoyer un message privé d'un utilisateur à un autre
 * @param int $from
 * @param int $to
 * @param int|null $eleve_id
 * @param string $sujet
 * @param string $message
 * @return array
 */
function envoyerMessage($from, $to, $eleve_id, $sujet, $message) {
    global $pdo;
    ensureMessagesTable();
    try {
        $stmt = $pdo->prepare("INSERT INTO messages (expediteur_id, destinataire_id, eleve_id, sujet, message) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$from, $to, $eleve_id ?: null, $sujet, $message]);
        return ['success' => true, 'id' => $pdo->lastInsertId()];
    } catch (PDOException $e) {
        error_log('Erreur envoyerMessage: ' . $e->getMessage());
        return ['success' => false, 'message' => 'Erreur lors de l\'envoi du message'];
    }
}

/**
 * Récupérer les messages reçus par un utilisateur
 * @param int $userId
 * @return array
 */
function getMessagesByUser($userId) {
    global $pdo;
    ensureMessagesTable();
    $stmt = $pdo->prepare("SELECT m.*, 
        CONCAT(u.nom, ' ', u.prenom) as expediteur_nom, u.prenom as expediteur_prenom
        FROM messages m
        LEFT JOIN users u ON m.expediteur_id = u.id
        WHERE m.destinataire_id = ?
        ORDER BY m.date_envoi DESC");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

/**
 * Marquer un message comme lu
 */
function marquerMessageLu($messageId) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("UPDATE messages SET lu = 1 WHERE id = ?");
        $stmt->execute([$messageId]);
        return true;
    } catch (PDOException $e) {
        error_log('Erreur marquerMessageLu: ' . $e->getMessage());
        return false;
    }
}
?>
