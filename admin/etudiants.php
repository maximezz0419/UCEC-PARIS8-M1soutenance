<?php
require '../config.php';
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des étudiants</title>
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<body>

<div class="container">

    <!-- 侧边栏 -->
    <aside class="sidebar">
        <h2 style="text-align:center; color:#b5895a; margin-bottom:30px;">Admin Panel</h2>
        <a href="dashboard.php"><i class="fa fa-home"></i> Tableau de bord</a>
        <a href="evenement.php"><i class="fa fa-calendar-alt"></i> Evénements</a>
        <a href="inscriptions.php"><i class="fa fa-clipboard-list"></i> Inscriptions</a>
        <a href="etudiants.php" class="active"><i class="fa fa-user-graduate"></i> Etudiants</a>
        <a href="logout.php"><i class="fa fa-sign-out-alt"></i> Déconnexion</a>
    </aside>

    <!-- 主体内容 -->
    <main class="main">
        <header>
            <h1>Liste des étudiants enregistrés</h1>
        </header>

        <!-- 搜索框 -->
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
                echo "<table>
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
                echo "<p style='text-align:center;'>Aucun étudiant trouvé.</p>";
            }

            // 🔹 学生报名详情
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
                    echo "<p>Cet étudiant n'est inscrit à aucun événement.</p>";
                }
            }

        } catch (PDOException $e) {
            echo "<p class='error'>Erreur serveur : " . $e->getMessage() . "</p>";
        }
        ?>

        <p class="back"><a href="dashboard.php">← Retour au tableau de bord</a></p>
    </main>

</div>
</body>
</html>
