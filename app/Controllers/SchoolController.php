<?php
// app/Controllers/SchoolController.php

class SchoolController {
    private SchoolModel $schoolModel;
    private ChildModel $childModel;
    private VaccinationModel $vaccinationModel;
    private ConsultationModel $consultationModel;
    private AllergyModel $allergyModel;
    private GrowthModel $growthModel;

    public function __construct() {
        $this->schoolModel       = new SchoolModel();
        $this->childModel        = new ChildModel();
        $this->vaccinationModel  = new VaccinationModel();
        $this->consultationModel = new ConsultationModel();
        $this->allergyModel      = new AllergyModel();
        $this->growthModel       = new GrowthModel();
    }

    // Dashboard école
    public function dashboard(): void {
        AuthMiddleware::requireSchool();
        $user     = currentUser();
        $children = $this->schoolModel->getChildren($user['id']);
        require_once __DIR__ . '/../Views/school/dashboard.php';
    }

    // Voir le dossier d'un enfant (lecture seule, seulement les enfants associés)
    public function viewChild(int $childId): void {
        AuthMiddleware::requireSchool();
        $user = currentUser();

        // Vérifier que l'enfant appartient bien à cette école
        if (!$this->schoolModel->hasAccess($user['id'], $childId)) {
            flashMessage('error', 'Vous n\'avez pas accès à ce dossier.');
            redirect('/dashboard');
            return;
        }

        $child         = $this->childModel->findById($childId);
        $vaccinations  = $this->vaccinationModel->getByChild($childId);
        $consultations = $this->consultationModel->getByChild($childId);
        $allergies     = $this->allergyModel->getByChild($childId);
        $growthRecords = $this->growthModel->getByChild($childId);
        $vacStats      = $this->vaccinationModel->getStats($childId);
        $chartData     = $this->growthModel->getChartData($childId);
        $readOnly      = true; // Lecture seule pour l'école

        require_once __DIR__ . '/../Views/school/child_view.php';
    }
}
