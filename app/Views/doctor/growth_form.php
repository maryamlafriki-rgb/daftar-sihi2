<?php
// app/Views/doctor/growth_form.php
$pageTitle = 'Mesures de Croissance'; $activePage = 'children';
require_once __DIR__ . '/../shared/header.php'; ?>
<div class="card" style="max-width:600px">
  <div class="card-header">
    <div><div class="card-title">Enregistrer mesures de croissance</div>
    <div style="font-size:13px;color:var(--text3);margin-top:4px">Patient: <strong><?= htmlspecialchars($child['full_name']) ?></strong></div></div>
    <a href="<?= APP_URL ?>/children/<?= $child['id'] ?>" class="btn btn-secondary btn-sm">← Retour</a>
  </div>
  <form method="POST" action="<?= APP_URL ?>/doctor/growth/store">
    <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
    <input type="hidden" name="child_id" value="<?= $child['id'] ?>">
    <div class="form-group">
      <label class="form-label">Date de mesure *</label>
      <input type="date" name="record_date" class="form-control" required value="<?= date('Y-m-d') ?>">
    </div>
    <div class="form-grid">
      <div class="form-group">
        <label class="form-label">Poids (kg) *</label>
        <input type="number" name="weight" class="form-control" step="0.01" min="0" required placeholder="ex: 12.5">
      </div>
      <div class="form-group">
        <label class="form-label">Taille (cm) *</label>
        <input type="number" name="height" class="form-control" step="0.1" min="0" required placeholder="ex: 85.0">
      </div>
    </div>
    <div class="form-group">
      <label class="form-label">Tour de tête (cm)</label>
      <input type="number" name="head_circ" class="form-control" step="0.1" min="0" placeholder="ex: 47">
    </div>
    <div class="form-group">
      <label class="form-label">Notes</label>
      <textarea name="notes" class="form-control" rows="2"></textarea>
    </div>
    <button type="submit" class="btn btn-primary">📏 Enregistrer les mesures</button>
  </form>
</div>
<?php require_once __DIR__ . '/../shared/footer.php'; ?>
