<?php
// ── CHILD CREATE FORM ─────────────────────────────────────
// app/Views/admin/child_form.php
$pageTitle = 'Nouveau Dossier Enfant'; $activePage = 'children';
require_once __DIR__ . '/../shared/header.php'; ?>
<div class="card" style="max-width:800px">
  <div class="card-header"><div class="card-title">Créer un dossier enfant</div></div>
  <form method="POST" action="<?= APP_URL ?>/children/store">
    <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
    <div style="margin-bottom:16px;padding:12px 16px;background:var(--blue-pale);border-radius:var(--radius-sm);font-size:13px;color:var(--blue)">
      ℹ️ Le code d'accès parent et l'ID médical seront générés automatiquement.
    </div>
    <div style="font-weight:700;font-size:13px;color:var(--green);margin-bottom:12px;text-transform:uppercase;letter-spacing:.5px">Informations Enfant</div>
    <div class="form-grid">
      <div class="form-group">
        <label class="form-label">Nom complet *</label>
        <input type="text" name="full_name" class="form-control" required placeholder="Prénom Nom">
      </div>
      <div class="form-group">
        <label class="form-label">Date de naissance *</label>
        <input type="date" name="birth_date" class="form-control" required max="<?= date('Y-m-d') ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Genre</label>
        <select name="gender" class="form-control">
          <option value="male">Masculin</option>
          <option value="female">Féminin</option>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Groupe sanguin</label>
        <select name="blood_group" class="form-control">
          <option value="unknown">Inconnu</option>
          <?php foreach (['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg): ?>
          <option value="<?= $bg ?>"><?= $bg ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Poids de naissance (kg)</label>
        <input type="number" name="birth_weight" class="form-control" step="0.01" min="0" placeholder="ex: 3.25">
      </div>
      <div class="form-group">
        <label class="form-label">Taille de naissance (cm)</label>
        <input type="number" name="birth_height" class="form-control" step="0.1" min="0" placeholder="ex: 50">
      </div>
    </div>
    <div class="form-group">
      <label class="form-label">Lieu de naissance</label>
      <input type="text" name="birth_place" class="form-control" placeholder="Hôpital / Ville">
    </div>
    <div style="font-weight:700;font-size:13px;color:var(--green);margin:20px 0 12px;text-transform:uppercase;letter-spacing:.5px">Informations Parent / Tuteur</div>
    <div class="form-grid">
      <div class="form-group">
        <label class="form-label">Nom du parent</label>
        <input type="text" name="parent_name" class="form-control">
      </div>
      <div class="form-group">
        <label class="form-label">Téléphone</label>
        <input type="tel" name="parent_phone" class="form-control" placeholder="06XXXXXXXX">
      </div>
      <div class="form-group">
        <label class="form-label">Email parent</label>
        <input type="email" name="parent_email" class="form-control">
      </div>
    </div>
    <div class="form-group">
      <label class="form-label">Adresse</label>
      <input type="text" name="address" class="form-control">
    </div>
    <div class="form-group">
      <label class="form-label">Notes</label>
      <textarea name="notes" class="form-control" rows="2"></textarea>
    </div>
    <div style="display:flex;gap:10px;margin-top:8px">
      <button type="submit" class="btn btn-primary">✅ Créer le dossier</button>
      <a href="<?= APP_URL ?>/children" class="btn btn-secondary">Annuler</a>
    </div>
  </form>
</div>
<?php require_once __DIR__ . '/../shared/footer.php'; ?>
