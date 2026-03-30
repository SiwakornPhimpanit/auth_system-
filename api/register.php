<?php
// Set content type to JSON for AJAX response
header('Content-Type: application/json');

// Include database connection
require_once '../config/db.php'; // $pdo will be available here

// Initialize response array
$response = ['status' => 'error', 'message' => 'An unexpected error occurred.'];

// Check if it's a POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get data from POST request
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // --- Server-side Validation ---
    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        $response['message'] = 'กรุณากรอกข้อมูลให้ครบทุกช่อง';
        echo json_encode($response);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['message'] = 'รูปแบบอีเมลไม่ถูกต้อง';
        echo json_encode($response);
        exit;
    }

    if (strlen($password) < 8) {
        $response['message'] = 'รหัสผ่านต้องมีความยาวอย่างน้อย 8 ตัวอักษร';
        echo json_encode($response);
        exit;
    }

    if ($password !== $confirm_password) {
        $response['message'] = 'รหัสผ่านและยืนยันรหัสผ่านไม่ตรงกัน';
        echo json_encode($response);
        exit;
    }

    // --- Check if username or email already exists ---
    try {
        // Check for existing username
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = :username");
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        if ($stmt->fetch()) {
            $response['message'] = 'ชื่อผู้ใช้นี้ถูกใช้งานแล้ว';
            echo json_encode($response);
            exit;
        }

        // Check for existing email
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        if ($stmt->fetch()) {
            $response['message'] = 'อีเมลนี้ถูกใช้งานแล้ว';
            echo json_encode($response);
            exit;
        }

        // --- Hash the password ---
        $hashed_password = password_hash($password, PASSWORD_DEFAULT); // Or PASSWORD_BCRYPT

        // --- Insert new user into database ---
        $sql = "INSERT INTO users (username, email, password) VALUES (:username, :email, :password)";
        $stmt = $pdo->prepare($sql);

        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashed_password);

        if ($stmt->execute()) {
            $response['status'] = 'success';
            $response['message'] = 'ลงทะเบียนสำเร็จ! คุณสามารถเข้าสู่ระบบได้เลย';
        } else {
            $response['message'] = 'เกิดข้อผิดพลาดในการบันทึกข้อมูลลงฐานข้อมูล';
        }

    } catch (PDOException $e) {
        // Log error for server admin, don't expose detailed error to user in production
        // error_log("Registration Error: " . $e->getMessage());
        $response['message'] = 'เกิดข้อผิดพลาดทางฝั่งเซิร์ฟเวอร์: ' . $e->getMessage(); // For development
        // $response['message'] = 'เกิดข้อผิดพลาดทางฝั่งเซิร์ฟเวอร์ กรุณาลองใหม่อีกครั้ง'; // For production
    }

} else {
    $response['message'] = 'Invalid request method.';
}

// Send JSON response back to AJAX
echo json_encode($response);
exit;
?>