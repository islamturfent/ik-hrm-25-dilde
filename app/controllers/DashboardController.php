<?php
/**
 * Dashboard Controller
 * Developed by Islam Turfent islamturfent@gmail.com or helybar@yahoo.com
 */
require_once ROOT . '/app/models/Employee.php';
require_once ROOT . '/app/models/LeaveRequest.php';
require_once ROOT . '/app/models/AttendanceLog.php';
require_once ROOT . '/app/models/JobPosting.php';
require_once ROOT . '/app/models/Department.php';
require_once ROOT . '/app/models/Announcement.php';
require_once ROOT . '/app/models/EmergencyCheckin.php';

class DashboardController extends Controller
{
    public function index(): void
    {
        $employeeModel   = new Employee();
        $leaveModel      = new LeaveRequest();
        $attendanceModel = new AttendanceLog();
        $jobModel        = new JobPosting();

        $stats = [
            'total_employees' => $employeeModel->getActiveCount(),
            'pending_leaves'  => $leaveModel->getPendingCount(),
            'present_today'   => $attendanceModel->count(['date' => date('Y-m-d'), 'status' => 'present']),
            'open_jobs'       => $jobModel->count(['status' => 'open']),
        ];

        // Department distribution for chart
        $empStats = $employeeModel->getStats();
        $deptChartData = [
            'labels' => [],
            'data'   => [],
        ];
        foreach ($empStats['by_department'] as $row) {
            $deptChartData['labels'][] = $row['name'] ?? 'Other';
            $deptChartData['data'][]   = (int) $row['count'];
        }

        // Recent pending leaves
        $recentLeaves = $leaveModel->getAllWithDetails(['status' => 'pending']);
        $recentLeaves = array_slice($recentLeaves, 0, 5);

        // Current user attendance status for today
        $user = Auth::user();
        $todayAttendance = null;
        if (!empty($user['employee_id'])) {
            $todayAttendance = $attendanceModel->getTodayStatus((int) $user['employee_id']);
        }

        // Recent Announcements
        $announcementModel = new Announcement();
        $recentAnnouncements = $announcementModel->getRecent(4);

        // Emergency quick stats
        $emergencyModel = new EmergencyCheckin();
        $emergencyStats = $emergencyModel->getStats();

        // Today's Birthdays & Today's Leave
        $todayBirthdays = $employeeModel->getTodayBirthdays();
        $todayLeaves    = $leaveModel->getTodayLeaves();

        $this->view('dashboard.index', [
            'pageTitle'           => __('general.dashboard'),
            'stats'               => $stats,
            'deptChartData'       => $deptChartData,
            'recentLeaves'        => $recentLeaves,
            'todayAttendance'     => $todayAttendance,
            'recentAnnouncements' => $recentAnnouncements,
            'emergencyStats'      => $emergencyStats,
            'todayBirthdays'      => $todayBirthdays,
            'todayLeaves'         => $todayLeaves,
        ]);
    }
}
