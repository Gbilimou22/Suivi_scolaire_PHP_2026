<?php
$basePath = dirname(dirname(__FILE__));
require_once $basePath . '/config/connexion.php';
require_once $basePath . '/includes/authentification.php';
require_once $basePath . '/includes/fonctions_users.php';

echo "=== TEST CRÉATION UTILISATEUR ===\n\n";

// Données de test
$testData = [
    'nom' => 'TestUser' . time(),
    'prenom' => 'Test',
    'email' => 'test' . time() . '@example.com',
    'password' => 'TestPass123',
    'role' => 'ENSEIGNANT'
];

echo "Données de test:\n";
echo "  Nom: " . $testData['nom'] . "\n";
echo "  Prénom: " . $testData['prenom'] . "\n";
echo "  Email: " . $testData['email'] . "\n";
echo "  Rôle: " . $testData['role'] . "\n";
echo "  Password: " . $testData['password'] . "\n\n";

// Validation des champs
echo "=== VALIDATION DES CHAMPS ===\n";
if (!validateEmail($testData['email'])) {
    echo "❌ Email invalide\n";
    exit;
} else {
    echo "✅ Email valide\n";
}

if (!validatePassword($testData['password'])) {
    echo "❌ Mot de passe invalide\n";
    exit;
} else {
    echo "✅ Mot de passe valide\n";
}

// Test de création
echo "\n=== CRÉATION UTILISATEUR ===\n";
$result = createUser(
    $testData['nom'],
    $testData['prenom'],
    $testData['email'],
    $testData['password'],
    $testData['role']
);

if ($result['success']) {
    echo "✅ Utilisateur créé avec succès!\n";
    echo "ID: " . $result['id'] . "\n";
    
    // Vérifier que l'utilisateur existe dans la base
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$testData['email']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user) {
        echo "\n=== VÉRIFICATION EN BASE DE DONNÉES ===\n";
        echo "✅ Utilisateur trouvé en base\n";
        echo "  ID: " . (isset($user['id_user']) ? $user['id_user'] : $user['id']) . "\n";
        echo "  Nom: " . $user['nom'] . "\n";
        echo "  Prénom: " . $user['prenom'] . "\n";
        echo "  Email: " . $user['email'] . "\n";
        echo "  Rôle: " . $user['role'] . "\n";
    } else {
        echo "❌ Utilisateur non trouvé en base\n";
    }
} else {
    echo "❌ Erreur: " . $result['message'] . "\n";
}
?>
