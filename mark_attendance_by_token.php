<?php
require_once 'config.php';

$token = $_GET['token'] ?? '';

if (empty($token)) {
    die('Token is required');
}

try {
    // Find session by QR token
    $stmt = $pdo->prepare("
        SELECT s.*, u.full_name as professor_name
        FROM sessions s
        JOIN users u ON s.professor_id = u.id
        WHERE s.qr_token = ? AND s.end_time > NOW()
    ");
    $stmt->execute([$token]);
    $session = $stmt->fetch();
    
    if (!$session) {
        die('Invalid or expired QR code');
    }
    
} catch (PDOException $e) {
    die('Database error: ' . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mark Attendance - <?php echo htmlspecialchars($session['session_name']); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen flex items-center justify-center">
    <div class="bg-white rounded-2xl shadow-2xl p-8 w-full max-w-md">
        <div class="text-center mb-6">
            <div class="bg-green-600 rounded-full w-20 h-20 flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-qrcode text-white text-3xl"></i>
            </div>
            <h1 class="text-2xl font-bold text-gray-800">Mark Attendance</h1>
        </div>

        <div class="mb-6">
            <div class="bg-gray-50 rounded-lg p-4">
                <h2 class="font-semibold text-gray-800 mb-2">
                    <?php echo htmlspecialchars($session['session_name']); ?>
                </h2>
                <p class="text-sm text-gray-600">
                    <i class="fas fa-user-tie mr-1"></i>
                    <?php echo htmlspecialchars($session['professor_name']); ?>
                </p>
                <p class="text-sm text-gray-600 mt-2">
                    <i class="fas fa-clock mr-1"></i>
                    Ends: <?php echo date('M j, Y H:i', strtotime($session['end_time'])); ?>
                </p>
            </div>
        </div>

        <form id="attendanceForm" class="space-y-4">
            <input type="hidden" name="qr_token" value="<?php echo htmlspecialchars($token); ?>">
            
            <div>
                <label for="username" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-user mr-2"></i>Username
                </label>
                <input 
                    type="text" 
                    id="username" 
                    name="username" 
                    required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                    placeholder="Enter your username"
                >
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-lock mr-2"></i>Password
                </label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                    placeholder="Enter your password"
                >
            </div>

            <button 
                type="submit" 
                class="w-full bg-indigo-600 text-white py-3 px-4 rounded-lg hover:bg-indigo-700 transition-colors font-medium flex items-center justify-center"
            >
                <i class="fas fa-check-circle mr-2"></i>
                Mark Attendance
            </button>
        </form>

        <div id="message" class="mt-4 hidden"></div>

        <div class="mt-6 text-center">
            <a href="login.php" class="text-sm text-indigo-600 hover:text-indigo-800">
                <i class="fas fa-arrow-left mr-1"></i>Back to Login
            </a>
        </div>
    </div>

    <script>
        document.getElementById('attendanceForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const messageDiv = document.getElementById('message');
            
            try {
                const response = await fetch('mark_attendance_token.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    messageDiv.className = 'mt-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg';
                    messageDiv.innerHTML = '<i class="fas fa-check-circle mr-2"></i>' + result.message;
                    messageDiv.classList.remove('hidden');
                    
                    // Redirect to login after 2 seconds
                    setTimeout(() => {
                        window.location.href = 'login.php';
                    }, 2000);
                } else {
                    messageDiv.className = 'mt-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg';
                    messageDiv.innerHTML = '<i class="fas fa-exclamation-circle mr-2"></i>' + result.message;
                    messageDiv.classList.remove('hidden');
                }
            } catch (error) {
                messageDiv.className = 'mt-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg';
                messageDiv.innerHTML = '<i class="fas fa-exclamation-circle mr-2"></i>Error: ' + error.message;
                messageDiv.classList.remove('hidden');
            }
        });
    </script>
</body>
</html>
