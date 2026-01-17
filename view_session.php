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
                    <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-medium">
                        <i class="fas fa-check-circle mr-1"></i>Active
                    </span>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                <div>
                    <span class="text-gray-500">Start Time:</span>
                    <span class="ml-2 text-gray-700">
                        <?php echo date('M j, Y H:i:s', strtotime($session['start_time'])); ?>
                    </span>
                </div>
                <div>
                    <span class="text-gray-500">End Time:</span>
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

        <!-- Attendance Records -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-xl font-semibold text-gray-800 mb-6">
                <i class="fas fa-users mr-2"></i>Attendance Records
                <span class="ml-2 text-sm text-gray-500">
                    (<?php echo count($attendance_records); ?> students)
                </span>
            </h3>
            
            <?php if (empty($attendance_records)): ?>
                <div class="text-center py-12 text-gray-500">
                    <i class="fas fa-user-clock text-4xl mb-4"></i>
                    <p>No attendance records yet for this session.</p>
                </div>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Username</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Marked At</th>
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
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <?php if ($record['status'] === 'PRESENT'): ?>
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                <i class="fas fa-check mr-1"></i>Present
                                            </span>
                                        <?php else: ?>
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                                <i class="fas fa-times mr-1"></i>Absent
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?php echo date('M j, Y H:i:s', strtotime($record['attended_at'])); ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
