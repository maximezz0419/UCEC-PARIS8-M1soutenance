<?php
session_start();
if (!isset($_SESSION['admin'])) { header('Location: login.php'); exit; }
require '../config.php';

$stmt = $pdo->query("SELECT COUNT(*) AS unread_count FROM contact_submissions WHERE is_read = 0");
$unread_count = $stmt->fetch()['unread_count'];

$stmt = $pdo->query("SELECT * FROM contact_submissions ORDER BY created_at DESC");
$messages = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Mail reçu</title>
<link rel="stylesheet" href="mobile.css">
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
    <h2 style="text-align:center; color:#b5895a; margin-bottom:30px;">Admin Panel</h2>
    <a href="dashboard.php">Retour</a>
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
