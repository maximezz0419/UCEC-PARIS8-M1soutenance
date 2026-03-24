<?php
session_start();
if (!isset($_SESSION['admin'])) { header('Location: login.php'); exit; }
require '../config.php';

// 查询 contact_submissions 未读数量
$stmt = $pdo->query("SELECT COUNT(*) as unread FROM contact_submissions WHERE is_read=0");
$unread = $stmt->fetch()['unread'];

$id_event = isset($_GET['event']) ? (int)$_GET['event'] : 0;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>Inscriptions</title>
<link rel="stylesheet" href="admin.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="container">

    <!-- 侧边栏导航 -->
    <!-- Barre latérale de navigation -->
    <aside class="sidebar">
        <h2 style="text-align:center; color:#b5895a; margin-bottom:30px;">Admin Panel</h2>
        <a href="dashboard.php"><i class="fa fa-home"></i> Tableau de bord</a>
        <a href="evenement.php"><i class="fa fa-calendar-alt"></i> Evénements</a>
        <a href="inscriptions.php" class="active"><i class="fa fa-clipboard-list"></i> Inscriptions</a>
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
        <h1>Inscriptions</h1>

        <?php
        try {
            if (!$id_event) {
                // 未选择活动，显示活动卡片列表 un événement n’est pas sélectionné, afficher la liste des cartes d’événements
                $stmt = $pdo->query("SELECT id_event, titre, date_debut, lieu, capacite FROM evenement ORDER BY date_debut DESC");
                $events = $stmt->fetchAll(); // 获取所有的活动

                if ($events) {
                    echo "<div class='eventcards'>";
                    foreach ($events as $e) { //z找寻每一个活动
                        echo "<div class='eventcard' onclick=\"location.href='?event={$e['id_event']}'\">
                                <h3>" . htmlspecialchars($e['titre']) . "</h3>
                                <p><i class='fa fa-calendar-alt'></i> " . htmlspecialchars($e['date_debut']) . "</p>
                                <p><i class='fa fa-map-marker-alt'></i> " . htmlspecialchars($e['lieu']) . "</p>
                                <p><i class='fa fa-users'></i> Capacité: " . htmlspecialchars($e['capacite']) . "</p>
                              </div>";
                    }
                    echo "</div>";
                } else {
                    echo "<p class='notice'>Aucun événement trouvé.</p>";
                }
            } else {
                // 已选择活动，显示该活动报名学生 la liste des étudiants inscrits pour cet événement
                $stmt = $pdo->prepare("
                    SELECT i.id_inscription, i.date_inscription, i.statut, i.nombre_places, 
                           et.nom, et.prenom, et.email
                    FROM inscription i
                    JOIN etudiant et ON i.id_etudiant = et.id_etudiant
                    WHERE i.id_event = ?
                    ORDER BY i.date_inscription DESC
                ");
                $stmt->execute([$id_event]);
                $inscriptions = $stmt->fetchAll();

                // 获取活动标题 récupérer le titre de l’événement
                $stmt = $pdo->prepare("SELECT titre FROM evenement WHERE id_event = ?");
                $stmt->execute([$id_event]);
                $event = $stmt->fetch();

                echo "<h2>Inscriptions pour : " . htmlspecialchars($event['titre']) . "</h2>";

                if ($inscriptions) {
                    echo "<table class='table'>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nom</th>
                                    <th>Email</th>
                                    <th>Date d’inscription</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>";
                    foreach ($inscriptions as $r) { // 找寻每一个报名学生
                        echo "<tr>
                                <td>" . htmlspecialchars($r['id_inscription']) . "</td>
                                <td>" . htmlspecialchars($r['prenom'] . ' ' . $r['nom']) . "</td>
                                <td>" . htmlspecialchars($r['email']) . "</td>
                                <td>" . htmlspecialchars($r['date_inscription']) . "</td>
                                <td>" . htmlspecialchars($r['statut'] ?: 'Confirmé') . "</td>
                              </tr>";
                    }
                    echo "</tbody></table>";
                } else {
                    echo "<p class='notice'>Aucun étudiant inscrit pour cet événement.</p>";
                }

                echo "<p class='back'><a href='inscriptions.php'>← Retour à la liste des événements</a></p>";
            }
        } catch (PDOException $e) { // 抓错误数据，catch les erreurs
            echo "<p class='notice'>Erreur serveur : " . htmlspecialchars($e->getMessage()) . "</p>";
        }
        ?>
    </main>
</div>
</body>
</html>
