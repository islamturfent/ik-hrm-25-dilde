<?php
/**
 * JobPosting Model
 */
class JobPosting extends Model
{
    protected string $table = 'job_postings';

    public function getAllWithDetails(): array
    {
        $sql = "SELECT jp.*, 
                       d.name AS department_name,
                       p.title AS position_title,
                       COUNT(a.id) AS applicant_count
                FROM {$this->table} jp
                LEFT JOIN departments d ON d.id = jp.department_id
                LEFT JOIN positions p ON p.id = jp.position_id
                LEFT JOIN applicants a ON a.job_posting_id = jp.id
                WHERE jp.company_id = ?
                GROUP BY jp.id
                ORDER BY jp.id DESC";
        return $this->query($sql, [$this->companyId()]);
    }

    public function getWithDetails(int $id): ?array
    {
        $sql = "SELECT jp.*, 
                       d.name AS department_name,
                       p.title AS position_title
                FROM {$this->table} jp
                LEFT JOIN departments d ON d.id = jp.department_id
                LEFT JOIN positions p ON p.id = jp.position_id
                WHERE jp.id = ? AND jp.company_id = ?
                LIMIT 1";
        return $this->queryFirst($sql, [$id, $this->companyId()]);
    }
}
