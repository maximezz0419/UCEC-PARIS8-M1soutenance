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

// 处理表单提交
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'] ?? '';
    $prenom = $_POST['prenom'] ?? '';
    $email = $_POST['email'] ?? '';
    $telephone = $_POST['telephone'] ?? '';
    $id_event = $_POST['id_event'] ?? '';

    if (!$nom || !$prenom || !$email || !$id_event) {
        echo "<p class='error'>Veuillez remplir tous les champs obligatoires.</p>";
        exit;
    }

    try {
        // 检查学生是否存在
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

        // 检查是否已报名该活动
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM inscription WHERE id_etudiant = ? AND id_event = ?");
        $stmt->execute([$id_etudiant, $id_event]);
        if ($stmt->fetchColumn() > 0) {
            echo "<p class='error'>Vous êtes déjà inscrit à cet événement !</p>";
            exit;
        }

        // 检查活动容量
        $stmt = $pdo->prepare("SELECT capacite FROM evenement WHERE id_event = ?");
        $stmt->execute([$id_event]);
        $capacite = $stmt->fetchColumn();

        $stmt = $pdo->prepare("SELECT COUNT(*) FROM inscription WHERE id_event = ?");
        $stmt->execute([$id_event]);
        $nombre_inscrits = $stmt->fetchColumn();

        if ($nombre_inscrits >= $capacite) {
            echo "<p class='error'>Désolé, cet événement est complet.</p>";
            exit;
        }

        // 插入报名
        $stmt = $pdo->prepare("INSERT INTO inscription (id_etudiant, id_event) VALUES (?, ?)");
        $stmt->execute([$id_etudiant, $id_event]);

        echo "<p class='success'>Inscription réussie !</p>";

    } catch (PDOException $e) {
        echo "<p class='error'>Erreur serveur : " . $e->getMessage() . "</p>";
        exit;
    }
}
?>
