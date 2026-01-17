<?php
require_once __DIR__ . '/php/header.php';
require_once __DIR__ . '/php/repositories.php';
$conn = get_db_connection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $label = sanitize($_POST['label'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $id = isset($_POST['id']) ? (int)$_POST['id'] : null;

    if ($action === 'create' && $label) {
        create_group($conn, $label, $description ?: null);
        set_flash('Groupe créé.');
    } elseif ($action === 'update' && $id) {
        update_group($conn, $id, $label, $description ?: null);
        set_flash('Groupe mis à jour.');
    } elseif ($action === 'delete' && $id) {
        delete_group($conn, $id);
        set_flash('Groupe supprimé.');
    }
    header('Location: groups.php');
    exit;
}

$groups = get_groups($conn);
$flash = consume_flash();
?>
<div class="card">
    <div class="topbar" style="margin-bottom:0;">
        <h3>Créer un groupe</h3>
    </div>
    <?php if ($flash): ?>
        <div class="flash <?= $flash['type'] ?>"><?= $flash['message'] ?></div>
    <?php endif; ?>
    <form method="post">
        <input type="hidden" name="action" value="create">
        <input type="text" name="label" placeholder="Nom du groupe" required>
        <textarea name="description" placeholder="Description (optionnel)"></textarea>
        <button class="primary" type="submit">Ajouter</button>
    </form>
</div>

<div class="card" style="margin-top:32px;">
    <div class="topbar" style="margin-bottom:0;">
        <h3>Groupes existants</h3>
    </div>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($groups as $group): ?>
                <tr>
                    <td><?= htmlspecialchars($group['label']) ?></td>
                    <td><?= htmlspecialchars($group['description'] ?? '-') ?></td>
                    <td>
                        <details>
                            <summary>Modifier</summary>
                            <form method="post" style="margin-top:12px;">
                                <input type="hidden" name="action" value="update">
                                <input type="hidden" name="id" value="<?= $group['id'] ?>">
                                <input type="text" name="label" value="<?= htmlspecialchars($group['label']) ?>" required>
                                <textarea name="description"><?= htmlspecialchars($group['description'] ?? '') ?></textarea>
                                <button class="primary" type="submit">Sauvegarder</button>
                            </form>
                        </details>
                        <form method="post" onsubmit="return confirm('Supprimer ce groupe ?');" style="margin-top:12px;">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $group['id'] ?>">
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
