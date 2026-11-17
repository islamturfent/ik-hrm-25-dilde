<?php
/**
 * PayrollItem Model
 * Enhanced for Turkish Labor & Social Security Regulations
 */
class PayrollItem extends Model
{
    protected string $table = 'payroll_items';

    public function getByPeriod(int $periodId): array
    {
        $sql = "SELECT pi.*, 
                       CONCAT(e.first_name, ' ', e.last_name) AS employee_name,
                       e.first_name, e.last_name,
                       e.employee_code,
                       e.national_id,
                       e.iban,
                       e.bank_name,
                       e.hire_date,
                       d.name AS department_name,
                       p.title AS position_title
                FROM {$this->table} pi
                JOIN employees e ON e.id = pi.employee_id
                LEFT JOIN departments d ON d.id = e.department_id
                LEFT JOIN positions p ON p.id = e.position_id
                WHERE pi.period_id = ? AND pi.company_id = ?
                ORDER BY e.first_name ASC, e.last_name ASC";
        return $this->query($sql, [$periodId, $this->companyId()]);
    }

    public function getSummaryForPeriod(int $periodId): array
    {
        $sql = "SELECT 
                    COUNT(id) AS total_count,
                    COALESCE(SUM(base_salary), 0) AS total_base,
                    COALESCE(SUM(overtime_amount), 0) AS total_overtime,
                    COALESCE(SUM(bonus), 0) AS total_bonus,
                    COALESCE(SUM(allowances), 0) AS total_allowances,
                    COALESCE(SUM(gross_salary), 0) AS total_gross,
                    COALESCE(SUM(sgk_employee), 0) AS total_sgk_employee,
                    COALESCE(SUM(unemployment_employee), 0) AS total_unemployment_employee,
                    COALESCE(SUM(income_tax), 0) AS total_income_tax,
                    COALESCE(SUM(tax_exemption), 0) AS total_tax_exemption,
                    COALESCE(SUM(stamp_tax), 0) AS total_stamp_tax,
                    COALESCE(SUM(advance_deduction), 0) AS total_advance,
                    COALESCE(SUM(garnishment_deduction), 0) AS total_garnishment,
                    COALESCE(SUM(bes_deduction), 0) AS total_bes,
                    COALESCE(SUM(total_deductions), 0) AS total_deductions,
                    COALESCE(SUM(net_salary), 0) AS total_net,
                    COALESCE(SUM(sgk_employer), 0) AS total_sgk_employer,
                    COALESCE(SUM(unemployment_employer), 0) AS total_unemployment_employer,
                    COALESCE(SUM(total_employer_cost), 0) AS total_employer_cost
                FROM {$this->table}
                WHERE period_id = ? AND company_id = ?";
        $res = $this->queryFirst($sql, [$periodId, $this->companyId()]);
        return $res ?: [];
    }

    public function getSlip(int $periodId, int $employeeId): ?array
    {
        $sql = "SELECT pi.*, 
                       e.first_name, e.last_name, e.employee_code, e.national_id, e.hire_date,
                       e.iban, e.bank_name, e.employment_type,
                       d.name AS department_name,
                       p.title AS position_title,
                       pp.name AS period_name, pp.year, pp.month, pp.status AS period_status,
                       c.name AS company_name, c.logo AS company_logo, c.address AS company_address,
                       c.phone AS company_phone, c.email AS company_email
                FROM {$this->table} pi
                JOIN employees e ON e.id = pi.employee_id
                LEFT JOIN departments d ON d.id = e.department_id
                LEFT JOIN positions p ON p.id = e.position_id
                JOIN payroll_periods pp ON pp.id = pi.period_id
                JOIN companies c ON c.id = pi.company_id
                WHERE pi.period_id = ? AND pi.employee_id = ? AND pi.company_id = ?
                LIMIT 1";
        return $this->queryFirst($sql, [$periodId, $employeeId, $this->companyId()]);
    }
}
