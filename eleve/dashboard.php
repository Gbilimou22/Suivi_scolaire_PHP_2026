<?php
/* ========================================
   DASHBOARD ÉLÈVE - Interface Premium
   Accueil pour les eleves
   Consultation notes, absences, communications
   ======================================== */
require_once '../includes/authentification.php';
require_once '../includes/fonctions_eleves.php';
require_once '../includes/fonctions_notes.php';
require_once '../includes/fonctions_absences.php';
require_once '../includes/fonctions_com.php';

verifierAcces('ELEVE');

$eleve = getEleveById($_SESSION['user_id']);
$notes = getNotesEleve($eleve['id']);
$absences = getAbsencesEleve($eleve['id']);
$classes = getClassesEleve($eleve['id']);
$classe_id = $classes[0]['id'] ?? null;
$coms = $classe_id ? getCommunicationsClasse($classe_id) : [];

// Calcul des statistiques
$totalNotes = count($notes);
$moyenneNotes = 0;
if ($totalNotes > 0) {
    $somme = 0;
    $totalCoeff = 0;
    foreach ($notes as $note) {
        $coeff = $note['coefficient'] ?? 1;
        $somme += ($note['valeur'] ?? $note['note'] ?? 0) * $coeff;
        $totalCoeff += $coeff;
    }
    $moyenneNotes = $totalCoeff > 0 ? round($somme / $totalCoeff, 2) : 0;
}

$totalAbsences = count($absences);
$absencesJustifiees = count(array_filter($absences, function($a) { return $a['justifiee'] ?? false; }));
$totalComs = count($coms);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Élève - Suivi Scolaire</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        /* Fonction pour la couleur des notes */
        .note-cell {
            font-weight: 700;
        }
        .note-excellente { color: #10b981; }
        .note-bonne { color: #3b82f6; }
        .note-moyenne { color: #f59e0b; }
        .note-faible { color: #ef4444; }
    </style>
</head>
<body>
    <div class="container">
        <!-- En-tête premium -->
        <div class="page-header">
            <div class="header-content">
                <h1>
                    <i class="fas fa-graduation-cap"></i>
                    Suivi Scolaire
                </h1>
                <div class="student-info">
                    <span class="student-badge">
                        <i class="fas fa-user-graduate"></i>
                        Élève
                    </span>
                    <span class="student-name">
                        <?= htmlspecialchars($eleve['prenom'] . ' ' . $eleve['nom']) ?>
                    </span>
                </div>
            </div>
            <div class="header-logout">
                <a href="../logout.php" class="btn-logout" onclick="return confirm('Voulez-vous vraiment vous déconnecter ?')">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Déconnexion</span>
                </a>
            </div>
        </div>

        <!-- Statistiques rapides -->
        <div class="quick-stats">
            <div class="stat-card">
                <div class="stat-icon notes">
                    <i class="fas fa-star"></i>
                </div>
                <div class="stat-details">
                    <div class="stat-value"><?= $totalNotes ?></div>
                    <div class="stat-label">Notes</div>
                    <?php if($moyenneNotes > 0): ?>
                        <div class="stat-sub">Moy. <?= $moyenneNotes ?>/20</div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon absences">
                    <i class="fas fa-calendar-times"></i>
                </div>
                <div class="stat-details">
                    <div class="stat-value"><?= $totalAbsences ?></div>
                    <div class="stat-label">Absences</div>
                    <?php if($absencesJustifiees > 0): ?>
                        <div class="stat-sub"><?= $absencesJustifiees ?> justifiée(s)</div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon coms">
                    <i class="fas fa-bullhorn"></i>
                </div>
                <div class="stat-details">
                    <div class="stat-value"><?= $totalComs ?></div>
                    <div class="stat-label">Communications</div>
                </div>
            </div>
        </div>

        <!-- Menu de navigation -->
        <div class="dashboard-menu">
            <button class="menu-btn active" onclick="showSection('notes-section', this)">
                <i class="fas fa-star"></i>
                Mes Notes
            </button>
            <button class="menu-btn" onclick="showSection('absences-section', this)">
                <i class="fas fa-calendar-times"></i>
                Mes Absences
            </button>
            <button class="menu-btn" onclick="showSection('coms-section', this)">
                <i class="fas fa-bullhorn"></i>
                Communications
            </button>
        </div>

        <!-- Section Notes -->
        <div id="notes-section" class="content-section active">
            <div class="section-header">
                <h2>
                    <i class="fas fa-star"></i>
                    Mes Notes
                </h2>
                <span class="section-count">
                    <i class="fas fa-list"></i>
                    <?= $totalNotes ?> note<?= $totalNotes > 1 ? 's' : '' ?>
                </span>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Matière</th>
                            <th>Note</th>
                            <th>Coefficient</th>
                            <th>Observation</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($notes) > 0): ?>
                            <?php foreach($notes as $note): 
                                $valeur = $note['valeur'] ?? $note['note'] ?? 0;
                                $noteClass = '';
                                if ($valeur >= 16) $noteClass = 'note-excellente';
                                elseif ($valeur >= 12) $noteClass = 'note-bonne';
                                elseif ($valeur >= 10) $noteClass = 'note-moyenne';
                                else $noteClass = 'note-faible';
                            ?>
                                <tr>
                                    <td>
                                        <i class="fas fa-book" style="color: #0ea5e9; margin-right: 8px;"></i>
                                        <?= htmlspecialchars($note['matiere_nom'] ?? $note['nom'] ?? '-') ?>
                                    </td>
                                    <td class="note-cell <?= $noteClass ?>">
                                        <strong><?= number_format($valeur, 2) ?></strong> /20
                                    </td>
                                    <td>
                                        <span class="badge" style="background: #e0f2fe; color: #0369a1;">
                                            <i class="fas fa-times"></i> <?= htmlspecialchars($note['coefficient'] ?? 1) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if(!empty($note['observation'])): ?>
                                            <span class="tooltip" data-tooltip="<?= htmlspecialchars($note['observation']) ?>">
                                                <i class="fas fa-comment" style="color: #0ea5e9;"></i>
                                                <?= htmlspecialchars(mb_substr($note['observation'], 0, 30)) ?>...
                                            </span>
                                        <?php else: ?>
                                            <span style="color: var(--text-muted);">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <i class="fas fa-calendar" style="color: var(--text-muted); margin-right: 4px;"></i>
                                        <?= date('d/m/Y', strtotime($note['date_notation'] ?? 'now')) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state">
                                        <i class="fas fa-star"></i>
                                        <p>Aucune note pour le moment</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Section Absences -->
        <div id="absences-section" class="content-section">
            <div class="section-header">
                <h2>
                    <i class="fas fa-calendar-times"></i>
                    Mes Absences
                </h2>
                <span class="section-count">
                    <i class="fas fa-list"></i>
                    <?= $totalAbsences ?> absence<?= $totalAbsences > 1 ? 's' : '' ?>
                </span>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Classe</th>
                            <th>Statut</th>
                            <th>Justification</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($absences) > 0): ?>
                            <?php foreach($absences as $absence): ?>
                                <tr>
                                    <td>
                                        <i class="fas fa-calendar" style="color: #0ea5e9; margin-right: 4px;"></i>
                                        <?= date('d/m/Y', strtotime($absence['date_absence'])) ?>
                                    </td>
                                    <td>
                                        <span class="badge" style="background: #e0f2fe; color: #0369a1;">
                                            <i class="fas fa-users"></i>
                                            <?= htmlspecialchars($absence['nom_classe'] ?? '-') ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="absence-badge <?= ($absence['justifiee'] ?? 0) ? 'absence-justifiee' : 'absence-non-justifiee' ?>">
                                            <i class="fas <?= ($absence['justifiee'] ?? 0) ? 'fa-check-circle' : 'fa-times-circle' ?>"></i>
                                            <?= ($absence['justifiee'] ?? 0) ? 'Justifiée' : 'Non justifiée' ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if(!empty($absence['justification'])): ?>
                                            <span class="tooltip" data-tooltip="<?= htmlspecialchars($absence['justification']) ?>">
                                                <i class="fas fa-file-alt" style="color: #0ea5e9;"></i>
                                                <?= htmlspecialchars(mb_substr($absence['justification'], 0, 30)) ?>...
                                            </span>
                                        <?php else: ?>
                                            <span style="color: var(--text-muted);">-</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4">
                                    <div class="empty-state">
                                        <i class="fas fa-calendar-check"></i>
                                        <p>Aucune absence pour le moment</p>
                                        <p class="empty-sub">Continuez comme ça !</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Section Communications -->
        <div id="coms-section" class="content-section">
            <div class="section-header">
                <h2>
                    <i class="fas fa-bullhorn"></i>
                    Communications
                </h2>
                <span class="section-count">
                    <i class="fas fa-list"></i>
                    <?= $totalComs ?> communication<?= $totalComs > 1 ? 's' : '' ?>
                </span>
            </div>

            <?php if(count($coms) > 0): ?>
                <div class="communications-list">
                    <?php foreach($coms as $c): ?>
                        <div class="communication-card">
                            <div class="communication-header">
                                <div class="communication-title">
                                    <i class="fas fa-bullhorn"></i>
                                    <h3><?= htmlspecialchars($c['titre']) ?></h3>
                                </div>
                                <div class="communication-meta">
                                    <span>
                                        <i class="fas fa-user"></i>
                                        <?= htmlspecialchars($c['auteur_nom'] ?? 'Enseignant') ?>
                                    </span>
                                    <span>
                                        <i class="fas fa-clock"></i>
                                        <?= date('d/m/Y H:i', strtotime($c['date_creation'])) ?>
                                    </span>
                                </div>
                            </div>
                            <div class="communication-content">
                                <p><?= nl2br(htmlspecialchars($c['contenu'])) ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-bullhorn"></i>
                    <p>Aucune communication pour votre classe</p>
                    <p class="empty-sub">Les communications apparaîtront ici</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function showSection(id, btn) {
            document.querySelectorAll('.content-section').forEach(s => s.classList.remove('active'));
            document.querySelectorAll('.menu-btn').forEach(b => b.classList.remove('active'));
            document.getElementById(id).classList.add('active');
            if (btn) btn.classList.add('active');
        }
    </script>
</body>
</html>