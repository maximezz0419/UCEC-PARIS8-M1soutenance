<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

require '../config.php'; // 连接数据库

// 查询 contact_submissions 未读数量
$stmt = $pdo->query("SELECT COUNT(*) as unread FROM contact_submissions WHERE is_read=0");
$unread = $stmt->fetch()['unread'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>Tableau de bord - Administration</title>
<link rel="stylesheet" href="admin.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="container">

    <!-- 左侧菜单 -->
    <aside class="sidebar">
        <h2 style="text-align:center; color:#b5895a; margin-bottom:30px;">Admin Panel</h2>
        <a href="dashboard.php" class="active"><i class="fa fa-home"></i> Tableau de bord</a>
        <a href="evenement.php"><i class="fa fa-calendar-alt"></i> Evénements</a>
        <a href="inscriptions.php"><i class="fa fa-clipboard-list"></i> Inscriptions</a>
        <a href="etudiants.php"><i class="fa fa-user-graduate"></i> Etudiants</a>
        <!-- 左侧菜单角标 -->
        <a href="contact-submissions.php">
            <i class="fa fa-envelope"></i> Mail reçu
            <?php if($unread > 0): ?>
                <span class="badge"><?= $unread ?></span>
            <?php endif; ?>
        </a>
        
        <a href="logout.php"><i class="fa fa-sign-out-alt"></i> Déconnexion</a>
    </aside>

    <!-- 主体内容 -->
    <main class="main">
        <header>
            <!-- 等价php echo htmlspecialchars($_SESSION['admin']); 防止XSS攻击 -->
            <h1>Bienvenue, <?= htmlspecialchars($_SESSION['admin']) ?></h1>
        </header>

        <!-- Section principale du tableau de bord -->
        <section style="margin-top:30px;">
            <h2>📊 Tableau de bord</h2>
            <p>Bienvenue sur le panneau d'administration. Utilisez le menu latéral pour gérer les événements, les inscriptions, les étudiants et consulter les mails reçus.</p>

            <div style="display:flex; gap:20px; flex-wrap:wrap; margin-top:30px;">
                <div class="card">
                    <i class="fa fa-calendar-alt fa-2x"></i>
                    <h3>Événements</h3>
                    <p>Gérez, ajoutez ou supprimez les événements.</p>
                    <a class="btn" href="evenement.php">Accéder</a>
                </div>

                <div class="card">
                    <i class="fa fa-clipboard-list fa-2x"></i>
                    <h3>Inscriptions</h3>
                    <p>Consultez les inscriptions à chaque événement.</p>
                    <a class="btn" href="inscriptions.php">Accéder</a>
                </div>

                <div class="card">
                    <i class="fa fa-user-graduate fa-2x"></i>
                    <h3>Étudiants</h3>
                    <p>Visualisez la liste complète des étudiants inscrits.</p>
                    <a class="btn" href="etudiants.php">Accéder</a>
                </div>

                <div class="card">
                    <i class="fa fa-envelope fa-2x"></i>
                    <h3>Mail reçu</h3>
                    <p>Messages non lus : <?= $unread ?></p>
                    <a class="btn" href="contact-submissions.php">Voir les messages</a>
                </div>
            </div>
        </section>
    </main>
</div>

</body>
</html>
