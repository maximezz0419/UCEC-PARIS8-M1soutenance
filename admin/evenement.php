<?php
session_start();
if (!isset($_SESSION['admin'])) { header('Location: login.php'); exit; }
require '../config.php';

// 处理添加
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action']=='add') {
    $titre = trim($_POST['titre'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $date_debut = trim($_POST['date_debut'] ?? null);
    $date_fin = trim($_POST['date_fin'] ?? null);
    $lieu = trim($_POST['lieu'] ?? '');
    $capacite = intval($_POST['capacite'] ?? 0);

    $stmt = $pdo->prepare("INSERT INTO evenement (titre, description, date_debut, date_fin, lieu, capacite) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$titre, $description, $date_debut ?: null, $date_fin ?: null, $lieu, $capacite ?: null]);
    header('Location: evenement.php?added=1');
    exit;
}

// 处理删除
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $pdo->prepare("DELETE FROM evenement WHERE id_event = ?");
    $stmt->execute([$id]);
    header('Location: evenement.php?deleted=1');
    exit;
}

// 读取活动列表
$stmt = $pdo->query("SELECT * FROM evenement ORDER BY date_debut DESC");
$events = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>Gérer les événements</title>
<style>
body{font-family:Arial;margin:20px;background:#f4f7fb}
.container{background:#fff;padding:20px;border-radius:8px;box-shadow:0 6px 16px rgba(0,0,0,0.06)}
form input, form textarea, form select { width:100%; padding:8px; margin:6px 0; border-radius:4px; border:1px solid #ccc; }
button{padding:8px 12px;background:#007bff;color:#fff;border:none;border-radius:6px;cursor:pointer}
.table{width:100%;border-collapse:collapse;margin-top:16px}
.table th,.table td{padding:8px;border:1px solid #eee;text-align:left}
.actions a{margin-right:8px;color:#007bff;text-decoration:none}
.notice{color:green}
</style>
</head>
<body>
<div class="container">
  <h2>Gérer les événements</h2>
  <?php if(isset($_GET['added'])): ?><p class="notice">Événement ajouté.</p><?php endif; ?>
  <?php if(isset($_GET['deleted'])): ?><p class="notice">Événement supprimé.</p><?php endif; ?>

  <h3>Ajouter un événement</h3>
  <form method="POST">
    <input type="hidden" name="action" value="add">
    <input name="titre" placeholder="Titre" required>
    <textarea name="description" placeholder="Description"></textarea>
    <input name="date_debut" type="datetime-local" placeholder="Date début">
    <input name="date_fin" type="datetime-local" placeholder="Date fin">
    <input name="lieu" placeholder="Lieu">
    <input name="capacite" type="number" placeholder="Capacité">
    <button type="submit">Ajouter</button>
  </form>

  <h3 style="margin-top:20px">Liste des événements</h3>
  <table class="table">
    <thead><tr><th>ID</th><th>Titre</th><th>Date début</th><th>Lieu</th><th>Capacité</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach($events as $e): ?>
      <tr>
        <td><?=htmlspecialchars($e['id_event'])?></td>
        <td><?=htmlspecialchars($e['titre'])?></td>
        <td><?=htmlspecialchars($e['date_debut'])?></td>
        <td><?=htmlspecialchars($e['lieu'])?></td>
        <td><?=htmlspecialchars($e['capacite'])?></td>
        <td class="actions">
          <!-- TODO: 编辑功能可以后续添加 -->
          <a href="?delete=<?=htmlspecialchars($e['id_event'])?>" onclick="return confirm('Supprimer cet événement ?')">Supprimer</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <p style="margin-top:12px"><a href="dashboard.php">← Retour au tableau de bord</a></p>
</div>
</body>
</html>
