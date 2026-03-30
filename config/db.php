<?php
// Database credentials
define('DB_HOST', 'localhost');
define('DB_NAME', 'auth_system'); // <<-- แก้ไขเป็นชื่อฐานข้อมูลของคุณ
define('DB_USER', 'root');          // <<-- แก้ไขถ้า username ไม่ใช่ root
define('DB_PASS', '');              // <<-- แก้ไขถ้ามี password

// Data Source Name (DSN)
$dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";

// PDO Options
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Throw exceptions on error
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Fetch results as associative arrays
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Disable emulation of prepared statements
];

try {
    // Create a PDO instance (connect to the database)
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    // Handle connection error
    // For development, you can display the error.
    // For production, log the error and show a generic message.
    header('Content-Type: application/json');
    echo json_encode([
        'status' => 'error',
        'message' => 'Database connection failed: ' . $e->getMessage() // ควรซ่อน $e->getMessage() ใน production
    ]);
    // die("Database connection failed: " . $e->getMessage()); // หรือใช้ die() ถ้าไม่ต้องการ JSON response ตอน connect ไม่ได้
    exit; // หยุดการทำงานของสคริปต์
}

// ไม่ต้องแสดง "Connected Successfully" ในไฟล์นี้
// ไฟล์อื่นจะ include ไฟล์นี้เพื่อใช้ตัวแปร $pdo
?>