<?php
// app/Views/shared/children_list.php
$pageTitle = 'Dossiers Enfants'; $activePage = 'children';
require_once __DIR__ . '/header.php'; ?>
<div class="card">
  <div class="card-header">
    <div class="card-title">Tous les dossiers (<?= count($children) ?>)</div>
    <?php if (hasRole('admin','hospital_staff')): ?>
    <a href="<?= APP_URL ?>/children/create" class="btn btn-primary">➕ Nouveau dossier</a>
    <?php endif; ?>
  </div>
  <div style="margin-bottom:14px">
    <input type="text" id="searchInput" class="form-control" placeholder="🔍  Rechercher par nom, ID médical..." style="max-width:340px">
  </div>
  <div class="table-wrap">
    <table id="childrenTable">
      <thead><tr><th>Enfant</th><th>ID Médical</th><th>Date naissance</th><th>Âge</th><th>Groupe sanguin</th><th>Créé par</th><th>Action</th></tr></thead>
      <tbody>
      <?php foreach ($children as $c): ?>
      <tr>
        <td>
          <div style="display:flex;align-items:center;gap:10px">
            <div style="width:32px;height:32px;border-radius:50%;background:<?= $c['gender']==='male'?'var(--blue-pale)':'#FCE4EC' ?>;display:flex;align-items:center;justify-content:center;font-size:16px"><?= $c['gender']==='male'?'👦':'👧' ?></div>
            <div>
              <div style="font-weight:600;color:var(--text)"><?= htmlspecialchars($c['full_name']) ?></div>
              <div style="font-size:11px;color:var(--text3)"><?= $c['parent_name'] ? htmlspecialchars($c['parent_name']) : 'Parent non lié' ?></div>
            </div>
          </div>
        </td>
        <td><code style="font-size:12px;background:#F5F5F5;padding:2px 6px;border-radius:4px"><?= $c['medical_id'] ?></code></td>
        <td><?= formatDate($c['birth_date']) ?></td>
        <td style="font-size:13px"><?= calculateAge($c['birth_date']) ?></td>
        <td><span class="badge badge-gray"><?= $c['blood_group'] ?></span></td>
        <td style="font-size:12px;color:var(--text3)"><?= htmlspecialchars($c['created_by_name'] ?? '—') ?></td>
        <td><a href="<?= APP_URL ?>/children/<?= $c['id'] ?>" class="btn btn-blue btn-sm">Voir dossier</a></td>
      </tr>
      <?php endforeach; ?>
      <?php if (empty($children)): ?>
      <tr><td colspan="7" style="text-align:center;color:var(--text3);padding:32px">Aucun dossier enregistré</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<script>
document.getElementById('searchInput').addEventListener('input', function() {
  const q = this.value.toLowerCase();
  document.querySelectorAll('#childrenTable tbody tr').forEach(row => {
    row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
  });
});
</script>
<?php require_once __DIR__ . '/footer.php'; ?>
