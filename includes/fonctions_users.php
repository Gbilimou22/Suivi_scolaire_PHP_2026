<?php
/* ========================================
   GESTION DES UTILISATEURS
   Fonctions pour CRUD users: admin, enseignant, parent, eleve
   ======================================== */
require_once __DIR__ . '/../config/connexion.php';
/* Recuperer tous les utilisateurs, optionnellement filtres par role et statut */
function getUsers($role = null, $actif = true) {
    global $pdo;
    $query = "SELECT * FROM users WHERE actif = ?";
    $params = [$actif];
    if ($role) {
        $query .= " AND role = ?";
        $params[] = $role;
    }
    $query .= " ORDER BY nom, prenom";
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    return $stmt->fetchAll();
}
// Obtenir un utilisateur par ID
function getUserById($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
// Obtenir un utilisateur par email
function getUserByEmail($email) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    return $stmt->fetch();
}
// Créer un nouvel utilisateur
/**
 * Créer un nouvel utilisateur
 * @param string $nom
 * @param string $prenom
 * @param string $email
 * @param string $password
 * @param string $role
 * @param array $photo (optionnel) Fichier photo $_FILES['photo']
 * @return array Succès ou erreur avec message
 */
function createUser($nom, $prenom, $email, $password, $role, $photo = null) {
    global $pdo;
    
    try {
        // Vérifier si l'email existe déjà
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            return ['success' => false, 'message' => 'Cet email est déjà utilisé'];
        }
        
        // Upload de la photo si fournie
        $photoFilename = null;
        if ($photo && isset($photo['error']) && $photo['error'] !== UPLOAD_ERR_NO_FILE) {
            $uploadResult = uploadPhotoProfil($photo);
            if (!$uploadResult['success']) {
                return ['success' => false, 'message' => $uploadResult['message']];
            }
            $photoFilename = $uploadResult['filename'];
        }
        
        // Hasher le mot de passe
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        // Insérer l'utilisateur
        $sql = "INSERT INTO users (nom, prenom, email, password, role, photo_profil, date_creation, actif) 
                VALUES (?, ?, ?, ?, ?, ?, NOW(), 1)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nom, $prenom, $email, $hashedPassword, $role, $photoFilename]);
        
        $userId = $pdo->lastInsertId();
        
        return [
            'success' => true,
            'id' => $userId,
            'message' => 'Utilisateur créé avec succès',
            'photo' => $photoFilename
        ];
        
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Erreur base de données: ' . $e->getMessage()];
    }
}
// Mettre à jour un utilisateur
/**
 * Modifier un utilisateur existant
 * @param int $id
 * @param string $nom
 * @param string $prenom
 * @param string $email
 * @param string $role
 * @param array $photo (optionnel) Nouvelle photo
 * @param bool $supprimerPhoto Supprimer la photo actuelle
 * @return array
 */
function updateUser($id, $nom, $prenom, $email, $role, $photo = null, $supprimerPhoto = false) {
    global $pdo;
    
    try {
        // Récupérer l'ancienne photo
        $stmt = $pdo->prepare("SELECT photo_profil FROM users WHERE id = ?");
        $stmt->execute([$id]);
        $oldPhoto = $stmt->fetchColumn();
        
        $photoFilename = $oldPhoto;
        
        // Gestion de la nouvelle photo
        if ($photo && isset($photo['error']) && $photo['error'] !== UPLOAD_ERR_NO_FILE) {
            // Upload nouvelle photo
            $uploadResult = uploadPhotoProfil($photo);
            if (!$uploadResult['success']) {
                return ['success' => false, 'message' => $uploadResult['message']];
            }
            $photoFilename = $uploadResult['filename'];
            
            // Supprimer l'ancienne photo
            if ($oldPhoto) {
                supprimerPhotoProfil($oldPhoto);
            }
        }
        
        // Suppression demandée de la photo
        if ($supprimerPhoto && $oldPhoto) {
            supprimerPhotoProfil($oldPhoto);
            $photoFilename = null;
        }
        
        // Mise à jour
        $sql = "UPDATE users SET nom = ?, prenom = ?, email = ?, role = ?, photo_profil = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nom, $prenom, $email, $role, $photoFilename, $id]);
        
        return ['success' => true, 'message' => 'Utilisateur modifié avec succès'];
        
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Erreur base de données: ' . $e->getMessage()];
    }
}
// Changer le mot de passe
function changePassword($id, $oldPassword, $newPassword) {
    global $pdo;
    $user = getUserById($id);
    if (!$user) {
        return ['success' => false, 'message' => 'Utilisateur non trouvé'];
    }
    if (!password_verify($oldPassword, $user['password'])) {
        return ['success' => false, 'message' => 'Ancien mot de passe incorrect'];
    }
    if (!validatePassword($newPassword)) {
        return ['success' => false, 'message' => 'Le mot de passe doit contenir au moins 8 caractères'];
    }
    try {
        $hashedPassword = hashPassword($newPassword);
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->execute([$hashedPassword, $id]);
        return ['success' => true];
    } catch (PDOException $e) {
        error_log("Erreur changement mot de passe: " . $e->getMessage());
        return ['success' => false, 'message' => 'Erreur lors du changement'];
    }
}
// Supprimer un utilisateur
function deleteUser($id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("UPDATE users SET actif = 0 WHERE id = ?");
        $stmt->execute([$id]);
        return ['success' => true];
    } catch (PDOException $e) {
        error_log("Erreur suppression utilisateur: " . $e->getMessage());
        return ['success' => false, 'message' => 'Erreur lors de la suppression'];
    }
}
// Compter les utilisateurs par rôle
function countUsersByRole($role) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM users WHERE role = ? AND actif = 1");
    $stmt->execute([$role]);
    $result = $stmt->fetch();
    return $result['count'];
}


/* ========================================
   FONCTIONS POUR LA GESTION DES PHOTOS DE PROFIL
   ======================================== */

/**
 * Upload et traitement de la photo de profil
 * @param array $file Le fichier $_FILES['photo']
 * @return array Succès ou erreur avec le nom du fichier
 */
function uploadPhotoProfil($file) {
    $uploadDir = __DIR__ . '/../uploads/profils/';
    $maxSize = 2 * 1024 * 1024; // 2MB
    $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
    
    // Vérifier si un fichier a été uploadé
    if ($file['error'] === UPLOAD_ERR_NO_FILE) {
        return ['success' => true, 'filename' => null];
    }
    
    // Vérifier s'il y a une erreur d'upload
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'Erreur lors de l\'upload du fichier'];
    }
    
    // Vérifier la taille
    if ($file['size'] > $maxSize) {
        return ['success' => false, 'message' => 'Le fichier est trop volumineux (max 2MB)'];
    }
    
    // Vérifier le type
    if (!in_array($file['type'], $allowedTypes)) {
        return ['success' => false, 'message' => 'Type de fichier non autorisé (JPG, PNG, GIF uniquement)'];
    }
    
    // Créer le dossier si nécessaire
    if (!is_dir($uploadDir)) {
        @mkdir($uploadDir, 0755, true);
    }

    // Générer un nom unique
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid('profil_') . '_' . time() . '.' . $extension;
    $uploadPath = $uploadDir . $filename;
    
    // Déplacer le fichier
    if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
        // Redimensionner l'image si nécessaire (optionnel)
        redimensionnerImage($uploadPath, 300, 300);
        return ['success' => true, 'filename' => $filename];
    } else {
        return ['success' => false, 'message' => 'Erreur lors de la sauvegarde du fichier'];
    }
}

/**
 * Redimensionner une image (optionnel)
 * @param string $filePath Chemin de l'image
 * @param int $maxWidth Largeur maximale
 * @param int $maxHeight Hauteur maximale
 */
function redimensionnerImage($filePath, $maxWidth = 300, $maxHeight = 300) {
    list($width, $height, $type) = getimagesize($filePath);
    
    // Calculer les nouvelles dimensions
    $ratio = min($maxWidth / $width, $maxHeight / $height);
    $newWidth = round($width * $ratio);
    $newHeight = round($height * $ratio);
    
    // Créer une nouvelle image
    $src = null;
    switch ($type) {
        case IMAGETYPE_JPEG:
            $src = imagecreatefromjpeg($filePath);
            break;
        case IMAGETYPE_PNG:
            $src = imagecreatefrompng($filePath);
            break;
        case IMAGETYPE_GIF:
            $src = imagecreatefromgif($filePath);
            break;
        default:
            return;
    }
    
    $dst = imagecreatetruecolor($newWidth, $newHeight);
    
    // Préserver la transparence pour PNG
    if ($type == IMAGETYPE_PNG) {
        imagealphablending($dst, false);
        imagesavealpha($dst, true);
        $transparent = imagecolorallocatealpha($dst, 255, 255, 255, 127);
        imagefilledrectangle($dst, 0, 0, $newWidth, $newHeight, $transparent);
    }
    
    imagecopyresampled($dst, $src, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
    
    // Sauvegarder
    switch ($type) {
        case IMAGETYPE_JPEG:
            imagejpeg($dst, $filePath, 85);
            break;
        case IMAGETYPE_PNG:
            imagepng($dst, $filePath, 8);
            break;
        case IMAGETYPE_GIF:
            imagegif($dst, $filePath);
            break;
    }
    
    imagedestroy($src);
    imagedestroy($dst);
}

/**
 * Supprimer une photo de profil
 * @param string $filename Nom du fichier
 * @return bool
 */
function supprimerPhotoProfil($filename) {
    if (empty($filename)) {
        return true;
    }

    $filePath = __DIR__ . '/../uploads/profils/' . $filename;
    if (file_exists($filePath)) {
        return unlink($filePath);
    }
    return true;
}

/**
 * Récupérer l'URL de la photo de profil
 * @param string $filename Nom du fichier
 * @return string URL complète
 */
function getPhotoProfilUrl($filename) {
    // Chemin fichier sur le serveur
    $filePath = __DIR__ . '/../uploads/profils/' . $filename;

    if (empty($filename) || !file_exists($filePath)) {
        // Retourner un avatar générique
        return 'https://ui-avatars.com/api/?name=User&background=4f46e5&color=fff&size=128';
    }

    // Utiliser l'URL de l'application si définie
    if (defined('APP_URL') && APP_URL) {
        return rtrim(APP_URL, '/') . '/uploads/profils/' . $filename;
    }

    // Chemin relatif par défaut
    return 'uploads/profils/' . $filename;
}
?>