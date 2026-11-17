<?php
/**
 * Attendance Controller
 * Developed by Islam Turfent islamturfent@gmail.com or helybar@yahoo.com
 */
require_once ROOT . '/app/models/AttendanceLog.php';
require_once ROOT . '/app/models/Employee.php';

class AttendanceController extends Controller
{
    private function getCurrentEmployeeId(): int
    {
        $user = Auth::user();
        $empId = (int) ($user['employee_id'] ?? 0);
        if ($empId === 0 && !empty($user['email'])) {
            $empModel = new Employee();
            $found = $empModel->findByEmail($user['email']);
            if ($found) {
                $empId = (int) $found['id'];
            }
        }
        return $empId;
    }

    public function index(): void
    {
        $attendanceModel = new AttendanceLog();
        $empId           = $this->getCurrentEmployeeId();
        $isHR            = Auth::isHR();

        $teamLogs    = [];
        $recentLogs  = [];
        $recentStats = null;

        if ($isHR) {
            // HR sees today's full workforce presence
            $teamLogs = $attendanceModel->getTeamToday();
        }

        // Fetch last 3 months of personal logs & stats for employee view
        if ($empId > 0) {
            $recentLogs  = $attendanceModel->getRecentLogs($empId, 3);
            $recentStats = $attendanceModel->getRecentStats($empId, 3);
        }

        $myLog = null;
        if ($empId > 0) {
            $myLog = $attendanceModel->getTodayStatus($empId);
        }

        $this->view('attendance.index', [
            'pageTitle'   => __('general.attendance'),
            'isHR'        => $isHR,
            'teamLogs'    => $teamLogs,
            'recentLogs'  => $recentLogs,
            'recentStats' => $recentStats,
            'myLog'       => $myLog,
        ]);
    }

    public function clockIn(): void
    {
        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $empId = $this->getCurrentEmployeeId();
        if ($empId <= 0) {
            $this->flash('error', __('attendance.employee_not_found'));
            redirect('attendance');
            return;
        }

        $attendanceModel = new AttendanceLog();
        $res = $attendanceModel->clockIn($empId);

        if ($res) {
            $this->flash('success', str_replace(':time', date('H:i'), __('attendance.clock_in_success')));
        } else {
            $this->flash('error', __('attendance.already_clocked_in'));
        }

        redirect('attendance');
    }

    public function clockOut(): void
    {
        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $empId = $this->getCurrentEmployeeId();
        if ($empId <= 0) {
            $this->flash('error', __('attendance.employee_not_found'));
            redirect('attendance');
            return;
        }

        $attendanceModel = new AttendanceLog();
        $res = $attendanceModel->clockOut($empId);

        if ($res) {
            $this->flash('success', __('attendance.clock_out_success'));
        } else {
            $this->flash('error', __('attendance.not_clocked_in'));
        }

        redirect('attendance');
    }

    public function timesheet(): void
    {
        $attendanceModel = new AttendanceLog();
        $empModel        = new Employee();
        $myEmpId         = $this->getCurrentEmployeeId();

        $year  = (int) $this->query('year', (int) date('Y'));
        $month = (int) $this->query('month', (int) date('n'));

        if (!Auth::isHR()) {
            $empId = $myEmpId;
            $employees = [];
            if ($empId > 0) {
                $myEmp = $empModel->find($empId);
                if ($myEmp) {
                    $employees = [$myEmp];
                }
            }
        } else {
            $empId = (int) $this->query('employee_id', (int) ($myEmpId ?: 1));
            $employees = $empModel->all(['status' => 'active'], 'first_name ASC');
        }

        $logs      = $attendanceModel->getMonthly($empId, $year, $month);

        $this->view('attendance.timesheet', [
            'pageTitle' => __('attendance.monthly_timesheet'),
            'logs'      => $logs,
            'employees' => $employees,
            'year'      => $year,
            'month'     => $month,
            'empId'     => $empId,
        ]);
    }

    public function report(): void
    {
        $myEmpId = $this->getCurrentEmployeeId();
        $onlyEmployeeId = null;
        if (!Auth::isHR()) {
            $onlyEmployeeId = $myEmpId > 0 ? $myEmpId : -1;
        }

        $attendanceModel = new AttendanceLog();
        $teamLogs        = $attendanceModel->getTeamToday($onlyEmployeeId);

        $this->view('attendance.report', [
            'pageTitle' => __('attendance.daily_report'),
            'teamLogs'  => $teamLogs,
        ]);
    }

    public function qr(): void
    {
        $user = Auth::user();
        $employeeModel = new Employee();
        $employee = null;
        if (!empty($user['employee_id'])) {
            $employee = $employeeModel->find((int) $user['employee_id']);
        }

        // Generate day-specific company QR token
        $todayToken = hash_hmac('sha256', date('Y-m-d') . '_' . Auth::companyId(), 'pdks_secret_key');

        $attendanceModel = new AttendanceLog();
        $todayStatus = null;
        if (!empty($user['employee_id'])) {
            $todayStatus = $attendanceModel->getTodayStatus((int) $user['employee_id']);
        }

        // Direct mobile punch triggered by phone camera scanning the Kiosk QR
        if (isset($_GET['action']) && $_GET['action'] === 'punch' && isset($_GET['token']) && hash_equals($todayToken, (string)$_GET['token'])) {
            $empId = (int) ($user['employee_id'] ?? 0);
            if ($empId > 0) {
                if (!$todayStatus || empty($todayStatus['clock_in'])) {
                    $attendanceModel->clockIn($empId);
                    $this->flash('success', '🎉 ' . __('attendance.punch_success_in') . ': ' . date('H:i'));
                } elseif (empty($todayStatus['clock_out'])) {
                    $attendanceModel->clockOut($empId);
                    $this->flash('success', '👋 ' . __('attendance.punch_success_out') . ': ' . date('H:i'));
                } else {
                    $this->flash('info', 'ℹ️ ' . __('attendance.already_completed_today'));
                }
            } else {
                $this->flash('error', __('attendance.employee_not_found'));
            }
            redirect('attendance/qr');
            return;
        }

        $showEmployeeList = (setting('kiosk_show_employee_list', '1') === '1');

        $activeEmployees = [];
        if ($showEmployeeList) {
            $activeEmployees = $employeeModel->query(
                "SELECT e.id, e.employee_code, e.first_name, e.last_name, e.photo, d.name AS department_name, p.title AS position_title
                 FROM employees e
                 LEFT JOIN departments d ON d.id = e.department_id
                 LEFT JOIN positions p ON p.id = e.position_id
                 WHERE e.company_id = ? AND e.status = 'active'
                 ORDER BY e.first_name ASC, e.last_name ASC",
                [Auth::companyId() ?? 1]
            );
        }

        $this->view('attendance.qr', [
            'pageTitle'          => 'QR Code-Based Employee Attendance Check-In and Check-Out',
            'todayToken'         => $todayToken,
            'employee'           => $employee,
            'todayStatus'        => $todayStatus,
            'activeEmployees'    => $activeEmployees,
            'showEmployeeList'   => $showEmployeeList,
        ]);
    }

    public function toggleKioskList(): void
    {
        Auth::requireRole('super_admin');
        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $settingModel = new Setting();
        $current = setting('kiosk_show_employee_list', '1');
        $newVal = ($current === '1') ? '0' : '1';
        $settingModel->set('kiosk_show_employee_list', $newVal, Auth::companyId() ?? 1);

        $msg = ($newVal === '1')
            ? __('settings.kiosk_show_employee_list') . ': ' . __('settings.status_active')
            : __('settings.kiosk_show_employee_list') . ': ' . __('settings.status_inactive');
        $this->flash('success', $msg);
        redirect('attendance/qr');
    }

    public function kioskLookup(): void
    {
        $q = trim($_POST['code'] ?? ($_GET['code'] ?? ''));
        if ($q === '') {
            $this->json(['success' => false, 'message' => __('attendance.employee_not_found')]);
            return;
        }

        $companyId = Auth::companyId() ?? 1;
        $employeeModel = new Employee();

        // Search by employee_code, padded number (e.g. 1 -> EMP-0001), id, phone, or exact full name
        $paddedCode = 'EMP-' . str_pad($q, 4, '0', STR_PAD_LEFT);
        $cleanPhone = preg_replace('/[^0-9]/', '', $q);

        $sql = "SELECT e.*, d.name AS department_name, p.title AS position_title
                FROM employees e
                LEFT JOIN departments d ON d.id = e.department_id
                LEFT JOIN positions p ON p.id = e.position_id
                WHERE e.company_id = ? AND e.status = 'active'
                  AND (
                    e.employee_code = ? 
                    OR e.employee_code = ?
                    OR e.id = ?
                    OR (LENGTH(?) >= 4 AND REPLACE(REPLACE(REPLACE(REPLACE(e.phone, ' ', ''), '-', ''), '(', ''), ')', '') LIKE ?)
                    OR e.national_id = ?
                    OR CONCAT(e.first_name, ' ', e.last_name) = ?
                  )
                LIMIT 1";

        $emp = $employeeModel->queryFirst($sql, [
            $companyId,
            $q,
            $paddedCode,
            is_numeric($q) ? (int)$q : 0,
            $cleanPhone,
            '%' . $cleanPhone . '%',
            $q,
            $q
        ]);

        if (!$emp) {
            $this->json(['success' => false, 'message' => __('attendance.employee_not_found')]);
            return;
        }

        $attendanceModel = new AttendanceLog();
        $status = $attendanceModel->getTodayStatus((int) $emp['id']);

        $punchState = 'not_clocked_in';
        if ($status && !empty($status['clock_in']) && empty($status['clock_out'])) {
            $punchState = 'clocked_in';
        } elseif ($status && !empty($status['clock_in']) && !empty($status['clock_out'])) {
            $punchState = 'completed';
        }

        $this->json([
            'success' => true,
            'employee' => [
                'id'              => (int) $emp['id'],
                'employee_code'   => $emp['employee_code'] ?? ('EMP-' . str_pad((string)$emp['id'], 4, '0', STR_PAD_LEFT)),
                'name'            => $emp['first_name'] . ' ' . $emp['last_name'],
                'department'      => $emp['department_name'] ?? '—',
                'position'        => $emp['position_title'] ?? '—',
                'avatar'          => avatar_url($emp['photo'] ?? null, $emp['first_name'] . ' ' . $emp['last_name']),
                'punch_state'     => $punchState,
                'clock_in'        => !empty($status['clock_in']) ? date('H:i', strtotime($status['clock_in'])) : null,
                'clock_out'       => !empty($status['clock_out']) ? date('H:i', strtotime($status['clock_out'])) : null,
                'hours_worked'    => $status['hours_worked'] ?? null,
            ]
        ]);
    }

    public function kioskPunch(): void
    {
        $empId = (int) ($_POST['employee_id'] ?? 0);
        $action = $_POST['action'] ?? 'auto';

        if (!$empId) {
            $this->json(['success' => false, 'message' => __('attendance.employee_not_found')]);
            return;
        }

        $companyId = Auth::companyId() ?? 1;
        $employeeModel = new Employee();
        $emp = $employeeModel->queryFirst(
            "SELECT * FROM employees WHERE id = ? AND company_id = ? AND status = 'active' LIMIT 1",
            [$empId, $companyId]
        );

        if (!$emp) {
            $this->json(['success' => false, 'message' => __('attendance.employee_not_found')]);
            return;
        }

        $attendanceModel = new AttendanceLog();
        $todayStatus = $attendanceModel->getTodayStatus($empId);
        $empName = $emp['first_name'] . ' ' . $emp['last_name'];
        $nowFormatted = date('H:i');

        if ($action === 'clock_in' || ($action === 'auto' && (!$todayStatus || empty($todayStatus['clock_in'])))) {
            if ($todayStatus && !empty($todayStatus['clock_in'])) {
                $this->json(['success' => false, 'message' => __('attendance.already_clocked_in')]);
                return;
            }
            $res = $attendanceModel->clockIn($empId);
            if ($res) {
                $this->json([
                    'success' => true,
                    'action'  => 'clock_in',
                    'time'    => $nowFormatted,
                    'message' => __('attendance.welcome_employee', ['name' => $empName]) . ' ' . __('attendance.clock_in_success', ['time' => $nowFormatted])
                ]);
            } else {
                $this->json(['success' => false, 'message' => 'Giriş işlemi gerçekleştirilemedi.']);
            }
            return;
        }

        if ($action === 'clock_out' || ($action === 'auto' && (!empty($todayStatus['clock_in']) && empty($todayStatus['clock_out'])))) {
            if (!$todayStatus || empty($todayStatus['clock_in'])) {
                $this->json(['success' => false, 'message' => __('attendance.not_clocked_in')]);
                return;
            }
            if (!empty($todayStatus['clock_out'])) {
                $this->json(['success' => false, 'message' => __('attendance.already_clocked_out')]);
                return;
            }
            $res = $attendanceModel->clockOut($empId);
            if ($res) {
                $updatedStatus = $attendanceModel->getTodayStatus($empId);
                $hrs = (string) ($updatedStatus['hours_worked'] ?? '0');
                $this->json([
                    'success'      => true,
                    'action'       => 'clock_out',
                    'time'         => $nowFormatted,
                    'hours_worked' => $hrs,
                    'message'      => __('attendance.goodbye_employee', ['name' => $empName]) . ' ' . __('attendance.clock_out_success', ['time' => $nowFormatted, 'hours' => $hrs])
                ]);
            } else {
                $this->json(['success' => false, 'message' => 'Çıkış işlemi gerçekleştirilemedi.']);
            }
            return;
        }

        $this->json(['success' => false, 'message' => __('attendance.already_completed_today')]);
    }

    public function qrPunch(): void
    {
        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $user = Auth::user();
        $empId = (int) ($user['employee_id'] ?? 1);

        $attendanceModel = new AttendanceLog();
        $todayStatus = $attendanceModel->getTodayStatus($empId);

        if (!$todayStatus || empty($todayStatus['clock_in'])) {
            $res = $attendanceModel->clockIn($empId);
            if ($res) {
                $this->flash('success', '✅ QR Kod ile Giriş Yapıldı: ' . date('H:i'));
            } else {
                $this->flash('error', 'Giriş işlemi gerçekleştirilemedi.');
            }
        } elseif (empty($todayStatus['clock_out'])) {
            $res = $attendanceModel->clockOut($empId);
            if ($res) {
                $this->flash('success', '✅ QR Kod ile Çıkış Yapıldı: ' . date('H:i'));
            } else {
                $this->flash('error', 'Çıkış işlemi gerçekleştirilemedi.');
            }
        } else {
            $this->flash('error', 'Bugün için hem giriş hem çıkış kaydınız zaten mevcut.');
        }

        redirect('attendance/qr');
    }
}
