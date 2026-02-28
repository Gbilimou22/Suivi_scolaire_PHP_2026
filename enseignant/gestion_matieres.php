<?php
/* ========================================
   GESTION DES MATIÈRES (ENSEIGNANT)
   Interface Premium avec design moderne
   Consultation des matieres assignees à l'enseignant
   ======================================== */
require_once '../includes/authentification.php';
require_once '../includes/fonctions_matieres.php';
require_once '../includes/fonctions_classes.php';

verifierAcces('ENSEIGNANT');

$message = '';
$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $id = $_POST['id'] ?? null;
    $nom = $_POST['nom'] ?? '';
    $code = $_POST['code'] ?? '';
    $classe_id = $_POST['classe_id'] ?? null;
    
    if(empty($nom)){
        $error = 'Le nom de la matière est obligatoire';
    } else {
        if($id){
            $result = updateMatiere($id, $nom, $code, $_SESSION['user_id'], $classe_id);
            if($result['success'] ?? false){
                $message = 'Matière modifiée avec succès';
            } else {
                $error = $result['message'] ?? 'Erreur lors de la modification';
            }
        } else {
            $result = createMatiere($nom, $code, $_SESSION['user_id'], $classe_id);
            if($result['success'] ?? false){
                $message = 'Matière ajoutée avec succès';
            } else {
                $error = $result['message'] ?? 'Erreur lors de l\'ajout';
            }
        }
        header("Location: gestion_matieres.php?success=" . urlencode($message));
        exit;
    }
}

if(isset($_GET['delete'])){
    $result = deleteMatiere($_GET['delete']);
    if($result['success'] ?? false){
        header("Location: gestion_matieres.php?deleted=1");
    } else {
        header("Location: gestion_matieres.php?error=" . urlencode($result['message'] ?? 'Erreur de suppression'));
    }
    exit;
}

// Récupérer uniquement les matières de cet enseignant
$matieres = getMatieresByEnseignant($_SESSION['user_id']);
$classes = getClasses();
$editMatiere = isset($_GET['edit']) ? getMatiereById($_GET['edit']) : null;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion Matières - Enseignant | Suivi Scolaire</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <div class="container">
        <!-- En-tête de page premium -->
        <div class="page-header">
            <h1>
                <i class="fas fa-book"></i>
                Gestion des Matières
            </h1>
            <div class="breadcrumb">
                <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
                <i class="fas fa-chevron-right"></i>
                <span>Gestion Matières</span>
            </div>
            <div class="teacher-info">
                <i class="fas fa-chalkboard-teacher"></i>
                Enseignant
            </div>
        </div>

        <!-- Messages d'alerte -->
        <?php if(isset($_GET['success'])): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <?= htmlspecialchars($_GET['success']) ?>
            </div>
        <?php endif; ?>
        
        <?php if(isset($_GET['error'])): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i>
                <?= htmlspecialchars($_GET['error']) ?>
            </div>
        <?php endif; ?>

        <?php if(isset($_GET['deleted'])): ?>
            <div class="alert alert-warning">
                <i class="fas fa-trash"></i>
                Matière supprimée avec succès
            </div>
        <?php endif; ?>

        <?php if($error): ?>
            <div class="alert alert-danger">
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
                    <input type="hidden" name="id" value="<?= htmlspecialchars($editMatiere['id'] ?? '') ?>">

                    <div class="form-group">
                        <label>
                            <i class="fas fa-tag"></i>
                            Nom <span class="required">*</span>
                        </label>
                        <input type="text" name="nom" value="<?= htmlspecialchars($editMatiere['nom'] ?? '') ?>" 
                               required placeholder="Ex: Mathématiques, Français, ...">
                    </div>

                    <div class="form-group">
                        <label>
                            <i class="fas fa-barcode"></i>
                            Code (optionnel)
                        </label>
                        <input type="text" name="code" value="<?= htmlspecialchars($editMatiere['code'] ?? '') ?>" 
                               placeholder="Ex: MATH, FR, HIST...">
                        <div class="help-text">
                            <i class="fas fa-info-circle"></i>
                            Code court pour identifier la matière
                        </div>
                    </div>

                    <div class="form-group">
                        <label>
                            <i class="fas fa-users"></i>
                            Classe
                        </label>
                        <select name="classe_id">
                            <option value="">-- Sélectionner une classe --</option>
                            <?php foreach($classes as $c): ?>
                                <option value="<?= $c['id'] ?>" <?= ($editMatiere['classe_id'] ?? '') == $c['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($c['nom_classe']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-add-matiere">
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
                                <?php if(!empty($m['code'])): ?>
                                    <div class="code-badge">
                                        <i class="fas fa-barcode"></i>
                                        <?= htmlspecialchars($m['code']) ?>
                                    </div>
                                <?php endif; ?>

                                <div class="matiere-header">
                                    <div class="matiere-nom">
                                        <i class="fas fa-book-open"></i>
                                        <span><?= htmlspecialchars($m['nom'] ?? $m['nom_matiere'] ?? '') ?></span>
                                    </div>
                                </div>

                                <div class="matiere-body">
                                    <?php if(!empty($m['nom_classe']) && $m['nom_classe'] != 'N/A'): ?>
                                        <div class="matiere-classe">
                                            <i class="fas fa-users"></i>
                                            <span class="classe-nom"><?= htmlspecialchars($m['nom_classe']) ?></span>
                                        </div>
                                    <?php else: ?>
                                        <div class="matiere-classe">
                                            <i class="fas fa-globe"></i>
                                            <span class="classe-nom">Toutes classes</span>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="matiere-footer">
                                    <div class="matiere-actions">
                                        <a href="?edit=<?= $m['id'] ?>" class="btn-matiere-action btn-edit">
                                            <i class="fas fa-edit"></i>
                                            Modifier
                                        </a>
                                        <a href="?delete=<?= $m['id'] ?>" 
                                           class="btn-matiere-action btn-delete"
                                           onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette matière ?')">
                                            <i class="fas fa-trash"></i>
                                            Supprimer
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-book"></i>
                        <p>Aucune matière pour le moment</p>
                        <p class="empty-sub">Utilisez le formulaire pour ajouter votre première matière</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Script pour animation des nouvelles cartes -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Animation pour les cartes nouvellement ajoutées
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('success')) {
                const firstCard = document.querySelector('.matiere-card');
                if (firstCard) {
                    firstCard.classList.add('new');
                    setTimeout(() => {
                        firstCard.classList.remove('new');
                    }, 2000);
                }
            }
        });
    </script>
</body>
</html>