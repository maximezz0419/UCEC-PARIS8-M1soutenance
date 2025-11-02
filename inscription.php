<?php
require 'config.php';

$nom = trim($_POST['nom'] ?? '');
$prenom = trim($_POST['prenom'] ?? '');
$email = trim($_POST['email'] ?? '');
$telephone = trim($_POST['telephone'] ?? '');
$id_event = intval($_POST['id_event'] ?? 0);

if (!$id_event || !$nom || !$prenom || !$email) {
    echo "<p class='error'>Veuillez remplir tous les champs requis.</p>";
    exit;
}

// Vérifier si l'étudiant existe
$stmt = $pdo->prepare("SELECT id_etudiant FROM etudiant WHERE email = ?");
$stmt->execute([$email]);
$etudiant = $stmt->fetch();

if (!$etudiant) {
    $stmt = $pdo->prepare("INSERT INTO etudiant (nom, prenom, email, telephone) VALUES (?, ?, ?, ?)");
    $stmt->execute([$nom, $prenom, $email, $telephone]);
    $id_etudiant = $pdo->lastInsertId();
} else {
    $id_etudiant = $etudiant['id_etudiant'];
}

// Vérifier inscription au même événement
$stmt = $pdo->prepare("SELECT COUNT(*) FROM inscription WHERE id_etudiant = ? AND id_event = ?");
$stmt->execute([$id_etudiant, $id_event]);
if ($stmt->fetchColumn() > 0) {
    echo "<p class='error'>Vous êtes déjà inscrit à cet événement !</p>";
    exit;
}

// Insérer inscription
$stmt = $pdo->prepare("INSERT INTO inscription (id_etudiant, id_event) VALUES (?, ?)");
$stmt->execute([$id_etudiant, $id_event]);

echo "<p class='success'>Inscription réussie !</p>";
?>
