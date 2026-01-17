<?php
require_once __DIR__ . '/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function current_user(): ?array {
    return $_SESSION['user'] ?? null;
}

function ensure_logged_in(): void {
    if (!current_user()) {
        header('Location: index.php');
        exit;
    }
}

function ensure_admin(): void {
    if (!current_user() || current_user()['role'] !== 'admin') {
        header('HTTP/1.1 403 Forbidden');
        echo 'Access denied';
        exit;
    }
}

function sanitize(string $value): string {
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

function generate_token(int $length = 32): string {
    return bin2hex(random_bytes(max(8, $length / 2)));
}

function hash_password(string $password): string {
    return hash('sha256', $password);
}

function verify_password(string $password, string $hash): bool {
    return hash_password($password) === $hash;
}

function set_flash(string $message, string $type = 'success'): void {
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

function consume_flash(): ?array {
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}
?>
