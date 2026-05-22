<?php
// app/Models/UserModel.php v3.0

class UserModel {
    private Database $db;
    public function __construct() { $this->db = Database::getInstance(); }

    public function findByEmail(string $email): ?array {
        return $this->db->query("SELECT * FROM users WHERE email = ?", [$email])->fetch() ?: null;
    }
    public function findById(int $id): ?array {
        return $this->db->query("SELECT * FROM users WHERE id = ?", [$id])->fetch() ?: null;
    }

    // Inscription publique — status = pending par défaut
    public function register(array $d): int {
        $this->db->query(
            "INSERT INTO users (full_name, email, password, role, phone, school_name, school_address, school_city, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending')",
            [
                $d['full_name'],
                $d['email'],
                password_hash($d['password'], PASSWORD_BCRYPT),
                $d['role'] ?? 'parent',
                $d['phone'] ?? null,
                $d['school_name'] ?? null,
                $d['school_address'] ?? null,
                $d['school_city'] ?? null,
            ]
        );
        return (int)$this->db->lastInsertId();
    }

    // Création par admin — status = approved directement
    public function create(array $d): int {
        $this->db->query(
            "INSERT INTO users (full_name, email, password, role, phone, specialty, school_name, school_city, status, approved_by, approved_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'approved', ?, NOW())",
            [
                $d['full_name'],
                $d['email'],
                password_hash($d['password'], PASSWORD_BCRYPT),
                $d['role'] ?? 'parent',
                $d['phone'] ?? null,
                $d['specialty'] ?? null,
                $d['school_name'] ?? null,
                $d['school_city'] ?? null,
                $d['approved_by'] ?? null,
            ]
        );
        return (int)$this->db->lastInsertId();
    }

    public function approve(int $id, int $adminId): void {
        $this->db->query(
            "UPDATE users SET status='approved', approved_by=?, approved_at=NOW(), rejected_reason=NULL WHERE id=?",
            [$adminId, $id]
        );
    }

    public function reject(int $id, string $reason = ''): void {
        $this->db->query(
            "UPDATE users SET status='rejected', rejected_reason=? WHERE id=?",
            [$reason ?: null, $id]
        );
    }

    public function getPending(): array {
        return $this->db->query(
            "SELECT * FROM users WHERE status='pending' ORDER BY created_at ASC"
        )->fetchAll();
    }

    public function getAll(?string $role = null, ?string $status = null): array {
        $where = []; $params = [];
        if ($role)   { $where[] = 'role = ?';   $params[] = $role; }
        if ($status) { $where[] = 'status = ?'; $params[] = $status; }
        $sql = "SELECT * FROM users" . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . " ORDER BY created_at DESC";
        return $this->db->query($sql, $params)->fetchAll();
    }

    public function countByRole(): array {
        $rows = $this->db->query("SELECT role, COUNT(*) as c FROM users WHERE status='approved' GROUP BY role")->fetchAll();
        $out = [];
        foreach ($rows as $r) $out[$r['role']] = $r['c'];
        return $out;
    }

    public function countPending(): int {
        return (int)$this->db->query("SELECT COUNT(*) FROM users WHERE status='pending'")->fetchColumn();
    }

    public function updateStatus(int $id, int $active): void {
        $this->db->query("UPDATE users SET is_active=? WHERE id=?", [$active, $id]);
    }

    // Toutes les écoles approuvées
    public function getSchools(): array {
        return $this->db->query(
            "SELECT * FROM users WHERE role='school' AND status='approved' ORDER BY school_name"
        )->fetchAll();
    }
}
