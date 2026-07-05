<?php
// กำหนดให้ส่งออกข้อมูลเป็น UTF-8 และในรูปแบบ JSON เพื่อให้ JavaScript นำไปใช้ต่อได้ง่าย
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *'); // เปิดให้เรียกใช้งานข้ามพอร์ตได้หากใช้ Live Server

class MathPuzzleDB {
    private $pdo;
    private $dbFile = 'math_game.sqlite';

    public function __construct() {
        try {
            $this->pdo = new PDO("sqlite:" . $this->dbFile);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $this->initTable();
        } catch (PDOException $e) {
            echo json_encode(["status" => "error", "message" => "เชื่อมต่อฐานข้อมูลล้มเหลว: " . $e->getMessage()]);
            exit();
        }
    }

    private function initTable() {
        $sql = "CREATE TABLE IF NOT EXISTS levels (
            id INTEGER PRIMARY KEY,
            category TEXT NOT NULL,
            text TEXT NOT NULL,
            answers TEXT NOT NULL,
            choices TEXT NOT NULL
        )";
        $this->pdo->exec($sql);
    }

    public function getAllLevels() {
        $sql = "SELECT * FROM levels ORDER BY id ASC";
        $stmt = $this->pdo->query($sql);
        $rows = $stmt->fetchAll();

        // แกะสายอักขระ JSON (String) ในฐานข้อมูล SQLite กลับมาให้อยู่ในรูป Array ปกติของ JSON
        foreach ($rows as &$row) {
            $row['id'] = (int)$row['id'];
            $row['answers'] = json_decode($row['answers'], true);
            $row['choices'] = json_decode($row['choices'], true);
        }
        return $rows;
    }
}

$db = new MathPuzzleDB();
$levels = $db->getAllLevels();

// ส่งข้อมูลออกไปให้ JavaScript ฝั่งหน้าบ้าน (Client-side)
echo json_encode($levels, JSON_UNESCAPED_UNICODE);