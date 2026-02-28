<?php
/* ========================================
   DASHBOARD ENSEIGNANT
   Accueil pour les enseignants
   Acces a la gestion des notes, absences, matieres
   ======================================== */
require_once '../config/connexion.php';
require_once '../includes/authentification.php';
require_once '../includes/fonctions_matieres.php';
require_once '../includes/fonctions_notes.php';
require_once '../includes/fonctions_eleves.php';
require_once '../includes/fonctions_absences.php';
// Vérifier accès Enseignant
verifierAcces('ENSEIGNANT');
// Récupérer données
$matieres = getMatieresByEnseignant($_SESSION['user_id'] ?? $_SESSION['user']['id']);
$eleves = getEleves();
$notes = getNotesByEnseignant($_SESSION['user_id'] ?? $_SESSION['user']['id']);
$absences = getAbsencesByEnseignant($_SESSION['user_id'] ?? $_SESSION['user']['id']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Enseignant</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/style-override.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <div>
            <div>
        
                <div>
                    <h1>📚 Suivi Scolaire</h1>
                    <div>Dashboard Enseignant</div>
                </div>
            </div>
                <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

            <!-- Bouton avec icône -->
            <div class="logout-container">
                <a href="../logout.php" class="btn-logout">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Déconnexion</span> 
                </a>
            </div>
        </div>
        <div>
                    <!-- Statistiques côte à côte -->
        <div class="teacher-stats">
            <!-- Matières -->
            <div class="stat-card matieres">
                <div class="stat-icon">
                    <i class="fas fa-book"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-label">MATIÈRES</div>
                    <div class="stat-number">3</div>
                </div>
            </div>

            <!-- Élèves -->
            <div class="stat-card eleves">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-label">ÉLÈVES</div>
                    <div class="stat-number">4</div>
                </div>
            </div>

            <!-- Notes -->
            <div class="stat-card notes">
                <div class="stat-icon">
                    <i class="fas fa-star"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-label">NOTES</div>
                    <div class="stat-number">3</div>
                </div>
            </div>

            <!-- Absences -->
            <div class="stat-card absences">
                <div class="stat-icon">
                    <i class="fas fa-calendar-times"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-label">ABSENCES</div>
                    <div class="stat-number">2</div>
                </div>
            </div>
        </div>

        <!-- Section Gestion -->
        <div class="management-section">
            <h2>
                <i class="fas fa-cog"></i>
                Gestion
            </h2>
            
            <div class="management-menu">
                <!-- Matières -->
               <a href="gestion_matieres.php" class="management-item">
                    <i class="fas fa-book"></i>
                    <span>Matières</span>
                    <span class="item-desc">Gérer les matières</span>
                </a>

                <!-- Notes -->
                <a href="gestion_notes.php" class="management-item">
                    <i class="fas fa-star"></i>
                    <span>Notes</span>
                    <span class="item-desc">Saisir les notes</span>
                </a>

                <!-- Absences -->
                <a href="gestion_absences.php" class="management-item">
                    <i class="fas fa-calendar-times"></i>
                    <span>Absences</span>
                    <span class="item-desc">Suivre les absences</span>
                </a>
            </div>
        </div>
    </div>
  
        
    <script>
        function showSection(sectionId) {
            // Cacher tous les sections
            const sections = document.querySelectorAll('.content-section');
            sections.forEach(section => section.classList.remove('active'));
            // Retirer la classe active de tous les boutons
            const buttons = document.querySelectorAll('.menu-btn');
            buttons.forEach(button => button.classList.remove('active'));
            // Afficher la section demandée
            document.getElementById(sectionId).classList.add('active');
            // Activer le bouton correspondant
            event.target.classList.add('active');
        }
    </script>
</body>
</html>