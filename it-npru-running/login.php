<?php
session_start();
require_once 'config/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = 'กรุณากรอกอีเมลและรหัสผ่าน';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['role'] = $user['role'];
            header("Location: index.php");
            exit;
        } else {
            $error = 'อีเมลหรือรหัสผ่านไม่ถูกต้อง';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="th" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ - IT NPRU Running 2026</title>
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

    <header class="bg-white dark:bg-gray-800 shadow-md p-4 sticky top-0 z-50">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <a href="index.php" class="flex items-center gap-2 font-bold text-base sm:text-lg text-blue-600 dark:text-blue-400">
                <img src="assets/images/it-logo.png" alt="IT NPRU Logo" class="h-7 sm:h-8 w-auto" onerror="this.src='https://via.placeholder.com/32?text=IT'"> IT NPRU RUNNING
            </a>
            <button id="theme-toggle" class="p-2 rounded-lg bg-gray-100 dark:bg-gray-700 text-xs sm:text-sm">🌙 / ☀️</button>
        </div>
    </header>

    <main class="w-full max-w-md mx-auto px-4 py-8 flex-grow flex items-center">
        <div class="w-full bg-white dark:bg-gray-800 p-6 sm:p-8 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700">
            <h2 class="text-xl sm:text-2xl font-bold text-center text-blue-600 dark:text-blue-400 mb-6">เข้าสู่ระบบ</h2>

            <?php if ($error): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2.5 rounded-xl text-xs sm:text-sm mb-4"><?= $error ?></div>
            <?php endif; ?>

            <form action="login.php" method="POST" class="space-y-4 text-xs sm:text-sm">
                <div>
                    <label class="block font-medium mb-1">อีเมล</label>
                    <input type="email" name="email" required class="w-full px-3.5 py-2.5 rounded-lg border dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:border-blue-600">
                </div>
                <div>
                    <label class="block font-medium mb-1">รหัสผ่าน</label>
                    <input type="password" name="password" required class="w-full px-3.5 py-2.5 rounded-lg border dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:border-blue-600">
                </div>
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 rounded-xl transition shadow-md text-sm mt-2">
                    เข้าสู่ระบบ
                </button>
            </form>

            <p class="text-xs sm:text-sm text-center mt-5">ยังไม่มีบัญชี? <a href="register.php" class="text-blue-600 hover:underline font-semibold">สมัครสมาชิก</a></p>
        </div>
    </main>

    <footer class="text-center py-4 text-xs text-gray-500 dark:text-gray-400 border-t border-gray-200 dark:border-gray-700">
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