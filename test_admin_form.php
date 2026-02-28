<?php
/**
 * TEST - Formulaire Admin
 * Valide le formulaire de création d'utilisateurs
 */

require_once 'config/connexion.php';
require_once 'includes/authentification.php';
require_once 'includes/fonctions_users.php';

// Simuler une création d'utilisateur
echo "═══════════════════════════════════════════════════════\n";
echo "TEST - Création d'Utilisateur\n";
echo "═══════════════════════════════════════════════════════\n\n";

// Test données
$testData = [
    'nom' => 'Testman',
    'prenom' => 'Test',
    'email' => 'test' . time() . '@example.com',
    'password' => 'TestPass123',
    'role' => 'ENSEIGNANT'
];

echo "📝 Données de test:\n";
echo "  Nom: " . $testData['nom'] . "\n";
echo "  Prénom: " . $testData['prenom'] . "\n";
echo "  Email: " . $testData['email'] . "\n";
echo "  Rôle: " . $testData['role'] . "\n";
echo "  Mot de passe: " . str_repeat('*', strlen($testData['password'])) . "\n\n";

// Test validation
echo "🔍 Validation des champs...\n";
$valid = true;

if(empty($testData['nom'])) {
    echo "  ❌ Nom vide\n";
    $valid = false;
} else {
    echo "  ✓ Nom OK\n";
}

if(empty($testData['prenom'])) {
    echo "  ❌ Prénom vide\n";
    $valid = false;
} else {
    echo "  ✓ Prénom OK\n";
}

if(empty($testData['email'])) {
    echo "  ❌ Email vide\n";
    $valid = false;
} else {
    echo "  ✓ Email OK\n";
}

if(empty($testData['role'])) {
    echo "  ❌ Rôle vide\n";
    $valid = false;
} else {
    echo "  ✓ Rôle OK\n";
}

if(empty($testData['password'])) {
    echo "  ❌ Mot de passe vide\n";
    $valid = false;
} else {
    echo "  ✓ Mot de passe OK\n";
}

if(!$valid) {
    echo "\n❌ Validation ÉCHOUÉE\n";
    exit(1);
}

echo "\n✅ Tous les champs sont valides\n\n";

// Test création
echo "🚀 Tentative de création d'utilisateur...\n";

try {
    $result = createUser(
        $testData['nom'],
        $testData['prenom'],
        $testData['email'],
        $testData['password'],
        $testData['role']
    );
    
    if($result && isset($result['success'])) {
        if($result['success']) {
            echo "✅ Utilisateur créé avec succès!\n";
            echo "   ID: " . $result['id'] . "\n";
        } else {
            echo "❌ Erreur: " . ($result['message'] ?? 'Erreur inconnue') . "\n";
        }
    } else {
        echo "❌ Réponse invalide de createUser()\n";
        var_dump($result);
    }
} catch (Exception $e) {
    echo "❌ Exception: " . $e->getMessage() . "\n";
}

echo "\n═══════════════════════════════════════════════════════\n";
echo "FIN TEST\n";
echo "═══════════════════════════════════════════════════════\n";
?>
