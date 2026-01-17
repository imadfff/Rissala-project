<?php
require_once 'config.php';
requireRole('STUDENT');

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$student_id = $_SESSION['user_id'];

try {
    if (isset($_POST['session_id'])) {
        // Mark attendance by session ID
        $session_id = $_POST['session_id'];
        
        // Check if session exists and is not expired
        $stmt = $pdo->prepare("
            SELECT id, end_time 
            FROM sessions 
            WHERE id = ? AND end_time > NOW()
        ");
        $stmt->execute([$session_id]);
        $session = $stmt->fetch();
        
        if (!$session) {
            echo json_encode(['success' => false, 'message' => 'Session not found or expired']);
            exit;
        }
        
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
        
    } elseif (isset($_POST['qr_token'])) {
        // Mark attendance by QR token
        $qr_token = $_POST['qr_token'];
        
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
        
    } else {
        echo json_encode(['success' => false, 'message' => 'Session ID or QR token required']);
        exit;
    }
    
    echo json_encode(['success' => true, 'message' => 'Attendance marked successfully']);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
