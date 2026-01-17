<?php
require_once 'config.php';

// Test QR code generation
$test_token = 'test_session_token_123456789';

echo "<h1>QR Code Test</h1>";
echo "<p>Testing QR code generation with token: $test_token</p>";

// Create a simple test QR code
echo "<h2>QR Code Output:</h2>";
echo "<img src='qr_code.php?token=$test_token' alt='Test QR Code' />";
echo "<p>If you see a QR code above, it's working!</p>";

// Test database session
echo "<h2>Database Test:</h2>";
try {
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM sessions WHERE qr_token IS NOT NULL");
    $stmt->execute();
    $result = $stmt->fetch();
    echo "<p>Sessions with QR tokens: " . $result['count'] . "</p>";
    
    if ($result['count'] > 0) {
        $stmt = $pdo->prepare("SELECT qr_token FROM sessions WHERE qr_token IS NOT NULL LIMIT 1");
        $stmt->execute();
        $session = $stmt->fetch();
        echo "<p>Sample token: " . htmlspecialchars($session['qr_token']) . "</p>";
        echo "<h3>Real QR Code:</h3>";
        echo "<img src='qr_code.php?token=" . urlencode($session['qr_token']) . "' alt='Real QR Code' />";
    }
} catch (PDOException $e) {
    echo "<p style='color: red;'>Database error: " . $e->getMessage() . "</p>";
}

echo "<p><a href='index.php'>Back to Login</a></p>";
?>
