<?php
/**
 * Organization Controller
 * Visual hierarchy and organizational structure
 * Developed for HR Management System
 */
require_once ROOT . '/app/models/Employee.php';
require_once ROOT . '/app/models/Department.php';
require_once ROOT . '/app/models/Company.php';

class OrganizationController extends Controller
{
    public function index(): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager', 'department_manager']);

        $company = Auth::company() ?? [
            'id'    => 1,
            'name'  => APP_NAME,
            'email' => 'company@example.com',
            'logo'  => null,
        ];

        $deptModel = new Department();
        $departments = $deptModel->all([], 'name ASC');

        $empModel = new Employee();
        $companyId = Auth::companyId() ?: 1;

        $sql = "SELECT e.id, e.first_name, e.last_name, e.email, e.photo, e.status, 
                       e.phone, e.employee_code, e.hire_date,
                       e.manager_id, e.department_id, e.position_id,
                       d.name AS department_name,
                       p.title AS position_title,
                       u.avatar AS user_avatar,
                       u.role AS user_role
                FROM employees e
                LEFT JOIN departments d ON d.id = e.department_id
                LEFT JOIN positions p ON p.id = e.position_id
                LEFT JOIN users u ON (u.employee_id = e.id OR u.id = e.user_id)
                WHERE e.company_id = ?
                ORDER BY e.first_name ASC, e.last_name ASC";
        $employees = $empModel->query($sql, [$companyId]);

        // Build hierarchy tree
        // 1. Index all employees by id
        $byId = [];
        foreach ($employees as $emp) {
            $emp['children'] = [];
            $emp['direct_reports_count'] = 0;
            $byId[$emp['id']] = $emp;
        }

        // 2. Count reports and link children
        $rootEmployees = [];
        foreach ($byId as $id => $emp) {
            $mgrId = $emp['manager_id'];
            if (!empty($mgrId) && isset($byId[$mgrId]) && $mgrId != $id) {
                $byId[$mgrId]['children'][] = &$byId[$id];
                $byId[$mgrId]['direct_reports_count']++;
            } else {
                $rootEmployees[] = &$byId[$id];
            }
        }

        // Active / inactive counters
        $activeCount = 0;
        $inactiveCount = 0;
        foreach ($employees as $e) {
            if (($e['status'] ?? 'active') === 'active') {
                $activeCount++;
            } else {
                $inactiveCount++;
            }
        }

        $this->view('organization.index', [
            'pageTitle'     => __('general.organization_chart'),
            'company'       => $company,
            'departments'   => $departments,
            'employees'     => $employees,
            'rootEmployees' => $rootEmployees,
            'membersCount'  => count($employees),
            'activeCount'   => $activeCount,
            'inactiveCount' => $inactiveCount,
        ]);
    }
}
