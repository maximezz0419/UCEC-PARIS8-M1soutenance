<?php
session_start();
if (!isset($_SESSION['admin'])) { header('Location: login.php'); exit; }
require '../config.php';

$stmt = $pdo->query("SELECT COUNT(*) as unread_count FROM contact_submissions WHERE is_read=0");
$unread_count = $stmt->fetch()['unread_count'];

$id_event = isset($_GET['event']) ? (int)$_GET['event'] : 0;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>Inscriptions</title>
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
    <h1>Inscriptions</h1>

    <?php
    try {
        if (!$id_event) {
            $stmt = $pdo->query("SELECT id_event, titre, date_debut, lieu, capacite FROM evenement ORDER BY date_debut DESC");
            $events = $stmt->fetchAll();

            if ($events) {
                echo "<div class='event-cards'>";
                foreach ($events as $e) {
                    echo "<div class='event-card' onclick=\"location.href='?event={$e['id_event']}'\">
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
                foreach ($inscriptions as $r) {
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

            echo "<p class='back'><a href='dashboard.php'>← Retour au menu principal</a></p>";
        }
    } catch (PDOException $e) {
        echo "<p class='notice'>Erreur serveur : " . htmlspecialchars($e->getMessage()) . "</p>";
    }
    ?>
</main>

</div>
</body>
</html>
