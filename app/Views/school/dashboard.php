<?php
// app/Views/school/dashboard.php
$pageTitle = 'Espace École'; $activePage = 'dashboard';
require_once __DIR__ . '/../shared/header.php'; ?>

<div style="background:linear-gradient(135deg,#1565C0,#1976D2);border-radius:14px;padding:20px 24px;color:#fff;margin-bottom:20px;display:flex;align-items:center;gap:16px">
  <div style="font-size:40px">🏫</div>
  <div>
    <div style="font-family:var(--font-head);font-weight:800;font-size:20px"><?= htmlspecialchars(currentUser()['full_name']) ?></div>
    <div style="font-size:13px;opacity:.85;margin-top:3px">Accès lecture seule — <?= count($children) ?> enfant(s) associé(s)</div>
  </div>
  <div style="margin-left:auto;background:rgba(255,255,255,.15);border-radius:8px;padding:8px 14px;font-size:12px;opacity:.9">
    🔒 Accès en lecture seule
  </div>
</div>

<?php if (empty($children)): ?>
<div style="text-align:center;padding:60px;color:var(--text3)">
  <div style="font-size:56px;margin-bottom:14px">👶</div>
  <h2 style="font-family:var(--font-head);font-size:20px;margin-bottom:8px">Aucun enfant associé</h2>
  <p>Contactez l'administrateur pour associer des enfants à votre école.</p>
</div>
<?php else: ?>
<div class="card">
  <div class="card-header">
    <div class="card-title">👶 Dossiers des élèves (<?= count($children) ?>)</div>
    <input type="text" id="searchInput" class="form-control" placeholder="🔍 Rechercher..." style="max-width:220px">
  </div>
  <div class="table-wrap">
    <table id="childTable">
      <thead>
        <tr><th>Élève</th><th>ID Médical</th><th>Âge</th><th>Groupe sanguin</th><th>Allergies</th><th>Vaccins</th><th>Action</th></tr>
      </thead>
      <tbody>
      <?php foreach ($children as $c): ?>
      <tr>
        <td>
          <div style="display:flex;align-items:center;gap:10px">
            <div style="font-size:22px"><?= $c['gender']==='male'?'👦':'👧' ?></div>
            <div>
              <div style="font-weight:600"><?= htmlspecialchars($c['full_name']) ?></div>
              <div style="font-size:11px;color:var(--text3)"><?= htmlspecialchars($c['school_notes'] ?? '') ?></div>
            </div>
          </div>
        </td>
        <td><code style="font-size:11px;background:#F5F5F5;padding:2px 6px;border-radius:4px"><?= $c['medical_id'] ?></code></td>
        <td style="font-size:13px"><?= calculateAge($c['birth_date']) ?></td>
        <td><span class="badge badge-gray"><?= $c['blood_group'] ?></span></td>
        <td>
          <?php
          // Allergies sévères — visible pour l'école (sécurité enfant)
          $db = Database::getInstance();
          $severeAllergies = $db->query("SELECT allergen FROM allergies WHERE child_id=? AND status='active' AND severity='severe'", [$c['id']])->fetchAll();
          ?>
          <?php if ($severeAllergies): ?>
          <?php foreach ($severeAllergies as $a): ?>
          <span class="badge badge-red" style="font-size:10px">⚠️ <?= htmlspecialchars($a['allergen']) ?></span>
          <?php endforeach; ?>
          <?php else: ?>
          <span style="font-size:12px;color:var(--text3)">—</span>
          <?php endif; ?>
        </td>
        <td>
          <?php
          $vStats = $db->query("SELECT status, COUNT(*) as c FROM vaccinations WHERE child_id=? GROUP BY status", [$c['id']])->fetchAll();
          $vMap = [];
          foreach ($vStats as $v) $vMap[$v['status']] = $v['c'];
          $done = $vMap['realise'] ?? 0;
          $todo = $vMap['a_faire'] ?? 0;
          $late = $vMap['retarde'] ?? 0;
          ?>
          <div style="font-size:12px">
            <span style="color:var(--green)">✅ <?= $done ?></span>
            <?php if ($late > 0): ?><span style="color:var(--red);margin-left:6px">⚠️ <?= $late ?> retard</span><?php endif; ?>
          </div>
        </td>
        <td>
          <a href="<?= APP_URL ?>/school/child/<?= $c['id'] ?>" class="btn btn-blue btn-sm">👁 Voir dossier</a>
        </td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php endif; ?>

<script>
document.getElementById('searchInput')?.addEventListener('input', function() {
  const q = this.value.toLowerCase();
  document.querySelectorAll('#childTable tbody tr').forEach(r => {
    r.style.display = r.textContent.toLowerCase().includes(q) ? '' : 'none';
  });
});
</script>

<?php require_once __DIR__ . '/../shared/footer.php'; ?>
