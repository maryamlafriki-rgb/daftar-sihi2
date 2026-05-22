<?php
// config/app.php v3.0

$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
define('APP_BASE', rtrim($scriptDir, '/'));
define('APP_URL',  'http://' . $_SERVER['HTTP_HOST'] . APP_BASE);
define('APP_NAME', 'Daftar Sihi');
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('MAX_FILE_SIZE', 10 * 1024 * 1024);
define('ALLOWED_EXTENSIONS', ['pdf','jpg','jpeg','png']);

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_strict_mode', 1);
    session_start();
}

spl_autoload_register(function (string $class): void {
    foreach ([
        __DIR__ . '/../app/Controllers/' . $class . '.php',
        __DIR__ . '/../app/Models/'      . $class . '.php',
        __DIR__ . '/../app/Middleware/'  . $class . '.php',
    ] as $p) {
        if (file_exists($p)) { require_once $p; return; }
    }
});

require_once __DIR__ . '/database.php';

// ── Helpers ───────────────────────────────────────────────────
function redirect(string $path): void {
    header('Location: ' . APP_URL . $path);
    exit;
}
function isLoggedIn(): bool { return isset($_SESSION['user_id']); }
function currentUser(): ?array { return $_SESSION['user'] ?? null; }
function hasRole(string ...$roles): bool {
    $u = currentUser();
    return $u && in_array($u['role'], $roles, true);
}
function sanitize(string $s): string {
    return htmlspecialchars(strip_tags(trim($s)), ENT_QUOTES, 'UTF-8');
}
function generateCode(int $len = 8): string {
    $c = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $out = '';
    for ($i = 0; $i < $len; $i++) $out .= $c[random_int(0, strlen($c)-1)];
    return $out;
}
function generateToken(int $bytes = 32): string { return bin2hex(random_bytes($bytes)); }
function formatDate(?string $d): string { return $d ? date('d/m/Y', strtotime($d)) : '—'; }
function calculateAge(string $b): string {
    $diff = (new DateTime())->diff(new DateTime($b));
    if ($diff->y > 0) return $diff->y . ' an' . ($diff->y > 1 ? 's' : '');
    if ($diff->m > 0) return $diff->m . ' mois';
    return $diff->d . ' jour' . ($diff->d > 1 ? 's' : '');
}
function calculateBMI(float $w, float $h): float {
    return $h > 0 ? round($w / (($h/100)**2), 2) : 0;
}
function csrfToken(): string {
    if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = generateToken(16);
    return $_SESSION['csrf_token'];
}
function verifyCsrf(string $t): bool {
    return !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $t);
}
function flashMessage(string $type, string $msg): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $msg];
}
function getFlash(): ?array {
    if (empty($_SESSION['flash'])) return null;
    $f = $_SESSION['flash']; unset($_SESSION['flash']); return $f;
}

// Label lisible du rôle
function roleLabel(string $role): string {
    return match($role) {
        'admin'          => 'Administrateur',
        'hospital_staff' => 'Personnel Hospitalier',
        'doctor'         => 'Médecin',
        'parent'         => 'Parent',
        'school'         => 'École',
        default          => $role,
    };
}

// Label lisible du statut
function statusLabel(string $s): string {
    return match($s) {
        'pending'  => 'En attente',
        'approved' => 'Approuvé',
        'rejected' => 'Refusé',
        default    => $s,
    };
}
