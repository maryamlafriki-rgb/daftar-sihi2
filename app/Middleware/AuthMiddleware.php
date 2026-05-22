<?php
// app/Middleware/AuthMiddleware.php v3.1 — CORRIGÉ
// ✅ FIX : requireApproved() re-fetch le statut depuis la BDD (session peut être obsolète)
// ✅ FIX : valeur par défaut 'pending' au lieu de 'approved' (sécurité)

class AuthMiddleware {

    public static function requireLogin(): void {
        if (!isLoggedIn()) {
            flashMessage('error', 'Veuillez vous connecter.');
            redirect('/login');
        }
    }

    public static function requireApproved(): void {
        self::requireLogin();

        $sessionUser = currentUser();

        // ✅ CORRIGÉ : Re-fetch depuis la BDD à chaque requête protégée
        // Évite qu'un utilisateur rejeté après sa connexion reste actif
        $userModel = new UserModel();
        $freshUser = $userModel->findById((int)$sessionUser['id']);

        if (!$freshUser) {
            // Compte supprimé entre temps
            session_destroy(); session_start();
            flashMessage('error', 'Compte introuvable. Veuillez vous reconnecter.');
            redirect('/login');
            return;
        }

        // ✅ CORRIGÉ : valeur par défaut 'pending' (sécurité) au lieu de 'approved'
        $status = $freshUser['status'] ?? 'pending';

        if ($status === 'pending') {
            session_destroy(); session_start();
            flashMessage('warning', '⏳ Votre compte est en attente de validation par un administrateur.');
            redirect('/login');
            return;
        }

        if ($status === 'rejected') {
            $reason = $freshUser['rejected_reason'] ?? '';
            session_destroy(); session_start();
            flashMessage('error', '❌ Votre demande de compte a été refusée.' . ($reason ? ' Raison : ' . $reason : ''));
            redirect('/login');
            return;
        }

        if (!($freshUser['is_active'] ?? 1)) {
            session_destroy(); session_start();
            flashMessage('error', 'Compte désactivé. Contactez l\'administrateur.');
            redirect('/login');
            return;
        }

        // ✅ Mettre à jour la session avec les données fraîches
        $_SESSION['user'] = [
            'id'              => $freshUser['id'],
            'full_name'       => $freshUser['full_name'],
            'email'           => $freshUser['email'],
            'role'            => $freshUser['role'],
            'status'          => $freshUser['status'],
            'is_active'       => $freshUser['is_active'],
            'rejected_reason' => $freshUser['rejected_reason'] ?? null,
        ];
    }

    public static function requireRole(string ...$roles): void {
        self::requireApproved();
        if (!hasRole(...$roles)) {
            flashMessage('error', 'Accès refusé — permissions insuffisantes.');
            redirect('/dashboard');
        }
    }

    public static function requireAdmin():  void { self::requireRole('admin'); }
    public static function requireStaff():  void { self::requireRole('admin', 'hospital_staff'); }
    public static function requireDoctor(): void { self::requireRole('admin', 'hospital_staff', 'doctor'); }
    public static function requireParent(): void { self::requireRole('parent'); }
    public static function requireSchool(): void { self::requireRole('school'); }

    public static function guestOnly(): void {
        if (isLoggedIn()) redirect('/dashboard');
    }
}
