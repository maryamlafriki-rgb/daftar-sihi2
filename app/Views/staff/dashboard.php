<?php
// app/Views/staff/dashboard.php
$pageTitle = 'Tableau de bord — Personnel Hospitalier';
$activePage = 'dashboard';
require_once __DIR__ . '/../shared/header.php';
?>

<!-- ── WELCOME BANNER ─────────────────────────────────── -->
<div style="background:linear-gradient(135deg,#F57C00,#FF9800);border-radius:var(--radius);padding:22px 26px;margin-bottom:22px;display:flex;align-items:center;justify-content:space-between;color:#fff;position:relative;overflow:hidden">
  <div style="position:absolute;top:-30px;right:-30px;width:160px;height:160px;border-radius:50%;background:rgba(255,255,255,0.08)"></div>
  <div style="position:absolute;bottom:-40px;right:100px;width:120px;height:120px;border-radius:50%;background:rgba(255,255,255,0.05)"></div>
  <div style="display:flex;align-items:center;gap:16px">
    <img src="<?= APP_URL ?>/img/logo1.png" alt="Daftar Sihi"
         style="height:52px;width:auto;object-fit:contain;filter:brightness(0) invert(1);opacity:0.92;flex-shrink:0">
    <div>
      <div style="font-size:22px;font-weight:800;font-family:var(--font-head)">
        👋 Bonjour, <?= htmlspecialchars(currentUser()['full_name']) ?>
      </div>
      <div style="font-size:13px;opacity:.85;margin-top:4px">
        Personnel Hospitalier · <?= date('l d F Y') ?>
      </div>
    </div>
  </div>
  <div style="display:flex;gap:10px;flex-wrap:wrap">
    <a href="<?= APP_URL ?>/children/create" class="btn" style="background:rgba(255,255,255,.2);color:#fff;border:1.5px solid rgba(255,255,255,.4);backdrop-filter:blur(4px)">
      ➕ Nouveau dossier
    </a>
    <a href="<?= APP_URL ?>/children" class="btn" style="background:rgba(255,255,255,.2);color:#fff;border:1.5px solid rgba(255,255,255,.4);backdrop-filter:blur(4px)">
      📋 Dossiers enfants
    </a>
  </div>
</div>

<!-- ── ALERTE COMPTES EN ATTENTE ──────────────────────── -->
<?php if ($stats['pending'] > 0): ?>
<div style="background:#FFF8E1;border:1.5px solid #FFB300;border-radius:12px;padding:14px 18px;margin-bottom:18px;display:flex;align-items:center;justify-content:space-between;gap:14px">
  <div style="display:flex;align-items:center;gap:10px">
    <span style="font-size:24px">⏳</span>
    <div>
      <div style="font-weight:700;font-size:14px;color:#E65100"><?= $stats['pending'] ?> compte(s) en attente de validation</div>
      <div style="font-size:12px;color:#F57C00;margin-top:2px">Des utilisateurs attendent l'approbation d'un administrateur.</div>
    </div>
  </div>
  <a href="<?= APP_URL ?>/admin/users?status=pending" class="btn btn-orange btn-sm" style="white-space:nowrap">Voir les demandes</a>
</div>
<?php endif; ?>

<!-- ── STATS CARDS ─────────────────────────────────────── -->
<div class="stats-grid" style="margin-bottom:22px">
  <div class="stat-card">
    <div class="stat-icon" style="background:#FFF3E0">👶</div>
    <div>
      <div class="stat-val"><?= $stats['children'] ?></div>
      <div class="stat-label">Dossiers Enfants</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:#E3F2FD">🩺</div>
    <div>
      <div class="stat-val"><?= $stats['doctors'] ?></div>
      <div class="stat-label">Médecins actifs</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:#E8F5E9">📋</div>
    <div>
      <div class="stat-val"><?= $stats['consultations'] ?></div>
      <div class="stat-label">Consultations</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:<?= count($upcomingVaccines) > 0 ? '#FFF8E1' : '#F5F5F5' ?>">
      <?= count($upcomingVaccines) > 0 ? '💉' : '✅' ?>
    </div>
    <div>
      <div class="stat-val" style="color:<?= count($upcomingVaccines) > 0 ? 'var(--orange)' : 'var(--green)' ?>">
        <?= count($upcomingVaccines) ?>
      </div>
      <div class="stat-label">Vaccins à venir (7j)</div>
    </div>
  </div>
</div>

<!-- ── SECTION ROW ─────────────────────────────────────── -->
<div class="section-row">

  <!-- Derniers dossiers créés -->
  <div class="card">
    <div class="card-header">
      <div class="card-title">📋 Derniers dossiers enregistrés</div>
      <a href="<?= APP_URL ?>/children" class="btn btn-secondary btn-sm">Voir tout</a>
    </div>
    <?php if (empty($recentChildren)): ?>
    <div style="text-align:center;padding:28px;color:var(--text3)">Aucun dossier enregistré</div>
    <?php else: ?>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Enfant</th>
            <th>ID Médical</th>
            <th>Âge</th>
            <th>Groupe</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($recentChildren as $c): ?>
        <tr>
          <td>
            <div style="display:flex;align-items:center;gap:10px">
              <div style="width:32px;height:32px;border-radius:50%;background:<?= $c['gender']==='male'?'var(--blue-pale)':'#FCE4EC' ?>;display:flex;align-items:center;justify-content:center;font-size:16px">
                <?= $c['gender']==='male'?'👦':'👧' ?>
              </div>
              <div>
                <div style="font-weight:600"><?= htmlspecialchars($c['full_name']) ?></div>
                <div style="font-size:11px;color:var(--text3)"><?= $c['parent_name'] ? htmlspecialchars($c['parent_name']) : 'Parent non lié' ?></div>
              </div>
            </div>
          </td>
          <td>
            <code style="font-size:11px;background:#F5F5F5;padding:2px 6px;border-radius:4px">
              <?= $c['medical_id'] ?>
            </code>
          </td>
          <td style="font-size:13px"><?= calculateAge($c['birth_date']) ?></td>
          <td><span class="badge badge-gray"><?= $c['blood_group'] ?></span></td>
          <td>
            <a href="<?= APP_URL ?>/children/<?= $c['id'] ?>" class="btn btn-blue btn-sm">Voir</a>
          </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>

  <!-- Vaccins à venir -->
  <div class="card">
    <div class="card-header">
      <div class="card-title">💉 Vaccins urgents (7 prochains jours)</div>
    </div>
    <?php if (empty($upcomingVaccines)): ?>
    <div style="text-align:center;padding:28px;color:var(--text3)">
      ✅ Aucun vaccin urgent cette semaine
    </div>
    <?php else: ?>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Enfant</th>
            <th>Vaccin</th>
            <th>Date prévue</th>
            <th>Statut</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach (array_slice($upcomingVaccines, 0, 8) as $v): ?>
        <tr>
          <td>
            <a href="<?= APP_URL ?>/children/<?= $v['child_id'] ?>" style="font-weight:600;color:var(--green);text-decoration:none">
              <?= htmlspecialchars($v['child_name']) ?>
            </a>
            <div style="font-size:11px;color:var(--text3)"><?= $v['medical_id'] ?></div>
          </td>
          <td style="font-size:13px"><?= htmlspecialchars($v['vaccine_name']) ?></td>
          <td style="font-size:12px;color:var(--text3)"><?= formatDate($v['scheduled_date']) ?></td>
          <td>
            <?php if ($v['status'] === 'retarde'): ?>
              <span class="badge badge-red">⚠️ Retard</span>
            <?php else: ?>
              <span class="badge badge-orange">⏳ À faire</span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>

</div><!-- end section-row -->

<!-- ── ACTIONS RAPIDES ─────────────────────────────────── -->
<div class="card">
  <div class="card-title" style="margin-bottom:14px">⚡ Actions rapides</div>
  <div style="display:flex;gap:10px;flex-wrap:wrap">
    <a href="<?= APP_URL ?>/children/create" class="btn btn-primary">➕ Nouveau dossier enfant</a>
    <a href="<?= APP_URL ?>/children"        class="btn btn-blue">📋 Tous les dossiers</a>
    <a href="<?= APP_URL ?>/admin/users"     class="btn btn-secondary">👥 Gestion utilisateurs</a>
    <a href="<?= APP_URL ?>/admin/schools"   class="btn btn-secondary">🏫 Gérer les écoles</a>
    <?php if ($stats['pending'] > 0): ?>
    <a href="<?= APP_URL ?>/admin/users?status=pending" class="btn btn-orange">⏳ Comptes en attente (<?= $stats['pending'] ?>)</a>
    <?php endif; ?>
  </div>
</div>

<!-- ── COMPTES EN ATTENTE (mini section) ──────────────── -->
<?php if (!empty($pendingUsers)): ?>
<div class="card" style="margin-top:20px">
  <div class="card-header">
    <div class="card-title">⏳ Comptes en attente de validation</div>
    <a href="<?= APP_URL ?>/admin/users?status=pending" class="btn btn-secondary btn-sm">Voir tout</a>
  </div>
  <div style="font-size:12px;color:var(--text3);margin-bottom:12px">
    Ces comptes nécessitent l'approbation d'un <strong>Administrateur</strong>. Vous pouvez les consulter mais seul l'admin peut approuver.
  </div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Utilisateur</th><th>Rôle</th><th>Date inscription</th><th>Statut</th></tr></thead>
      <tbody>
      <?php foreach (array_slice($pendingUsers, 0, 5) as $u): ?>
      <tr>
        <td>
          <div style="font-weight:600"><?= htmlspecialchars($u['full_name']) ?></div>
          <div style="font-size:11px;color:var(--text3)"><?= htmlspecialchars($u['email']) ?></div>
          <?php if (!empty($u['school_name'])): ?>
          <div style="font-size:11px;color:var(--blue)">🏫 <?= htmlspecialchars($u['school_name']) ?></div>
          <?php endif; ?>
        </td>
        <td><span class="badge badge-gray"><?= roleLabel($u['role']) ?></span></td>
        <td style="font-size:12px;color:var(--text3)"><?= formatDate($u['created_at']) ?></td>
        <td><span class="badge badge-orange">⏳ En attente</span></td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/../shared/footer.php'; ?>
