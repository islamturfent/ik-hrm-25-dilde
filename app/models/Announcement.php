<?php
/**
 * Announcement Model
 * Developed by Islam Turfent islamturfent@gmail.com or helybar@yahoo.com
 */
class Announcement extends Model
{
    protected string $table = 'announcements';

    public function allWithAuthor(array $conditions = []): array
    {
        $where = ['a.company_id = ?'];
        $params = [$this->companyId()];

        if (!empty($conditions['category'])) {
            $where[] = 'a.category = ?';
            $params[] = $conditions['category'];
        }

        $whereClause = implode(' AND ', $where);
        $sql = "SELECT a.*, u.email as author_email, e.first_name, e.last_name
                FROM {$this->table} a
                LEFT JOIN users u ON a.user_id = u.id
                LEFT JOIN employees e ON u.employee_id = e.id
                WHERE {$whereClause}
                ORDER BY a.is_pinned DESC, a.published_at DESC";

        return $this->query($sql, $params);
    }

    public function getRecent(int $limit = 5): array
    {
        $sql = "SELECT a.*, u.email as author_email, e.first_name, e.last_name
                FROM {$this->table} a
                LEFT JOIN users u ON a.user_id = u.id
                LEFT JOIN employees e ON u.employee_id = e.id
                WHERE a.company_id = ?
                ORDER BY a.is_pinned DESC, a.published_at DESC
                LIMIT {$limit}";

        return $this->query($sql, [$this->companyId()]);
    }
}
