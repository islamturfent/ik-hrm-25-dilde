<?php
/**
 * Department Model
 */
class Department extends Model
{
    protected string $table = 'departments';

    public function getAllWithManager(): array
    {
        $sql = "SELECT d.*, 
                       CONCAT(e.first_name, ' ', e.last_name) AS manager_name,
                       COUNT(emp.id) AS employee_count
                FROM {$this->table} d
                LEFT JOIN employees e ON e.id = d.manager_id
                LEFT JOIN employees emp ON emp.department_id = d.id AND emp.status = 'active'
                WHERE d.company_id = ?
                GROUP BY d.id
                ORDER BY d.name ASC";
        return $this->query($sql, [$this->companyId()]);
    }
}
