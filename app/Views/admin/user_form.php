<?php $pageTitle = 'Créer un Utilisateur'; $activePage = 'users'; ?>
<?php require_once __DIR__ . '/../shared/header.php'; ?>
<div class="card" style="max-width:640px">
  <div class="card-header">
    <div class="card-title">Créer un utilisateur (approuvé directement)</div>
    <a href="<?= APP_URL ?>/admin/users" class="btn btn-secondary btn-sm">← Retour</a>
  </div>
  <div style="background:var(--green-pale);border-radius:var(--radius-sm);padding:10px 14px;font-size:13px;color:var(--green);margin-bottom:18px">
    ℹ️ Les comptes créés par l'administrateur sont <strong>approuvés automatiquement</strong> sans passer par la validation.
  </div>
  <form method="POST" action="<?= APP_URL ?>/admin/users/store">
    <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
    <div class="form-grid">
      <div class="form-group">
        <label class="form-label">Nom complet *</label>
        <input type="text" name="full_name" class="form-control" required>
      </div>
      <div class="form-group">
        <label class="form-label">Email *</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <div class="form-group">
        <label class="form-label">Mot de passe *</label>
        <input type="password" name="password" class="form-control" required minlength="8" placeholder="Min. 8 caractères">
      </div>
      <div class="form-group">
        <label class="form-label">Rôle *</label>
        <select name="role" class="form-control" id="roleSelect" onchange="toggleFields()">
          <option value="parent">Parent</option>
          <option value="doctor">Médecin</option>
          <option value="hospital_staff">Personnel hospitalier</option>
          <option value="school">École</option>
          <option value="admin">Administrateur</option>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Téléphone</label>
        <input type="tel" name="phone" class="form-control" placeholder="06XXXXXXXX">
      </div>
      <div class="form-group" id="specialtyGroup" style="display:none">
        <label class="form-label">Spécialité</label>
        <input type="text" name="specialty" class="form-control" placeholder="Pédiatre, Généraliste...">
      </div>
    </div>
    <div id="schoolGroup" style="display:none">
      <div style="font-weight:700;font-size:12px;color:var(--blue);margin-bottom:12px;text-transform:uppercase">Informations École</div>
      <div class="form-grid">
        <div class="form-group">
          <label class="form-label">Nom de l'école *</label>
          <input type="text" name="school_name" class="form-control" placeholder="École Al Amal">
        </div>
        <div class="form-group">
          <label class="form-label">Ville</label>
          <input type="text" name="school_city" class="form-control" placeholder="Casablanca">
        </div>
      </div>
    </div>
    <div style="display:flex;gap:10px;margin-top:8px">
      <button type="submit" class="btn btn-primary">✅ Créer et approuver</button>
      <a href="<?= APP_URL ?>/admin/users" class="btn btn-secondary">Annuler</a>
    </div>
  </form>
</div>
<script>
function toggleFields() {
  const role = document.getElementById('roleSelect').value;
  document.getElementById('specialtyGroup').style.display = role === 'doctor' ? '' : 'none';
  document.getElementById('schoolGroup').style.display    = role === 'school'  ? '' : 'none';
}
</script>
<?php require_once __DIR__ . '/../shared/footer.php'; ?>
