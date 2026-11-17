<?php
/**
 * Puantaj (Monthly Timesheet Grid) Controller
 * Unified Time Management & Attendance Hub
 * Aggregates daily attendance, clock-in/out, breaks, leaves, holidays, undertime & overtime into a single view.
 * Developed for HR Management System
 */
require_once ROOT . '/app/models/Employee.php';
require_once ROOT . '/app/models/AttendanceLog.php';
require_once ROOT . '/app/models/LeaveRequest.php';
require_once ROOT . '/app/models/Department.php';

class PuantajController extends Controller
{
    public function index(): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager', 'department_manager']);

        $year  = isset($_GET['year']) ? (int) $_GET['year'] : (int) date('Y');
        $month = isset($_GET['month']) ? (int) $_GET['month'] : (int) date('m');
        $departmentId = !empty($_GET['department_id']) ? (int) $_GET['department_id'] : null;

        if ($month < 1 || $month > 12) $month = (int) date('m');
        if ($year < 2020 || $year > 2035) $year = (int) date('Y');

        $customLegendRaw = company_setting('puantaj_custom_legend', '{}');
        $customLegend = json_decode((string)$customLegendRaw, true) ?: [];

        $legendDefs = [
            'P' => [
                'id'            => 'P',
                'code'          => !empty($customLegend['P']['code']) ? $customLegend['P']['code'] : 'P',
                'label'         => !empty($customLegend['P']['label']) ? $customLegend['P']['label'] : __('puantaj.normal_work'),
                'default_code'  => 'P',
                'default_label' => __('puantaj.normal_work'),
                'badge_class'   => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/70 dark:text-emerald-300 font-bold',
            ],
            'FM' => [
                'id'            => 'FM',
                'code'          => !empty($customLegend['FM']['code']) ? $customLegend['FM']['code'] : 'FM',
                'label'         => !empty($customLegend['FM']['label']) ? $customLegend['FM']['label'] : __('puantaj.overtime_hours'),
                'default_code'  => 'FM',
                'default_label' => __('puantaj.overtime_hours'),
                'badge_class'   => 'bg-teal-100 text-teal-800 dark:bg-teal-950/80 dark:text-teal-300 font-bold',
            ],
            'EM' => [
                'id'            => 'EM',
                'code'          => !empty($customLegend['EM']['code']) ? $customLegend['EM']['code'] : 'EM',
                'label'         => !empty($customLegend['EM']['label']) ? $customLegend['EM']['label'] : __('puantaj.undertime_hours'),
                'default_code'  => 'EM',
                'default_label' => __('puantaj.undertime_hours'),
                'badge_class'   => 'bg-amber-50 text-amber-800 dark:bg-amber-950/50 dark:text-amber-400 font-semibold border border-amber-200',
            ],
            'I' => [
                'id'            => 'I',
                'code'          => !empty($customLegend['I']['code']) ? $customLegend['I']['code'] : 'İ',
                'label'         => !empty($customLegend['I']['label']) ? $customLegend['I']['label'] : __('puantaj.approved_leave'),
                'default_code'  => 'İ',
                'default_label' => __('puantaj.approved_leave'),
                'badge_class'   => 'bg-blue-100 text-blue-800 dark:bg-blue-950/70 dark:text-blue-300 font-bold',
            ],
            'T' => [
                'id'            => 'T',
                'code'          => !empty($customLegend['T']['code']) ? $customLegend['T']['code'] : 'T',
                'label'         => !empty($customLegend['T']['label']) ? $customLegend['T']['label'] : __('puantaj.public_holiday'),
                'default_code'  => 'T',
                'default_label' => __('puantaj.public_holiday'),
                'badge_class'   => 'bg-purple-100 text-purple-800 dark:bg-purple-950/70 dark:text-purple-300 font-bold',
            ],
            'H' => [
                'id'            => 'H',
                'code'          => !empty($customLegend['H']['code']) ? $customLegend['H']['code'] : 'H',
                'label'         => !empty($customLegend['H']['label']) ? $customLegend['H']['label'] : __('puantaj.weekly_rest'),
                'default_code'  => 'H',
                'default_label' => __('puantaj.weekly_rest'),
                'badge_class'   => 'bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400 font-medium',
            ],
            'D' => [
                'id'            => 'D',
                'code'          => !empty($customLegend['D']['code']) ? $customLegend['D']['code'] : 'D',
                'label'         => !empty($customLegend['D']['label']) ? $customLegend['D']['label'] : __('puantaj.unexcused_absent'),
                'default_code'  => 'D',
                'default_label' => __('puantaj.unexcused_absent'),
                'badge_class'   => 'bg-rose-100 text-rose-800 dark:bg-rose-950/70 dark:text-rose-300 font-bold',
            ],
        ];

        $data = $this->buildTimesheetData($year, $month, $departmentId, $customLegend);

        $departmentModel = new Department();
        $departments = $departmentModel->all([], 'name ASC');

        $this->view('puantaj.index', array_merge($data, [
            'pageTitle'    => __('puantaj.title'),
            'departments'  => $departments,
            'selectedDept' => $departmentId,
            'legendDefs'   => $legendDefs,
        ]));
    }

    public function export(): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);

        $year  = isset($_GET['year']) ? (int) $_GET['year'] : (int) date('Y');
        $month = isset($_GET['month']) ? (int) $_GET['month'] : (int) date('m');
        $departmentId = !empty($_GET['department_id']) ? (int) $_GET['department_id'] : null;

        $customLegendRaw = company_setting('puantaj_custom_legend', '{}');
        $customLegend = json_decode((string)$customLegendRaw, true) ?: [];

        $data = $this->buildTimesheetData($year, $month, $departmentId, $customLegend);

        $filename = 'puantaj_' . sprintf('%04d-%02d', $year, $month) . '.csv';

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $out = fopen('php://output', 'w');
        // Excel UTF-8 BOM
        fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));

        // Header row
        $header = [
            __('puantaj.code'),
            __('puantaj.employee'),
            __('puantaj.department'),
        ];
        for ($d = 1; $d <= $data['daysInMonth']; $d++) {
            $header[] = $d . ' ' . $data['daysInfo'][$d]['day_name'];
        }
        $header[] = __('puantaj.worked_days');
        $header[] = __('puantaj.weekend_days');
        $header[] = __('puantaj.leave_days');
        $header[] = __('puantaj.holiday_days');
        $header[] = __('puantaj.absent_days');
        $header[] = __('puantaj.total_hours');
        $header[] = __('puantaj.overtime_hours');
        $header[] = __('puantaj.undertime_hours');
        $header[] = __('puantaj.break_time') . ' (' . __('puantaj.unit_minutes') . ')';
        fputcsv($out, $header);

        // Data rows
        foreach ($data['matrix'] as $row) {
            $line = [
                $row['employee']['employee_code'] ?? '—',
                $row['employee']['first_name'] . ' ' . $row['employee']['last_name'],
                $row['employee']['department_name'] ?? '—',
            ];
            for ($d = 1; $d <= $data['daysInMonth']; $d++) {
                $dayData = $row['days'][$d];
                $cellVal = $dayData['code'];
                if (!empty($dayData['hours']) && $dayData['hours'] > 0) {
                    $cellVal .= ' (' . $dayData['hours'] . __('puantaj.unit_hours_short') . ')';
                }
                $line[] = $cellVal;
            }
            $line[] = $row['summary']['present_days'];
            $line[] = $row['summary']['weekend_days'];
            $line[] = $row['summary']['leave_days'];
            $line[] = $row['summary']['holiday_days'];
            $line[] = $row['summary']['absent_days'];
            $line[] = number_format($row['summary']['total_hours'], 2);
            $line[] = number_format($row['summary']['total_overtime'], 2);
            $line[] = number_format($row['summary']['total_undertime'], 2);
            $line[] = $row['summary']['total_break_minutes'];
            fputcsv($out, sanitize_csv_row($line));
        }

        fclose($out);
        exit;
    }

    /**
     * Builds official public holidays map for a given year
     */
    private function getPublicHolidays(int $year): array
    {
        $holidays = [
            sprintf('%04d-01-01', $year) => __('puantaj.holiday_new_year'),
            sprintf('%04d-04-23', $year) => __('puantaj.holiday_national_sovereignty'),
            sprintf('%04d-05-01', $year) => __('puantaj.holiday_labor_day'),
            sprintf('%04d-05-19', $year) => __('puantaj.holiday_youth_sports'),
            sprintf('%04d-07-15', $year) => __('puantaj.holiday_democracy_day'),
            sprintf('%04d-08-30', $year) => __('puantaj.holiday_victory_day'),
            sprintf('%04d-10-28', $year) => __('puantaj.holiday_republic_day_eve'),
            sprintf('%04d-10-29', $year) => __('puantaj.holiday_republic_day'),
        ];

        // Movable Religious Holidays (Ramazan & Kurban Bayramı)
        if ($year === 2025) {
            $holidays['2025-03-29'] = __('puantaj.holiday_ramadan_eve');
            $holidays['2025-03-30'] = __('puantaj.holiday_ramadan_1');
            $holidays['2025-03-31'] = __('puantaj.holiday_ramadan_2');
            $holidays['2025-04-01'] = __('puantaj.holiday_ramadan_3');
            $holidays['2025-06-05'] = __('puantaj.holiday_sacrifice_eve');
            $holidays['2025-06-06'] = __('puantaj.holiday_sacrifice_1');
            $holidays['2025-06-07'] = __('puantaj.holiday_sacrifice_2');
            $holidays['2025-06-08'] = __('puantaj.holiday_sacrifice_3');
            $holidays['2025-06-09'] = __('puantaj.holiday_sacrifice_4');
        } elseif ($year === 2026) {
            $holidays['2026-03-19'] = __('puantaj.holiday_ramadan_eve');
            $holidays['2026-03-20'] = __('puantaj.holiday_ramadan_1');
            $holidays['2026-03-21'] = __('puantaj.holiday_ramadan_2');
            $holidays['2026-03-22'] = __('puantaj.holiday_ramadan_3');
            $holidays['2026-05-26'] = __('puantaj.holiday_sacrifice_eve');
            $holidays['2026-05-27'] = __('puantaj.holiday_sacrifice_1');
            $holidays['2026-05-28'] = __('puantaj.holiday_sacrifice_2');
            $holidays['2026-05-29'] = __('puantaj.holiday_sacrifice_3');
            $holidays['2026-05-30'] = __('puantaj.holiday_sacrifice_4');
        } elseif ($year === 2027) {
            $holidays['2027-03-09'] = __('puantaj.holiday_ramadan_1');
            $holidays['2027-03-10'] = __('puantaj.holiday_ramadan_2');
            $holidays['2027-03-11'] = __('puantaj.holiday_ramadan_3');
            $holidays['2027-05-16'] = __('puantaj.holiday_sacrifice_1');
            $holidays['2027-05-17'] = __('puantaj.holiday_sacrifice_2');
            $holidays['2027-05-18'] = __('puantaj.holiday_sacrifice_3');
            $holidays['2027-05-19'] = __('puantaj.holiday_sacrifice_4');
        }

        return $holidays;
    }

    private function buildTimesheetData(int $year, int $month, ?int $departmentId = null, array $customLegend = []): array
    {
        $codeP  = !empty($customLegend['P']['code'])  ? $customLegend['P']['code']  : 'P';
        $codeFM = !empty($customLegend['FM']['code']) ? $customLegend['FM']['code'] : 'FM';
        $codeEM = !empty($customLegend['EM']['code']) ? $customLegend['EM']['code'] : 'EM';
        $codeI  = !empty($customLegend['I']['code'])  ? $customLegend['I']['code']  : 'İ';
        $codeT  = !empty($customLegend['T']['code'])  ? $customLegend['T']['code']  : 'T';
        $codeH  = !empty($customLegend['H']['code'])  ? $customLegend['H']['code']  : 'H';
        $codeD  = !empty($customLegend['D']['code'])  ? $customLegend['D']['code']  : 'D';
        $daysInMonth = (int) date('t', strtotime(sprintf('%04d-%02d-01', $year, $month)));
        $startDate   = sprintf('%04d-%02d-01', $year, $month);
        $endDate     = sprintf('%04d-%02d-%02d', $year, $month, $daysInMonth);
        $today       = date('Y-m-d');

        // Company Work Policies from Settings
        $workingDaysSetting = company_setting('working_days', '1,2,3,4,5');
        $workingDays = array_map('intval', explode(',', $workingDaysSetting));
        
        $workStartTime = company_setting('work_start_time', '09:00');
        $workEndTime   = company_setting('work_end_time', '18:00');
        $breakMinutes  = (int) company_setting('lunch_break_minutes', '60');
        
        // Standard Daily Expected Work Hours (e.g. 09:00 - 18:00 minus 60 min break = 8.0 hours)
        $startSec = strtotime("1970-01-01 $workStartTime:00");
        $endSec   = strtotime("1970-01-01 $workEndTime:00");
        $standardDailyHours = max(1.0, round((($endSec - $startSec) / 3600) - ($breakMinutes / 60), 2));

        // Public holidays for the month
        $publicHolidays = $this->getPublicHolidays($year);

        // Employees
        $employeeModel = new Employee();
        $conditions = ['e.status' => 'active'];
        if ($departmentId) {
            $conditions['e.department_id'] = $departmentId;
        }
        $employees = $employeeModel->getAllWithDetails($conditions);

        // Attendance logs for month
        $db = Database::getInstance();
        $attSql = "SELECT employee_id, date, clock_in, clock_out, hours_worked, status, notes
                   FROM attendance_logs
                   WHERE company_id = ? AND date BETWEEN ? AND ?
                   ORDER BY date ASC";
        $attStmt = $db->prepare($attSql);
        $attStmt->execute([Auth::companyId(), $startDate, $endDate]);
        $attendanceMap = [];
        while ($att = $attStmt->fetch(\PDO::FETCH_ASSOC)) {
            $attendanceMap[$att['employee_id'] . '_' . $att['date']] = $att;
        }

        // Approved leaves for month
        $leaveSql = "SELECT lr.employee_id, lr.start_date, lr.end_date, lr.reason, lt.name as leave_name
                     FROM leave_requests lr
                     JOIN leave_types lt ON lr.leave_type_id = lt.id
                     WHERE lr.company_id = ? AND lr.status = 'approved'
                       AND NOT (lr.end_date < ? OR lr.start_date > ?)";
        $leaveStmt = $db->prepare($leaveSql);
        $leaveStmt->execute([Auth::companyId(), $startDate, $endDate]);
        $leaves = $leaveStmt->fetchAll(\PDO::FETCH_ASSOC);

        // Days metadata
        $daysInfo = [];
        $totalHolidaysInMonth = 0;
        for ($d = 1; $d <= $daysInMonth; $d++) {
            $dateStr = sprintf('%04d-%02d-%02d', $year, $month, $d);
            $dayOfWeek = (int) date('N', strtotime($dateStr));
            $isWeekend = !in_array($dayOfWeek, $workingDays, true);
            $isHoliday = isset($publicHolidays[$dateStr]);
            $holidayName = $isHoliday ? $publicHolidays[$dateStr] : null;

            if ($isHoliday) {
                $totalHolidaysInMonth++;
            }

            $daysMap = [
                1 => __('puantaj.day_mon'),
                2 => __('puantaj.day_tue'),
                3 => __('puantaj.day_wed'),
                4 => __('puantaj.day_thu'),
                5 => __('puantaj.day_fri'),
                6 => __('puantaj.day_sat'),
                7 => __('puantaj.day_sun'),
            ];

            $daysInfo[$d] = [
                'day'          => $d,
                'date'         => $dateStr,
                'day_name'     => $daysMap[$dayOfWeek] ?? date('D', strtotime($dateStr)),
                'is_weekend'   => $isWeekend,
                'is_holiday'   => $isHoliday,
                'holiday_name' => $holidayName,
                'is_today'     => $dateStr === $today,
                'is_future'    => $dateStr > $today,
            ];
        }

        // Aggregate Totals for KPIs
        $globalStats = [
            'total_employees'     => count($employees),
            'total_worked_days'   => 0,
            'total_worked_hours'  => 0.0,
            'total_overtime'      => 0.0,
            'total_undertime'     => 0.0,
            'total_leave_days'    => 0,
            'total_holiday_days'  => $totalHolidaysInMonth,
            'total_absent_days'   => 0,
            'total_break_minutes' => 0,
        ];

        // Build Matrix
        $matrix = [];
        foreach ($employees as $emp) {
            $empId = (int) $emp['id'];
            $empDays = [];
            
            $presentDays = 0;
            $weekendDays = 0;
            $leaveDays = 0;
            $holidayDays = 0;
            $absentDays = 0;
            $totalHours = 0.0;
            $totalOvertime = 0.0;
            $totalUndertime = 0.0;
            $totalBreakMins = 0;

            for ($d = 1; $d <= $daysInMonth; $d++) {
                $dInfo = $daysInfo[$d];
                $dateStr = $dInfo['date'];
                $attKey = $empId . '_' . $dateStr;

                $dayDetail = [
                    'day'             => $d,
                    'date'            => $dateStr,
                    'code'            => '·',
                    'label'           => '',
                    'badge_type'      => 'future',
                    'color'           => 'text-slate-300 dark:text-slate-600',
                    'clock_in'        => null,
                    'clock_out'       => null,
                    'hours'           => 0.0,
                    'overtime'        => 0.0,
                    'undertime'       => 0.0,
                    'break_minutes'   => 0,
                    'holiday_name'    => $dInfo['holiday_name'],
                    'leave_name'      => null,
                    'notes'           => null,
                    'is_working_now'  => false,
                ];

                $hasAttendance = isset($attendanceMap[$attKey]);
                $att = $hasAttendance ? $attendanceMap[$attKey] : null;

                // 1. Check if employee worked (Checked In)
                if ($hasAttendance) {
                    $presentDays++;
                    $dayDetail['clock_in'] = !empty($att['clock_in']) ? date('H:i', strtotime($att['clock_in'])) : null;
                    $dayDetail['clock_out'] = !empty($att['clock_out']) ? date('H:i', strtotime($att['clock_out'])) : null;
                    $dayDetail['notes'] = $att['notes'] ?? null;

                    // Worked hours calculation
                    $workedHours = 0.0;
                    if (!empty($att['hours_worked'])) {
                        $workedHours = (float) $att['hours_worked'];
                    } elseif (!empty($att['clock_in']) && !empty($att['clock_out'])) {
                        $diffSec = strtotime($att['clock_out']) - strtotime($att['clock_in']);
                        $grossHours = max(0, $diffSec / 3600);
                        $workedHours = max(0, round($grossHours - ($breakMinutes / 60), 2));
                    } elseif (!empty($att['clock_in']) && empty($att['clock_out'])) {
                        $dayDetail['is_working_now'] = true;
                        $diffSec = time() - strtotime($dateStr . ' ' . $att['clock_in']);
                        $workedHours = max(0, round(($diffSec / 3600), 2));
                    } else {
                        $workedHours = (float) $standardDailyHours;
                    }

                    $dayDetail['hours'] = $workedHours;
                    $dayDetail['break_minutes'] = $breakMinutes;
                    $totalHours += $workedHours;
                    $totalBreakMins += $breakMinutes;

                    // Overtime & Undertime calculations
                    if ($dInfo['is_holiday'] || $dInfo['is_weekend']) {
                        // All hours worked on a holiday or weekend count as Overtime!
                        $ot = $workedHours;
                        $ut = 0.0;
                        $dayDetail['code'] = $dInfo['is_holiday'] ? ($codeT . '+' . $codeP) : ($codeH . '+' . $codeP);
                        $dayDetail['badge_type'] = 'overtime';
                        $statusTitle = $dInfo['is_holiday'] ? __('puantaj.status_holiday_work') : __('puantaj.status_weekend_work');
                        $dayDetail['label'] = $statusTitle . ' (+' . $workedHours . __('puantaj.unit_hours_short') . ')';
                        $dayDetail['color'] = 'bg-amber-100 text-amber-900 dark:bg-amber-950/70 dark:text-amber-300 font-bold border border-amber-300 dark:border-amber-700';
                    } else {
                        if ($workedHours > $standardDailyHours) {
                            $ot = round($workedHours - $standardDailyHours, 2);
                            $ut = 0.0;
                            $dayDetail['code'] = $codeFM;
                            $dayDetail['badge_type'] = 'overtime';
                            $dayDetail['label'] = __('puantaj.status_overtime_work') . ' (+' . $ot . __('puantaj.unit_hours_short') . ')';
                            $dayDetail['color'] = 'bg-teal-100 text-teal-800 dark:bg-teal-950/80 dark:text-teal-300 font-bold border border-teal-300 dark:border-teal-700';
                        } elseif ($workedHours < $standardDailyHours && !$dayDetail['is_working_now']) {
                            $ot = 0.0;
                            $ut = round($standardDailyHours - $workedHours, 2);
                            $dayDetail['code'] = $codeEM;
                            $dayDetail['badge_type'] = 'undertime';
                            $dayDetail['label'] = __('puantaj.status_undertime_work') . ' (-' . $ut . __('puantaj.unit_hours_short') . ')';
                            $dayDetail['color'] = 'bg-amber-50 text-amber-800 dark:bg-amber-950/50 dark:text-amber-400 font-semibold border border-amber-200 dark:border-amber-800';
                        } else {
                            $ot = 0.0;
                            $ut = 0.0;
                            $dayDetail['code'] = $codeP;
                            $dayDetail['badge_type'] = 'present';
                            $dayDetail['label'] = __('puantaj.status_normal_work') . ' (' . $workedHours . __('puantaj.unit_hours_short') . ')';
                            $dayDetail['color'] = 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/70 dark:text-emerald-300 font-bold';
                        }
                    }

                    $dayDetail['overtime'] = $ot;
                    $dayDetail['undertime'] = $ut;
                    $totalOvertime += $ot;
                    $totalUndertime += $ut;

                } else {
                    // Check if employee had approved leave on this date
                    $onLeave = false;
                    $leaveObj = null;
                    foreach ($leaves as $lv) {
                        if ((int) $lv['employee_id'] === $empId && $dateStr >= $lv['start_date'] && $dateStr <= $lv['end_date']) {
                            $onLeave = true;
                            $leaveObj = $lv;
                            break;
                        }
                    }

                    if ($onLeave) {
                        $leaveDays++;
                        $dayDetail['code'] = $codeI;
                        $dayDetail['badge_type'] = 'leave';
                        $dayDetail['leave_name'] = $leaveObj['leave_name'] ?? __('puantaj.col_leave');
                        $dayDetail['notes'] = $leaveObj['reason'] ?? null;
                        $dayDetail['label'] = __('puantaj.status_leave_prefix') . ': ' . $dayDetail['leave_name'];
                        $dayDetail['color'] = 'bg-blue-100 text-blue-800 dark:bg-blue-950/70 dark:text-blue-300 font-bold border border-blue-200 dark:border-blue-800';
                    } elseif ($dInfo['is_holiday']) {
                        $holidayDays++;
                        $dayDetail['code'] = $codeT;
                        $dayDetail['badge_type'] = 'holiday';
                        $dayDetail['label'] = __('puantaj.status_holiday_prefix') . ': ' . $dInfo['holiday_name'];
                        $dayDetail['color'] = 'bg-purple-100 text-purple-800 dark:bg-purple-950/70 dark:text-purple-300 font-bold border border-purple-200 dark:border-purple-800';
                    } elseif ($dInfo['is_weekend']) {
                        $weekendDays++;
                        $dayDetail['code'] = $codeH;
                        $dayDetail['badge_type'] = 'weekend';
                        $dayDetail['label'] = __('puantaj.status_weekend_rest');
                        $dayDetail['color'] = 'bg-slate-100 text-slate-500 dark:bg-slate-800/80 dark:text-slate-400 font-medium';
                    } elseif ($dInfo['is_future']) {
                        $dayDetail['code'] = '·';
                        $dayDetail['badge_type'] = 'future';
                        $dayDetail['label'] = __('puantaj.status_future_date');
                        $dayDetail['color'] = 'text-slate-300 dark:text-slate-600';
                    } else {
                        // Past workday with no check-in, no leave, not holiday -> Absent!
                        $absentDays++;
                        $ut = (float) $standardDailyHours;
                        $totalUndertime += $ut;
                        $dayDetail['code'] = $codeD;
                        $dayDetail['badge_type'] = 'absent';
                        $dayDetail['undertime'] = $ut;
                        $dayDetail['label'] = __('puantaj.status_absent_unexcused') . ' (-' . $ut . __('puantaj.unit_hours_short') . ')';
                        $dayDetail['color'] = 'bg-rose-100 text-rose-800 dark:bg-rose-950/70 dark:text-rose-300 font-bold border border-rose-300 dark:border-rose-800';
                    }
                }

                $empDays[$d] = $dayDetail;
            }

            // Summary per employee
            $empSummary = [
                'present_days'         => $presentDays,
                'weekend_days'         => $weekendDays,
                'leave_days'           => $leaveDays,
                'holiday_days'         => $holidayDays,
                'absent_days'          => $absentDays,
                'total_hours'          => round($totalHours, 2),
                'total_overtime'       => round($totalOvertime, 2),
                'total_undertime'      => round($totalUndertime, 2),
                'total_break_minutes'  => $totalBreakMins,
            ];

            // Add to global stats
            $globalStats['total_worked_days']   += $presentDays;
            $globalStats['total_worked_hours']  += $totalHours;
            $globalStats['total_overtime']      += $totalOvertime;
            $globalStats['total_undertime']     += $totalUndertime;
            $globalStats['total_leave_days']    += $leaveDays;
            $globalStats['total_absent_days']   += $absentDays;
            $globalStats['total_break_minutes'] += $totalBreakMins;

            $matrix[] = [
                'employee' => $emp,
                'days'     => $empDays,
                'summary'  => $empSummary,
            ];
        }

        // Format global stats
        $globalStats['total_worked_hours'] = round($globalStats['total_worked_hours'], 1);
        $globalStats['total_overtime']     = round($globalStats['total_overtime'], 1);
        $globalStats['total_undertime']    = round($globalStats['total_undertime'], 1);

        return [
            'year'                => $year,
            'month'               => $month,
            'daysInMonth'         => $daysInMonth,
            'daysInfo'            => $daysInfo,
            'matrix'              => $matrix,
            'globalStats'         => $globalStats,
            'standardDailyHours'  => $standardDailyHours,
            'workStartTime'       => $workStartTime,
            'workEndTime'         => $workEndTime,
            'breakMinutes'        => $breakMinutes,
        ];
    }

    /**
     * AJAX endpoint to customize a Timesheet Status Legend item (code / label / reset)
     */
    public function updateLegend(): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);
        csrf_check();
        header('Content-Type: application/json; charset=utf-8');

        $rawInput = file_get_contents('php://input');
        $data = json_decode($rawInput, true);
        if (!$data && !empty($_POST)) {
            $data = $_POST;
        }

        $id = trim($data['id'] ?? '');
        $validIds = ['P', 'FM', 'EM', 'I', 'T', 'H', 'D'];
        if (!in_array($id, $validIds, true)) {
            echo json_encode(['success' => false, 'message' => 'Invalid status ID']);
            exit;
        }

        require_once ROOT . '/app/models/Setting.php';
        $settingModel = new Setting();
        $currentRaw = $settingModel->get('puantaj_custom_legend', '{}');
        $current = json_decode((string)$currentRaw, true) ?: [];

        $isReset = !empty($data['reset']);
        if ($isReset) {
            unset($current[$id]);
        } else {
            $code  = mb_substr(trim($data['code'] ?? $id), 0, 5);
            $label = mb_substr(trim($data['label'] ?? ''), 0, 100);
            if ($code === '') $code = $id;
            if ($label === '') {
                unset($current[$id]);
            } else {
                $current[$id] = [
                    'code'  => $code,
                    'label' => $label,
                ];
            }
        }

        $settingModel->set('puantaj_custom_legend', json_encode($current, JSON_UNESCAPED_UNICODE));

        echo json_encode([
            'success' => true,
            'message' => __('puantaj.edit_legend_success'),
            'current' => $current[$id] ?? null,
            'id'      => $id,
        ]);
        exit;
    }
}
