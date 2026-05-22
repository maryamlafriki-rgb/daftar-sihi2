<?php
// app/Models/ConsultationModel.php

class ConsultationModel {
    private Database $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getByChild(int $childId): array {
        $stmt = $this->db->query(
            "SELECT c.*, u.full_name as doctor_name
             FROM consultations c
             LEFT JOIN users u ON c.doctor_id = u.id
             WHERE c.child_id = ?
             ORDER BY c.consult_date DESC",
            [$childId]
        );
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array {
        $stmt = $this->db->query(
            "SELECT c.*, u.full_name as doctor_name
             FROM consultations c
             LEFT JOIN users u ON c.doctor_id = u.id
             WHERE c.id = ?",
            [$id]
        );
        return $stmt->fetch() ?: null;
    }

    public function create(array $data): int {
        $this->db->query(
            "INSERT INTO consultations (child_id, doctor_id, consult_date, consult_type, symptoms, diagnosis, treatment, prescription, follow_up_date, weight, height, temperature, notes)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
            [
                $data['child_id'],
                $data['doctor_id'],
                $data['consult_date'],
                $data['consult_type'] ?? 'generaliste',
                $data['symptoms'] ?? null,
                $data['diagnosis'],
                $data['treatment'] ?? null,
                $data['prescription'] ?? null,
                $data['follow_up_date'] ?? null,
                $data['weight'] ?? null,
                $data['height'] ?? null,
                $data['temperature'] ?? null,
                $data['notes'] ?? null,
            ]
        );
        $id = (int)$this->db->lastInsertId();

        // Auto-add growth record if weight/height provided
        if (!empty($data['weight']) && !empty($data['height'])) {
            $growthModel = new GrowthModel();
            $growthModel->create([
                'child_id'    => $data['child_id'],
                'doctor_id'   => $data['doctor_id'],
                'record_date' => $data['consult_date'],
                'weight'      => $data['weight'],
                'height'      => $data['height'],
            ]);
        }

        return $id;
    }

    public function update(int $id, array $data): void {
        $this->db->query(
            "UPDATE consultations SET consult_date=?, consult_type=?, symptoms=?, diagnosis=?, treatment=?, follow_up_date=?, weight=?, height=?, temperature=?, notes=? WHERE id=?",
            [$data['consult_date'], $data['consult_type'], $data['symptoms'] ?? null, $data['diagnosis'], $data['treatment'] ?? null, $data['follow_up_date'] ?? null, $data['weight'] ?? null, $data['height'] ?? null, $data['temperature'] ?? null, $data['notes'] ?? null, $id]
        );
    }

    public function setPrescription(int $id, string $path): void {
        $this->db->query("UPDATE consultations SET prescription = ? WHERE id = ?", [$path, $id]);
    }

    public function getRecent(int $limit = 10): array {
        $stmt = $this->db->query(
            "SELECT c.*, u.full_name as doctor_name, ch.full_name as child_name
             FROM consultations c
             JOIN users u ON c.doctor_id = u.id
             JOIN children ch ON c.child_id = ch.id
             ORDER BY c.consult_date DESC LIMIT ?",
            [$limit]
        );
        return $stmt->fetchAll();
    }

    public function count(): int {
        return (int)$this->db->query("SELECT COUNT(*) FROM consultations")->fetchColumn();
    }

    public function getByDoctor(int $doctorId): array {
        $stmt = $this->db->query(
            "SELECT c.*, ch.full_name as child_name, ch.medical_id
             FROM consultations c
             JOIN children ch ON c.child_id = ch.id
             WHERE c.doctor_id = ?
             ORDER BY c.consult_date DESC",
            [$doctorId]
        );
        return $stmt->fetchAll();
    }
}
