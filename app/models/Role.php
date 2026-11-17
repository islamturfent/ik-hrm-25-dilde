<?php
/**
 * Role Model
 */
class Role extends Model
{
    protected string $table = 'roles';

    private static array $cache = [];

    public function find(int $id): ?array
    {
        return $this->findGlobal($id);
    }

    public function allRoles(?int $companyId = null): array
    {
        $cId = $companyId ?? ($this->companyId() ?: 1);
        $sql = "SELECT r.*, COUNT(u.id) AS user_count 
                FROM {$this->table} r
                LEFT JOIN users u ON u.role = r.slug AND (u.company_id = ? OR u.company_id IS NULL)
                WHERE r.company_id = ? OR r.is_system = 1
                GROUP BY r.id
                ORDER BY r.is_system DESC, r.id ASC";
        return $this->query($sql, [$cId, $cId]);
    }

    public static function clearCache(): void
    {
        self::$cache = [];
    }

    public function create(array $data): int
    {
        self::clearCache();
        return parent::create($data);
    }

    public function update(int $id, array $data): bool
    {
        self::clearCache();
        $data['updated_at'] = date('Y-m-d H:i:s');
        $set = implode(', ', array_map(fn($col) => "{$col} = ?", array_keys($data)));
        $values = array_values($data);
        $values[] = $id;
        $sql = "UPDATE {$this->table} SET {$set} WHERE {$this->primaryKey} = ?";
        $stmt = $this->db()->prepare($sql);
        return $stmt->execute($values);
    }

    public function delete(int $id): bool
    {
        self::clearCache();
        $sql = "DELETE FROM {$this->table} WHERE {$this->primaryKey} = ?";
        $stmt = $this->db()->prepare($sql);
        return $stmt->execute([$id]);
    }

    public function findBySlug(string $slug, ?int $companyId = null): ?array
    {
        $cId = $companyId ?? ($this->companyId() ?: 1);
        $key = "{$cId}_{$slug}";
        if (isset(self::$cache[$key])) {
            return self::$cache[$key];
        }

        $sql = "SELECT * FROM {$this->table} WHERE slug = ? AND (company_id = ? OR is_system = 1) LIMIT 1";
        $row = $this->queryFirst($sql, [$slug, $cId]);
        self::$cache[$key] = $row ?: null;
        return self::$cache[$key];
    }

    public static function checkPermission(string $roleSlug, string $module, ?int $companyId = null): bool
    {
        if ($roleSlug === 'super_admin') {
            return true;
        }
        $instance = new self();
        $role = $instance->findBySlug($roleSlug, $companyId);
        if (!$role) {
            return false;
        }
        $perms = json_decode((string)($role['permissions'] ?? '[]'), true) ?: [];
        if (in_array('*', $perms, true)) {
            return true;
        }
        return in_array($module, $perms, true);
    }

    public function hasPermission(string $roleSlug, string $module, ?int $companyId = null): bool
    {
        return self::checkPermission($roleSlug, $module, $companyId);
    }
}
