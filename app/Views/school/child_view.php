<?php $pageTitle = htmlspecialchars($child['full_name']); $activePage = 'dashboard'; ?>
<?php require_once __DIR__ . '/../shared/header.php'; ?>

<!-- Badge lecture seule -->
<div style="background:#E3F2FD;border:1.5px solid #90CAF9;border-radius:10px;padding:10px 16px;margin-bottom:16px;font-size:13px;color:#1565C0;display:flex;align-items:center;gap:8px">
  🔒 <strong>Mode lecture seule</strong> — Vous consultez ce dossier en tant qu'école. Aucune modification n'est possible.
</div>

<!-- En-tête enfant -->
<div class="profile-header" style="margin-bottom:20px">
  <div class="profile-avatar"><?= $child['gender']==='male'?'👦':'👧' ?></div>
  <div style="flex:1">
    <div class="profile-name"><?= htmlspecialchars($child['full_name']) ?></div>
    <div class="profile-id"><?= $child['medical_id'] ?> &bull; Groupe <?= $child['blood_group'] ?></div>
    <div class="profile-meta">
      <span>🎂 <?= formatDate($child['birth_date']) ?></span>
      <span>📅 Âge: <?= calculateAge($child['birth_date']) ?></span>
    </div>
  </div>
  <a href="<?= APP_URL ?>/dashboard" class="btn btn-secondary btn-sm" style="flex-shrink:0">← Retour</a>
</div>

<!-- Alertes allergies sévères -->
<?php $severeAllergies = array_filter($allergies, fn($a) => $a['severity'] === 'severe'); ?>
<?php if (!empty($severeAllergies)): ?>
<div class="flash flash-error" style="margin-bottom:16px">
  ⚠️ <strong>Allergies sévères :</strong>
  <?php foreach ($severeAllergies as $a): ?>
  <span style="margin-left:8px">• <?= htmlspecialchars($a['allergen']) ?> (<?= htmlspecialchars($a['reaction'] ?? '') ?>)</span>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- Tabs -->
<div class="tabs">
  <button class="tab-btn active" data-tab="tab-vaccinations">💉 Vaccinations (<?= count($vaccinations) ?>)</button>
  <button class="tab-btn" data-tab="tab-allergies">⚠️ Allergies (<?= count($allergies) ?>)</button>
  <button class="tab-btn" data-tab="tab-growth">📈 Croissance</button>
  <button class="tab-btn" data-tab="tab-consultations">📋 Consultations (<?= count($consultations) ?>)</button>
</div>

<!-- Vaccinations -->
<div id="tab-vaccinations" class="tab-content active">
  <div class="card">
    <div class="card-header">
      <div class="card-title">Programme vaccinal</div>
      <div style="display:flex;gap:10px">
        <span class="badge badge-green">✅ <?= $vacStats['realise'] ?? 0 ?> réalisés</span>
        <span class="badge badge-orange">⏳ <?= $vacStats['a_faire'] ?? 0 ?> à faire</span>
        <?php if (($vacStats['retarde']??0) > 0): ?><span class="badge badge-red">⚠️ <?= $vacStats['retarde'] ?> retardés</span><?php endif; ?>
      </div>
    </div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Vaccin</th><th>Type</th><th>Date prévue</th><th>Date faite</th><th>Statut</th></tr></thead>
        <tbody>
        <?php foreach ($vaccinations as $v): ?>
        <tr>
          <td style="font-weight:600"><?= htmlspecialchars($v['vaccine_name']) ?></td>
          <td><span class="badge <?= $v['vaccine_type']==='obligatoire'?'badge-red':'badge-blue' ?>"><?= ucfirst($v['vaccine_type']) ?></span></td>
          <td><?= formatDate($v['scheduled_date']) ?></td>
          <td><?= $v['done_date'] ? formatDate($v['done_date']) : '—' ?></td>
          <td>
            <?php $bm=['realise'=>'badge-green','a_faire'=>'badge-orange','retarde'=>'badge-red'];
                  $lm=['realise'=>'✅ Réalisé','a_faire'=>'⏳ À faire','retarde'=>'⚠️ Retardé']; ?>
            <span class="badge <?= $bm[$v['status']] ?>"><?= $lm[$v['status']] ?></span>
          </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Allergies -->
<div id="tab-allergies" class="tab-content">
  <div class="card">
    <?php if (empty($allergies)): ?>
    <p style="text-align:center;padding:24px;color:var(--text3)">✅ Aucune allergie connue</p>
    <?php else: ?>
    <div style="display:grid;gap:10px">
      <?php foreach ($allergies as $a): ?>
      <div style="padding:14px;border-radius:10px;border:1.5px solid <?= $a['severity']==='severe'?'#FFCDD2':($a['severity']==='moderee'?'#FFE0B2':'#C8E6C9') ?>;background:<?= $a['severity']==='severe'?'#FFEBEE':($a['severity']==='moderee'?'#FFF3E0':'#F1F8E9') ?>">
        <div style="display:flex;align-items:center;justify-content:space-between">
          <div style="font-weight:700"><?= htmlspecialchars($a['allergen']) ?></div>
          <span class="badge <?= $a['severity']==='severe'?'badge-red':($a['severity']==='moderee'?'badge-orange':'badge-green') ?>"><?= ucfirst($a['severity']) ?></span>
        </div>
        <?php if ($a['reaction']): ?><div style="font-size:13px;color:var(--text2);margin-top:5px">Réaction: <?= htmlspecialchars($a['reaction']) ?></div><?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</div>

<!-- Croissance -->
<div id="tab-growth" class="tab-content">
  <div class="card">
    <canvas id="weightChart" height="180"></canvas>
  </div>
  <div class="card" style="margin-top:16px">
    <div class="table-wrap">
      <table>
        <thead><tr><th>Date</th><th>Poids (kg)</th><th>Taille (cm)</th><th>IMC</th></tr></thead>
        <tbody>
        <?php foreach (array_reverse($growthRecords) as $g): ?>
        <tr>
          <td><?= formatDate($g['record_date']) ?></td>
          <td style="font-weight:600"><?= $g['weight'] ?> kg</td>
          <td><?= $g['height'] ?> cm</td>
          <td><?= $g['bmi'] ?? '—' ?></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Consultations (résumé seulement) -->
<div id="tab-consultations" class="tab-content">
  <div class="card">
    <div style="background:#FFF8E1;border-radius:8px;padding:10px 14px;font-size:13px;color:#E65100;margin-bottom:16px">
      ℹ️ Les consultations sont affichées sans les détails médicaux confidentiels.
    </div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Date</th><th>Type</th><th>Suivi prévu</th></tr></thead>
        <tbody>
        <?php foreach ($consultations as $c): ?>
        <tr>
          <td><?= formatDate($c['consult_date']) ?></td>
          <td><span class="badge badge-blue"><?= ucfirst($c['consult_type']) ?></span></td>
          <td style="font-size:12px;color:var(--text3)"><?= $c['follow_up_date'] ? formatDate($c['follow_up_date']) : '—' ?></td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($consultations)): ?>
        <tr><td colspan="3" style="text-align:center;padding:20px;color:var(--text3)">Aucune consultation</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
const cd = <?= json_encode($chartData) ?>;
if (cd.labels.length > 0) {
  new Chart(document.getElementById('weightChart'), {
    type:'line',
    data:{labels:cd.labels,datasets:[{data:cd.weights,label:'Poids (kg)',borderColor:'#2E7D32',backgroundColor:'rgba(46,125,50,.1)',tension:.4,fill:true}]},
    options:{responsive:true,plugins:{legend:{display:true}}}
  });
}
</script>

<?php require_once __DIR__ . '/../shared/footer.php'; ?>
