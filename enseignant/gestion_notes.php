<?php
/* ========================================
   GESTION DES NOTES (ENSEIGNANT)
   Interface Premium avec design moderne
   Creation, modification, suppression des notes
   ======================================== */
require_once '../config/connexion.php';
require_once '../includes/authentification.php';
require_once '../includes/fonctions_notes.php';
require_once '../includes/fonctions_eleves.php';
require_once '../includes/fonctions_matieres.php';

verifierAcces('ENSEIGNANT');

$message = '';
$error = '';
$success = isset($_GET['success']) ? 'Note ajoutée avec succès' : '';

// Ajouter ou modifier une note
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $id = $_POST['id'] ?? null;
    $eleve_id = $_POST['eleve_id'] ?? '';
    $matiere_id = $_POST['matiere_id'] ?? '';
    $valeur = $_POST['valeur'] ?? '';
    $coefficient = $_POST['coefficient'] ?? 1;
    $observation = $_POST['observation'] ?? '';
    
    if(empty($eleve_id) || empty($matiere_id) || empty($valeur)) {
        $error = 'Veuillez remplir tous les champs obligatoires';
    } else {
        if($id){
            $result = updateNote($id, $valeur, $coefficient, $observation);
            if($result['success'] ?? false) {
                $message = 'Note modifiée avec succès';
            } else {
                $error = $result['message'] ?? 'Erreur lors de la modification';
            }
        } else {
            $result = createNote($eleve_id, $matiere_id, $valeur, $coefficient, $observation);
            if($result['success'] ?? false) {
                $message = 'Note ajoutée avec succès';
                header("Location: gestion_notes.php?success=1");
                exit;
            } else {
                $error = $result['message'] ?? 'Erreur lors de l\'ajout';
            }
        }
    }
}

// Supprimer
if(isset($_GET['delete'])){
    deleteNote($_GET['delete']);
    header("Location: gestion_notes.php?deleted=1");
    exit;
}

// Edition
$editNote = isset($_GET['edit']) ? getNoteById($_GET['edit']) : null;

// Récupération des données
$eleves = getEleves();
$matieres = getMatieresByEnseignant($_SESSION['user_id'] ?? $_SESSION['user_id']);
$notes = getNotesByEnseignant($_SESSION['user_id'] ?? $_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion Notes - Enseignant | Suivi Scolaire</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        /* Styles supplémentaires pour la validation */
        .form-group.valid input,
        .form-group.valid select,
        .form-group.valid textarea {
            border-color: var(--success);
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='20' viewBox='0 0 24 24' fill='none' stroke='%2310b981' stroke-width='3'%3E%3Cpolyline points='20 6 9 17 4 12'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
            background-size: 16px;
            padding-right: 40px;
        }
        
        .form-group.invalid input,
        .form-group.invalid select,
        .form-group.invalid textarea {
            border-color: var(--danger);
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='20' viewBox='0 0 24 24' fill='none' stroke='%23ef4444' stroke-width='3'%3E%3Ccircle cx='12' cy='12' r='10'%3E%3C/circle%3E%3Cline x1='12' y1='8' x2='12' y2='12'%3E%3C/line%3E%3Cline x1='12' y1='16' x2='12.01' y2='16'%3E%3C/line%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
            background-size: 16px;
            padding-right: 40px;
        }
    </style>
</head>
<body>

    <div class="container">
        <!-- En-tête de page premium -->
        <div class="page-header">
            <h1>
                <i class="fas fa-star"></i>
                Gestion des Notes
            </h1>
            <div class="breadcrumb">
                <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
                <i class="fas fa-chevron-right"></i>
                <span>Gestion Notes</span>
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
                Note supprimée avec succès
            </div>
        <?php endif; ?>

        <!-- Layout à deux colonnes -->
        <div class="notes-layout">
            <!-- Colonne gauche - Formulaire d'ajout/modification -->
            <div class="form-column">
                <h2>
                    <i class="<?= $editNote ? 'fas fa-edit' : 'fas fa-plus-circle' ?>"></i>
                    <?= $editNote ? 'Modifier la note' : 'Ajouter une note' ?>
                </h2>

                <form method="POST" id="noteForm">
                    <?php if($editNote): ?>
                        <input type="hidden" name="id" value="<?= htmlspecialchars($editNote['id']) ?>">
                    <?php endif; ?>

                    <div class="form-group">
                        <label>
                            <i class="fas fa-user-graduate"></i>
                            Élève <span class="required">*</span>
                        </label>
                        <select id="eleve_id" name="eleve_id" required>
                            <option value="">-- Sélectionner un élève --</option>
                            <?php foreach($eleves as $e): ?>
                                <option value="<?= $e['id'] ?>" 
                                    <?= ($editNote['eleve_id'] ?? '') == $e['id'] ? 'selected' : '' ?>
                                    data-info="<?= htmlspecialchars($e['nom'] . ' ' . $e['prenom']) ?>">
                                    <?= htmlspecialchars($e['nom'] . ' ' . $e['prenom'] . ' (' . $e['matricule'] . ')') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>
                            <i class="fas fa-book"></i>
                            Matière <span class="required">*</span>
                        </label>
                        <select id="matiere_id" name="matiere_id" required>
                            <option value="">-- Sélectionner une matière --</option>
                            <?php foreach($matieres as $m): ?>
                                <option value="<?= $m['id'] ?>" 
                                    <?= ($editNote['matiere_id'] ?? '') == $m['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($m['nom'] ?? $m['nom_matiere'] ?? '') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>
                            <i class="fas fa-star"></i>
                            Note <span class="required">*</span>
                        </label>
                        <input type="number" id="valeur" name="valeur" 
                               min="0" max="20" step="0.01" 
                               value="<?= htmlspecialchars($editNote['valeur'] ?? '') ?>" 
                               required placeholder="0-20">
                        <div class="help-text">
                            <i class="fas fa-info-circle"></i>
                            Note sur 20
                        </div>
                    </div>

                    <div class="form-group coefficient">
                        <label>
                            <i class="fas fa-calculator"></i>
                            Coefficient
                        </label>
                        <input type="number" id="coefficient" name="coefficient" 
                               min="0.5" max="10" step="0.5" 
                               value="<?= htmlspecialchars($editNote['coefficient'] ?? 1) ?>">
                    </div>

                    <div class="form-group">
                        <label>
                            <i class="fas fa-comment"></i>
                            Observation
                        </label>
                        <textarea id="observation" name="observation" 
                                  placeholder="Commentaire optionnel..."><?= htmlspecialchars($editNote['observation'] ?? '') ?></textarea>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-add-note">
                            <i class="fas <?= $editNote ? 'fa-check' : 'fa-plus' ?>"></i>
                            <?= $editNote ? 'Modifier la note' : 'Ajouter la note' ?>
                        </button>
                        
                        <?php if($editNote): ?>
                            <a href="gestion_notes.php" class="btn-cancel">
                                <i class="fas fa-times"></i>
                                Annuler
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- Colonne droite - Liste des notes -->
            <div class="notes-column">
                <div class="notes-header">
                    <h2>
                        <i class="fas fa-list"></i>
                        Liste des notes
                    </h2>
                    <span class="notes-count">
                        <i class="fas fa-star"></i>
                        <?= count($notes) ?> note<?= count($notes) > 1 ? 's' : '' ?>
                    </span>
                </div>

                <?php if(count($notes) > 0): ?>
                    <div class="notes-list">
                        <?php foreach($notes as $note): ?>
                            <div class="note-card">
                                <div class="note-header">
                                    <div class="note-matiere">
                                        <i class="fas fa-book"></i>
                                        <span><?= htmlspecialchars($note['matiere_nom'] ?? 'N/A') ?></span>
                                    </div>
                                    <div class="note-eleve">
                                        <i class="fas fa-user"></i>
                                        <?= htmlspecialchars(($note['eleve_nom'] ?? 'N/A') . ' ' . ($note['eleve_prenom'] ?? '')) ?>
                                    </div>
                                </div>
                                
                                <div class="note-body">
                                    <div class="note-value">
                                        <span class="note-score"><?= number_format($note['valeur'], 2) ?></span>
                                        <span class="note-sur">/20</span>
                                    </div>
                                    <div class="note-coef">
                                        <i class="fas fa-times"></i>
                                        Coef. <?= number_format($note['coefficient'], 1) ?>
                                    </div>
                                </div>

                                <div class="note-footer">
                                    <span class="note-date">
                                        <i class="fas fa-calendar"></i>
                                        <?= date('d/m/Y', strtotime($note['date_creation'] ?? 'now')) ?>
                                    </span>
                                    <?php if(!empty($note['observation'])): ?>
                                        <span class="note-observation" title="<?= htmlspecialchars($note['observation']) ?>">
                                            "<?= htmlspecialchars(mb_substr($note['observation'], 0, 30)) ?><?= strlen($note['observation']) > 30 ? '...' : '' ?>"
                                        </span>
                                    <?php endif; ?>
                                </div>

                                <div class="note-actions">
                                    <a href="?edit=<?= $note['id'] ?>" class="btn-note-action btn-edit">
                                        <i class="fas fa-edit"></i>
                                        Modifier
                                    </a>
                                    <a href="?delete=<?= $note['id'] ?>" 
                                       class="btn-note-action btn-delete"
                                       onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette note ?')">
                                        <i class="fas fa-trash"></i>
                                        Supprimer
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-star"></i>
                        <p>Aucune note pour le moment</p>
                        <p class="empty-sub">Utilisez le formulaire pour ajouter votre première note</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Script pour la validation en temps réel -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('noteForm');
            const inputs = form.querySelectorAll('input[required], select[required]');
            
            inputs.forEach(input => {
                input.addEventListener('input', function() {
                    validateField(this);
                });
                
                input.addEventListener('change', function() {
                    validateField(this);
                });
            });
            
            function validateField(field) {
                const formGroup = field.closest('.form-group');
                if (!formGroup) return;
                
                if (field.value.trim() !== '') {
                    formGroup.classList.add('valid');
                    formGroup.classList.remove('invalid');
                } else {
                    formGroup.classList.remove('valid');
                    if (field.hasAttribute('required')) {
                        formGroup.classList.add('invalid');
                    }
                }
            }
            
            // Validation initiale
            inputs.forEach(input => validateField(input));
        });
    </script>
</body>
</html>