<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

require '../config.php';

// 查询 contact_submissions 未读数量
$stmt = $pdo->query("SELECT COUNT(*) as unread_count FROM contact_submissions WHERE is_read=0");
$unread_count = $stmt->fetch()['unread_count'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Gestion des étudiants</title>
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
    <header>
        <h1>Liste des étudiants enregistrés</h1>
    </header>

    <form method="get" class="search-form">
        <input type="text" name="search" placeholder="Rechercher par nom, prénom, email ou téléphone" 
               value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
        <button type="submit">🔍 Rechercher</button>
    </form>

    <?php
    try {
        $search = $_GET['search'] ?? '';
        if ($search) {
            $stmt = $pdo->prepare("SELECT * FROM etudiant 
                                   WHERE nom LIKE :search 
                                   OR prenom LIKE :search 
                                   OR email LIKE :search 
                                   OR telephone LIKE :search
                                   ORDER BY id_etudiant");
            $stmt->execute(['search' => "%$search%"]);
        } else {
            $stmt = $pdo->query("SELECT * FROM etudiant ORDER BY id_etudiant");
        }
        $etudiants = $stmt->fetchAll();

        if ($etudiants) {
            echo "<table class='table'>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th>Email</th>
                            <th>Téléphone</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>";
            foreach ($etudiants as $e) {
                echo "<tr>
                        <td>{$e['id_etudiant']}</td>
                        <td>{$e['nom']}</td>
                        <td>{$e['prenom']}</td>
                        <td>{$e['email']}</td>
                        <td>{$e['telephone']}</td>
                        <td><a class='btn-link' href='etudiants.php?details={$e['id_etudiant']}'>Voir les inscriptions</a></td>
                      </tr>";
            }
            echo "</tbody></table>";
        } else {
            echo "<p class='notice'>Aucun étudiant trouvé.</p>";
        }

        if (isset($_GET['details'])) {
            $id = (int)$_GET['details'];
            echo "<h3>Inscriptions de l'étudiant #$id</h3>";

            $stmt = $pdo->prepare("
                SELECT ev.titre, ev.date_debut, ev.lieu 
                FROM inscription i
                JOIN evenement ev ON i.id_event = ev.id_event
                WHERE i.id_etudiant = ?");
            $stmt->execute([$id]);
            $inscriptions = $stmt->fetchAll();

            if ($inscriptions) {
                echo "<ul class='inscriptions-list'>";
                foreach ($inscriptions as $insc) {
                    echo "<li><strong>{$insc['titre']}</strong> – {$insc['lieu']} ({$insc['date_debut']})</li>";
                }
                echo "</ul>";
            } else {
                echo "<p class='notice'>Cet étudiant n'est inscrit à aucun événement.</p>";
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
