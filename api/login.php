<?php
// Start session at the very beginning
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');
require_once '../config/db.php'; // $pdo will be available

$response = ['status' => 'error', 'message' => 'An unexpected error occurred.'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? ''); 
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $response['message'] = 'กรุณากรอกชื่อผู้ใช้และรหัสผ่าน';
        echo json_encode($response);
        exit;
    }

    try {
        // Check if is username
        $sql = "SELECT id, username, password FROM users WHERE username = :username";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':username', $username);
        $stmt->execute();

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // Verify password
            if (password_verify($password, $user['password'])) {
                // Password is correct, start session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['logged_in'] = true;

                $response['status'] = 'success';
                $response['message'] = 'เข้าสู่ระบบสำเร็จ! กำลังนำคุณไปยังหน้าหลัก...';
                $response['redirect_url'] = 'dashboard.php'; // URL to redirect after login
            } else {
                $response['message'] = 'ชื่อผู้ใช้/อีเมล หรือรหัสผ่านไม่ถูกต้อง';
            }
        } else {
            $response['message'] = 'ชื่อผู้ใช้/อีเมล หรือรหัสผ่านไม่ถูกต้อง';
        }

    } catch (PDOException $e) {
        // error_log("Login Error: " . $e->getMessage());
        $response['message'] = 'เกิดข้อผิดพลาดทางฝั่งเซิร์ฟเวอร์: ' . $e->getMessage(); // For development
        // $response['message'] = 'เกิดข้อผิดพลาดทางฝั่งเซิร์ฟเวอร์ กรุณาลองใหม่อีกครั้ง'; // For production
    }
} else {
    $response['message'] = 'Invalid request method.';
}

echo json_encode($response);
exit;
?>