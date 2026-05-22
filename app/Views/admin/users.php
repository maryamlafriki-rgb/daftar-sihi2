<?php $pageTitle = 'Gestion des Utilisateurs'; $activePage = 'users'; ?>
<?php require_once __DIR__ . '/../shared/header.php'; ?>

<!-- Filtres -->
<div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:18px;align-items:center">
  <a href="<?= APP_URL ?>/admin/users" class="btn <?= !isset($_GET['status']) && !isset($_GET['role']) ? 'btn-primary' : 'btn-secondary' ?> btn-sm">Tous</a>
  <a href="<?= APP_URL ?>/admin/users?status=pending"  class="btn <?= ($_GET['status']??'')=='pending'  ? 'btn-orange'   : 'btn-secondary' ?> btn-sm">⏳ En attente</a>
  <a href="<?= APP_URL ?>/admin/users?status=approved" class="btn <?= ($_GET['status']??'')=='approved' ? 'btn-secondary' : 'btn-secondary' ?> btn-sm">✅ Approuvés</a>
  <a href="<?= APP_URL ?>/admin/users?status=rejected" class="btn <?= ($_GET['status']??'')=='rejected' ? 'btn-red'       : 'btn-secondary' ?> btn-sm">❌ Refusés</a>
  <span style="width:1px;height:24px;background:var(--border);margin:0 4px"></span>
  <a href="<?= APP_URL ?>/admin/users?role=hospital_staff" class="btn <?= ($_GET['role']??'')=='hospital_staff' ? 'btn-orange' : 'btn-secondary' ?> btn-sm">🏥 Personnel Hospitalier</a>
  <a href="<?= APP_URL ?>/admin/users?role=doctor"         class="btn <?= ($_GET['role']??'')=='doctor'         ? 'btn-blue'   : 'btn-secondary' ?> btn-sm">🩺 Médecins</a>
  <a href="<?= APP_URL ?>/admin/users?role=parent"         class="btn <?= ($_GET['role']??'')=='parent'         ? 'btn-secondary' : 'btn-secondary' ?> btn-sm">👨‍👩‍👧 Parents</a>
  <a href="<?= APP_URL ?>/admin/users?role=school"         class="btn <?= ($_GET['role']??'')=='school'         ? 'btn-secondary' : 'btn-secondary' ?> btn-sm">🏫 Écoles</a>
  <div style="margin-left:auto">
    <a href="<?= APP_URL ?>/admin/users/create" class="btn btn-primary">➕ Créer utilisateur</a>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <div class="card-title">Utilisateurs (<?= count($users) ?>)</div>
    <input type="text" id="searchInput" class="form-control" placeholder="🔍 Rechercher..." style="max-width:240px">
  </div>
  <div class="table-wrap">
    <table id="usersTable">
      <thead>
        <tr><th>Utilisateur</th><th>Email</th><th>Rôle</th><th>École / Spécialité</th><th>Statut</th><th>Inscription</th><th>Actions</th></tr>
      </thead>
      <tbody>
      <?php foreach ($users as $u): ?>
      <tr>
        <td>
          <div style="display:flex;align-items:center;gap:10px">
            <div style="width:34px;height:34px;border-radius:50%;background:var(--green-pale);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;color:var(--green);flex-shrink:0"><?= strtoupper(substr($u['full_name'],0,1)) ?></div>
            <div style="font-weight:600;font-size:13px"><?= htmlspecialchars($u['full_name']) ?></div>
          </div>
        </td>
        <td style="font-size:12px;color:var(--text2)"><?= htmlspecialchars($u['email']) ?></td>
        <td>
          <?php $rc=['admin'=>'badge-red','hospital_staff'=>'badge-orange','doctor'=>'badge-blue','parent'=>'badge-green','school'=>'badge-purple']; ?>
          <span class="badge <?= $rc[$u['role']] ?? 'badge-gray' ?>"><?= roleLabel($u['role']) ?></span>
        </td>
        <td style="font-size:12px;color:var(--text3)">
          <?= htmlspecialchars($u['school_name'] ?? $u['specialty'] ?? '—') ?>
          <?php if ($u['school_city']): ?><br><span style="font-size:11px"><?= htmlspecialchars($u['school_city']) ?></span><?php endif; ?>
        </td>
        <td>
          <?php
          $sBadge = ['pending'=>'badge-orange','approved'=>'badge-green','rejected'=>'badge-red'];
          $sLabel = ['pending'=>'⏳ En attente','approved'=>'✅ Approuvé','rejected'=>'❌ Refusé'];
          ?>
          <span class="badge <?= $sBadge[$u['status']] ?>"><?= $sLabel[$u['status']] ?></span>
          <?php if ($u['rejected_reason']): ?>
          <div style="font-size:10px;color:var(--red);margin-top:2px" title="<?= htmlspecialchars($u['rejected_reason']) ?>">
            <?= htmlspecialchars(substr($u['rejected_reason'],0,30)) ?>...
          </div>
          <?php endif; ?>
        </td>
        <td style="font-size:11px;color:var(--text3)"><?= formatDate($u['created_at']) ?></td>
        <td>
          <div style="display:flex;gap:5px;flex-wrap:wrap">
            <?php if ($u['status'] === 'pending'): ?>
            <form method="POST" action="<?= APP_URL ?>/admin/users/<?= $u['id'] ?>/approve" style="display:inline">
              <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
              <button class="btn btn-secondary btn-sm" title="Approuver">✅ Approuver</button>
            </form>
            <button onclick="openRejectModal(<?= $u['id'] ?>, '<?= htmlspecialchars(addslashes($u['full_name'])) ?>')"
                    class="btn btn-red btn-sm">❌ Refuser</button>
            <?php elseif ($u['status'] === 'approved' && $u['id'] !== currentUser()['id']): ?>
            <form method="POST" action="<?= APP_URL ?>/admin/users/<?= $u['id'] ?>/toggle" style="display:inline">
              <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
              <button class="btn btn-sm <?= $u['is_active'] ? 'btn-red' : 'btn-secondary' ?>">
                <?= $u['is_active'] ? 'Désactiver' : 'Activer' ?>
              </button>
            </form>
            <?php elseif ($u['status'] === 'rejected'): ?>
            <form method="POST" action="<?= APP_URL ?>/admin/users/<?= $u['id'] ?>/approve" style="display:inline">
              <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
              <button class="btn btn-secondary btn-sm">↩️ Réapprouver</button>
            </form>
            <?php else: ?>
            <span style="font-size:11px;color:var(--text3)">Vous</span>
            <?php endif; ?>
          </div>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php if (empty($users)): ?>
      <tr><td colspan="7" style="text-align:center;padding:32px;color:var(--text3)">Aucun utilisateur</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal refus -->
<div id="rejectModal" style="display:none;position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,.5);z-index:999;align-items:center;justify-content:center">
  <div style="background:#fff;border-radius:16px;padding:28px;max-width:420px;width:90%">
    <div style="font-family:var(--font-head);font-weight:800;font-size:18px;margin-bottom:6px">❌ Refuser le compte</div>
    <div id="rejectUserName" style="font-size:13px;color:var(--text3);margin-bottom:20px"></div>
    <form method="POST" id="rejectForm">
      <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
      <div class="form-group">
        <label class="form-label">Raison du refus (optionnel)</label>
        <textarea name="reason" class="form-control" rows="3" placeholder="ex: Informations insuffisantes..."></textarea>
      </div>
      <div style="display:flex;gap:10px;margin-top:14px">
        <button type="submit" class="btn btn-red" style="flex:1;padding:11px">Confirmer le refus</button>
        <button type="button" onclick="closeRejectModal()" style="flex:1;padding:11px;background:#F5F5F5;border:none;border-radius:10px;cursor:pointer;font-weight:600;font-family:var(--font)">Annuler</button>
      </div>
    </form>
  </div>
</div>

<script>
document.getElementById('searchInput').addEventListener('input', function() {
  const q = this.value.toLowerCase();
  document.querySelectorAll('#usersTable tbody tr').forEach(r => {
    r.style.display = r.textContent.toLowerCase().includes(q) ? '' : 'none';
  });
});
function openRejectModal(id, name) {
  document.getElementById('rejectForm').action = '<?= APP_URL ?>/admin/users/' + id + '/reject';
  document.getElementById('rejectUserName').textContent = 'Utilisateur : ' + name;
  document.getElementById('rejectModal').style.display = 'flex';
}
function closeRejectModal() { document.getElementById('rejectModal').style.display = 'none'; }
</script>

<?php require_once __DIR__ . '/../shared/footer.php'; ?>
