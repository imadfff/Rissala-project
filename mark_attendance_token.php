<?php
require_once 'config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$qr_token = $_POST['qr_token'] ?? '';
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($qr_token) || empty($username) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'All fields are required']);
    exit;
}

try {
    // Authenticate student
    $stmt = $pdo->prepare("
        SELECT id, username, email, password_hash, role, full_name 
        FROM users 
        WHERE (username = ? OR email = ?) AND role = 'STUDENT'
    ");
    $stmt->execute([$username, $username]);
    $student = $stmt->fetch();
    
    if (!$student || !password_verify($password, $student['password_hash'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid username or password']);
        exit;
    }
    
    // Find session by QR token
    $stmt = $pdo->prepare("
        SELECT id, end_time 
        FROM sessions 
        WHERE qr_token = ? AND end_time > NOW()
    ");
    $stmt->execute([$qr_token]);
    $session = $stmt->fetch();
    
    if (!$session) {
        echo json_encode(['success' => false, 'message' => 'Invalid or expired QR code']);
        exit;
    }
    
    $session_id = $session['id'];
    $student_id = $student['id'];
    
    // Check if already marked attendance
    $stmt = $pdo->prepare("
        SELECT id FROM attendance 
        WHERE session_id = ? AND student_id = ?
    ");
    $stmt->execute([$session_id, $student_id]);
    $existing = $stmt->fetch();
    
    if ($existing) {
        echo json_encode(['success' => false, 'message' => 'Attendance already marked for this session']);
        exit;
    }
    
    // Mark attendance
    $stmt = $pdo->prepare("
        INSERT INTO attendance (session_id, student_id, status)
        VALUES (?, ?, 'PRESENT')
    ");
    $stmt->execute([$session_id, $student_id]);
    
    echo json_encode(['success' => true, 'message' => 'Attendance marked successfully for ' . $student['full_name']]);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
