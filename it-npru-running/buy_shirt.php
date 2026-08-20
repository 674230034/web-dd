<?php
session_start();
require_once 'config/db.php';

// ตรวจสอบการเข้าสู่ระบบ
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$message = '';
$error = '';
$shirt_price = 290; // ราคาเสื้อตัวละ 290 บาท

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $shirt_size = $_POST['shirt_size'];
    $quantity = (int)$_POST['quantity'];
    $address = trim($_POST['address']);

    if (empty($shirt_size) || $quantity < 1 || empty($address)) {
        $error = 'กรุณากรอกข้อมูลให้ครบถ้วน';
    } else {
        $total_price = $shirt_price * $quantity;
        
        $stmt = $pdo->prepare("INSERT INTO shirt_orders (user_id, shirt_size, quantity, total_price, shipping_address) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$_SESSION['user_id'], $shirt_size, $quantity, $total_price, $address])) {
            $message = 'ลงทะเบียนสั่งซื้อเสื้อสำเร็จ! เจ้าหน้าที่จะทำการตรวจสอบรายการชำระเงิน';
        } else {
            $error = 'เกิดข้อผิดพลาด ไม่สามารถสั่งซื้อได้';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="th" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สั่งซื้อเสื้อที่ระลึก (เพิ่มเติม) - IT NPRU Running 2026</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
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
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-gray-100 text-gray-900 dark:bg-gray-900 dark:text-gray-100 min-h-screen flex flex-col justify-between transition-colors duration-300">

    <!-- Header / Navbar -->
    <header class="bg-white dark:bg-gray-800 shadow-md p-4 sticky top-0 z-50">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <a href="index.php" class="flex items-center gap-2 font-bold text-lg text-blue-600 dark:text-blue-400">
                <img src="assets/images/it-logo.png" alt="IT NPRU Logo" class="h-8 w-auto" onerror="this.src='https://via.placeholder.com/32?text=IT'"> IT NPRU RUNNING
            </a>
            <nav class="hidden md:flex gap-6 font-semibold text-sm">
                <a href="index.php" class="hover:text-primary transition">หน้าหลัก</a>
                <a href="calendar.php" class="hover:text-primary transition">ปฏิทินการวิ่ง</a>
                <a href="buy_shirt.php" class="text-primary">สั่งซื้อเสื้อที่ระลึก</a>
                <a href="results.php" class="hover:text-primary transition">ผลการแข่งขัน</a>
            </nav>
            <div class="flex items-center gap-3">
                <button id="theme-toggle" class="p-2 rounded bg-gray-200 dark:bg-gray-700 text-sm">🌙 / ☀️</button>
                <a href="logout.php" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-lg text-xs font-semibold">ออกจากระบบ</a>
            </div>
        </div>
    </header>

    <!-- Main Section -->
    <main class="max-w-4xl mx-auto px-4 py-8 flex-grow w-full">
        <h1 class="text-3xl font-bold text-center mb-2 text-blue-600 dark:text-blue-400">👕 สั่งซื้อเสื้อที่ระลึก IT NPRU Running 2026</h1>
        <p class="text-center text-gray-600 dark:text-gray-400 mb-8">สำหรับผู้ที่ต้องการซื้อเสื้อเพิ่มเติมโดยไม่ได้ลงทะเบียนวิ่ง หรือต้องการสั่งซื้อเพิ่มเติม</p>

        <?php if ($error): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl text-sm mb-6 max-w-2xl mx-auto"><?= $error ?></div>
        <?php endif; ?>

        <?php if ($message): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl text-sm mb-6 max-w-2xl mx-auto"><?= $message ?></div>
        <?php endif; ?>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-start">
            
            <!-- Shirt Preview Card -->
            <div class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700">
                <div class="bg-blue-50 dark:bg-gray-700/50 p-6 rounded-xl text-center mb-4">
                    <div class="text-6xl mb-2">👕</div>
                    <h3 class="text-xl font-bold text-blue-600 dark:text-blue-400">เสื้อวิ่งกีฬาผ้า Micro Polyester</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">ระบายอากาศได้ดี เนื้อผ้านุ่ม ใส่สบาย</p>
                    <p class="text-2xl font-extrabold text-blue-600 dark:text-blue-400 mt-4">290 บาท <span class="text-xs font-normal text-gray-500">/ ตัว</span></p>
                </div>

                <!-- Size Chart Table -->
                <h4 class="font-bold text-sm mb-2">ตารางไซส์เสื้อ (รอบอก / ความยาว)</h4>
                <div class="overflow-x-auto text-xs">
                    <table class="w-full text-center border-collapse border border-gray-200 dark:border-gray-700">
                        <tr class="bg-gray-100 dark:bg-gray-700">
                            <th class="p-2 border">ไซส์</th>
                            <th class="p-2 border">รอบอก (นิ้ว)</th>
                            <th class="p-2 border">ความยาว (นิ้ว)</th>
                        </tr>
                        <tr><td class="p-1.5 border font-bold">S</td><td class="p-1.5 border">36"</td><td class="p-1.5 border">26"</td></tr>
                        <tr><td class="p-1.5 border font-bold">M</td><td class="p-1.5 border">38"</td><td class="p-1.5 border">27"</td></tr>
                        <tr><td class="p-1.5 border font-bold">L</td><td class="p-1.5 border">40"</td><td class="p-1.5 border">28"</td></tr>
                        <tr><td class="p-1.5 border font-bold">XL</td><td class="p-1.5 border">42"</td><td class="p-1.5 border">29"</td></tr>
                        <tr><td class="p-1.5 border font-bold">2XL</td><td class="p-1.5 border">44"</td><td class="p-1.5 border">30"</td></tr>
                    </table>
                </div>
            </div>

            <!-- Order Form -->
            <div class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-bold mb-4 border-b pb-2 dark:border-gray-700">ฟอร์มสั่งซื้อ</h3>
                
                <form action="buy_shirt.php" method="POST" class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold mb-1">เลือกไซส์เสื้อ</label>
                        <select name="shirt_size" required class="w-full px-4 py-2.5 rounded-lg border dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:border-blue-600">
                            <option value="">-- กรุณาเลือกไซส์ --</option>
                            <option value="S">Size S (รอบอก 36")</option>
                            <option value="M">Size M (รอบอก 38")</option>
                            <option value="L">Size L (รอบอก 40")</option>
                            <option value="XL">Size XL (รอบอก 44")</option>
                            <option value="2XL">Size 2XL (รอบอก 48")</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-1">จำนวน (ตัว)</label>
                        <input type="number" name="quantity" min="1" max="10" value="1" required class="w-full px-4 py-2.5 rounded-lg border dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:border-blue-600">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-1">ที่อยู่จัดส่ง / รับที่คณะ</label>
                        <textarea name="address" rows="3" required placeholder="ระบุที่อยู่จัดส่ง หรือ พิมพ์ว่า 'รับด้วยตนเองที่คณะ IT'" class="w-full px-4 py-2.5 rounded-lg border dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:border-blue-600"></textarea>
                    </div>

                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl transition shadow-lg mt-2">
                        ยืนยันการสั่งซื้อ
                    </button>
                </form>
            </div>

        </div>
    </main>

    <!-- Footer -->
    <footer class="text-center py-4 text-sm text-gray-500 dark:text-gray-400 border-t border-gray-200 dark:border-gray-700">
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