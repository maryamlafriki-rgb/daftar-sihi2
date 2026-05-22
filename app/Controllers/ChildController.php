<?php
// app/Controllers/ChildController.php v3.0

class ChildController {
    private ChildModel $childModel;
    private VaccinationModel $vaccinationModel;
    private ConsultationModel $consultationModel;
    private GrowthModel $growthModel;
    private AllergyModel $allergyModel;
    private DocumentModel $documentModel;

    public function __construct() {
        $this->childModel        = new ChildModel();
        $this->vaccinationModel  = new VaccinationModel();
        $this->consultationModel = new ConsultationModel();
        $this->growthModel       = new GrowthModel();
        $this->allergyModel      = new AllergyModel();
        $this->documentModel     = new DocumentModel();
    }

    // List all children — admin/staff/doctor only
    public function index(): void {
        AuthMiddleware::requireRole('admin','hospital_staff','doctor');
        $children = $this->childModel->getAll();
        require_once __DIR__ . '/../Views/shared/children_list.php';
    }

    // Show child profile — role-based access
    public function show(int $id): void {
        AuthMiddleware::requireApproved();

        // Schools use their own route: school/child/{id}
        if (hasRole('school')) {
            redirect("/school/child/{$id}");
        }

        $child = $this->childModel->findById($id);
        if (!$child) {
            flashMessage('error', 'Dossier enfant introuvable.');
            redirect('/dashboard');
        }

        // Parent — only their linked children
        if (hasRole('parent')) {
            $mine = array_column($this->childModel->getByParent(currentUser()['id']), 'id');
            if (!in_array($id, $mine)) {
                flashMessage('error', 'Accès refusé — ce dossier ne vous appartient pas.');
                redirect('/dashboard');
            }
        }

        $vaccinations  = $this->vaccinationModel->getByChild($id);
        $consultations = $this->consultationModel->getByChild($id);
        $growthRecords = $this->growthModel->getByChild($id);
        $allergies     = $this->allergyModel->getByChild($id);
        $documents     = $this->documentModel->getByChild($id);
        $chartData     = $this->growthModel->getChartData($id);
        $vacStats      = $this->vaccinationModel->getStats($id);
        $upcoming      = $this->vaccinationModel->getUpcoming($id, 30);
        $overdue       = $this->vaccinationModel->getOverdue($id);

        require_once __DIR__ . '/../Views/shared/child_profile.php';
    }

    // Create form — staff/admin only
    public function create(): void {
        AuthMiddleware::requireRole('admin','hospital_staff');
        require_once __DIR__ . '/../Views/admin/child_form.php';
    }

    // Store new child
    public function store(): void {
        AuthMiddleware::requireRole('admin','hospital_staff');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('/children/create'); return; }
        if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
            flashMessage('error', 'Token invalide.'); redirect('/children/create'); return;
        }

        $fullName  = sanitize($_POST['full_name'] ?? '');
        $birthDate = $_POST['birth_date'] ?? '';
        if (!$fullName || !$birthDate) {
            flashMessage('error', 'Nom et date de naissance sont obligatoires.');
            redirect('/children/create'); return;
        }

        $id    = $this->childModel->create([
            'full_name'    => $fullName,
            'birth_date'   => $birthDate,
            'gender'       => $_POST['gender'] ?? 'male',
            'blood_group'  => $_POST['blood_group'] ?? 'unknown',
            'birth_weight' => $_POST['birth_weight'] ?: null,
            'birth_height' => $_POST['birth_height'] ?: null,
            'birth_place'  => sanitize($_POST['birth_place'] ?? ''),
            'parent_name'  => sanitize($_POST['parent_name'] ?? ''),
            'parent_phone' => sanitize($_POST['parent_phone'] ?? ''),
            'parent_email' => sanitize($_POST['parent_email'] ?? ''),
            'address'      => sanitize($_POST['address'] ?? ''),
            'notes'        => sanitize($_POST['notes'] ?? ''),
        ], currentUser()['id']);

        $child = $this->childModel->findById($id);
        flashMessage('success', "✅ Dossier créé ! Code d'accès parent : {$child['access_code']}");
        redirect("/children/{$id}");
    }

    // Link parent via access code
    public function linkParent(): void {
        AuthMiddleware::requireRole('parent');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('/parent/link'); return; }
        if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
            flashMessage('error', 'Token invalide.'); redirect('/parent/link'); return;
        }

        $code  = strtoupper(trim($_POST['access_code'] ?? ''));
        if (!$code) {
            flashMessage('error', "Code d'accès requis."); redirect('/parent/link'); return;
        }

        $child = $this->childModel->findByAccessCode($code);
        if (!$child) {
            flashMessage('error', "Code d'accès invalide."); redirect('/parent/link'); return;
        }

        $linked = $this->childModel->linkParent(currentUser()['id'], $child['id'], 'access_code');
        if ($linked) {
            flashMessage('success', "✅ Accès accordé au dossier de {$child['full_name']}.");
        } else {
            flashMessage('info', 'Vous avez déjà accès à ce dossier.');
        }
        redirect('/dashboard');
    }

    // Upload document
    public function uploadDocument(int $childId): void {
        AuthMiddleware::requireRole('admin','hospital_staff','doctor');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect("/children/{$childId}"); return; }

        if (!isset($_FILES['document']) || $_FILES['document']['error'] !== UPLOAD_ERR_OK) {
            flashMessage('error', "Erreur lors de l'upload."); redirect("/children/{$childId}"); return;
        }

        $file = $_FILES['document'];
        $ext  = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, ALLOWED_EXTENSIONS)) {
            flashMessage('error', 'Format non autorisé (PDF, JPG, PNG).'); redirect("/children/{$childId}"); return;
        }
        if ($file['size'] > MAX_FILE_SIZE) {
            flashMessage('error', 'Fichier trop grand (max 10MB).'); redirect("/children/{$childId}"); return;
        }

        $dir = UPLOAD_DIR . 'documents/';
        if (!is_dir($dir)) mkdir($dir, 0755, true);
        $filename = uniqid('doc_') . '.' . $ext;
        move_uploaded_file($file['tmp_name'], $dir . $filename);

        $this->documentModel->create([
            'child_id'    => $childId,
            'uploaded_by' => currentUser()['id'],
            'doc_type'    => sanitize($_POST['doc_type'] ?? 'autre'),
            'title'       => sanitize($_POST['title'] ?? $file['name']),
            'file_path'   => 'documents/' . $filename,
            'file_size'   => $file['size'],
        ]);

        flashMessage('success', 'Document uploadé avec succès.');
        redirect("/children/{$childId}");
    }
}
