<?php
/* ========================================
   GESTION DES UTILISATEURS (ADMIN) - Interface Premium
   Creation, modification, suppression d'utilisateurs
   ======================================== */
require_once '../config/connexion.php';
require_once '../includes/authentification.php';
require_once '../includes/fonctions_users.php';

/* Verifier que l'utilisateur est ADMIN */
verifierAcces('ADMIN');

$message = '';
$error = '';

/* Traiter POST: ajouter ou modifier un utilisateur */
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $id = $_POST['id'] ?? null;
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role = $_POST['role'] ?? 'ELEVE';
    $password = $_POST['password'] ?? '';
    $supprimerPhoto = isset($_POST['supprimer_photo']) && $_POST['supprimer_photo'] == '1';
    
    if(empty($nom) || empty($prenom) || empty($email) || empty($role)) {
        $error = 'Veuillez remplir tous les champs';
    } else {
        if($id) { // Modification
            $result = updateUser($id, $nom, $prenom, $email, $role, $_FILES['photo'] ?? null, $supprimerPhoto);
            if($result['success']) {
                $message = 'Utilisateur modifié avec succès';
            } else {
                $error = $result['message'];
            }
        } else { // Ajout
            if(empty($password)) {
                $error = 'Le mot de passe est requis pour un nouvel utilisateur';
            } else {
                $result = createUser($nom, $prenom, $email, $password, $role, $_FILES['photo'] ?? null);
                if($result['success']) {
                    $message = 'Utilisateur ajouté avec succès';
                    header("Location: gestion_users.php?success=1");
                    exit;
                } else {
                    $error = $result['message'];
                }
            }
        }
    }
}

// Supprimer
if(isset($_GET['delete'])){
    $user = getUserById($_GET['delete']);
    if ($user && $user['photo_profil']) {
        supprimerPhotoProfil($user['photo_profil']);
    }
    deleteUser($_GET['delete']);
    header("Location: gestion_users.php?deleted=1");
    exit;
}

// Edition
$userEdit = isset($_GET['edit']) ? getUserById($_GET['edit']) : null;
$users = getUsers();

// Messages via GET
$success = isset($_GET['success']) ? 'Opération réussie' : '';
$deleted = isset($_GET['deleted']) ? 'Utilisateur supprimé avec succès' : '';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion Utilisateurs - Administrateur | Suivi Scolaire</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        /* Style pour l'avatar */
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--admin-primary);
        }
        
        .user-avatar-large {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--admin-primary);
            box-shadow: var(--shadow-md);
        }
        
        .avatar-placeholder {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6b21a5, #8b5cf6);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 16px;
        }
        
        .avatar-placeholder-large {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6b21a5, #8b5cf6);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 32px;
        }
        
        /* Style pour l'aperçu de la photo */
        .photo-preview {
            margin-top: 12px;
            display: flex;
            align-items: center;
            gap: 16px;
        }
        
        .current-photo {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            background: var(--gray-100);
            border-radius: var(--radius-lg);
        }
        
        .btn-delete-photo {
            padding: 6px 12px;
            background: var(--danger-light);
            color: var(--danger);
            border: none;
            border-radius: var(--radius-md);
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        
        .btn-delete-photo:hover {
            background: var(--danger);
            color: white;
        }
    </style>
</head>
<body>

    <div class="container">
        <!-- En-tête de page premium -->
        <div class="page-header">
            <div class="header-content">
                <h1>
                    <i class="fas fa-users-cog"></i>
                    Gestion des Utilisateurs
                </h1>
                <div class="admin-info">
                    <span class="admin-badge">
                        <i class="fas fa-shield-alt"></i>
                        Administrateur
                    </span>
                </div>
                <div class="breadcrumb">
                    <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
                    <i class="fas fa-chevron-right"></i>
                    <span>Gestion Utilisateurs</span>
                </div>
            </div>
        </div>

        <!-- Messages d'alerte -->
        <?php if($message || $success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <?= htmlspecialchars($message ?: $success) ?>
            </div>
        <?php endif; ?>
        
        <?php if($deleted): ?>
            <div class="alert alert-warning">
                <i class="fas fa-trash"></i>
                <?= htmlspecialchars($deleted) ?>
            </div>
        <?php endif; ?>
        
        <?php if($error): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i>
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <!-- Layout à deux colonnes -->
        <div class="users-layout">
            <!-- Colonne gauche - Formulaire d'ajout/modification -->
            <div class="form-column">
                <h2>
                    <i class="<?= $userEdit ? 'fas fa-edit' : 'fas fa-user-plus' ?>"></i>
                    <?= $userEdit ? 'Modifier l\'utilisateur' : 'Ajouter un utilisateur' ?>
                </h2>

                <form method="POST" enctype="multipart/form-data">
                    <?php if($userEdit): ?>
                        <input type="hidden" name="id" value="<?= htmlspecialchars($userEdit['id']) ?>">
                    <?php endif; ?>

                    <div class="form-group">
                        <label>
                            <i class="fas fa-user"></i>
                            Nom <span class="required">*</span>
                        </label>
                        <input type="text" name="nom" value="<?= htmlspecialchars($userEdit['nom'] ?? '') ?>" 
                               required placeholder="Ex: Dupont">
                    </div>

                    <div class="form-group">
                        <label>
                            <i class="fas fa-user"></i>
                            Prénom <span class="required">*</span>
                        </label>
                        <input type="text" name="prenom" value="<?= htmlspecialchars($userEdit['prenom'] ?? '') ?>" 
                               required placeholder="Ex: Jean">
                    </div>

                    <div class="form-group">
                        <label>
                            <i class="fas fa-envelope"></i>
                            Email <span class="required">*</span>
                        </label>
                        <input type="email" name="email" value="<?= htmlspecialchars($userEdit['email'] ?? '') ?>" 
                               required placeholder="exemple@email.com">
                    </div>

                    <div class="form-group">
                        <label>
                            <i class="fas fa-tag"></i>
                            Rôle <span class="required">*</span>
                        </label>
                        <select name="role" required>
                            <option value="">-- Sélectionner un rôle --</option>
                            <option value="ADMIN" <?= ($userEdit['role'] ?? '') == 'ADMIN' ? 'selected' : '' ?>>Administrateur</option>
                            <option value="ENSEIGNANT" <?= ($userEdit['role'] ?? '') == 'ENSEIGNANT' ? 'selected' : '' ?>>Enseignant</option>
                            <option value="PARENT" <?= ($userEdit['role'] ?? '') == 'PARENT' ? 'selected' : '' ?>>Parent</option>
                            <option value="ELEVE" <?= ($userEdit['role'] ?? '') == 'ELEVE' ? 'selected' : '' ?>>Élève</option>
                        </select>
                    </div>

                    <?php if(!$userEdit): ?>
                        <div class="form-group">
                            <label>
                                <i class="fas fa-lock"></i>
                                Mot de passe <span class="required">*</span>
                            </label>
                            <input type="password" name="password" required 
                                   placeholder="••••••••">
                            <div class="form-help">
                                <i class="fas fa-info-circle"></i>
                                Minimum 8 caractères, avec majuscule, minuscule et chiffre
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="form-group">
                        <label>
                            <i class="fas fa-camera"></i>
                            Photo de profil
                        </label>
                        <input type="file" name="photo" accept="image/jpeg,image/png,image/gif" id="photoInput">
                        <div class="form-help">
                            <i class="fas fa-image"></i>
                            Formats acceptés: JPG, PNG, GIF. Taille max: 2MB.
                        </div>
                        
                        <?php if($userEdit && !empty($userEdit['photo_profil'])): ?>
                            <div class="photo-preview">
                                <div class="current-photo">
                                    <img src="<?= getPhotoProfilUrl($userEdit['photo_profil']) ?>" 
                                         alt="Photo actuelle" class="user-avatar">
                                    <span>Photo actuelle</span>
                                </div>
                                <label>
                                    <input type="checkbox" name="supprimer_photo" value="1">
                                    Supprimer la photo actuelle
                                </label>
                            </div>
                        <?php endif; ?>
                        
                        <div id="imagePreview" style="margin-top: 10px; display: none;">
                            <img src="" alt="Aperçu" style="max-width: 100px; max-height: 100px; border-radius: 50%;">
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-submit">
                            <i class="fas <?= $userEdit ? 'fa-check' : 'fa-user-plus' ?>"></i>
                            <?= $userEdit ? 'Modifier' : 'Ajouter' ?>
                        </button>
                        
                        <?php if($userEdit): ?>
                            <a href="gestion_users.php" class="btn-cancel">
                                <i class="fas fa-times"></i>
                                Annuler
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- Colonne droite - Liste des utilisateurs -->
            <div class="users-column">
                <div class="users-header">
                    <h2>
                        <i class="fas fa-users"></i>
                        Liste des utilisateurs
                    </h2>
                    <span class="users-count">
                        <i class="fas fa-user"></i>
                        <?= count($users) ?> utilisateur<?= count($users) > 1 ? 's' : '' ?>
                    </span>
                </div>

                <?php if(count($users) > 0): ?>
                    <div class="users-list">
                        <?php foreach($users as $u): ?>
                            <div class="user-card">
                                <div class="user-header">
                                    <?php if(!empty($u['photo_profil'])): ?>
                                        <img src="<?= getPhotoProfilUrl($u['photo_profil']) ?>" 
                                             alt="Photo de <?= htmlspecialchars($u['prenom']) ?>" 
                                             class="user-avatar">
                                    <?php else: ?>
                                        <div class="avatar-placeholder">
                                            <?= strtoupper(substr($u['prenom'], 0, 1) . substr($u['nom'], 0, 1)) ?>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="user-info">
                                        <div class="user-name">
                                            <?= htmlspecialchars($u['prenom'] . ' ' . $u['nom']) ?>
                                            <span class="role-badge role-<?= strtolower($u['role']) ?>">
                                                <?= $u['role'] ?>
                                            </span>
                                        </div>
                                        <div class="user-email">
                                            <i class="fas fa-envelope"></i>
                                            <?= htmlspecialchars($u['email']) ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="user-body">
                                    <div class="user-meta">
                                        <i class="fas fa-id-card"></i>
                                        ID: #<?= $u['id'] ?>
                                    </div>
                                    <div class="user-meta">
                                        <i class="fas fa-calendar"></i>
                                        Créé le: <?= date('d/m/Y', strtotime($u['date_creation'])) ?>
                                    </div>
                                </div>

                                <div class="user-actions">
                                    <a href="?edit=<?= $u['id'] ?>" class="btn-user-action btn-edit">
                                        <i class="fas fa-edit"></i>
                                        Modifier
                                    </a>
                                    <a href="?delete=<?= $u['id'] ?>" 
                                       class="btn-user-action btn-delete"
                                       onclick="return confirm('Êtes-vous sûr de vouloir supprimer <?= htmlspecialchars($u['prenom'] . ' ' . $u['nom']) ?> ?')">
                                        <i class="fas fa-trash"></i>
                                        Supprimer
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-users-slash"></i>
                        <p>Aucun utilisateur trouvé</p>
                        <p class="empty-sub">Commencez par ajouter votre premier utilisateur</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        // Aperçu de l'image avant upload
        document.getElementById('photoInput').addEventListener('change', function(e) {
            const preview = document.getElementById('imagePreview');
            const file = e.target.files[0];
            
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.style.display = 'block';
                    preview.querySelector('img').src = e.target.result;
                }
                reader.readAsDataURL(file);
            } else {
                preview.style.display = 'none';
            }
        });
    </script>
</body>
</html>