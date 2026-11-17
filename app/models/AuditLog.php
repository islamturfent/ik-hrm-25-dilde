<?php
/**
 * AuditLog Model
 */
class AuditLog extends Model
{
    protected string $table = 'audit_logs';

    public function record(string $action, ?string $modelType = null, ?int $modelId = null, ?array $oldValues = null, ?array $newValues = null): void
    {
        $userId = Auth::id();
        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        $ua = $_SERVER['HTTP_USER_AGENT'] ?? '';

        $sql = "INSERT INTO {$this->table} (company_id, user_id, action, model_type, model_id, old_values, new_values, ip_address, user_agent, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute([
            $this->companyId(),
            $userId,
            $action,
            $modelType,
            $modelId,
            $oldValues ? json_encode($oldValues) : null,
            $newValues ? json_encode($newValues) : null,
            $ip,
            $ua,
            date('Y-m-d H:i:s')
        ]);
    }

    public function getRecent(int $limit = 50): array
    {
        $sql = "SELECT a.*, u.email AS user_email
                FROM {$this->table} a
                LEFT JOIN users u ON u.id = a.user_id
                WHERE a.company_id = ?
                ORDER BY a.id DESC LIMIT {$limit}";
        return $this->query($sql, [$this->companyId()]);
    }
}
