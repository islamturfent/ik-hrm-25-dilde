<?php
/**
 * CompensationCycle Model
 * Salary Review and Compensation Planning Cycles
 */
class CompensationCycle extends Model
{
    protected string $table = 'compensation_cycles';

    /**
     * Get all cycles for current company with proposal counts and financial totals
     */
    public function getAllWithSummary(?int $companyId = null): array
    {
        $cId = $companyId ?: ($this->companyId() ?: 1);
        $sql = "SELECT c.*,
                       COUNT(p.id) AS total_proposals,
                       COUNT(CASE WHEN p.status = 'submitted' THEN 1 END) AS count_submitted,
                       COUNT(CASE WHEN p.status = 'final_approved' THEN 1 END) AS count_approved,
                       COUNT(CASE WHEN p.status = 'rejected' THEN 1 END) AS count_rejected,
                       COALESCE(SUM(p.current_salary), 0) AS total_current_payroll,
                       COALESCE(SUM(p.proposed_salary), 0) AS total_proposed_payroll,
                       COALESCE(SUM(p.proposed_increase_amount), 0) AS total_proposed_increase
                FROM {$this->table} c
                LEFT JOIN compensation_proposals p ON p.cycle_id = c.id
                WHERE c.company_id = ?
                GROUP BY c.id
                ORDER BY c.created_at DESC";
        return $this->query($sql, [$cId]);
    }

    /**
     * Get single cycle with detailed overview
     */
    public function getWithDetails(int $id, ?int $companyId = null): ?array
    {
        $cId = $companyId ?: ($this->companyId() ?: 1);
        $sql = "SELECT c.*,
                       COUNT(p.id) AS total_proposals,
                       COUNT(CASE WHEN p.status = 'draft' THEN 1 END) AS count_draft,
                       COUNT(CASE WHEN p.status = 'submitted' THEN 1 END) AS count_submitted,
                       COUNT(CASE WHEN p.status = 'final_approved' THEN 1 END) AS count_approved,
                       COUNT(CASE WHEN p.status = 'rejected' THEN 1 END) AS count_rejected,
                       COALESCE(SUM(p.current_salary), 0) AS total_current_payroll,
                       COALESCE(SUM(p.proposed_salary), 0) AS total_proposed_payroll,
                       COALESCE(SUM(p.proposed_increase_amount), 0) AS total_proposed_increase,
                       COALESCE(SUM(p.approved_increase_amount), 0) AS total_approved_increase
                FROM {$this->table} c
                LEFT JOIN compensation_proposals p ON p.cycle_id = c.id
                WHERE c.id = ? AND c.company_id = ?
                GROUP BY c.id
                LIMIT 1";
        return $this->queryFirst($sql, [$id, $cId]);
    }
}
