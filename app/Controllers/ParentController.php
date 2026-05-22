<?php
// app/Controllers/ParentController.php

class ParentController {
    private ChildModel $childModel;
    private VaccinationModel $vaccinationModel;
    private NotificationModel $notificationModel;

    public function __construct() {
        $this->childModel        = new ChildModel();
        $this->vaccinationModel  = new VaccinationModel();
        $this->notificationModel = new NotificationModel();
    }

    public function dashboard(): void {
        AuthMiddleware::requireApproved();
        AuthMiddleware::requireRole('parent');
        $user          = currentUser();
        $children      = $this->childModel->getByParent($user['id']);
        $notifications = $this->notificationModel->getByUser($user['id'], 5);
        require_once __DIR__ . '/../Views/parent_view/dashboard.php';
    }

    public function linkForm(): void {
        AuthMiddleware::requireApproved();
        AuthMiddleware::requireRole('parent');
        require_once __DIR__ . '/../Views/parent_view/link_child.php';
    }

    public function notifications(): void {
        AuthMiddleware::requireApproved();
        AuthMiddleware::requireRole('parent');
        $user          = currentUser();
        $notifications = $this->notificationModel->getByUser($user['id']);
        $this->notificationModel->markAllRead($user['id']);
        require_once __DIR__ . '/../Views/parent_view/notifications.php';
    }
}
