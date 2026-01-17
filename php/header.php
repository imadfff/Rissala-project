<?php
require_once __DIR__ . '/helpers.php';
ensure_logged_in();
if (defined('REQUIRE_ADMIN') && REQUIRE_ADMIN) {
    ensure_admin();
}
$user = current_user();
$current = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Absences | <?= ucfirst(str_replace('.php', '', $current)) ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="main-shell">
    <aside class="sidebar">
        <h1>Absences+</h1>
        <nav>
            <a href="dashboard.php" class="<?= $current === 'dashboard.php' ? 'active' : '' ?>">Dashboard</a>
            <a href="students.php" class="<?= $current === 'students.php' ? 'active' : '' ?>">Étudiants</a>
            <a href="groups.php" class="<?= $current === 'groups.php' ? 'active' : '' ?>">Groupes</a>
            <a href="sessions.php" class="<?= $current === 'sessions.php' ? 'active' : '' ?>">Séances & QR</a>
            <a href="attendance.php" class="<?= $current === 'attendance.php' ? 'active' : '' ?>">Historique</a>
            <a href="scan.php" class="<?= $current === 'scan.php' ? 'active' : '' ?>">Scanner</a>
        </nav>
    </aside>
    <main class="content">
        <div class="topbar">
            <div>
                <h2><?= htmlspecialchars($user['name']) ?></h2>
                <p style="color:var(--muted);font-size:0.9rem;">Rôle : <?= $user['role'] ?></p>
            </div>
            <div>
                <a href="logout.php"><button class="ghost">Déconnexion</button></a>
            </div>
        </div>
