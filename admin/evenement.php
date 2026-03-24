<?php
session_start();
if (!isset($_SESSION['admin'])) { header('Location: login.php'); exit; }
require '../config.php';

// 查询 contact_submissions 未读数量
$stmt = $pdo->query("SELECT COUNT(*) as unread FROM contact_submissions WHERE is_read=0");
$unread = $stmt->fetch()['unread'];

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
<link rel="stylesheet" href="admin.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="container">

    <!-- 侧边栏 -->
    <!-- Barre latérale de navigation -->
    <aside class="sidebar">
        <h2 style="text-align:center; color:#b5895a; margin-bottom:30px;">Admin Panel</h2>
        <a href="dashboard.php"><i class="fa fa-home"></i> Tableau de bord</a>
        <a href="evenement.php" class="active"><i class="fa fa-calendar-alt"></i> Evénements</a>
        <a href="inscriptions.php"><i class="fa fa-clipboard-list"></i> Inscriptions</a>
        <a href="etudiants.php"><i class="fa fa-user-graduate"></i> Etudiants</a>
        <a href="contact-submissions.php">
            <i class="fa fa-envelope"></i> Mail reçu
            <?php if($unread>0): ?>
                <span class="badge"><?=$unread?></span>
            <?php endif; ?>
        </a>
        <a href="logout.php"><i class="fa fa-sign-out-alt"></i> Déconnexion</a>
    </aside>

    <!-- 主体内容 -->
    <!-- Contenu principal -->
    <main class="main">
        <h1>Gérer les événements</h1>

        <?php if(isset($_GET['added'])): ?>
            <p class="notice">Événement ajouté avec succès !</p>
        <?php endif; ?>
        <?php if(isset($_GET['deleted'])): ?>
            <p class="notice">Événement supprimé.</p>
        <?php endif; ?>

        <!-- 添加活动表单 -->
        <!-- Formulaire d’ajout d’un événement -->
        <h3>Ajouter un événement</h3>
        <form method="POST" class="form-event">
            <input type="hidden" name="action" value="add">
            <input name="titre" placeholder="Titre" required>
            <textarea name="description" placeholder="Description"></textarea>
            <input name="date_debut" type="datetime-local" placeholder="Date début">
            <input name="date_fin" type="datetime-local" placeholder="Date fin">
            <input name="lieu" placeholder="Lieu">
            <input name="capacite" type="number" placeholder="Capacité">
            <button type="submit">Ajouter</button>
        </form>

        <!-- 活动列表 -->
        <!-- Liste des événements -->
        <h3 style="margin-top:20px">Liste des événements</h3>
        <table class="table">
            <!-- 表头 -->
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
                    <!-- 等价php echo htmlspecialchars($e['xxxxxxx']); 防止XSS攻击 -->
                    <td><?=htmlspecialchars($e['id_event'])?></td>
                    <td><?=htmlspecialchars($e['titre'])?></td>
                    <td><?=htmlspecialchars($e['date_debut'])?></td>
                    <td><?=htmlspecialchars($e['lieu'])?></td>
                    <td><?=htmlspecialchars($e['capacite'])?></td>
                    <td>
                        <a class="buttonlink" href="?delete=<?=htmlspecialchars($e['id_event'])?>" onclick="return confirm('Supprimer cet événement ?')">Supprimer</a>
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
