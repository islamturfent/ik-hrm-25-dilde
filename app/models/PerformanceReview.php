<?php
/**
 * PerformanceReview Model
 */
class PerformanceReview extends Model
{
    protected string $table = 'performance_reviews';

    public function getAllWithNames(): array
    {
        $sql = "SELECT pr.*, 
                       CONCAT(e.first_name, ' ', e.last_name) AS employee_name,
                       e.employee_code,
                       d.name AS department_name,
                       CONCAT(r.first_name, ' ', r.last_name) AS reviewer_name
                FROM {$this->table} pr
                JOIN employees e ON e.id = pr.employee_id
                LEFT JOIN departments d ON d.id = e.department_id
                LEFT JOIN employees r ON r.id = pr.reviewer_id
                WHERE pr.company_id = ?
                ORDER BY pr.id DESC";
        return $this->query($sql, [$this->companyId()]);
    }

    public function getWithDetails(int $id): ?array
    {
        $sql = "SELECT pr.*, 
                       CONCAT(e.first_name, ' ', e.last_name) AS employee_name,
                       e.employee_code,
                       d.name AS department_name,
                       p.title AS position_title,
                       CONCAT(r.first_name, ' ', r.last_name) AS reviewer_name
                FROM {$this->table} pr
                JOIN employees e ON e.id = pr.employee_id
                LEFT JOIN departments d ON d.id = e.department_id
                LEFT JOIN positions p ON p.id = e.position_id
                LEFT JOIN employees r ON r.id = pr.reviewer_id
                WHERE pr.id = ? AND pr.company_id = ?
                LIMIT 1";
        $row = $this->queryFirst($sql, [$id, $this->companyId()]);
        if ($row && !empty($row['competency_ratings']) && is_string($row['competency_ratings'])) {
            $row['competency_array'] = json_decode($row['competency_ratings'], true) ?: [];
        } else {
            $row['competency_array'] = [];
        }
        return $row;
    }

    /**
     * Get all reviews related to an employee (360-degree review group: manager, self, peer, subordinate)
     */
    public function getEmployee360Reviews(int $employeeId, ?string $periodName = null): array
    {
        $sql = "SELECT pr.*,
                       CONCAT(r.first_name, ' ', r.last_name) AS reviewer_name
                FROM {$this->table} pr
                LEFT JOIN employees r ON r.id = pr.reviewer_id
                WHERE pr.employee_id = ? AND pr.company_id = ?";
        $params = [$employeeId, $this->companyId()];

        if (!empty($periodName)) {
            $sql .= " AND pr.period_name = ?";
            $params[] = $periodName;
        }

        $sql .= " ORDER BY pr.id ASC";
        $rows = $this->query($sql, $params);
        foreach ($rows as &$r) {
            $r['competency_array'] = !empty($r['competency_ratings']) && is_string($r['competency_ratings'])
                ? (json_decode($r['competency_ratings'], true) ?: [])
                : [];
        }
        return $rows;
    }

    /**
     * Get summary performance KPIs and 9-box distribution
     */
    public function getStats(): array
    {
        $companyId = $this->companyId();
        $row = $this->queryFirst(
            "SELECT COUNT(*) as total_reviews,
                    AVG(score) as avg_score,
                    AVG(competency_score) as avg_competency,
                    AVG(goal_score) as avg_goal
             FROM {$this->table}
             WHERE company_id = ?",
            [$companyId]
        );

        $totalReviews  = (int) ($row['total_reviews'] ?? 0);
        $avgScore      = (float) ($row['avg_score'] ?? 0);
        $avgCompetency = (float) ($row['avg_competency'] ?? 0);
        $avgGoal       = (float) ($row['avg_goal'] ?? 0);

        // Reviews by evaluation type (90, 180, 270, 360)
        $byTypeRows = $this->query("SELECT evaluation_type, COUNT(*) as cnt FROM {$this->table} WHERE company_id = ? GROUP BY evaluation_type", [$companyId]);
        $byType = [];
        foreach ($byTypeRows as $r) {
            $byType[$r['evaluation_type'] ?: '90_manager'] = (int) $r['cnt'];
        }

        return [
            'total_reviews'  => $totalReviews,
            'avg_score'      => round($avgScore, 1),
            'avg_competency' => round($avgCompetency, 1),
            'avg_goal'       => round($avgGoal, 1),
            'by_type'        => $byType,
        ];
    }
}
