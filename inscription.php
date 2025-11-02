<?php
require 'config.php';

// --- 样式定义 ---
echo "<style>
.success {
    background-color: #e6f9ed;
    color: #2e8b57;
    border-left: 5px solid #2e8b57;
    padding: 10px;
    border-radius: 6px;
    margin: 10px 0;
    font-family: 'Segoe UI', Roboto, sans-serif;
    font-weight: 500;
    text-align: center;
    font-size: 16px;
}
.error {
    background-color: #ffeaea;
    color: #c0392b;
    border-left: 5px solid #c0392b;
    padding: 10px;
    border-radius: 6px;
    margin: 10px 0;
    font-family: 'Segoe UI', Roboto, sans-serif;
    font-weight: 500;
    text-align: center;
    font-size: 16px;
}
</style>";

// 1️⃣ 获取表单数据，并去掉空格
$nom = trim($_POST['nom'] ?? '');
$prenom = trim($_POST['prenom'] ?? '');
$email = trim($_POST['email'] ?? '');
$telephone = trim($_POST['telephone'] ?? '');
$id_event = intval($_POST['id_event'] ?? 0);

// 2️⃣ 验证必填字段
if (!$id_event || !$nom || !$prenom || !$email) {
    echo "<p class='error'>Veuillez remplir tous les champs requis.</p>";
    exit;
}

try {
    // 3️⃣ 检查学生是否已存在
    $stmt = $pdo->prepare("SELECT id_etudiant FROM etudiant WHERE email = ?");
    $stmt->execute([$email]);
    $etudiant = $stmt->fetch();

    if (!$etudiant) {
        // 4️⃣ 学生不存在，插入 etudiant 表
        $stmt = $pdo->prepare("INSERT INTO etudiant (nom, prenom, email, telephone) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nom, $prenom, $email, $telephone]);
        $id_etudiant = $pdo->lastInsertId();
    } else {
        $id_etudiant = $etudiant['id_etudiant'];
    }

    // 5️⃣ 检查是否已报名同一活动
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM inscription WHERE id_etudiant = ? AND id_event = ?");
    $stmt->execute([$id_etudiant, $id_event]);
    if ($stmt->fetchColumn() > 0) {
        echo "<p class='error'>Vous êtes déjà inscrit à cet événement !</p>";
        exit;
    }

    // 6️⃣ 插入 inscription 表
    $stmt = $pdo->prepare("INSERT INTO inscription (id_etudiant, id_event) VALUES (?, ?)");
    $stmt->execute([$id_etudiant, $id_event]);

    // 7️⃣ 成功提示
    echo "<p class='success'>Inscription réussie !</p>";

} catch (PDOException $e) {
    // 8️⃣ 捕获错误
    echo "<p class='error'>Erreur serveur : " . $e->getMessage() . "</p>";
    exit;
}
?>
