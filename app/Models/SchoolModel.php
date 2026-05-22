<?php
// app/Models/SchoolModel.php

class SchoolModel {
    private Database $db;
    public function __construct() { $this->db = Database::getInstance(); }

    // Enfants associés à une école (read-only)
    public function getChildren(int $schoolId): array {
        return $this->db->query(
            "SELECT c.*, sc.notes as school_notes, sc.assigned_at
             FROM children c
             JOIN school_child sc ON c.id = sc.child_id
             WHERE sc.school_id = ?
             ORDER BY c.full_name",
            [$schoolId]
        )->fetchAll();
    }

    // Vérifier qu'un enfant est bien associé à cette école
    public function hasAccess(int $schoolId, int $childId): bool {
        $r = $this->db->query(
            "SELECT id FROM school_child WHERE school_id=? AND child_id=?",
            [$schoolId, $childId]
        )->fetch();
        return (bool)$r;
    }

    // Toutes les associations (pour admin)
    public function getAllAssociations(): array {
        return $this->db->query(
            "SELECT sc.*, c.full_name as child_name, c.medical_id,
                    u.full_name as school_name, u.school_city
             FROM school_child sc
             JOIN children c ON sc.child_id = c.id
             JOIN users u ON sc.school_id = u.id
             ORDER BY u.school_name, c.full_name"
        )->fetchAll();
    }

    // Admin: associer un enfant à une école
    public function assign(int $schoolId, int $childId, int $adminId, string $notes = ''): void {
        $this->db->query(
            "INSERT IGNORE INTO school_child (school_id, child_id, assigned_by, notes) VALUES (?,?,?,?)",
            [$schoolId, $childId, $adminId, $notes ?: null]
        );
    }

    // Admin: retirer une association
    public function remove(int $schoolId, int $childId): void {
        $this->db->query(
            "DELETE FROM school_child WHERE school_id=? AND child_id=?",
            [$schoolId, $childId]
        );
    }

    public function countChildren(int $schoolId): int {
        return (int)$this->db->query(
            "SELECT COUNT(*) FROM school_child WHERE school_id=?", [$schoolId]
        )->fetchColumn();
    }
}
