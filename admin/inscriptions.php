<?php
session_start();
if (!isset($_SESSION['admin'])) { header('Location: login.php'); exit; }
require '../config.php';

// 简单查询：关联学生和活动
$sql = "SELECT i.id_inscription, i.date_inscription, i.statut, i.nombre_places, 
               e.titre AS evenement_titre, et.nom, et.prenom, et.email
        FROM inscription i
        JOIN etudiant et ON i.id_etudiant = et.id_etudiant
        JOIN evenement e ON i.id_event = e.id_event
        ORDER BY i.date_inscription DESC";
$stmt = $pdo->query($sql);
$rows = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>Inscriptions</title>
<style>
body{font-family:Arial;margin:20px;background:#f4f7fb}
.table{width:100%;border-collapse:collapse}
.table th,.table td{padding:8px;border:1px solid #eee;text-align:left}
</style>
</head>
<body>
<h2>Liste des inscriptions</h2>
<table class="table">
  <thead><tr><th>ID</th><th>Événement</th><th>Nom</th><th>Email</th><th>Date</th><th>Statut</th></tr></thead>
  <tbody>
    <?php foreach($rows as $r): ?>
    <tr>
      <td><?=htmlspecialchars($r['id_inscription'])?></td>
      <td><?=htmlspecialchars($r['evenement_titre'])?></td>
      <td><?=htmlspecialchars($r['nom'].' '.$r['prenom'])?></td>
      <td><?=htmlspecialchars($r['email'])?></td>
      <td><?=htmlspecialchars($r['date_inscription'])?></td>
      <td><?=htmlspecialchars($r['statut'])?></td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<p><a href="dashboard.php">← Retour</a></p>
</body>
</html>
