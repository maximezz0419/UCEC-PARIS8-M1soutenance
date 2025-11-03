<?php
session_start();
require '../config.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username && $password) {
        $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = ?");
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin'] = $admin['username'];
            header('Location: dashboard.php');
            exit;
        } else {
            $message = "Nom d’utilisateur ou mot de passe incorrect.";
        }
    } else {
        $message = "Veuillez remplir tous les champs.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>Admin Login</title>
<style>
/* 简单样式 */
body { font-family: Arial, sans-serif; background:#f7f9fc; display:flex; align-items:center; justify-content:center; height:100vh; margin:0;}
.container { background:#fff; padding:24px; border-radius:8px; box-shadow:0 6px 18px rgba(0,0,0,0.08); width:320px; }
h2 { text-align:center; color:#007bff; margin:0 0 12px;}
input { width:100%; padding:10px; margin:8px 0; border:1px solid #ccc; border-radius:4px;}
button { width:100%; padding:10px; background:#007bff; color:#fff; border:none; border-radius:6px; cursor:pointer;}
.message { color:#b00020; text-align:center; margin-bottom:8px; }
</style>
</head>
<body>
<div class="container">
  <h2>Connexion Admin</h2>
  <?php if ($message): ?><p class="message"><?=htmlspecialchars($message)?></p><?php endif; ?>
  <form method="POST">
    <input name="username" placeholder="Nom d'utilisateur" required>
    <input name="password" type="password" placeholder="Mot de passe" required>
    <button type="submit">Se connecter</button>
  </form>
</div>
</body>
</html>
