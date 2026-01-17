<?php
require_once 'config.php';

$token = $_GET['token'] ?? '';

if (empty($token)) {
    die('Token is required');
}

// Generate QR code without session validation
include_once 'php/qrcode.php';

$qrData = "session:" . $token;
QRCode::png($qrData);
?>
