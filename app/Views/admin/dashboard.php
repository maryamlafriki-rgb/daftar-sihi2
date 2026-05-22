<?php $pageTitle = 'Tableau de bord Admin'; $activePage = 'dashboard'; ?>
<?php require_once __DIR__ . '/../shared/header.php'; ?>

<!-- ALERTE COMPTES EN ATTENTE -->
<?php if ($stats['pending'] > 0): ?>
<div style="background:#FFF8E1;border:1.5px solid #FFB300;border-radius:12px;padding:16px 20px;margin-bottom:20px;display:flex;align-items:center;justify-content:space-between;gap:16px">
  <div style="display:flex;align-items:center;gap:12px">
    <span style="font-size:28px">⏳</span>
    <div>
      <div style="font-weight:700;font-size:15px;color:#E65100"><?= $stats['pending'] ?> compte(s) en attente de validation</div>
      <div style="font-size:13px;color:#F57C00;margin-top:2px">Des utilisateurs attendent votre approbation pour accéder au système.</div>
    </div>
  </div>
  <a href="<?= APP_URL ?>/admin/users?status=pending" class="btn btn-orange" style="white-space:nowrap">Voir les demandes</a>
</div>
<?php endif; ?>

<!-- STATS -->
<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-icon" style="background:#E8F5E9">👶</div>
    <div><div class="stat-val"><?= $stats['children'] ?></div><div class="stat-label">Dossiers Enfants</div></div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:#E3F2FD">🩺</div>
    <div><div class="stat-val"><?= $stats['users']['doctor'] ?? 0 ?></div><div class="stat-label">Médecins</div></div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:#F3E5F5">🏫</div>
    <div><div class="stat-val"><?= $stats['users']['school'] ?? 0 ?></div><div class="stat-label">Écoles</div></div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:<?= $stats['pending'] > 0 ? '#FFF8E1' : '#F5F5F5' ?>">
      <?= $stats['pending'] > 0 ? '⏳' : '✅' ?>
    </div>
    <div>
      <div class="stat-val" style="color:<?= $stats['pending'] > 0 ? '#E65100' : '#2E7D32' ?>"><?= $stats['pending'] ?></div>
      <div class="stat-label">En attente</div>
    </div>
  </div>
</div>

<div class="section-row">
  <!-- Comptes en attente -->
  <div class="card">
    <div class="card-header">
      <div class="card-title">⏳ Demandes en attente</div>
      <a href="<?= APP_URL ?>/admin/users?status=pending" class="btn btn-secondary btn-sm">Voir tout</a>
    </div>
    <?php if (empty($pendingUsers)): ?>
    <div style="text-align:center;padding:28px;color:var(--text3)">✅ Aucune demande en attente</div>
    <?php else: ?>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Utilisateur</th><th>Rôle</th><th>Inscription</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach (array_slice($pendingUsers, 0, 5) as $u): ?>
        <tr>
          <td>
            <div style="font-weight:600"><?= htmlspecialchars($u['full_name']) ?></div>
            <div style="font-size:11px;color:var(--text3)"><?= htmlspecialchars($u['email']) ?></div>
            <?php if ($u['school_name']): ?>
            <div style="font-size:11px;color:var(--blue)">🏫 <?= htmlspecialchars($u['school_name']) ?></div>
            <?php endif; ?>
          </td>
          <td><span class="badge badge-gray"><?= roleLabel($u['role']) ?></span></td>
          <td style="font-size:12px;color:var(--text3)"><?= formatDate($u['created_at']) ?></td>
          <td>
            <div style="display:flex;gap:6px;flex-wrap:wrap">
              <form method="POST" action="<?= APP_URL ?>/admin/users/<?= $u['id'] ?>/approve" style="display:inline">
                <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                <button type="submit" class="btn btn-secondary btn-sm" title="Approuver">✅</button>
              </form>
              <button onclick="openRejectModal(<?= $u['id'] ?>, '<?= htmlspecialchars(addslashes($u['full_name'])) ?>')"
                      class="btn btn-red btn-sm" title="Refuser">❌</button>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>

  <!-- Derniers dossiers -->
  <div class="card">
    <div class="card-header">
      <div class="card-title">📋 Derniers dossiers créés</div>
      <a href="<?= APP_URL ?>/children" class="btn btn-secondary btn-sm">Voir tout</a>
    </div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Enfant</th><th>ID Médical</th><th>Âge</th></tr></thead>
        <tbody>
        <?php foreach ($recentChildren as $c): ?>
        <tr>
          <td><a href="<?= APP_URL ?>/children/<?= $c['id'] ?>" style="font-weight:600;color:var(--green);text-decoration:none"><?= htmlspecialchars($c['full_name']) ?></a></td>
          <td><code style="font-size:11px;background:#F5F5F5;padding:2px 6px;border-radius:4px"><?= $c['medical_id'] ?></code></td>
          <td style="font-size:12px"><?= calculateAge($c['birth_date']) ?></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Actions rapides -->
<div class="card">
  <div class="card-title" style="margin-bottom:14px">Actions rapides</div>
  <div style="display:flex;gap:10px;flex-wrap:wrap">
    <a href="<?= APP_URL ?>/children/create"       class="btn btn-primary">➕ Nouveau dossier</a>
    <a href="<?= APP_URL ?>/admin/users/create"     class="btn btn-blue">👤 Créer utilisateur</a>
    <a href="<?= APP_URL ?>/admin/schools"          class="btn btn-secondary">🏫 Gérer les écoles</a>
    <a href="<?= APP_URL ?>/admin/users?status=pending" class="btn btn-orange">⏳ Demandes (<?= $stats['pending'] ?>)</a>
  </div>
</div>

<!-- Modal refus -->
<div id="rejectModal" style="display:none;position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,.5);z-index:999;align-items:center;justify-content:center">
  <div style="background:#fff;border-radius:16px;padding:28px;max-width:420px;width:90%;margin:0 auto">
    <div style="font-family:var(--font-head);font-weight:800;font-size:18px;margin-bottom:6px">❌ Refuser le compte</div>
    <div id="rejectUserName" style="font-size:13px;color:var(--text3);margin-bottom:20px"></div>
    <form method="POST" id="rejectForm">
      <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
      <div class="form-group">
        <label class="form-label">Raison du refus (optionnel)</label>
        <textarea name="reason" class="form-control" rows="3" placeholder="ex: Informations insuffisantes, compte doublon..."></textarea>
      </div>
      <div style="display:flex;gap:10px;margin-top:14px">
        <button type="submit" class="btn btn-red" style="flex:1">Confirmer le refus</button>
        <button type="button" onclick="closeRejectModal()" style="flex:1;padding:11px;background:#F5F5F5;border:none;border-radius:10px;cursor:pointer;font-weight:600">Annuler</button>
      </div>
    </form>
  </div>
</div>

<script>
function openRejectModal(id, name) {
  document.getElementById('rejectForm').action = '<?= APP_URL ?>/admin/users/' + id + '/reject';
  document.getElementById('rejectUserName').textContent = 'Utilisateur : ' + name;
  document.getElementById('rejectModal').style.display = 'flex';
}
function closeRejectModal() {
  document.getElementById('rejectModal').style.display = 'none';
}
</script>

<?php require_once __DIR__ . '/../shared/footer.php'; ?>
