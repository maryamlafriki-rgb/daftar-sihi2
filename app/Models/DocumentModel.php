<?php
// app/Models/DocumentModel.php

class DocumentModel {
    private Database $db;
    public function __construct() { $this->db = Database::getInstance(); }

    public function getByChild(int $childId): array {
        return $this->db->query(
            "SELECT d.*, u.full_name as uploader_name
             FROM documents d
             JOIN users u ON d.uploaded_by = u.id
             WHERE d.child_id = ?
             ORDER BY d.uploaded_at DESC",
            [$childId]
        )->fetchAll();
    }

    public function create(array $data): int {
        $this->db->query(
            "INSERT INTO documents (child_id, uploaded_by, doc_type, title, file_path, file_size, consultation_id)
             VALUES (?, ?, ?, ?, ?, ?, ?)",
            [
                $data['child_id'],
                $data['uploaded_by'],
                $data['doc_type'] ?? 'autre',
                $data['title'],
                $data['file_path'],
                $data['file_size'] ?? null,
                $data['consultation_id'] ?? null,
            ]
        );
        return (int)$this->db->lastInsertId();
    }

    public function getById(int $id): ?array {
        return $this->db->query("SELECT * FROM documents WHERE id=?", [$id])->fetch() ?: null;
    }

    public function delete(int $id): void {
        $doc = $this->getById($id);
        if ($doc && file_exists(UPLOAD_DIR . $doc['file_path'])) {
            unlink(UPLOAD_DIR . $doc['file_path']);
        }
        $this->db->query("DELETE FROM documents WHERE id=?", [$id]);
    }
}
