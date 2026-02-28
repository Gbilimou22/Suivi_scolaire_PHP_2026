# Configuration - Suivi Scolaire

## Base de Données
```
Host: localhost
Base de données: suivi_scolaire
Utilisateur: root
Mot de passe: (vide)
```

## Paramètres d'Application
```
Timezone: Europe/Paris
Charset: UTF-8
Session Timeout: 3600 secondes (1 heure)
Année Scolaire Actuelle: 2025-2026
```

## Rôles d'Utilisateurs
- ADMIN: Administration globale
- ENSEIGNANT: Gestion des notes et absences
- PARENT: Suivi des enfants
- ELEVE: Consultation du bulletin

## Validations
### Mot de passe:
- Minimum 8 caractères
- Au moins 1 majuscule
- Au moins 1 minuscule
- Au moins 1 chiffre

### Email:
- Format valide (RFC 5322)
- Unique en base de données

## Sécurité
- Hachage: bcrypt (PASSWORD_BCRYPT)
- Cost: 10
- Timeout session: 1 heure
- Protection CSRF: Tokens générés
- Protection XSS: htmlspecialchars()

## Limites
- Taille fichier upload: 5 MB
- Max utilisateurs: Sans limite
- Max classes: Sans limite
- Max élèves par classe: Sans limite

## Performance
- Index sur: id, email, role, annee_scolaire
- Prepared statements pour toutes les requêtes
- Soft delete pour l'audit
- Cache possible sur les statistiques

## Maintenance
### Sauvegarde recommandée: Hebdomadaire
### Logs à monitorer:
- error.log (erreurs PHP)
- access.log (accès Apache)
- Logs application (événements)

## Évolutions Prévues
- [ ] Notifications email
- [ ] Export PDF bulletins
- [ ] Rapports statistiques
- [ ] API REST
- [ ] Application mobile
- [ ] Multi-langue
- [ ] Dark mode
