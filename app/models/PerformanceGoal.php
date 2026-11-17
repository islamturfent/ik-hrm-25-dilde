<?php
/**
 * PerformanceGoal Model
 */
class PerformanceGoal extends Model
{
    protected string $table = 'performance_goals';

    public function getAllWithEmployee(int $employeeId = 0): array
    {
        $sql = "SELECT pg.*, 
                       CONCAT(e.first_name, ' ', e.last_name) AS employee_name,
                       d.name AS department_name
                FROM {$this->table} pg
                JOIN employees e ON e.id = pg.employee_id
                LEFT JOIN departments d ON d.id = e.department_id
                WHERE pg.company_id = ?";
        $params = [$this->companyId()];

        if ($employeeId > 0) {
            $sql .= " AND pg.employee_id = ?";
            $params[] = $employeeId;
        }

        $sql .= " ORDER BY pg.due_date ASC, pg.id DESC";
        return $this->query($sql, $params);
    }
}
