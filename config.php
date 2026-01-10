<?php
$charset = 'utf8mb4';

if ($_SERVER['SERVER_NAME'] === 'localhost') {
    // Configuration pour le serveur local (XAMPP)
    $host = '127.0.0.1';
    $db   = 'bdd_inscription';
    $user = 'root';
    $pass = '';
} else {
    // Configuration pour le serveur distant (Université Paris 8)
    $host = 'localhost';
    $db   = 'p27_yongjie';
    $user = 'yongjie';
    $pass = 'ejfowikwutmeij0';
}

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";  // Construction du DSN (Data Source Name) pour PDO

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,  // Gestion des erreurs : exceptions
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,  // Mode de récupération par défaut : tableau associatif
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);  // Création de l'objet PDO pour la connexion à la base de données
} catch (PDOException $e) {
    die("<p class='error'>Erreur de connexion: " . htmlspecialchars($e->getMessage()) . "</p>");  // En cas d'erreur de connexion, affichage du message d'erreur sécurisé
}
?>
