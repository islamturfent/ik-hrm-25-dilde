<?php
/**
 * Setting Model
 */
class Setting extends Model
{
    protected string $table = 'settings';

    public function get(string $key, ?string $default = null): ?string
    {
        $cId = $this->companyId() ?: 1;
        $sql = "SELECT value FROM {$this->table} WHERE `key` = ? AND company_id = ? LIMIT 1";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute([$key, $cId]);
        $val = $stmt->fetchColumn();
        return $val !== false ? (string) $val : $default;
    }

    public function set(string $key, ?string $value, ?int $companyId = null): bool
    {
        $cId = $companyId ?? ($this->companyId() ?: 1);
        $sql = "INSERT INTO {$this->table} (company_id, `key`, value, created_at, updated_at)
                VALUES (?, ?, ?, NOW(), NOW())
                ON DUPLICATE KEY UPDATE value = VALUES(value), updated_at = NOW()";
        $stmt = $this->db()->prepare($sql);
        return $stmt->execute([$cId, $key, $value]);
    }

    public function setMany(array $settings, ?int $companyId = null): void
    {
        foreach ($settings as $key => $value) {
            $this->set($key, is_bool($value) ? ($value ? '1' : '0') : ($value !== null ? (string) $value : ''), $companyId);
        }
    }

    public function getAll(?int $companyId = null): array
    {
        $cId = $companyId ?? ($this->companyId() ?: 1);
        $sql = "SELECT `key`, value FROM {$this->table} WHERE company_id = ?";
        $rows = $this->query($sql, [$cId]);
        $settings = [];
        foreach ($rows as $row) {
            $settings[$row['key']] = $row['value'];
        }
        return $settings;
    }
}
