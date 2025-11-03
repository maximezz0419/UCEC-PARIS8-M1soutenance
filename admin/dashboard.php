<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>Admin Dashboard</title>
<style>
body{font-family:Arial;margin:20px;background:#f4f7fb}
h1{color:#007bff}
nav a{margin-right:12px;text-decoration:none;color:#333;font-weight:600}
</style>
</head>
<body>
<h1>Bienvenue, <?=htmlspecialchars($_SESSION['admin'])?></h1>
<nav>
  <a href="evenement.php">Gérer les événements</a>
  <a href="inscriptions.php">Voir les inscriptions</a>
  <a href="etudiants.php">Voir tous les étudiants</a>
  <a href="logout.php">Déconnexion</a>
</nav>

<section style="margin-top:20px;">
  <h2>Récap</h2>
  <p>Utilisez le menu pour gérer les événements et consulter les inscriptions.</p>
</section>
</body>
</html>
