<?php
// app/Views/doctor/consultation_form.php
$pageTitle = 'Nouvelle Consultation'; $activePage = 'children';
require_once __DIR__ . '/../shared/header.php'; ?>
<div class="card" style="max-width:820px">
  <div class="card-header">
    <div>
      <div class="card-title">Nouvelle consultation</div>
      <div style="font-size:13px;color:var(--text3);margin-top:4px">Patient: <strong><?= htmlspecialchars($child['full_name']) ?></strong> — <?= $child['medical_id'] ?></div>
    </div>
    <a href="<?= APP_URL ?>/children/<?= $child['id'] ?>" class="btn btn-secondary btn-sm">← Retour</a>
  </div>
  <form method="POST" action="<?= APP_URL ?>/doctor/consultation/store" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
    <input type="hidden" name="child_id" value="<?= $child['id'] ?>">
    <div class="form-grid">
      <div class="form-group">
        <label class="form-label">Date de consultation *</label>
        <input type="date" name="consult_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
      </div>
      <div class="form-group">
        <label class="form-label">Type de consultation</label>
        <select name="consult_type" class="form-control">
          <option value="generaliste">Généraliste</option>
          <option value="specialiste">Spécialiste</option>
          <option value="urgence">Urgence</option>
          <option value="suivi">Suivi</option>
        </select>
      </div>
    </div>
    <div class="form-group">
      <label class="form-label">Symptômes</label>
      <textarea name="symptoms" class="form-control" rows="2" placeholder="Décrire les symptômes..."></textarea>
    </div>
    <div class="form-group">
      <label class="form-label">Diagnostic *</label>
      <textarea name="diagnosis" class="form-control" rows="3" required placeholder="Diagnostic médical..."></textarea>
    </div>
    <div class="form-group">
      <label class="form-label">Traitement prescrit</label>
      <textarea name="treatment" class="form-control" rows="3" placeholder="Médicaments, posologie..."></textarea>
    </div>
    <div style="font-weight:700;font-size:12px;color:var(--green);margin-bottom:12px;text-transform:uppercase">Mesures lors de la consultation</div>
    <div class="form-grid-3">
      <div class="form-group">
        <label class="form-label">Poids (kg)</label>
        <input type="number" name="weight" class="form-control" step="0.01" min="0" placeholder="ex: 12.5">
      </div>
      <div class="form-group">
        <label class="form-label">Taille (cm)</label>
        <input type="number" name="height" class="form-control" step="0.1" min="0" placeholder="ex: 85">
      </div>
      <div class="form-group">
        <label class="form-label">Température (°C)</label>
        <input type="number" name="temperature" class="form-control" step="0.1" min="35" max="42" placeholder="ex: 37.5">
      </div>
    </div>
    <div class="form-grid">
      <div class="form-group">
        <label class="form-label">Date de suivi</label>
        <input type="date" name="follow_up_date" class="form-control" min="<?= date('Y-m-d') ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Ordonnance (PDF/image)</label>
        <input type="file" name="prescription" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
      </div>
    </div>
    <div class="form-group">
      <label class="form-label">Notes</label>
      <textarea name="notes" class="form-control" rows="2"></textarea>
    </div>
    <button type="submit" class="btn btn-primary">📋 Enregistrer la consultation</button>
  </form>
</div>
<?php require_once __DIR__ . '/../shared/footer.php'; ?>
