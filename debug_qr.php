<?php
// Debug QR code generation without any dependencies

$token = $_GET['token'] ?? 'test_token_123';

echo "<h1>QR Code Debug</h1>";
echo "<p>Token: " . htmlspecialchars($token) . "</p>";

// Test 1: Direct QR code generation
echo "<h2>Test 1: Direct QR Code</h2>";
echo "<img src='qr_code.php?token=" . urlencode($token) . "' alt='QR Code' style='border: 1px solid #ccc;' />";

// Test 2: Check if GD library is available
echo "<h2>Test 2: GD Library Check</h2>";
if (extension_loaded('gd') && function_exists('imagecreatetruecolor')) {
    echo "<p style='color: green;'>✓ GD library is available</p>";
    
    // Test creating a simple image
    $img = imagecreatetruecolor(100, 100);
    if ($img) {
        $white = imagecolorallocate($img, 255, 255, 255);
        $black = imagecolorallocate($img, 0, 0, 0);
        imagefill($img, 0, 0, $white);
        imagerectangle($img, 10, 10, 90, 90, $black);
        
        ob_start();
        imagepng($img);
        $imageData = ob_get_contents();
        ob_end_clean();
        imagedestroy($img);
        
        echo "<img src='data:image/png;base64," . base64_encode($imageData) . "' alt='Test Image' />";
    }
} else {
    echo "<p style='color: red;'>✗ GD library is not available</p>";
}

// Test 3: Check database for sessions
echo "<h2>Test 3: Database Sessions</h2>";
try {
    require_once 'config.php';
    
    $stmt = $pdo->prepare("SELECT id, session_name, qr_token, end_time FROM sessions ORDER BY created_at DESC LIMIT 5");
    $stmt->execute();
    $sessions = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($sessions)) {
        echo "<p>No sessions found in database.</p>";
    } else {
        echo "<table border='1'>";
        echo "<tr><th>ID</th><th>Name</th><th>Token</th><th>Expires</th><th>QR Code</th></tr>";
        foreach ($sessions as $session) {
            echo "<tr>";
            echo "<td>" . $session['id'] . "</td>";
            echo "<td>" . htmlspecialchars($session['session_name']) . "</td>";
            echo "<td>" . substr($session['qr_token'], 0, 12) . "...</td>";
            echo "<td>" . $session['end_time'] . "</td>";
            echo "<td><img src='qr_code.php?token=" . urlencode($session['qr_token']) . "' width='50' height='50' /></td>";
            echo "</tr>";
        }
        echo "</table>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>Database error: " . $e->getMessage() . "</p>";
}

// Test 4: Manual QR code data generation
echo "<h2>Test 4: Manual QR Pattern</h2>";
$size = 25;
$pattern = '';
for ($i = 0; $i < $size * $size; $i++) {
    $pattern .= (md5($token . $i) % 2) ? '1' : '0';
}

echo "<p>Pattern length: " . strlen($pattern) . "</p>";
echo "<p>First 100 chars: " . substr($pattern, 0, 100) . "</p>";

echo "<p><a href='index.php'>Back to Login</a></p>";
?>
