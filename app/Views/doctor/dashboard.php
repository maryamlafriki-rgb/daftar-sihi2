<?php
// app/Views/doctor/dashboard.php
$pageTitle = 'Tableau de bord Médecin'; $activePage = 'dashboard';
require_once __DIR__ . '/../shared/header.php'; ?>

<!-- UPCOMING VACCINES ALERT -->
<?php if (!empty($upcomingVaccines)): ?>
<div class="flash flash-info" style="margin-bottom:20px">
  🔔 <?= count($upcomingVaccines) ?> vaccination(s) à venir dans les 7 prochains jours.
</div>
<?php endif; ?>

<div class="section-row">
  <!-- Recent consultations by this doctor -->
  <div class="card">
    <div class="card-header">
      <div class="card-title">Mes consultations récentes</div>
      <a href="<?= APP_URL ?>/children" class="btn btn-secondary btn-sm">Voir les dossiers</a>
    </div>
    <?php if (empty($recentConsults)): ?>
    <p style="text-align:center;color:var(--text3);padding:24px">Aucune consultation enregistrée.</p>
    <?php else: ?>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Patient</th><th>Date</th><th>Type</th><th>Diagnostic</th></tr></thead>
        <tbody>
        <?php foreach (array_slice($recentConsults, 0, 8) as $c): ?>
        <tr>
          <td>
            <a href="<?= APP_URL ?>/children/<?= $c['child_id'] ?>" style="font-weight:600;color:var(--green);text-decoration:none">
              <?= htmlspecialchars($c['child_name']) ?>
            </a><br>
            <span style="font-size:11px;color:var(--text3)"><?= $c['medical_id'] ?></span>
          </td>
          <td style="font-size:13px"><?= formatDate($c['consult_date']) ?></td>
          <td><span class="badge badge-blue"><?= ucfirst($c['consult_type']) ?></span></td>
          <td style="font-size:13px;max-width:180px"><?= htmlspecialchars(substr($c['diagnosis'],0,60)) ?><?= strlen($c['diagnosis'])>60?'...':'' ?></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>

  <!-- Upcoming vaccines -->
  <div class="card">
    <div class="card-header">
      <div class="card-title">Vaccinations à venir (7j)</div>
    </div>
    <?php if (empty($upcomingVaccines)): ?>
    <p style="text-align:center;color:var(--text3);padding:24px">✅ Aucune vaccination urgente.</p>
    <?php else: ?>
    <div style="display:flex;flex-direction:column;gap:0">
      <?php foreach ($upcomingVaccines as $v): ?>
      <div style="display:flex;align-items:center;justify-content:space-between;padding:12px 0;border-bottom:1px solid #F5F5F5">
        <div>
          <div style="font-weight:600;font-size:13px"><?= htmlspecialchars($v['child_name']) ?></div>
          <div style="font-size:12px;color:var(--text3)"><?= htmlspecialchars($v['vaccine_name']) ?></div>
        </div>
        <div style="text-align:right">
          <div style="font-size:13px;font-weight:600;color:var(--orange)"><?= formatDate($v['scheduled_date']) ?></div>
          <a href="<?= APP_URL ?>/children/<?= $v['child_id'] ?>" class="btn btn-sm btn-secondary" style="margin-top:4px">Voir</a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</div>

<!-- Quick search -->
<div class="card">
  <div class="card-title" style="margin-bottom:14px">Accès rapide aux dossiers</div>
  <div style="display:flex;gap:12px;flex-wrap:wrap">
    <a href="<?= APP_URL ?>/children" class="btn btn-primary">📋 Voir tous les dossiers</a>
  </div>
</div>

<?php require_once __DIR__ . '/../shared/footer.php'; ?>
