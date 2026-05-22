<?php
// index.php — XAMPP compatible
require_once __DIR__ . '/config/app.php';

foreach (glob(__DIR__ . '/app/Models/*.php')      as $f) require_once $f;
foreach (glob(__DIR__ . '/app/Controllers/*.php') as $f) require_once $f;

// ── Path resolution robuste ──────────────────────────────────
$requestUri  = str_replace('\\', '/', parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$scriptDir   = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$base        = rtrim($scriptDir, '/');

// Strip the base path to get just the route
if ($base !== '' && str_starts_with($requestUri, $base)) {
    $path = substr($requestUri, strlen($base));
} else {
    $path = $requestUri;
}
$path   = trim($path, '/');
$method = $_SERVER['REQUEST_METHOD'];

// ── ROUTES STATIQUES ─────────────────────────────────────────
$routes = [
    ['GET',  '',                      'AuthController',      'showIndex'],
    ['GET',  'login',                 'AuthController',      'showLogin'],
    ['POST', 'login',                 'AuthController',      'login'],
    ['GET',  'logout',                'AuthController',      'logout'],
    ['GET',  'register',              'AuthController',      'showRegister'],
    ['POST', 'register',              'AuthController',      'register'],

    ['GET',  'dashboard',             'DashboardController', 'index'],

    ['GET',  'children',              'ChildController',     'index'],
    ['GET',  'children/create',       'ChildController',     'create'],
    ['POST', 'children/store',        'ChildController',     'store'],
    ['POST', 'children/link',         'ChildController',     'linkParent'],

    ['GET',  'admin/users',           'AdminController',     'users'],
    ['GET',  'admin/users/create',    'AdminController',     'createUser'],
    ['POST', 'admin/users/store',     'AdminController',     'storeUser'],
    ['GET',  'admin/schools',         'AdminController',     'schools'],
    ['POST', 'admin/schools/assign',  'AdminController',     'assignChildToSchool'],

    ['POST', 'doctor/vaccination/store',  'DoctorController', 'storeVaccination'],
    ['POST', 'doctor/consultation/store', 'DoctorController', 'storeConsultation'],
    ['POST', 'doctor/growth/store',       'DoctorController', 'storeGrowth'],
    ['POST', 'doctor/allergy/store',      'DoctorController', 'storeAllergy'],

    ['GET',  'parent/link',               'ParentController', 'linkForm'],
    ['GET',  'parent/notifications',      'ParentController', 'notifications'],

    ['GET',  'school/dashboard',          'SchoolController', 'dashboard'],
];

// ── ROUTES DYNAMIQUES ────────────────────────────────────────
$dynamicRoutes = [
    ['GET',  'children/(\\d+)',                     'ChildController',  'show'],
    ['GET',  'children/(\\d+)/add-vaccination',     'DoctorController', 'addVaccination'],
    ['GET',  'children/(\\d+)/add-consultation',    'DoctorController', 'addConsultation'],
    ['GET',  'children/(\\d+)/add-growth',          'DoctorController', 'addGrowth'],
    ['POST', 'children/(\\d+)/upload',              'ChildController',  'uploadDocument'],
    ['POST', 'doctor/vaccination/(\\d+)/done',      'DoctorController', 'markVaccineDone'],
    ['POST', 'admin/users/(\\d+)/approve',          'AdminController',  'approveUser'],
    ['POST', 'admin/users/(\\d+)/reject',           'AdminController',  'rejectUser'],
    ['POST', 'admin/users/(\\d+)/toggle',           'AdminController',  'toggleUser'],
    ['POST', 'admin/schools/remove/(\\d+)/(\\d+)',  'AdminController',  'removeSchoolChild'],
    ['GET',  'school/child/(\\d+)',                 'SchoolController', 'viewChild'],
];

$matched = false;
foreach ($routes as [$rm, $rp, $ctrl, $action]) {
    if ($method === $rm && $path === $rp) {
        (new $ctrl())->$action();
        $matched = true;
        break;
    }
}
if (!$matched) {
    foreach ($dynamicRoutes as [$rm, $pattern, $ctrl, $action]) {
        if ($method === $rm && preg_match('#^'.$pattern.'$#', $path, $m)) {
            array_shift($m);
            (new $ctrl())->$action(...array_map('intval', $m));
            $matched = true;
            break;
        }
    }
}
if (!$matched) {
    http_response_code(404);
    // Debug info pour faciliter le diagnostic
    $debugBase = defined('APP_BASE') ? APP_BASE : $base;
    echo '<!DOCTYPE html><html><head><meta charset="UTF-8"><title>404 — Daftar Sihi</title>
    <style>body{font-family:sans-serif;display:flex;align-items:center;justify-content:center;min-height:100vh;background:#F0F4F0;margin:0}
    .b{text-align:center;background:#fff;padding:40px 60px;border-radius:16px;box-shadow:0 4px 20px rgba(0,0,0,.1);max-width:500px}
    h1{color:#006d73;font-size:56px;margin:0}p{color:#666}a{color:#27ae60;font-weight:bold}
    code{background:#f0f4f0;padding:4px 8px;border-radius:6px;font-size:13px;display:block;margin:8px 0}</style></head>
    <body><div class="b">
    <h1>404</h1><p>Page introuvable</p>
    <p style="font-size:13px;color:#999">
      Route: <code>' . htmlspecialchars($path ?: '(vide — page accueil)') . '</code>
      URI: <code>' . htmlspecialchars($requestUri) . '</code>
      Base: <code>' . htmlspecialchars($debugBase) . '</code>
    </p>
    <a href="' . APP_URL . '/login">← Se connecter</a>
    </div></body></html>';
}
