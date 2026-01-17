<?php
require_once 'config.php';

try {
    // Add start_time and end_time columns to sessions table
    $pdo->exec("ALTER TABLE sessions ADD COLUMN start_time TIMESTAMP NULL AFTER description");
    echo "Added start_time column successfully.<br>";
    
    $pdo->exec("ALTER TABLE sessions ADD COLUMN end_time TIMESTAMP NULL AFTER start_time");
    echo "Added end_time column successfully.<br>";
    
    // Update existing sessions to have start_time = created_at and end_time = expires_at
    $pdo->exec("UPDATE sessions SET start_time = created_at, end_time = expires_at WHERE start_time IS NULL");
    echo "Updated existing sessions with start and end times.<br>";
    
    echo "<br><strong>Database updated successfully!</strong><br>";
    
} catch (PDOException $e) {
    if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
        echo "Columns already exist. No changes needed.<br>";
    } else {
        echo "Error updating database: " . $e->getMessage() . "<br>";
    }
}
?>
