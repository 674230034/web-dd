<?php
session_start();
require_once 'config/db.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $shirt_size = $_POST['shirt_size'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($fullname) || empty($email) || empty($password) || empty($shirt_size)) {
        $error = 'กรุณากรอกข้อมูลและเลือกไซส์เสื้อให้ครบถ้วน';
    } elseif ($password !== $confirm_password) {
        $error = 'รหัสผ่านทั้งสองช่องไม่ตรงกัน';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'อีเมลนี้ถูกใช้งานแล้วในระบบ';
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (fullname, email, phone, shirt_size, password) VALUES (?, ?, ?, ?, ?)");
            if ($stmt->execute([$fullname, $email, $phone, $shirt_size, $hashed_password])) {
                $message = 'สมัครสมาชิกสำเร็จ! เสื้อที่ระลึกจะถูกจัดตามไซส์ที่คุณเลือก <a href="login.php" class="underline font-bold">เข้าสู่ระบบที่นี่</a>';
            } else {
                $error = 'เกิดข้อผิดพลาด บันทึกข้อมูลไม่สำเร็จ';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="th" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สมัครสมาชิก - IT NPRU Running 2026</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="css/style.css">
    <script>
        tailwind.config = { darkMode: 'class', theme: { extend: { colors: { primary: '#2563eb' }, fontFamily: { sans: ['Kanit', 'sans-serif'] } } } }
    </script>
</head>
<body class="bg-gray-100 text-gray-900 dark:bg-gray-900 dark:text-gray-100 min-h-screen flex flex-col justify-between transition-colors duration-300">

    <header class="bg-white dark:bg-gray-800 shadow-md p-4">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <a href="index.php" class="flex items-center gap-2 font-bold text-lg text-blue-600 dark:text-blue-400">
                <img src="assets/images/it-logo.png" alt="IT NPRU Logo" class="h-8 w-auto" onerror="this.src='https://via.placeholder.com/32?text=IT'"> IT NPRU RUNNING
            </a>
            <button id="theme-toggle" class="p-2 rounded bg-gray-200 dark:bg-gray-700 text-sm">🌙 / ☀️</button>
        </div>
    </header>

    <div class="max-w-md w-full mx-auto my-8 p-6 bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700">
        <h2 class="text-xl font-bold text-center mb-1 text-blue-600 dark:text-blue-400">ลงทะเบียนสมัครวิ่ง</h2>
        <p class="text-xs text-center text-gray-500 mb-6">รับเสื้อวิ่งที่ระลึกฟรี 1 ตัวต่อ 1 การสมัคร</p>

        <?php if ($error): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl text-xs mb-4"><?= $error ?></div>
        <?php endif; ?>

        <?php if ($message): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl text-xs mb-4"><?= $message ?></div>
        <?php endif; ?>

        <form action="register.php" method="POST" class="space-y-3.5 text-sm">
            <div>
                <label class="block font-medium mb-1">ชื่อ - นามสกุล</label>
                <input type="text" name="fullname" required class="w-full px-3.5 py-2 rounded-lg border dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:border-blue-600">
            </div>
            <div>
                <label class="block font-medium mb-1">อีเมล</label>
                <input type="email" name="email" required class="w-full px-3.5 py-2 rounded-lg border dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:border-blue-600">
            </div>
            <div>
                <label class="block font-medium mb-1">เบอร์โทรศัพท์</label>
                <input type="text" name="phone" class="w-full px-3.5 py-2 rounded-lg border dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:border-blue-600">
            </div>
            <div>
                <label class="block font-medium mb-1 text-blue-600 dark:text-blue-400">ไซส์เสื้อที่ระลึก (แถมฟรีพร้อมค่าสมัคร)</label>
                <select name="shirt_size" required class="w-full px-3.5 py-2 rounded-lg border dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:border-blue-600 font-semibold">
                    <option value="">-- เลือกไซส์เสื้อ --</option>
                    <option value="S">Size S (รอบอก 36")</option>
                    <option value="M">Size M (รอบอก 38")</option>
                    <option value="L">Size L (รอบอก 40")</option>
                    <option value="XL">Size XL (รอบอก 42")</option>
                    <option value="2XL">Size 2XL (รอบอก 44")</option>
                </select>
            </div>
            <div>
                <label class="block font-medium mb-1">รหัสผ่าน</label>
                <input type="password" name="password" required class="w-full px-3.5 py-2 rounded-lg border dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:border-blue-600">
            </div>
            <div>
                <label class="block font-medium mb-1">ยืนยันรหัสผ่าน</label>
                <input type="password" name="confirm_password" required class="w-full px-3.5 py-2 rounded-lg border dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:border-blue-600">
            </div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg transition shadow-md mt-2">
                ลงทะเบียนสมัครวิ่ง
            </button>
        </form>

        <p class="text-xs text-center mt-4">มีบัญชีอยู่แล้ว? <a href="login.php" class="text-blue-600 hover:underline font-semibold">เข้าสู่ระบบ</a></p>
    </div>

    <footer class="text-center py-4 text-xs text-gray-500 dark:text-gray-400">
        © 2026 IT NPRU Running. All rights reserved.
    </footer>

    <script>
        const themeToggleBtn = document.getElementById('theme-toggle');
        const html = document.documentElement;
        if (localStorage.getItem('theme') === 'dark') html.classList.add('dark');
        themeToggleBtn.addEventListener('click', () => {
            html.classList.toggle('dark');
            localStorage.setItem('theme', html.classList.contains('dark') ? 'dark' : 'light');
        });
    </script>
</body>
</html>