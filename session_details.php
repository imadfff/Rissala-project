<?php
require_once 'config.php';
requireRole('PROFESSOR');

$session_id = $_GET['id'] ?? '';

if (empty($session_id)) {
    die('Session ID is required');
}

try {
    // Get session details
    $stmt = $pdo->prepare("
        SELECT s.*, u.full_name as professor_name
        FROM sessions s
        JOIN users u ON s.professor_id = u.id
        WHERE s.id = ? AND s.professor_id = ?
    ");
    $stmt->execute([$session_id, $_SESSION['user_id']]);
    $session = $stmt->fetch();
    
    if (!$session) {
        die('Session not found or access denied');
    }
    
    // Check if session is still valid
    $is_expired = strtotime($session['end_time']) < time();
    
    // Get attendance records
    $stmt = $pdo->prepare("
        SELECT a.*, u.username, u.full_name, u.email
        FROM attendance a
        JOIN users u ON a.student_id = u.id
        WHERE a.session_id = ?
        ORDER BY a.attended_at DESC
    ");
    $stmt->execute([$session_id]);
    $attendance_records = $stmt->fetchAll();
    
    // Get all students (for marking absent)
    $stmt = $pdo->prepare("
        SELECT id, username, full_name, email
        FROM users
        WHERE role = 'STUDENT'
        AND id NOT IN (
            SELECT student_id FROM attendance WHERE session_id = ?
        )
        ORDER BY full_name
    ");
    $stmt->execute([$session_id]);
    $absent_students = $stmt->fetchAll();
    
    // Calculate statistics
    $total_present = count(array_filter($attendance_records, fn($r) => $r['status'] === 'PRESENT'));
    $total_absent = count(array_filter($attendance_records, fn($r) => $r['status'] === 'ABSENT'));
    $total_students = $total_present + $total_absent + count($absent_students);
    
} catch (PDOException $e) {
    die('Database error: ' . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Session Details - <?php echo htmlspecialchars($session['session_name']); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-indigo-600 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <i class="fas fa-qrcode text-2xl mr-3"></i>
                    <h1 class="text-xl font-bold">QR Attendance System</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="professor_dashboard.php" class="bg-indigo-700 hover:bg-indigo-800 px-3 py-2 rounded-md text-sm transition-colors">
                        <i class="fas fa-arrow-left mr-1"></i>Back to Dashboard
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Session Info -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800 mb-2">
                        <?php echo htmlspecialchars($session['session_name']); ?>
                    </h2>
                    <p class="text-gray-600">
                        <i class="fas fa-user-tie mr-2"></i>
                        <?php echo htmlspecialchars($session['professor_name']); ?>
                    </p>
                    <?php if ($session['description']): ?>
                        <p class="text-gray-600 mt-2">
                            <?php echo htmlspecialchars($session['description']); ?>
                        </p>
                    <?php endif; ?>
                </div>
                <div class="text-right">
                    <a href="qr_code.php?token=<?php echo urlencode($session['qr_token']); ?>" target="_blank" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm transition-colors">
                        <i class="fas fa-qrcode mr-1"></i>Show QR Code
                    </a>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                <div>
                    <span class="text-gray-500">Created:</span>
                    <span class="ml-2 text-gray-700">
                        <?php echo date('M j, Y H:i:s', strtotime($session['created_at'])); ?>
                    </span>
                </div>
                <div>
                    <span class="text-gray-500">Expires:</span>
                    <span class="ml-2 text-gray-700">
                        <?php echo date('M j, Y H:i:s', strtotime($session['end_time'])); ?>
                    </span>
                </div>
                <div>
                    <span class="text-gray-500">QR Token:</span>
                    <span class="ml-2 text-gray-700 font-mono text-xs">
                        <?php echo htmlspecialchars(substr($session['qr_token'], 0, 20)) . '...'; ?>
                    </span>
                </div>
            </div>
        </div>

        <!-- Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="bg-blue-100 rounded-full p-3 mr-4">
                        <i class="fas fa-users text-blue-600 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Total Students</p>
                        <p class="text-2xl font-bold text-gray-800"><?php echo $total_students; ?></p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="bg-green-100 rounded-full p-3 mr-4">
                        <i class="fas fa-check-circle text-green-600 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Present</p>
                        <p class="text-2xl font-bold text-green-600"><?php echo $total_present; ?></p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="bg-red-100 rounded-full p-3 mr-4">
                        <i class="fas fa-times-circle text-red-600 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Absent</p>
                        <p class="text-2xl font-bold text-red-600"><?php echo $total_absent; ?></p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="bg-yellow-100 rounded-full p-3 mr-4">
                        <i class="fas fa-clock text-yellow-600 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Not Marked</p>
                        <p class="text-2xl font-bold text-yellow-600"><?php echo count($absent_students); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Attendance Records -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden mb-8">
            <div class="px-6 py-4 bg-gray-50 border-b">
                <h3 class="text-lg font-semibold text-gray-800">
                    <i class="fas fa-list mr-2"></i>Attendance Records
                </h3>
            </div>
            
            <?php if (empty($attendance_records)): ?>
                <div class="px-6 py-12 text-center text-gray-500">
                    <i class="fas fa-inbox text-4xl mb-4"></i>
                    <p>No attendance records yet.</p>
                </div>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Username</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Marked At</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($attendance_records as $record): ?>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">
                                            <?php echo htmlspecialchars($record['full_name']); ?>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?php echo htmlspecialchars($record['username']); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?php echo htmlspecialchars($record['email']); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?php echo date('M j, Y H:i:s', strtotime($record['attended_at'])); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <?php if ($record['status'] === 'PRESENT'): ?>
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                <i class="fas fa-check-circle mr-1"></i>Present
                                            </span>
                                        <?php else: ?>
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                                <i class="fas fa-times-circle mr-1"></i>Absent
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <!-- Absent Students -->
        <?php if (!empty($absent_students)): ?>
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="px-6 py-4 bg-gray-50 border-b">
                    <h3 class="text-lg font-semibold text-gray-800">
                        <i class="fas fa-user-times mr-2"></i>Students Not Marked
                    </h3>
                </div>
                
                <div class="p-6">
                    <p class="text-gray-600 mb-4">These students haven't marked their attendance yet:</p>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <?php foreach ($absent_students as $student): ?>
                            <div class="border border-gray-200 rounded-lg p-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="font-medium text-gray-800">
                                            <?php echo htmlspecialchars($student['full_name']); ?>
                                        </p>
                                        <p class="text-sm text-gray-500">
                                            <?php echo htmlspecialchars($student['username']); ?>
                                        </p>
                                        <p class="text-sm text-gray-500">
                                            <?php echo htmlspecialchars($student['email']); ?>
                                        </p>
                                    </div>
                                    <button onclick="markAsAbsent(<?php echo $student['id']; ?>)" 
                                            class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm transition-colors">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script>
        function markAsAbsent(studentId) {
            if (confirm('Are you sure you want to mark this student as absent?')) {
                fetch('mark_absent.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'session_id=<?php echo $session_id; ?>&student_id=' + studentId
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    alert('Error: ' + error.message);
                });
            }
        }
    </script>
</body>
</html>
