<?php
/**
 * Department Controller
 * Developed by Islam Turfent islamturfent@gmail.com or helybar@yahoo.com
 */
require_once ROOT . '/app/models/Department.php';
require_once ROOT . '/app/models/Employee.php';

class DepartmentController extends Controller
{
    public function index(): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager', 'department_manager']);

        $deptModel = new Department();
        $empModel  = new Employee();

        $departments = $deptModel->getAllWithManager();
        $employees   = $empModel->all(['status' => 'active'], 'first_name ASC');

        $this->view('departments.index', [
            'pageTitle'   => __('general.departments'),
            'departments' => $departments,
            'employees'   => $employees,
        ]);
    }

    public function store(): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);

        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $name = trim($_POST['name'] ?? '');
        if ($name === '') {
            $this->flash('error', __('departments.name') . ' ' . __('general.required'));
            redirect('departments');
        }

        $deptModel = new Department();
        $deptModel->create([
            'name'       => $name,
            'manager_id' => !empty($_POST['manager_id']) ? (int) $_POST['manager_id'] : null,
        ]);

        $this->flash('success', __('departments.department_created'));
        redirect('departments');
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
            $this->flash('error', __('departments.name') . ' ' . __('general.required'));
            redirect('departments');
        }

        $deptModel = new Department();
        $deptModel->update((int) $id, [
            'name'       => $name,
            'manager_id' => !empty($_POST['manager_id']) ? (int) $_POST['manager_id'] : null,
        ]);

        $this->flash('success', __('departments.department_updated'));
        redirect('departments');
    }

    public function destroy(string $id): void
    {
        Auth::requireRole(['super_admin', 'company_admin']);

        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $empModel = new Employee();
        $count = $empModel->count(['department_id' => (int) $id]);
        if ($count > 0) {
            $this->flash('error', __('departments.cannot_delete'));
            redirect('departments');
        }

        $deptModel = new Department();
        $deptModel->delete((int) $id);

        $this->flash('success', __('departments.department_deleted'));
        redirect('departments');
    }
}
