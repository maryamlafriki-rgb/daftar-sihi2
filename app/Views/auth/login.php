<?php 
if (!function_exists('getFlash')) { require_once __DIR__ . '/../../../config/app.php'; }
$imgBase = APP_URL . '/img';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Connexion | DAFTAR SIHI</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
:root { --blue:#006d73; --green:#27ae60; --orange:#f9a825; }
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'Poppins',sans-serif;background:linear-gradient(135deg,var(--blue),var(--green));min-height:100vh;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:1.5rem}
.top-bar{position:fixed;top:0;left:0;right:0;background:white;box-shadow:0 3px 8px rgba(0,0,0,0.08);padding:10px 0;z-index:999}
.top-bar .container{display:flex;align-items:center;justify-content:space-between}
.brand{display:flex;align-items:center;gap:8px;text-decoration:none}
.brand img{height:48px;width:auto}
.brand strong{font-size:20px;font-weight:700;color:var(--blue)}
.login-card{width:100%;max-width:440px;padding:3rem 2.5rem;border-radius:25px;box-shadow:0 25px 60px rgba(0,0,0,0.25);background:#fff;margin-top:70px;animation:fadeUp 0.5s ease}
@keyframes fadeUp{from{opacity:0;transform:translateY(30px)}to{opacity:1;transform:translateY(0)}}
.logo-wrap{width:90px;height:90px;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1.5rem;box-shadow:0 8px 20px rgba(0,0,0,0.18);overflow:hidden;transition:transform 0.3s;background:#f8f9fa}
.logo-wrap:hover{transform:scale(1.1)}
.logo-wrap img{width:80%;height:80%;object-fit:contain}
.login-title{font-size:1.8rem;font-weight:700;color:var(--blue);text-align:center;margin-bottom:0.3rem}
.login-subtitle{text-align:center;color:#777;font-size:0.88rem;margin-bottom:1.8rem}
.flash-box{padding:12px 16px;border-radius:12px;margin-bottom:1.2rem;font-size:0.85rem;font-weight:500;display:flex;align-items:flex-start;gap:8px}
.flash-error{background:#FFEBEE;color:#C62828;border-left:4px solid #C62828}
.flash-success{background:#E8F5E9;color:#2E7D32;border-left:4px solid #27ae60}
.flash-warning{background:#FFF8E1;color:#E65100;border-left:4px solid #ff8f00}
.flash-info{background:#E3F2FD;color:#1565C0;border-left:4px solid #1565C0}
.form-label{color:var(--blue);font-weight:600;font-size:0.88rem;margin-bottom:5px;display:block}
.input-group-text{background:#f8f9fa;border-right:none;color:var(--blue);border-radius:12px 0 0 12px!important}
.form-control{border-left:none;border-radius:0 12px 12px 0!important;padding:11px 14px;font-size:0.9rem;color:#333;transition:border-color 0.2s}
.form-control:focus{border-color:var(--green);box-shadow:0 0 0 0.15rem rgba(39,174,96,0.2)}
.password-toggle{cursor:pointer;background:#f8f9fa;border-left:none;border-radius:0 12px 12px 0!important}
.btn-login{background:var(--orange);color:white;border:none;border-radius:12px;padding:13px;font-size:0.95rem;font-weight:600;width:100%;transition:background 0.3s,transform 0.2s;cursor:pointer}
.btn-login:hover{background:#f57f17;transform:translateY(-2px)}
.link-green{color:var(--green);font-weight:600;text-decoration:none}
.link-green:hover{color:#1a7a3c;text-decoration:underline}
.page-footer{color:rgba(255,255,255,0.75);font-size:0.8rem;text-align:center;margin-top:1.5rem}
</style>
</head>
<body>
<div class="top-bar">
  <div class="container">
    <a href="<?= APP_URL ?>/" class="brand">
      <img src="<?= $imgBase ?>/logo1.png" alt="Daftar Sihi">
      <strong>Daftar Sihi</strong>
    </a>
    <div>
      <a href="<?= APP_URL ?>/register" class="btn btn-sm btn-outline-success">Inscription</a>
    </div>
  </div>
</div>

<div class="login-card">
  <div class="logo-wrap">
    <img src="<?= $imgBase ?>/logo1.png" alt="Daftar Sihi">
  </div>
  <div class="login-title">DAFTAR SIHI</div>
  <div class="login-subtitle">Carnet Médical Numérique</div>

  <?php $flash = getFlash(); if ($flash): ?>
  <div class="flash-box flash-<?= htmlspecialchars($flash['type']) ?>">
    <i class="bi bi-<?= $flash['type']==='error'?'exclamation-circle':($flash['type']==='success'?'check-circle':'info-circle') ?>"></i>
    <span><?= htmlspecialchars($flash['message']) ?></span>
  </div>
  <?php endif; ?>

  <form method="POST" action="<?= APP_URL ?>/login" novalidate>
    <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">

    <div class="mb-3">
      <label class="form-label">Adresse email</label>
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
        <input type="email" name="email" class="form-control" placeholder="exemple@email.com"
               required autofocus value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
      </div>
    </div>

    <div class="mb-3">
      <label class="form-label">Mot de passe</label>
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-lock"></i></span>
        <input type="password" name="password" id="passwordField" class="form-control" placeholder="••••••••" required>
        <span class="input-group-text password-toggle" onclick="togglePassword()">
          <i class="bi bi-eye" id="toggleIcon"></i>
        </span>
      </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
      <div class="form-check">
        <input class="form-check-input" type="checkbox" id="remember" name="remember">
        <label class="form-check-label" for="remember" style="font-size:0.85rem">Se souvenir</label>
      </div>
      <a href="#" class="link-green" style="font-size:0.85rem">Mot de passe oublié ?</a>
    </div>

    <button type="submit" class="btn-login">
      <i class="bi bi-box-arrow-in-right me-2"></i>Connexion
    </button>
  </form>

  <p class="text-center mt-4 text-muted" style="font-size:0.88rem">
    Pas encore de compte ? <a href="<?= APP_URL ?>/register" class="link-green">Créer un compte</a>
  </p>
</div>

<div class="page-footer">&copy; 2026 Daftar Sihi — Carnet médical numérique</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function togglePassword(){
  const p=document.getElementById('passwordField'),i=document.getElementById('toggleIcon');
  if(p.type==='password'){p.type='text';i.classList.replace('bi-eye','bi-eye-slash');}
  else{p.type='password';i.classList.replace('bi-eye-slash','bi-eye');}
}
</script>
</body>
</html>
