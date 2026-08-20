<?php
session_start();
?>
<!DOCTYPE html>
<html lang="th" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ปฏิทินการแข่งขัน - IT NPRU Running 2026</title>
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
                <a href="calendar.php" class="text-primary">ปฏิทินการวิ่ง</a>
                <a href="buy_shirt.php" class="hover:text-primary transition">สั่งซื้อเสื้อเพิ่ม</a>
                <a href="results.php" class="hover:text-primary transition">ผลการแข่งขัน</a>
            </nav>
        </div>
        <div id="mobile-menu" class="hidden md:hidden pt-3 pb-2 px-2 border-t border-gray-100 dark:border-gray-700 mt-3 space-y-2 text-sm font-medium">
            <a href="index.php" class="block py-2 px-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">หน้าหลัก</a>
            <a href="calendar.php" class="block py-2 px-3 rounded-lg bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 font-semibold">ปฏิทินการวิ่ง</a>
            <a href="buy_shirt.php" class="block py-2 px-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">สั่งซื้อเสื้อเพิ่ม</a>
            <a href="results.php" class="block py-2 px-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">ผลการแข่งขัน</a>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-4 py-6 sm:py-10 flex-grow w-full">
        <h1 class="text-2xl sm:text-3xl font-bold text-center mb-6 sm:mb-8 text-blue-600 dark:text-blue-400">📅 กำหนดการ IT NPRU Running 2026</h1>

        <div class="space-y-4 sm:space-y-6">
            <div class="bg-white dark:bg-gray-800 p-5 sm:p-6 rounded-2xl shadow-md border-l-4 border-blue-600">
                <span class="text-xs font-semibold text-blue-600 bg-blue-100 dark:bg-blue-900/40 px-3 py-1 rounded-full">1 ก.ย. - 31 ต.ค. 2569</span>
                <h3 class="text-base sm:text-lg font-bold mt-2">เปิดรับสมัครออนไลน์</h3>
                <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400 mt-1">ลงทะเบียนและชำระเงินผ่านระบบเว็บไซต์</p>
            </div>

            <div class="bg-white dark:bg-gray-800 p-5 sm:p-6 rounded-2xl shadow-md border-l-4 border-indigo-500">
                <span class="text-xs font-semibold text-indigo-500 bg-indigo-100 dark:bg-indigo-900/40 px-3 py-1 rounded-full">14 พฤศจิกายน 2569</span>
                <h3 class="text-base sm:text-lg font-bold mt-2">รับเสื้อและ BIB (09.00 - 17.00 น.)</h3>
                <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400 mt-1">รับอุปกรณ์ ณ อาคารศูนย์เทคโนโลยีสารสนเทศ มรภ.นครปฐม</p>
            </div>

            <div class="bg-white dark:bg-gray-800 p-5 sm:p-6 rounded-2xl shadow-md border-l-4 border-cyan-500">
                <span class="text-xs font-semibold text-cyan-500 bg-cyan-100 dark:bg-cyan-900/40 px-3 py-1 rounded-full">15 พฤศจิกายน 2569</span>
                <h3 class="text-base sm:text-lg font-bold mt-2">วันแข่งขันวิ่งรอบมหาวิทยาลัย</h3>
                <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400 mt-1">05.00 น. ปล่อยตัวนักวิ่ง 10.5 KM | 05.30 น. ปล่อยตัวนักวิ่ง 5 KM</p>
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