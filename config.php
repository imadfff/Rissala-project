<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'chahra_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// Session configuration (must be set before session starts)
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    ini_set('session.cookie_secure', 0); // Set to 1 if using HTTPS
    session_start();
}

// Create database connection
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Helper function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Helper function to check user role
function hasRole($role) {
    return isset($_SESSION['role']) && $_SESSION['role'] === $role;
}

// Helper function to redirect if not logged in
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

// Helper function to redirect if wrong role
function requireRole($role) {
    requireLogin();
    if (!hasRole($role)) {
        if ($_SESSION['role'] === 'PROFESSOR') {
            header('Location: professor_dashboard.php');
        } else {
            header('Location: student_dashboard.php');
        }
        exit;
    }
}
?>
