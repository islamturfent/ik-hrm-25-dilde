<?php
/**
 * Employee Controller
 * Developed by Islam Turfent islamturfent@gmail.com or helybar@yahoo.com
 */
require_once ROOT . '/app/models/Employee.php';
require_once ROOT . '/app/models/Department.php';
require_once ROOT . '/app/models/Position.php';
require_once ROOT . '/app/models/User.php';
require_once ROOT . '/app/models/LeaveRequest.php';
require_once ROOT . '/app/models/AttendanceLog.php';

class EmployeeController extends Controller
{
    public function index(): void
    {
        $employeeModel   = new Employee();
        $departmentModel = new Department();
        $positionModel   = new Position();

        $search       = trim($this->query('q', ''));
        $departmentId = (int) $this->query('department_id', 0);
        $status       = trim($this->query('status', ''));
        $branch       = trim($this->query('branch', ''));
        $positionId   = (int) $this->query('position_id', 0);

        $employees    = $employeeModel->search($search, $departmentId, $status, $branch, $positionId);
        $departments  = $departmentModel->all([], 'name ASC');
        $positions    = $positionModel->all([], 'title ASC');
        $branches     = $employeeModel->getDistinctBranches();
        $statusCounts = $employeeModel->getStatusCounts();

        $this->view('employees.index', [
            'pageTitle'    => __('employees.title'),
            'employees'    => $employees,
            'departments'  => $departments,
            'positions'    => $positions,
            'branches'     => $branches,
            'statusCounts' => $statusCounts,
            'search'       => $search,
            'departmentId' => $departmentId,
            'status'       => $status,
            'branch'       => $branch,
            'positionId'   => $positionId,
        ]);
    }

    public function create(): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);

        $departmentModel = new Department();
        $positionModel   = new Position();
        $employeeModel   = new Employee();

        $departments = $departmentModel->all([], 'name ASC');
        $positions   = $positionModel->all([], 'title ASC');
        $managers    = $employeeModel->all(['status' => 'active'], 'first_name ASC');

        $this->view('employees.create', [
            'pageTitle'   => __('employees.add_employee'),
            'departments' => $departments,
            'positions'   => $positions,
            'managers'    => $managers,
        ]);
    }

    public function store(): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);

        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $validator = new Validator();
        $valid = $validator->validate($_POST, [
            'first_name' => 'required|min:2',
            'last_name'  => 'required|min:2',
            'email'      => 'required|email',
        ]);

        if (!$valid) {
            $validator->flashErrors();
            redirect('employees/create');
        }

        $employeeModel = new Employee();
        $userModel     = new User();

        $photoFilename = upload_avatar('photo', 'emp');
        if ($photoFilename === false) {
            $this->flash('error', __('employees.photo_invalid'));
            redirect('employees/create');
        }

        $userId = null;
        if (!empty($_POST['create_account'])) {
            $userPassword = $_POST['user_password'] ?: 'password';
            $userRole     = $_POST['user_role'] ?: 'employee';
            $userId = $userModel->create([
                'company_id'    => Auth::companyId(),
                'email'         => trim($_POST['email']),
                'password_hash' => password_hash($userPassword, PASSWORD_BCRYPT),
                'role'          => $userRole,
                'avatar'        => $photoFilename,
                'language'      => function_exists('system_default_language') ? system_default_language() : 'tr',
                'has_custom_language' => 0,
                'is_active'     => 1,
            ]);
        }

        $empId = $employeeModel->create([
            'user_id'          => $userId,
            'photo'            => $photoFilename,
            'employee_code'    => trim($_POST['employee_code'] ?? ''),
            'first_name'       => trim($_POST['first_name']),
            'last_name'        => trim($_POST['last_name']),
            'email'            => trim($_POST['email']),
            'phone'            => trim($_POST['phone'] ?? ''),
            'gender'           => $_POST['gender'] ?? 'male',
            'date_of_birth'    => $_POST['date_of_birth'] ?: null,
            'national_id'      => trim($_POST['national_id'] ?? ''),
            'department_id'    => !empty($_POST['department_id']) ? (int) $_POST['department_id'] : null,
            'position_id'      => !empty($_POST['position_id']) ? (int) $_POST['position_id'] : null,
            'manager_id'       => !empty($_POST['manager_id']) ? (int) $_POST['manager_id'] : null,
            'hire_date'        => $_POST['hire_date'] ?: date('Y-m-d'),
            'employment_type'  => $_POST['employment_type'] ?? 'full_time',
            'base_salary'      => !empty($_POST['base_salary']) ? (float) $_POST['base_salary'] : 0,
            'currency'         => $_POST['currency'] ?? 'USD',
            'address'          => trim($_POST['address'] ?? ''),
            'city'             => trim($_POST['city'] ?? ''),
            'country'          => trim($_POST['country'] ?? ''),
            'status'           => 'active',
        ]);

        if ($userId) {
            $userModel->update($userId, ['employee_id' => $empId]);
        }

        $this->flash('success', __('employees.employee_created'));
        redirect('employees/' . $empId);
    }

    public function show(string $id): void
    {
        $employeeModel   = new Employee();
        $leaveModel      = new LeaveRequest();
        $attendanceModel = new AttendanceLog();

        $employee = $employeeModel->getWithDetails((int) $id);
        if (!$employee) {
            $this->abort(404);
            return;
        }

        $leaves      = $leaveModel->getAllWithDetails(['employee_id' => (int) $id]);
        $attendances = $attendanceModel->getMonthly((int) $id, (int) date('Y'), (int) date('n'));

        $companyId = Auth::companyId() ?: 1;
        $certifications = $employeeModel->query(
            "SELECT * FROM employee_certifications WHERE employee_id = ? AND company_id = ? ORDER BY issue_date DESC, id DESC",
            [(int) $id, $companyId]
        );
        $documents = $employeeModel->query(
            "SELECT * FROM employee_documents WHERE employee_id = ? AND company_id = ? ORDER BY created_at DESC, id DESC",
            [(int) $id, $companyId]
        );

        $this->view('employees.show', [
            'pageTitle'      => $employee['first_name'] . ' ' . $employee['last_name'],
            'employee'       => $employee,
            'leaves'         => $leaves,
            'attendances'    => $attendances,
            'certifications' => $certifications,
            'documents'      => $documents,
        ]);
    }

    public function edit(string $id): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);

        $employeeModel   = new Employee();
        $departmentModel = new Department();
        $positionModel   = new Position();

        $employee = $employeeModel->find((int) $id);
        if (!$employee) {
            $this->abort(404);
            return;
        }

        $departments = $departmentModel->all([], 'name ASC');
        $positions   = $positionModel->all([], 'title ASC');
        $managers    = $employeeModel->all(['status' => 'active'], 'first_name ASC');

        $this->view('employees.edit', [
            'pageTitle'   => __('employees.edit_employee'),
            'employee'    => $employee,
            'departments' => $departments,
            'positions'   => $positions,
            'managers'    => $managers,
        ]);
    }

    public function update(string $id): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);

        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $employeeModel = new Employee();
        $employee = $employeeModel->find((int) $id);
        if (!$employee) {
            $this->abort(404);
            return;
        }

        // Optional photo: upload new / remove existing / keep as is
        $photo = upload_avatar('photo', 'emp');
        if ($photo === false) {
            $this->flash('error', __('employees.photo_invalid'));
            redirect('employees/' . $id . '/edit');
        }
        $photoChanged = false;
        if ($photo !== null) {
            delete_avatar_file($employee['photo'] ?? null);
            $photoChanged = true;
        } elseif (!empty($_POST['remove_photo'])) {
            delete_avatar_file($employee['photo'] ?? null);
            $photoChanged = true;
        }

        $data = [
            'employee_code'   => trim($_POST['employee_code'] ?? ''),
            'first_name'      => trim($_POST['first_name']),
            'last_name'       => trim($_POST['last_name']),
            'email'           => trim($_POST['email']),
            'phone'           => trim($_POST['phone'] ?? ''),
            'gender'          => $_POST['gender'] ?? 'male',
            'date_of_birth'   => $_POST['date_of_birth'] ?: null,
            'national_id'     => trim($_POST['national_id'] ?? ''),
            'department_id'   => !empty($_POST['department_id']) ? (int) $_POST['department_id'] : null,
            'position_id'     => !empty($_POST['position_id']) ? (int) $_POST['position_id'] : null,
            'manager_id'      => !empty($_POST['manager_id']) ? (int) $_POST['manager_id'] : null,
            'hire_date'       => $_POST['hire_date'] ?: null,
            'employment_type' => $_POST['employment_type'] ?? 'full_time',
            'base_salary'     => !empty($_POST['base_salary']) ? (float) $_POST['base_salary'] : 0,
            'currency'        => $_POST['currency'] ?? 'USD',
            'address'         => trim($_POST['address'] ?? ''),
            'city'            => trim($_POST['city'] ?? ''),
            'country'         => trim($_POST['country'] ?? ''),
            'status'          => $_POST['status'] ?? 'active',
        ];

        if ($photoChanged) {
            $data['photo'] = $photo; // null when removed
        }

        $employeeModel->update((int) $id, $data);

        // Keep the linked user account avatar in sync
        if ($photoChanged && !empty($employee['user_id'])) {
            $userModel = new User();
            $userModel->updateAvatar((int) $employee['user_id'], $photo);
            if ((int) $employee['user_id'] === (int) Auth::id()) {
                $_SESSION['_auth_user']['avatar'] = $photo;
            }
        }

        $this->flash('success', __('employees.employee_updated'));
        redirect('employees/' . $id);
    }

    public function destroy(string $id): void
    {
        Auth::requireRole(['super_admin', 'company_admin']);

        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $employeeModel = new Employee();
        $employeeModel->update((int) $id, ['status' => 'terminated', 'termination_date' => date('Y-m-d')]);

        $this->flash('success', __('employees.employee_deleted'));
        redirect('employees');
    }

    public function profile(): void
    {
        $user = Auth::user();
        $employeeModel = new Employee();
        $employee = null;

        if (!empty($user['employee_id'])) {
            $employee = $employeeModel->getWithDetails((int) $user['employee_id']);
        }
        if (!$employee && !empty($user['id'])) {
            $employee = $employeeModel->getByUserId((int) $user['id']);
        }
        if (!$employee && !empty($user['email'])) {
            $sql = "SELECT e.*, d.name AS department_name, p.title AS position_title, CONCAT(m.first_name, ' ', m.last_name) AS manager_name
                    FROM employees e
                    LEFT JOIN departments d ON d.id = e.department_id
                    LEFT JOIN positions p ON p.id = e.position_id
                    LEFT JOIN employees m ON m.id = e.manager_id
                    WHERE e.email = ? AND e.company_id = ?
                    LIMIT 1";
            $employee = $employeeModel->queryFirst($sql, [$user['email'], Auth::companyId() ?? 1]);
        }

        // Also fetch company info
        require_once ROOT . '/app/models/Company.php';
        $companyModel = new Company();
        $company = $companyModel->find((int) ($user['company_id'] ?? 1));

        $socialLinks = [];
        if (!empty($employee['social_links'])) {
            $decoded = json_decode($employee['social_links'], true);
            if (is_array($decoded)) {
                $socialLinks = $decoded;
            }
        }

        $enableSocialLinks = (company_setting('enable_social_links', '1') === '1');

        $this->view('employees.profile', [
            'pageTitle'          => __('general.profile'),
            'user'               => $user,
            'employee'           => $employee,
            'company'            => $company,
            'socialLinks'        => $socialLinks,
            'enableSocialLinks'  => $enableSocialLinks,
        ]);
    }

    public function updateProfile(): void
    {
        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $user = Auth::user();
        $userModel = new User();
        $employeeModel = new Employee();

        // 1. Optional avatar: upload new / remove / keep
        $avatar = upload_avatar('avatar', 'user');
        if ($avatar === false) {
            $this->flash('error', __('employees.photo_invalid'));
            redirect('profile');
        }

        $currentRow = $userModel->find((int) $user['id']);
        $oldAvatar  = $currentRow['avatar'] ?? null;
        $avatarChanged = false;

        if ($avatar !== null) {
            $avatarChanged = true;
        } elseif (!empty($_POST['remove_avatar'])) {
            $avatarChanged = true;
        }

        if ($avatarChanged) {
            delete_avatar_file($oldAvatar);
            $userModel->updateAvatar((int) $user['id'], $avatar);
            $_SESSION['_auth_user']['avatar'] = $avatar;
        }

        // 2. Language Preference
        if (!empty($_POST['language'])) {
            $reqLang = $_POST['language'];
            if ($reqLang === 'default') {
                $sysDef = function_exists('system_default_language') ? system_default_language() : APP_DEFAULT_LANG;
                $userModel->updateLanguage((int) $user['id'], $sysDef, false);
                $_SESSION['_auth_user']['language'] = $sysDef;
                $_SESSION['_auth_user']['has_custom_language'] = 0;
                Lang::setLocale($sysDef);
            } elseif (array_key_exists($reqLang, APP_LANGUAGES)) {
                $userModel->updateLanguage((int) $user['id'], $reqLang, true);
                $_SESSION['_auth_user']['language'] = $reqLang;
                $_SESSION['_auth_user']['has_custom_language'] = 1;
                Lang::setLocale($reqLang);
            }
        }

        // 3. Handle Password Change (with confirmation & min length)
        if (!empty($_POST['password'])) {
            $newPassword = $_POST['password'];
            $newConfirm  = $_POST['password_confirmation'] ?? '';

            if (strlen($newPassword) < 6) {
                $this->flash('error', __('employees.password_too_short'));
                redirect('profile');
            }

            if (!empty($newConfirm) && $newPassword !== $newConfirm) {
                $this->flash('error', __('employees.password_mismatch'));
                redirect('profile');
            }

            if (company_setting('password_require_case_num', '0') === '1') {
                if (!preg_match('/[A-Z]/', $newPassword) || !preg_match('/[0-9]/', $newPassword)) {
                    $this->flash('error', __('employees.password_requires_case_num'));
                    redirect('profile');
                    return;
                }
            }

            $userModel->updatePassword((int) $user['id'], $newPassword);
        }

        // 4. Resolve Employee ID
        $employeeId = (int) ($user['employee_id'] ?? 0);
        if (!$employeeId) {
            $empRow = $employeeModel->getByUserId((int) $user['id']);
            if (!$empRow && !empty($user['email'])) {
                $empRow = $employeeModel->firstWhere('email', $user['email']);
            }
            if ($empRow) {
                $employeeId = (int) $empRow['id'];
                $userModel->setEmployeeId((int) $user['id'], $employeeId);
                $_SESSION['_auth_user']['employee_id'] = $employeeId;
            }
        }

        $firstName = trim($_POST['first_name'] ?? '');
        $lastName  = trim($_POST['last_name'] ?? '');
        $phone     = trim($_POST['phone'] ?? '');
        $gender    = $_POST['gender'] ?? 'male';
        $bloodType = trim($_POST['blood_type'] ?? '');
        $dob       = !empty($_POST['date_of_birth']) ? $_POST['date_of_birth'] : null;
        $address   = trim($_POST['address'] ?? '');
        $city      = trim($_POST['city'] ?? '');
        $country   = trim($_POST['country'] ?? '');
        $emName    = trim($_POST['emergency_contact_name'] ?? '');
        $emPhone   = trim($_POST['emergency_contact_phone'] ?? '');
        $emRel     = trim($_POST['emergency_contact_relation'] ?? '');

        $empData = [
            'first_name'                 => $firstName,
            'last_name'                  => $lastName,
            'phone'                      => $phone,
            'gender'                     => in_array($gender, ['male', 'female', 'other'], true) ? $gender : 'male',
            'blood_type'                 => $bloodType,
            'date_of_birth'              => $dob,
            'address'                    => $address,
            'city'                       => $city,
            'country'                    => $country,
            'emergency_contact_name'     => $emName,
            'emergency_contact_phone'    => $emPhone,
            'emergency_contact_relation' => $emRel,
        ];

        if ($avatarChanged) {
            $empData['photo'] = $avatar;
        }

        $enableSocialLinks = (company_setting('enable_social_links', '1') === '1');
        if ($enableSocialLinks) {
            $social = [
                'linkedin'  => trim($_POST['social_linkedin'] ?? ''),
                'github'    => trim($_POST['social_github'] ?? ''),
                'twitter'   => trim($_POST['social_twitter'] ?? ''),
                'instagram' => trim($_POST['social_instagram'] ?? ''),
                'website'   => trim($_POST['social_website'] ?? ''),
            ];
            $empData['social_links'] = json_encode($social, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        }

        if ($employeeId > 0) {
            $employeeModel->update($employeeId, $empData);
        } elseif (!empty($firstName) || !empty($lastName)) {
            // Create linked employee record for user
            $empData['user_id']       = (int) $user['id'];
            $empData['company_id']    = (int) ($user['company_id'] ?? 1);
            $empData['email']         = $user['email'];
            $empData['employee_code'] = 'EMP-' . str_pad((string) $user['id'], 4, '0', STR_PAD_LEFT);
            $empData['status']        = 'active';
            $newId = $employeeModel->create($empData);
            if ($newId) {
                $userModel->setEmployeeId((int) $user['id'], $newId);
                $_SESSION['_auth_user']['employee_id'] = $newId;
            }
        }

        $this->flash('success', __('employees.profile_updated'));
        redirect('profile');
    }

    public function export(): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);

        $employeeModel = new Employee();
        $employees     = $employeeModel->search('', 0, '');

        $filename = 'employees_export_' . date('Y-m-d_His') . '.csv';

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $out = fopen('php://output', 'w');
        // UTF-8 BOM for Excel
        fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));

        fputcsv($out, [
            'Employee ID',
            'First Name',
            'Last Name',
            'Email',
            'Phone',
            'Branch',
            'Department',
            'Position / Designation',
            'Status',
            'Hire Date',
            'Base Salary',
            'Currency',
        ]);

        foreach ($employees as $emp) {
            $empIdCode = !empty($emp['employee_code']) ? $emp['employee_code'] : ('EMP' . str_pad((string)$emp['id'], 6, '0', STR_PAD_LEFT));
            fputcsv($out, sanitize_csv_row([$empIdCode,
                $emp['first_name'] ?? '',
                $emp['last_name'] ?? '',
                $emp['email'] ?? '',
                $emp['phone'] ?? '',
                $emp['branch'] ?? 'Main Office',
                $emp['department_name'] ?? '',
                $emp['position_title'] ?? '',
                ucfirst($emp['status'] ?? 'active'),
                $emp['hire_date'] ?? '',
                $emp['base_salary'] ?? '0',
                $emp['currency'] ?? 'USD',
            ]));
        }
        fclose($out);
        exit;
    }

    public function sampleCsv(): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);

        $filename = 'employees_sample_template.csv';

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $out = fopen('php://output', 'w');
        fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));

        fputcsv($out, [
            'First Name',
            'Last Name',
            'Email',
            'Phone',
            'Branch',
            'Department',
            'Position',
            'Hire Date',
            'Base Salary',
            'Status',
        ]);

        fputcsv($out, [
            'Ines',
            'Cline',
            'ines.cline@example.com',
            '+1 555-0192',
            'Main Office',
            'Information Technology',
            'System Administrator',
            '2026-07-27',
            '4500',
            'active',
        ]);
        fputcsv($out, [
            'Wilmer',
            'Duarte',
            'wilmer.duarte@example.com',
            '+1 555-0188',
            'Main Office',
            'Human Resources',
            'HR Manager',
            '2026-07-27',
            '5200',
            'active',
        ]);

        fclose($out);
        exit;
    }

    public function import(): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);

        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        if (empty($_FILES['csv_file']['tmp_name']) || !is_uploaded_file($_FILES['csv_file']['tmp_name'])) {
            $this->flash('error', __('employees.photo_invalid'));
            redirect('employees');
            return;
        }

        $file = $_FILES['csv_file']['tmp_name'];
        $handle = fopen($file, 'r');
        if (!$handle) {
            $this->flash('error', 'Failed to open uploaded file.');
            redirect('employees');
            return;
        }

        // Check for BOM
        $bom = fread($handle, 3);
        if ($bom !== "\xEF\xBB\xBF") {
            rewind($handle);
        }

        $header = fgetcsv($handle);
        if (!$header) {
            fclose($handle);
            $this->flash('error', 'CSV file is empty.');
            redirect('employees');
            return;
        }

        $employeeModel   = new Employee();
        $departmentModel = new Department();
        $positionModel   = new Position();
        $companyId       = Auth::companyId() ?: 1;

        $importedCount = 0;
        while (($row = fgetcsv($handle)) !== false) {
            if (empty($row) || count($row) < 3 || empty(trim($row[0])) || empty(trim($row[2]))) {
                continue;
            }

            $firstName  = trim($row[0] ?? '');
            $lastName   = trim($row[1] ?? '');
            $email      = trim($row[2] ?? '');
            $phone      = trim($row[3] ?? '');
            $branch     = trim($row[4] ?? 'Main Office') ?: 'Main Office';
            $deptName   = trim($row[5] ?? '');
            $posTitle   = trim($row[6] ?? '');
            $hireDate   = trim($row[7] ?? date('Y-m-d')) ?: date('Y-m-d');
            $baseSalary = (float) ($row[8] ?? 0);
            $status     = in_array(strtolower(trim($row[9] ?? 'active')), ['active', 'inactive', 'probation', 'terminated'], true) ? strtolower(trim($row[9])) : 'active';

            // Resolve or create department
            $deptId = null;
            if ($deptName !== '') {
                $existingDept = $departmentModel->firstWhere('name', $deptName);
                if ($existingDept) {
                    $deptId = $existingDept['id'];
                } else {
                    $deptId = $departmentModel->create(['company_id' => $companyId, 'name' => $deptName]);
                }
            }

            // Resolve or create position
            $posId = null;
            if ($posTitle !== '') {
                $existingPos = $positionModel->firstWhere('title', $posTitle);
                if ($existingPos) {
                    $posId = $existingPos['id'];
                } else {
                    $posId = $positionModel->create(['company_id' => $companyId, 'title' => $posTitle, 'department_id' => $deptId]);
                }
            }

            // Check if employee already exists by email
            $existingEmp = $employeeModel->findByEmail($email, $companyId);
            if ($existingEmp) {
                $employeeModel->update((int)$existingEmp['id'], [
                    'first_name'     => $firstName,
                    'last_name'      => $lastName,
                    'phone'          => $phone,
                    'branch'         => $branch,
                    'department_id'  => $deptId,
                    'position_id'    => $posId,
                    'hire_date'      => $hireDate,
                    'base_salary'    => $baseSalary,
                    'status'         => $status,
                ]);
            } else {
                $employeeModel->create([
                    'company_id'     => $companyId,
                    'first_name'     => $firstName,
                    'last_name'      => $lastName,
                    'email'          => $email,
                    'phone'          => $phone,
                    'branch'         => $branch,
                    'department_id'  => $deptId,
                    'position_id'    => $posId,
                    'hire_date'      => $hireDate,
                    'base_salary'    => $baseSalary,
                    'status'         => $status,
                    'employee_code'  => 'EMP' . str_pad((string) mt_rand(1000, 999999), 6, '0', STR_PAD_LEFT),
                ]);
            }
            $importedCount++;
        }

        fclose($handle);
        $this->flash('success', __('employees.import_success') . ' (' . $importedCount . ')');
        redirect('employees');
    }

    public function resetPassword(string $id): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);

        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $employeeModel = new Employee();
        $employee = $employeeModel->find((int) $id);
        if (!$employee) {
            $this->abort(404);
            return;
        }

        $newPassword = trim($_POST['password'] ?? '');
        if (strlen($newPassword) < 6) {
            $this->flash('error', __('employees.password_too_short'));
            redirect($_SERVER['HTTP_REFERER'] ?? 'employees');
            return;
        }

        $userModel = new User();
        $userId = $employee['user_id'] ?? null;

        if ($userId) {
            $userModel->updatePassword((int) $userId, $newPassword);
        } else {
            // Find user by email or create new
            $user = $userModel->findByEmail($employee['email']);
            if ($user) {
                $userId = $user['id'];
                $userModel->updatePassword((int) $userId, $newPassword);
                $employeeModel->update((int) $id, ['user_id' => $userId]);
            } else {
                $userId = $userModel->create([
                    'company_id'    => Auth::companyId() ?: 1,
                    'employee_id'   => (int) $id,
                    'email'         => $employee['email'],
                    'password_hash' => password_hash($newPassword, PASSWORD_BCRYPT),
                    'role'          => 'employee',
                    'is_active'     => 1,
                ]);
                $employeeModel->update((int) $id, ['user_id' => $userId]);
            }
        }

        $this->flash('success', __('employees.password_reset_success'));
        redirect($_SERVER['HTTP_REFERER'] ?? 'employees');
    }

    public function toggleStatus(string $id): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);

        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $employeeModel = new Employee();
        $employee = $employeeModel->find((int) $id);
        if (!$employee) {
            $this->abort(404);
            return;
        }

        $newStatus = ($employee['status'] === 'active') ? 'inactive' : 'active';
        $employeeModel->update((int) $id, ['status' => $newStatus]);

        if (!empty($employee['user_id'])) {
            $userModel = new User();
            $userModel->update((int) $employee['user_id'], ['is_active' => ($newStatus === 'active' ? 1 : 0)]);
        }

        $this->flash('success', __('employees.status_toggled_success'));
        redirect($_SERVER['HTTP_REFERER'] ?? 'employees');
    }


    public function addCertification(string $id): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);

        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $name = trim($_POST['name'] ?? '');
        if ($name === '') {
            $this->flash('error', 'Certification name is required.');
            redirect('employees/' . $id . '?tab=certifications');
            return;
        }

        $pdo = Database::getInstance();
        $companyId = Auth::companyId() ?: 1;

        $stmt = $pdo->prepare(
            "INSERT INTO employee_certifications (company_id, employee_id, name, issuing_organization, issue_date, expiry_date, credential_id, credential_url) 
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $companyId,
            (int) $id,
            $name,
            trim($_POST['issuing_organization'] ?? '') ?: null,
            !empty($_POST['issue_date']) ? $_POST['issue_date'] : null,
            !empty($_POST['expiry_date']) ? $_POST['expiry_date'] : null,
            trim($_POST['credential_id'] ?? '') ?: null,
            trim($_POST['credential_url'] ?? '') ?: null,
        ]);

        $this->flash('success', __('employees.certification_added'));
        redirect('employees/' . $id . '?tab=certifications');
    }

    public function deleteCertification(string $id, string $certId): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);

        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $pdo = Database::getInstance();
        $companyId = Auth::companyId() ?: 1;

        $stmt = $pdo->prepare("DELETE FROM employee_certifications WHERE id = ? AND employee_id = ? AND company_id = ?");
        $stmt->execute([(int) $certId, (int) $id, $companyId]);

        $this->flash('success', __('employees.certification_deleted'));
        redirect('employees/' . $id . '?tab=certifications');
    }

    public function uploadDocument(string $id): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);

        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $title = trim($_POST['title'] ?? '');
        if ($title === '' || empty($_FILES['doc_file']['tmp_name'])) {
            $this->flash('error', 'Document title and file are required.');
            redirect('employees/' . $id . '?tab=documents');
            return;
        }

        $file     = $_FILES['doc_file'];
        $origName = basename($file['name']);
        $fileSize = (int) $file['size'];
        $ext      = strtolower(pathinfo($origName, PATHINFO_EXTENSION));

        $allowedExts = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png', 'txt', 'xlsx', 'xls', 'csv'];
        if (!in_array($ext, $allowedExts, true)) {
            $this->flash('error', 'Invalid file format. Allowed: PDF, Word, Excel, JPG, PNG, TXT.');
            redirect('employees/' . $id . '?tab=documents');
            return;
        }

        $uploadDir = ROOT . '/public/uploads/documents';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $newFilename = 'doc_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $targetPath  = $uploadDir . '/' . $newFilename;
        $relPath     = 'uploads/documents/' . $newFilename;

        if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
            $this->flash('error', 'Failed to save uploaded file.');
            redirect('employees/' . $id . '?tab=documents');
            return;
        }

        $pdo = Database::getInstance();
        $companyId = Auth::companyId() ?: 1;
        $category = trim($_POST['category'] ?? 'Document') ?: 'Document';

        $stmt = $pdo->prepare(
            "INSERT INTO employee_documents (company_id, employee_id, title, category, file_path, file_name, file_size, file_type) 
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $companyId,
            (int) $id,
            $title,
            $category,
            $relPath,
            $origName,
            $fileSize,
            $file['type'] ?? ('application/' . $ext),
        ]);

        $this->flash('success', __('employees.document_uploaded'));
        redirect('employees/' . $id . '?tab=documents');
    }

    public function deleteDocument(string $id, string $docId): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);

        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $pdo = Database::getInstance();
        $companyId = Auth::companyId() ?: 1;

        $stmt = $pdo->prepare("SELECT * FROM employee_documents WHERE id = ? AND employee_id = ? AND company_id = ? LIMIT 1");
        $stmt->execute([(int) $docId, (int) $id, $companyId]);
        $doc = $stmt->fetch();

        if ($doc) {
            $fullPath = ROOT . '/public/' . $doc['file_path'];
            if (file_exists($fullPath)) {
                @unlink($fullPath);
            }
            $delStmt = $pdo->prepare("DELETE FROM employee_documents WHERE id = ?");
            $delStmt->execute([(int) $docId]);
        }

        $this->flash('success', __('employees.document_deleted'));
        redirect('employees/' . $id . '?tab=documents');
    }

}
