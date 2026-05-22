<?php
// app/Views/parent_view/link_child.php
$pageTitle = 'Lier un enfant'; $activePage = 'link';
require_once __DIR__ . '/../shared/header.php'; ?>
<div style="max-width:480px;margin:0 auto;text-align:center;padding-top:20px">
  <div style="font-size:56px;margin-bottom:16px">🔗</div>
  <h2 style="font-family:var(--font-head);font-size:22px;margin-bottom:8px">Lier le dossier de votre enfant</h2>
  <p style="color:var(--text3);font-size:14px;margin-bottom:28px">Entrez le code d'accès de 8 caractères fourni par l'hôpital lors de l'enregistrement de votre enfant.</p>
  <div class="card">
    <form method="POST" action="<?= APP_URL ?>/children/link">
      <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
      <div class="form-group" style="text-align:left">
        <label class="form-label">Code d'accès</label>
        <input type="text" name="access_code" class="form-control" placeholder="ex: AB3D7K9P" maxlength="8" style="text-transform:uppercase;letter-spacing:4px;font-size:20px;font-weight:700;text-align:center" required autofocus>
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%">Accéder au dossier</button>
    </form>
    <div style="margin-top:16px;font-size:12px;color:var(--text3)">
      Le code se trouve sur le document remis par l'hôpital lors de la naissance.
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../shared/footer.php'; ?>
