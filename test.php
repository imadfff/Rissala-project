<?php
require_once 'config.php';

echo "<h1>QR Attendance System - Test</h1>";

// Test database connection
echo "<h2>Database Connection Test</h2>";
try {
    $stmt = $pdo->query("SELECT 1 as test");
    $result = $stmt->fetch();
    echo "<p style='color: green;'>✓ Database connection successful</p>";
} catch (PDOException $e) {
    echo "<p style='color: red;'>✗ Database connection failed: " . $e->getMessage() . "</p>";
}

// Test users table
echo "<h2>Users Table Test</h2>";
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
    $result = $stmt->fetch();
    echo "<p>✓ Users table exists with " . $result['count'] . " records</p>";
} catch (PDOException $e) {
    echo "<p style='color: red;'>✗ Users table error: " . $e->getMessage() . "</p>";
}

// Test sessions table
echo "<h2>Sessions Table Test</h2>";
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM sessions");
    $result = $stmt->fetch();
    echo "<p>✓ Sessions table exists with " . $result['count'] . " records</p>";
} catch (PDOException $e) {
    echo "<p style='color: red;'>✗ Sessions table error: " . $e->getMessage() . "</p>";
}

// Test attendance table
echo "<h2>Attendance Table Test</h2>";
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM attendance");
    $result = $stmt->fetch();
    echo "<p>✓ Attendance table exists with " . $result['count'] . " records</p>";
} catch (PDOException $e) {
    echo "<p style='color: red;'>✗ Attendance table error: " . $e->getMessage() . "</p>";
}

// Test session
echo "<h2>Session Test</h2>";
if (session_status() === PHP_SESSION_ACTIVE) {
    echo "<p style='color: green;'>✓ Session is active</p>";
} else {
    echo "<p style='color: red;'>✗ Session is not active</p>";
}

// Test file permissions
echo "<h2>File Permissions Test</h2>";
$files = ['config.php', 'login.php', 'dashboard.php'];
foreach ($files as $file) {
    if (file_exists($file)) {
        echo "<p style='color: green;'>✓ $file exists</p>";
    } else {
        echo "<p style='color: red;'>✗ $file missing</p>";
    }
}

echo "<h2>PHP Version</h2>";
echo "<p>PHP Version: " . phpversion() . "</p>";

echo "<h2>Test Complete</h2>";
echo "<p><a href='index.php'>Go to Login Page</a></p>";
?>
