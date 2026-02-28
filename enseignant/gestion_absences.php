<?php
/* ========================================
   GESTION DES ABSENCES (ENSEIGNANT)
   Interface Premium avec design moderne
   Creation, modification, justifications d'absences
   ======================================== */
require_once '../includes/authentification.php';
require_once '../includes/fonctions_absences.php';
require_once '../includes/fonctions_eleves.php';
require_once '../includes/fonctions_matieres.php';
require_once '../includes/fonctions_classes.php';

verifierAcces('ENSEIGNANT');

// messages pour affichage
$message = '';
$error = '';
$success = isset($_GET['success']) ? 'Absence ajoutée avec succès' : '';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $id = $_POST['id'] ?? null;
    $eleve_id = $_POST['eleve_id'] ?? null;
    $classe_id = $_POST['classe_id'] ?: null;
    $matiere_id = $_POST['matiere_id'] ?: null;
    $date_absence = $_POST['date_absence'] ?? null;
    $motif = $_POST['motif'] ?? '';
    
    if(empty($eleve_id) || empty($date_absence)){
        $error = 'Veuillez sélectionner un élève et une date.';
    } else {
        if($id){
            $res = updateAbsence($id, 1, $motif);
            if($res['success'] ?? false){
                $message = 'Absence mise à jour (justifiée).';
            } else {
                $error = $res['message'] ?? 'Erreur lors de la mise à jour de l\'absence.';
            }
        } else {
            $res = createAbsence($eleve_id, $classe_id, $date_absence, $_SESSION['user_id'], false, $motif);
            if($res['success'] ?? false){
                header("Location: gestion_absences.php?success=1");
                exit;
            } else {
                $error = $res['message'] ?? 'Erreur lors de la création de l\'absence.';
            }
        }
    }
}

if(isset($_GET['delete'])){
    deleteAbsence($_GET['delete']);
    header("Location: gestion_absences.php?deleted=1");
    exit;
}

if(isset($_GET['justifier'])){
    $res = updateAbsence($_GET['justifier'], 1, $_GET['motif'] ?? '');
    if($res['success'] ?? false){
        header("Location: gestion_absences.php?justified=1");
        exit;
    }
}

$eleves = getEleves();
$matieres = getMatieres();
$classes = getClasses();
$absences = getAbsencesByEnseignant($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion Absences - Enseignant | Suivi Scolaire</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <div class="container">
        <!-- En-tête de page premium -->
        <div class="page-header">
            <h1>
                <i class="fas fa-calendar-times"></i>
                Gestion des Absences
            </h1>
            <div class="breadcrumb">
                <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
                <i class="fas fa-chevron-right"></i>
                <span>Gestion Absences</span>
            </div>
            <div class="teacher-info">
                <i class="fas fa-chalkboard-teacher"></i>
                Enseignant
            </div>
        </div>

        <!-- Messages d'alerte -->
        <?php if($message || $success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <?= htmlspecialchars($message ?: $success) ?>
            </div>
        <?php endif; ?>
        
        <?php if($error): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i>
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <?php if(isset($_GET['deleted'])): ?>
            <div class="alert alert-warning">
                <i class="fas fa-trash"></i>
                Absence supprimée avec succès
            </div>
        <?php endif; ?>

        <?php if(isset($_GET['justified'])): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                Absence justifiée avec succès
            </div>
        <?php endif; ?>

        <!-- Layout à deux colonnes -->
        <div class="absences-layout">
            <!-- Colonne gauche - Formulaire d'ajout -->
            <div class="form-column">
                <h2>
                    <i class="fas fa-plus-circle"></i>
                    Ajouter une absence
                </h2>

                <form method="POST">
                    <input type="hidden" name="id" value="">

                    <div class="form-group">
                        <label>
                            <i class="fas fa-user-graduate"></i>
                            Élève <span class="required">*</span>
                        </label>
                        <select name="eleve_id" required>
                            <option value="">-- Sélectionner un élève --</option>
                            <?php foreach($eleves as $e): ?>
                                <option value="<?= $e['id'] ?>">
                                    <?= htmlspecialchars($e['nom'].' '.$e['prenom']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>
                                <i class="fas fa-users"></i>
                                Classe
                            </label>
                            <select name="classe_id">
                                <?php foreach($classes as $c): ?>
                                    <option value="<?= $c['id'] ?>">
                                        <?= htmlspecialchars($c['nom_classe']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>
                                <i class="fas fa-book"></i>
                                Matière
                            </label>
                            <select name="matiere_id">
                                <option value="">-- Aucun --</option>
                                <?php foreach($matieres as $m): ?>
                                    <option value="<?= $m['id'] ?>">
                                        <?= htmlspecialchars($m['nom']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>
                            <i class="fas fa-calendar"></i>
                            Date absence <span class="required">*</span>
                        </label>
                        <input type="date" name="date_absence" required>
                    </div>

                    <div class="form-group">
                        <label>
                            <i class="fas fa-pen"></i>
                            Motif
                        </label>
                        <input type="text" name="motif" placeholder="Raison de l'absence...">
                    </div>

                    <button type="submit" class="btn-add-absence">
                        <i class="fas fa-plus"></i>
                        Ajouter Absence
                    </button>
                </form>
            </div>

            <!-- Colonne droite - Liste des absences -->
            <div class="absences-column">
                <div class="absences-header">
                    <h2>
                        <i class="fas fa-list"></i>
                        Liste des absences
                    </h2>
                    <span class="absences-count">
                        <i class="fas fa-calendar-times"></i>
                        <?= count($absences) ?> absence<?= count($absences) > 1 ? 's' : '' ?>
                    </span>
                </div>

                <?php if(count($absences) > 0): ?>
                    <div class="absences-list">
                        <?php foreach($absences as $a): ?>
                            <div class="absence-card <?= $a['justifiee'] ? 'justifiee' : 'non-justifiee' ?>">
                                <div class="justification-badge <?= $a['justifiee'] ? 'badge-justifie' : 'badge-non-justifie' ?>">
                                    <i class="fas <?= $a['justifiee'] ? 'fa-check-circle' : 'fa-times-circle' ?>"></i>
                                    <?= $a['justifiee'] ? 'Justifiée' : 'Non justifiée' ?>
                                </div>

                                <div class="absence-header">
                                    <div class="absence-eleve">
                                        <i class="fas fa-user-graduate"></i>
                                        <span><?= htmlspecialchars($a['nom'].' '.$a['prenom']) ?></span>
                                    </div>
                                    <?php if(isset($a['nom_classe'])): ?>
                                        <div class="absence-classe">
                                            <i class="fas fa-users"></i>
                                            <?= htmlspecialchars($a['nom_classe']) ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="absence-body">
                                    <div class="absence-date">
                                        <?php 
                                        $date = new DateTime($a['date_absence']);
                                        $jour = $date->format('d');
                                        $mois = $date->format('M');
                                        ?>
                                        <span class="jour"><?= $jour ?></span>
                                        <span class="mois"><?= $mois ?></span>
                                    </div>

                                    <div class="absence-details">
                                        <div class="absence-matiere">
                                            <i class="fas fa-book"></i>
                                            <?php if(!empty($a['nom_matiere'])): ?>
                                                <span><?= htmlspecialchars($a['nom_matiere']) ?></span>
                                            <?php else: ?>
                                                <span class="non-specifiee">Matière non spécifiée</span>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <?php if(!empty($a['motif'])): ?>
                                            <div class="absence-motif">
                                                <i class="fas fa-quote-left"></i>
                                                <?= htmlspecialchars($a['motif']) ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="absence-footer">
                                    <div class="absence-actions">
                                        <?php if(!$a['justifiee']): ?>
                                            <a href="?justifier=<?= $a['id'] ?>&motif=Justifié a posteriori" 
                                               class="btn-absence-action btn-justifier"
                                               onclick="return confirm('Justifier cette absence ?')">
                                                <i class="fas fa-check"></i>
                                                Justifier
                                            </a>
                                        <?php endif; ?>
                                        
                                        <a href="?delete=<?= $a['id'] ?>" 
                                           class="btn-absence-action btn-delete"
                                           onclick="return confirm('Supprimer cette absence ?')">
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
                        <i class="fas fa-calendar-times"></i>
                        <p>Aucune absence pour le moment</p>
                        <p class="empty-sub">Utilisez le formulaire pour ajouter une absence</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>