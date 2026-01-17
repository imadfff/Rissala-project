<?php
require_once 'config.php';

echo "<h2>Database Schema Check</h2>";

// Check sessions table structure
echo "<h3>Sessions Table:</h3>";
try {
    $stmt = $pdo->query("DESCRIBE sessions");
    $columns = $stmt->fetchAll();
    echo "<table border='1'><tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th></tr>";
    foreach ($columns as $col) {
        echo "<tr><td>{$col['Field']}</td><td>{$col['Type']}</td><td>{$col['Null']}</td><td>{$col['Key']}</td></tr>";
    }
    echo "</table>";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

// Check attendance table structure
echo "<h3>Attendance Table:</h3>";
try {
    $stmt = $pdo->query("DESCRIBE attendance");
    $columns = $stmt->fetchAll();
    echo "<table border='1'><tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th></tr>";
    foreach ($columns as $col) {
        echo "<tr><td>{$col['Field']}</td><td>{$col['Type']}</td><td>{$col['Null']}</td><td>{$col['Key']}</td></tr>";
    }
    echo "</table>";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

// Check sample data
echo "<h3>Sample Sessions:</h3>";
try {
    $stmt = $pdo->query("SELECT id, session_name, start_time, end_time, created_at FROM sessions LIMIT 3");
    $sessions = $stmt->fetchAll();
    echo "<table border='1'><tr><th>ID</th><th>Name</th><th>Start Time</th><th>End Time</th><th>Created</th></tr>";
    foreach ($sessions as $session) {
        echo "<tr><td>{$session['id']}</td><td>{$session['session_name']}</td><td>{$session['start_time']}</td><td>{$session['end_time']}</td><td>{$session['created_at']}</td></tr>";
    }
    echo "</table>";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
