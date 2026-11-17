<?php
/**
 * AttendanceLog Model
 */
class AttendanceLog extends Model
{
    protected string $table = 'attendance_logs';

    public function getTodayStatus(int $employeeId): ?array
    {
        $today = date('Y-m-d');
        $sql = "SELECT * FROM {$this->table} WHERE employee_id = ? AND date = ? AND company_id = ? LIMIT 1";
        return $this->queryFirst($sql, [$employeeId, $today, $this->companyId()]);
    }

    public function getTeamToday(?int $onlyEmployeeId = null): array
    {
        $today = date('Y-m-d');
        $sql = "SELECT e.id AS employee_id, 
                       CONCAT(e.first_name, ' ', e.last_name) AS employee_name,
                       e.employee_code,
                       d.name AS department_name,
                       al.id AS log_id,
                       al.clock_in,
                       al.clock_out,
                       al.hours_worked,
                       COALESCE(al.status, 'absent') AS attendance_status
                FROM employees e
                LEFT JOIN departments d ON d.id = e.department_id
                LEFT JOIN attendance_logs al ON al.employee_id = e.id AND al.date = ?
                WHERE e.company_id = ? AND e.status = 'active'";
        $params = [$today, $this->companyId()];

        if ($onlyEmployeeId !== null) {
            $sql .= " AND e.id = ?";
            $params[] = $onlyEmployeeId;
        }

        $sql .= " ORDER BY e.first_name ASC";
        return $this->query($sql, $params);
    }

    public function clockIn(int $employeeId): bool
    {
        $today = date('Y-m-d');
        $now = date('H:i:s');
        $existing = $this->getTodayStatus($employeeId);

        if ($existing) {
            if ($existing['clock_in'] !== null) return false; // already clocked in
            return $this->update($existing['id'], [
                'clock_in' => $now,
                'status'   => 'present',
            ]);
        }

        $this->create([
            'employee_id' => $employeeId,
            'date'        => $today,
            'clock_in'    => $now,
            'status'      => 'present',
        ]);
        return true;
    }

    public function clockOut(int $employeeId): bool
    {
        $today = date('Y-m-d');
        $now = date('H:i:s');
        $existing = $this->getTodayStatus($employeeId);

        if (!$existing || $existing['clock_in'] === null) return false;

        $inTime = strtotime($existing['date'] . ' ' . $existing['clock_in']);
        $outTime = strtotime($today . ' ' . $now);
        $hoursWorked = round(max(0, ($outTime - $inTime) / 3600), 2);

        return $this->update($existing['id'], [
            'clock_out'    => $now,
            'hours_worked' => $hoursWorked,
        ]);
    }

    public function getMonthly(int $employeeId, int $year, int $month): array
    {
        $sql = "SELECT * FROM {$this->table}
                WHERE company_id = ? AND employee_id = ?
                  AND YEAR(date) = ? AND MONTH(date) = ?
                ORDER BY date ASC";
        return $this->query($sql, [$this->companyId(), $employeeId, $year, $month]);
    }

    /**
     * Get recent logs for an employee for the last X months
     */
    public function getRecentLogs(int $employeeId, int $months = 3): array
    {
        $sql = "SELECT * FROM {$this->table}
                WHERE company_id = ? 
                  AND employee_id = ?
                  AND date >= DATE_SUB(CURDATE(), INTERVAL ? MONTH)
                ORDER BY date DESC, id DESC";
        return $this->query($sql, [$this->companyId(), $employeeId, $months]);
    }

    /**
     * Get summary statistics for an employee for the last X months
     */
    public function getRecentStats(int $employeeId, int $months = 3): array
    {
        $sql = "SELECT 
                    COUNT(*) as total_records,
                    SUM(CASE WHEN clock_in IS NOT NULL THEN 1 ELSE 0 END) as days_present,
                    SUM(COALESCE(hours_worked, 0)) as total_hours,
                    SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as on_time_count,
                    SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) as late_count,
                    SUM(CASE WHEN status IN ('absent', 'on_leave') THEN 1 ELSE 0 END) as absent_count
                FROM {$this->table}
                WHERE company_id = ? 
                  AND employee_id = ?
                  AND date >= DATE_SUB(CURDATE(), INTERVAL ? MONTH)";
        $row = $this->queryFirst($sql, [$this->companyId(), $employeeId, $months]);
        return [
            'total_records' => (int) ($row['total_records'] ?? 0),
            'days_present'  => (int) ($row['days_present'] ?? 0),
            'total_hours'   => round((float) ($row['total_hours'] ?? 0), 1),
            'on_time_count' => (int) ($row['on_time_count'] ?? 0),
            'late_count'    => (int) ($row['late_count'] ?? 0),
            'absent_count'  => (int) ($row['absent_count'] ?? 0),
        ];
    }
}
