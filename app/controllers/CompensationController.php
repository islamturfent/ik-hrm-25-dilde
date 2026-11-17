<?php
/**
 * Compensation Controller
 * Advanced Salary Review, Compensation Planning, Merit Cycles and Budgeting
 * Developed for HR Management System
 */
require_once ROOT . '/app/models/CompensationCycle.php';
require_once ROOT . '/app/models/CompensationProposal.php';
require_once ROOT . '/app/models/CompensationDepartmentBudget.php';
require_once ROOT . '/app/models/Department.php';
require_once ROOT . '/app/models/Employee.php';
require_once ROOT . '/app/models/SalaryHistory.php';

class CompensationController extends Controller
{
    private CompensationCycle $cycleModel;
    private CompensationProposal $proposalModel;
    private CompensationDepartmentBudget $budgetModel;

    public function __construct()
    {
        $this->cycleModel = new CompensationCycle();
        $this->proposalModel = new CompensationProposal();
        $this->budgetModel = new CompensationDepartmentBudget();
    }

    /**
     * Compensation cycles list and dashboard overview
     */
    public function index(): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager', 'department_manager']);

        $cycles = $this->cycleModel->getAllWithSummary();
        $deptModel = new Department();
        $departments = $deptModel->all([], 'name ASC');

        // High-level KPI aggregations
        $activeCyclesCount = 0;
        $totalAllocatedBudget = 0.0;
        $totalProposedIncrease = 0.0;
        $totalReviewedEmployees = 0;

        foreach ($cycles as $c) {
            if ($c['status'] === 'active' || $c['status'] === 'under_review') {
                $activeCyclesCount++;
            }
            $totalAllocatedBudget += (float)$c['budget_value'];
            $totalProposedIncrease += (float)$c['total_proposed_increase'];
            $totalReviewedEmployees += (int)$c['total_proposals'];
        }

        $this->view('compensation.index', [
            'pageTitle'              => __('compensation.title'),
            'cycles'                 => $cycles,
            'departments'            => $departments,
            'activeCyclesCount'      => $activeCyclesCount,
            'totalAllocatedBudget'   => $totalAllocatedBudget,
            'totalProposedIncrease'  => $totalProposedIncrease,
            'totalReviewedEmployees' => $totalReviewedEmployees,
            'isManager'              => Auth::hasRole(['department_manager']) && !Auth::hasRole(['super_admin', 'company_admin', 'hr_manager']),
        ]);
    }

    /**
     * Single cycle workspace: employee proposal grid, live simulator, approvals
     */
    public function show(string $id): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager', 'department_manager']);

        $cycleId = (int)$id;
        $cycle = $this->cycleModel->getWithDetails($cycleId);
        if (!$cycle) {
            flash('error', __('compensation.cycle_not_found'));
            $this->redirect('compensation');
            return;
        }

        $user = Auth::user();
        $isHRAdmin = Auth::hasRole(['super_admin', 'company_admin', 'hr_manager']);
        $filterDept = !empty($_GET['department_id']) ? (int)$_GET['department_id'] : null;

        // If department manager, filter only to their subordinates
        $onlyManagerId = null;
        if (!$isHRAdmin) {
            $onlyManagerId = (int)($user['employee_id'] ?? 0);
        }

        $proposals = $this->proposalModel->getByCycle($cycleId, $filterDept, $onlyManagerId);
        $deptModel = new Department();
        $departments = $deptModel->all([], 'name ASC');

        // Department budgets
        $deptBudgets = $this->budgetModel->getByCycle($cycleId);

        // Calculate live proposal statistics
        $currentPayroll = 0.0;
        $proposedPayroll = 0.0;
        $approvedPayroll = 0.0;
        $totalIncrease = 0.0;
        $submittedCount = 0;
        $approvedCount = 0;
        $pendingCount = 0;

        foreach ($proposals as $p) {
            $current = (float)$p['current_salary'];
            $proposed = (float)$p['proposed_salary'];
            $approved = (float)($p['approved_salary'] ?: $p['proposed_salary']);

            $currentPayroll += $current;
            $proposedPayroll += $proposed;
            $totalIncrease += (float)$p['proposed_increase_amount'];

            if ($p['status'] === 'submitted' || $p['status'] === 'manager_approved' || $p['status'] === 'hr_approved') {
                $submittedCount++;
            } elseif ($p['status'] === 'final_approved') {
                $approvedCount++;
                $approvedPayroll += $approved;
            } else {
                $pendingCount++;
            }
        }

        $overallIncreasePercent = $currentPayroll > 0 ? round(($totalIncrease / $currentPayroll) * 100, 2) : 0.0;

        $this->view('compensation.show', [
            'pageTitle'              => e($cycle['name']) . ' — ' . __('compensation.title'),
            'cycle'                  => $cycle,
            'proposals'              => $proposals,
            'departments'            => $departments,
            'deptBudgets'            => $deptBudgets,
            'selectedDept'           => $filterDept,
            'isHRAdmin'              => $isHRAdmin,
            'currentPayroll'         => $currentPayroll,
            'proposedPayroll'        => $proposedPayroll,
            'approvedPayroll'        => $approvedPayroll,
            'totalIncrease'          => $totalIncrease,
            'overallIncreasePercent' => $overallIncreasePercent,
            'submittedCount'         => $submittedCount,
            'approvedCount'          => $approvedCount,
            'pendingCount'           => $pendingCount,
        ]);
    }

    /**
     * Create a new compensation cycle and populate active employees
     */
    public function store(): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);
        csrf_check();

        $name          = trim($_POST['name'] ?? '');
        $cycleType     = trim($_POST['cycle_type'] ?? 'annual');
        $startDate     = trim($_POST['start_date'] ?? date('Y-m-01'));
        $endDate       = trim($_POST['end_date'] ?? date('Y-m-t'));
        $effectiveDate = trim($_POST['effective_date'] ?? date('Y-m-01'));
        $budgetType    = trim($_POST['budget_type'] ?? 'percentage');
        $budgetValue   = (float)($_POST['budget_value'] ?? 0);
        $currency      = trim($_POST['currency'] ?? 'TRY');
        $notes         = trim($_POST['notes'] ?? '');

        if (empty($name)) {
            flash('error', __('compensation.validation_name_required'));
            $this->redirect('compensation');
            return;
        }

        $cycleId = $this->cycleModel->create([
            'company_id'    => Auth::companyId(),
            'name'          => $name,
            'cycle_type'    => $cycleType,
            'start_date'    => $startDate,
            'end_date'      => $endDate,
            'effective_date'=> $effectiveDate,
            'budget_type'   => $budgetType,
            'budget_value'  => $budgetValue,
            'currency'      => $currency,
            'status'        => 'active',
            'notes'         => $notes,
            'created_by'    => Auth::id(),
        ]);

        if ($cycleId) {
            // Auto-populate active employees into proposals
            $count = $this->proposalModel->populateCycleEmployees($cycleId);
            flash('success', str_replace(':count', (string)$count, __('compensation.cycle_created_success')));
            $this->redirect('compensation/' . $cycleId);
        } else {
            flash('error', __('compensation.cycle_create_failed'));
            $this->redirect('compensation');
        }
    }

    /**
     * Update cycle status or basic details
     */
    public function update(string $id): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);
        csrf_check();

        $cycleId = (int)$id;
        $cycle = $this->cycleModel->find($cycleId);
        if (!$cycle) {
            flash('error', __('compensation.cycle_not_found'));
            $this->redirect('compensation');
            return;
        }

        $data = [
            'name'          => trim($_POST['name'] ?? $cycle['name']),
            'cycle_type'    => trim($_POST['cycle_type'] ?? $cycle['cycle_type']),
            'start_date'    => trim($_POST['start_date'] ?? $cycle['start_date']),
            'end_date'      => trim($_POST['end_date'] ?? $cycle['end_date']),
            'effective_date'=> trim($_POST['effective_date'] ?? $cycle['effective_date']),
            'budget_type'   => trim($_POST['budget_type'] ?? $cycle['budget_type']),
            'budget_value'  => (float)($_POST['budget_value'] ?? $cycle['budget_value']),
            'status'        => trim($_POST['status'] ?? $cycle['status']),
            'notes'         => trim($_POST['notes'] ?? $cycle['notes']),
        ];

        $this->cycleModel->update($cycleId, $data);
        flash('success', __('compensation.cycle_updated_success'));
        $this->redirect('compensation/' . $cycleId);
    }

    /**
     * AJAX endpoint to save or adjust single proposal
     */
    public function saveProposal(): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager', 'department_manager']);

        $input = json_decode(file_get_contents('php://input'), true);
        if (empty($input)) {
            $input = $_POST;
        }

        $proposalId = (int)($input['proposal_id'] ?? 0);
        $proposal = $this->proposalModel->find($proposalId);

        if (!$proposal) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => __('compensation.proposal_not_found')]);
            exit;
        }

        // Permission check
        $user = Auth::user();
        $isHRAdmin = Auth::hasRole(['super_admin', 'company_admin', 'hr_manager']);
        if (!$isHRAdmin) {
            $empId = (int)($user['employee_id'] ?? 0);
            if ($proposal['manager_id'] != $empId) {
                // Verify if proposal employee reports to this manager
                $empModel = new Employee();
                $targetEmp = $empModel->find($proposal['employee_id']);
                if (!$targetEmp || $targetEmp['manager_id'] != $empId) {
                    header('Content-Type: application/json');
                    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
                    exit;
                }
            }
        }

        $currentSalary = (float)$proposal['current_salary'];
        $increasePercent = (float)($input['proposed_increase_percent'] ?? 0);
        $increaseAmount  = (float)($input['proposed_increase_amount'] ?? 0);
        $proposedSalary  = (float)($input['proposed_salary'] ?? 0);

        // Calculate missing values if one is supplied
        if ($increasePercent > 0 && $increaseAmount <= 0) {
            $increaseAmount = round(($currentSalary * $increasePercent) / 100, 2);
            $proposedSalary = $currentSalary + $increaseAmount;
        } elseif ($proposedSalary > 0 && $increaseAmount <= 0) {
            $increaseAmount = max(0, $proposedSalary - $currentSalary);
            $increasePercent = $currentSalary > 0 ? round(($increaseAmount / $currentSalary) * 100, 2) : 0;
        } elseif ($increaseAmount > 0 && $proposedSalary <= 0) {
            $proposedSalary = $currentSalary + $increaseAmount;
            $increasePercent = $currentSalary > 0 ? round(($increaseAmount / $currentSalary) * 100, 2) : 0;
        }

        $data = [
            'proposed_increase_percent' => $increasePercent,
            'proposed_increase_amount'  => $increaseAmount,
            'proposed_salary'           => $proposedSalary,
            'manager_note'              => trim($input['manager_note'] ?? $proposal['manager_note']),
        ];

        // If approved by admin directly
        if ($isHRAdmin && isset($input['approved_salary'])) {
            $appSal = (float)$input['approved_salary'];
            $appInc = max(0, $appSal - $currentSalary);
            $appPct = $currentSalary > 0 ? round(($appInc / $currentSalary) * 100, 2) : 0;
            $data['approved_salary'] = $appSal;
            $data['approved_increase_amount'] = $appInc;
            $data['approved_increase_percent'] = $appPct;
            $data['status'] = 'final_approved';
        }

        $this->proposalModel->update($proposalId, $data);

        header('Content-Type: application/json');
        echo json_encode([
            'success'          => true,
            'message'          => __('compensation.proposal_saved_success'),
            'current_salary'   => $currentSalary,
            'increase_percent' => $increasePercent,
            'increase_amount'  => $increaseAmount,
            'proposed_salary'  => $proposedSalary,
        ]);
        exit;
    }

    /**
     * Bulk submit proposals from draft to submitted
     */
    public function bulkSubmit(string $cycleId): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager', 'department_manager']);
        csrf_check();

        $cId = (int)$cycleId;
        $user = Auth::user();
        $isHRAdmin = Auth::hasRole(['super_admin', 'company_admin', 'hr_manager']);

        $db = Database::getInstance();
        if ($isHRAdmin) {
            $stmt = $db->prepare("UPDATE compensation_proposals SET status = 'submitted' WHERE cycle_id = ? AND company_id = ? AND status = 'draft'");
            $stmt->execute([$cId, Auth::companyId()]);
        } else {
            $mgrEmpId = (int)($user['employee_id'] ?? 0);
            $stmt = $db->prepare("UPDATE compensation_proposals SET status = 'submitted' WHERE cycle_id = ? AND company_id = ? AND status = 'draft' AND manager_id = ?");
            $stmt->execute([$cId, Auth::companyId(), $mgrEmpId]);
        }

        flash('success', __('compensation.proposals_submitted_success'));
        $this->redirect('compensation/' . $cId);
    }

    /**
     * Approve or reject individual proposal
     */
    public function updateProposalStatus(string $cycleId, string $proposalId): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);
        csrf_check();

        $pId = (int)$proposalId;
        $cId = (int)$cycleId;
        $action = trim($_POST['action'] ?? 'approve');
        $approverNote = trim($_POST['approver_note'] ?? '');

        $proposal = $this->proposalModel->find($pId);
        if (!$proposal) {
            flash('error', __('compensation.proposal_not_found'));
            $this->redirect('compensation/' . $cId);
            return;
        }

        if ($action === 'approve') {
            $approvedSalary = !empty($_POST['approved_salary']) ? (float)$_POST['approved_salary'] : (float)$proposal['proposed_salary'];
            $currentSalary = (float)$proposal['current_salary'];
            $diffAmount = max(0, $approvedSalary - $currentSalary);
            $diffPercent = $currentSalary > 0 ? round(($diffAmount / $currentSalary) * 100, 2) : 0;

            $this->proposalModel->update($pId, [
                'status'                    => 'final_approved',
                'approved_salary'           => $approvedSalary,
                'approved_increase_amount'  => $diffAmount,
                'approved_increase_percent' => $diffPercent,
                'approver_note'             => $approverNote,
            ]);
            flash('success', __('compensation.proposal_approved_success'));
        } elseif ($action === 'request_revision') {
            $this->proposalModel->update($pId, [
                'status'        => 'revision_requested',
                'revision_note' => $approverNote,
            ]);
            flash('warning', __('compensation.proposal_revision_requested_success'));
        } elseif ($action === 'reject') {
            $this->proposalModel->update($pId, [
                'status'        => 'rejected',
                'approver_note' => $approverNote,
            ]);
            flash('warning', __('compensation.proposal_rejected_success'));
        }

        $this->redirect('compensation/' . $cId);
    }

    /**
     * Manager resubmits revised proposal
     */
    public function reSubmitProposal(string $cycleId, string $proposalId): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager', 'department_manager']);
        csrf_check();

        $pId = (int)$proposalId;
        $cId = (int)$cycleId;
        $proposal = $this->proposalModel->find($pId);
        if (!$proposal) {
            flash('error', __('compensation.proposal_not_found'));
            $this->redirect('compensation/' . $cId);
            return;
        }

        $this->proposalModel->update($pId, [
            'status' => 'submitted',
        ]);
        flash('success', __('compensation.proposal_resubmitted_success'));
        $this->redirect('compensation/' . $cId);
    }

    /**
     * Batch approve all submitted proposals in this cycle
     */
    public function bulkApprove(string $cycleId): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);
        csrf_check();

        $cId = (int)$cycleId;
        $db = Database::getInstance();

        // Update all proposals that are submitted to final_approved and set approved_salary = proposed_salary
        $sql = "UPDATE compensation_proposals 
                SET status = 'final_approved',
                    approved_salary = proposed_salary,
                    approved_increase_amount = proposed_increase_amount,
                    approved_increase_percent = proposed_increase_percent
                WHERE cycle_id = ? AND company_id = ? AND status IN ('draft', 'submitted', 'manager_approved', 'hr_approved')";
        $stmt = $db->prepare($sql);
        $stmt->execute([$cId, Auth::companyId()]);

        // Update cycle status to approved
        $this->cycleModel->update($cId, ['status' => 'approved']);

        flash('success', __('compensation.bulk_approved_success'));
        $this->redirect('compensation/' . $cId);
    }

    /**
     * Apply approved proposals directly to Employee Profiles and Salary History
     */
    public function apply(string $cycleId): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);
        csrf_check();

        $cId = (int)$cycleId;
        $cycle = $this->cycleModel->find($cId);
        if (!$cycle) {
            flash('error', __('compensation.cycle_not_found'));
            $this->redirect('compensation');
            return;
        }

        $proposals = $this->proposalModel->query(
            "SELECT * FROM compensation_proposals WHERE cycle_id = ? AND company_id = ? AND status = 'final_approved'",
            [$cId, Auth::companyId()]
        );

        if (empty($proposals)) {
            flash('warning', __('compensation.no_approved_proposals_to_apply'));
            $this->redirect('compensation/' . $cId);
            return;
        }

        $empModel = new Employee();
        $salHistModel = new SalaryHistory();
        $appliedCount = 0;

        foreach ($proposals as $p) {
            $newSalary = (float)($p['approved_salary'] ?: $p['proposed_salary']);
            $oldSalary = (float)$p['current_salary'];

            if ($newSalary > 0 && $newSalary != $oldSalary) {
                // 1. Update Employee base salary
                $empModel->update((int)$p['employee_id'], [
                    'base_salary' => $newSalary,
                ]);

                // 2. Insert into Salary History
                $changeType = ($cycle['cycle_type'] === 'promotion') ? 'promotion' : 'increase';
                $salHistModel->create([
                    'company_id'     => Auth::companyId(),
                    'employee_id'    => (int)$p['employee_id'],
                    'old_salary'     => $oldSalary,
                    'new_salary'     => $newSalary,
                    'change_type'    => $changeType,
                    'effective_date' => $cycle['effective_date'],
                    'notes'          => __('compensation.salary_history_note') . ': ' . $cycle['name'],
                ]);

                $appliedCount++;
            }
        }

        // Update cycle status to applied
        $this->cycleModel->update($cId, ['status' => 'applied']);

        flash('success', str_replace(':count', (string)$appliedCount, __('compensation.apply_to_payroll_success')));
        $this->redirect('compensation/' . $cId);
    }

    /**
     * Individual printable salary revision letter
     */
    public function letter(string $cycleId, string $proposalId): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager', 'department_manager']);

        $cId = (int)$cycleId;
        $pId = (int)$proposalId;
        $cycle = $this->cycleModel->find($cId);
        if (!$cycle) {
            $this->redirect('compensation');
            return;
        }

        $proposals = $this->proposalModel->getByCycle($cId);
        $targetProposal = null;
        foreach ($proposals as $p) {
            if ((int)$p['id'] === $pId) {
                $targetProposal = $p;
                break;
            }
        }

        if (!$targetProposal) {
            flash('error', __('compensation.proposal_not_found'));
            $this->redirect('compensation/' . $cId);
            return;
        }

        $company = Auth::company() ?: ['name' => 'HR Management System'];

        $this->view('compensation.letter', [
            'pageTitle' => __('compensation.letter_title') . ' - ' . ($targetProposal['first_name'] . ' ' . $targetProposal['last_name']),
            'cycle'     => $cycle,
            'proposals' => [$targetProposal],
            'company'   => $company,
            'isBatch'   => false,
        ]);
    }

    /**
     * Batch printable salary revision letters for all approved proposals in cycle
     */
    public function letters(string $cycleId): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);

        $cId = (int)$cycleId;
        $cycle = $this->cycleModel->find($cId);
        if (!$cycle) {
            $this->redirect('compensation');
            return;
        }

        $allProposals = $this->proposalModel->getByCycle($cId);
        $approvedProposals = array_filter($allProposals, function($p) {
            return in_array($p['status'], ['final_approved', 'approved'], true) || (float)$p['approved_salary'] > 0;
        });

        if (empty($approvedProposals)) {
            $approvedProposals = $allProposals;
        }

        $company = Auth::company() ?: ['name' => 'HR Management System'];

        $this->view('compensation.letter', [
            'pageTitle' => __('compensation.btn_batch_letters') . ' - ' . $cycle['name'],
            'cycle'     => $cycle,
            'proposals' => array_values($approvedProposals),
            'company'   => $company,
            'isBatch'   => true,
        ]);
    }

    /**
     * Export cycle proposals to CSV
     */
    public function export(string $cycleId): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager', 'department_manager']);

        $cId = (int)$cycleId;
        $cycle = $this->cycleModel->find($cId);
        if (!$cycle) {
            $this->redirect('compensation');
            return;
        }

        $proposals = $this->proposalModel->getByCycle($cId);

        $filename = 'Compensation_' . preg_replace('/[^a-zA-Z0-9_-]/', '_', $cycle['name']) . '_' . date('Ymd_His') . '.csv';

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        $out = fopen('php://output', 'w');
        // UTF-8 BOM
        fputs($out, "\xEF\xBB\xBF");

        fputcsv($out, [
            __('compensation.col_employee_code'),
            __('compensation.col_employee_name'),
            __('compensation.col_department'),
            __('compensation.col_position'),
            __('compensation.col_current_salary'),
            __('compensation.col_perf_score'),
            __('compensation.col_compa_ratio'),
            __('compensation.col_proposed_pct'),
            __('compensation.col_proposed_amount'),
            __('compensation.col_proposed_salary'),
            __('compensation.col_approved_salary'),
            __('compensation.col_status'),
            __('compensation.col_manager_note'),
            __('compensation.revision_note_label'),
            __('compensation.form_approver_note'),
        ]);

        foreach ($proposals as $p) {
            $name = trim($p['first_name'] . ' ' . $p['last_name']);
            fputcsv($out, sanitize_csv_row([$p['employee_code'] ?? '',
                $name,
                $p['department_name'] ?? '',
                $p['position_title'] ?? '',
                number_format((float)$p['current_salary'], 2, ',', ''),
                $p['performance_score'] !== null ? number_format((float)$p['performance_score'], 1) : '-',
                $p['compa_ratio'] !== null ? '%' . number_format((float)$p['compa_ratio'], 1, ',', '') : '-',
                '%' . number_format((float)$p['proposed_increase_percent'], 2, ',', ''),
                number_format((float)$p['proposed_increase_amount'], 2, ',', ''),
                number_format((float)$p['proposed_salary'], 2, ',', ''),
                $p['approved_salary'] !== null ? number_format((float)$p['approved_salary'], 2, ',', '') : '-',
                $p['status'],
                $p['manager_note'] ?? '',
                $p['revision_note'] ?? '',
                $p['approver_note'] ?? '',
            ]));
        }

        fclose($out);
        exit;
    }

    /**
     * Delete cycle
     */
    public function delete(string $id): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);
        csrf_check();

        $cId = (int)$id;
        $db = Database::getInstance();
        $db->prepare("DELETE FROM compensation_proposals WHERE cycle_id = ? AND company_id = ?")->execute([$cId, Auth::companyId()]);
        $db->prepare("DELETE FROM compensation_department_budgets WHERE cycle_id = ? AND company_id = ?")->execute([$cId, Auth::companyId()]);
        $this->cycleModel->delete($cId);

        flash('success', __('compensation.cycle_deleted_success'));
        $this->redirect('compensation');
    }
}
