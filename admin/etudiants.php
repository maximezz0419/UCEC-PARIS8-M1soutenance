<?php
require '../config.php';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des étudiants</title>
    <style>
        body {
            font-family: 'Segoe UI', Roboto, sans-serif;
            margin: 30px;
            background-color: #f9f9f9;
        }
        h2 {
            color: #2c3e50;
            text-align: center;
        }
        form {
            text-align: center;
            margin-bottom: 20px;
        }
        input[type="text"] {
            padding: 8px;
            width: 250px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        input[type="submit"], .btn {
            padding: 8px 15px;
            border-radius: 5px;
            border: none;
            background-color: #3498db;
            color: white;
            cursor: pointer;
            margin-left: 10px;
        }
        input[type="submit"]:hover, .btn:hover {
            background-color: #2980b9;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f2f2f2;
        }
        tr:hover {
            background-color: #f9f9f9;
        }
        .link {
            color: #2980b9;
            text-decoration: none;
        }
        .link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<h2>Liste des étudiants enregistrés</h2>

<form method="get">
    <input type="text" name="search" placeholder="Rechercher par nom, prénom ou email" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
    <input type="submit" value="Rechercher">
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
                               ORDER BY nom");
        $stmt->execute(['search' => "%$search%"]);
    } else {
        $stmt = $pdo->query("SELECT * FROM etudiant ORDER BY nom");
    }

    $etudiants = $stmt->fetchAll();

    if ($etudiants) {
        echo "<table>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Actions</th>
                </tr>";
        foreach ($etudiants as $e) {
            echo "<tr>
                    <td>{$e['id_etudiant']}</td>
                    <td>{$e['nom']}</td>
                    <td>{$e['prenom']}</td>
                    <td>{$e['email']}</td>
                    <td>{$e['telephone']}</td>
                    <td><a class='link' href='etudiants.php?details={$e['id_etudiant']}'>Voir les inscriptions</a></td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "<p style='text-align:center;'>Aucun étudiant trouvé.</p>";
    }

    // 🔹 如果点击了某个学生“Voir les inscriptions”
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
            echo "<ul>";
            foreach ($inscriptions as $insc) {
                echo "<li><strong>{$insc['titre']}</strong> – {$insc['lieu']} ({$insc['date_debut']})</li>";
            }
            echo "</ul>";
        } else {
            echo "<p>Cet étudiant n'est inscrit à aucun événement.</p>";
        }
    }

} catch (PDOException $e) {
    echo "<p>Erreur serveur : " . $e->getMessage() . "</p>";
}
?>

  <p style="margin-top:12px"><a href="dashboard.php">← Retour au tableau de bord</a></p>
</body>
</html>
