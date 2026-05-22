<?php
// app/Views/parent_view/notifications.php
$pageTitle = 'Notifications'; $activePage = 'notifications';
require_once __DIR__ . '/../shared/header.php'; ?>
<div class="card" style="max-width:700px">
  <div class="card-header">
    <div class="card-title">🔔 Mes notifications</div>
  </div>
  <?php if (empty($notifications)): ?>
  <div style="text-align:center;padding:40px;color:var(--text3)">
    <div style="font-size:48px;margin-bottom:12px">🔕</div>
    <p>Aucune notification pour le moment.</p>
  </div>
  <?php else: ?>
  <div style="display:flex;flex-direction:column">
    <?php foreach ($notifications as $n): ?>
    <div style="padding:16px 0;border-bottom:1px solid #F5F5F5;display:flex;gap:14px;align-items:flex-start">
      <div style="width:40px;height:40px;border-radius:50%;flex-shrink:0;display:flex;align-items:center;justify-content:center;font-size:18px;background:<?=
        $n['type']==='vaccine_reminder' ? 'var(--blue-pale)' :
        ($n['type']==='alert' ? 'var(--red-pale)' : 'var(--orange-pale)') ?>">
        <?= $n['type']==='vaccine_reminder' ? '💉' : ($n['type']==='alert' ? '⚠️' : '🔔') ?>
      </div>
      <div style="flex:1">
        <div style="font-weight:700;font-size:14px;color:var(--text)"><?= htmlspecialchars($n['title']) ?></div>
        <div style="font-size:13px;color:var(--text2);margin-top:4px"><?= htmlspecialchars($n['message']) ?></div>
        <?php if ($n['child_name']): ?>
        <div style="font-size:12px;color:var(--green);margin-top:4px">👶 <?= htmlspecialchars($n['child_name']) ?></div>
        <?php endif; ?>
        <div style="font-size:11px;color:var(--text3);margin-top:6px"><?= formatDate($n['created_at']) ?></div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div>
<?php require_once __DIR__ . '/../shared/footer.php'; ?>
