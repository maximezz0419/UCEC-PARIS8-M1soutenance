<?php
$charset = 'utf8mb4';

if ($_SERVER['SERVER_NAME'] === 'localhost') {
    // 🏠 本地 (XAMPP)
    $host = '127.0.0.1';
    $db   = 'bdd_inscription';
    $user = 'root';
    $pass = '';
} else {
    // 🌐 服务器 (Université Paris 8)
    $host = 'localhost';
    $db   = 'p27_yongjie';
    $user = 'yongjie';
    $pass = 'ejfowikwutmeij0';
}

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die("<p class='error'>Erreur de connexion: " . htmlspecialchars($e->getMessage()) . "</p>");
}
?>
