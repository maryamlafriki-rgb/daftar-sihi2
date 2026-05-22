<?php
// app/Views/parent_view/dashboard.php
$pageTitle = 'Mon Espace Parent'; $activePage = 'dashboard';
require_once __DIR__ . '/../shared/header.php'; ?>

<?php if (empty($children)): ?>
<div style="text-align:center;padding:60px 20px">
  <div style="font-size:64px;margin-bottom:16px">👶</div>
  <h2 style="font-family:var(--font-head);font-size:22px;color:var(--text);margin-bottom:8px">Aucun dossier lié</h2>
  <p style="color:var(--text3);font-size:15px;margin-bottom:24px">Utilisez le code d'accès fourni par l'hôpital pour accéder au dossier de votre enfant.</p>
  <a href="<?= APP_URL ?>/parent/link" class="btn btn-primary">🔗 Lier un enfant</a>
</div>
<?php else: ?>
  <?php if (!empty($notifications)): ?>
  <div class="card" style="margin-bottom:20px;border-left:4px solid var(--orange)">
    <div class="card-title" style="margin-bottom:12px">🔔 Notifications récentes</div>
    <?php foreach ($notifications as $n): ?>
    <div style="padding:8px 0;border-bottom:1px solid #F5F5F5;font-size:13px">
      <strong><?= htmlspecialchars($n['title']) ?></strong><br>
      <span style="color:var(--text3)"><?= htmlspecialchars($n['message']) ?></span>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:20px">
    <?php foreach ($children as $child): ?>
    <div class="card" style="cursor:pointer" onclick="location.href='<?= APP_URL ?>/children/<?= $child['id'] ?>'">
      <div style="display:flex;align-items:center;gap:14px;margin-bottom:14px">
        <div style="width:56px;height:56px;border-radius:50%;background:<?= $child['gender']==='male'?'var(--blue-pale)':'#FCE4EC' ?>;display:flex;align-items:center;justify-content:center;font-size:28px"><?= $child['gender']==='male'?'👦':'👧' ?></div>
        <div>
          <div style="font-family:var(--font-head);font-weight:800;font-size:18px;color:var(--text)"><?= htmlspecialchars($child['full_name']) ?></div>
          <div style="font-size:13px;color:var(--text3)"><?= calculateAge($child['birth_date']) ?> &bull; <?= $child['medical_id'] ?></div>
        </div>
      </div>
      <div style="display:flex;gap:10px;flex-wrap:wrap">
        <span class="badge badge-gray">🩸 <?= $child['blood_group'] ?></span>
        <span class="badge badge-green">🎂 <?= formatDate($child['birth_date']) ?></span>
      </div>
      <div style="margin-top:14px">
        <a href="<?= APP_URL ?>/children/<?= $child['id'] ?>" class="btn btn-primary" style="width:100%;justify-content:center">Voir le dossier complet</a>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../shared/footer.php'; ?>
