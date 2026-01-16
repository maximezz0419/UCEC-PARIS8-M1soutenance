<?php
session_start();

// 显示错误（调试用）
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 数据库环境自动切换
if ($_SERVER['SERVER_NAME'] === 'localhost') {
    // 本地 XAMPP
    $host = '127.0.0.1';
    $db   = 'bdd_inscription';
    $user = 'root';
    $pass = '';
    $baseUrl = '/UCEC-Paris8/index.html'; // 本地项目根路径
} else {
    // 学校服务器
    $host = 'localhost';
    $db   = 'p27_yongjie';
    $user = 'yongjie';
    $pass = 'ejfowikwutmeij0';
    $baseUrl = '/~yongjie/UCEC-Paris8/index.html'; // 服务器项目根路径
}

$charset = "utf8";
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // 错误模式
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // 默认获取模式
    PDO::ATTR_EMULATE_PREPARES   => false, // 关闭模拟预处理语句
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    die("数据库连接失败: " . $e->getMessage());
}

// 处理表单提交
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $organization = $_POST['organization'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $type = $_POST['type'] ?? '';
    $message = $_POST['message'] ?? '';
    $attachmentPath = null;
    $is_read = 0; // 未读

    // 处理附件
if (!empty($_FILES['attachment']['name'])) { // 有附件上传
    if ($_FILES['attachment']['error'] === 0) { // 上传无错误
        $uploadDir = 'uploads/'; // 附件上传目录
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true); // 创建目录（如果不存在）

        $filename = time() . '_' . basename($_FILES['attachment']['name']); // 防止重名
        $targetFile = $uploadDir . $filename; // 目标文件路径

        if (move_uploaded_file($_FILES['attachment']['tmp_name'], $targetFile)) { // 移动文件
            $attachmentPath = $targetFile; // 保存路径
        } else { 
            die("Erreur lors du déplacement du fichier."); // 移动失败
        }
    } else {
        die("Erreur d'upload : " . $_FILES['attachment']['error']); // 上传错误
    }
}


    // 插入数据库
    $stmt = $pdo->prepare("
    INSERT INTO contact_submissions 
    (name, email, organization, phone, type, message, attachment, is_read, created_at)
    VALUES (?, ?, ?, ?, ?, ?, ?, 0, NOW())
");

$stmt->execute([
    $name,
    $email,
    $organization,
    $phone,
    $type,
    $message,
    $attachmentPath
]);


    if ($_SERVER['SERVER_NAME'] === 'localhost') {
    // 本地 XAMPP
    $baseUrl = '/UCEC-Paris8/';
} else {
    // 学校服务器
    $baseUrl = '/~yongjie/UCEC-Paris8/';
}

// 处理表单提交
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 之前保存数据和附件的代码

    // 弹窗提示并返回官网
    echo "<script>
        alert('✅ 消息已成功发送，我们会尽快与您联系！');
        window.location.href = '{$baseUrl}';
    </script>";
    exit;
}
}

?>
