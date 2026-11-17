<?php
/**
 * Position Model
 */
class Position extends Model
{
    protected string $table = 'positions';

    public function getAllWithDepartment(): array
    {
        $sql = "SELECT p.*, d.name AS department_name
                FROM {$this->table} p
                LEFT JOIN departments d ON d.id = p.department_id
                WHERE p.company_id = ?
                ORDER BY p.title ASC";
        return $this->query($sql, [$this->companyId()]);
    }
}
