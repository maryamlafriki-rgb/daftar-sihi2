<?php $pageTitle = 'Gestion des Écoles'; $activePage = 'schools'; ?>
<?php require_once __DIR__ . '/../shared/header.php'; ?>

<div class="section-row">
  <!-- Liste des écoles -->
  <div class="card">
    <div class="card-header">
      <div class="card-title">🏫 Écoles approuvées (<?= count($schools) ?>)</div>
    </div>
    <?php if (empty($schools)): ?>
    <p style="text-align:center;color:var(--text3);padding:24px">Aucune école approuvée. <a href="<?= APP_URL ?>/admin/users/create" style="color:var(--green)">Créer une école</a></p>
    <?php else: ?>
    <div style="display:flex;flex-direction:column;gap:0">
      <?php foreach ($schools as $s): ?>
      <div style="padding:14px 0;border-bottom:1px solid #F5F5F5;display:flex;align-items:center;gap:14px">
        <div style="width:42px;height:42px;border-radius:10px;background:var(--blue-pale);display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0">🏫</div>
        <div style="flex:1">
          <div style="font-weight:700;font-size:14px"><?= htmlspecialchars($s['school_name'] ?? $s['full_name']) ?></div>
          <div style="font-size:12px;color:var(--text3)"><?= htmlspecialchars($s['school_city'] ?? '') ?> — <?= htmlspecialchars($s['email']) ?></div>
        </div>
        <span class="badge badge-blue"><?= $s['id'] ?> enfants</span>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>

  <!-- Associer enfant à école -->
  <div class="card">
    <div class="card-header">
      <div class="card-title">🔗 Associer un enfant à une école</div>
    </div>
    <form method="POST" action="<?= APP_URL ?>/admin/schools/assign">
      <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
      <div class="form-group">
        <label class="form-label">École</label>
        <select name="school_id" class="form-control" required>
          <option value="">-- Sélectionner une école --</option>
          <?php foreach ($schools as $s): ?>
          <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['school_name'] ?? $s['full_name']) ?> (<?= htmlspecialchars($s['school_city'] ?? '') ?>)</option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Enfant</label>
        <select name="child_id" class="form-control" required>
          <option value="">-- Sélectionner un enfant --</option>
          <?php foreach ($children as $c): ?>
          <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['full_name']) ?> (<?= $c['medical_id'] ?>)</option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Notes (optionnel)</label>
        <input type="text" name="notes" class="form-control" placeholder="ex: Classe de maternelle">
      </div>
      <button type="submit" class="btn btn-primary">🔗 Associer</button>
    </form>
  </div>
</div>

<!-- Liste des associations -->
<div class="card full-width">
  <div class="card-header">
    <div class="card-title">📋 Toutes les associations école ↔ enfant</div>
  </div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>École</th><th>Enfant</th><th>ID Médical</th><th>Notes</th><th>Date association</th><th>Action</th></tr></thead>
      <tbody>
      <?php foreach ($associations as $a): ?>
      <tr>
        <td style="font-weight:600">🏫 <?= htmlspecialchars($a['school_name']) ?></td>
        <td><?= htmlspecialchars($a['child_name']) ?></td>
        <td><code style="font-size:11px;background:#F5F5F5;padding:2px 6px;border-radius:4px"><?= $a['medical_id'] ?></code></td>
        <td style="font-size:12px;color:var(--text3)"><?= htmlspecialchars($a['notes'] ?? '—') ?></td>
        <td style="font-size:12px;color:var(--text3)"><?= formatDate($a['assigned_at']) ?></td>
        <td>
          <form method="POST" action="<?= APP_URL ?>/admin/schools/remove/<?= $a['school_id'] ?>/<?= $a['child_id'] ?>">
            <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
            <button class="btn btn-red btn-sm" onclick="return confirm('Supprimer cette association ?')">Retirer</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php if (empty($associations)): ?>
      <tr><td colspan="6" style="text-align:center;color:var(--text3);padding:24px">Aucune association</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../shared/footer.php'; ?>
