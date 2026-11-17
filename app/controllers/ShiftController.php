<?php
/**
 * Shift Controller
 * Comprehensive shift scheduling, date navigation, department filtering,
 * PDKS attendance deviation analysis, bulk assignment, and schedule exports.
 * Developed for HR Management System
 */
require_once ROOT . '/app/models/Shift.php';
require_once ROOT . '/app/models/ShiftAssignment.php';
require_once ROOT . '/app/models/Employee.php';
require_once ROOT . '/app/models/Department.php';

class ShiftController extends Controller
{
    public function index(): void
    {
        $shiftModel = new Shift();
        $shifts = $shiftModel->all([], 'name ASC');

        $this->view('shifts.index', [
            'pageTitle' => __('shifts.title'),
            'shifts'    => $shifts,
        ]);
    }

    public function schedule(): void
    {
        $shiftModel      = new Shift();
        $assignmentModel = new ShiftAssignment();
        $empModel        = new Employee();
        $depModel        = new Department();

        // 1. Date Navigation Logic
        $baseDate = !empty($_GET['date']) ? date('Y-m-d', strtotime($_GET['date'])) : date('Y-m-d');
        // Find Monday of that week
        $startOfWeek = date('Y-m-d', strtotime('monday this week', strtotime($baseDate)));
        $endOfWeek   = date('Y-m-d', strtotime('sunday this week', strtotime($baseDate)));
        $prevWeek    = date('Y-m-d', strtotime('-1 week', strtotime($startOfWeek)));
        $nextWeek    = date('Y-m-d', strtotime('+1 week', strtotime($startOfWeek)));
        $today       = date('Y-m-d');
        $isCurrentWeek = ($startOfWeek === date('Y-m-d', strtotime('monday this week', strtotime($today))));

        // 2. Department Filtering Logic
        $selectedDeptId = (int) ($_GET['department_id'] ?? 0);
        $departments    = $depModel->all([], 'name ASC');

        // Fetch shifts and employees
        $shifts      = $shiftModel->all([], 'name ASC');
        $employees   = $empModel->search('', $selectedDeptId, 'active');

        // 3. Fetch Assignments & PDKS Attendance Logs for this week
        $assignments    = $assignmentModel->getWeeklySchedule($startOfWeek, $endOfWeek, $selectedDeptId);
        $attendanceLogs = $assignmentModel->getWeeklyAttendance($startOfWeek, $endOfWeek, $selectedDeptId);

        // Map assignments [employee_id][date] = shift
        $grid = [];
        foreach ($assignments as $a) {
            $grid[$a['employee_id']][$a['date']] = $a;
        }

        // Map attendance [employee_id][date] = log
        $attendanceGrid = [];
        foreach ($attendanceLogs as $log) {
            $attendanceGrid[$log['employee_id']][$log['date']] = $log;
        }

        // 4. Compute Deviation Statistics for the summary bar
        $stats = [
            'total_shifts' => count($assignments),
            'on_time'      => 0,
            'late'         => 0,
            'overtime'     => 0,
            'absent'       => 0,
        ];

        foreach ($assignments as $a) {
            $empId   = $a['employee_id'];
            $date    = $a['date'];
            $att     = $attendanceGrid[$empId][$date] ?? null;

            if ($att && !empty($att['clock_in'])) {
                $shiftStart   = strtotime($a['start_time']);
                $actualClock  = strtotime($att['clock_in']);
                $diffMinutes  = round(($actualClock - $shiftStart) / 60);

                if ($diffMinutes > 5) {
                    $stats['late']++;
                } else {
                    $stats['on_time']++;
                }

                if (!empty($att['clock_out'])) {
                    $shiftEnd    = strtotime($a['end_time']);
                    $actualLeave = strtotime($att['clock_out']);
                    $diffLeave   = round(($actualLeave - $shiftEnd) / 60);
                    if ($diffLeave > 30) {
                        $stats['overtime']++;
                    }
                }
            } elseif ($date < $today) {
                $stats['absent']++;
            }
        }

        $this->view('shifts.schedule', [
            'pageTitle'      => __('shifts.shift_schedule'),
            'shifts'         => $shifts,
            'employees'      => $employees,
            'departments'    => $departments,
            'selectedDeptId' => $selectedDeptId,
            'startOfWeek'    => $startOfWeek,
            'endOfWeek'      => $endOfWeek,
            'prevWeek'       => $prevWeek,
            'nextWeek'       => $nextWeek,
            'today'          => $today,
            'isCurrentWeek'  => $isCurrentWeek,
            'grid'           => $grid,
            'attendanceGrid' => $attendanceGrid,
            'stats'          => $stats,
        ]);
    }

    public function store(): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);

        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $shiftModel = new Shift();
        $shiftModel->create([
            'name'          => trim($_POST['name']),
            'start_time'    => $_POST['start_time'],
            'end_time'      => $_POST['end_time'],
            'break_minutes' => (int) ($_POST['break_minutes'] ?? 60),
            'color'         => $_POST['color'] ?? '#3B82F6',
        ]);

        $this->flash('success', __('shifts.shift_created'));
        redirect('shifts');
    }

    public function update(string $id): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);

        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $name = trim($_POST['name'] ?? '');
        if ($name === '') {
            $this->flash('error', __('shifts.shift_name') . ' ' . __('general.required'));
            redirect('shifts');
            return;
        }

        $shiftModel = new Shift();
        $shiftModel->update((int) $id, [
            'name'          => $name,
            'start_time'    => $_POST['start_time'] ?? '09:00',
            'end_time'      => $_POST['end_time'] ?? '18:00',
            'break_minutes' => (int) ($_POST['break_minutes'] ?? 60),
            'color'         => $_POST['color'] ?? '#3B82F6',
        ]);

        $this->flash('success', __('shifts.shift_updated') ?? 'Vardiya güncellendi.');
        redirect('shifts');
    }

    public function assign(): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager', 'department_manager']);

        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $assignmentModel = new ShiftAssignment();
        $assignmentModel->assignShift((int) $_POST['employee_id'], (int) $_POST['shift_id'], $_POST['date']);

        $this->flash('success', __('shifts.shift_assigned'));
        $redirectUrl = 'shifts/schedule?date=' . $_POST['date'];
        redirect($redirectUrl);
    }

    public function bulkAssign(): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager', 'department_manager']);

        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $shiftId      = (int) ($_POST['shift_id'] ?? 0);
        $targetType   = trim($_POST['target_type'] ?? 'all');
        $departmentId = (int) ($_POST['department_id'] ?? 0);
        $employeeIds  = (array) ($_POST['employee_ids'] ?? []);
        $startDate    = trim($_POST['start_date'] ?? '');
        $endDate      = trim($_POST['end_date'] ?? '');
        $skipWeekends = !empty($_POST['skip_weekends']);

        if (!$shiftId || !$startDate || !$endDate) {
            $this->flash('error', __('shifts.missing_bulk_fields') ?? 'Lütfen tüm alanları doldurunuz.');
            redirect('shifts/schedule');
            return;
        }

        $empModel = new Employee();

        // Resolve target employee IDs
        if ($targetType === 'all') {
            $allActive = $empModel->all(['status' => 'active', 'company_id' => Auth::companyId()]);
            $employeeIds = array_column($allActive, 'id');
        } elseif ($targetType === 'department' && $departmentId > 0) {
            $deptEmployees = $empModel->search('', $departmentId, 'active');
            $employeeIds = array_column($deptEmployees, 'id');
        }

        if (empty($employeeIds)) {
            $this->flash('error', __('shifts.no_employees_selected') ?? 'Atama yapılacak çalışan bulunamadı.');
            redirect('shifts/schedule');
            return;
        }

        $assignmentModel = new ShiftAssignment();
        $assignedCount   = $assignmentModel->bulkAssignShifts($employeeIds, $shiftId, $startDate, $endDate, $skipWeekends);

        $msg = sprintf(__('shifts.bulk_assigned_success') ?? '%d personel için toplam %d vardiya başarıyla atandı.', count($employeeIds), $assignedCount);
        $this->flash('success', $msg);
        redirect('shifts/schedule?date=' . $startDate . ($departmentId > 0 ? '&department_id=' . $departmentId : ''));
    }

    public function exportSchedule(): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager', 'department_manager']);

        $baseDate = !empty($_GET['date']) ? date('Y-m-d', strtotime($_GET['date'])) : date('Y-m-d');
        $startOfWeek = date('Y-m-d', strtotime('monday this week', strtotime($baseDate)));
        $endOfWeek   = date('Y-m-d', strtotime('sunday this week', strtotime($baseDate)));
        $departmentId = (int) ($_GET['department_id'] ?? 0);

        $empModel        = new Employee();
        $assignmentModel = new ShiftAssignment();

        $employees   = $empModel->search('', $departmentId, 'active');
        $assignments = $assignmentModel->getWeeklySchedule($startOfWeek, $endOfWeek, $departmentId);

        $grid = [];
        foreach ($assignments as $a) {
            $grid[$a['employee_id']][$a['date']] = $a;
        }

        $filename = 'Vardiya_Cizelgesi_' . $startOfWeek . '_' . $endOfWeek . '.csv';

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        $output = fopen('php://output', 'w');
        // UTF-8 BOM for Excel
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

        // Header Row
        $header = [
            'Sicil No',
            'Personel Adı Soyadı',
            'Departman',
            'Pozisyon',
        ];
        for ($i = 0; $i < 7; $i++) {
            $d = date('Y-m-d', strtotime("$startOfWeek +$i days"));
            $header[] = date('d.m.Y (D)', strtotime($d));
        }
        $header[] = 'Toplam Planlanan Vardiya';

        fputcsv($output, $header, ';');

        foreach ($employees as $emp) {
            $row = [
                $emp['employee_code'] ?? '',
                ($emp['first_name'] ?? '') . ' ' . ($emp['last_name'] ?? ''),
                $emp['department_name'] ?? '',
                $emp['position_title'] ?? '',
            ];
            $shiftCount = 0;

            for ($i = 0; $i < 7; $i++) {
                $dayDate = date('Y-m-d', strtotime("$startOfWeek +$i days"));
                $assigned = $grid[$emp['id']][$dayDate] ?? null;

                if ($assigned) {
                    $shiftCount++;
                    $row[] = $assigned['shift_name'] . ' (' . substr($assigned['start_time'], 0, 5) . '-' . substr($assigned['end_time'], 0, 5) . ')';
                } else {
                    $row[] = 'İzinli / Atama Yok';
                }
            }
            $row[] = $shiftCount;
            fputcsv($output, sanitize_csv_row($row), ';');
        }

        fclose($output);
        exit;
    }

    public function destroy(string $id): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);

        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $shiftModel = new Shift();
        $shiftModel->delete((int) $id);

        $this->flash('success', 'Shift deleted.');
        redirect('shifts');
    }
}
