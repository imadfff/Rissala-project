<?php
require_once 'config.php';

// Simulate professor session
session_start();
$_SESSION['user_id'] = 1; // Assuming prof_john has ID 1
$_SESSION['role'] = 'PROFESSOR';

echo "Testing delete functionality...<br>";

// Get a session to delete
$stmt = $pdo->prepare("SELECT id, session_name, professor_id FROM sessions ORDER BY id DESC LIMIT 1");
$stmt->execute();
$session = $stmt->fetch();

if ($session) {
    echo "Found session: ID {$session['id']}, Name: {$session['session_name']}, Professor ID: {$session['professor_id']}<br>";
    echo "Current user ID: " . $_SESSION['user_id'] . "<br>";
    
    // Test if user owns the session
    if ($session['professor_id'] == $_SESSION['user_id']) {
        echo "User owns this session. Testing delete...<br>";
        
        // Try to delete
        $stmt = $pdo->prepare("DELETE FROM sessions WHERE id = ? AND professor_id = ?");
        $result = $stmt->execute([$session['id'], $_SESSION['user_id']]);
        
        if ($result) {
            $rowCount = $stmt->rowCount();
            echo "Delete query executed. Rows affected: $rowCount<br>";
            
            if ($rowCount > 0) {
                echo "✓ Session deleted successfully!<br>";
            } else {
                echo "✗ No rows were deleted. Check permissions.<br>";
            }
        } else {
            echo "✗ Delete query failed.<br>";
        }
    } else {
        echo "✗ User does not own this session.<br>";
    }
} else {
    echo "No sessions found to test.<br>";
}

// Show remaining sessions
$stmt = $pdo->query("SELECT COUNT(*) as total FROM sessions");
$result = $stmt->fetch();
echo "Remaining sessions: " . $result['total'] . "<br>";
?>
