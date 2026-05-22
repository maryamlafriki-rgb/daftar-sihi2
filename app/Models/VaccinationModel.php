<?php
// app/Models/VaccinationModel.php

class VaccinationModel {
    private Database $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getByChild(int $childId): array {
        $stmt = $this->db->query(
            "SELECT v.*, u.full_name as doctor_name 
             FROM vaccinations v
             LEFT JOIN users u ON v.doctor_id = u.id
             WHERE v.child_id = ?
             ORDER BY v.scheduled_date ASC",
            [$childId]
        );
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array {
        $stmt = $this->db->query("SELECT * FROM vaccinations WHERE id = ?", [$id]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $data): int {
        $this->db->query(
            "INSERT INTO vaccinations (child_id, vaccine_name, vaccine_type, scheduled_date, done_date, status, dose_number, lot_number, administrator, doctor_id, certificate, notes)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
            [
                $data['child_id'],
                $data['vaccine_name'],
                $data['vaccine_type'] ?? 'obligatoire',
                $data['scheduled_date'],
                $data['done_date'] ?? null,
                $data['status'] ?? 'a_faire',
                $data['dose_number'] ?? 1,
                $data['lot_number'] ?? null,
                $data['administrator'] ?? null,
                $data['doctor_id'] ?? null,
                $data['certificate'] ?? null,
                $data['notes'] ?? null,
            ]
        );
        return (int)$this->db->lastInsertId();
    }

    public function markDone(int $id, array $data): void {
        $this->db->query(
            "UPDATE vaccinations SET status='realise', done_date=?, lot_number=?, administrator=?, doctor_id=?, notes=? WHERE id=?",
            [$data['done_date'], $data['lot_number'] ?? null, $data['administrator'] ?? null, $data['doctor_id'] ?? null, $data['notes'] ?? null, $id]
        );
    }

    public function update(int $id, array $data): void {
        $this->db->query(
            "UPDATE vaccinations SET vaccine_name=?, scheduled_date=?, done_date=?, status=?, notes=? WHERE id=?",
            [$data['vaccine_name'], $data['scheduled_date'], $data['done_date'] ?? null, $data['status'], $data['notes'] ?? null, $id]
        );
    }

    public function getUpcoming(int $childId, int $days = 30): array {
        $stmt = $this->db->query(
            "SELECT * FROM vaccinations 
             WHERE child_id = ? AND status = 'a_faire' AND scheduled_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL ? DAY)
             ORDER BY scheduled_date ASC",
            [$childId, $days]
        );
        return $stmt->fetchAll();
    }

    public function getOverdue(int $childId): array {
        $stmt = $this->db->query(
            "SELECT * FROM vaccinations WHERE child_id = ? AND status = 'a_faire' AND scheduled_date < CURDATE() ORDER BY scheduled_date ASC",
            [$childId]
        );
        return $stmt->fetchAll();
    }

    public function getStats(int $childId): array {
        $stmt = $this->db->query(
            "SELECT status, COUNT(*) as count FROM vaccinations WHERE child_id = ? GROUP BY status",
            [$childId]
        );
        $stats = ['realise' => 0, 'a_faire' => 0, 'retarde' => 0];
        foreach ($stmt->fetchAll() as $row) {
            $stats[$row['status']] = $row['count'];
        }
        return $stats;
    }

    public function uploadCertificate(int $id, string $filePath): void {
        $this->db->query("UPDATE vaccinations SET certificate = ? WHERE id = ?", [$filePath, $id]);
    }

    public function getAllUpcoming(int $days = 7): array {
        $stmt = $this->db->query(
            "SELECT v.*, c.full_name as child_name, c.id as child_id
             FROM vaccinations v
             JOIN children c ON v.child_id = c.id
             WHERE v.status = 'a_faire' AND v.scheduled_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL ? DAY)
             ORDER BY v.scheduled_date ASC",
            [$days]
        );
        return $stmt->fetchAll();
    }
}
