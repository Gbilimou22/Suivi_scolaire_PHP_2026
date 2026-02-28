<?php
/* ========================================
   GESTION DES MATIÈRES (ADMIN) - Interface Premium
   Creation, modification, suppression de matieres
   ======================================== */
require_once '../includes/authentification.php';
require_once '../includes/fonctions_matieres.php';
require_once '../includes/fonctions_classes.php';
require_once '../includes/fonctions_users.php';

verifierAcces('ADMIN');

$message = '';
$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $id = $_POST['id'] ?? null;
    $nom = $_POST['nom'] ?? '';
    $code = $_POST['code'] ?? '';
    $classe_id = $_POST['classe_id'] ?? null;
    $enseignant_id = $_POST['enseignant_id'] ?: null;
    
    if(empty($nom)) {
        $error = 'Le nom de la matière est obligatoire';
    } else {
        if($id){
            $result = updateMatiere($id, $nom, $code, $enseignant_id, $classe_id);
            if($result['success']) {
                $message = 'Matière modifiée avec succès';
            } else {
                $error = $result['message'];
            }
        } else {
            $result = createMatiere($nom, $code, $enseignant_id, $classe_id);
            if($result['success']) {
                $message = 'Matière ajoutée avec succès';
                header("Location: gestion_matieres.php?success=1");
                exit;
            } else {
                $error = $result['message'];
            }
        }
    }
}

if(isset($_GET['delete'])){
    deleteMatiere($_GET['delete']);
    header("Location: gestion_matieres.php?deleted=1");
    exit;
}

$matieres = getMatieres();
$classes = getClasses();
$enseignants = getUsers('ENSEIGNANT');
$editMatiere = isset($_GET['edit']) ? getMatiereById($_GET['edit']) : null;

// Messages via GET
$success = isset($_GET['success']) ? 'Opération réussie' : '';
$deleted = isset($_GET['deleted']) ? 'Matière supprimée avec succès' : '';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Matières - Administrateur | Suivi Scolaire</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <div class="container">
        <!-- En-tête de page premium -->
        <div class="page-header">
            <div class="header-content">
                <h1>
                    <i class="fas fa-book-open"></i>
                    Gestion des Matières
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
                    <span>Gestion Matières</span>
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
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <!-- Layout à deux colonnes -->
        <div class="matieres-layout">
            <!-- Colonne gauche - Formulaire d'ajout/modification -->
            <div class="form-column">
                <h2>
                    <i class="<?= $editMatiere ? 'fas fa-edit' : 'fas fa-plus-circle' ?>"></i>
                    <?= $editMatiere ? 'Modifier la matière' : 'Ajouter une matière' ?>
                </h2>

                <form method="POST">
                    <?php if($editMatiere): ?>
                        <input type="hidden" name="id" value="<?= htmlspecialchars($editMatiere['id']) ?>">
                    <?php endif; ?>

                    <div class="form-group">
                        <label>
                            <i class="fas fa-tag"></i>
                            Nom de la matière <span class="required">*</span>
                        </label>
                        <input type="text" name="nom" value="<?= htmlspecialchars($editMatiere['nom'] ?? '') ?>" 
                               required placeholder="Ex: Mathématiques, Français...">
                    </div>

                    <div class="form-group">
                        <label>
                            <i class="fas fa-barcode"></i>
                            Code (optionnel)
                        </label>
                        <input type="text" name="code" value="<?= htmlspecialchars($editMatiere['code'] ?? '') ?>" 
                               placeholder="Ex: MATH, FR, HG...">
                        <?php if(!empty($editMatiere['code'])): ?>
                            <span class="code-preview"><?= htmlspecialchars($editMatiere['code']) ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label>
                            <i class="fas fa-school"></i>
                            Classe associée
                        </label>
                        <select name="classe_id">
                            <option value="">-- Aucune classe spécifique --</option>
                            <?php foreach($classes as $c): ?>
                                <option value="<?= $c['id'] ?>" <?= ($editMatiere['classe_id'] ?? '') == $c['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($c['nom_classe']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>
                            <i class="fas fa-chalkboard-teacher"></i>
                            Enseignant responsable
                        </label>
                        <select name="enseignant_id">
                            <option value="">-- Aucun enseignant assigné --</option>
                            <?php foreach($enseignants as $ens): ?>
                                <option value="<?= $ens['id'] ?>" <?= ($editMatiere['enseignant_id'] ?? '') == $ens['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($ens['nom'] . ' ' . $ens['prenom']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-submit">
                            <i class="fas <?= $editMatiere ? 'fa-check' : 'fa-plus' ?>"></i>
                            <?= $editMatiere ? 'Modifier' : 'Ajouter' ?>
                        </button>
                        
                        <?php if($editMatiere): ?>
                            <a href="gestion_matieres.php" class="btn-cancel">
                                <i class="fas fa-times"></i>
                                Annuler
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- Colonne droite - Liste des matières -->
            <div class="matieres-column">
                <div class="matieres-header">
                    <h2>
                        <i class="fas fa-list"></i>
                        Liste des matières
                    </h2>
                    <span class="matieres-count">
                        <i class="fas fa-book"></i>
                        <?= count($matieres) ?> matière<?= count($matieres) > 1 ? 's' : '' ?>
                    </span>
                </div>

                <?php if(count($matieres) > 0): ?>
                    <div class="matieres-list">
                        <?php foreach($matieres as $m): ?>
                            <div class="matiere-card">
                                <div class="matiere-header">
                                    <div class="matiere-nom">
                                        <i class="fas fa-book"></i>
                                        <h3><?= htmlspecialchars($m['nom'] ?? $m['nom_matiere'] ?? '') ?></h3>
                                    </div>
                                    <?php if(!empty($m['code'])): ?>
                                        <span class="matiere-code">
                                            <i class="fas fa-barcode"></i>
                                            <?= htmlspecialchars($m['code']) ?>
                                        </span>
                                    <?php endif; ?>
                                </div>

                                <div class="matiere-body">
                                    <div class="matiere-info">
                                        <i class="fas fa-id-card"></i>
                                        ID: <strong>#<?= $m['id'] ?></strong>
                                    </div>
                                    <div class="matiere-info">
                                        <i class="fas fa-school"></i>
                                        Classe: 
                                        <strong><?= htmlspecialchars($m['nom_classe'] ?? 'Non spécifiée') ?></strong>
                                    </div>
                                    
                                    <div class="matiere-enseignant">
                                        <i class="fas fa-chalkboard-teacher"></i>
                                        Enseignant: 
                                        <?php if(!empty($m['enseignant_nom']) && $m['enseignant_nom'] != 'N/A'): ?>
                                            <span class="enseignant-nom">
                                                <?= htmlspecialchars($m['enseignant_nom']) ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="non-assigne">Non assigné</span>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="matiere-actions">
                                    <a href="?edit=<?= $m['id'] ?>" class="btn-matiere-action btn-edit">
                                        <i class="fas fa-edit"></i>
                                        Modifier
                                    </a>
                                    <a href="?delete=<?= $m['id'] ?>" 
                                       class="btn-matiere-action btn-delete"
                                       onclick="return confirm('Êtes-vous sûr de vouloir supprimer la matière <?= htmlspecialchars($m['nom'] ?? '') ?> ?')">
                                        <i class="fas fa-trash"></i>
                                        Supprimer
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-book"></i>
                        <p>Aucune matière trouvée</p>
                        <p class="empty-sub">Commencez par créer votre première matière</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>