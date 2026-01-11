<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}
require '../config.php';

// 未读数量
$stmt = $pdo->query("SELECT COUNT(*) AS unread_count FROM contact_submissions WHERE is_read = 0");
$unread_count = $stmt->fetch()['unread_count'];

// 所有消息
$stmt = $pdo->query("SELECT * FROM contact_submissions ORDER BY created_at DESC");
$messages = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Mail reçu</title>
<link rel="stylesheet" href="admin.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<script>
function openMessage(id){
    window.location.href = "contact-view.php?id=" + id;
}
</script>
</head>

<body>
<div class="container">

<aside class="sidebar">
    <h2 style="text-align:center; color:#b5895a;">Admin Panel</h2>
    <a href="dashboard.php"><i class="fa fa-home"></i> Tableau de bord</a>
    <a href="evenement.php"><i class="fa fa-calendar-alt"></i> Evénements</a>
    <a href="inscriptions.php"><i class="fa fa-clipboard-list"></i> Inscriptions</a>
    <a href="etudiants.php"><i class="fa fa-user-graduate"></i> Etudiants</a>
    <a href="contact-submissions.php" class="active">
        <i class="fa fa-envelope"></i> Mail reçu
        <?php if($unread_count > 0): ?>
            <span class="badge"><?=$unread_count?></span>
        <?php endif; ?>
    </a>
    <a href="logout.php"><i class="fa fa-sign-out-alt"></i> Déconnexion</a>
</aside>

<main class="main">
<h1>📥 Boîte de réception</h1>

<table class="table">
<thead>
<tr>
    <th>Nom</th>
    <th>Type</th>
    <th>Date</th>
    <th></th>
</tr>
</thead>
<tbody>
<?php foreach($messages as $msg): ?>
<tr class="<?= $msg['is_read']==0 ? 'unread' : '' ?>" onclick="openMessage(<?= $msg['id'] ?>)">
    <td><?=htmlspecialchars($msg['name'])?></td>
    <td><?=htmlspecialchars($msg['type'])?></td>
    <td><?=htmlspecialchars($msg['created_at'])?></td>
    <td>
        <a class="delete-btn" href="contact-view.php?id=<?=$msg['id']?>&delete=1" 
           onclick="event.stopPropagation(); return confirm('Supprimer ce message ?')">
            <i class="fa fa-trash"></i>
        </a>
    </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</main>
</div>
</body>
</html>
