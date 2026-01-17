<?php
require_once 'config.php';
requireRole('PROFESSOR');

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$session_id = $_POST['session_id'] ?? '';
$student_id = $_POST['student_id'] ?? '';

if (empty($session_id) || empty($student_id)) {
    echo json_encode(['success' => false, 'message' => 'Session ID and Student ID are required']);
    exit;
}

try {
    // Verify session belongs to this professor
    $stmt = $pdo->prepare("
        SELECT id FROM sessions 
        WHERE id = ? AND professor_id = ?
    ");
    $stmt->execute([$session_id, $_SESSION['user_id']]);
    $session = $stmt->fetch();
    
    if (!$session) {
        echo json_encode(['success' => false, 'message' => 'Session not found or access denied']);
        exit;
    }
    
    // Check if attendance already exists
    $stmt = $pdo->prepare("
        SELECT id FROM attendance 
        WHERE session_id = ? AND student_id = ?
    ");
    $stmt->execute([$session_id, $student_id]);
    $existing = $stmt->fetch();
    
    if ($existing) {
        echo json_encode(['success' => false, 'message' => 'Attendance already recorded for this student']);
        exit;
    }
    
    // Mark as absent
    $stmt = $pdo->prepare("
        INSERT INTO attendance (session_id, student_id, status)
        VALUES (?, ?, 'ABSENT')
    ");
    $stmt->execute([$session_id, $student_id]);
    
    echo json_encode(['success' => true, 'message' => 'Student marked as absent']);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
