<?php
session_start();
require_once 'config/db.php';

$search = isset($_GET['search']) ? trim($_GET['search']) : '';

$sql = "SELECT r.*, u.fullname 
        FROM race_results r 
        JOIN users u ON r.user_id = u.id";

if (!empty($search)) {
    $sql .= " WHERE r.bib_number LIKE :search OR u.fullname LIKE :search";
}
$sql .= " ORDER BY r.distance ASC, r.rank_position ASC";

$stmt = $pdo->prepare($sql);
if (!empty($search)) {
    $stmt->execute(['search' => "%$search%"]);
} else {
    $stmt->execute();
}
$results = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="th" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ผลการแข่งขัน - IT NPRU Running 2026</title>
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
            <div class="flex items-center gap-2 sm:gap-3">
                <button id="theme-toggle" class="p-2 rounded-lg bg-gray-100 dark:bg-gray-700 text-xs sm:text-sm">🌙 / ☀️</button>
                <button id="menu-btn" class="md:hidden p-2 text-gray-600 dark:text-gray-300">☰</button>
            </div>
            <nav class="hidden md:flex gap-6 font-semibold text-sm">
                <a href="index.php" class="hover:text-primary transition">หน้าหลัก</a>
                <a href="calendar.php" class="hover:text-primary transition">ปฏิทินการวิ่ง</a>
                <a href="buy_shirt.php" class="hover:text-primary transition">สั่งซื้อเสื้อเพิ่ม</a>
                <a href="results.php" class="text-primary">ผลการแข่งขัน</a>
            </nav>
        </div>
        <div id="mobile-menu" class="hidden md:hidden pt-3 pb-2 px-2 border-t border-gray-100 dark:border-gray-700 mt-3 space-y-2 text-sm font-medium">
            <a href="index.php" class="block py-2 px-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">หน้าหลัก</a>
            <a href="calendar.php" class="block py-2 px-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">ปฏิทินการวิ่ง</a>
            <a href="buy_shirt.php" class="block py-2 px-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">สั่งซื้อเสื้อเพิ่ม</a>
            <a href="results.php" class="block py-2 px-3 rounded-lg bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 font-semibold">ผลการแข่งขัน</a>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-4 py-6 sm:py-10 flex-grow w-full">
        <h1 class="text-2xl sm:text-3xl font-bold text-center mb-6 text-blue-600 dark:text-blue-400">🏆 ผลการแข่งขัน IT NPRU Running 2026</h1>

        <!-- Search Form Responsive -->
        <form action="results.php" method="GET" class="max-w-md mx-auto mb-6 flex flex-col sm:flex-row gap-2">
            <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="ค้นหาด้วย เลข BIB หรือ ชื่อ..." 
                   class="w-full px-3.5 py-2 rounded-lg border text-xs sm:text-sm dark:bg-gray-800 dark:border-gray-700 focus:outline-none focus:border-blue-600">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-5 py-2 rounded-lg text-xs sm:text-sm transition">ค้นหา</button>
        </form>

        <!-- Responsive Table Container with Horizontal Scrollbar -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-200 dark:border-gray-700 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[500px]">
                    <thead>
                        <tr class="bg-gray-50 dark:bg-gray-700/50 text-gray-700 dark:text-gray-300 text-xs sm:text-sm">
                            <th class="p-3 sm:p-4 border-b dark:border-gray-700">อันดับ</th>
                            <th class="p-3 sm:p-4 border-b dark:border-gray-700">BIB</th>
                            <th class="p-3 sm:p-4 border-b dark:border-gray-700">ชื่อ - นามสกุล</th>
                            <th class="p-3 sm:p-4 border-b dark:border-gray-700">ระยะทาง</th>
                            <th class="p-3 sm:p-4 border-b dark:border-gray-700">เวลา (HH:MM:SS)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700 text-xs sm:text-sm">
                        <?php if (count($results) > 0): ?>
                            <?php foreach ($results as $row): ?>
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition">
                                    <td class="p-3 sm:p-4 font-bold text-blue-600 dark:text-blue-400">#<?= htmlspecialchars($row['rank_position']) ?></td>
                                    <td class="p-3 sm:p-4 font-semibold"><?= htmlspecialchars($row['bib_number']) ?></td>
                                    <td class="p-3 sm:p-4"><?= htmlspecialchars($row['fullname']) ?></td>
                                    <td class="p-3 sm:p-4">
                                        <span class="bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 px-2 py-0.5 rounded-full text-[11px] font-semibold">
                                            <?= htmlspecialchars($row['distance']) ?>
                                        </span>
                                    </td>
                                    <td class="p-3 sm:p-4 font-mono font-bold"><?= htmlspecialchars($row['finish_time']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="p-6 text-center text-gray-500 dark:text-gray-400">ไม่พบข้อมูลผลการแข่งขัน</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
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