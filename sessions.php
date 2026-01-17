<?php
require_once __DIR__ . '/php/header.php';
require_once __DIR__ . '/php/repositories.php';
$conn = get_db_connection();
$groups = get_groups($conn);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'create') {
        $group_id = (int)($_POST['group_id'] ?? 0);
        $date = sanitize($_POST['session_date'] ?? '');
        $start = $_POST['start_time'] ?: null;
        $end = $_POST['end_time'] ?: null;
        if ($group_id && $date) {
            create_session($conn, $group_id, $date, $start, $end, current_user()['id']);
            set_flash('Séance créée.');
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        delete_session($conn, $id);
        set_flash('Séance supprimée.');
    }
    header('Location: sessions.php');
    exit;
}

$sessions = get_sessions($conn);
$flash = consume_flash();
?>
<div class="card">
    <h3>Planifier une séance</h3>
    <?php if ($flash): ?>
        <div class="flash <?= $flash['type'] ?>"><?= $flash['message'] ?></div>
    <?php endif; ?>
    <form method="post">
        <input type="hidden" name="action" value="create">
        <div style="display:grid;gap:12px;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));">
            <select name="group_id" required>
                <option value="">Sélectionner un groupe</option>
                <?php foreach ($groups as $group): ?>
                    <option value="<?= $group['id'] ?>"><?= htmlspecialchars($group['label']) ?></option>
                <?php endforeach; ?>
            </select>
            <input type="date" name="session_date" required>
            <input type="time" name="start_time">
            <input type="time" name="end_time">
        </div>
        <button class="primary" type="submit">Créer la séance</button>
    </form>
</div>

<div class="card" style="margin-top:32px;">
    <div class="topbar" style="margin-bottom:0;">
        <h3>Séances programmées</h3>
    </div>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Groupe</th>
                    <th>Date</th>
                    <th>Horaires</th>
                    <th>QR Séance</th>
                    <th>Token</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($sessions as $session): ?>
                <tr>
                    <td><?= htmlspecialchars($session['group_label']) ?></td>
                    <td><?= htmlspecialchars($session['session_date']) ?></td>
                    <td><?= htmlspecialchars(($session['start_time'] ?? '-') . ' / ' . ($session['end_time'] ?? '-')) ?></td>
                    <td>
                        <div class="qr" data-qr-value="session:<?= $session['qr_token'] ?>"></div>
                    </td>
                    <td style="font-family:monospace;font-size:0.85rem;">session:<?= $session['qr_token'] ?></td>
                    <td>
                        <form method="post" onsubmit="return confirm('Supprimer cette séance ?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $session['id'] ?>">
                            <button class="ghost" type="submit" style="color:var(--danger);">Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/php/footer.php'; ?>
