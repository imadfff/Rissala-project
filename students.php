<?php
define('REQUIRE_ADMIN', true);
require_once __DIR__ . '/php/header.php';
require_once __DIR__ . '/php/repositories.php';
$conn = get_db_connection();
$groups = get_groups($conn);
$edit_id = isset($_GET['edit']) ? (int)$_GET['edit'] : null;
$edit_student = $edit_id ? get_student($conn, $edit_id) : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'create') {
        $first = sanitize($_POST['first_name'] ?? '');
        $last = sanitize($_POST['last_name'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $group_id = !empty($_POST['group_id']) ? (int)$_POST['group_id'] : null;
        if ($first && $last) {
            create_student($conn, $first, $last, $email ?: null, $group_id);
            set_flash('Étudiant ajouté.');
        }
    } elseif ($action === 'update') {
        $id = (int)$_POST['id'];
        $first = sanitize($_POST['first_name'] ?? '');
        $last = sanitize($_POST['last_name'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $group_id = !empty($_POST['group_id']) ? (int)$_POST['group_id'] : null;
        update_student($conn, $id, $first, $last, $email ?: null, $group_id);
        set_flash('Étudiant mis à jour.');
    } elseif ($action === 'delete') {
        $id = (int)$_POST['id'];
        delete_student($conn, $id);
        set_flash('Étudiant supprimé.', 'success');
    } elseif ($action === 'regen') {
        $id = (int)$_POST['id'];
        $token = generate_token(32);
        $stmt = $conn->prepare('UPDATE students SET qr_token = ? WHERE id = ?');
        $stmt->bind_param('si', $token, $id);
        $stmt->execute();
        set_flash('QR régénéré.');
    }
    header('Location: students.php');
    exit;
}

$students = get_students($conn);
$flash = consume_flash();
?>
<div class="card">
    <h3><?= $edit_student ? 'Modifier un étudiant' : 'Ajouter un étudiant' ?></h3>
    <?php if ($flash): ?>
        <div class="flash <?= $flash['type'] ?>"><?= $flash['message'] ?></div>
    <?php endif; ?>
    <form method="post">
        <input type="hidden" name="action" value="<?= $edit_student ? 'update' : 'create' ?>">
        <?php if ($edit_student): ?>
            <input type="hidden" name="id" value="<?= $edit_student['id'] ?>">
        <?php endif; ?>
        <div style="display:grid;gap:12px;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));">
            <input type="text" name="first_name" placeholder="Prénom" value="<?= htmlspecialchars($edit_student['first_name'] ?? '') ?>" required>
            <input type="text" name="last_name" placeholder="Nom" value="<?= htmlspecialchars($edit_student['last_name'] ?? '') ?>" required>
            <input type="email" name="email" placeholder="Email" value="<?= htmlspecialchars($edit_student['email'] ?? '') ?>">
            <select name="group_id">
                <option value="">Sans groupe</option>
                <?php foreach ($groups as $group): ?>
                    <option value="<?= $group['id'] ?>" <?= isset($edit_student['group_id']) && $edit_student['group_id'] == $group['id'] ? 'selected' : '' ?>><?= htmlspecialchars($group['label']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button class="primary" type="submit"><?= $edit_student ? 'Mettre à jour' : 'Ajouter' ?></button>
        <?php if ($edit_student): ?>
            <a href="students.php" class="ghost" style="margin-left:12px;">Annuler</a>
        <?php endif; ?>
    </form>
</div>

<div class="card" style="margin-top:32px;">
    <div class="topbar" style="margin-bottom:0;">
        <h3>Liste des étudiants</h3>
    </div>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Groupe</th>
                    <th>QR étudiant</th>
                    <th>Token</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($students as $student): ?>
                <tr>
                    <td><?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?></td>
                    <td><?= htmlspecialchars($student['email'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($student['group_label'] ?? '-') ?></td>
                    <td>
                        <div class="qr" data-qr-value="student:<?= $student['qr_token'] ?? '' ?>"></div>
                    </td>
                    <td style="font-family:monospace;font-size:0.8rem;"><?= htmlspecialchars($student['qr_token'] ?? '-') ?></td>
                    <td>
                        <div style="display:flex;flex-direction:column;gap:8px;">
                            <a href="students.php?edit=<?= $student['id'] ?>">Modifier</a>
                            <form method="post" onsubmit="return confirm('Régénérer le QR de cet étudiant ?');">
                                <input type="hidden" name="action" value="regen">
                                <input type="hidden" name="id" value="<?= $student['id'] ?>">
                                <button type="submit" class="ghost">Régénérer</button>
                            </form>
                            <form method="post" onsubmit="return confirm('Supprimer cet étudiant ?');">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= $student['id'] ?>">
                                <button type="submit" class="ghost" style="color:var(--danger);">Supprimer</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/php/footer.php'; ?>
