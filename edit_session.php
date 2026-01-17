<?php
require_once 'config.php';
requireRole('PROFESSOR');

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$session_id = $_POST['session_id'] ?? '';
$session_name = $_POST['session_name'] ?? '';
$description = $_POST['description'] ?? '';
$end_time = $_POST['end_time'] ?? '';

if (empty($session_id) || empty($session_name) || empty($end_time)) {
    echo json_encode(['success' => false, 'message' => 'Required fields are missing']);
    exit;
}

$professor_id = $_SESSION['user_id'];

try {
    // Verify that the session belongs to the current professor
    $stmt = $pdo->prepare("SELECT id FROM sessions WHERE id = ? AND professor_id = ?");
    $stmt->execute([$session_id, $professor_id]);
    $session = $stmt->fetch();
    
    if (!$session) {
        echo json_encode(['success' => false, 'message' => 'Session not found or access denied']);
        exit;
    }
    
    // Update the session
    $stmt = $pdo->prepare("
        UPDATE sessions 
        SET session_name = ?, description = ?, end_time = ?, updated_at = CURRENT_TIMESTAMP 
        WHERE id = ? AND professor_id = ?
    ");
    
    $result = $stmt->execute([$session_name, $description, $end_time, $session_id, $professor_id]);
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Session updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update session']);
    }
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
