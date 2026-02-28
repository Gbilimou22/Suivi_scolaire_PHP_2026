<?php
/* ========================================
   DASHBOARD PARENT - Interface Premium
   Accueil pour les parents
   Consultation notes, absences, communications de leurs enfants
   ======================================== */
require_once '../includes/authentification.php';
require_once '../includes/fonctions_eleves.php';
require_once '../includes/fonctions_notes.php';
require_once '../includes/fonctions_absences.php';
require_once '../includes/fonctions_com.php';

verifierAcces('PARENT');

$eleves = getElevesParent($_SESSION['user_id']);

// Calcul des statistiques pour chaque enfant
$enfantsStats = [];
foreach ($eleves as $eleve) {
    $notes = getNotesEleve($eleve['id']);
    $absences = getAbsencesEleve($eleve['id']);
    $classes = getClassesEleve($eleve['id']);
    
    // Calcul de la moyenne
    $moyenne = 0;
    if (count($notes) > 0) {
        $somme = 0;
        $totalCoeff = 0;
        foreach ($notes as $note) {
            $coeff = $note['coefficient'] ?? 1;
            $somme += ($note['valeur'] ?? $note['notes'] ?? 0) * $coeff;
            $totalCoeff += $coeff;
        }
        $moyenne = $totalCoeff > 0 ? round($somme / $totalCoeff, 2) : 0;
    }
    
    $enfantsStats[$eleve['id']] = [
        'notes_count' => count($notes),
        'absences_count' => count($absences),
        'moyenne' => $moyenne,
        'classe' => $classes[0]['nom_classe'] ?? 'Non affecté'
    ];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Parent - Suivi Scolaire</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <!-- En-tête premium -->
        <div class="page-header">
            <div class="header-content">
                <h1>
                    <i class="fas fa-users"></i>
                    Suivi Scolaire
                </h1>
                <div class="parent-info">
                    <span class="parent-badge">
                        <i class="fas fa-user-tie"></i>
                        Espace Parent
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

        <!-- Aperçu des enfants -->
        <?php if(!empty($eleves)): ?>
            <div class="children-stats">
                <?php foreach($eleves as $eleve): 
                    $stats = $enfantsStats[$eleve['id']];
                    $initial = strtoupper(substr($eleve['prenom'], 0, 1) . substr($eleve['nom'], 0, 1));
                ?>
                    <div class="child-stat-card">
                        <div class="child-avatar">
                            <?= $initial ?>
                        </div>
                        <div class="child-info">
                            <div class="child-name">
                                <?= htmlspecialchars($eleve['prenom'] . ' ' . $eleve['nom']) ?>
                            </div>
                            <div class="child-class">
                                <i class="fas fa-school"></i>
                                <?= htmlspecialchars($stats['classe']) ?>
                            </div>
                            <div class="child-metrics">
                                <div class="child-metric">
                                    <div class="metric-value"><?= $stats['notes_count'] ?></div>
                                    <div class="metric-label">Notes</div>
                                </div>
                                <div class="child-metric">
                                    <div class="metric-value"><?= $stats['moyenne'] ?></div>
                                    <div class="metric-label">Moyenne</div>
                                </div>
                                <div class="child-metric">
                                    <div class="metric-value"><?= $stats['absences_count'] ?></div>
                                    <div class="metric-label">Absences</div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Menu de navigation -->
        <div class="parent-menu">
            <button class="menu-btn active" onclick="showSection('notes-section', this)">
                <i class="fas fa-star"></i>
                Notes
            </button>
            <button class="menu-btn" onclick="showSection('absences-section', this)">
                <i class="fas fa-calendar-times"></i>
                Absences
            </button>
            <button class="menu-btn" onclick="showSection('com-section', this)">
                <i class="fas fa-bullhorn"></i>
                Communications
            </button>
        </div>

        <!-- Section Notes -->
        <div id="notes-section" class="content-section active">
            <?php if(empty($eleves)): ?>
                <div class="empty-state">
                    <i class="fas fa-users-slash"></i>
                    <p>Aucun élève lié à votre compte</p>
                    <p class="empty-sub">Contactez l'administration pour lier vos enfants</p>
                </div>
            <?php else: ?>
                <?php foreach($eleves as $eleve): 
                    $notes = getNotesEleve($eleve['id']);
                ?>
                    <div class="child-section">
                        <div class="child-section-header">
                            <div class="child-section-avatar">
                                <?= strtoupper(substr($eleve['prenom'], 0, 1) . substr($eleve['nom'], 0, 1)) ?>
                            </div>
                            <div class="child-section-title">
                                <h3><?= htmlspecialchars($eleve['prenom'] . ' ' . $eleve['nom']) ?></h3>
                                <span class="child-class-badge">
                                    <i class="fas fa-school"></i>
                                    <?= htmlspecialchars($enfantsStats[$eleve['id']]['classe']) ?>
                                </span>
                            </div>
                        </div>

                        <?php if(count($notes) === 0): ?>
                            <div class="empty-state">
                                <i class="fas fa-star"></i>
                                <p>Aucune note pour cet élève</p>
                            </div>
                        <?php else: ?>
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
                                        <?php foreach($notes as $note): 
                                            $valeur = $note['valeur'] ?? $note['notes'] ?? 0;
                                            $noteClass = '';
                                            if ($valeur >= 16) $noteClass = 'note-excellente';
                                            elseif ($valeur >= 12) $noteClass = 'note-bonne';
                                            elseif ($valeur >= 10) $noteClass = 'note-moyenne';
                                            else $noteClass = 'note-faible';
                                        ?>
                                            <tr>
                                                <td>
                                                    <i class="fas fa-book" style="color: #0d9488; margin-right: 8px;"></i>
                                                    <?= htmlspecialchars($note['matiere_nom'] ?? '-') ?>
                                                </td>
                                                <td>
                                                    <span class="note-badge <?= $noteClass ?>">
                                                        <?= number_format($valeur, 2) ?>/20
                                                    </span>
                                                </td>
                                                <td>
                                                    <span style="background: #ccfbf1; color: #115e59; padding: 2px 8px; border-radius: 4px;">
                                                        <i class="fas fa-times"></i> <?= htmlspecialchars($note['coefficient'] ?? 1) ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <?php if(!empty($note['observation'])): ?>
                                                        <span class="tooltip" data-tooltip="<?= htmlspecialchars($note['observation']) ?>">
                                                            <i class="fas fa-comment" style="color: #0d9488;"></i>
                                                            <?= htmlspecialchars(mb_substr($note['observation'], 0, 30)) ?>...
                                                        </span>
                                                    <?php else: ?>
                                                        <span style="color: var(--text-muted);">-</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <i class="fas fa-calendar" style="color: var(--text-muted);"></i>
                                                    <?= date('d/m/Y', strtotime($note['date_notation'] ?? 'now')) ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Section Absences -->
        <div id="absences-section" class="content-section">
            <?php if(empty($eleves)): ?>
                <div class="empty-state">
                    <i class="fas fa-users-slash"></i>
                    <p>Aucun élève lié à votre compte</p>
                </div>
            <?php else: ?>
                <?php foreach($eleves as $eleve): 
                    $abs = getAbsencesEleve($eleve['id']);
                ?>
                    <div class="child-section">
                        <div class="child-section-header">
                            <div class="child-section-avatar">
                                <?= strtoupper(substr($eleve['prenom'], 0, 1) . substr($eleve['nom'], 0, 1)) ?>
                            </div>
                            <div class="child-section-title">
                                <h3><?= htmlspecialchars($eleve['prenom'] . ' ' . $eleve['nom']) ?></h3>
                            </div>
                        </div>

                        <?php if(count($abs) === 0): ?>
                            <div class="empty-state">
                                <i class="fas fa-calendar-check"></i>
                                <p>Aucune absence enregistrée</p>
                                <p class="empty-sub">Bon état de présence</p>
                            </div>
                        <?php else: ?>
                            <div class="table-container">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Classe</th>
                                            <th>Statut</th>
                                            <th>Justification</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($abs as $a): ?>
                                            <tr>
                                                <td>
                                                    <i class="fas fa-calendar" style="color: #0d9488;"></i>
                                                    <?= date('d/m/Y', strtotime($a['date_absence'])) ?>
                                                </td>
                                                <td>
                                                    <span style="background: #ccfbf1; color: #115e59; padding: 2px 8px; border-radius: 4px;">
                                                        <i class="fas fa-users"></i>
                                                        <?= htmlspecialchars($a['nom_classe'] ?? '-') ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="absence-badge <?= ($a['justifiee'] ?? 0) ? 'absence-justifiee' : 'absence-non-justifiee' ?>">
                                                        <i class="fas <?= ($a['justifiee'] ?? 0) ? 'fa-check-circle' : 'fa-times-circle' ?>"></i>
                                                        <?= ($a['justifiee'] ?? 0) ? 'Justifiée' : 'Non justifiée' ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <?php if(!empty($a['justification'])): ?>
                                                        <span class="tooltip" data-tooltip="<?= htmlspecialchars($a['justification']) ?>">
                                                            <i class="fas fa-file-alt" style="color: #0d9488;"></i>
                                                            <?= htmlspecialchars(mb_substr($a['justification'], 0, 20)) ?>...
                                                        </span>
                                                    <?php else: ?>
                                                        <span style="color: var(--text-muted);">-</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if(empty($a['justifiee'])): ?>
                                                        <form method="POST" action="justifier_absence.php" class="justification-form">
                                                            <input type="hidden" name="absence_id" value="<?= $a['id'] ?>">
                                                            <textarea name="justification" placeholder="Raison du justificatif..." required></textarea>
                                                            <button type="submit" class="btn-justifier">
                                                                <i class="fas fa-check"></i>
                                                                Justifier
                                                            </button>
                                                        </form>
                                                    <?php else: ?>
                                                        <span style="color: var(--text-muted);">✓ Justifiée</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Section Communications -->
        <div id="com-section" class="content-section">
            <?php if(empty($eleves)): ?>
                <div class="empty-state">
                    <i class="fas fa-users-slash"></i>
                    <p>Aucun élève lié à votre compte</p>
                </div>
            <?php else: ?>
                <div class="communications-grid">
                    <?php foreach($eleves as $eleve):
                        $classesEleve = getClassesEleve($eleve['id']);
                        foreach($classesEleve as $classe):
                            $coms = getCommunicationsClasse($classe['id']);
                            foreach($coms as $c):
                    ?>
                        <div class="communication-card">
                            <div class="communication-header">
                                <div class="communication-title">
                                    <i class="fas fa-bullhorn"></i>
                                    <h4><?= htmlspecialchars($c['titre']) ?></h4>
                                </div>
                                <div class="communication-meta">
                                    <span>
                                        <i class="fas fa-user"></i>
                                        <?= htmlspecialchars($c['auteur_nom'] ?? 'Enseignant') ?>
                                    </span>
                                </div>
                            </div>
                            <div class="communication-content">
                                <?= nl2br(htmlspecialchars($c['contenu'])) ?>
                            </div>
                            <div class="communication-footer">
                                <span class="communication-class">
                                    <i class="fas fa-school"></i>
                                    <?= htmlspecialchars($classe['nom_classe']) ?> - <?= htmlspecialchars($eleve['prenom']) ?>
                                </span>
                                <span>
                                    <i class="fas fa-clock"></i>
                                    <?= date('d/m/Y H:i', strtotime($c['date_creation'])) ?>
                                </span>
                            </div>
                        </div>
                    <?php 
                            endforeach;
                        endforeach;
                    endforeach; 
                    ?>
                </div>

                <?php if(empty($coms)): ?>
                    <div class="empty-state">
                        <i class="fas fa-bullhorn"></i>
                        <p>Aucune communication à afficher</p>
                    </div>
                <?php endif; ?>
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