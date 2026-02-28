#!/bin/bash
# Script de vérification du projet Suivi Scolaire

echo "╔══════════════════════════════════════════════════════════╗"
echo "║     VÉRIFICATION DU PROJET SUIVI SCOLAIRE v1.0.0        ║"
echo "╚══════════════════════════════════════════════════════════╝"
echo ""

# Couleurs
GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Vérifier les fichiers PHP
echo "📋 VÉRIFICATION DES FICHIERS..."
echo ""

files=(
    "config/connexion.php"
    "includes/authentification.php"
    "includes/fonctions_users.php"
    "includes/fonctions_classes.php"
    "includes/fonctions_notes.php"
    "includes/fonctions_absences.php"
    "includes/fonctions_matieres.php"
    "includes/fonctions_eleves.php"
    "includes/fonctions_com.php"
    "login.php"
    "register.php"
    "logout.php"
    "index.php"
    "assets/css/style.css"
    "assets/js/script.js"
    "suivi_scolaire.sql"
    ".htaccess"
    ".gitignore"
    "README.md"
    "INSTALLATION.md"
    "CONFIG.md"
    "CHANGES.log"
    "FINAL_REPORT.md"
)

count=0
for file in "${files[@]}"; do
    if [ -f "$file" ]; then
        echo -e "${GREEN}✓${NC} $file"
        ((count++))
    else
        echo -e "${RED}✗${NC} $file (MANQUANT)"
    fi
done

echo ""
echo "═══════════════════════════════════════════════════════════"
echo -e "RÉSULTAT: ${GREEN}$count/${#files[@]} fichiers présents${NC}"
echo "═══════════════════════════════════════════════════════════"
echo ""

# Vérifier la structure des répertoires
echo "📁 VÉRIFICATION DES RÉPERTOIRES..."
echo ""

dirs=(
    "config"
    "includes"
    "admin"
    "enseignant"
    "eleve"
    "parent"
    "assets"
    "assets/css"
    "assets/js"
    "uploads"
)

for dir in "${dirs[@]}"; do
    if [ -d "$dir" ]; then
        echo -e "${GREEN}✓${NC} $dir/"
    else
        echo -e "${RED}✗${NC} $dir/ (MANQUANT)"
    fi
done

echo ""
echo "═══════════════════════════════════════════════════════════"
echo "🎉 VÉRIFICATION COMPLÈTE!"
echo "═══════════════════════════════════════════════════════════"
echo ""
echo "Prochaines étapes:"
echo "1. Importer la base de données: mysql -u root -p suivi_scolaire < suivi_scolaire.sql"
echo "2. Accéder à: http://localhost/PROJET/SUIVI_SCOLAIRE/"
echo "3. Se connecter avec: admin@suivi.local / Test123!"
echo ""
echo "📖 Documentation:"
echo "  - README.md: Vue d'ensemble du projet"
echo "  - INSTALLATION.md: Guide d'installation détaillé"
echo "  - CONFIG.md: Configuration et paramètres"
echo "  - CHANGES.log: Historique des changements"
echo "  - FINAL_REPORT.md: Rapport de finalisation"
echo ""
