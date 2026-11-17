<?php
/**
 * User Model
 */
class User extends Model
{
    protected string $table = 'users';

    public function findByGoogleId(string $googleId): ?array
    {
        $stmt = $this->db()->prepare("SELECT * FROM {$this->table} WHERE google_id = ? AND is_active = 1 LIMIT 1");
        $stmt->execute([$googleId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function updateGoogleId(int $id, string $googleId): bool
    {
        $stmt = $this->db()->prepare("UPDATE {$this->table} SET google_id = ? WHERE id = ?");
        return $stmt->execute([$googleId, $id]);
    }

    public function findByEmailGlobal(string $email): ?array
    {
        $stmt = $this->db()->prepare("
            SELECT u.*, e.first_name, e.last_name, e.photo as employee_photo 
            FROM {$this->table} u 
            LEFT JOIN employees e ON u.employee_id = e.id 
            WHERE u.email = ? AND u.is_active = 1 
            LIMIT 1
        ");
        $stmt->execute([$email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db()->prepare("
            SELECT u.*, e.first_name, e.last_name, e.photo as employee_photo 
            FROM {$this->table} u 
            LEFT JOIN employees e ON u.employee_id = e.id 
            WHERE u.email = ? AND u.company_id = ? 
            LIMIT 1
        ");
        $stmt->execute([$email, $this->companyId()]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function updateLastLogin(int $id): bool
    {
        $stmt = $this->db()->prepare("UPDATE {$this->table} SET last_login_at = ? WHERE id = ?");
        return $stmt->execute([date('Y-m-d H:i:s'), $id]);
    }

    public function updatePassword(int $id, string $newPassword): bool
    {
        $hash = password_hash($newPassword, PASSWORD_BCRYPT);
        $stmt = $this->db()->prepare("UPDATE {$this->table} SET password_hash = ? WHERE id = ?");
        return $stmt->execute([$hash, $id]);
    }

    public function updateLanguage(int $id, string $lang, bool $isCustom = true): bool
    {
        $hasCustom = $isCustom ? 1 : 0;
        $stmt = $this->db()->prepare("UPDATE {$this->table} SET language = ?, has_custom_language = ? WHERE id = ?");
        return $stmt->execute([$lang, $hasCustom, $id]);
    }

    /**
     * Update language for all users who haven't explicitly set a custom personal language
     */
    public function updateDefaultLanguageForNonCustomUsers(string $lang, ?int $companyId = null): int
    {
        if ($companyId) {
            $stmt = $this->db()->prepare("UPDATE {$this->table} SET language = ? WHERE has_custom_language = 0 AND (company_id = ? OR company_id IS NULL)");
            $stmt->execute([$lang, $companyId]);
        } else {
            $stmt = $this->db()->prepare("UPDATE {$this->table} SET language = ? WHERE has_custom_language = 0");
            $stmt->execute([$lang]);
        }
        return $stmt->rowCount();
    }

    public function updateAvatar(int $id, ?string $avatar): bool
    {
        $stmt = $this->db()->prepare("UPDATE {$this->table} SET avatar = ? WHERE id = ?");
        return $stmt->execute([$avatar, $id]);
    }

    public function setEmployeeId(int $id, int $employeeId): bool
    {
        $stmt = $this->db()->prepare("UPDATE {$this->table} SET employee_id = ? WHERE id = ?");
        return $stmt->execute([$employeeId, $id]);
    }

    public function getWithEmployee(int $id): ?array
    {
        $sql = "SELECT u.*, e.first_name, e.last_name, e.phone, e.department_id, e.position_id
                FROM {$this->table} u
                LEFT JOIN employees e ON e.user_id = u.id
                WHERE u.id = ? AND u.company_id = ? LIMIT 1";
        return $this->queryFirst($sql, [$id, $this->companyId()]);
    }

    public function getAllWithEmployee(): array
    {
        $sql = "SELECT u.*, e.first_name, e.last_name, e.employee_code, d.name AS department_name
                FROM {$this->table} u
                LEFT JOIN employees e ON e.user_id = u.id
                LEFT JOIN departments d ON d.id = e.department_id
                WHERE u.company_id = ?
                ORDER BY u.id DESC";
        return $this->query($sql, [$this->companyId()]);
    }
}
