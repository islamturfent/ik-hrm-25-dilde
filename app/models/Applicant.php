<?php
/**
 * Applicant Model
 * Developed by Islam Turfent islamturfent@gmail.com or helybar@yahoo.com
 */
class Applicant extends Model
{
    protected string $table = 'applicants';

    public function getByPosting(int $postingId): array
    {
        $sql = "SELECT a.*, jp.title AS posting_title
                FROM {$this->table} a
                JOIN job_postings jp ON jp.id = a.job_posting_id
                WHERE a.job_posting_id = ? AND a.company_id = ?
                ORDER BY a.id DESC";
        return $this->query($sql, [$postingId, $this->companyId()]);
    }

    public function getKanbanData(): array
    {
        $sql = "SELECT a.*, jp.title AS posting_title
                FROM {$this->table} a
                JOIN job_postings jp ON jp.id = a.job_posting_id
                WHERE a.company_id = ?
                ORDER BY a.rating DESC, a.id DESC";
        $rows = $this->query($sql, [$this->companyId()]);

        $kanban = [
            'applied'   => [],
            'screening' => [],
            'interview' => [],
            'offer'     => [],
            'hired'     => [],
            'rejected'  => []
        ];

        foreach ($rows as $row) {
            $stage = $row['stage'] ?? 'applied';
            if (isset($kanban[$stage])) {
                $kanban[$stage][] = $row;
            }
        }

        return $kanban;
    }
}
