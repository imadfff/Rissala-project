<?php
require_once 'config.php';
requireRole('PROFESSOR');

$professor_id = $_SESSION['user_id'];

try {
    // Get professor's sessions
    $stmt = $pdo->prepare("SELECT * FROM sessions WHERE professor_id = ? ORDER BY created_at DESC");
    $stmt->execute([$professor_id]);
    $sessions = $stmt->fetchAll();
    
    // Get attendance statistics for professor's sessions
    $stmt = $pdo->prepare("
        SELECT s.id, s.session_name, s.created_at, s.end_time,
               COUNT(a.id) as total_attendance,
               COUNT(CASE WHEN a.status = 'PRESENT' THEN 1 END) as present_count
        FROM sessions s
        LEFT JOIN attendance a ON s.id = a.session_id
        WHERE s.professor_id = ?
        GROUP BY s.id, s.session_name, s.created_at, s.end_time
        ORDER BY s.created_at DESC
    ");
    $stmt->execute([$professor_id]);
    $session_stats = $stmt->fetchAll();
    
} catch (PDOException $e) {
    $error = "Database error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Professor Dashboard - QR Attendance</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <i class="fas fa-qrcode text-indigo-600 text-2xl mr-3"></i>
                    <h1 class="text-xl font-bold text-gray-800">QR Attendance System</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-700">Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                    <a href="logout.php" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition-colors">
                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-blue-500 rounded-full">
                        <i class="fas fa-calendar text-white text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-gray-500 text-sm">Total Sessions</h3>
                        <p class="text-2xl font-bold text-gray-800"><?php echo count($sessions); ?></p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-green-500 rounded-full">
                        <i class="fas fa-check-circle text-white text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-gray-500 text-sm">Total Attendance</h3>
                        <p class="text-2xl font-bold text-gray-800"><?php echo array_sum(array_column($session_stats, 'total_attendance')); ?></p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-purple-500 rounded-full">
                        <i class="fas fa-user-check text-white text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-gray-500 text-sm">Present Students</h3>
                        <p class="text-2xl font-bold text-gray-800"><?php echo array_sum(array_column($session_stats, 'present_count')); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Create Session Button -->
        <div class="mb-6">
            <button onclick="showCreateSessionModal()" class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition-colors">
                <i class="fas fa-plus mr-2"></i>Create New Session
            </button>
        </div>

        <!-- Sessions List -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-medium text-gray-800">My Sessions</h2>
            </div>
            <div class="p-6">
                <?php if (empty($session_stats)): ?>
                    <p class="text-gray-500 text-center py-4">No sessions found. Create your first session to get started.</p>
                <?php else: ?>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Session Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Expires</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Attendance</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">QR Code</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php foreach ($session_stats as $session): ?>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            <?php echo htmlspecialchars($session['session_name']); ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <?php echo date('M j, Y H:i', strtotime($session['created_at'])); ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <?php echo date('M j, Y H:i', strtotime($session['end_time'])); ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <?php echo $session['present_count']; ?>/<?php echo $session['total_attendance']; ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <a href="qr_code.php?token=<?php echo urlencode($session['qr_token']); ?>" target="_blank" class="text-indigo-600 hover:text-indigo-900">
                                                <i class="fas fa-qrcode"></i> View QR
                                            </a>
                                            <br>
                                            <small class="text-gray-400"><?php echo substr($session['qr_token'], 0, 8); ?>...</small>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <a href="session_details.php?id=<?php echo $session['id']; ?>" class="text-indigo-600 hover:text-indigo-900 mr-3">View Details</a>
                                            <button onclick="deleteSession(<?php echo $session['id']; ?>)" class="text-red-600 hover:text-red-900">Delete</button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Create Session Modal -->
    <div id="createSessionModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-lg bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Create New Session</h3>
                <form id="createSessionForm">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Session Name</label>
                        <input type="text" name="session_name" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <textarea name="description" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">End Time</label>
                        <input type="datetime-local" name="end_time" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="hideCreateSessionModal()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">Cancel</button>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">Create Session</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function showCreateSessionModal() {
            document.getElementById('createSessionModal').classList.remove('hidden');
        }

        function hideCreateSessionModal() {
            document.getElementById('createSessionModal').classList.add('hidden');
        }

        document.getElementById('createSessionForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            try {
                const response = await fetch('create_session.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    hideCreateSessionModal();
                    // Show QR code immediately
                    const qrUrl = `qr_code.php?token=${result.qr_token}`;
                    window.open(qrUrl, '_blank');
                    location.reload();
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                alert('Error: ' + error.message);
            }
        });

        function deleteSession(sessionId) {
            if (confirm('Are you sure you want to delete this session?')) {
                // Implement delete functionality
                console.log('Delete session:', sessionId);
            }
        }
    </script>
</body>
</html>
