<?php
/**
 * Notification Model
 */
class Notification extends Model
{
    protected string $table = 'notifications';

    public function getUnreadCount(int $userId): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE user_id = ? AND company_id = ? AND read_at IS NULL";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute([$userId, $this->companyId()]);
        return (int) $stmt->fetchColumn();
    }

    public function getForUser(int $userId, int $limit = 20): array
    {
        $sql = "SELECT * FROM {$this->table} WHERE user_id = ? AND company_id = ? ORDER BY id DESC LIMIT {$limit}";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute([$userId, $this->companyId()]);
        return $stmt->fetchAll();
    }

    public function markAsRead(int $id, int $userId): bool
    {
        $sql = "UPDATE {$this->table} SET read_at = ? WHERE id = ? AND user_id = ? AND company_id = ?";
        $stmt = $this->db()->prepare($sql);
        return $stmt->execute([date('Y-m-d H:i:s'), $id, $userId, $this->companyId()]);
    }

    public function markAllRead(int $userId): bool
    {
        $sql = "UPDATE {$this->table} SET read_at = ? WHERE user_id = ? AND company_id = ? AND read_at IS NULL";
        $stmt = $this->db()->prepare($sql);
        return $stmt->execute([date('Y-m-d H:i:s'), $userId, $this->companyId()]);
    }

    public function createNotification(int $companyId, int $userId, string $title, ?string $body = null, string $type = 'info', ?string $link = null): int
    {
        $sql = "INSERT INTO {$this->table} (company_id, user_id, title, body, type, link, created_at) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute([$companyId, $userId, $title, $body, $type, $link, date('Y-m-d H:i:s')]);
        return (int) $this->db()->lastInsertId();
    }
}
