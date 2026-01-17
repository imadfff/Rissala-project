<?php
require_once __DIR__ . '/php/header.php';
require_once __DIR__ . '/php/repositories.php';
$conn = get_db_connection();
$sessions = get_sessions($conn);
?>
<div class="card">
    <h3>Scanner une présence</h3>
    <p style="color:var(--muted);margin-bottom:12px;">Sélectionnez la séance en cours puis présentez le QR étudiant ou saisissez son token.</p>
    <form id="scanForm" method="post" action="php/scan_handler.php" style="display:grid;gap:12px;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));align-items:flex-start;">
        <div style="display:flex;flex-direction:column;gap:8px;width:100%;">
            <label for="sessionSelect" style="color:var(--muted);font-size:0.85rem;">Séance</label>
            <select name="session_id" id="sessionSelect" required>
                <option value="">Choisir une séance</option>
                <?php foreach ($sessions as $session): ?>
                    <option value="<?= $session['id'] ?>"><?= htmlspecialchars($session['group_label']) ?> - <?= htmlspecialchars($session['session_date']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div style="display:flex;flex-direction:column;gap:8px;width:100%;">
            <label for="studentToken" style="color:var(--muted);font-size:0.85rem;">Token étudiant</label>
            <input type="text" name="student_token" id="studentToken" placeholder="Se remplit automatiquement après scan" required>
        </div>
        <button class="primary" type="submit">Enregistrer</button>
    </form>
    <div class="qr-preview" style="margin-top:20px;width:100%;">
        <div id="scanStatus" style="color:var(--muted);">En attente du flux vidéo...</div>
        <video id="videoPreview" autoplay playsinline></video>
        <canvas id="scanCanvas" hidden></canvas>
    </div>
</div>
<?php include __DIR__ . '/php/footer.php'; ?>
