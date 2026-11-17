<?php
/**
 * ShiftAssignment Model
 * Enhanced with date filtering, PDKS attendance matching, and bulk assignment engine.
 */
class ShiftAssignment extends Model
{
    protected string $table = 'shift_assignments';

    public function getWeeklySchedule(string $startDate, string $endDate, int $departmentId = 0): array
    {
        $sql = "SELECT sa.*, 
                       e.first_name, e.last_name, e.employee_code, e.department_id,
                       d.name AS department_name,
                       s.name AS shift_name, s.color AS shift_color, s.start_time, s.end_time, s.break_minutes
                FROM {$this->table} sa
                JOIN employees e ON e.id = sa.employee_id
                LEFT JOIN departments d ON d.id = e.department_id
                JOIN shifts s ON s.id = sa.shift_id
                WHERE sa.company_id = ? AND sa.date BETWEEN ? AND ?";
        
        $params = [$this->companyId(), $startDate, $endDate];
        if ($departmentId > 0) {
            $sql .= " AND e.department_id = ?";
            $params[] = $departmentId;
        }
        $sql .= " ORDER BY sa.date ASC, e.first_name ASC";
        return $this->query($sql, $params);
    }

    public function getWeeklyAttendance(string $startDate, string $endDate, int $departmentId = 0): array
    {
        $sql = "SELECT al.*
                FROM attendance_logs al
                JOIN employees e ON e.id = al.employee_id
                WHERE al.company_id = ? AND al.date BETWEEN ? AND ?";
        
        $params = [$this->companyId(), $startDate, $endDate];
        if ($departmentId > 0) {
            $sql .= " AND e.department_id = ?";
            $params[] = $departmentId;
        }
        return $this->query($sql, $params);
    }

    public function assignShift(int $employeeId, int $shiftId, string $date): bool
    {
        $existing = $this->queryFirst(
            "SELECT id FROM {$this->table} WHERE employee_id = ? AND date = ? AND company_id = ?",
            [$employeeId, $date, $this->companyId()]
        );
        if ($existing) {
            return $this->update($existing['id'], ['shift_id' => $shiftId]);
        }
        return (bool) $this->create([
            'employee_id' => $employeeId,
            'shift_id'    => $shiftId,
            'date'        => $date,
            'company_id'  => $this->companyId(),
        ]);
    }

    public function bulkAssignShifts(array $employeeIds, int $shiftId, string $startDate, string $endDate, bool $skipWeekends = true): int
    {
        if (empty($employeeIds) || empty($shiftId) || empty($startDate) || empty($endDate)) {
            return 0;
        }

        $start = new DateTime($startDate);
        $end   = new DateTime($endDate);
        if ($start > $end) {
            return 0;
        }
        $end->modify('+1 day'); // inclusive

        $interval = new DateInterval('P1D');
        $period   = new DatePeriod($start, $interval, $end);

        $count = 0;
        foreach ($period as $dt) {
            $dayOfWeek = (int) $dt->format('N'); // 1 (Mon) to 7 (Sun)
            if ($skipWeekends && ($dayOfWeek === 6 || $dayOfWeek === 7)) {
                continue;
            }
            $dateStr = $dt->format('Y-m-d');
            foreach ($employeeIds as $empId) {
                if ($this->assignShift((int) $empId, $shiftId, $dateStr)) {
                    $count++;
                }
            }
        }
        return $count;
    }
}
