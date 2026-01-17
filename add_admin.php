<?php
require_once 'config.php';

try {
    // First, modify the table to support ADMIN role
    $pdo->exec("ALTER TABLE users MODIFY COLUMN role ENUM('PROFESSOR', 'STUDENT', 'ADMIN') NOT NULL");
    echo "Table modified successfully to support ADMIN role.<br>";
    
    // Insert admin user with password: Admin@123
    $passwordHash = password_hash('Admin@123', PASSWORD_DEFAULT);
    
    $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash, role, full_name) VALUES (?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE password_hash = ?, role = ?, full_name = ?");
    
    $stmt->execute([
        'admin',
        'admin@example.com', 
        $passwordHash,
        'ADMIN',
        'System Administrator',
        $passwordHash,
        'ADMIN', 
        'System Administrator'
    ]);
    
    echo "Admin user created successfully!<br>";
    echo "Username: admin<br>";
    echo "Password: Admin@123<br>";
    echo "Email: admin@example.com<br>";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
