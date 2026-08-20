<?php
session_start();
?>
<!DOCTYPE html>
<html lang="th" class="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IT NPRU Running 2026 - มินิมาราธอน มรภ.นครปฐม</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="css/style.css">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: { primary: '#2563eb' },
                    fontFamily: { sans: ['Kanit', 'sans-serif'] }
                }
            }
        }
    </script>
</head>

<body
    class="bg-gray-100 text-gray-900 dark:bg-gray-900 dark:text-gray-100 min-h-screen flex flex-col justify-between transition-colors duration-300">

    <!-- Responsive Header / Navbar -->
    <header class="sticky top-0 z-50 bg-white dark:bg-gray-800 shadow-md">
        <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
            <a href="index.php" class="flex items-center gap-2.5">
                <img src="assets/images/it-logo.png" alt="IT NPRU Logo" class="h-8 sm:h-9 w-auto"
                    onerror="this.src='https://via.placeholder.com/36?text=IT'">
                <span class="text-base sm:text-xl font-bold tracking-tight text-blue-600 dark:text-blue-400">IT NPRU
                    RUNNING</span>
            </a>

            <!-- Desktop Nav -->
            <nav class="hidden md:flex gap-6 font-semibold text-sm">
                <a href="index.php" class="text-primary">หน้าหลัก</a>
                <a href="calendar.php" class="hover:text-primary transition">ปฏิทินการวิ่ง</a>
                <a href="buy_shirt.php" class="hover:text-primary transition">สั่งซื้อเสื้อเพิ่ม</a>
                <a href="results.php" class="hover:text-primary transition">ผลการแข่งขัน</a>
            </nav>

            <div class="flex items-center gap-2 sm:gap-3">
                <button id="theme-toggle"
                    class="p-2 rounded-lg bg-gray-100 dark:bg-gray-700 text-xs sm:text-sm focus:outline-none">
                    🌙 / ☀️
                </button>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="logout.php"
                        class="bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition">ออกจากระบบ</a>
                <?php else: ?>
                    <a href="login.php"
                        class="text-xs sm:text-sm font-semibold hover:text-primary px-2 py-1">เข้าสู่ระบบ</a>
                    <a href="register.php"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg text-xs sm:text-sm font-semibold transition">สมัครวิ่ง</a>
                <?php endif; ?>

                <!-- Mobile Menu Button -->
                <button id="menu-btn" class="md:hidden p-2 text-gray-600 dark:text-gray-300 focus:outline-none">
                    ☰
                </button>
            </div>
        </div>

        <!-- Mobile Menu Dropdown -->
        <div id="mobile-menu"
            class="hidden md:hidden px-4 pt-2 pb-4 border-t border-gray-100 dark:border-gray-700 space-y-2 text-sm font-medium">
            <a href="index.php"
                class="block py-2 px-3 rounded-lg bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 font-semibold">หน้าหลัก</a>
            <a href="calendar.php"
                class="block py-2 px-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">ปฏิทินการวิ่ง</a>
            <a href="buy_shirt.php"
                class="block py-2 px-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">สั่งซื้อเสื้อเพิ่ม</a>
            <a href="results.php"
                class="block py-2 px-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">ผลการแข่งขัน</a>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-5xl mx-auto px-3 sm:px-4 py-6 sm:py-8 flex-grow w-full">
        <div
            class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl overflow-hidden border border-gray-200 dark:border-gray-700">

            <!-- Banner Image Responsive -->
            <div class="relative w-full h-56 sm:h-80 md:h-[400px] bg-gray-900">
                <img src="assets/images/banner-event.jpg" alt="IT NPRU Running 2026 Poster"
                    class="w-full h-full object-cover opacity-90"
                    onerror="this.src='https://images.unsplash.com/photo-1452626038306-9aae5e071dd3?w=1200'">
                <div
                    class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent flex flex-col justify-end p-4 sm:p-6 text-white">
                    <span
                        class="bg-blue-600 text-[10px] sm:text-xs font-semibold px-2.5 py-0.5 rounded-full w-fit mb-2">เปิดรับสมัครแล้ว</span>
                    <h1 class="text-2xl sm:text-4xl md:text-5xl font-extrabold tracking-tight">IT NPRU RUNNING 2026</h1>
                    <p class="text-xs sm:text-sm text-gray-300 mt-1">มินิมาราธอน มหาวิทยาลัยราชภัฏนครปฐม</p>
                </div>
            </div>

            <!-- Content Body -->
            <div class="p-4 sm:p-6 md:p-8 space-y-8">
                <div>
                    <h2
                        class="text-lg sm:text-xl md:text-2xl font-bold text-gray-800 dark:text-gray-100 tracking-tight mb-1">
                        วิ่งมินิมาราธอน สาขาวิชาเทคโนโลยีสารสนเทศ
                    </h2>
                    <p class="italic text-xs sm:text-sm text-gray-600 dark:text-gray-400 font-light">
                        “วิ่งเพื่อสุขภาพ เชื่อมความสัมพันธ์ สานพลังชาวไอที ราชภัฏนครปฐม”
                    </p>
                    <div
                        class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-4 text-xs sm:text-sm text-blue-600 dark:text-blue-400 font-medium mt-3">
                        <span>📅 วันแข่งขัน: 15 พฤศจิกายน 2569</span>
                        <span class="hidden sm:inline text-gray-300">|</span>
                        <span>📍 สถานที่: มหาวิทยาลัยราชภัฏนครปฐม</span>
                    </div>
                </div>

                <hr class="border-gray-200 dark:border-gray-700">

                <!-- Categories Grid -->
                <div>
                    <h3 class="text-sm sm:text-base font-semibold text-gray-700 dark:text-gray-200 mb-3">
                        ระยะทางและค่าสมัคร
                    </h3>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 sm:gap-4">
                        <div
                            class="p-4 rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-700/40 text-center">
                            <span
                                class="text-[11px] font-semibold text-cyan-600 dark:text-cyan-400 uppercase tracking-wider">Fun
                                Run</span>
                            <h4 class="text-lg sm:text-xl font-bold mt-0.5">5 KM</h4>
                            <p class="text-base sm:text-lg font-bold text-blue-600 dark:text-blue-400 mt-1">350 บาท</p>
                            <span
                                class="inline-block mt-2 text-[10px] sm:text-[11px] font-medium text-green-600 bg-green-50 dark:bg-green-900/30 dark:text-green-400 px-2 py-0.5 rounded-full">🎁
                                แถมเสื้อวิ่งฟรี 1 ตัว</span>
                        </div>
                        <div
                            class="p-4 rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-700/40 text-center">
                            <span
                                class="text-[11px] font-semibold text-blue-600 dark:text-blue-400 uppercase tracking-wider">Mini
                                Marathon</span>
                            <h4 class="text-lg sm:text-xl font-bold mt-0.5">10.5 KM</h4>
                            <p class="text-base sm:text-lg font-bold text-blue-600 dark:text-blue-400 mt-1">450 บาท</p>
                            <span
                                class="inline-block mt-2 text-[10px] sm:text-[11px] font-medium text-green-600 bg-green-50 dark:bg-green-900/30 dark:text-green-400 px-2 py-0.5 rounded-full">🎁
                                แถมเสื้อวิ่งฟรี 1 ตัว</span>
                        </div>
                        <div
                            class="p-4 rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-700/40 text-center">
                            <span
                                class="text-[11px] font-semibold text-indigo-600 dark:text-indigo-400 uppercase tracking-wider">VIP</span>
                            <h4 class="text-lg sm:text-xl font-bold mt-0.5">เลือกระยะได้</h4>
                            <p class="text-base sm:text-lg font-bold text-blue-600 dark:text-blue-400 mt-1">1,000 บาท
                            </p>
                            <span
                                class="inline-block mt-2 text-[10px] sm:text-[11px] font-medium text-green-600 bg-green-50 dark:bg-green-900/30 dark:text-green-400 px-2 py-0.5 rounded-full">🎁
                                แถมเสื้อ VIP + ของที่ระลึก</span>
                        </div>
                    </div>
                </div>

                <hr class="border-gray-200 dark:border-gray-700">

                <!-- 💳 Payment Methods & Contact Section -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <!-- Payment Info -->
                    <div
                        class="p-5 rounded-2xl border border-gray-200 dark:border-gray-700 bg-blue-50/30 dark:bg-gray-700/30 flex flex-col justify-between">
                        <div>
                            <h3
                                class="text-base font-bold text-blue-600 dark:text-blue-400 mb-3 flex items-center gap-2">
                                💳 ช่องทางการชำระเงิน
                            </h3>
                            <div class="space-y-2 text-xs sm:text-sm text-gray-700 dark:text-gray-300">
                                <p><span class="font-semibold">ธนาคาร:</span> กรุงไทย (KTB)</p>
                                <p><span class="font-semibold">ชื่อบัญชี:</span> วิ่งมินิมาราธอน IT NPRU</p>
                                <p><span class="font-semibold">เลขที่บัญชี:</span> <span
                                        class="font-mono bg-blue-100 dark:bg-blue-900/50 text-blue-700 dark:text-blue-300 px-2 py-0.5 rounded font-bold">123-4-56789-0</span>
                                </p>
                            </div>
                        </div>

                        <!-- PromptPay QR Placeholder -->
                        <div class="mt-4 pt-3 border-t border-gray-200 dark:border-gray-600 flex items-center gap-4">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=00020101021129370016A000000677010111011300661234567895802TH53037645405350.005502016304"
                                alt="PromptPay QR Code"
                                class="w-20 h-20 sm:w-24 sm:h-24 rounded-lg border border-gray-300 dark:border-gray-600 bg-white p-1">
                            <div>
                                <p class="text-xs font-semibold text-gray-800 dark:text-gray-200">สแกนจ่ายผ่าน พร้อมเพย์
                                </p>
                                <p class="text-[11px] text-gray-500 dark:text-gray-400 mt-0.5">
                                    แนบสลิปการโอนเงินในหน้าสมัครวิ่งเพื่อยืนยันสิทธิ์</p>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Info -->
                    <div
                        class="p-5 rounded-2xl border border-gray-200 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-700/30 flex flex-col justify-between">
                        <div>
                            <h3
                                class="text-base font-bold text-blue-600 dark:text-blue-400 mb-3 flex items-center gap-2">
                                📞 ช่องทางการติดต่อ
                            </h3>
                            <ul class="space-y-2.5 text-xs sm:text-sm text-gray-700 dark:text-gray-300">
                                <li class="flex items-start gap-2">
                                    <span>📍</span>
                                    <span>สาขาวิชาเทคโนโลยีสารสนเทศ คณะวิทยาศาสตร์และเทคโนโลยี
                                        มหาวิทยาลัยราชภัฏนครปฐม</span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <span>📞</span>
                                    <span>โทรศัพท์: 034-123-456 ต่อ 7890</span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <span>✉️</span>
                                    <span>อีเมล: <a href="mailto:it_running@npru.ac.th"
                                            class="text-blue-600 hover:underline">it_running@npru.ac.th</a></span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <span>📘</span>
                                    <span>Facebook: <a href="#" class="text-blue-600 hover:underline">IT NPRU Running
                                            Official</a></span>
                                </li>
                            </ul>
                        </div>
                        <p class="text-[11px] text-gray-400 mt-4">เวลาทำการ: จันทร์ - ศุกร์ (08.30 - 16.30 น.)</p>
                    </div>

                </div>
                <div
                    class="mt-4 pt-3 border-t border-gray-200 dark:border-gray-600 flex flex-col sm:flex-row items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=00020101021129370016A000000677010111011300661234567895802TH53037645405350.005502016304"
                            alt="PromptPay QR Code"
                            class="w-16 h-16 rounded-lg border border-gray-300 dark:border-gray-600 bg-white p-1">
                        <div>
                            <p class="text-xs font-semibold text-gray-800 dark:text-gray-200">สแกนจ่ายผ่าน พร้อมเพย์</p>
                            <p class="text-[11px] text-gray-500 dark:text-gray-400">โอนเงินแล้วแนบสลิปเพื่อยืนยัน</p>
                        </div>
                    </div>
                    <!-- ปุ่มกดไปอัปโหลดสลิป -->
                    <a href="upload_slip.php"
                        class="w-full sm:w-auto bg-green-600 hover:bg-green-700 text-white text-xs font-semibold px-4 py-2.5 rounded-lg text-center transition shadow">
                        📲 แจ้งอัปโหลดสลิป
                    </a>
                </div>

                <div class="pt-2">
                    <a href="<?= isset($_SESSION['user_id']) ? 'calendar.php' : 'register.php' ?>"
                        class="block w-full text-center bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 rounded-xl shadow-md transition text-sm sm:text-base">
                        ลงทะเบียนสมัครวิ่งเลย
                    </a>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer
        class="bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 py-4 text-center text-xs text-gray-500 dark:text-gray-400 px-4">
        © 2026 IT NPRU Running. มหาวิทยาลัยราชภัฏนครปฐม. All rights reserved.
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