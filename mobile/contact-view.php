<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}
require '../config.php';

if (!isset($_GET['id'])) { header('Location: contact-submissions.php'); exit; }

$id = intval($_GET['id']);

$stmt = $pdo->prepare("UPDATE contact_submissions SET is_read = 1 WHERE id = ?");
$stmt->execute([$id]);

$stmt = $pdo->prepare("SELECT * FROM contact_submissions WHERE id = ?");
$stmt->execute([$id]);
$msg = $stmt->fetch();

if (!$msg) { echo "Message introuvable."; exit; }

if (isset($_POST['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM contact_submissions WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: contact-submissions.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Lecture du message</title>
<link rel="stylesheet" href="mobile.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="container">

<aside class="sidebar">
    <h2 style="text-align:center; color:#b5895a; margin-bottom:30px;">Admin Panel</h2>
    <a href="dashboard.php">Retour</a>
</aside>

<main class="main">
<h1>📧 Détail du message</h1>

<div class="mail-box">
    <p><strong>Nom :</strong> <?=htmlspecialchars($msg['name'])?></p>
    <p><strong>Email :</strong> 
        <a href="mailto:<?=htmlspecialchars($msg['email'])?>">
            <?=htmlspecialchars($msg['email'])?>
        </a>
    </p>
    <p><strong>Téléphone :</strong> <?=htmlspecialchars($msg['phone'])?></p>
    <p><strong>Organisation :</strong> <?=htmlspecialchars($msg['organization'])?></p>
    <p><strong>Type de demande :</strong> <?=htmlspecialchars($msg['type'])?></p>
    <p><strong>Date :</strong> <?=htmlspecialchars($msg['created_at'])?></p>

    <hr>

    <div class="mail-content"><?=nl2br(htmlspecialchars($msg['message']))?></div>

    <?php if(!empty($msg['attachment']) && file_exists('../'.$msg['attachment'])): ?>
        <p><strong>Pièce jointe :</strong> 
            <a href="../<?=htmlspecialchars($msg['attachment'])?>" download>
                <i class="fa fa-paperclip"></i> Télécharger le fichier
            </a>
        </p>
    <?php endif; ?>

    <form method="post" style="margin-top:20px;">
        <button name="delete" class="delete-btn">
            <i class="fa fa-trash"></i> Supprimer
        </button>
        <a href="dashboard.php" class="btn">← Retour au menu principal</a>
    </form>
</div>

</main>
</div>
</body>
</html>
