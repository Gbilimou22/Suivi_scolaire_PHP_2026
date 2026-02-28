/**
 * Script principal - Suivi Scolaire
 */

// Validation des formulaires
document.addEventListener('DOMContentLoaded', function() {
    // Valider les formulaires
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!validateForm(this)) {
                e.preventDefault();
                return false;
            }
        });
    });
});

/**
 * Valider un formulaire
 */
function validateForm(form) {
    const inputs = form.querySelectorAll('input[required], textarea[required], select[required]');
    let isValid = true;
    let firstError = null;

    inputs.forEach(input => {
        // Vérifier si le champ est vide
        if (!input.value.trim()) {
            showError(input, 'Ce champ est requis');
            isValid = false;
            if (!firstError) firstError = input;
            return;
        }

        // Validation spécifique par type
        if (input.type === 'email') {
            if (!isValidEmail(input.value)) {
                showError(input, 'Email invalide');
                isValid = false;
                if (!firstError) firstError = input;
            }
        }

        if (input.type === 'password') {
            if (input.value.length < 8) {
                showError(input, 'Le mot de passe doit contenir au moins 8 caractères');
                isValid = false;
                if (!firstError) firstError = input;
            }
        }

        // Vérifier les confirmations de mot de passe
        if (input.id === 'password_confirm') {
            const password = form.querySelector('input#password');
            if (password && input.value !== password.value) {
                showError(input, 'Les mots de passe ne correspondent pas');
                isValid = false;
                if (!firstError) firstError = input;
            }
        }

        // Nettoyer les erreurs si valide
        if (isValidInput(input)) {
            clearError(input);
        }
    });

    // Focus sur le premier champ avec erreur
    if (firstError) {
        firstError.focus();
    }

    return isValid;
}

/**
 * Afficher une erreur
 */
function showError(input, message) {
    const container = input.parentElement;
    let errorMsg = container.querySelector('.error-message');
    
    if (!errorMsg) {
        errorMsg = document.createElement('div');
        errorMsg.className = 'error-message';
        container.appendChild(errorMsg);
    }
    
    errorMsg.textContent = message;
    input.classList.add('input-error');
    errorMsg.style.display = 'block';
}

/**
 * Effacer une erreur
 */
function clearError(input) {
    const container = input.parentElement;
    const errorMsg = container.querySelector('.error-message');
    
    if (errorMsg) {
        errorMsg.style.display = 'none';
    }
    
    input.classList.remove('input-error');
}

/**
 * Vérifier si un input est valide
 */
function isValidInput(input) {
    if (!input.value.trim()) return false;
    
    if (input.type === 'email') {
        return isValidEmail(input.value);
    }
    
    if (input.type === 'password') {
        return input.value.length >= 8;
    }
    
    return true;
}

/**
 * Valider un email
 */
function isValidEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

/**
 * Confirmer une action
 */
function confirmAction(message) {
    return confirm(message || 'Êtes-vous sûr de vouloir effectuer cette action?');
}

/**
 * Afficher un message d'alerte
 */
function showAlert(message, type = 'info') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type}`;
    alertDiv.textContent = message;
    
    const container = document.querySelector('.dashboard-container') || document.body;
    container.insertBefore(alertDiv, container.firstChild);
    
    // Auto-hide après 5 secondes
    setTimeout(() => {
        alertDiv.remove();
    }, 5000);
}

/**
 * Mettre à jour une ligne de tableau
 */
function updateTableRow(rowId, data) {
    const row = document.getElementById(rowId);
    if (!row) return false;
    
    for (const key in data) {
        const cell = row.querySelector(`[data-field="${key}"]`);
        if (cell) {
            cell.textContent = data[key];
        }
    }
    
    return true;
}

/**
 * Supprimer une ligne de tableau
 */
function deleteTableRow(rowId) {
    const row = document.getElementById(rowId);
    if (row) {
        row.remove();
        return true;
    }
    return false;
}

/**
 * Formater une date
 */
function formatDate(dateString) {
    const options = { year: 'numeric', month: '2-digit', day: '2-digit' };
    const date = new Date(dateString);
    return date.toLocaleDateString('fr-FR', options);
}

/**
 * Formater une note
 */
function formatGrade(grade) {
    if (!grade || grade === null) return '-';
    return parseFloat(grade).toFixed(2);
}

/**
 * Déterminer la couleur d'une moyenne
 */
function getGradeColor(grade) {
    if (!grade) return 'gray';
    grade = parseFloat(grade);
    
    if (grade >= 16) return 'green';
    if (grade >= 14) return 'blue';
    if (grade >= 12) return 'orange';
    if (grade >= 10) return 'red';
    return 'darkred';
}

/**
 * Ajouter styles CSS dynamiques pour les erreurs
 */
const style = document.createElement('style');
style.textContent = `
    .error-message {
        color: #721c24;
        font-size: 12px;
        margin-top: 5px;
        display: none;
    }
    
    .input-error {
        border-color: #dc3545 !important;
        background-color: #f8d7da !important;
    }
    
    .grade-green { color: #155724; font-weight: bold; }
    .grade-blue { color: #004085; font-weight: bold; }
    .grade-orange { color: #856404; font-weight: bold; }
    .grade-red { color: #721c24; font-weight: bold; }
    .grade-darkred { color: #470a0a; font-weight: bold; }
`;
document.head.appendChild(style);

// Export des fonctions pour utilisation globale
window.SuiviScolaire = {
    validateForm,
    showError,
    clearError,
    confirmAction,
    showAlert,
    updateTableRow,
    deleteTableRow,
    formatDate,
    formatGrade,
    getGradeColor
};
