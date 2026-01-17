<?php
require_once 'config.php';

// Test if we can access delete_session.php directly
echo "Testing delete_session.php directly...<br>";

// Simulate POST request
$_SERVER['REQUEST_METHOD'] = 'POST';
$_POST['session_id'] = 1; // Try to delete session ID 1

// Start session and set professor
session_start();
$_SESSION['user_id'] = 1;
$_SESSION['role'] = 'PROFESSOR';

echo "Session ID to delete: " . $_POST['session_id'] . "<br>";
echo "Professor ID: " . $_SESSION['user_id'] . "<br>";

// Include and test delete_session.php
ob_start();
include 'delete_session.php';
$output = ob_get_clean();

echo "Response from delete_session.php:<br>";
echo "<pre>" . htmlspecialchars($output) . "</pre>";
?>
