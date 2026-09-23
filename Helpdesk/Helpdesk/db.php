<?php
require_once 'phpmailer/Exception.php';
require_once 'phpmailer/PHPMailer.php';
require_once 'phpmailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$host = 'sql210.infinityfree.com';       // ต้องเป็น localhost สำหรับรันบนเครื่องตัวเอง
$username = 'if0_42961693';        // ค่าเริ่มต้นของ XAMPP
$password = 'cURSFCOhmTeWw';            // รหัสผ่านว่างไว้
$dbname = 'if0_42961693_helpdesk';      // ชื่อฐานข้อมูลที่คุณตั้งไว้ใน phpMyAdmin ของ XAMPP

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("เชื่อมต่อฐานข้อมูลไม่สำเร็จ: " . $e->getMessage());
}

// 📧 ฟังก์ชันส่งอีเมลจริงผ่าน Gmail SMTP (ส่งออกไปหาผู้รับจริงได้ 100%)
function sendRealEmail($to_email, $to_name, $subject, $html_body)
{
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;

        // 🛑 1. ใส่อีเมล Gmail ของคุณจริงๆ ตรงนี้
        $mail->Username   = 'yotwadee49824982@gmail.com';

        // 🛑 2. ใส่รหัส App Password 16 หลักที่ได้จาก Google (พิมพ์ติดกัน ห้ามมีช่องว่าง)
        $mail->Password   = 'vywaynqelhdbbfsg';

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';

        // กำหนดผู้ส่งและผู้รับ
        $mail->setFrom('yotwadee49824982@gmail.com', 'IT Helpdesk System');
        $mail->addAddress($to_email, $to_name);

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $html_body;

        $mail->send();
        return true;
    } catch (Exception $e) {
        // หากติดปัญหา จะแสดงข้อความแจ้งเตือนทันที
        echo "<script>alert('Mailer Error: {$mail->ErrorInfo}');</script>";
        return false;
    }
}
