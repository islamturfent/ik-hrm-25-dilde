<?php
/**
 * PayrollPeriod Model
 */
class PayrollPeriod extends Model
{
    protected string $table = 'payroll_periods';

    public function getAllWithItemCount(): array
    {
        $sql = "SELECT pp.*, 
                       COUNT(pi.id) AS item_count,
                       COALESCE(SUM(pi.net_salary), 0) AS total_net,
                       COALESCE(SUM(pi.gross_salary), 0) AS total_gross,
                       COALESCE(SUM(pi.total_employer_cost), 0) AS total_employer_cost
                FROM {$this->table} pp
                LEFT JOIN payroll_items pi ON pi.period_id = pp.id
                WHERE pp.company_id = ?
                GROUP BY pp.id
                ORDER BY pp.year DESC, pp.month DESC";
        return $this->query($sql, [$this->companyId()]);
    }
}
