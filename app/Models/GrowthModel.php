<?php
// app/Models/GrowthModel.php

class GrowthModel {
    private Database $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getByChild(int $childId): array {
        $stmt = $this->db->query(
            "SELECT g.*, u.full_name as doctor_name
             FROM growth_records g
             LEFT JOIN users u ON g.doctor_id = u.id
             WHERE g.child_id = ?
             ORDER BY g.record_date ASC",
            [$childId]
        );
        return $stmt->fetchAll();
    }

    public function create(array $data): int {
        $bmi = null;
        if (!empty($data['weight']) && !empty($data['height'])) {
            $bmi = calculateBMI((float)$data['weight'], (float)$data['height']);
        }
        $this->db->query(
            "INSERT INTO growth_records (child_id, doctor_id, record_date, weight, height, head_circ, bmi, notes)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
            [
                $data['child_id'],
                $data['doctor_id'] ?? null,
                $data['record_date'],
                $data['weight'],
                $data['height'],
                $data['head_circ'] ?? null,
                $bmi,
                $data['notes'] ?? null,
            ]
        );
        return (int)$this->db->lastInsertId();
    }

    public function getLatest(int $childId): ?array {
        $stmt = $this->db->query(
            "SELECT * FROM growth_records WHERE child_id = ? ORDER BY record_date DESC LIMIT 1",
            [$childId]
        );
        return $stmt->fetch() ?: null;
    }

    public function getChartData(int $childId): array {
        $records = $this->getByChild($childId);
        $labels = $weights = $heights = $bmis = [];
        foreach ($records as $r) {
            $labels[]  = formatDate($r['record_date']);
            $weights[] = $r['weight'];
            $heights[] = $r['height'];
            $bmis[]    = $r['bmi'];
        }
        return compact('labels', 'weights', 'heights', 'bmis');
    }
}
