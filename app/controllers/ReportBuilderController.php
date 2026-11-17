<?php
/**
 * Report Builder Controller
 * Custom Ad-hoc Report Generator & Saved Report Templates
 * Developed for HR Management System
 */
require_once ROOT . '/app/models/CustomReport.php';
require_once ROOT . '/app/models/Department.php';
require_once ROOT . '/app/models/Employee.php';

class ReportBuilderController extends Controller
{
    private CustomReport $reportModel;
    private Department $deptModel;

    public function __construct()
    {
        $this->reportModel = new CustomReport();
        $this->deptModel = new Department();
    }

    /**
     * Main Report Builder Studio Workspace
     */
    public function index(): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager', 'department_manager']);

        $companyId = Auth::companyId() ?: 1;
        $savedReports = $this->reportModel->all(['company_id' => $companyId], 'name ASC');
        $departments = $this->deptModel->all(['company_id' => $companyId], 'name ASC');
        $fieldGroups = CustomReport::getFieldDefinitions();

        // Default initial selected fields
        $defaultFields = [
            'employee_code',
            'full_name',
            'department_name',
            'position_title',
            'base_salary',
            'hire_date',
            'status'
        ];

        // Initial preview query
        $initialRows = $this->reportModel->executeReport($defaultFields, [], 'first_name', 'ASC', 25, $companyId);

        $this->view('reports.builder', [
            'pageTitle'     => __('reports.custom_builder_title'),
            'fieldGroups'   => $fieldGroups,
            'allFieldsMap'  => CustomReport::getAllFieldsMap(),
            'defaultFields' => $defaultFields,
            'departments'   => $departments,
            'savedReports'  => $savedReports,
            'initialRows'   => $initialRows,
        ]);
    }

    /**
     * AJAX endpoint to live preview report results based on field selections and filters
     */
    public function preview(): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager', 'department_manager']);

        $input = json_decode(file_get_contents('php://input'), true) ?: $_POST;

        $selectedFields = (array)($input['selected_fields'] ?? []);
        $filters        = (array)($input['filters'] ?? []);
        $sortField      = trim((string)($input['sort_field'] ?? 'first_name'));
        $sortDir        = trim((string)($input['sort_dir'] ?? 'ASC'));
        $limit          = (int)($input['limit'] ?? 50);

        $companyId = Auth::companyId() ?: 1;
        $rows = $this->reportModel->executeReport($selectedFields, $filters, $sortField, $sortDir, $limit, $companyId);
        $totalCount = count($this->reportModel->executeReport($selectedFields, $filters, $sortField, $sortDir, 0, $companyId));

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success'     => true,
            'rows'        => $rows,
            'count'       => count($rows),
            'total_count' => $totalCount,
        ]);
        exit;
    }

    /**
     * Save current report setup as a reusable custom template
     */
    public function store(): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);
        csrf_check();

        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $selectedFields = !empty($_POST['selected_fields']) ? (is_array($_POST['selected_fields']) ? $_POST['selected_fields'] : json_decode($_POST['selected_fields'], true)) : [];
        $filters = !empty($_POST['filters']) ? (is_array($_POST['filters']) ? $_POST['filters'] : json_decode($_POST['filters'], true)) : [];
        $sortField = trim($_POST['sort_field'] ?? 'first_name');
        $sortDir = trim($_POST['sort_dir'] ?? 'ASC');

        if (empty($name)) {
            flash('error', __('reports.validation_name_required'));
            $this->redirect('reports/builder');
            return;
        }

        if (empty($selectedFields)) {
            flash('error', __('reports.validation_fields_required'));
            $this->redirect('reports/builder');
            return;
        }

        $id = $this->reportModel->create([
            'company_id'      => Auth::companyId() ?: 1,
            'name'            => $name,
            'description'     => $description,
            'selected_fields' => json_encode($selectedFields, JSON_UNESCAPED_UNICODE),
            'filters'         => json_encode($filters, JSON_UNESCAPED_UNICODE),
            'sort_field'      => $sortField,
            'sort_direction'  => $sortDir,
            'created_by'      => Auth::id(),
        ]);

        if ($id) {
            flash('success', __('reports.template_saved_success'));
        } else {
            flash('error', __('reports.template_save_failed'));
        }

        $this->redirect('reports/builder');
    }

    /**
     * Delete a saved custom report template
     */
    public function delete(string $id): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);
        csrf_check();

        $reportId = (int)$id;
        $companyId = Auth::companyId() ?: 1;

        $db = Database::getInstance();
        $stmt = $db->prepare("DELETE FROM custom_reports WHERE id = ? AND company_id = ?");
        $stmt->execute([$reportId, $companyId]);

        flash('success', __('reports.template_deleted_success'));
        $this->redirect('reports/builder');
    }

    /**
     * Export custom report as UTF-8 BOM CSV
     */
    public function export(): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager', 'department_manager']);

        $companyId = Auth::companyId() ?: 1;
        $templateId = (int)($this->query('id') ?? 0);

        $selectedFields = [];
        $filters = [];
        $sortField = 'first_name';
        $sortDir = 'ASC';
        $reportTitle = 'Custom_Report';

        if ($templateId > 0) {
            $template = $this->reportModel->find($templateId);
            if ($template && (int)$template['company_id'] === $companyId) {
                $selectedFields = json_decode((string)$template['selected_fields'], true) ?: [];
                $filters = json_decode((string)($template['filters'] ?? '{}'), true) ?: [];
                $sortField = $template['sort_field'] ?: 'first_name';
                $sortDir = $template['sort_direction'] ?: 'ASC';
                $reportTitle = preg_replace('/[^a-zA-Z0-9_-]/', '_', $template['name']);
            }
        } else {
            // Direct export with GET/POST params
            if (!empty($_POST['selected_fields'])) {
                $selectedFields = is_array($_POST['selected_fields']) ? $_POST['selected_fields'] : json_decode($_POST['selected_fields'], true);
            } elseif (!empty($_GET['fields'])) {
                $selectedFields = explode(',', (string)$_GET['fields']);
            }

            if (!empty($_POST['filters'])) {
                $filters = is_array($_POST['filters']) ? $_POST['filters'] : json_decode($_POST['filters'], true);
            }
            $sortField = $_POST['sort_field'] ?? $_GET['sort_field'] ?? 'first_name';
            $sortDir = $_POST['sort_dir'] ?? $_GET['sort_dir'] ?? 'ASC';
            if (!empty($_POST['report_title'])) {
                $reportTitle = preg_replace('/[^a-zA-Z0-9_-]/', '_', trim((string)$_POST['report_title']));
            }
        }

        if (empty($selectedFields)) {
            $selectedFields = ['employee_code', 'full_name', 'department_name', 'position_title', 'base_salary', 'hire_date', 'status'];
        }

        $allFieldsMap = CustomReport::getAllFieldsMap();
        $rows = $this->reportModel->executeReport($selectedFields, $filters, $sortField, $sortDir, 0, $companyId);

        $filename = $reportTitle . '_' . date('Ymd_His') . '.csv';

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        $out = fopen('php://output', 'w');
        // UTF-8 BOM for Excel
        fputs($out, "\xEF\xBB\xBF");

        // Header row with localized labels
        $headers = [];
        foreach ($selectedFields as $fKey) {
            $headers[] = isset($allFieldsMap[$fKey]) ? __($allFieldsMap[$fKey]['label']) : $fKey;
        }
        fputcsv($out, $headers);

        // Data rows
        foreach ($rows as $r) {
            $rowValues = [];
            foreach ($selectedFields as $fKey) {
                $val = $r[$fKey] ?? '';
                if (isset($allFieldsMap[$fKey]) && $allFieldsMap[$fKey]['type'] === 'currency') {
                    $rowValues[] = number_format((float)$val, 2, ',', '');
                } else {
                    $rowValues[] = (string)$val;
                }
            }
            fputcsv($out, sanitize_csv_row($rowValues));
        }

        fclose($out);
        exit;
    }
}
