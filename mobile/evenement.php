<?php
session_start();
if (!isset($_SESSION['admin'])) { header('Location: login.php'); exit; }
require '../config.php';

// 查询 contact_submissions 未读数量
$stmt = $pdo->query("SELECT COUNT(*) as unread_count FROM contact_submissions WHERE is_read=0");
$unread_count = $stmt->fetch()['unread_count'];

// 添加事件 ajout d’un événement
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

// 删除事件 suppression d’un événement
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $pdo->prepare("DELETE FROM evenement WHERE id_event = ?");
    $stmt->execute([$id]);
    header('Location: evenement.php?deleted=1');
    exit;
}

// 获取事件列表 récupération de la liste des événements
$stmt = $pdo->query("SELECT * FROM evenement ORDER BY date_debut DESC");
$events = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>Gérer les événements</title>
<link rel="stylesheet" href="mobile.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

<div class="container">

    <aside class="sidebar">
    <h2 style="text-align:center; color:#b5895a; margin-bottom:30px;">Admin Panel</h2>
    <a href="dashboard.php">Retour</a>
    </aside>

    <!-- 主体内容 -->
    <main class="main">
        <h1>Gérer les événements</h1>

        <?php if(isset($_GET['added'])): ?>
            <p class="notice">Événement ajouté avec succès !</p>
        <?php endif; ?>
        <?php if(isset($_GET['deleted'])): ?>
            <p class="notice">Événement supprimé.</p>
        <?php endif; ?>

        <!-- 添加活动表单 -->
        <h3>Ajouter un événement</h3>
        <div class="form-card">
            <form method="POST" class="form-event">
                <input type="hidden" name="action" value="add">

                <label>
                    Titre
                    <input name="titre" placeholder="Titre" required>
                </label>

                <label>
                    Description
                    <textarea name="description" placeholder="Description"></textarea>
                </label>

                <label>
                    Date début
                    <input name="date_debut" type="datetime-local" placeholder="Date début">
                </label>

                <label>
                    Date fin
                    <input name="date_fin" type="datetime-local" placeholder="Date fin">
                </label>

                <label>
                    Lieu
                    <input name="lieu" placeholder="Lieu">
                </label>

                <label>
                    Capacité
                    <input name="capacite" type="number" placeholder="Capacité">
                </label>

                <button type="submit">Ajouter</button>
            </form>
        </div>

        <!-- 活动列表 -->
        <h3 style="margin-top:20px">Liste des événements</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Titre</th>
                    <th>Date début</th>
                    <th>Lieu</th>
                    <th>Capacité</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach($events as $e): ?>
                <tr>
                    <td><?=htmlspecialchars($e['id_event'])?></td>
                    <td><?=htmlspecialchars($e['titre'])?></td>
                    <td><?=htmlspecialchars($e['date_debut'])?></td>
                    <td><?=htmlspecialchars($e['lieu'])?></td>
                    <td><?=htmlspecialchars($e['capacite'])?></td>
                    <td>
                        <a class="btn-link" href="?delete=<?=htmlspecialchars($e['id_event'])?>" onclick="return confirm('Supprimer cet événement ?')">Supprimer</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        <p class="back"><a href="dashboard.php">← Retour au tableau de bord</a></p>
    </main>

</div>

</body>
</html>
