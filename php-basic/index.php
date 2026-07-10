<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);
// 1. เชื่อมต่อฐานข้อมูล
$conn = new mysqli("localhost", "root", "", "room");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. ส่วนควบคุม (Controller) - จัดการข้อมูลเพิ่มอย่างเดียว (เพราะลบระบบแก้ไข/ลบออกแล้ว)
if (isset($_POST["addData"])) {
    $name = trim($_POST["name"]);
    $major = trim($_POST["major"]);

    if (!empty($name) && !empty($major)) {
        $sql = "INSERT INTO student (name, major) VALUES (?, ?)";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("ss", $name, $major);
            $stmt->execute();
            $stmt->close();
        }
        $_SESSION["alert"] = ['success', 'สำเร็จ', 'เพิ่มข้อมูลนักศึกษา ' . htmlspecialchars($name) . ' เรียบร้อยแล้ว'];
    }
    header("Location: index.php");
    exit();
}

// ดึงข้อมูลมาแสดงผลในตาราง
$sql = "SELECT * FROM student ORDER BY id DESC";
$result = null;
if ($stmt = $conn->prepare($sql)) {
    $stmt->execute();
    $result = $stmt->get_result();
}
$totalRows = $result ? $result->num_rows : 0;
?>

<!doctype html>
<html lang="th" data-bs-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            font-family: 'Kanit', sans-serif;
        }

        .form-control:focus {
            border-color: #a29bfe !important;
            box-shadow: 0 0 0 0.25rem rgba(111, 66, 193, 0.15) !important;
        }
    </style>
</head>

<body class="bg-body-secondary py-5">

    <?php if (isset($_SESSION['alert'])): ?>
        <script>
            Swal.fire({
                icon: "<?php echo $_SESSION['alert'][0]; ?>",
                title: "<?php echo $_SESSION['alert'][1]; ?>",
                text: "<?php echo $_SESSION['alert'][2]; ?>",
                timer: 2000,
                showConfirmButton: false
            });
        </script>
        <?php unset($_SESSION['alert']); ?>
    <?php endif; ?>

    <main class="container my-5">
        <div class="row g-4 align-items-start">

            <div class="col-lg-4 col-md-12">
                <div class="card bg-white border border-secondary border-opacity-10 rounded-4 shadow-sm p-3">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                style="width: 48px; height: 48px; background-color: #f3e5f5; color: #6f42c1;">
                                <i class="bi bi-person-plus-fill fs-4"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold m-0" style="font-family: 'Kanit', sans-serif; color: #4a148c;">
                                    เพิ่มข้อมูลนักศึกษา</h5>
                                <span class="text-secondary small"
                                    style="font-family: 'Kanit', sans-serif;">กรอกรายละเอียดเพื่อบันทึกใหม่</span>
                            </div>
                        </div>

                        <form action="" method="post" style="font-family: 'Kanit', sans-serif;">
                            <div class="form-floating mb-3">
                                <input type="text"
                                    class="form-control rounded-3 border-secondary border-opacity-25 bg-light"
                                    id="floatingName" placeholder="ชื่อ-นามสกุล" name="name"
                                    style="font-family: 'Kanit', sans-serif;" required autocomplete="off">
                                <label for="floatingName" class="text-secondary"><i
                                        class="bi bi-person me-2"></i>ชื่อ-นามสกุล</label>
                            </div>
                            <div class="form-floating mb-4">
                                <input type="text"
                                    class="form-control rounded-3 border-secondary border-opacity-25 bg-light"
                                    id="floatingMajor" placeholder="สาขาวิชา" name="major"
                                    style="font-family: 'Kanit', sans-serif;" required autocomplete="off">
                                <label for="floatingMajor" class="text-secondary"><i
                                        class="bi bi-journal-text me-2"></i>สาขาวิชา</label>
                            </div>
                            <button type="submit"
                                class="btn w-100 py-3 rounded-3 fw-semibold shadow-sm d-flex align-items-center justify-content-center gap-2 text-white"
                                name="addData"
                                style="font-family: 'Kanit', sans-serif; background: linear-gradient(135deg, #7b2cbf, #6f42c1);">
                                <i class="bi bi-plus-lg fs-5"></i> บันทึกนักศึกษาใหม่
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-8 col-md-12">
                <div
                    class="card bg-white border border-secondary border-opacity-10 rounded-4 shadow-sm overflow-hidden">
                    <div
                        class="card-header bg-transparent border-0 p-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                style="width: 48px; height: 48px; background-color: #f3e5f5; color: #e040fb;">
                                <i class="bi bi-people-fill fs-4"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold m-0" style="font-family: 'Kanit', sans-serif; color: #4a148c;">
                                    รายชื่อนักศึกษาทั้งหมด</h5>
                                <span class="text-secondary small"
                                    style="font-family: 'Kanit', sans-serif;">ฐานข้อมูลนักศึกษาในระบบ</span>
                            </div>
                        </div>
                        <span class="badge rounded-pill py-2 px-3 fw-normal"
                            style="font-family: 'Kanit', sans-serif; background-color: #f3e5f5; color: #6f42c1; border: 1px solid #e1bee7;">
                            <i class="bi bi-database me-1"></i> อัปเดตล่าสุด
                        </span>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0"
                                style="font-family: 'Kanit', sans-serif;">
                                <thead style="background-color: #6f42c1; color: #ffffff;">
                                    <tr>
                                        <th scope="col" class="py-3 ps-4 text-center" style="width: 80px;">#</th>
                                        <th scope="col" class="py-3">ชื่อ-นามสกุล</th>
                                        <th scope="col" class="py-3">สาขาวิชา</th>
                                        <th scope="col" class="py-3 pe-4" style="width: 180px;">เวลาบันทึก</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if ($totalRows > 0) {
                                        // สลับสีวงกลมอวตารในโทนสีม่วง-พาสเทล ให้ละมุนตา
                                        $avatarColors = [
                                            'background-color: #f3e5f5; color: #6f42c1;',
                                            'background-color: #ede7f6; color: #5e35b1;',
                                            'background-color: #fce4ec; color: #d81b60;',
                                            'background-color: #e8eaf6; color: #3f51b5;'
                                        ];
                                        $colorIndex = 0;

                                        while ($row = $result->fetch_assoc()) {
                                            $rowId = $row['id'];
                                            $firstChar = mb_substr(trim($row['name']), 0, 1, 'UTF-8');
                                            if (empty($firstChar))
                                                $firstChar = '?';
                                            $badgeStyle = $avatarColors[$colorIndex % count($avatarColors)];
                                            $colorIndex++;
                                            ?>
                                            <tr class="border-bottom border-light">
                                                <th scope="row" class="ps-4 text-center fw-medium text-secondary">
                                                    <?php echo $rowId; ?>
                                                </th>
                                                <td>
                                                    <div class="d-flex align-items-center gap-3">
                                                        <span
                                                            class="badge rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 p-0"
                                                            style="width: 40px; height: 40px; font-size: 1rem; <?php echo $badgeStyle; ?>">
                                                            <?php echo htmlspecialchars($firstChar); ?>
                                                        </span>
                                                        <span
                                                            class="fw-medium text-dark"><?php echo htmlspecialchars($row['name']); ?></span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="text-secondary fw-medium"
                                                        style="color: #6f42c1 !important;"><?php echo htmlspecialchars($row['major']); ?></span>
                                                </td>
                                                <td class="pe-4">
                                                    <span
                                                        class="badge rounded-pill py-1.5 px-2.5 fw-normal d-inline-flex align-items-center gap-1"
                                                        style="background-color: #f8f9fa; color: #6f42c1; border: 1px solid #e9ecef;">
                                                        <i class="bi bi-clock-history"></i>
                                                        <?php echo date('H:i, d/m/y', strtotime($row['timestamp'])); ?>
                                                    </span>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                    } else {
                                        ?>
                                        <tr>
                                            <td colspan="4" class="text-center py-5 bg-light bg-opacity-50">
                                                <div class="py-4">
                                                    <div class="badge rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3 p-0"
                                                        style="width: 64px; height: 64px; background-color: #f3e5f5; color: #6f42c1;">
                                                        <i class="bi bi-inbox fs-1"></i>
                                                    </div>
                                                    <h6 class="fw-bold mb-1 text-dark">ยังไม่มีข้อมูลนักศึกษาในระบบ</h6>
                                                    <span
                                                        class="text-secondary small d-block">เริ่มต้นด้วยการกรอกชื่อและสาขาวิชาในฟอร์มด้านซ้ายมือ</span>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>