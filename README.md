# Suivi Scolaire - Système de Gestion Scolaire

Un système complet de gestion scolaire développé en PHP/MySQL permettant de gérer les classes, élèves, notes, absences et communications.

## 🎯 Fonctionnalités

### Pour les Administrateurs
- Gestion complète des utilisateurs (création, modification, suppression)
- Gestion des classes et des niveaux scolaires
- Attribution des enseignants aux classes
- Gestion de l'année scolaire

### Pour les Enseignants
- Gestion des absences des élèves
- Saisie et modification des notes
- Gestion des matières assignées
- Communications avec les élèves et parents

### Pour les Parents
- Consultation du bulletin scolaire de leurs enfants
- Visualisation des absences
- Suivi des performances académiques
- Réception des communications des enseignants

### Pour les Élèves
- Consultation de leurs notes et moyennes
- Visualisation de leurs absences
- Accès aux communications de leurs classes
- Suivi de leur progression académique

## 📋 Prérequis

- PHP 7.4 ou supérieur
- MySQL 5.7 ou supérieur
- Apache avec mod_rewrite
- Composer (optionnel)

## 🚀 Installation

### 1. Configuration de la Base de Données

```bash
# Créer la base de données
mysql -u root -p < suivi_scolaire.sql
```

Ou importer manuellement le fichier `suivi_scolaire.sql` dans PhpMyAdmin.

### 2. Configuration

Modifier [config/connexion.php](config/connexion.php) avec vos paramètres:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'suivi_scolaire');
define('DB_USER', 'root');
define('DB_PASS', '');
```

### 3. Accès à l'Application

Accédez à l'application:
```
http://localhost/PROJET/SUIVI_SCOLAIRE/
```

## 👤 Comptes de Test

| Rôle | Email | Mot de passe |
|------|-------|--------------|
| Admin | admin@suivi.local | Test123! |
| Enseignant | jean.dupont@suivi.local | Test123! |
| Parent | sophie.martin@suivi.local | Test123! |
| Élève | lucas.moreau@suivi.local | Test123! |

## 📁 Structure du Projet

```
SUIVI_SCOLAIRE/
├── admin/                    # Pages d'administration
│   ├── dashboard.php
│   ├── gestion_classes.php
│   └── gestion_users.php
├── enseignant/              # Pages enseignant
│   ├── dashboard.php
│   ├── gestion_absences.php
│   ├── gestion_matieres.php
│   └── gestion_notes.php
├── eleve/                   # Pages élève
│   ├── dashboard.php
├── parent/                  # Pages parent
│   ├── dashboard.php
│   └── gestion_com.php
├── includes/                # Fichiers de fonctions
│   ├── authentification.php
│   ├── fonctions_users.php
│   ├── fonctions_classes.php
│   ├── fonctions_notes.php
│   ├── fonctions_absences.php
│   ├── fonctions_matieres.php
│   ├── fonctions_eleves.php
│   └── fonctions_com.php
├── config/                  # Configuration
│   └── connexion.php
├── assets/                  # Ressources
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── script.js
├── login.php               # Page de connexion
├── register.php            # Page d'inscription
├── logout.php              # Déconnexion
└── suivi_scolaire.sql      # Script de base de données
```

## 🔐 Sécurité

### Fonctionnalités de sécurité implémentées:

- Authentification par session sécurisée
- Hachage des mots de passe avec bcrypt
- Validation des emails et données
- Échappement des caractères HTML (XSS protection)
- Prepared statements (SQL injection protection)
- Timeout de session
- Vérification des rôles et permissions

### Recommandations:

- Modifier les identifiants de base de données par défaut
- Utiliser HTTPS en production
- Mettre à jour régulièrement PHP et MySQL
- Mettre en place une politique de sauvegarde

## 🔄 Workflows Principaux

### Connexion

1. L'utilisateur accède à `login.php`
2. Il saisit ses identifiants (email/password)
3. Le système valide et authentifie l'utilisateur
4. Redirection selon son rôle au dashboard correspondant

### Gestion des Notes

1. L'enseignant accède à `gestion_notes.php`
2. Sélectionne une classe et matière
3. Saisit les notes pour chaque élève
4. Les moyennes sont calculées automatiquement

### Suivi des Absences

1. L'enseignant enregistre les absences
2. Les parents reçoivent une notification
3. Les absences peuvent être justifiées
4. Statistiques disponibles sur le dashboard

### Consultatio du Bulletin

1. L'élève/parent accède au dashboard
2. Sélectionne sa classe
3. Visualise les notes par matière
4. Calcul de la moyenne générale automatique

## 📊 Base de Données

### Tables principales:

- `users` - Utilisateurs (admin, enseignant, parent, élève)
- `classes` - Classes scolaires
- `eleves_classes` - Inscription des élèves aux classes
- `matieres` - Matières par classe
- `notes` - Notes des élèves
- `absences` - Absences enregistrées
- `utilisateurs_parents` - Lien parent-élève
- `communications` - Messages/actualités

## 🛠️ Maintenance

### Sauvegarde de la Base de Données

```bash
mysqldump -u root -p suivi_scolaire > suivi_scolaire_backup.sql
```

### Restauration

```bash
mysql -u root -p suivi_scolaire < suivi_scolaire_backup.sql
```

## 📝 Logs

Les erreurs sont enregistrées dans:
- Fichier log d'erreur PHP
- Journaux d'accès Apache

## 🤝 Contribution

Pour contribuer au projet:
1. Fork le projet
2. Créez une branche (`git checkout -b feature/amazing-feature`)
3. Commitez vos changements (`git commit -m 'Add amazing feature'`)
4. Push vers la branche (`git push origin feature/amazing-feature`)
5. Ouvrez une Pull Request

## 📄 Licence

Ce projet est sous licence MIT. Voir le fichier LICENSE pour plus de détails.

## 📧 Support

Pour toute question ou problème:
- Consultez la documentation
- Vérifiez les logs
- Contactez l'administrateur système

## 🎓 Améliorations Futures

- [ ] Export des bulletins en PDF
- [ ] Système de notifications par email
- [ ] Rapports statistiques avancés
- [ ] Module de gestion des parents de remplacement
- [ ] Intégration avec un système de paiement
- [ ] Application mobile
- [ ] Authentification OAuth2

---

**Version:** 1.0.0  
**Dernière mise à jour:** 23 février 2026
