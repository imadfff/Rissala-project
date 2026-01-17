<?php
require_once 'config.php';

echo "<h2>Login Debug Information</h2>";

// Test database connection
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
    $result = $stmt->fetch();
    echo "<p>✅ Database connected successfully!</p>";
    echo "<p>📊 Total users in database: " . $result['count'] . "</p>";
} catch (Exception $e) {
    echo "<p>❌ Database error: " . htmlspecialchars($e->getMessage()) . "</p>";
    exit;
}

// Show all users
echo "<h3>Users in Database:</h3>";
try {
    $stmt = $pdo->query("SELECT id, username, email, role, full_name, password_hash FROM users");
    $users = $stmt->fetchAll();
    
    if (empty($users)) {
        echo "<p>❌ No users found! Please run database_setup.sql first.</p>";
    } else {
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Full Name</th><th>Password Hash</th></tr>";
        
        foreach ($users as $user) {
            echo "<tr>";
            echo "<td>" . $user['id'] . "</td>";
            echo "<td>" . htmlspecialchars($user['username']) . "</td>";
            echo "<td>" . htmlspecialchars($user['email']) . "</td>";
            echo "<td>" . htmlspecialchars($user['role']) . "</td>";
            echo "<td>" . htmlspecialchars($user['full_name']) . "</td>";
            echo "<td><small>" . htmlspecialchars(substr($user['password_hash'], 0, 20)) . "...</small></td>";
            echo "</tr>";
        }
        echo "</table>";
    }
} catch (Exception $e) {
    echo "<p>❌ Error fetching users: " . htmlspecialchars($e->getMessage()) . "</p>";
}

// Test password verification
echo "<h3>Password Verification Test:</h3>";
$test_password = "password123";
echo "<p>Testing password: <strong>" . htmlspecialchars($test_password) . "</strong></p>";

try {
    $stmt = $pdo->prepare("SELECT username, password_hash FROM users WHERE username = 'prof_john'");
    $stmt->execute();
    $user = $stmt->fetch();
    
    if ($user) {
        echo "<p>User found: " . htmlspecialchars($user['username']) . "</p>";
        echo "<p>Password hash: " . htmlspecialchars($user['password_hash']) . "</p>";
        
        if (password_verify($test_password, $user['password_hash'])) {
            echo "<p>✅ Password verification SUCCESS!</p>";
        } else {
            echo "<p>❌ Password verification FAILED!</p>";
            
            // Test with a new hash
            $new_hash = password_hash($test_password, PASSWORD_DEFAULT);
            echo "<p>New hash for testing: " . htmlspecialchars($new_hash) . "</p>";
            
            if (password_verify($test_password, $new_hash)) {
                echo "<p>✅ New hash works correctly!</p>";
            }
        }
    } else {
        echo "<p>❌ User 'prof_john' not found!</p>";
    }
} catch (Exception $e) {
    echo "<p>❌ Error testing password: " . htmlspecialchars($e->getMessage()) . "</p>";
}

echo "<hr>";
echo "<p><a href='login.php'>Back to Login</a></p>";
echo "<p><a href='create_test_user.php'>Create Test User</a></p>";
?>
