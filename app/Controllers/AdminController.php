<?php
// app/Controllers/AdminController.php v3.1 — CORRIGÉ
// ✅ FIX : suppression de l'admin ID hardcodé ($adminId = 1)
// ✅ FIX : notification envoyée à TOUS les admins (pas seulement id=1)

class AdminController {
    private UserModel $userModel;
    private ChildModel $childModel;
    private ConsultationModel $consultationModel;
    private SchoolModel $schoolModel;
    private NotificationModel $notifModel;

    public function __construct() {
        $this->userModel         = new UserModel();
        $this->childModel        = new ChildModel();
        $this->consultationModel = new ConsultationModel();
        $this->schoolModel       = new SchoolModel();
        $this->notifModel        = new NotificationModel();
    }

    // ─── DASHBOARD ───────────────────────────────────────────
    public function dashboard(): void {
        AuthMiddleware::requireAdmin();
        $stats = [
            'users'         => $this->userModel->countByRole(),
            'children'      => $this->childModel->count(),
            'consultations' => $this->consultationModel->count(),
            'pending'       => $this->userModel->countPending(),
        ];
        $pendingUsers   = $this->userModel->getPending();
        $recentChildren = array_slice($this->childModel->getAll(), 0, 5);
        require_once __DIR__ . '/../Views/admin/dashboard.php';
    }

    // ─── GESTION UTILISATEURS ────────────────────────────────
    public function users(): void {
        AuthMiddleware::requireAdmin();
        $filterStatus = $_GET['status'] ?? null;
        $filterRole   = $_GET['role']   ?? null;
        $users = $this->userModel->getAll($filterRole ?: null, $filterStatus ?: null);
        require_once __DIR__ . '/../Views/admin/users.php';
    }

    public function createUser(): void {
        AuthMiddleware::requireAdmin();
        require_once __DIR__ . '/../Views/admin/user_form.php';
    }

    public function storeUser(): void {
        AuthMiddleware::requireAdmin();
        if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
            flashMessage('error', 'Token invalide.'); redirect('/admin/users'); return;
        }
        if ($this->userModel->findByEmail(sanitize($_POST['email'] ?? ''))) {
            flashMessage('error', 'Email déjà utilisé.'); redirect('/admin/users/create'); return;
        }
        $this->userModel->create([
            'full_name'      => sanitize($_POST['full_name']   ?? ''),
            'email'          => sanitize($_POST['email']        ?? ''),
            'password'       => $_POST['password']              ?? 'Temp@1234',
            'role'           => $_POST['role']                  ?? 'parent',
            'phone'          => sanitize($_POST['phone']        ?? ''),
            'specialty'      => sanitize($_POST['specialty']    ?? ''),
            'school_name'    => sanitize($_POST['school_name']  ?? ''),
            'school_city'    => sanitize($_POST['school_city']  ?? ''),
            'approved_by'    => currentUser()['id'],
        ]);
        flashMessage('success', 'Utilisateur créé et approuvé.');
        redirect('/admin/users');
    }

    // ─── VALIDATION COMPTES ──────────────────────────────────
    public function approveUser(int $id): void {
        AuthMiddleware::requireAdmin();
        if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
            flashMessage('error', 'Token invalide.'); redirect('/admin/users'); return;
        }
        $user = $this->userModel->findById($id);
        if (!$user) { flashMessage('error', 'Utilisateur introuvable.'); redirect('/admin/users'); return; }

        $this->userModel->approve($id, currentUser()['id']);

        // Notifier l'utilisateur approuvé
        $this->notifModel->create([
            'user_id' => $id,
            'type'    => 'account',
            'title'   => '✅ Compte approuvé',
            'message' => 'Votre compte a été validé par l\'administrateur. Vous pouvez maintenant vous connecter.',
        ]);

        flashMessage('success', "Compte de {$user['full_name']} approuvé.");
        redirect('/admin/users?status=pending');
    }

    public function rejectUser(int $id): void {
        AuthMiddleware::requireAdmin();
        if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
            flashMessage('error', 'Token invalide.'); redirect('/admin/users'); return;
        }
        $user   = $this->userModel->findById($id);
        if (!$user) { flashMessage('error', 'Utilisateur introuvable.'); redirect('/admin/users'); return; }

        $reason = sanitize($_POST['reason'] ?? '');
        $this->userModel->reject($id, $reason);

        // Notifier l'utilisateur refusé
        $this->notifModel->create([
            'user_id' => $id,
            'type'    => 'account',
            'title'   => '❌ Compte refusé',
            'message' => 'Votre demande de compte a été refusée.' . ($reason ? ' Raison : ' . $reason : ''),
        ]);

        flashMessage('success', "Compte de {$user['full_name']} refusé.");
        redirect('/admin/users?status=pending');
    }

    public function toggleUser(int $id): void {
        AuthMiddleware::requireAdmin();
        $user = $this->userModel->findById($id);
        if (!$user || $user['id'] === currentUser()['id']) {
            flashMessage('error', 'Action impossible.'); redirect('/admin/users'); return;
        }
        $this->userModel->updateStatus($id, $user['is_active'] ? 0 : 1);
        flashMessage('success', 'Statut mis à jour.');
        redirect('/admin/users');
    }

    // ─── GESTION ÉCOLES ──────────────────────────────────────
    public function schools(): void {
        AuthMiddleware::requireAdmin();
        $schools      = $this->userModel->getSchools();
        $children     = $this->childModel->getAll();
        $associations = $this->schoolModel->getAllAssociations();
        require_once __DIR__ . '/../Views/admin/schools.php';
    }

    public function assignChildToSchool(): void {
        AuthMiddleware::requireAdmin();
        if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
            flashMessage('error', 'Token invalide.'); redirect('/admin/schools'); return;
        }
        $schoolId = (int)($_POST['school_id'] ?? 0);
        $childId  = (int)($_POST['child_id']  ?? 0);
        $notes    = sanitize($_POST['notes']   ?? '');

        if (!$schoolId || !$childId) {
            flashMessage('error', 'École et enfant requis.'); redirect('/admin/schools'); return;
        }

        // ✅ Vérifier que l'école existe et est approuvée
        $school = $this->userModel->findById($schoolId);
        if (!$school || $school['role'] !== 'school' || $school['status'] !== 'approved') {
            flashMessage('error', 'École invalide ou non approuvée.'); redirect('/admin/schools'); return;
        }

        $this->schoolModel->assign($schoolId, $childId, currentUser()['id'], $notes);
        flashMessage('success', 'Enfant associé à l\'école.');
        redirect('/admin/schools');
    }

    public function removeSchoolChild(int $schoolId, int $childId): void {
        AuthMiddleware::requireAdmin();
        $this->schoolModel->remove($schoolId, $childId);
        flashMessage('success', 'Association supprimée.');
        redirect('/admin/schools');
    }
}


// ── Dashboard Controller (routage par rôle) ──────────────────
class DashboardController {
    public function index(): void {
        AuthMiddleware::requireApproved();
        $user = currentUser();
        match($user['role']) {
            'admin'          => (new AdminController())->dashboard(),
            'hospital_staff' => (new HospitalStaffController())->dashboard(),
            'doctor'         => (new DoctorController())->dashboard(),
            'parent'         => (new ParentController())->dashboard(),
            'school'         => (new SchoolController())->dashboard(),
            default          => redirect('/login'),
        };
    }
}
