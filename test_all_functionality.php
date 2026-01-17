<?php
require_once 'config.php';

echo "<h1>Complete System Test</h1>";

// Test 1: Database Connection
echo "<h2>1. Database Connection</h2>";
try {
    $stmt = $pdo->query("SELECT 1");
    echo "✅ Database connection successful<br>";
} catch (PDOException $e) {
    echo "❌ Database connection failed: " . $e->getMessage() . "<br>";
}

// Test 2: Sessions Table Structure
echo "<h2>2. Sessions Table</h2>";
try {
    $stmt = $pdo->query("SHOW COLUMNS FROM sessions WHERE Field IN ('start_time', 'end_time', 'expires_at')");
    $columns = $stmt->fetchAll();
    $has_start_time = false;
    $has_end_time = false;
    $has_expires_at = false;
    
    foreach ($columns as $col) {
        if ($col['Field'] === 'start_time') $has_start_time = true;
        if ($col['Field'] === 'end_time') $has_end_time = true;
        if ($col['Field'] === 'expires_at') $has_expires_at = true;
    }
    
    echo ($has_start_time ? "✅" : "❌") . " start_time column exists<br>";
    echo ($has_end_time ? "✅" : "❌") . " end_time column exists<br>";
    echo ($has_expires_at ? "✅" : "❌") . " expires_at column exists<br>";
} catch (PDOException $e) {
    echo "❌ Error checking sessions table: " . $e->getMessage() . "<br>";
}

// Test 3: Sample Sessions
echo "<h2>3. Sample Sessions</h2>";
try {
    $stmt = $pdo->query("SELECT id, session_name, start_time, end_time, qr_token FROM sessions LIMIT 3");
    $sessions = $stmt->fetchAll();
    
    if (count($sessions) > 0) {
        echo "✅ Found " . count($sessions) . " sessions<br>";
        foreach ($sessions as $session) {
            echo "- {$session['session_name']} (ID: {$session['id']})<br>";
            echo "  Start: {$session['start_time']}<br>";
            echo "  End: {$session['end_time']}<br>";
            echo "  QR: " . substr($session['qr_token'], 0, 20) . "...<br><br>";
        }
    } else {
        echo "❌ No sessions found<br>";
    }
} catch (PDOException $e) {
    echo "❌ Error fetching sessions: " . $e->getMessage() . "<br>";
}

// Test 4: Users
echo "<h2>4. User Accounts</h2>";
try {
    $stmt = $pdo->query("SELECT username, role FROM users ORDER BY role, username");
    $users = $stmt->fetchAll();
    
    $professors = array_filter($users, function($u) { return $u['role'] === 'PROFESSOR'; });
    $students = array_filter($users, function($u) { return $u['role'] === 'STUDENT'; });
    $admins = array_filter($users, function($u) { return $u['role'] === 'ADMIN'; });
    
    echo "✅ " . count($admins) . " admin(s)<br>";
    echo "✅ " . count($professors) . " professor(s)<br>";
    echo "✅ " . count($students) . " student(s)<br>";
    
    echo "<br>Professor accounts:<br>";
    foreach ($professors as $prof) {
        echo "- {$prof['username']}<br>";
    }
} catch (PDOException $e) {
    echo "❌ Error fetching users: " . $e->getMessage() . "<br>";
}

// Test 5: File Syntax
echo "<h2>5. File Syntax Check</h2>";
$files = [
    'login.php',
    'professor_dashboard.php', 
    'student_dashboard.php',
    'create_session.php',
    'delete_session.php',
    'edit_session.php',
    'mark_attendance.php',
    'mark_attendance_token.php',
    'mark_attendance_by_token.php',
    'qr_code.php',
    'view_session.php'
];

foreach ($files as $file) {
    if (file_exists($file)) {
        $output = [];
        $return_var = 0;
        exec("php -l $file 2>&1", $output, $return_var);
        
        if ($return_var === 0) {
            echo "✅ $file - No syntax errors<br>";
        } else {
            echo "❌ $file - Syntax error: " . implode(" ", $output) . "<br>";
        }
    } else {
        echo "❌ $file - File not found<br>";
    }
}

// Test 6: QR Code Generation Test
echo "<h2>6. QR Code Generation Test</h2>";
try {
    $stmt = $pdo->query("SELECT qr_token FROM sessions LIMIT 1");
    $session = $stmt->fetch();
    
    if ($session) {
        $qr_url = "mark_attendance_by_token.php?token=" . $session['qr_token'];
        echo "✅ QR URL would be: <a href='$qr_url' target='_blank'>$qr_url</a><br>";
    } else {
        echo "❌ No sessions found for QR test<br>";
    }
} catch (PDOException $e) {
    echo "❌ Error testing QR: " . $e->getMessage() . "<br>";
}

echo "<h2>Test Complete!</h2>";
echo "<p><strong>Next Steps:</strong></p>";
echo "<ul>";
echo "<li>1. Login as professor: <a href='login.php'>login.php</a> (prof_john / password123)</li>";
echo "<li>2. Create a new session</li>";
echo "<li>3. Generate QR code</li>";
echo "<li>4. Test attendance marking</li>";
echo "<li>5. Test delete functionality</li>";
echo "</ul>";
?>
