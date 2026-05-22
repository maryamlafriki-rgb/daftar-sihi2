<?php if (!function_exists('getFlash')) { require_once __DIR__ . '/../../../config/app.php'; } 
$imgBase = APP_URL . '/img';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Inscription — Daftar Sihi</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
:root{--blue:#006d73;--green:#27ae60;--orange:#f9a825}
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'Poppins',sans-serif;background:linear-gradient(135deg,var(--blue),var(--green));min-height:100vh;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:1.5rem}

/* ── Top bar (same as login) ── */
.top-bar{position:fixed;top:0;left:0;right:0;background:white;box-shadow:0 3px 8px rgba(0,0,0,0.08);padding:10px 0;z-index:999}
.top-bar .container{display:flex;align-items:center;justify-content:space-between}
.brand{display:flex;align-items:center;gap:8px;text-decoration:none}
.brand img{height:48px;width:auto}
.brand strong{font-size:20px;font-weight:700;color:var(--blue)}

/* ── Card (same as login) ── */
.register-card{width:100%;max-width:560px;padding:2.6rem 2.4rem;border-radius:25px;box-shadow:0 25px 60px rgba(0,0,0,0.25);background:#fff;margin-top:76px;margin-bottom:20px;animation:fadeUp 0.5s ease}
@keyframes fadeUp{from{opacity:0;transform:translateY(30px)}to{opacity:1;transform:translateY(0)}}

/* ── Logo (same circle as login) ── */
.logo-wrap{width:90px;height:90px;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1.2rem;box-shadow:0 8px 20px rgba(0,0,0,0.18);overflow:hidden;transition:transform 0.3s;background:#f8f9fa}
.logo-wrap:hover{transform:scale(1.1)}
.logo-wrap img{width:80%;height:80%;object-fit:contain}
.login-title{font-size:1.8rem;font-weight:700;color:var(--blue);text-align:center;margin-bottom:0.2rem}
.login-subtitle{text-align:center;color:#777;font-size:0.88rem;margin-bottom:1.4rem}

/* ── Flash messages (same as login) ── */
.flash-box{padding:12px 16px;border-radius:12px;margin-bottom:1rem;font-size:0.85rem;font-weight:500;display:flex;align-items:flex-start;gap:8px}
.flash-error{background:#FFEBEE;color:#C62828;border-left:4px solid #C62828}
.flash-success{background:#E8F5E9;color:#2E7D32;border-left:4px solid #27ae60}
.flash-warning{background:#FFF8E1;color:#E65100;border-left:4px solid #ff8f00}
.flash-info{background:#E3F2FD;color:#1565C0;border-left:4px solid #1565C0}

/* ── Warning box ── */
.warning-box{background:#FFF8E1;border-radius:12px;padding:11px 14px;font-size:0.83rem;color:#E65100;margin-bottom:1.2rem;line-height:1.5;display:flex;gap:8px;border-left:4px solid #ff8f00}

/* ── Form elements (same style as login) ── */
.form-label{color:var(--blue);font-weight:600;font-size:0.88rem;margin-bottom:5px;display:block}
.form-label span{color:#C62828;margin-left:2px}
.input-group-text{background:#f8f9fa;border-right:none;color:var(--blue);border-radius:12px 0 0 12px!important}
.form-control{border-left:none;border-radius:0 12px 12px 0!important;padding:11px 14px;font-size:0.9rem;color:#333;transition:border-color 0.2s}
.form-control:focus{border-color:var(--green);box-shadow:0 0 0 0.15rem rgba(39,174,96,0.2)}
.form-control-full{border-left:1px solid #dee2e6!important;border-radius:12px!important;padding:11px 14px;font-size:0.9rem;color:#333;transition:border-color 0.2s;width:100%}
.form-control-full:focus{border-color:var(--green);box-shadow:0 0 0 0.15rem rgba(39,174,96,0.2);outline:none}

/* ── Role cards ── */
.role-select{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:1.2rem}
.role-card{border:2px solid #E0E0E0;border-radius:14px;padding:14px 10px;cursor:pointer;transition:all .15s;text-align:center;background:#fff}
.role-card:hover{border-color:#4CAF50;background:#F9FFF9}
.role-card.selected{border-color:var(--blue);background:#E8F5E9}
.role-icon{font-size:26px;margin-bottom:6px}
.role-name{font-weight:700;font-size:13.5px;color:#1a1a1a}
.role-desc{font-size:11px;color:#888;margin-top:2px}

/* ── School fields ── */
.school-fields{display:none}
.school-fields.show{display:block}
.school-info-box{background:#E3F2FD;border-radius:12px;padding:11px 14px;font-size:0.83rem;color:#1565C0;margin-bottom:14px;border-left:4px solid #1565C0}

/* ── Submit button (same orange as login) ── */
.btn-register{background:var(--orange);color:white;border:none;border-radius:12px;padding:13px;font-size:0.95rem;font-weight:600;width:100%;transition:background 0.3s,transform 0.2s;cursor:pointer;margin-top:8px}
.btn-register:hover{background:#f57f17;transform:translateY(-2px)}

/* ── Footer links ── */
.link-green{color:var(--green);font-weight:600;text-decoration:none}
.link-green:hover{color:#1a7a3c;text-decoration:underline}
.page-footer{color:rgba(255,255,255,0.75);font-size:0.8rem;text-align:center;margin-top:1rem;margin-bottom:0.5rem}

/* ── Section divider ── */
.section-divider{font-size:0.8rem;font-weight:600;color:#aaa;text-transform:uppercase;letter-spacing:1px;margin:1rem 0 0.6rem;display:flex;align-items:center;gap:10px}
.section-divider::before,.section-divider::after{content:'';flex:1;height:1px;background:#eee}
</style>
</head>
<body>

<!-- Top bar (same as login) -->
<div class="top-bar">
  <div class="container">
    <a href="<?= APP_URL ?>/" class="brand">
      <img src="<?= $imgBase ?>/logo1.png" alt="Daftar Sihi">
      <strong>Daftar Sihi</strong>
    </a>
    <div>
      <a href="<?= APP_URL ?>/login" class="btn btn-sm btn-outline-success">Connexion</a>
    </div>
  </div>
</div>

<!-- Register card -->
<div class="register-card">

  <!-- Logo (same circle as login) -->
  <div class="logo-wrap">
    <img src="<?= $imgBase ?>/logo1.png" alt="Daftar Sihi">
  </div>
  <div class="login-title">DAFTAR SIHI</div>
  <div class="login-subtitle">Créer un compte — Carnet Médical Numérique</div>

  <!-- Warning: validation requise -->
  <div class="warning-box">
    <i class="bi bi-hourglass-split"></i>
    <span>Après inscription, votre compte sera soumis à la <strong>validation d'un administrateur</strong> avant de pouvoir accéder au système.</span>
  </div>

  <!-- Flash message -->
  <?php $flash = getFlash(); if ($flash): ?>
  <div class="flash-box flash-<?= htmlspecialchars($flash['type']) ?>">
    <i class="bi bi-<?= $flash['type']==='error'?'exclamation-circle':($flash['type']==='success'?'check-circle':'info-circle') ?>"></i>
    <span><?= htmlspecialchars($flash['message']) ?></span>
  </div>
  <?php endif; ?>

  <form method="POST" action="<?= APP_URL ?>/register" id="regForm">
    <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
    <input type="hidden" name="role" id="roleInput" value="parent">

    <!-- Rôle -->
    <div class="section-divider">Je suis</div>
    <div class="role-select">
      <label class="role-card selected" onclick="selectRole('parent', this)">
        <div class="role-icon">👨‍👩‍👧</div>
        <div class="role-name">Parent</div>
        <div class="role-desc">Accéder au dossier de mon enfant</div>
      </label>
      <label class="role-card" onclick="selectRole('school', this)">
        <div class="role-icon">🏫</div>
        <div class="role-name">École</div>
        <div class="role-desc">Suivi des élèves (médical)</div>
      </label>
    </div>

    <!-- Infos personnelles -->
    <div class="section-divider">Informations personnelles</div>

    <div class="mb-3">
      <label class="form-label">Nom complet <span>*</span></label>
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-person"></i></span>
        <input type="text" name="full_name" class="form-control" required placeholder="Prénom Nom" autofocus>
      </div>
    </div>

    <div class="row g-2 mb-3">
      <div class="col-7">
        <label class="form-label">Email <span>*</span></label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-envelope"></i></span>
        <input type="email" name="email" class="form-control" required placeholder="votre@email.com">
        </div>
      </div>
      <div class="col-5">
        <label class="form-label">Téléphone</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-telephone"></i></span>
          <input type="tel" name="phone" class="form-control" placeholder="06XXXXXXXX">
        </div>
      </div>
    </div>

    <div class="row g-2 mb-3">
      <div class="col-6">
        <label class="form-label">Mot de passe <span>*</span></label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-lock"></i></span>
          <input type="password" name="password" id="pwField" class="form-control" required minlength="8" placeholder="Min. 8 caractères">
          <span class="input-group-text" style="cursor:pointer;border-left:none;border-radius:0 12px 12px 0!important;background:#f8f9fa" onclick="togglePw('pwField','pwIcon')">
            <i class="bi bi-eye" id="pwIcon"></i>
          </span>
        </div>
      </div>
      <div class="col-6">
        <label class="form-label">Confirmer <span>*</span></label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
          <input type="password" name="password_confirm" id="pw2Field" class="form-control" required minlength="8">
          <span class="input-group-text" style="cursor:pointer;border-left:none;border-radius:0 12px 12px 0!important;background:#f8f9fa" onclick="togglePw('pw2Field','pw2Icon')">
            <i class="bi bi-eye" id="pw2Icon"></i>
          </span>
        </div>
      </div>
    </div>

    <!-- Champs école (conditionnels) -->
    <div class="school-fields" id="schoolFields">
      <div class="school-info-box">
        <i class="bi bi-building me-1"></i> Informations de l'établissement scolaire
      </div>
      <div class="mb-3">
        <label class="form-label">Nom de l'école <span>*</span></label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-building"></i></span>
          <input type="text" name="school_name" class="form-control" placeholder="ex: École Al Amal">
        </div>
      </div>
      <div class="row g-2 mb-3">
        <div class="col-6">
          <label class="form-label">Ville</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
            <input type="text" name="school_city" class="form-control" placeholder="Casablanca">
          </div>
        </div>
        <div class="col-6">
          <label class="form-label">Adresse</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-map"></i></span>
            <input type="text" name="school_address" class="form-control">
          </div>
        </div>
      </div>
    </div>

    <!-- Submit -->
    <button type="submit" class="btn-register">
      <i class="bi bi-send me-2"></i>Soumettre ma demande
    </button>
  </form>

  <p class="text-center mt-3 text-muted" style="font-size:0.88rem">
    Déjà un compte ? <a href="<?= APP_URL ?>/login" class="link-green">Se connecter</a>
  </p>
</div>

<div class="page-footer">&copy; 2026 Daftar Sihi — Carnet médical numérique</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function selectRole(role, el) {
  document.getElementById('roleInput').value = role;
  document.querySelectorAll('.role-card').forEach(c => c.classList.remove('selected'));
  el.classList.add('selected');
  document.getElementById('schoolFields').className = 'school-fields' + (role === 'school' ? ' show' : '');
}
function togglePw(fieldId, iconId) {
  const f = document.getElementById(fieldId), i = document.getElementById(iconId);
  if (f.type === 'password') { f.type = 'text'; i.classList.replace('bi-eye','bi-eye-slash'); }
  else { f.type = 'password'; i.classList.replace('bi-eye-slash','bi-eye'); }
}
</script>
</body>
</html>