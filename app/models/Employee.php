<?php
/**
 * Employee Model
 */
class Employee extends Model
{
    protected string $table = 'employees';

    public function getWithDetails(int $id): ?array
    {
        $sql = "SELECT e.*, 
                       d.name AS department_name,
                       p.title AS position_title,
                       CONCAT(m.first_name, ' ', m.last_name) AS manager_name,
                       u.email AS user_email,
                       u.role AS user_role
                FROM {$this->table} e
                LEFT JOIN departments d ON d.id = e.department_id
                LEFT JOIN positions p ON p.id = e.position_id
                LEFT JOIN employees m ON m.id = e.manager_id
                LEFT JOIN users u ON u.id = e.user_id
                WHERE e.id = ? AND e.company_id = ?
                LIMIT 1";
        return $this->queryFirst($sql, [$id, $this->companyId()]);
    }

    public function getByUserId(int $userId): ?array
    {
        $sql = "SELECT e.*, d.name AS department_name, p.title AS position_title
                FROM {$this->table} e
                LEFT JOIN departments d ON d.id = e.department_id
                LEFT JOIN positions p ON p.id = e.position_id
                WHERE e.user_id = ? AND e.company_id = ?
                LIMIT 1";
        return $this->queryFirst($sql, [$userId, $this->companyId()]);
    }

    public function findByEmail(string $email, ?int $companyId = null): ?array
    {
        $cId = $companyId ?? ($this->companyId() ?: 1);
        $sql = "SELECT * FROM {$this->table} WHERE email = ? AND company_id = ? LIMIT 1";
        return $this->queryFirst($sql, [$email, $cId]);
    }

    public function setUserId(int $employeeId, int $userId): bool
    {
        $stmt = $this->db()->prepare("UPDATE {$this->table} SET user_id = ? WHERE id = ?");
        return $stmt->execute([$userId, $employeeId]);
    }

    public function search(string $keyword, int $departmentId = 0, string $status = '', string $branch = '', int $positionId = 0): array
    {
        $sql = "SELECT e.*, d.name AS department_name, p.title AS position_title, u.id AS linked_user_id, u.is_active AS user_is_active
                FROM {$this->table} e
                LEFT JOIN departments d ON d.id = e.department_id
                LEFT JOIN positions p ON p.id = e.position_id
                LEFT JOIN users u ON u.employee_id = e.id OR u.id = e.user_id
                WHERE e.company_id = ?";
        $params = [$this->companyId()];

        if ($keyword !== '') {
            $sql .= " AND (e.first_name LIKE ? OR e.last_name LIKE ? OR e.email LIKE ? OR e.employee_code LIKE ?)";
            $k = "%{$keyword}%";
            array_push($params, $k, $k, $k, $k);
        }

        if ($departmentId > 0) {
            $sql .= " AND e.department_id = ?";
            $params[] = $departmentId;
        }

        if ($status !== '' && $status !== 'all') {
            $sql .= " AND e.status = ?";
            $params[] = $status;
        }

        if ($branch !== '' && $branch !== 'all') {
            $sql .= " AND e.branch = ?";
            $params[] = $branch;
        }

        if ($positionId > 0) {
            $sql .= " AND e.position_id = ?";
            $params[] = $positionId;
        }

        $sql .= " ORDER BY e.first_name ASC, e.last_name ASC";
        return $this->query($sql, $params);
    }

    public function getStatusCounts(): array
    {
        $total      = $this->count();
        $active     = $this->count(['status' => 'active']);
        $inactive   = $this->count(['status' => 'inactive']);
        $probation  = $this->count(['status' => 'probation']);
        $terminated = $this->count(['status' => 'terminated']);

        return [
            'all'        => $total,
            'active'     => $active,
            'inactive'   => $inactive,
            'probation'  => $probation,
            'terminated' => $terminated,
        ];
    }

    public function getDistinctBranches(): array
    {
        $sql = "SELECT DISTINCT branch FROM {$this->table} WHERE company_id = ? AND branch IS NOT NULL AND branch != '' ORDER BY branch ASC";
        $rows = $this->query($sql, [$this->companyId()]);
        $branches = array_column($rows, 'branch');
        if (empty($branches)) {
            $branches = ['Main Office'];
        }
        return $branches;
    }

    public function getActiveCount(): int
    {
        return $this->count(['status' => 'active']);
    }

    public function getAllWithDetails(array $conditions = []): array
    {
        $sql = "SELECT e.*, d.name AS department_name, p.title AS position_title
                FROM {$this->table} e
                LEFT JOIN departments d ON d.id = e.department_id
                LEFT JOIN positions p ON p.id = e.position_id
                WHERE e.company_id = ?";
        $params = [$this->companyId()];

        if (!empty($conditions['e.status'])) {
            $sql .= " AND e.status = ?";
            $params[] = $conditions['e.status'];
        } elseif (!empty($conditions['status'])) {
            $sql .= " AND e.status = ?";
            $params[] = $conditions['status'];
        }

        if (!empty($conditions['e.department_id'])) {
            $sql .= " AND e.department_id = ?";
            $params[] = $conditions['e.department_id'];
        } elseif (!empty($conditions['department_id'])) {
            $sql .= " AND e.department_id = ?";
            $params[] = $conditions['department_id'];
        }

        $sql .= " ORDER BY e.first_name ASC, e.last_name ASC";
        return $this->query($sql, $params);
    }

    public function getStats(): array
    {
        $total = $this->count();
        $active = $this->count(['status' => 'active']);
        $inactive = $this->count(['status' => 'inactive']);
        $terminated = $this->count(['status' => 'terminated']);

        $byDept = $this->query("
            SELECT d.name, COUNT(e.id) AS count
            FROM departments d
            LEFT JOIN employees e ON e.department_id = d.id AND e.status = 'active'
            WHERE d.company_id = ?
            GROUP BY d.id
        ", [$this->companyId()]);

        return [
            'total' => $total,
            'active' => $active,
            'inactive' => $inactive,
            'terminated' => $terminated,
            'by_department' => $byDept,
        ];
    }

    /**
     * Get active employees who have a birthday today
     */
    public function getTodayBirthdays(): array
    {
        $sql = "SELECT e.id,
                       CONCAT(e.first_name, ' ', e.last_name) AS full_name,
                       e.first_name,
                       e.last_name,
                       e.photo,
                       e.date_of_birth,
                       d.name AS department_name,
                       pos.title AS position_title
                FROM {$this->table} e
                LEFT JOIN departments d ON d.id = e.department_id
                LEFT JOIN positions pos ON pos.id = e.position_id
                WHERE e.company_id = ?
                  AND e.status = 'active'
                  AND e.date_of_birth IS NOT NULL
                  AND MONTH(e.date_of_birth) = MONTH(CURDATE())
                  AND DAY(e.date_of_birth) = DAY(CURDATE())
                ORDER BY e.first_name ASC";
        return $this->query($sql, [$this->companyId()]);
    }
}
