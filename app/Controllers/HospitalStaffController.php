<?php
// app/Controllers/HospitalStaffController.php
// Dashboard et actions du Personnel Hospitalier

class HospitalStaffController {
    private ChildModel $childModel;
    private ConsultationModel $consultationModel;
    private VaccinationModel $vaccinationModel;
    private UserModel $userModel;
    private NotificationModel $notifModel;

    public function __construct() {
        $this->childModel        = new ChildModel();
        $this->consultationModel = new ConsultationModel();
        $this->vaccinationModel  = new VaccinationModel();
        $this->userModel         = new UserModel();
        $this->notifModel        = new NotificationModel();
    }

    // ─── DASHBOARD ───────────────────────────────────────────
    public function dashboard(): void {
        AuthMiddleware::requireStaff();

        $stats = [
            'children'      => $this->childModel->count(),
            'consultations' => $this->consultationModel->count(),
            'pending'       => $this->userModel->countPending(),
            'doctors'       => count($this->userModel->getAll('doctor', 'approved')),
        ];

        $recentChildren  = array_slice($this->childModel->getAll(), 0, 6);
        $upcomingVaccines = $this->vaccinationModel->getAllUpcoming(7);
        $pendingUsers    = $this->userModel->getPending();

        require_once __DIR__ . '/../Views/staff/dashboard.php';
    }
}
