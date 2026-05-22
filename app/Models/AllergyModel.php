<?php
// app/Models/AllergyModel.php

class AllergyModel {
    private Database $db;
    public function __construct() { $this->db = Database::getInstance(); }

    public function getByChild(int $childId): array {
        return $this->db->query(
            "SELECT a.*, u.full_name as doctor_name
             FROM allergies a
             LEFT JOIN users u ON a.doctor_id = u.id
             WHERE a.child_id = ? AND a.status = 'active'
             ORDER BY a.severity DESC, a.allergen ASC",
            [$childId]
        )->fetchAll();
    }

    public function create(array $data): int {
        $this->db->query(
            "INSERT INTO allergies (child_id, doctor_id, allergen, reaction, severity, detected_date, notes)
             VALUES (?, ?, ?, ?, ?, ?, ?)",
            [
                $data['child_id'],
                $data['doctor_id'] ?? null,
                $data['allergen'],
                $data['reaction'] ?? null,
                $data['severity'] ?? 'moderee',
                $data['detected_date'] ?? null,
                $data['notes'] ?? null,
            ]
        );
        return (int)$this->db->lastInsertId();
    }

    public function deactivate(int $id): void {
        $this->db->query("UPDATE allergies SET status='inactive' WHERE id=?", [$id]);
    }
}
