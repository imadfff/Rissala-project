<?php
require_once 'config.php';

echo "<h2>Create Test User</h2>";

$username = "test_prof";
$password = "password123";
$email = "test@university.edu";
$full_name = "Test Professor";
$role = "PROFESSOR";

// Create password hash
$password_hash = password_hash($password, PASSWORD_DEFAULT);

echo "<p>Creating user with:</p>";
echo "<ul>";
echo "<li>Username: " . htmlspecialchars($username) . "</li>";
echo "<li>Password: " . htmlspecialchars($password) . "</li>";
echo "<li>Email: " . htmlspecialchars($email) . "</li>";
echo "<li>Full Name: " . htmlspecialchars($full_name) . "</li>";
echo "<li>Role: " . htmlspecialchars($role) . "</li>";
echo "<li>Password Hash: " . htmlspecialchars($password_hash) . "</li>";
echo "</ul>";

try {
    // Delete existing test user if exists
    $stmt = $pdo->prepare("DELETE FROM users WHERE username = ?");
    $stmt->execute([$username]);
    
    // Insert new test user
    $stmt = $pdo->prepare("
        INSERT INTO users (username, email, password_hash, role, full_name) 
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->execute([$username, $email, $password_hash, $role, $full_name]);
    
    echo "<p>✅ Test user created successfully!</p>";
    
    // Test the login
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password_hash'])) {
        echo "<p>✅ Password verification test PASSED!</p>";
        echo "<p>You can now login with:</p>";
        echo "<ul>";
        echo "<li><strong>Username:</strong> " . htmlspecialchars($username) . "</li>";
        echo "<li><strong>Password:</strong> " . htmlspecialchars($password) . "</li>";
        echo "</ul>";
    } else {
        echo "<p>❌ Password verification test FAILED!</p>";
    }
    
} catch (Exception $e) {
    echo "<p>❌ Error creating user: " . htmlspecialchars($e->getMessage()) . "</p>";
}

echo "<hr>";
echo "<p><a href='debug_login.php'>Back to Debug</a></p>";
echo "<p><a href='login.php'>Go to Login</a></p>";
?>
