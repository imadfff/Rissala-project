<?php
require_once __DIR__ . '/repositories.php';
header('Content-Type: application/json');
ensure_logged_in();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    exit;
}

$session_id = isset($_POST['session_id']) ? (int)$_POST['session_id'] : 0;
$student_token = trim($_POST['student_token'] ?? '');

if (!$session_id || !$student_token) {
    echo json_encode(['success' => false, 'message' => 'Session ou QR étudiant manquant']);
    exit;
}

try {
    $conn = get_db_connection();
    $result = mark_attendance_with_token($conn, $session_id, $student_token);
    echo json_encode($result);
} catch (Throwable $th) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erreur serveur: ' . $th->getMessage()]);
}
