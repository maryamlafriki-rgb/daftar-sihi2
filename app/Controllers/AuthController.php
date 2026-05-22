<?php
// app/Controllers/AuthController.php v3.1 — CORRIGÉ
// ✅ FIX : notification envoyée à tous les admins (plus d'ID hardcodé)
// ✅ FIX : validation du rôle élargie pour inclure 'school'

class AuthController {
    private UserModel $userModel;

    public function __construct() {
        $this->userModel = new UserModel();
    }

    public function showIndex(): void {
        // If already logged in, redirect to dashboard
        if (isLoggedIn()) { redirect('/dashboard'); return; }
        require_once __DIR__ . '/../Views/auth/index.php';
    }

    public function showLogin(): void {
        AuthMiddleware::guestOnly();
        require_once __DIR__ . '/../Views/auth/login.php';
    }

    public function login(): void {
        AuthMiddleware::guestOnly();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('/login'); return; }
        if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
            flashMessage('error', 'Token invalide. Réessayez.');
            redirect('/login'); return;
        }

        $email    = sanitize($_POST['email']    ?? '');
        $password = $_POST['password']           ?? '';

        if (!$email || !$password) {
            flashMessage('error', 'Email et mot de passe requis.');
            redirect('/login'); return;
        }

        $user = $this->userModel->findByEmail($email);
        if (!$user || !password_verify($password, $user['password'])) {
            flashMessage('error', 'Email ou mot de passe incorrect.');
            redirect('/login'); return;
        }

        // ── Vérifier le statut du compte ──────────────────────
        if ($user['status'] === 'pending') {
            flashMessage('warning', '⏳ Votre compte est en attente de validation par un administrateur. Vous serez contacté prochainement.');
            redirect('/login'); return;
        }

        if ($user['status'] === 'rejected') {
            $msg = '❌ Votre demande de compte a été refusée.';
            if (!empty($user['rejected_reason'])) $msg .= ' Raison : ' . $user['rejected_reason'];
            flashMessage('error', $msg);
            redirect('/login'); return;
        }

        if (!$user['is_active']) {
            flashMessage('error', 'Compte désactivé. Contactez l\'administrateur.');
            redirect('/login'); return;
        }

        // ── Connexion OK ──────────────────────────────────────
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user']    = [
            'id'              => $user['id'],
            'full_name'       => $user['full_name'],
            'email'           => $user['email'],
            'role'            => $user['role'],
            'status'          => $user['status'],
            'is_active'       => $user['is_active'],
            'rejected_reason' => $user['rejected_reason'] ?? null,
        ];
        session_regenerate_id(true);
        redirect('/dashboard');
    }

    public function logout(): void {
        session_destroy();
        redirect('/login');
    }

    public function showRegister(): void {
        AuthMiddleware::guestOnly();
        require_once __DIR__ . '/../Views/auth/register.php';
    }

    public function register(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('/register'); return; }
        if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
            flashMessage('error', 'Token invalide.');
            redirect('/register'); return;
        }

        $role     = $_POST['role']             ?? 'parent';
        $fullName = sanitize($_POST['full_name'] ?? '');
        $email    = sanitize($_POST['email']     ?? '');
        $password = $_POST['password']           ?? '';
        $confirm  = $_POST['password_confirm']   ?? '';

        // Validations
        if (!$fullName || !$email || !$password) {
            flashMessage('error', 'Tous les champs obligatoires doivent être remplis.');
            redirect('/register'); return;
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flashMessage('error', 'Adresse email invalide.');
            redirect('/register'); return;
        }
        if (strlen($password) < 8) {
            flashMessage('error', 'Le mot de passe doit contenir au moins 8 caractères.');
            redirect('/register'); return;
        }
        if ($password !== $confirm) {
            flashMessage('error', 'Les mots de passe ne correspondent pas.');
            redirect('/register'); return;
        }
        // ✅ CORRIGÉ : 'school' est maintenant un rôle valide à l'inscription
        if (!in_array($role, ['parent', 'school'])) {
            flashMessage('error', 'Rôle invalide.');
            redirect('/register'); return;
        }
        if ($this->userModel->findByEmail($email)) {
            flashMessage('error', 'Cet email est déjà utilisé.');
            redirect('/register'); return;
        }

        // Validation école
        if ($role === 'school' && empty($_POST['school_name'])) {
            flashMessage('error', 'Le nom de l\'école est requis.');
            redirect('/register'); return;
        }

        $newUserId = $this->userModel->register([
            'full_name'      => $fullName,
            'email'          => $email,
            'password'       => $password,
            'role'           => $role,
            'phone'          => sanitize($_POST['phone']           ?? ''),
            'school_name'    => $role === 'school' ? sanitize($_POST['school_name']    ?? '') : null,
            'school_address' => $role === 'school' ? sanitize($_POST['school_address'] ?? '') : null,
            'school_city'    => $role === 'school' ? sanitize($_POST['school_city']    ?? '') : null,
        ]);

        // ✅ CORRIGÉ : Notifier TOUS les admins (plus d'ID hardcodé à 1)
        $notifModel = new NotificationModel();
        $admins     = $this->userModel->getAll('admin', 'approved');
        foreach ($admins as $admin) {
            $notifModel->create([
                'user_id' => $admin['id'],
                'type'    => 'account',
                'title'   => 'Nouveau compte en attente',
                'message' => "$fullName ($role) vient de s'inscrire et attend votre validation.",
            ]);
        }

        flashMessage('success', '✅ Compte créé ! Votre demande est en attente de validation par un administrateur. Vous serez contacté par email.');
        redirect('/login');
    }
}
