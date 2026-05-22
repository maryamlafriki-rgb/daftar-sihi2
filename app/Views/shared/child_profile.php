<?php $pageTitle = htmlspecialchars($child['full_name']); $activePage = 'children'; ?>
<?php require_once __DIR__ . '/../shared/header.php'; ?>

<!-- PROFILE HEADER -->
<div class="profile-header">
  <div class="profile-avatar"><?= $child['gender'] === 'male' ? '👦' : '👧' ?></div>
  <div style="flex:1">
    <div class="profile-name"><?= htmlspecialchars($child['full_name']) ?></div>
    <div class="profile-id"><?= $child['medical_id'] ?> &bull; Groupe <?= $child['blood_group'] ?></div>
    <div class="profile-meta">
      <span>🎂 <?= formatDate($child['birth_date']) ?></span>
      <span>📅 Âge: <?= calculateAge($child['birth_date']) ?></span>
      <?php if ($child['birth_weight']): ?><span>⚖️ Naissance: <?= $child['birth_weight'] ?>kg</span><?php endif; ?>
      <?php if ($child['parent_name']): ?><span>👨‍👩‍👧 <?= htmlspecialchars($child['parent_name']) ?></span><?php endif; ?>
    </div>
  </div>
  <?php if (hasRole('admin','hospital_staff','doctor')): ?>
  <div class="access-code-box">
    <div style="font-size:10px;opacity:.8;margin-bottom:4px">CODE D'ACCÈS PARENT</div>
    <div class="access-code-val"><?= $child['access_code'] ?></div>
  </div>
  <?php endif; ?>
</div>

<!-- ALERTS -->
<?php if (!empty($overdue)): ?>
<div class="flash flash-error" style="margin-bottom:16px">
  ⚠️ <?= count($overdue) ?> vaccin(s) en retard pour cet enfant !
</div>
<?php endif; ?>
<?php if (!empty($upcoming)): ?>
<div class="flash flash-info" style="margin-bottom:16px">
  🔔 <?= count($upcoming) ?> vaccin(s) à venir dans les 30 prochains jours.
</div>
<?php endif; ?>

<!-- ACTION BUTTONS (doctors only) -->
<?php if (hasRole('admin','hospital_staff','doctor')): ?>
<div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:20px">
  <a href="<?= APP_URL ?>/children/<?= $child['id'] ?>/add-consultation" class="btn btn-primary">📋 Nouvelle consultation</a>
  <a href="<?= APP_URL ?>/children/<?= $child['id'] ?>/add-vaccination" class="btn btn-blue">💉 Ajouter vaccination</a>
  <a href="<?= APP_URL ?>/children/<?= $child['id'] ?>/add-growth" class="btn btn-orange">📏 Mesures croissance</a>
</div>
<?php endif; ?>

<!-- TABS -->
<div class="tabs">
  <button class="tab-btn active" data-tab="tab-vaccinations">💉 Vaccinations (<?= count($vaccinations) ?>)</button>
  <button class="tab-btn" data-tab="tab-consultations">📋 Consultations (<?= count($consultations) ?>)</button>
  <button class="tab-btn" data-tab="tab-growth">📈 Croissance</button>
  <button class="tab-btn" data-tab="tab-allergies">⚠️ Allergies (<?= count($allergies) ?>)</button>
  <button class="tab-btn" data-tab="tab-documents">📁 Documents (<?= count($documents) ?>)</button>
</div>

<!-- ── TAB: VACCINATIONS ─────────────────────────────────── -->
<div id="tab-vaccinations" class="tab-content active">
  <div class="section-row" style="margin-bottom:16px">
    <div class="card" style="padding:14px 18px;display:flex;align-items:center;gap:10px">
      <div style="font-size:28px">✅</div>
      <div><div style="font-size:22px;font-weight:800;font-family:var(--font-head);color:var(--green)"><?= $vacStats['realise'] ?></div><div style="font-size:12px;color:var(--text3)">Réalisés</div></div>
    </div>
    <div class="card" style="padding:14px 18px;display:flex;align-items:center;gap:10px">
      <div style="font-size:28px">⏳</div>
      <div><div style="font-size:22px;font-weight:800;font-family:var(--font-head);color:var(--orange)"><?= $vacStats['a_faire'] ?></div><div style="font-size:12px;color:var(--text3)">À faire</div></div>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <div class="card-title">Programme vaccinal</div>
    </div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Vaccin</th><th>Type</th><th>Date prévue</th><th>Date réalisée</th><th>Statut</th><th>Lot</th>
        <?php if (hasRole('admin','hospital_staff','doctor')): ?><th>Action</th><?php endif; ?>
        </tr></thead>
        <tbody>
        <?php foreach ($vaccinations as $v): ?>
        <tr>
          <td style="font-weight:600"><?= htmlspecialchars($v['vaccine_name']) ?></td>
          <td><span class="badge <?= $v['vaccine_type']==='obligatoire' ? 'badge-red':'badge-blue' ?>"><?= ucfirst($v['vaccine_type']) ?></span></td>
          <td><?= formatDate($v['scheduled_date']) ?></td>
          <td><?= $v['done_date'] ? formatDate($v['done_date']) : '—' ?></td>
          <td>
            <?php $badgeMap = ['realise'=>'badge-green','a_faire'=>'badge-orange','retarde'=>'badge-red']; ?>
            <?php $labelMap = ['realise'=>'✅ Réalisé','a_faire'=>'⏳ À faire','retarde'=>'⚠️ Retardé']; ?>
            <span class="badge <?= $badgeMap[$v['status']] ?>"><?= $labelMap[$v['status']] ?></span>
          </td>
          <td style="font-size:12px;color:var(--text3)"><?= htmlspecialchars($v['lot_number'] ?? '—') ?></td>
          <?php if (hasRole('admin','hospital_staff','doctor') && $v['status'] !== 'realise'): ?>
          <td>
            <form method="POST" action="<?= APP_URL ?>/doctor/vaccination/<?= $v['id'] ?>/done" style="display:inline">
              <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
              <input type="hidden" name="done_date" value="<?= date('Y-m-d') ?>">
              <button type="submit" class="btn btn-secondary btn-sm">Marquer fait</button>
            </form>
          </td>
          <?php elseif (hasRole('admin','hospital_staff','doctor')): ?>
          <td>—</td>
          <?php endif; ?>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- ── TAB: CONSULTATIONS ────────────────────────────────── -->
<div id="tab-consultations" class="tab-content">
  <div class="card">
    <div class="card-header">
      <div class="card-title">Historique des consultations</div>
      <?php if (hasRole('admin','hospital_staff','doctor')): ?>
      <a href="<?= APP_URL ?>/children/<?= $child['id'] ?>/add-consultation" class="btn btn-primary btn-sm">+ Ajouter</a>
      <?php endif; ?>
    </div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Date</th><th>Médecin</th><th>Type</th><th>Diagnostic</th><th>Suivi</th><th>Ordo.</th></tr></thead>
        <tbody>
        <?php foreach ($consultations as $c): ?>
        <tr>
          <td style="font-weight:600"><?= formatDate($c['consult_date']) ?></td>
          <td style="font-size:12px">Dr. <?= htmlspecialchars($c['doctor_name']) ?></td>
          <td><span class="badge badge-blue"><?= ucfirst($c['consult_type']) ?></span></td>
          <td style="max-width:220px"><?= htmlspecialchars(substr($c['diagnosis'],0,80)) ?><?= strlen($c['diagnosis'])>80?'...':'' ?></td>
          <td style="font-size:12px;color:var(--text3)"><?= $c['follow_up_date'] ? formatDate($c['follow_up_date']):'—' ?></td>
          <td>
            <?php if ($c['prescription']): ?>
            <a href="<?= APP_URL ?>/../../public/uploads/<?= $c['prescription'] ?>" target="_blank" class="btn btn-secondary btn-sm">📄 Voir</a>
            <?php else: ?>—<?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($consultations)): ?>
        <tr><td colspan="6" style="text-align:center;color:var(--text3);padding:24px">Aucune consultation enregistrée</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- ── TAB: GROWTH ───────────────────────────────────────── -->
<div id="tab-growth" class="tab-content">
  <div class="section-row">
    <div class="card">
      <div class="card-header">
        <div class="card-title">Courbe de poids (kg)</div>
      </div>
      <canvas id="weightChart" height="200"></canvas>
    </div>
    <div class="card">
      <div class="card-header">
        <div class="card-title">Courbe de taille (cm)</div>
      </div>
      <canvas id="heightChart" height="200"></canvas>
    </div>
  </div>
  <div class="card full-width">
    <div class="card-header">
      <div class="card-title">Historique des mesures</div>
      <?php if (hasRole('admin','hospital_staff','doctor')): ?>
      <a href="<?= APP_URL ?>/children/<?= $child['id'] ?>/add-growth" class="btn btn-primary btn-sm">+ Ajouter mesure</a>
      <?php endif; ?>
    </div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Date</th><th>Poids (kg)</th><th>Taille (cm)</th><th>IMC</th><th>Tour de tête</th></tr></thead>
        <tbody>
        <?php foreach (array_reverse($growthRecords) as $g): ?>
        <tr>
          <td><?= formatDate($g['record_date']) ?></td>
          <td style="font-weight:600"><?= $g['weight'] ?> kg</td>
          <td><?= $g['height'] ?> cm</td>
          <td><?= $g['bmi'] ?? '—' ?></td>
          <td><?= $g['head_circ'] ? $g['head_circ'].' cm' : '—' ?></td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($growthRecords)): ?>
        <tr><td colspan="5" style="text-align:center;color:var(--text3);padding:24px">Aucune mesure enregistrée</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- ── TAB: ALLERGIES ────────────────────────────────────── -->
<div id="tab-allergies" class="tab-content">
  <div class="card">
    <div class="card-header">
      <div class="card-title">Allergies et antécédents</div>
    </div>
    <?php if (empty($allergies)): ?>
    <p style="text-align:center;color:var(--text3);padding:24px">Aucune allergie connue</p>
    <?php else: ?>
    <div style="display:grid;gap:12px">
      <?php foreach ($allergies as $a): ?>
      <div style="padding:14px;border-radius:10px;border:1.5px solid <?= $a['severity']==='severe'?'#FFCDD2':($a['severity']==='moderee'?'#FFE0B2':'#C8E6C9') ?>;background:<?= $a['severity']==='severe'?'#FFEBEE':($a['severity']==='moderee'?'#FFF3E0':'#F1F8E9') ?>">
        <div style="display:flex;align-items:center;justify-content:space-between">
          <div style="font-weight:700;font-size:15px"><?= htmlspecialchars($a['allergen']) ?></div>
          <span class="badge <?= $a['severity']==='severe'?'badge-red':($a['severity']==='moderee'?'badge-orange':'badge-green') ?>"><?= ucfirst($a['severity']) ?></span>
        </div>
        <?php if ($a['reaction']): ?><div style="font-size:13px;color:var(--text2);margin-top:6px">Réaction: <?= htmlspecialchars($a['reaction']) ?></div><?php endif; ?>
        <?php if ($a['detected_date']): ?><div style="font-size:12px;color:var(--text3);margin-top:4px">Détecté le <?= formatDate($a['detected_date']) ?></div><?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?php if (hasRole('admin','hospital_staff','doctor')): ?>
    <div style="margin-top:20px;padding-top:20px;border-top:1px solid var(--border)">
      <div class="card-title" style="margin-bottom:14px">Ajouter une allergie</div>
      <form method="POST" action="<?= APP_URL ?>/doctor/allergy/store">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
        <input type="hidden" name="child_id" value="<?= $child['id'] ?>">
        <div class="form-grid">
          <div class="form-group">
            <label class="form-label">Allergène</label>
            <input type="text" name="allergen" class="form-control" placeholder="ex: Pénicilline, Arachides..." required>
          </div>
          <div class="form-group">
            <label class="form-label">Sévérité</label>
            <select name="severity" class="form-control">
              <option value="legere">Légère</option>
              <option value="moderee" selected>Modérée</option>
              <option value="severe">Sévère</option>
            </select>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Réaction observée</label>
          <textarea name="reaction" class="form-control" rows="2" placeholder="Décrire la réaction..."></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Enregistrer l'allergie</button>
      </form>
    </div>
    <?php endif; ?>
  </div>
</div>

<!-- ── TAB: DOCUMENTS ────────────────────────────────────── -->
<div id="tab-documents" class="tab-content">
  <div class="card">
    <div class="card-header">
      <div class="card-title">Documents médicaux</div>
    </div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Titre</th><th>Type</th><th>Uploadé par</th><th>Date</th><th>Fichier</th></tr></thead>
        <tbody>
        <?php foreach ($documents as $d): ?>
        <tr>
          <td style="font-weight:600"><?= htmlspecialchars($d['title']) ?></td>
          <td><span class="badge badge-gray"><?= ucfirst($d['doc_type']) ?></span></td>
          <td style="font-size:12px"><?= htmlspecialchars($d['uploader_name']) ?></td>
          <td style="font-size:12px"><?= formatDate($d['uploaded_at']) ?></td>
          <td><a href="<?= APP_URL ?>/../../public/uploads/<?= $d['file_path'] ?>" target="_blank" class="btn btn-secondary btn-sm">📄 Télécharger</a></td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($documents)): ?>
        <tr><td colspan="5" style="text-align:center;color:var(--text3);padding:24px">Aucun document</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>

    <?php if (hasRole('admin','hospital_staff','doctor')): ?>
    <div style="margin-top:20px;padding-top:20px;border-top:1px solid var(--border)">
      <div class="card-title" style="margin-bottom:14px">Uploader un document</div>
      <form method="POST" action="<?= APP_URL ?>/children/<?= $child['id'] ?>/upload" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
        <div class="form-grid">
          <div class="form-group">
            <label class="form-label">Titre du document</label>
            <input type="text" name="title" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label">Type</label>
            <select name="doc_type" class="form-control">
              <option value="ordonnance">Ordonnance</option>
              <option value="radio">Radio / Imagerie</option>
              <option value="analyse">Résultat d'analyse</option>
              <option value="certificat">Certificat</option>
              <option value="autre">Autre</option>
            </select>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Fichier (PDF, JPG, PNG — max 10MB)</label>
          <input type="file" name="document" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
        </div>
        <button type="submit" class="btn btn-primary">Uploader</button>
      </form>
    </div>
    <?php endif; ?>
  </div>
</div>

<!-- GROWTH CHARTS JS -->
<script>
const chartData = <?= json_encode($chartData) ?>;
const opts = {responsive:true, plugins:{legend:{display:false}}, scales:{y:{beginAtZero:false}, x:{ticks:{maxRotation:45}}}};
if (chartData.labels.length > 0) {
  new Chart(document.getElementById('weightChart'), {
    type:'line', data:{labels:chartData.labels, datasets:[{data:chartData.weights,borderColor:'#2E7D32',backgroundColor:'rgba(46,125,50,.1)',tension:.4,fill:true,pointBackgroundColor:'#2E7D32',pointRadius:4}]}, options:opts
  });
  new Chart(document.getElementById('heightChart'), {
    type:'line', data:{labels:chartData.labels, datasets:[{data:chartData.heights,borderColor:'#1565C0',backgroundColor:'rgba(21,101,192,.1)',tension:.4,fill:true,pointBackgroundColor:'#1565C0',pointRadius:4}]}, options:opts
  });
}
</script>

<?php require_once __DIR__ . '/../shared/footer.php'; ?>
