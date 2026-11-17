<?php
/**
 * Custom Report Model
 * Dynamic Ad-hoc Report Builder for HR Management System
 */
class CustomReport extends Model
{
    protected string $table = 'custom_reports';

    /**
     * Define all available reportable fields grouped by domain
     */
    public static function getFieldDefinitions(): array
    {
        return [
            'personal' => [
                'title'  => 'reports.group_personal',
                'fields' => [
                    'employee_code'            => ['label' => 'reports.field_employee_code', 'sql' => 'e.employee_code', 'type' => 'text'],
                    'first_name'               => ['label' => 'reports.field_first_name', 'sql' => 'e.first_name', 'type' => 'text'],
                    'last_name'                => ['label' => 'reports.field_last_name', 'sql' => 'e.last_name', 'type' => 'text'],
                    'full_name'                => ['label' => 'reports.field_full_name', 'sql' => "CONCAT(e.first_name, ' ', e.last_name)", 'type' => 'text'],
                    'email'                    => ['label' => 'reports.field_email', 'sql' => 'e.email', 'type' => 'text'],
                    'phone'                    => ['label' => 'reports.field_phone', 'sql' => 'e.phone', 'type' => 'text'],
                    'national_id'              => ['label' => 'reports.field_national_id', 'sql' => 'e.national_id', 'type' => 'text'],
                    'gender'                   => ['label' => 'reports.field_gender', 'sql' => 'e.gender', 'type' => 'badge'],
                    'date_of_birth'            => ['label' => 'reports.field_date_of_birth', 'sql' => 'e.date_of_birth', 'type' => 'date'],
                    'age'                      => ['label' => 'reports.field_age', 'sql' => 'TIMESTAMPDIFF(YEAR, e.date_of_birth, CURDATE())', 'type' => 'number'],
                    'blood_type'               => ['label' => 'reports.field_blood_type', 'sql' => 'e.blood_type', 'type' => 'text'],
                    'city'                     => ['label' => 'reports.field_city', 'sql' => 'e.city', 'type' => 'text'],
                    'address'                  => ['label' => 'reports.field_address', 'sql' => 'e.address', 'type' => 'text'],
                    'emergency_contact_name'   => ['label' => 'reports.field_emergency_name', 'sql' => 'e.emergency_contact_name', 'type' => 'text'],
                    'emergency_contact_phone'  => ['label' => 'reports.field_emergency_phone', 'sql' => 'e.emergency_contact_phone', 'type' => 'text'],
                    'status'                   => ['label' => 'reports.field_status', 'sql' => 'e.status', 'type' => 'badge'],
                ]
            ],
            'job' => [
                'title'  => 'reports.group_job',
                'fields' => [
                    'department_name'          => ['label' => 'reports.field_department', 'sql' => 'd.name', 'type' => 'text'],
                    'position_title'           => ['label' => 'reports.field_position', 'sql' => 'pos.title', 'type' => 'text'],
                    'branch'                   => ['label' => 'reports.field_branch', 'sql' => 'e.branch', 'type' => 'text'],
                    'manager_name'             => ['label' => 'reports.field_manager', 'sql' => "CONCAT(m.first_name, ' ', m.last_name)", 'type' => 'text'],
                    'employment_type'          => ['label' => 'reports.field_employment_type', 'sql' => 'e.employment_type', 'type' => 'badge'],
                    'hire_date'                => ['label' => 'reports.field_hire_date', 'sql' => 'e.hire_date', 'type' => 'date'],
                    'tenure_years'             => ['label' => 'reports.field_tenure_years', 'sql' => 'ROUND(DATEDIFF(COALESCE(e.termination_date, CURDATE()), e.hire_date) / 365.25, 1)', 'type' => 'number'],
                    'termination_date'         => ['label' => 'reports.field_termination_date', 'sql' => 'e.termination_date', 'type' => 'date'],
                ]
            ],
            'compensation' => [
                'title'  => 'reports.group_compensation',
                'fields' => [
                    'base_salary'              => ['label' => 'reports.field_base_salary', 'sql' => 'e.base_salary', 'type' => 'currency'],
                    'currency'                 => ['label' => 'reports.field_currency', 'sql' => 'e.currency', 'type' => 'text'],
                    'bank_name'                => ['label' => 'reports.field_bank_name', 'sql' => 'e.bank_name', 'type' => 'text'],
                    'iban'                     => ['label' => 'reports.field_iban', 'sql' => 'e.iban', 'type' => 'text'],
                ]
            ],
            'leaves_attendance' => [
                'title'  => 'reports.group_leaves_attendance',
                'fields' => [
                    'used_leave_days'          => ['label' => 'reports.field_used_leave_days', 'sql' => "(SELECT COALESCE(SUM(lr.days_count), 0) FROM leave_requests lr WHERE lr.employee_id = e.id AND lr.status = 'approved')", 'type' => 'number'],
                    'monthly_attendance_days'  => ['label' => 'reports.field_monthly_attendance_days', 'sql' => "(SELECT COUNT(*) FROM attendance_logs al WHERE al.employee_id = e.id AND al.status IN ('present', 'late') AND MONTH(al.date) = MONTH(CURDATE()) AND YEAR(al.date) = YEAR(CURDATE()))", 'type' => 'number'],
                    'monthly_late_count'       => ['label' => 'reports.field_monthly_late_count', 'sql' => "(SELECT COUNT(*) FROM attendance_logs al WHERE al.employee_id = e.id AND al.status = 'late' AND MONTH(al.date) = MONTH(CURDATE()) AND YEAR(al.date) = YEAR(CURDATE()))", 'type' => 'number'],
                ]
            ],
            'performance' => [
                'title'  => 'reports.group_performance',
                'fields' => [
                    'latest_perf_score'        => ['label' => 'reports.field_latest_perf_score', 'sql' => "(SELECT pr.score FROM performance_reviews pr WHERE pr.employee_id = e.id ORDER BY pr.created_at DESC LIMIT 1)", 'type' => 'number'],
                    'latest_perf_rating'       => ['label' => 'reports.field_latest_perf_rating', 'sql' => "(SELECT pr.overall_rating FROM performance_reviews pr WHERE pr.employee_id = e.id ORDER BY pr.created_at DESC LIMIT 1)", 'type' => 'badge'],
                ]
            ]
        ];
    }

    /**
     * Flattened map of all field keys to their definitions
     */
    public static function getAllFieldsMap(): array
    {
        $all = [];
        foreach (self::getFieldDefinitions() as $group) {
            foreach ($group['fields'] as $key => $def) {
                $all[$key] = $def;
            }
        }
        return $all;
    }

    /**
     * Run dynamic report query safely using whitelisted field definitions
     */
    public function executeReport(array $selectedFields, array $filters = [], string $sortField = 'first_name', string $sortDir = 'ASC', int $limit = 0, ?int $companyId = null): array
    {
        $cId = $companyId ?: ($this->companyId() ?: 1);
        $allFields = self::getAllFieldsMap();

        // Always ensure at least employee ID and full name are present
        if (empty($selectedFields)) {
            $selectedFields = ['employee_code', 'full_name', 'department_name', 'position_title', 'base_salary', 'status'];
        }

        $selectParts = ['e.id AS employee_id'];
        foreach ($selectedFields as $fKey) {
            if (isset($allFields[$fKey])) {
                $selectParts[] = $allFields[$fKey]['sql'] . ' AS `' . preg_replace('/[^a-zA-Z0-9_]/', '', $fKey) . '`';
            }
        }

        $sql = "SELECT " . implode(', ', $selectParts) . "
                FROM employees e
                LEFT JOIN departments d ON d.id = e.department_id
                LEFT JOIN positions pos ON pos.id = e.position_id
                LEFT JOIN employees m ON m.id = e.manager_id
                WHERE e.company_id = ?";

        $bindings = [$cId];

        // Apply filters
        if (!empty($filters['department_id'])) {
            $sql .= " AND e.department_id = ?";
            $bindings[] = (int)$filters['department_id'];
        }
        if (!empty($filters['status'])) {
            $sql .= " AND e.status = ?";
            $bindings[] = trim($filters['status']);
        }
        if (!empty($filters['employment_type'])) {
            $sql .= " AND e.employment_type = ?";
            $bindings[] = trim($filters['employment_type']);
        }
        if (!empty($filters['gender'])) {
            $sql .= " AND e.gender = ?";
            $bindings[] = trim($filters['gender']);
        }
        if (!empty($filters['search'])) {
            $s = '%' . trim($filters['search']) . '%';
            $sql .= " AND (e.first_name LIKE ? OR e.last_name LIKE ? OR e.employee_code LIKE ? OR e.email LIKE ?)";
            $bindings[] = $s;
            $bindings[] = $s;
            $bindings[] = $s;
            $bindings[] = $s;
        }

        // Sorting
        $allowedSort = array_keys($allFields);
        $sortCol = in_array($sortField, $allowedSort, true) ? $allFields[$sortField]['sql'] : 'e.first_name';
        $sortDirection = strtoupper($sortDir) === 'DESC' ? 'DESC' : 'ASC';

        $sql .= " ORDER BY {$sortCol} {$sortDirection}";

        if ($limit > 0) {
            $sql .= " LIMIT " . (int)$limit;
        }

        return $this->query($sql, $bindings);
    }
}
