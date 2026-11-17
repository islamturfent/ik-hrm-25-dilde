<?php
/**
 * LeaveRequest Model
 */
class LeaveRequest extends Model
{
    protected string $table = 'leave_requests';

    public function getWithDetails(int $id): ?array
    {
        $sql = "SELECT lr.*, 
                       CONCAT(e.first_name, ' ', e.last_name) AS employee_name,
                       e.employee_code,
                       d.name AS department_name,
                       lt.name AS leave_type_name,
                       lt.color AS leave_type_color,
                       CONCAT(ap.email) AS approver_email
                FROM {$this->table} lr
                JOIN employees e ON e.id = lr.employee_id
                LEFT JOIN departments d ON d.id = e.department_id
                JOIN leave_types lt ON lt.id = lr.leave_type_id
                LEFT JOIN users ap ON ap.id = lr.approved_by
                WHERE lr.id = ? AND lr.company_id = ?
                LIMIT 1";
        return $this->queryFirst($sql, [$id, $this->companyId()]);
    }

    public function getAllWithDetails(array $conditions = []): array
    {
        $sql = "SELECT lr.*, 
                       CONCAT(e.first_name, ' ', e.last_name) AS employee_name,
                       e.employee_code,
                       d.name AS department_name,
                       lt.name AS leave_type_name,
                       lt.color AS leave_type_color
                FROM {$this->table} lr
                JOIN employees e ON e.id = lr.employee_id
                LEFT JOIN departments d ON d.id = e.department_id
                JOIN leave_types lt ON lt.id = lr.leave_type_id
                WHERE lr.company_id = ?";
        $params = [$this->companyId()];

        if (!empty($conditions['employee_id'])) {
            $sql .= " AND lr.employee_id = ?";
            $params[] = $conditions['employee_id'];
        }

        if (!empty($conditions['status'])) {
            $sql .= " AND lr.status = ?";
            $params[] = $conditions['status'];
        }

        $sql .= " ORDER BY lr.id DESC";
        return $this->query($sql, $params);
    }

    public function getPendingCount(): int
    {
        return $this->count(['status' => 'pending']);
    }

    public function getUsedDays(int $employeeId, int $leaveTypeId, int $year): float
    {
        $sql = "SELECT COALESCE(SUM(days_count), 0)
                FROM {$this->table}
                WHERE company_id = ? AND employee_id = ? AND leave_type_id = ?
                  AND status = 'approved' AND YEAR(start_date) = ?";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute([$this->companyId(), $employeeId, $leaveTypeId, $year]);
        return (float) $stmt->fetchColumn();
    }

    /**
     * Get detailed leave balances and used days per leave type for an employee in a given year
     */
    public function getEmployeeLeaveBalances(int $employeeId, int $year): array
    {
        $sql = "SELECT lt.id, lt.name, lt.color, lt.days_per_year, lt.is_paid,
                       COALESCE(SUM(CASE WHEN lr.status = 'approved' AND YEAR(lr.start_date) = ? THEN lr.days_count ELSE 0 END), 0) AS used_days,
                       COALESCE(SUM(CASE WHEN lr.status = 'pending' AND YEAR(lr.start_date) = ? THEN lr.days_count ELSE 0 END), 0) AS pending_days
                FROM leave_types lt
                LEFT JOIN leave_requests lr ON lr.leave_type_id = lt.id 
                     AND lr.employee_id = ? 
                     AND lr.company_id = ?
                WHERE lt.company_id = ?
                GROUP BY lt.id, lt.name, lt.color, lt.days_per_year, lt.is_paid
                ORDER BY lt.name ASC";
        $types = $this->query($sql, [$year, $year, $employeeId, $this->companyId(), $this->companyId()]);
        
        foreach ($types as &$t) {
            $t['days_per_year'] = (float) $t['days_per_year'];
            $t['used_days']     = (float) $t['used_days'];
            $t['pending_days']  = (float) $t['pending_days'];
            $t['remaining_days'] = max(0, $t['days_per_year'] - $t['used_days']);
            $t['usage_percent']  = $t['days_per_year'] > 0 
                ? min(100, round(($t['used_days'] / $t['days_per_year']) * 100)) 
                : 0;
        }
        return $types;
    }

    /**
     * Get upcoming leaves for an employee (approved or pending, with end_date >= today)
     */
    public function getUpcomingLeaves(int $employeeId, int $limit = 10): array
    {
        $today = date('Y-m-d');
        $sql = "SELECT lr.*, 
                       lt.name AS leave_type_name,
                       lt.color AS leave_type_color,
                       CONCAT(e.first_name, ' ', e.last_name) AS employee_name
                FROM {$this->table} lr
                JOIN leave_types lt ON lt.id = lr.leave_type_id
                JOIN employees e ON e.id = lr.employee_id
                WHERE lr.company_id = ? 
                  AND lr.employee_id = ?
                  AND lr.end_date >= ?
                  AND lr.status IN ('approved', 'pending')
                ORDER BY lr.start_date ASC
                LIMIT ?";
        return $this->query($sql, [$this->companyId(), $employeeId, $today, $limit]);
    }

    /**
     * Get used/past leaves for an employee (approved leaves where end_date < today)
     */
    public function getUsedLeaves(int $employeeId, int $limit = 20): array
    {
        $today = date('Y-m-d');
        $sql = "SELECT lr.*, 
                       lt.name AS leave_type_name,
                       lt.color AS leave_type_color,
                       CONCAT(e.first_name, ' ', e.last_name) AS employee_name
                FROM {$this->table} lr
                JOIN leave_types lt ON lt.id = lr.leave_type_id
                JOIN employees e ON e.id = lr.employee_id
                WHERE lr.company_id = ? 
                  AND lr.employee_id = ?
                  AND lr.status = 'approved'
                  AND lr.end_date < ?
                ORDER BY lr.start_date DESC
                LIMIT ?";
        return $this->query($sql, [$this->companyId(), $employeeId, $today, $limit]);
    }

    /**
     * Get summary KPI statistics for employee leaves
     */
    public function getEmployeeLeaveKPIs(int $employeeId, int $year): array
    {
        $today = date('Y-m-d');
        $sql = "SELECT 
                    COALESCE(SUM(CASE WHEN lr.status = 'approved' AND YEAR(lr.start_date) = ? THEN lr.days_count ELSE 0 END), 0) AS used_days,
                    COALESCE(SUM(CASE WHEN lr.status = 'pending' AND YEAR(lr.start_date) = ? THEN lr.days_count ELSE 0 END), 0) AS pending_days,
                    COUNT(CASE WHEN lr.end_date >= ? AND lr.status IN ('approved', 'pending') THEN 1 END) AS upcoming_count,
                    COUNT(CASE WHEN lr.status = 'approved' AND lr.end_date < ? THEN 1 END) AS past_used_count
                FROM {$this->table} lr
                WHERE lr.company_id = ? AND lr.employee_id = ?";
        $row = $this->queryFirst($sql, [$year, $year, $today, $today, $this->companyId(), $employeeId]);

        // Total entitlement from leave_types
        $totSql = "SELECT COALESCE(SUM(days_per_year), 0) FROM leave_types WHERE company_id = ?";
        $stmt = $this->db()->prepare($totSql);
        $stmt->execute([$this->companyId()]);
        $totalEntitlement = (float) $stmt->fetchColumn();

        $usedDays = (float) ($row['used_days'] ?? 0);
        $pendingDays = (float) ($row['pending_days'] ?? 0);

        return [
            'total_entitlement' => $totalEntitlement,
            'used_days'         => $usedDays,
            'remaining_days'    => max(0, $totalEntitlement - $usedDays),
            'pending_days'      => $pendingDays,
            'upcoming_count'    => (int) ($row['upcoming_count'] ?? 0),
            'past_used_count'   => (int) ($row['past_used_count'] ?? 0),
        ];
    }

    /**
     * Get employees on approved leave today
     */
    public function getTodayLeaves(): array
    {
        $today = date('Y-m-d');
        $sql = "SELECT lr.*, 
                       CONCAT(e.first_name, ' ', e.last_name) AS employee_name,
                       e.photo AS employee_photo,
                       e.first_name,
                       e.last_name,
                       pos.title AS position_title,
                       d.name AS department_name,
                       lt.name AS leave_type_name,
                       lt.color AS leave_type_color
                FROM {$this->table} lr
                JOIN employees e ON e.id = lr.employee_id
                LEFT JOIN positions pos ON pos.id = e.position_id
                LEFT JOIN departments d ON d.id = e.department_id
                JOIN leave_types lt ON lt.id = lr.leave_type_id
                WHERE lr.company_id = ?
                  AND lr.status = 'approved'
                  AND lr.start_date <= ?
                  AND lr.end_date >= ?
                ORDER BY lr.start_date ASC";
        return $this->query($sql, [$this->companyId(), $today, $today]);
    }
}
