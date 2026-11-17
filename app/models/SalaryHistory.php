<?php
/**
 * Salary History Model
 */
class SalaryHistory extends Model
{
    protected string $table = 'salary_history';

    public function getByEmployee(int $employeeId): array
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE company_id = ? AND employee_id = ? 
                ORDER BY effective_date DESC, id DESC";
        return $this->query($sql, [$this->companyId(), $employeeId]);
    }

    public function getAllWithEmployee(): array
    {
        $sql = "SELECT sh.*, e.first_name, e.last_name, e.employee_code, d.name as department_name, p.title as position_title
                FROM {$this->table} sh
                INNER JOIN employees e ON sh.employee_id = e.id
                LEFT JOIN departments d ON e.department_id = d.id
                LEFT JOIN positions p ON e.position_id = p.id
                WHERE sh.company_id = ?
                ORDER BY sh.effective_date DESC, sh.id DESC";
        return $this->query($sql, [$this->companyId()]);
    }
}
