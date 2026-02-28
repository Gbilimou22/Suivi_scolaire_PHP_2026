# Instructions de Déploiement et d'Utilisation

## 🚀 Installation Complète

### Étape 1: Importation de la base de données

1. Ouvrez phpMyAdmin: `http://localhost/phpmyadmin`
2. Créez une base de données nommée `suivi_scolaire`
3. Sélectionnez la base de données et allez à l'onglet "Importer"
4. Choisissez le fichier `suivi_scolaire.sql` et cliquez "Exécuter"

### Étape 2: Configuration

Les paramètres de connexion sont déjà configurés dans `config/connexion.php`:
- Host: localhost
- Database: suivi_scolaire
- User: root
- Password: (vide)

**En production**, modifiez ces paramètres selon votre serveur.

### Étape 3: Accès à l'application

Ouvrez votre navigateur et accédez à:
```
http://localhost/PROJET/SUIVI_SCOLAIRE/
```

## 📋 Comptes de Test par défaut

### Données générées automatiquement:

| Rôle           | Email                    | Mot de passe | Fonction |
|----------------|------------------------- |--------------|----------|
| **Admin**      | admin@suivi.local        | Test123!     | Gestion du système |
| **Enseignant** | jean.dupont@suivi.local  | Test123!     | Saisie des notes/absences |
| **Parent**     | sophie.martin@suivi.local| Test123!     | Suivi de l'enfant |
| **Élève**      | lucas.moreau@suivi.local | Test123!     | Consultation du bulletin |

## 📊 Données de Test

La base de données inclut:
- **Utilisateurs**: 4 comptes de test pré-créés
- **Classes**: 6A, 5B, 4C pour l'année 2025-2026
- **Matières**: Mathématiques, Français, Histoire-Géographie, Anglais
- **Élève assigné**: Lucas Moreau en 6A
- **Parent assigné**: Sophie Martin (mère de Lucas)
- **Notes**: Notes de test pour Lucas

## 🎯 Guide d'utilisation par rôle

### Admin
1. Accédez au dashboard admin
2. Gestion des utilisateurs: ajouter/modifier/supprimer
3. Gestion des classes: créer les classes scolaires
4. Affectation des enseignants

### Enseignant
1. Accédez au dashboard enseignant
2. **Gestion des notes**: Entrez les notes par matière et classe
3. **Gestion des absences**: Enregistrez les absences des élèves
4. **Gestion des matières**: Consultez vos matières assignées

### Parent
1. Accédez au dashboard parent
2. Visualisez les élèves associés
3. Consultez les notes et moyennes
4. Vérifiez les absences

### Élève
1. Accédez au dashboard élève
2. Consultez vos notes par matière
3. Vérifiez vos absences
4. Visualisez votre moyenne générale

## 🔐 Recommandations de Sécurité

Avant de mettre en production:

1. **Changez les mots de passe de test**
2. **Modifiez les identifiants MySQL**
3. **Activez HTTPS**
4. **Configurez un certificat SSL**
5. **Mettez à jour les permissions des fichiers:**

```bash
chmod 750 /opt/lampp/htdocs/PROJET/SUIVI_SCOLAIRE/
chmod 755 /opt/lampp/htdocs/PROJET/SUIVI_SCOLAIRE/assets/
chmod 755 /opt/lampp/htdocs/PROJET/SUIVI_SCOLAIRE/includes/
```

## 🛠️ Troubleshooting

### Erreur: "Connexion à la base de données échouée"
- Vérifiez que MySQL est lancé
- Vérifiez les paramètres de connexion dans `config/connexion.php`
- Vérifiez que la base de données `suivi_scolaire` existe

### Erreur: "Accès refusé. Vous n'avez pas les permissions nécessaires."
- Assurez-vous d'être connecté avec le bon compte
- Vérifiez le rôle assigné à l'utilisateur
- Vérifiez les permissions dans `includes/authentification.php`

### Erreur 404 sur les pages secondaires
- Vérifiez que `.htaccess` est bien configuré
- Vérifiez que `mod_rewrite` est activé dans Apache
- Vérifiez les chemins relatifs

## 📁 Structure des fichiers créés

```
SUIVI_SCOLAIRE/
├── suivi_scolaire.sql         ✓ Base de données avec données de test
├── config/connexion.php        ✓ Configuration optimisée avec validations
├── includes/
│   ├── authentification.php    ✓ Authentification améliorée avec timeout
│   ├── fonctions_users.php     ✓ Complètement implémentée
│   ├── fonctions_classes.php   ✓ Complètement implémentée
│   ├── fonctions_notes.php     ✓ Avec calcul de moyennes
│   ├── fonctions_absences.php  ✓ Avec justifications
│   ├── fonctions_matieres.php  ✓ Complètement implémentée
│   ├── fonctions_eleves.php    ✓ Avec gestion parents
│   └── fonctions_com.php       ✓ Communications de classe
├── login.php                   ✓ Authentification complète
├── register.php                ✓ Inscription avec validation
├── logout.php                  ✓ Déconnexion sécurisée
├── assets/css/style.css        ✓ Design moderne et responsive
├── .htaccess                   ✓ Sécurité et réécriture d'URL
└── README.md                   ✓ Documentation complète
```

## ✅ Checklist de finalisation

- [x] Base de données créée et importée
- [x] Fichiers de configuration complétés
- [x] Authentification sécurisée
- [x] Tous les fichiers de fonctions implémentés
- [x] Pages de connexion/inscription/déconnexion
- [x] CSS et design responsive
- [x] Données de test chargées
- [x] Documentation complète
- [x] Sécurité améliorée (.htaccess, hachage passwords, etc.)

## 📞 Support

En cas de problème:
1. Vérifiez les logs d'erreur PHP
2. Consultez la documentation
3. Vérifiez les permissions des fichiers
4. Vérifiez la configuration MySQL

---

**Le projet est prêt à l'emploi!** 🎉
