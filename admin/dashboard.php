<?php
/* ========================================
   DASHBOARD ADMINISTRATEUR - Interface Premium
   Accueil pour les admins avec stats et menus de gestion
   Redirection vers les pages de gestion dédiées
   ======================================== */
require_once '../config/connexion.php';
require_once '../includes/authentification.php';
require_once '../includes/fonctions_users.php';
require_once '../includes/fonctions_classes.php';
require_once '../includes/fonctions_matieres.php';

/* Verifier que l'utilisateur est ADMIN */
verifierAcces('ADMIN');

/* Recuperer les donnees pour affichage */
$users = getUsers();
$classes = getClasses();
$matieres = getMatieres();

/* Compter les utilisateurs par role */
$countAdmins = count(array_filter($users, fn($u) => $u['role'] == 'ADMIN'));
$countEnseignants = count(array_filter($users, fn($u) => $u['role'] == 'ENSEIGNANT'));
$countParents = count(array_filter($users, fn($u) => $u['role'] == 'PARENT'));
$countEleves = count(array_filter($users, fn($u) => $u['role'] == 'ELEVE'));
$countClasses = count($classes);
$countMatieres = count($matieres);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Administrateur - Suivi Scolaire</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        /* Style pour les cartes de gestion */
        .management-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
            margin-top: 24px;
        }
        
        .management-card {
            background: white;
            border-radius: var(--radius-xl);
            padding: 28px 24px;
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--gray-200);
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            transition: all 0.4s var(--transition-bounce);
            position: relative;
            overflow: hidden;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
        }
        
        .management-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--admin-gradient);
            transform: translateX(-100%);
            transition: transform 0.6s ease;
        }
        
        .management-card:hover::before {
            transform: translateX(0);
        }
        
        .management-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: var(--shadow-2xl);
            border-color: transparent;
        }
        
        .management-card .card-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            margin-bottom: 20px;
            transition: all 0.4s ease;
        }
        
        .management-card:hover .card-icon {
            transform: scale(1.1) rotate(5deg);
        }
        
        .management-card h3 {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 8px;
            color: var(--gray-800);
        }
        
        .management-card p {
            color: var(--gray-600);
            font-size: 14px;
            margin-bottom: 20px;
            line-height: 1.6;
        }
        
        .management-card .card-stats {
            display: flex;
            gap: 16px;
            margin-bottom: 20px;
            padding: 12px 0;
            border-top: 1px solid var(--gray-200);
            border-bottom: 1px solid var(--gray-200);
            width: 100%;
            justify-content: center;
        }
        
        .management-card .stat-badge {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 14px;
            font-weight: 600;
            color: var(--gray-700);
        }
        
        .management-card .stat-badge i {
            color: var(--admin-primary);
        }
        
        .management-card .card-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 24px;
            background: linear-gradient(135deg, #f3e8ff, #ede9fe);
            color: #6b21a5;
            border-radius: var(--radius-full);
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            border: 1px solid #c4b5fd;
        }
        
        .management-card:hover .card-link {
            background: linear-gradient(135deg, #6b21a5, #8b5cf6);
            color: white;
            transform: translateX(5px);
            box-shadow: 0 8px 16px rgba(107, 33, 165, 0.3);
        }
        
        .management-card .card-link i {
            transition: transform 0.3s ease;
        }
        
        .management-card:hover .card-link i {
            transform: translateX(5px);
        }
        
        /* Couleurs spécifiques pour chaque carte */
        .management-card.users .card-icon { background: #f3e8ff; color: #6b21a5; }
        .management-card.classes .card-icon { background: #ede9fe; color: #7c3aed; }
        .management-card.matieres .card-icon { background: #fef3c7; color: #b45309; }
        .management-card.parents .card-icon { background: #ccfbf1; color: #0f766e; }
        
        /* Animation d'apparition */
        .management-card {
            animation: cardAppear 0.5s ease forwards;
            opacity: 0;
        }
        
        .management-card:nth-child(1) { animation-delay: 0.1s; }
        .management-card:nth-child(2) { animation-delay: 0.2s; }
        .management-card:nth-child(3) { animation-delay: 0.3s; }
        .management-card:nth-child(4) { animation-delay: 0.4s; }
        
        @keyframes cardAppear {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
    
    <div class="container">
        <!-- En-tête premium -->
        <div class="page-header">
            <div class="header-content">
                <h1>
                    <i class="fas fa-crown"></i>
                    Suivi Scolaire
                </h1>
                <div class="admin-info">
                    <span class="admin-badge">
                        <i class="fas fa-shield-alt"></i>
                        Administrateur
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

        <!-- Statistiques améliorées -->
        <div class="stats-grid">
            <div class="stat-item">
                <i class="fas fa-user-shield stat-icon"></i>
                <h4>ADMINISTRATEURS</h4>
                <div class="stat-value"><?= $countAdmins ?></div>
            </div>
            <div class="stat-item">
                <i class="fas fa-chalkboard-teacher stat-icon"></i>
                <h4>ENSEIGNANTS</h4>
                <div class="stat-value"><?= $countEnseignants ?></div>
            </div>
            <div class="stat-item">
                <i class="fas fa-users stat-icon"></i>
                <h4>PARENTS</h4>
                <div class="stat-value"><?= $countParents ?></div>
            </div>
            <div class="stat-item">
                <i class="fas fa-user-graduate stat-icon"></i>
                <h4>ÉLÈVES</h4>
                <div class="stat-value"><?= $countEleves ?></div>
            </div>
            <div class="stat-item">
                <i class="fas fa-school stat-icon"></i>
                <h4>CLASSES</h4>
                <div class="stat-value"><?= $countClasses ?></div>
            </div>
            <div class="stat-item">
                <i class="fas fa-book stat-icon"></i>
                <h4>MATIÈRES</h4>
                <div class="stat-value"><?= $countMatieres ?></div>
            </div>
        </div>

        <!-- Section de gestion avec cartes -->
        <div class="section">
            <div class="menu-title">
                <i class="fas fa-cog"></i>
                Gestion
            </div>
            
            <div class="management-cards">
                <!-- Carte Utilisateurs -->
                <a href="gestion_users.php" class="management-card users">
                    <div class="card-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3>Gestion des utilisateurs</h3>
                    <p>Créez, modifiez et gérez tous les utilisateurs de la plateforme</p>
                    <div class="card-stats">
                        <span class="stat-badge">
                            <i class="fas fa-user-shield"></i>
                            <?= $countAdmins ?> Admin
                        </span>
                        <span class="stat-badge">
                            <i class="fas fa-chalkboard-teacher"></i>
                            <?= $countEnseignants ?> Ens.
                        </span>
                        <span class="stat-badge">
                            <i class="fas fa-users"></i>
                            <?= $countParents ?> Par.
                        </span>
                        <span class="stat-badge">
                            <i class="fas fa-user-graduate"></i>
                            <?= $countEleves ?> Él.
                        </span>
                    </div>
                    <span class="card-link">
                        Gérer les utilisateurs
                        <i class="fas fa-arrow-right"></i>
                    </span>
                </a>

                <!-- Carte Classes -->
                <a href="gestion_classes.php" class="management-card classes">
                    <div class="card-icon">
                        <i class="fas fa-school"></i>
                    </div>
                    <h3>Gestion des classes</h3>
                    <p>Organisez les classes, assignez les enseignants principaux</p>
                    <div class="card-stats">
                        <span class="stat-badge">
                            <i class="fas fa-layer-group"></i>
                            <?= $countClasses ?> classes
                        </span>
                        <span class="stat-badge">
                            <i class="fas fa-chalkboard-teacher"></i>
                            <?= $countEnseignants ?> enseignants
                        </span>
                    </div>
                    <span class="card-link">
                        Gérer les classes
                        <i class="fas fa-arrow-right"></i>
                    </span>
                </a>

                <!-- Carte Matières -->
                <a href="gestion_matieres.php" class="management-card matieres">
                    <div class="card-icon">
                        <i class="fas fa-book"></i>
                    </div>
                    <h3>Gestion des matières</h3>
                    <p>Définissez les matières enseignées et leurs responsables</p>
                    <div class="card-stats">
                        <span class="stat-badge">
                            <i class="fas fa-book"></i>
                            <?= $countMatieres ?> matières
                        </span>
                        <span class="stat-badge">
                            <i class="fas fa-chalkboard-teacher"></i>
                            <?= $countEnseignants ?> enseignants
                        </span>
                    </div>
                    <span class="card-link">
                        Gérer les matières
                        <i class="fas fa-arrow-right"></i>
                    </span>
                </a>

                <!-- Carte Parents -->
                <a href="gestion_parents.php" class="management-card parents">
                    <div class="card-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3>Gestion des parents</h3>
                    <p>Créez des comptes parents et associez-les aux élèves</p>
                    <div class="card-stats">
                        <span class="stat-badge">
                            <i class="fas fa-users"></i>
                            <?= $countParents ?> parents
                        </span>
                        <span class="stat-badge">
                            <i class="fas fa-user-graduate"></i>
                            <?= $countEleves ?> élèves
                        </span>
                    </div>
                    <span class="card-link">
                        Gérer les parents
                        <i class="fas fa-arrow-right"></i>
                    </span>
                </a>
            </div>
        </div>

        <!-- Aperçu rapide des dernières activités (optionnel) -->
        <div class="section">
            <div class="menu-title">
                <i class="fas fa-chart-line"></i>
                Aperçu rapide
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px;">
                <!-- Derniers utilisateurs -->
                <div style="background: white; border-radius: var(--radius-xl); padding: 20px; box-shadow: var(--shadow-md);">
                    <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
                        <i class="fas fa-users" style="color: #6b21a5;"></i>
                        Derniers utilisateurs
                    </h3>
                    <?php 
                    $latestUsers = array_slice($users, 0, 3);
                    foreach($latestUsers as $user): 
                    ?>
                    <div style="display: flex; align-items: center; gap: 12px; padding: 8px 0; border-bottom: 1px solid var(--gray-200);">
                        <div style="width: 32px; height: 32px; border-radius: 50%; background: #f3e8ff; display: flex; align-items: center; justify-content: center; color: #6b21a5; font-weight: 700;">
                            <?= strtoupper(substr($user['prenom'], 0, 1) . substr($user['nom'], 0, 1)) ?>
                        </div>
                        <div style="flex: 1;">
                            <div style="font-weight: 600;"><?= htmlspecialchars($user['prenom'] . ' ' . $user['nom']) ?></div>
                            <div style="font-size: 12px; color: var(--gray-500);"><?= htmlspecialchars($user['email']) ?></div>
                        </div>
                        <span class="role-badge role-<?= strtolower($user['role']) ?>" style="font-size: 10px;"><?= $user['role'] ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Dernières classes -->
                <div style="background: white; border-radius: var(--radius-xl); padding: 20px; box-shadow: var(--shadow-md);">
                    <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
                        <i class="fas fa-school" style="color: #7c3aed;"></i>
                        Dernières classes
                    </h3>
                    <?php 
                    $latestClasses = array_slice($classes, 0, 3);
                    foreach($latestClasses as $classe): 
                    ?>
                    <div style="display: flex; align-items: center; gap: 12px; padding: 8px 0; border-bottom: 1px solid var(--gray-200);">
                        <div style="width: 32px; height: 32px; border-radius: var(--radius-md); background: #ede9fe; display: flex; align-items: center; justify-content: center; color: #7c3aed;">
                            <i class="fas fa-users"></i>
                        </div>
                        <div style="flex: 1;">
                            <div style="font-weight: 600;"><?= htmlspecialchars($classe['nom_classe']) ?></div>
                            <div style="font-size: 12px; color: var(--gray-500);"><?= htmlspecialchars($classe['niveau']) ?></div>
                        </div>
                        <span style="font-size: 12px; color: var(--gray-500);"><?= htmlspecialchars($classe['annee_scolaire']) ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Dernières matières -->
                <div style="background: white; border-radius: var(--radius-xl); padding: 20px; box-shadow: var(--shadow-md);">
                    <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
                        <i class="fas fa-book" style="color: #b45309;"></i>
                        Dernières matières
                    </h3>
                    <?php 
                    $latestMatieres = array_slice($matieres, 0, 3);
                    foreach($latestMatieres as $matiere): 
                    ?>
                    <div style="display: flex; align-items: center; gap: 12px; padding: 8px 0; border-bottom: 1px solid var(--gray-200);">
                        <div style="width: 32px; height: 32px; border-radius: var(--radius-md); background: #fef3c7; display: flex; align-items: center; justify-content: center; color: #b45309;">
                            <i class="fas fa-book-open"></i>
                        </div>
                        <div style="flex: 1;">
                            <div style="font-weight: 600;"><?= htmlspecialchars($matiere['nom']) ?></div>
                            <div style="font-size: 12px; color: var(--gray-500);">
                                <?php if(!empty($matiere['code'])): ?>
                                    Code: <?= htmlspecialchars($matiere['code']) ?>
                                <?php endif; ?>
                            </div>
                        </div>
                        <span style="font-size: 12px; color: var(--gray-500);"><?= htmlspecialchars($matiere['nom_classe'] ?? 'Toutes') ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Animation supplémentaire pour les cartes
        document.querySelectorAll('.management-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-8px) scale(1.02)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });
        });
    </script>
</body>
</html>