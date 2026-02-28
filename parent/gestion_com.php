<?php
/* ========================================
   GESTION COMMUNICATIONS (PARENT)
   Consultation des messages et devoirs
   ======================================== */
require_once '../includes/authentification.php';
require_once '../includes/fonctions_com.php';
require_once '../includes/fonctions_users.php';
verifierAcces('PARENT');
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $destinataire_id = $_POST['destinataire_id'];
    $sujet = $_POST['sujet'];
    $message = $_POST['message'];
    $eleve_id = $_POST['eleve_id'] ?: null;
    envoyerMessage($_SESSION['user_id'], $destinataire_id, $eleve_id, $sujet, $message);
    header("Location: gestion_com.php");
    exit;
}
$users = array_filter(getUsers(), fn($u)=> $u['role']=='ENSEIGNANT');
$eleves = getElevesParent($_SESSION['user_id']);
$messages = getMessagesByUser($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messagerie Parent</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/style-override.css">
</head>
<body class="container">
    <div>
        <div>
            <div>
                <h1>📬 Messagerie</h1>
                <div>Espace Parent</div>
            </div>
        </div>
        
    </div>
    <h2>Envoyer un message</h2>
    <form method="POST">
    Destinataire:
    <select name="destinataire_id">
        <?php foreach($users as $u): ?>
        <option value="<?= $u['id'] ?>"><?= $u['nom'].' '.$u['prenom'] ?></option>
        <?php endforeach; ?>
    </select><br>
    Élève concerné (optionnel):
    <select name="eleve_id">
        <option value="">-- Aucun --</option>
        <?php foreach($eleves as $e): ?>
        <option value="<?= $e['id'] ?>"><?= $e['nom'].' '.$e['prenom'] ?></option>
        <?php endforeach; ?>
    </select><br>
    Sujet: <input type="text" name="sujet" required><br>
    Message: <textarea name="message" required></textarea><br>
    <button type="submit">Envoyer</button>
</form>
<h2>Messages reçus</h2>
<table border="1">
<tr><th>Expéditeur</th><th>Sujet</th><th>Message</th><th>Lu</th><th>Date</th></tr>
<?php foreach($messages as $m): ?>
<tr>
    <td><?= $m['expediteur_nom'].' '.$m['expediteur_prenom'] ?></td>
    <td><?= $m['sujet'] ?></td>
    <td><?= $m['message'] ?></td>
    <td><?= $m['lu'] ? 'Oui' : 'Non' ?></td>
    <td><?= $m['date_envoi'] ?></td>
</tr>
<?php endforeach; ?>
</table>