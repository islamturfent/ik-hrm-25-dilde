<?php
/**
 * Emergency Checkin Model
 */
class EmergencyCheckin extends Model
{
    protected string $table = 'emergency_checkins';

    public function recordStatus(int $employeeId, string $status, ?string $location = null, ?string $notes = null): bool
    {
        $sql = "INSERT INTO {$this->table} (company_id, employee_id, status, location, notes, reported_at, created_at)
                VALUES (?, ?, ?, ?, ?, NOW(), NOW())";
        $stmt = $this->db()->prepare($sql);
        return $stmt->execute([$this->companyId(), $employeeId, $status, $location, $notes]);
    }

    public function getLatestStatuses(): array
    {
        $sql = "SELECT e.id as employee_id, e.first_name, e.last_name, e.phone, e.blood_type,
                       e.emergency_contact_name, e.emergency_contact_phone, e.emergency_contact_relation,
                       d.name as department_name,
                       c.status, c.location, c.notes, c.reported_at
                FROM employees e
                LEFT JOIN departments d ON e.department_id = d.id
                LEFT JOIN (
                    SELECT ec1.*
                    FROM {$this->table} ec1
                    INNER JOIN (
                        SELECT employee_id, MAX(reported_at) as max_date
                        FROM {$this->table}
                        WHERE company_id = ?
                        GROUP BY employee_id
                    ) ec2 ON ec1.employee_id = ec2.employee_id AND ec1.reported_at = ec2.max_date
                    WHERE ec1.company_id = ?
                ) c ON e.id = c.employee_id
                WHERE e.company_id = ? AND e.status = 'active'
                ORDER BY 
                    CASE WHEN c.status = 'need_help' THEN 1
                         WHEN c.status IS NULL THEN 2
                         ELSE 3 END,
                    e.first_name ASC";

        return $this->query($sql, [$this->companyId(), $this->companyId(), $this->companyId()]);
    }

    public function getStats(): array
    {
        $latest = $this->getLatestStatuses();
        $total = count($latest);
        $safe = 0;
        $needHelp = 0;
        $unreported = 0;

        foreach ($latest as $row) {
            if ($row['status'] === 'safe') {
                $safe++;
            } elseif ($row['status'] === 'need_help') {
                $needHelp++;
            } else {
                $unreported++;
            }
        }

        return [
            'total'      => $total,
            'safe'       => $safe,
            'need_help'  => $needHelp,
            'unreported' => $unreported,
            'percent'    => $total > 0 ? round(($safe / $total) * 100) : 0,
        ];
    }
}
