<?php
/**
 * CompensationProposal Model
 * Individual Employee Salary Review Proposals & Approvals
 */
class CompensationProposal extends Model
{
    protected string $table = 'compensation_proposals';

    /**
     * Get proposals for a specific cycle with employee, department, position and manager info
     */
    public function getByCycle(int $cycleId, ?int $filterDepartmentId = null, ?int $onlyManagerId = null): array
    {
        $companyId = $this->companyId() ?: 1;
        $params = [$cycleId, $companyId];
        $whereExtra = "";

        if ($filterDepartmentId) {
            $whereExtra .= " AND p.department_id = ?";
            $params[] = $filterDepartmentId;
        }

        if ($onlyManagerId) {
            // Manager sees their direct reports
            $whereExtra .= " AND (p.manager_id = ? OR e.manager_id = ?)";
            $params[] = $onlyManagerId;
            $params[] = $onlyManagerId;
        }

        $sql = "SELECT p.*,
                       e.first_name, e.last_name, e.photo, e.employee_code, e.hire_date, e.status AS employee_status,
                       d.name AS department_name,
                       pos.title AS position_title,
                       pos.min_salary AS pos_min_salary,
                       pos.mid_salary AS pos_mid_salary,
                       pos.max_salary AS pos_max_salary,
                       CONCAT(m.first_name, ' ', m.last_name) AS manager_name
                FROM {$this->table} p
                JOIN employees e ON e.id = p.employee_id
                LEFT JOIN departments d ON d.id = p.department_id
                LEFT JOIN positions pos ON pos.id = p.position_id
                LEFT JOIN employees m ON m.id = p.manager_id
                WHERE p.cycle_id = ? AND p.company_id = ? {$whereExtra}
                ORDER BY d.name ASC, e.first_name ASC, e.last_name ASC";
        $rows = $this->query($sql, $params);

        foreach ($rows as &$r) {
            $cur = (float)$r['current_salary'];
            $new = (float)($r['approved_salary'] ?: $r['proposed_salary']);
            $mid = (float)($r['pos_mid_salary'] ?? 0);
            if ($mid <= 0) {
                $min = (float)($r['pos_min_salary'] ?? 0);
                $max = (float)($r['pos_max_salary'] ?? 0);
                if ($min > 0 && $max > 0) {
                    $mid = ($min + $max) / 2;
                }
            }

            if ($mid > 0) {
                $r['mid_salary'] = $mid;
                $r['compa_ratio'] = round(($cur / $mid) * 100, 1);
                $r['new_compa_ratio'] = round(($new / $mid) * 100, 1);
            } else {
                $r['mid_salary'] = null;
                $r['compa_ratio'] = null;
                $r['new_compa_ratio'] = null;
            }
        }
        unset($r);

        return $rows;
    }

    /**
     * Populate a cycle with all active employees of the company
     */
    public function populateCycleEmployees(int $cycleId): int
    {
        $companyId = $this->companyId();
        if (!$companyId) {
            $cycle = (new CompensationCycle())->find($cycleId);
            $companyId = (int)($cycle['company_id'] ?? 1);
        }

        // 1. Get all active employees who don't already have a proposal in this cycle
        $sql = "SELECT e.id AS employee_id,
                       e.manager_id,
                       e.department_id,
                       e.position_id,
                       COALESCE(e.base_salary, 0) AS current_salary,
                       COALESCE(e.currency, 'TRY') AS currency,
                       (SELECT pr.score 
                        FROM performance_reviews pr 
                        WHERE pr.employee_id = e.id AND pr.company_id = ?
                        ORDER BY pr.created_at DESC LIMIT 1) AS perf_score
                FROM employees e
                WHERE e.company_id = ? AND e.status = 'active'
                  AND e.id NOT IN (
                      SELECT cp.employee_id FROM compensation_proposals cp 
                      WHERE cp.cycle_id = ? AND cp.company_id = ?
                  )";
        $employees = $this->query($sql, [$companyId, $companyId, $cycleId, $companyId]);

        $inserted = 0;
        foreach ($employees as $emp) {
            $perfScore = !empty($emp['perf_score']) ? (float)$emp['perf_score'] : null;
            // Merit guideline suggestion based on performance (1 to 5 scale or 0 to 100)
            $suggestedPercent = 25.00; // default baseline
            if ($perfScore !== null) {
                if ($perfScore >= 4.5 || $perfScore >= 90) {
                    $suggestedPercent = 45.00; // Outstanding
                } elseif ($perfScore >= 3.5 || $perfScore >= 75) {
                    $suggestedPercent = 35.00; // Exceeds
                } elseif ($perfScore >= 2.5 || $perfScore >= 60) {
                    $suggestedPercent = 25.00; // Meets
                } else {
                    $suggestedPercent = 10.00; // Needs Improvement
                }
            }

            $currentSal = (float)$emp['current_salary'];
            $proposedAmount = round(($currentSal * $suggestedPercent) / 100, 2);
            $proposedSal = $currentSal + $proposedAmount;

            $this->create([
                'company_id'                => $companyId,
                'cycle_id'                  => $cycleId,
                'employee_id'               => (int)$emp['employee_id'],
                'manager_id'                => !empty($emp['manager_id']) ? (int)$emp['manager_id'] : null,
                'department_id'             => !empty($emp['department_id']) ? (int)$emp['department_id'] : null,
                'position_id'               => !empty($emp['position_id']) ? (int)$emp['position_id'] : null,
                'current_salary'            => $currentSal,
                'currency'                  => $emp['currency'] ?: 'TRY',
                'proposed_increase_percent' => $suggestedPercent,
                'proposed_increase_amount'  => $proposedAmount,
                'proposed_salary'           => $proposedSal,
                'performance_score'         => $perfScore,
                'merit_guideline_percent'   => $suggestedPercent,
                'status'                    => 'draft',
            ]);
            $inserted++;
        }

        return $inserted;
    }
}
