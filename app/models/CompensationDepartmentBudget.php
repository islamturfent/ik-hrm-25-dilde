<?php
/**
 * CompensationDepartmentBudget Model
 * Department-level Compensation Budgets & Utilization
 */
class CompensationDepartmentBudget extends Model
{
    protected string $table = 'compensation_department_budgets';

    public function getByCycle(int $cycleId): array
    {
        $sql = "SELECT b.*,
                       d.name AS department_name,
                       COALESCE(SUM(p.current_salary), 0) AS total_department_current_payroll,
                       COALESCE(SUM(p.proposed_salary), 0) AS total_department_proposed_payroll,
                       COALESCE(SUM(p.proposed_increase_amount), 0) AS calculated_used_amount
                FROM {$this->table} b
                JOIN departments d ON d.id = b.department_id
                LEFT JOIN compensation_proposals p ON p.cycle_id = b.cycle_id AND p.department_id = b.department_id
                WHERE b.cycle_id = ? AND b.company_id = ?
                GROUP BY b.id
                ORDER BY d.name ASC";
        return $this->query($sql, [$cycleId, $this->companyId()]);
    }
}
