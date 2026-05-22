<?php
// app/Views/doctor/vaccination_form.php
$pageTitle = 'Ajouter Vaccination'; $activePage = 'children';
require_once __DIR__ . '/../shared/header.php'; ?>
<div class="card" style="max-width:700px">
  <div class="card-header">
    <div><div class="card-title">Ajouter une vaccination</div>
    <div style="font-size:13px;color:var(--text3);margin-top:4px">Patient: <strong><?= htmlspecialchars($child['full_name']) ?></strong></div></div>
    <a href="<?= APP_URL ?>/children/<?= $child['id'] ?>" class="btn btn-secondary btn-sm">← Retour</a>
  </div>
  <form method="POST" action="<?= APP_URL ?>/doctor/vaccination/store" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
    <input type="hidden" name="child_id" value="<?= $child['id'] ?>">
    <div class="form-grid">
      <div class="form-group">
        <label class="form-label">Nom du vaccin *</label>
        <input type="text" name="vaccine_name" class="form-control" required placeholder="ex: BCG, Pentavalent...">
      </div>
      <div class="form-group">
        <label class="form-label">Type</label>
        <select name="vaccine_type" class="form-control">
          <option value="obligatoire">Obligatoire</option>
          <option value="recommande">Recommandé</option>
          <option value="autre">Autre</option>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Date prévue *</label>
        <input type="date" name="scheduled_date" class="form-control" required value="<?= date('Y-m-d') ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Date réalisée</label>
        <input type="date" name="done_date" class="form-control">
      </div>
      <div class="form-group">
        <label class="form-label">Statut</label>
        <select name="status" class="form-control">
          <option value="a_faire">À faire</option>
          <option value="realise">Réalisé</option>
          <option value="retarde">Retardé</option>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Numéro de lot</label>
        <input type="text" name="lot_number" class="form-control" placeholder="ex: LOT-2024-001">
      </div>
    </div>
    <div class="form-group">
      <label class="form-label">Administrateur / Infirmier(e)</label>
      <input type="text" name="administrator" class="form-control">
    </div>
    <div class="form-group">
      <label class="form-label">Certificat vaccinal (PDF/image)</label>
      <input type="file" name="certificate" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
    </div>
    <div class="form-group">
      <label class="form-label">Notes</label>
      <textarea name="notes" class="form-control" rows="2"></textarea>
    </div>
    <button type="submit" class="btn btn-primary">💉 Enregistrer</button>
  </form>
</div>
<?php require_once __DIR__ . '/../shared/footer.php'; ?>
