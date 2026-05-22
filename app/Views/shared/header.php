<?php if (!function_exists('getFlash')) { require_once __DIR__ . '/../../../config/app.php'; } ?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $pageTitle ?? 'Daftar Sihi' ?> — Daftar Sihi</title>
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<style>
/* ── RESET & BASE ───────────────────────────────────────── */
*{margin:0;padding:0;box-sizing:border-box}
:root{
  --green:#2E7D32;--green2:#4CAF50;--green-pale:#E8F5E9;--green-mid:#C8E6C9;
  --orange:#F57C00;--orange-pale:#FFF3E0;
  --blue:#1565C0;--blue-pale:#E3F2FD;
  --red:#C62828;--red-pale:#FFEBEE;
  --purple:#6A1B9A;--purple-pale:#F3E5F5;
  --gray:#F5F5F5;--border:#E0E0E0;
  --text:#1A1A1A;--text2:#555;--text3:#999;
  --sidebar:240px;
  --radius:12px;--radius-sm:8px;
  --shadow:0 2px 8px rgba(0,0,0,.08);
  --font-head:'Nunito',sans-serif;
  --font:'Inter',sans-serif;
}
body{font-family:var(--font);background:#F0F4F0;color:var(--text);display:flex;min-height:100vh}

/* ── SIDEBAR ────────────────────────────────────────────── */
.sidebar{width:var(--sidebar);background:#fff;border-right:1px solid var(--border);display:flex;flex-direction:column;height:100vh;position:fixed;left:0;top:0;z-index:100;overflow-y:auto}
.sidebar-logo{padding:20px 18px 16px;border-bottom:1px solid #F5F5F5;display:flex;align-items:center;gap:10px;text-decoration:none}
.logo-icon{width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;overflow:hidden}
.logo-icon img{width:100%;height:100%;object-fit:contain;display:block}
.logo-text{font-family:var(--font-head);font-weight:800;font-size:17px;color:var(--green)}
.logo-sub{font-size:10px;color:var(--text3)}
.sidebar-user{padding:12px 14px;margin:10px;background:var(--green-pale);border-radius:10px;display:flex;align-items:center;gap:10px}
.avatar{width:36px;height:36px;border-radius:50%;background:var(--green);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;flex-shrink:0;font-family:var(--font-head)}
.user-name{font-weight:600;font-size:13px;color:var(--text);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.user-role{font-size:10px;color:var(--green);font-weight:700;text-transform:uppercase;letter-spacing:.5px}
.nav-section{padding:10px 18px 4px;font-size:10px;font-weight:700;color:var(--text3);text-transform:uppercase;letter-spacing:1px}
.nav-item{display:flex;align-items:center;gap:10px;padding:10px 16px;margin:1px 10px;border-radius:var(--radius-sm);cursor:pointer;font-size:13.5px;font-weight:500;color:var(--text2);text-decoration:none;transition:all .15s}
.nav-item:hover{background:#F1F8F1;color:var(--green)}
.nav-item.active{background:var(--green-pale);color:var(--green);font-weight:700}
.nav-icon{font-size:16px;width:20px;text-align:center;flex-shrink:0}
.nav-badge{margin-left:auto;background:var(--orange);color:#fff;font-size:10px;font-weight:700;padding:2px 7px;border-radius:20px}
.sidebar-footer{margin-top:auto;padding:10px;border-top:1px solid #F5F5F5}
.logout-link{display:flex;align-items:center;gap:10px;padding:10px 16px;border-radius:var(--radius-sm);font-size:13px;color:var(--text3);text-decoration:none;transition:all .15s}
.logout-link:hover{background:#FFF0F0;color:var(--red)}

/* ── MAIN ───────────────────────────────────────────────── */
.main{margin-left:var(--sidebar);flex:1;min-height:100vh;display:flex;flex-direction:column}
.topbar{background:#fff;border-bottom:1px solid var(--border);padding:0 28px;height:56px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:50}
.page-title{font-family:var(--font-head);font-weight:800;font-size:18px;color:var(--text)}
.topbar-right{display:flex;align-items:center;gap:12px}
.content{padding:24px 28px;flex:1}

/* ── FLASH MESSAGES ─────────────────────────────────────── */
.flash{padding:12px 16px;border-radius:var(--radius-sm);margin-bottom:20px;font-size:14px;font-weight:500;display:flex;align-items:center;gap:10px}
.flash-success{background:#E8F5E9;color:#2E7D32;border-left:4px solid #2E7D32}
.flash-error{background:#FFEBEE;color:#C62828;border-left:4px solid #C62828}
.flash-info{background:#E3F2FD;color:#1565C0;border-left:4px solid #1565C0}
.flash-warning{background:#FFF8E1;color:#E65100;border-left:4px solid #FF8F00}

/* ── CARDS ──────────────────────────────────────────────── */
.card{background:#fff;border-radius:var(--radius);padding:20px;border:1px solid var(--border);box-shadow:var(--shadow)}
.card-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:16px}
.card-title{font-family:var(--font-head);font-weight:700;font-size:15px;color:var(--text)}

/* ── STAT CARDS ─────────────────────────────────────────── */
.stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:24px}
.stat-card{background:#fff;border-radius:var(--radius);padding:18px 20px;display:flex;align-items:center;gap:14px;border:1px solid var(--border);box-shadow:var(--shadow)}
.stat-icon{width:50px;height:50px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:24px;flex-shrink:0}
.stat-val{font-family:var(--font-head);font-weight:800;font-size:28px;line-height:1;color:var(--text)}
.stat-label{font-size:12px;color:var(--text3);font-weight:500;margin-top:2px}

/* ── TABLES ─────────────────────────────────────────────── */
.table-wrap{overflow-x:auto}
table{width:100%;border-collapse:collapse}
table th{text-align:left;font-size:11px;font-weight:700;color:var(--text3);text-transform:uppercase;letter-spacing:.5px;padding:0 12px 10px;border-bottom:1px solid var(--border)}
table td{padding:12px;border-bottom:1px solid #F9F9F9;font-size:13.5px;color:var(--text2);vertical-align:middle}
table tr:last-child td{border-bottom:none}
table tr:hover td{background:#FAFAFA}

/* ── BADGES ─────────────────────────────────────────────── */
.badge{font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;display:inline-block;white-space:nowrap}
.badge-green{background:var(--green-pale);color:var(--green)}
.badge-orange{background:var(--orange-pale);color:var(--orange)}
.badge-purple{background:#F3E5F5;color:#6A1B9A}
.badge-red{background:var(--red-pale);color:var(--red)}
.badge-blue{background:var(--blue-pale);color:var(--blue)}
.badge-gray{background:#F5F5F5;color:#777}

/* ── BUTTONS ────────────────────────────────────────────── */
.btn{display:inline-flex;align-items:center;gap:6px;padding:9px 18px;border-radius:var(--radius-sm);font-size:13px;font-weight:600;cursor:pointer;border:none;text-decoration:none;transition:all .15s;font-family:var(--font)}
.btn-primary{background:var(--green);color:#fff}.btn-primary:hover{background:#1B5E20}
.btn-secondary{background:var(--green-pale);color:var(--green);border:1.5px solid var(--green-mid)}.btn-secondary:hover{background:var(--green);color:#fff}
.btn-blue{background:var(--blue-pale);color:var(--blue)}.btn-blue:hover{background:var(--blue);color:#fff}
.btn-red{background:var(--red-pale);color:var(--red)}.btn-red:hover{background:var(--red);color:#fff}
.btn-orange{background:var(--orange-pale);color:var(--orange)}.btn-orange:hover{background:var(--orange);color:#fff}
.btn-sm{padding:6px 12px;font-size:12px}

/* ── FORMS ──────────────────────────────────────────────── */
.form-group{margin-bottom:18px}
.form-label{display:block;font-size:13px;font-weight:600;color:var(--text2);margin-bottom:6px}
.form-control{width:100%;padding:10px 14px;border:1.5px solid var(--border);border-radius:var(--radius-sm);font-size:14px;font-family:var(--font);color:var(--text);background:#fff;transition:border .15s;outline:none}
.form-control:focus{border-color:var(--green2)}
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.form-grid-3{display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px}
select.form-control{cursor:pointer}
textarea.form-control{resize:vertical;min-height:90px}

/* ── PROFILE CARD ───────────────────────────────────────── */
.profile-header{background:linear-gradient(135deg,#2E7D32,#388E3C);border-radius:var(--radius);padding:24px;color:#fff;margin-bottom:20px;display:flex;align-items:center;gap:20px;position:relative;overflow:hidden}
.profile-header::before{content:'';position:absolute;top:-30px;right:-30px;width:150px;height:150px;border-radius:50%;background:rgba(255,255,255,.07)}
.profile-avatar{width:70px;height:70px;background:rgba(255,255,255,.2);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:32px;flex-shrink:0;border:3px solid rgba(255,255,255,.4)}
.profile-name{font-family:var(--font-head);font-size:22px;font-weight:800}
.profile-id{font-size:13px;opacity:.8;margin-top:3px}
.profile-meta{display:flex;gap:20px;margin-top:10px;flex-wrap:wrap}
.profile-meta span{font-size:13px;opacity:.9}
.access-code-box{margin-left:auto;background:rgba(255,255,255,.15);border-radius:10px;padding:12px 18px;text-align:center;flex-shrink:0}
.access-code-val{font-family:monospace;font-size:22px;letter-spacing:4px;font-weight:700}
.access-code-label{font-size:11px;opacity:.8;margin-top:2px}

/* ── TABS ───────────────────────────────────────────────── */
.tabs{display:flex;gap:4px;border-bottom:2px solid var(--border);margin-bottom:20px;overflow-x:auto}
.tab-btn{padding:10px 20px;font-size:13px;font-weight:600;color:var(--text3);cursor:pointer;border:none;background:none;border-bottom:2px solid transparent;margin-bottom:-2px;transition:all .15s;white-space:nowrap;font-family:var(--font)}
.tab-btn.active{color:var(--green);border-bottom-color:var(--green)}
.tab-content{display:none}.tab-content.active{display:block}

/* ── SECTION ROW ────────────────────────────────────────── */
.section-row{display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px}
.full-width{margin-bottom:20px}

/* ── RESPONSIVE ─────────────────────────────────────────── */
@media(max-width:768px){
  .sidebar{transform:translateX(-100%)}
  .main{margin-left:0}
  .stats-grid{grid-template-columns:1fr 1fr}
  .section-row,.form-grid,.form-grid-3{grid-template-columns:1fr}
}
</style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
  <a href="<?= APP_URL ?>/dashboard" class="sidebar-logo">
    <div class="logo-icon"><img src="<?= APP_URL ?>/img/logo1.png" alt="Daftar Sihi"></div>
    <div>
      <div class="logo-text">Daftar Sihi</div>
      <div class="logo-sub">Carnet Santé Digital</div>
    </div>
  </a>

  <?php
    $user = currentUser();
    $initials = strtoupper(substr($user['full_name'], 0, 1));
    $roleColors = ['admin'=>'var(--red)','hospital_staff'=>'var(--orange)','doctor'=>'var(--blue)','parent'=>'var(--green)','school'=>'#6A1B9A'];
    $roleColor  = $roleColors[$user['role']] ?? 'var(--green)';
  ?>
  <div class="sidebar-user">
    <div class="avatar" style="background:<?= $roleColor ?>"><?= $initials ?></div>
    <div style="min-width:0">
      <div class="user-name"><?= htmlspecialchars($user['full_name']) ?></div>
      <div class="user-role" style="color:<?= $roleColor ?>"><?= roleLabel($user['role']) ?></div>
    </div>
  </div>

  <!-- Navigation commune -->
  <div class="nav-section">Principal</div>
  <a href="<?= APP_URL ?>/dashboard" class="nav-item <?= $activePage==='dashboard'?'active':'' ?>">
    <span class="nav-icon">📊</span>Tableau de bord
  </a>

  <?php if (hasRole('admin','hospital_staff','doctor')): ?>
  <a href="<?= APP_URL ?>/children" class="nav-item <?= $activePage==='children'?'active':'' ?>">
    <span class="nav-icon">👶</span>Dossiers Enfants
  </a>
  <?php endif; ?>

  <!-- Navigation Admin / Staff -->
  <?php if (hasRole('admin','hospital_staff')): ?>
  <div class="nav-section">Administration</div>
  <a href="<?= APP_URL ?>/children/create" class="nav-item">
    <span class="nav-icon">➕</span>Nouveau Dossier
  </a>
  <a href="<?= APP_URL ?>/admin/users" class="nav-item <?= $activePage==='users'?'active':'' ?>">
    <span class="nav-icon">👥</span>Utilisateurs
    <?php
      try { $pendingCnt = (new UserModel())->countPending(); } catch(Exception $e) { $pendingCnt=0; }
      if ($pendingCnt > 0): ?>
      <span class="nav-badge" style="background:var(--orange)"><?= $pendingCnt ?></span>
    <?php endif; ?>
  </a>
  <a href="<?= APP_URL ?>/admin/users?status=pending" class="nav-item <?= (($activePage==='users')&&(($_GET['status']??'')==='pending'))?'active':'' ?>">
    <span class="nav-icon">⏳</span>En attente
    <?php if ($pendingCnt > 0): ?>
    <span class="nav-badge" style="background:var(--orange)"><?= $pendingCnt ?></span>
    <?php endif; ?>
  </a>
  <a href="<?= APP_URL ?>/admin/schools" class="nav-item <?= $activePage==='schools'?'active':'' ?>">
    <span class="nav-icon">🏫</span>Écoles
  </a>
  <?php endif; ?>

  <!-- Badge lecture seule pour hospital_staff (pas admin) -->
  <?php if (hasRole('hospital_staff') && !hasRole('admin')): ?>
  <div style="padding:8px 16px;margin:4px 10px;background:#FFF3E0;border-radius:6px;font-size:11px;color:var(--orange);font-weight:600">
    🏥 Personnel Hospitalier
  </div>
  <?php endif; ?>

  <!-- Navigation Parent -->
  <?php if (hasRole('parent')): ?>
  <div class="nav-section">Mon Espace</div>
  <a href="<?= APP_URL ?>/parent/link" class="nav-item">
    <span class="nav-icon">🔗</span>Lier un enfant
  </a>
  <a href="<?= APP_URL ?>/parent/notifications" class="nav-item <?= $activePage==='notifications'?'active':'' ?>">
    <span class="nav-icon">🔔</span>Notifications
  </a>
  <?php endif; ?>

  <!-- Navigation École -->
  <?php if (hasRole('school')): ?>
  <div class="nav-section">Mon École</div>
  <a href="<?= APP_URL ?>/dashboard" class="nav-item <?= $activePage==='dashboard'?'active':'' ?>">
    <span class="nav-icon">👶</span>Mes Élèves
  </a>
  <div style="padding:8px 16px;margin:4px 10px;background:var(--orange-pale);border-radius:6px;font-size:11px;color:var(--orange);font-weight:600">
    🔒 Accès lecture seule
  </div>
  <?php endif; ?>

  <div class="sidebar-footer">
    <a href="<?= APP_URL ?>/logout" class="logout-link">🚪 Déconnexion</a>
  </div>
</aside>

<!-- MAIN -->
<main class="main">
<div class="topbar">
  <div class="page-title"><?= $pageTitle ?? 'Tableau de bord' ?></div>
  <div class="topbar-right">
    <span style="font-size:13px;color:var(--text3)"><?= date('d/m/Y') ?></span>
  </div>
</div>
<div class="content">
<?php $flash = getFlash(); if ($flash): ?>
<div class="flash flash-<?= $flash['type'] ?>">
  <?php
  $icons = ['success'=>'✅','error'=>'❌','warning'=>'⚠️','info'=>'ℹ️'];
  echo $icons[$flash['type']] ?? 'ℹ️';
  ?>
  <?= htmlspecialchars($flash['message']) ?>
</div>
<?php endif; ?>
