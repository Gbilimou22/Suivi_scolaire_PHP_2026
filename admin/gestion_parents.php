<?php
/* ========================================
   GESTION DES PARENTS (ADMIN) - Interface Premium
   Creation de parents et liaison avec eleves
   ======================================== */
require_once '../includes/authentification.php';
require_once '../includes/fonctions_eleves.php';
require_once '../includes/fonctions_users.php';

verifierAcces('ADMIN');

$message = '';
$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $action = $_POST['action'] ?? '';
    $parent_id = $_POST['parent_id'] ?? null;
    $eleve_id = $_POST['eleve_id'] ?? null;
    
    if($action === 'add'){
        $res = addLienParentEleve($parent_id, $eleve_id);
        if($res['success']) $message = 'Lien ajouté avec succès.'; 
        else $error = $res['message'] ?? 'Erreur lors de l\'ajout du lien.';
        
    } elseif($action === 'remove'){
        $res = removeLienParentEleve($parent_id, $eleve_id);
        if($res['success']) $message = 'Lien supprimé avec succès.'; 
        else $error = $res['message'] ?? 'Erreur lors de la suppression.';
        
    } elseif($action === 'create_parent') {
        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        
        if ($nom === '' || $prenom === '' || $email === '') {
            $error = 'Nom, prénom et email sont requis pour créer un parent.';
        } else {
            if (empty($password)) {
                $password = 'Parent' . rand(1000,9999);
            }
            $res = createUser($nom, $prenom, $email, $password, 'PARENT');
            if ($res['success']) {
                $message = 'Parent créé avec succès (ID: ' . ($res['id'] ?? '') . '). Mot de passe temporaire: <strong>' . htmlspecialchars($password) . '</strong>';
            } else {
                $error = $res['message'] ?? 'Erreur lors de la création du parent.';
            }
        }
    }
}

$eleves = getEleves();
$parents = getUsers('PARENT');

// Récupérer tous les liens
$stmt = $GLOBALS['pdo']->prepare("
    SELECT up.*, 
           e.nom as eleve_nom, e.prenom as eleve_prenom, 
           p.nom as parent_nom, p.prenom as parent_prenom, p.email as parent_email 
    FROM utilisateurs_parents up 
    JOIN users e ON up.eleve_id = e.id 
    JOIN users p ON up.parent_id = p.id 
    ORDER BY e.nom, p.nom
");
$stmt->execute();
$links = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion Parents-Élèves - Administrateur | Suivi Scolaire</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>


    <div class="container">
        <!-- En-tête de page premium -->
        <div class="page-header">
            <div class="header-content">
                <h1>
                    <i class="fas fa-heart"></i>
                    Gestion Parents-Élèves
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
                    <span>Gestion Parents</span>
                </div>
            </div>
        </div>

        <!-- Messages d'alerte -->
        <?php if($message): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <?= $message ?>
            </div>
        <?php endif; ?>
        
        <?php if($error): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i>
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <!-- Layout à deux colonnes -->
        <div class="parents-layout">
            <!-- Colonne gauche - Création de parent -->
            <div class="form-column">
                <h2>
                    <i class="fas fa-user-plus"></i>
                    Créer un nouveau parent
                </h2>

                <form method="POST">
                    <input type="hidden" name="action" value="create_parent">

                    <div class="form-group">
                        <label>
                            <i class="fas fa-user"></i>
                            Nom <span class="required">*</span>
                        </label>
                        <input type="text" name="nom" required placeholder="Ex: Dupont">
                    </div>

                    <div class="form-group">
                        <label>
                            <i class="fas fa-user"></i>
                            Prénom <span class="required">*</span>
                        </label>
                        <input type="text" name="prenom" required placeholder="Ex: Marie">
                    </div>

                    <div class="form-group">
                        <label>
                            <i class="fas fa-envelope"></i>
                            Email <span class="required">*</span>
                        </label>
                        <input type="email" name="email" required placeholder="parent@email.com">
                    </div>

                    <div class="form-group">
                        <label>
                            <i class="fas fa-lock"></i>
                            Mot de passe (optionnel)
                        </label>
                        <input type="password" name="password" placeholder="Laissez vide pour générer automatiquement">
                    </div>

                    <div class="password-info">
                        <i class="fas fa-info-circle"></i>
                        <p>Si vous laissez le mot de passe vide, un mot de passe temporaire sera généré automatiquement.</p>
                    </div>

                    <button type="submit" class="btn-submit">
                        <i class="fas fa-user-plus"></i>
                        Créer le parent
                    </button>
                </form>
            </div>

            <!-- Colonne droite - Ajout de lien -->
            <div class="form-column">
                <h2>
                    <i class="fas fa-link"></i>
                    Associer parent à élève
                </h2>

                <form method="POST">
                    <input type="hidden" name="action" value="add">

                    <div class="form-group">
                        <label>
                            <i class="fas fa-user-tie"></i>
                            Parent <span class="required">*</span>
                        </label>
                        <select name="parent_id" required>
                            <option value="">-- Sélectionner un parent --</option>
                            <?php foreach($parents as $p): ?>
                                <option value="<?= $p['id'] ?>">
                                    <?= htmlspecialchars($p['nom'] . ' ' . $p['prenom'] . ' (' . $p['email'] . ')') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>
                            <i class="fas fa-user-graduate"></i>
                            Élève <span class="required">*</span>
                        </label>
                        <select name="eleve_id" required>
                            <option value="">-- Sélectionner un élève --</option>
                            <?php foreach($eleves as $e): ?>
                                <option value="<?= $e['id'] ?>">
                                    <?= htmlspecialchars($e['nom'] . ' ' . $e['prenom']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <button type="submit" class="btn-submit">
                        <i class="fas fa-link"></i>
                        Ajouter le lien
                    </button>
                </form>
            </div>
        </div>

        <!-- Section des liens existants -->
        <div class="links-section">
            <h2>
                <i class="fas fa-users"></i>
                Liens Parent-Élève existants
                <span class="links-count"><?= count($links) ?> lien<?= count($links) > 1 ? 's' : '' ?></span>
            </h2>

            <?php if(count($links) > 0): ?>
                <!-- Version cartes pour desktop -->
                <div class="links-grid">
                    <?php foreach($links as $l): ?>
                        <div class="link-card">
                            <div class="link-role">
                                <i class="fas fa-user-graduate"></i>
                                ÉLÈVE
                            </div>
                            <div class="link-eleve">
                                <i class="fas fa-user-circle"></i>
                                <div class="eleve-info">
                                    <div class="eleve-name">
                                        <?= htmlspecialchars($l['eleve_nom'] . ' ' . $l['eleve_prenom']) ?>
                                    </div>
                                </div>
                            </div>

                            <div class="link-role">
                                <i class="fas fa-user-tie"></i>
                                PARENT
                            </div>
                            <div class="link-parent">
                                <i class="fas fa-user-circle"></i>
                                <div class="parent-info">
                                    <div class="parent-name">
                                        <?= htmlspecialchars($l['parent_nom'] . ' ' . $l['parent_prenom']) ?>
                                    </div>
                                    <div class="parent-email">
                                        <i class="fas fa-envelope"></i>
                                        <?= htmlspecialchars($l['parent_email']) ?>
                                    </div>
                                </div>
                            </div>

                            <div class="link-actions">
                                <form method="POST">
                                    <input type="hidden" name="action" value="remove">
                                    <input type="hidden" name="parent_id" value="<?= $l['parent_id'] ?>">
                                    <input type="hidden" name="eleve_id" value="<?= $l['eleve_id'] ?>">
                                    <button type="submit" class="btn-remove-link" onclick="return confirm('Supprimer ce lien ?')">
                                        <i class="fas fa-unlink"></i>
                                        Retirer le lien
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Version tableau pour fallback -->
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Élève</th>
                                <th>Parent</th>
                                <th>Email parent</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($links as $l): ?>
                                <tr>
                                    <td>
                                        <span class="role-badge role-eleve">
                                            <i class="fas fa-user-graduate"></i>
                                            <?= htmlspecialchars($l['eleve_nom'] . ' ' . $l['eleve_prenom']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="role-badge role-parent">
                                            <i class="fas fa-user-tie"></i>
                                            <?= htmlspecialchars($l['parent_nom'] . ' ' . $l['parent_prenom']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <i class="fas fa-envelope" style="color: #0f766e;"></i>
                                        <?= htmlspecialchars($l['parent_email']) ?>
                                    </td>
                                    <td>
                                        <form method="POST">
                                            <input type="hidden" name="action" value="remove">
                                            <input type="hidden" name="parent_id" value="<?= $l['parent_id'] ?>">
                                            <input type="hidden" name="eleve_id" value="<?= $l['eleve_id'] ?>">
                                            <button class="btn-remove-link" type="submit" onclick="return confirm('Supprimer le lien ?')">
                                                <i class="fas fa-trash"></i>
                                                Supprimer
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-heart-broken"></i>
                    <p>Aucun lien parent-élève pour le moment</p>
                    <p class="empty-sub">Utilisez les formulaires pour créer des liens</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>