<?php
/* ========================================
   GESTION DES CLASSES (ADMIN) - Interface Premium
   Creation, modification, suppression de classes
   ======================================== */
require_once '../config/connexion.php';
require_once '../includes/authentification.php';
require_once '../includes/fonctions_classes.php';
require_once '../includes/fonctions_users.php';

// Vérifier accès Admin
verifierAcces('ADMIN');

$message = '';
$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $id = $_POST['id'] ?? null;
    $nom_classe = trim($_POST['nom_classe'] ?? '');
    $niveau = trim($_POST['niveau'] ?? '');
    $enseignant_principal_id = $_POST['enseignant_principal_id'] ?: null;
    $annee_scolaire = trim($_POST['annee_scolaire'] ?? '');
    
    if(empty($nom_classe) || empty($niveau) || empty($annee_scolaire)) {
        $error = 'Veuillez remplir tous les champs obligatoires';
    } else {
        if($id){
            $result = updateClasse($id, $nom_classe, $niveau, $enseignant_principal_id, $annee_scolaire);
            if($result['success']) {
                $message = 'Classe modifiée avec succès';
            } else {
                $error = $result['message'];
            }
        } else {
            $result = createClasse($nom_classe, $niveau, $enseignant_principal_id, $annee_scolaire);
            if($result['success']) {
                $message = 'Classe ajoutée avec succès';
                header("Location: gestion_classes.php?success=1");
                exit;
            } else {
                $error = $result['message'];
            }
        }
    }
}

if(isset($_GET['delete'])){
    deleteClasse($_GET['delete']);
    header("Location: gestion_classes.php?deleted=1");
    exit;
}

$classes = getClasses();
$enseignants = array_filter(getUsers(), fn($u) => $u['role'] == 'ENSEIGNANT' && $u['actif'] == 1);
$editClasse = isset($_GET['edit']) ? getClasseById($_GET['edit']) : null;

// Messages via GET
$success = isset($_GET['success']) ? 'Opération réussie' : '';
$deleted = isset($_GET['deleted']) ? 'Classe supprimée avec succès' : '';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Classes - Administrateur | Suivi Scolaire</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <div class="container">
        <!-- En-tête de page premium -->
        <div class="page-header">
            <div class="header-content">
                <h1>
                    <i class="fas fa-school"></i>
                    Gestion des Classes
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
                    <span>Gestion Classes</span>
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
        <div class="classes-layout">
            <!-- Colonne gauche - Formulaire d'ajout/modification -->
            <div class="form-column">
                <h2>
                    <i class="<?= $editClasse ? 'fas fa-edit' : 'fas fa-plus-circle' ?>"></i>
                    <?= $editClasse ? 'Modifier la classe' : 'Ajouter une classe' ?>
                </h2>

                <form method="POST">
                    <?php if($editClasse): ?>
                        <input type="hidden" name="id" value="<?= htmlspecialchars($editClasse['id']) ?>">
                    <?php endif; ?>

                    <div class="form-group">
                        <label>
                            <i class="fas fa-tag"></i>
                            Nom de la classe <span class="required">*</span>
                        </label>
                        <input type="text" name="nom_classe" value="<?= htmlspecialchars($editClasse['nom_classe'] ?? '') ?>" 
                               required placeholder="Ex: 6ème A, Terminale S...">
                    </div>

                    <div class="form-group">
                        <label>
                            <i class="fas fa-layer-group"></i>
                            Niveau <span class="required">*</span>
                        </label>
                        <input type="text" name="niveau" value="<?= htmlspecialchars($editClasse['niveau'] ?? '') ?>" 
                               required placeholder="Ex: 6ème, Terminale, CP...">
                    </div>

                    <div class="form-group">
                        <label>
                            <i class="fas fa-chalkboard-teacher"></i>
                            Enseignant principal
                        </label>
                        <select name="enseignant_principal_id">
                            <option value="">-- Aucun enseignant assigné --</option>
                            <?php foreach($enseignants as $e): ?>
                                <option value="<?= $e['id'] ?>" <?= ($editClasse['enseignant_principal_id'] ?? '') == $e['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($e['nom'] . ' ' . $e['prenom']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>
                            <i class="fas fa-calendar"></i>
                            Année scolaire <span class="required">*</span>
                        </label>
                        <input type="text" name="annee_scolaire" value="<?= htmlspecialchars($editClasse['annee_scolaire'] ?? '') ?>" 
                               placeholder="2024-2025" required>
                        <div class="form-help">
                            <i class="fas fa-info-circle"></i>
                            Format: AAAA-AAAA (ex: 2024-2025)
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-submit">
                            <i class="fas <?= $editClasse ? 'fa-check' : 'fa-plus' ?>"></i>
                            <?= $editClasse ? 'Modifier' : 'Ajouter' ?>
                        </button>
                        
                        <?php if($editClasse): ?>
                            <a href="gestion_classes.php" class="btn-cancel">
                                <i class="fas fa-times"></i>
                                Annuler
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- Colonne droite - Liste des classes -->
            <div class="classes-column">
                <div class="classes-header">
                    <h2>
                        <i class="fas fa-list"></i>
                        Liste des classes
                    </h2>
                    <span class="classes-count">
                        <i class="fas fa-school"></i>
                        <?= count($classes) ?> classe<?= count($classes) > 1 ? 's' : '' ?>
                    </span>
                </div>

                <?php if(count($classes) > 0): ?>
                    <div class="classes-list">
                        <?php foreach($classes as $c): ?>
                            <div class="classe-card">
                                <div class="classe-header">
                                    <div class="classe-nom">
                                        <i class="fas fa-school"></i>
                                        <h3><?= htmlspecialchars($c['nom_classe']) ?></h3>
                                    </div>
                                    <span class="classe-niveau">
                                        <i class="fas fa-layer-group"></i>
                                        <?= htmlspecialchars($c['niveau']) ?>
                                    </span>
                                </div>

                                <div class="classe-body">
                                    <div class="classe-info">
                                        <i class="fas fa-id-card"></i>
                                        ID: <strong>#<?= $c['id'] ?></strong>
                                    </div>
                                    <div class="classe-info">
                                        <i class="fas fa-calendar"></i>
                                        Année: <strong><?= htmlspecialchars($c['annee_scolaire']) ?></strong>
                                    </div>
                                    
                                    <div class="classe-enseignant">
                                        <i class="fas fa-chalkboard-teacher"></i>
                                        Enseignant principal: 
                                        <?php if(!empty($c['enseignant_nom'])): ?>
                                            <span class="enseignant-nom">
                                                <?= htmlspecialchars($c['enseignant_nom'] . ' ' . ($c['enseignant_prenom'] ?? '')) ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="non-assigne">Non assigné</span>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="classe-actions">
                                    <a href="?edit=<?= $c['id'] ?>" class="btn-classe-action btn-edit">
                                        <i class="fas fa-edit"></i>
                                        Modifier
                                    </a>
                                    <a href="?delete=<?= $c['id'] ?>" 
                                       class="btn-classe-action btn-delete"
                                       onclick="return confirm('Êtes-vous sûr de vouloir supprimer la classe <?= htmlspecialchars($c['nom_classe']) ?> ?')">
                                        <i class="fas fa-trash"></i>
                                        Supprimer
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-school"></i>
                        <p>Aucune classe trouvée</p>
                        <p class="empty-sub">Commencez par créer votre première classe</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>