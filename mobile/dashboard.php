<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

require '../config.php';

// 未读消息数量
$stmt = $pdo->query("SELECT COUNT(*) as unread_count FROM contact_submissions WHERE is_read=0");
$unread_count = $stmt->fetch()['unread_count'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Tableau de bord - Administration</title>
<link rel="stylesheet" href="mobile.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="container">

    <main class="main">
        <header>
            <h1>Bienvenue, <?=htmlspecialchars($_SESSION['admin'])?></h1>
        </header>

        <section style="margin-top:20px;">
            <h2>📊 Panneau d'administration</h2>
            <p>Choisissez une catégorie pour gérer votre site :</p>

            <div class="dashboard-cards">
                <div class="dash-card" onclick="location.href='evenement.php'">
                    <i class="fa fa-calendar-alt fa-2x"></i>
                    <h3>Événements</h3>
                    <p>Gérez, ajoutez ou supprimez les événements.</p>
                </div>

                <div class="dash-card" onclick="location.href='inscriptions.php'">
                    <i class="fa fa-clipboard-list fa-2x"></i>
                    <h3>Inscriptions</h3>
                    <p>Consultez les inscriptions à chaque événement.</p>
                </div>

                <div class="dash-card" onclick="location.href='etudiants.php'">
                    <i class="fa fa-user-graduate fa-2x"></i>
                    <h3>Étudiants</h3>
                    <p>Visualisez la liste complète des étudiants inscrits.</p>
                </div>

                <div class="dash-card" onclick="location.href='contact-submissions.php'">
                    <i class="fa fa-envelope fa-2x"></i>
                    <h3>Mail reçu</h3>
                    <p>Messages non lus : <?= $unread_count ?></p>
                </div>
            </div>
        </section>
    </main>
</div>

</body>
</html>
