<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$message = '';
$error = '';

// ดึงข้อมูลผู้ใช้ปัจจุบัน
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['slip_image'])) {
    $file = $_FILES['slip_image'];
    
    if ($file['error'] === UPLOAD_ERR_OK) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/webp'];
        
        if (in_array($file['type'], $allowed_types)) {
            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $new_filename = 'slip_' . $user_id . '_' . time() . '.' . $ext;
            $upload_dir = 'uploads/slips/';

            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            if (move_uploaded_file($file['tmp_name'], $upload_dir . $new_filename)) {
                $update_stmt = $pdo->prepare("UPDATE users SET slip_img = ?, payment_status = 'pending' WHERE id = ?");
                if ($update_stmt->execute([$new_filename, $user_id])) {
                    $message = 'อัปโหลดสลิปเรียบร้อยแล้ว! เจ้าหน้าที่จะทำการตรวจสอบข้อมูลภายใน 24 ชม.';
                    // ดึงข้อมูลใหม่หลังอัปเดต
                    $stmt->execute([$user_id]);
                    $user = $stmt->fetch();
                } else {
                    $error = 'เกิดข้อผิดพลาดในการบันทึกข้อมูล';
                }
            } else {
                $error = 'ไม่สามารถบันทึกไฟล์ภาพได้';
            }
        } else {
            $error = 'รองรับเฉพาะไฟล์ภาพ JPG, PNG และ WEBP เท่านั้น';
        }
    } else {
        $error = 'กรุณาเลือกไฟล์สลิปการโอนเงิน';
    }
}
?>
<!DOCTYPE html>
<html lang="th" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แจ้งชำระเงิน / แนบสลิป - IT NPRU Running 2026</title>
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

    <!-- Header / Nav -->
    <header class="bg-white dark:bg-gray-800 shadow-md p-4 sticky top-0 z-50">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <a href="index.php" class="flex items-center gap-2 font-bold text-base sm:text-lg text-blue-600 dark:text-blue-400">
                <img src="assets/images/it-logo.png" alt="IT NPRU Logo" class="h-7 sm:h-8 w-auto" onerror="this.src='https://via.placeholder.com/32?text=IT'"> IT NPRU RUNNING
            </a>
            <div class="flex items-center gap-2 sm:gap-3">
                <button id="theme-toggle" class="p-2 rounded-lg bg-gray-100 dark:bg-gray-700 text-xs sm:text-sm">🌙 / ☀️</button>
                <button id="menu-btn" class="md:hidden p-2 text-gray-600 dark:text-gray-300">☰</button>
            </div>
            <nav class="hidden md:flex gap-6 font-semibold text-sm">
                <a href="index.php" class="hover:text-primary transition">หน้าหลัก</a>
                <a href="calendar.php" class="hover:text-primary transition">ปฏิทินการวิ่ง</a>
                <a href="upload_slip.php" class="text-primary">แจ้งชำระเงิน</a>
                <a href="buy_shirt.php" class="hover:text-primary transition">สั่งซื้อเสื้อเพิ่ม</a>
                <a href="results.php" class="hover:text-primary transition">ผลการแข่งขัน</a>
            </nav>
        </div>
        <div id="mobile-menu" class="hidden md:hidden pt-3 pb-2 px-2 border-t border-gray-100 dark:border-gray-700 mt-3 space-y-2 text-sm font-medium">
            <a href="index.php" class="block py-2 px-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">หน้าหลัก</a>
            <a href="calendar.php" class="block py-2 px-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">ปฏิทินการวิ่ง</a>
            <a href="upload_slip.php" class="block py-2 px-3 rounded-lg bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 font-semibold">แจ้งชำระเงิน</a>
            <a href="buy_shirt.php" class="block py-2 px-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">สั่งซื้อเสื้อเพิ่ม</a>
            <a href="results.php" class="block py-2 px-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">ผลการแข่งขัน</a>
        </div>
    </header>

    <!-- Main Container -->
    <main class="max-w-xl mx-auto px-4 py-6 sm:py-10 flex-grow w-full">
        <div class="bg-white dark:bg-gray-800 p-5 sm:p-8 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700">
            <h1 class="text-xl sm:text-2xl font-bold text-center text-blue-600 dark:text-blue-400">📲 แจ้งชำระเงิน / อัปโหลดสลิป</h1>
            <p class="text-xs sm:text-sm text-center text-gray-500 dark:text-gray-400 mt-1 mb-6">ผู้สมัคร: <span class="font-semibold text-gray-800 dark:text-gray-200"><?= htmlspecialchars($user['fullname']) ?></span></p>

            <?php if ($error): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2.5 rounded-xl text-xs sm:text-sm mb-4"><?= $error ?></div>
            <?php endif; ?>

            <?php if ($message): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2.5 rounded-xl text-xs sm:text-sm mb-4"><?= $message ?></div>
            <?php endif; ?>

            <!-- Payment Status Badge -->
            <div class="mb-6 p-4 rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700/40 text-xs sm:text-sm flex items-center justify-between">
                <span class="font-medium">สถานะการชำระเงิน:</span>
                <?php if ($user['payment_status'] === 'verified'): ?>
                    <span class="bg-green-100 text-green-700 dark:bg-green-900/50 dark:text-green-300 font-bold px-3 py-1 rounded-full">ชำระเงินเรียบร้อยแล้ว ✅</span>
                <?php elseif ($user['payment_status'] === 'pending' && !empty($user['slip_img'])): ?>
                    <span class="bg-yellow-100 text-yellow-700 dark:bg-yellow-900/50 dark:text-yellow-300 font-bold px-3 py-1 rounded-full">รอตรวจสอบสลิป ⏳</span>
                <?php else: ?>
                    <span class="bg-red-100 text-red-700 dark:bg-red-900/50 dark:text-red-300 font-bold px-3 py-1 rounded-full">ยังไม่ได้ชำระเงิน ❌</span>
                <?php endif; ?>
            </div>

            <!-- Existing Slip Preview (If uploaded) -->
            <?php if (!empty($user['slip_img'])): ?>
                <div class="mb-6 text-center">
                    <p class="text-xs font-medium text-gray-600 dark:text-gray-400 mb-2">สลิปที่อัปโหลดไว้ล่าสุด:</p>
                    <img src="uploads/slips/<?= htmlspecialchars($user['slip_img']) ?>" alt="Uploaded Slip" class="max-h-64 mx-auto rounded-lg border border-gray-300 dark:border-gray-600 shadow-sm">
                </div>
            <?php endif; ?>

            <!-- Form Upload -->
            <form action="upload_slip.php" method="POST" enctype="multipart/form-data" class="space-y-4">
                <div>
                    <label class="block font-medium text-xs sm:text-sm mb-2">เลือกไฟล์สลิปโอนเงิน (JPG, PNG)</label>
                    <input type="file" name="slip_image" accept="image/*" required class="block w-full text-xs sm:text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 dark:file:bg-gray-700 dark:file:text-gray-200 cursor-pointer">
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 rounded-xl transition shadow-md text-xs sm:text-sm mt-2">
                    ยืนยันการส่งสลิปโอนเงิน
                </button>
            </form>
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

        const menuBtn = document.getElementById('menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        menuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    </script>
</body>
</html>