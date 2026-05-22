<?php
// app/Models/NotificationModel.php

class NotificationModel {
    private Database $db;
    public function __construct() { $this->db = Database::getInstance(); }

    public function getByUser(int $userId, int $limit = 20): array {
        return $this->db->query(
            "SELECT n.*, c.full_name as child_name
             FROM notifications n
             LEFT JOIN children c ON n.child_id = c.id
             WHERE n.user_id = ?
             ORDER BY n.created_at DESC LIMIT ?",
            [$userId, $limit]
        )->fetchAll();
    }

    public function countUnread(int $userId): int {
        return (int)$this->db->query(
            "SELECT COUNT(*) FROM notifications WHERE user_id=? AND is_read=0",
            [$userId]
        )->fetchColumn();
    }

    public function create(array $data): void {
        $this->db->query(
            "INSERT INTO notifications (user_id, child_id, type, title, message, due_date)
             VALUES (?, ?, ?, ?, ?, ?)",
            [
                $data['user_id'],
                $data['child_id'] ?? null,
                $data['type'] ?? 'info',
                $data['title'],
                $data['message'],
                $data['due_date'] ?? null,
            ]
        );
    }

    public function markRead(int $id): void {
        $this->db->query("UPDATE notifications SET is_read=1 WHERE id=?", [$id]);
    }

    public function markAllRead(int $userId): void {
        $this->db->query("UPDATE notifications SET is_read=1 WHERE user_id=?", [$userId]);
    }
}
