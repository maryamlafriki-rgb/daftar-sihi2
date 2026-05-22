<?php
// app/Controllers/DoctorController.php

class DoctorController {
    private VaccinationModel $vaccinationModel;
    private ConsultationModel $consultationModel;
    private GrowthModel $growthModel;
    private AllergyModel $allergyModel;
    private ChildModel $childModel;

    public function __construct() {
        $this->vaccinationModel  = new VaccinationModel();
        $this->consultationModel = new ConsultationModel();
        $this->growthModel       = new GrowthModel();
        $this->allergyModel      = new AllergyModel();
        $this->childModel        = new ChildModel();
    }

    // Doctor dashboard
    public function dashboard(): void {
        AuthMiddleware::requireDoctor();
        $user            = currentUser();
        $recentConsults  = $this->consultationModel->getByDoctor($user['id']);
        $upcomingVaccines = $this->vaccinationModel->getAllUpcoming(7);
        require_once __DIR__ . '/../Views/doctor/dashboard.php';
    }

    // ─── VACCINATIONS ────────────────────────────────────────────
    public function addVaccination(int $childId): void {
        AuthMiddleware::requireDoctor();
        $child = $this->childModel->findById($childId);
        if (!$child) { flashMessage('error', 'Enfant introuvable.'); redirect('/dashboard'); }
        require_once __DIR__ . '/../Views/doctor/vaccination_form.php';
    }

    public function storeVaccination(): void {
        AuthMiddleware::requireDoctor();
        if (!verifyCsrf($_POST['csrf_token'] ?? '')) { flashMessage('error', 'Token invalide.'); redirect('/dashboard'); }

        $childId = (int)($_POST['child_id'] ?? 0);
        $data = [
            'child_id'      => $childId,
            'vaccine_name'  => sanitize($_POST['vaccine_name'] ?? ''),
            'vaccine_type'  => $_POST['vaccine_type'] ?? 'obligatoire',
            'scheduled_date'=> $_POST['scheduled_date'] ?? date('Y-m-d'),
            'done_date'     => $_POST['done_date'] ?: null,
            'status'        => $_POST['status'] ?? 'a_faire',
            'dose_number'   => (int)($_POST['dose_number'] ?? 1),
            'lot_number'    => sanitize($_POST['lot_number'] ?? ''),
            'administrator' => sanitize($_POST['administrator'] ?? ''),
            'doctor_id'     => currentUser()['id'],
            'notes'         => sanitize($_POST['notes'] ?? ''),
        ];

        // Handle certificate upload
        if (isset($_FILES['certificate']) && $_FILES['certificate']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['certificate'];
            $ext  = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['pdf', 'jpg', 'jpeg', 'png'])) {
                $filename = uniqid('vac_') . '.' . $ext;
                $destDir  = UPLOAD_DIR . 'vaccines/';
                if (!is_dir($destDir)) mkdir($destDir, 0755, true);
                move_uploaded_file($file['tmp_name'], $destDir . $filename);
                $data['certificate'] = 'vaccines/' . $filename;
            }
        }

        $this->vaccinationModel->create($data);
        flashMessage('success', 'Vaccination ajoutée avec succès.');
        redirect("/children/{$childId}");
    }

    public function markVaccineDone(int $id): void {
        AuthMiddleware::requireDoctor();
        if (!verifyCsrf($_POST['csrf_token'] ?? '')) { flashMessage('error', 'Token invalide.'); redirect('/dashboard'); }

        $vac = $this->vaccinationModel->getById($id);
        if (!$vac) { flashMessage('error', 'Vaccination introuvable.'); redirect('/dashboard'); }

        $this->vaccinationModel->markDone($id, [
            'done_date'     => $_POST['done_date'] ?? date('Y-m-d'),
            'lot_number'    => sanitize($_POST['lot_number'] ?? ''),
            'administrator' => sanitize($_POST['administrator'] ?? ''),
            'doctor_id'     => currentUser()['id'],
            'notes'         => sanitize($_POST['notes'] ?? ''),
        ]);

        flashMessage('success', 'Vaccination marquée comme réalisée.');
        redirect("/children/{$vac['child_id']}");
    }

    // ─── CONSULTATIONS ───────────────────────────────────────────
    public function addConsultation(int $childId): void {
        AuthMiddleware::requireDoctor();
        $child = $this->childModel->findById($childId);
        if (!$child) { flashMessage('error', 'Enfant introuvable.'); redirect('/dashboard'); }
        require_once __DIR__ . '/../Views/doctor/consultation_form.php';
    }

    public function storeConsultation(): void {
        AuthMiddleware::requireDoctor();
        if (!verifyCsrf($_POST['csrf_token'] ?? '')) { flashMessage('error', 'Token invalide.'); redirect('/dashboard'); }

        $childId = (int)($_POST['child_id'] ?? 0);
        $data = [
            'child_id'       => $childId,
            'doctor_id'      => currentUser()['id'],
            'consult_date'   => $_POST['consult_date'] ?? date('Y-m-d'),
            'consult_type'   => $_POST['consult_type'] ?? 'generaliste',
            'symptoms'       => sanitize($_POST['symptoms'] ?? ''),
            'diagnosis'      => sanitize($_POST['diagnosis'] ?? ''),
            'treatment'      => sanitize($_POST['treatment'] ?? ''),
            'follow_up_date' => $_POST['follow_up_date'] ?: null,
            'weight'         => $_POST['weight'] ?: null,
            'height'         => $_POST['height'] ?: null,
            'temperature'    => $_POST['temperature'] ?: null,
            'notes'          => sanitize($_POST['notes'] ?? ''),
        ];

        // Handle prescription upload
        if (isset($_FILES['prescription']) && $_FILES['prescription']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['prescription'];
            $ext  = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['pdf', 'jpg', 'jpeg', 'png'])) {
                $filename = uniqid('presc_') . '.' . $ext;
                $destDir  = UPLOAD_DIR . 'prescriptions/';
                if (!is_dir($destDir)) mkdir($destDir, 0755, true);
                move_uploaded_file($file['tmp_name'], $destDir . $filename);
                $data['prescription'] = 'prescriptions/' . $filename;
            }
        }

        $id = $this->consultationModel->create($data);
        flashMessage('success', 'Consultation enregistrée avec succès.');
        redirect("/children/{$childId}");
    }

    // ─── GROWTH ──────────────────────────────────────────────────
    public function addGrowth(int $childId): void {
        AuthMiddleware::requireDoctor();
        $child = $this->childModel->findById($childId);
        if (!$child) { flashMessage('error', 'Enfant introuvable.'); redirect('/dashboard'); }
        require_once __DIR__ . '/../Views/doctor/growth_form.php';
    }

    public function storeGrowth(): void {
        AuthMiddleware::requireDoctor();
        if (!verifyCsrf($_POST['csrf_token'] ?? '')) { flashMessage('error', 'Token invalide.'); redirect('/dashboard'); }

        $childId = (int)($_POST['child_id'] ?? 0);
        $this->growthModel->create([
            'child_id'    => $childId,
            'doctor_id'   => currentUser()['id'],
            'record_date' => $_POST['record_date'] ?? date('Y-m-d'),
            'weight'      => (float)$_POST['weight'],
            'height'      => (float)$_POST['height'],
            'head_circ'   => $_POST['head_circ'] ?: null,
            'notes'       => sanitize($_POST['notes'] ?? ''),
        ]);

        flashMessage('success', 'Mesures de croissance enregistrées.');
        redirect("/children/{$childId}");
    }

    // ─── ALLERGIES ───────────────────────────────────────────────
    public function storeAllergy(): void {
        AuthMiddleware::requireDoctor();
        if (!verifyCsrf($_POST['csrf_token'] ?? '')) { flashMessage('error', 'Token invalide.'); redirect('/dashboard'); }

        $childId = (int)($_POST['child_id'] ?? 0);
        $this->allergyModel->create([
            'child_id'      => $childId,
            'doctor_id'     => currentUser()['id'],
            'allergen'      => sanitize($_POST['allergen'] ?? ''),
            'reaction'      => sanitize($_POST['reaction'] ?? ''),
            'severity'      => $_POST['severity'] ?? 'moderee',
            'detected_date' => $_POST['detected_date'] ?: null,
            'notes'         => sanitize($_POST['notes'] ?? ''),
        ]);

        flashMessage('success', 'Allergie ajoutée.');
        redirect("/children/{$childId}");
    }
}
