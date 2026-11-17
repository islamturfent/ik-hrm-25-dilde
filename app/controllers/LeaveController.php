<?php
/**
 * Leave Controller
 * Developed by Islam Turfent islamturfent@gmail.com or helybar@yahoo.com
 */
require_once ROOT . '/app/models/LeaveRequest.php';
require_once ROOT . '/app/models/LeaveType.php';
require_once ROOT . '/app/models/Employee.php';

class LeaveController extends Controller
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
        $leaveModel     = new LeaveRequest();
        $leaveTypeModel = new LeaveType();
        $user           = Auth::user();
        $empId          = $this->getCurrentEmployeeId();
        $isHR           = Auth::isHR();
        $year           = (int) date('Y');

        $conditions = [];
        // If not HR, show only own leaves
        if (!$isHR) {
            $conditions['employee_id'] = ($empId > 0) ? $empId : -1;
        }

        $leaves = $leaveModel->getAllWithDetails($conditions);

        // Employee leave balances & KPIs
        $leaveBalances  = [];
        $upcomingLeaves = [];
        $usedLeaves     = [];
        $leaveKPIs      = null;

        if ($empId > 0) {
            $leaveBalances  = $leaveModel->getEmployeeLeaveBalances($empId, $year);
            $upcomingLeaves = $leaveModel->getUpcomingLeaves($empId);
            $usedLeaves     = $leaveModel->getUsedLeaves($empId);
            $leaveKPIs      = $leaveModel->getEmployeeLeaveKPIs($empId, $year);
        } else {
            // General overview if HR without employee record
            $leaveTypes = $leaveTypeModel->all([], 'name ASC');
            foreach ($leaveTypes as $lt) {
                $leaveBalances[] = [
                    'id'            => $lt['id'],
                    'name'          => $lt['name'],
                    'color'         => $lt['color'],
                    'days_per_year' => (float) $lt['days_per_year'],
                    'used_days'     => 0,
                    'pending_days'  => 0,
                    'remaining_days'=> (float) $lt['days_per_year'],
                    'usage_percent' => 0,
                ];
            }
        }

        $this->view('leaves.index', [
            'pageTitle'      => __('leaves.title'),
            'leaves'         => $leaves,
            'leaveBalances'  => $leaveBalances,
            'upcomingLeaves' => $upcomingLeaves,
            'usedLeaves'     => $usedLeaves,
            'leaveKPIs'      => $leaveKPIs,
            'isHR'           => $isHR,
            'currentYear'    => $year,
        ]);
    }

    public function create(): void
    {
        $leaveTypeModel = new LeaveType();
        $empModel       = new Employee();

        $leaveTypes = $leaveTypeModel->all([], 'name ASC');
        $employees  = $empModel->all(['status' => 'active'], 'first_name ASC');

        $this->view('leaves.create', [
            'pageTitle'  => __('leaves.request_leave'),
            'leaveTypes' => $leaveTypes,
            'employees'  => $employees,
        ]);
    }

    public function store(): void
    {
        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $validator = new Validator();
        $valid = $validator->validate($_POST, [
            'leave_type_id' => 'required',
            'start_date'    => 'required',
            'end_date'      => 'required',
        ]);

        if (!$valid) {
            $validator->flashErrors();
            redirect('leaves/create');
        }

        $user = Auth::user();
        $employeeId = !empty($_POST['employee_id']) && Auth::isHR() ? (int) $_POST['employee_id'] : ($user['employee_id'] ?? 1);

        $start = strtotime($_POST['start_date']);
        $end   = strtotime($_POST['end_date']);
        if ($end < $start) {
            $this->flash('error', 'End date cannot be earlier than start date.');
            redirect('leaves/create');
        }

        $days = max(1, (int) round(($end - $start) / 86400) + 1);

        $leaveModel = new LeaveRequest();
        $leaveModel->create([
            'employee_id'   => $employeeId,
            'leave_type_id' => (int) $_POST['leave_type_id'],
            'start_date'    => $_POST['start_date'],
            'end_date'      => $_POST['end_date'],
            'days_count'    => $days,
            'reason'        => trim($_POST['reason'] ?? ''),
            'status'        => 'pending',
        ]);

        $this->flash('success', __('leaves.leave_request_submitted'));
        redirect('leaves');
    }

    public function approvals(): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager', 'department_manager']);

        $leaveModel = new LeaveRequest();
        $pendingLeaves = $leaveModel->getAllWithDetails(['status' => 'pending']);

        $this->view('leaves.approvals', [
            'pageTitle' => __('leaves.pending_approvals'),
            'leaves'    => $pendingLeaves,
        ]);
    }

    public function approve(string $id): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager', 'department_manager']);

        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $leaveModel = new LeaveRequest();
        $leaveModel->update((int) $id, [
            'status'      => 'approved',
            'approved_by' => Auth::id(),
            'approved_at' => date('Y-m-d H:i:s'),
        ]);

        $this->flash('success', __('leaves.leave_approved'));
        redirect('leaves/approvals');
    }

    public function reject(string $id): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager', 'department_manager']);

        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $leaveModel = new LeaveRequest();
        $leaveModel->update((int) $id, [
            'status'           => 'rejected',
            'approved_by'      => Auth::id(),
            'rejection_reason' => trim($_POST['rejection_reason'] ?? ''),
        ]);

        $this->flash('success', __('leaves.leave_rejected'));
        redirect('leaves/approvals');
    }

    public function cancel(string $id): void
    {
        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $leaveModel = new LeaveRequest();
        $leave = $leaveModel->find((int) $id);
        if ($leave) {
            $leaveModel->update((int) $id, ['status' => 'cancelled']);
            $this->flash('success', __('leaves.leave_cancelled'));
        }

        redirect('leaves');
    }

    public function show(string $id): void
    {
        $leaveModel = new LeaveRequest();
        $leave = $leaveModel->getWithDetails((int) $id);
        if (!$leave) {
            $this->abort(404);
            return;
        }

        $this->view('leaves.show', [
            'pageTitle' => 'Leave Request #' . $id,
            'leave'     => $leave,
        ]);
    }
}
