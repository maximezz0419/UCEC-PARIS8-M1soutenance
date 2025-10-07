<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $organization = $_POST['organization'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $message = $_POST['message'] ?? '';
    $attachment = $_FILES['attachment'] ?? null;

    $mail = new PHPMailer(true);
    $mail->CharSet = 'UTF-8';      
    $mail->Encoding = 'base64';    

    try {
        // Gmail SMTP 配置
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'paris8.ucec@gmail.com'; // Gmail 邮箱
        $mail->Password   = 'plhg didi lwiq cxxo';   // Gmail 应用专用密码
        $mail->SMTPSecure = 'ssl';
        $mail->Port       = 465;

        // 发件人
        $mail->setFrom('paris8.ucec@gmail.com', '网站消息');

        // 收件人（固定为你自己）
        $mail->addAddress('paris8.ucec@gmail.com', '管理员');

        // 附件
        if ($attachment && $attachment['error'] == UPLOAD_ERR_OK) {
            $mail->addAttachment($attachment['tmp_name'], $attachment['name']);
        }

        // 邮件内容
        $mail->isHTML(true);
        $mail->Subject = $subject ?: '网站新消息';
        $mail->Body    = "
            <h3>您收到了一条新的站内消息：</h3>
            <p><b>姓名：</b> {$name}</p>
            <p><b>邮箱：</b> {$email}</p>
            <p><b>电话：</b> {$phone}</p>
            <p><b>组织：</b> {$organization}</p>
            <p><b>消息：</b><br>{$message}</p>
        ";
        $mail->AltBody = "姓名: {$name}\n邮箱: {$email}\n电话: {$phone}\n组织: {$organization}\n消息:\n{$message}";

        // 发送邮件
        $mail->send();
        echo "<script>alert('✅ 邮件已成功发送！'); window.location.href='index.html';</script>";
        exit;

    } catch (Exception $e) {
        echo "<script>alert('❌ 邮件发送失败: {$mail->ErrorInfo}'); window.location.href='index.html';</script>";
        exit;
    }
}
