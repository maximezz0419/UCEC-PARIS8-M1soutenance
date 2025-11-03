<?php
// 警告：执行一次即可，执行完建议删除此文件以保障安全
require '../config.php';

$username = 'admin';      // 你想要的管理员用户名
$password_plain = 'Admin123!'; // 你想要的初始密码（执行后可改）

$hash = password_hash($password_plain, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("INSERT INTO admin (username, password) VALUES (?, ?)");
try {
    $stmt->execute([$username, $hash]);
    echo "Admin created: $username (password: $password_plain) — 删除此文件后更安全。";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
