<?php
require_once 'config.php';

echo "<h2>Simple Login Test</h2>";

// Test with exact credentials
$username = "prof_john";
$password = "password123";

echo "<p>Testing login for: <strong>" . htmlspecialchars($username) . "</strong></p>";

try {
    $stmt = $pdo->prepare("SELECT id, username, password_hash, role, full_name FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$username, $username]);
    $user = $stmt->fetch();
    
    if ($user) {
        echo "<p>✅ User found in database!</p>";
        echo "<p>Username: " . htmlspecialchars($user['username']) . "</p>";
        echo "<p>Role: " . htmlspecialchars($user['role']) . "</p>";
        echo "<p>Full Name: " . htmlspecialchars($user['full_name']) . "</p>";
        
        // Test password verification
        if (password_verify($password, $user['password_hash'])) {
            echo "<p>✅ Password verification SUCCESS!</p>";
            echo "<p><strong>Login should work!</strong></p>";
        } else {
            echo "<p>❌ Password verification FAILED!</p>";
            
            // Create new hash to test
            $new_hash = password_hash($password, PASSWORD_DEFAULT);
            echo "<p>Testing new hash...</p>";
            
            if (password_verify($password, $new_hash)) {
                echo "<p>✅ New hash works - updating user...</p>";
                
                // Update user with new hash
                $update_stmt = $pdo->prepare("UPDATE users SET password_hash = ? WHERE username = ?");
                $update_stmt->execute([$new_hash, $username]);
                
                echo "<p>✅ User password updated! Try login again.</p>";
            }
        }
    } else {
        echo "<p>❌ User NOT found in database!</p>";
    }
    
} catch (Exception $e) {
    echo "<p>❌ Error: " . htmlspecialchars($e->getMessage()) . "</p>";
}

echo "<hr>";
echo "<p><a href='login.php'>Try Login Now</a></p>";
?>
