<?php
require_once 'config.php';
requireRole('PROFESSOR');

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$session_name = $_POST['session_name'] ?? '';
$description = $_POST['description'] ?? '';
$end_time = $_POST['end_time'] ?? '';

if (empty($session_name) || empty($end_time)) {
    echo json_encode(['success' => false, 'message' => 'Session name and end time are required']);
    exit;
}

$professor_id = $_SESSION['user_id'];

// Generate unique QR token
$qr_token = bin2hex(random_bytes(16)) . '_' . time();

try {
    $stmt = $pdo->prepare("
        INSERT INTO sessions (professor_id, session_name, description, qr_token, start_time, end_time)
        VALUES (?, ?, ?, ?, CURRENT_TIMESTAMP, ?)
    ");
    $stmt->execute([$professor_id, $session_name, $description, $qr_token, $end_time]);
    
    echo json_encode([
        'success' => true, 
        'message' => 'Session created successfully',
        'qr_token' => $qr_token,
        'session_id' => $pdo->lastInsertId()
    ]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
