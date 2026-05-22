<?php
// app/Models/ChildModel.php

class ChildModel {
    private Database $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function create(array $data, int $staffId): int {
        $medicalId = $this->generateMedicalId();
        $accessCode = generateCode(8);
        $qrToken = generateToken(32);

        $this->db->query(
            "INSERT INTO children 
             (medical_id, full_name, birth_date, gender, blood_group, birth_weight, birth_height,
              birth_place, parent_name, parent_phone, parent_email, address, access_code, qr_token, created_by, notes)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
            [
                $medicalId,
                $data['full_name'],
                $data['birth_date'],
                $data['gender'],
                $data['blood_group'] ?? 'unknown',
                $data['birth_weight'] ?? null,
                $data['birth_height'] ?? null,
                $data['birth_place'] ?? null,
                $data['parent_name'] ?? null,
                $data['parent_phone'] ?? null,
                $data['parent_email'] ?? null,
                $data['address'] ?? null,
                $accessCode,
                $qrToken,
                $staffId,
                $data['notes'] ?? null,
            ]
        );
        $childId = (int)$this->db->lastInsertId();

        // Auto-schedule standard vaccinations
        $this->scheduleVaccinations($childId, $data['birth_date']);

        return $childId;
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->query(
            "SELECT c.*, u.full_name as created_by_name 
             FROM children c 
             LEFT JOIN users u ON c.created_by = u.id 
             WHERE c.id = ?",
            [$id]
        );
        return $stmt->fetch() ?: null;
    }

    public function findByAccessCode(string $code): ?array {
        $stmt = $this->db->query("SELECT * FROM children WHERE access_code = ?", [$code]);
        return $stmt->fetch() ?: null;
    }

    public function findByQrToken(string $token): ?array {
        $stmt = $this->db->query("SELECT * FROM children WHERE qr_token = ?", [$token]);
        return $stmt->fetch() ?: null;
    }

    public function getAll(): array {
        $stmt = $this->db->query(
            "SELECT c.*, u.full_name as created_by_name 
             FROM children c 
             LEFT JOIN users u ON c.created_by = u.id 
             ORDER BY c.created_at DESC"
        );
        return $stmt->fetchAll();
    }

    public function getByParent(int $parentId): array {
        $stmt = $this->db->query(
            "SELECT c.* FROM children c
             INNER JOIN parent_child pc ON c.id = pc.child_id
             WHERE pc.parent_id = ?
             ORDER BY c.full_name",
            [$parentId]
        );
        return $stmt->fetchAll();
    }

    public function linkParent(int $parentId, int $childId, string $via = 'access_code'): bool {
        // Check if already linked
        $stmt = $this->db->query(
            "SELECT id FROM parent_child WHERE parent_id = ? AND child_id = ?",
            [$parentId, $childId]
        );
        if ($stmt->fetch()) return false;

        $this->db->query(
            "INSERT INTO parent_child (parent_id, child_id, linked_via) VALUES (?, ?, ?)",
            [$parentId, $childId, $via]
        );
        return true;
    }

    public function count(): int {
        return (int)$this->db->query("SELECT COUNT(*) FROM children")->fetchColumn();
    }

    public function update(int $id, array $data): void {
        $this->db->query(
            "UPDATE children SET full_name=?, birth_date=?, gender=?, blood_group=?, 
             parent_name=?, parent_phone=?, parent_email=?, address=?, notes=? WHERE id=?",
            [
                $data['full_name'], $data['birth_date'], $data['gender'], $data['blood_group'],
                $data['parent_name'], $data['parent_phone'], $data['parent_email'],
                $data['address'], $data['notes'], $id
            ]
        );
    }

    private function generateMedicalId(): string {
        $year = date('Y');
        $stmt = $this->db->query("SELECT COUNT(*) FROM children WHERE YEAR(created_at) = ?", [$year]);
        $count = (int)$stmt->fetchColumn() + 1;
        return sprintf('DS-%s-%05d', $year, $count);
    }

    private function scheduleVaccinations(int $childId, string $birthDate): void {
        $birth = new DateTime($birthDate);
        $schedule = [
            ['BCG', 'obligatoire', 0],
            ['Hépatite B (1ère dose)', 'obligatoire', 0],
            ['Polio (VPO 0)', 'obligatoire', 0],
            ['Pentavalent + VPO (1)', 'obligatoire', 6],    // 6 weeks
            ['Pentavalent + VPO (2)', 'obligatoire', 10],   // 10 weeks
            ['Pentavalent + VPO (3)', 'obligatoire', 14],   // 14 weeks
            ['ROR (1ère dose)', 'obligatoire', 39],          // 9 months
            ['ROR (2ème dose)', 'obligatoire', 78],          // 18 months
        ];

        foreach ($schedule as [$name, $type, $weeksAfterBirth]) {
            $date = clone $birth;
            $date->modify("+{$weeksAfterBirth} weeks");
            $this->db->query(
                "INSERT INTO vaccinations (child_id, vaccine_name, vaccine_type, scheduled_date, status)
                 VALUES (?, ?, ?, ?, 'a_faire')",
                [$childId, $name, $type, $date->format('Y-m-d')]
            );
        }
    }
}
