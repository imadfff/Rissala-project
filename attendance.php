<?php
require_once __DIR__ . '/php/header.php';
require_once __DIR__ . '/php/repositories.php';
$conn = get_db_connection();
$students = get_students($conn);
$filter = isset($_GET['student_id']) ? (int)$_GET['student_id'] : null;
$history = get_attendance_history($conn, $filter ?: null);
?>
<div class="card">
    <div class="topbar" style="margin-bottom:0;">
        <h3>Historique des présences</h3>
        <form method="get" style="display:flex;gap:12px;align-items:center;">
            <select name="student_id" onchange="this.form.submit()">
                <option value="">Tous les étudiants</option>
                <?php foreach ($students as $student): ?>
                    <option value="<?= $student['id'] ?>" <?= $filter === (int)$student['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <noscript><button class="primary" type="submit">Filtrer</button></noscript>
        </form>
    </div>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Étudiant</th>
                    <th>Groupe</th>
                    <th>Date</th>
                    <th>Enregistré le</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$history): ?>
                    <tr><td colspan="5">Aucun enregistrement.</td></tr>
                <?php else: ?>
                    <?php foreach ($history as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) ?></td>
                            <td><?= htmlspecialchars($row['group_label']) ?></td>
                            <td><?= htmlspecialchars($row['session_date']) ?></td>
                            <td><?= htmlspecialchars($row['marked_at']) ?></td>
                            <td><span class="badge <?= $row['status'] === 'present' ? 'success' : ($row['status'] === 'late' ? 'warning' : 'danger') ?>"><?= $row['status'] ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/php/footer.php'; ?>
