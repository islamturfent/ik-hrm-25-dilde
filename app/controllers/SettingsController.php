<?php
/**
 * Settings Controller
 * Handles company branding, system policies, PDKS, leave rules, payroll configs,
 * notifications/SMTP, user management, and security/backups.
 * Developed by Islam Turfent islamturfent@gmail.com or helybar@yahoo.com
 */
require_once ROOT . '/app/models/Company.php';
require_once ROOT . '/app/models/User.php';
require_once ROOT . '/app/models/LeaveType.php';
require_once ROOT . '/app/models/Setting.php';
require_once ROOT . '/app/models/Employee.php';

class SettingsController extends Controller
{
    public function index(): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);

        require_once ROOT . '/app/models/Role.php';
        $companyModel   = new Company();
        $userModel      = new User();
        $leaveTypeModel = new LeaveType();
        $settingModel   = new Setting();
        $employeeModel  = new Employee();
        $roleModel      = new Role();

        $company    = $companyModel->find(Auth::companyId());
        $users      = $userModel->getAllWithEmployee();
        $leaveTypes = $leaveTypeModel->all([], 'name ASC');
        $settings   = $settingModel->getAll();
        $employees  = $employeeModel->all([], 'first_name ASC, last_name ASC');
        $roles      = $roleModel->allRoles();

        $activeTab = $_GET['tab'] ?? 'company';
        if ($activeTab === 'users') {
            redirect('settings/users');
            return;
        }
        if ($activeTab === 'security') {
            redirect('settings/security');
            return;
        }
        if ($activeTab === 'notifications') {
            redirect('settings/notifications');
            return;
        }
        $allowedTabs = ['company', 'work', 'leaves', 'payroll'];
        if (!in_array($activeTab, $allowedTabs, true)) {
            $activeTab = 'company';
        }

        $this->view('settings.index', [
            'pageTitle'  => __('settings.title'),
            'company'    => $company,
            'users'      => $users,
            'leaveTypes' => $leaveTypes,
            'roles'      => $roles,
            'settings'   => $settings,
            'employees'  => $employees,
            'activeTab'  => $activeTab,
        ]);
    }

    public function updateCompany(): void
    {
        Auth::requireRole(['super_admin', 'company_admin']);

        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $companyModel = new Company();
        $current = $companyModel->find(Auth::companyId());

        // Handle logo upload or removal
        $logoFilename = $current['logo'] ?? null;
        if (!empty($_POST['remove_logo'])) {
            delete_company_logo_file($current['logo'] ?? null);
            $logoFilename = null;
        } else {
            $uploaded = upload_company_logo('logo');
            if ($uploaded !== null) {
                if ($uploaded === false) {
                    $this->flash('error', 'Logo yüklenemedi. Lütfen geçerli bir resim dosyası seçin (PNG, JPG, SVG, WEBP max 4MB).');
                    redirect('settings?tab=company');
                    return;
                }
                delete_company_logo_file($current['logo'] ?? null);
                $logoFilename = $uploaded;
            }
        }

        // Handle favicon upload or removal
        $faviconFilename = $current['favicon'] ?? null;
        if (!empty($_POST['remove_favicon'])) {
            delete_company_favicon_file($current['favicon'] ?? null);
            $faviconFilename = null;
        } else {
            $uploadedFavicon = upload_company_favicon('favicon');
            if ($uploadedFavicon !== null) {
                if ($uploadedFavicon === false) {
                    $this->flash('error', __('settings.favicon_upload_error'));
                    redirect('settings?tab=company');
                    return;
                }
                delete_company_favicon_file($current['favicon'] ?? null);
                $faviconFilename = $uploadedFavicon;
            }
        }

        $newDefaultLang = $_POST['default_language'] ?? 'tr';
        if (!defined('APP_LANGUAGES') || !array_key_exists($newDefaultLang, APP_LANGUAGES)) {
            $newDefaultLang = 'tr';
        }

        $companyModel->updateCompany(Auth::companyId(), [
            'name'              => trim($_POST['name'] ?? ($current['name'] ?? APP_NAME)),
            'slogan'            => trim($_POST['slogan'] ?? ''),
            'logo'              => $logoFilename,
            'favicon'           => $faviconFilename,
            'email'             => trim($_POST['email'] ?? ''),
            'phone'             => trim($_POST['phone'] ?? ''),
            'website'           => trim($_POST['website'] ?? ''),
            'tax_number'        => trim($_POST['tax_number'] ?? ''),
            'tax_office'        => trim($_POST['tax_office'] ?? ''),
            'trade_registry_no' => trim($_POST['trade_registry_no'] ?? ''),
            'address'           => trim($_POST['address'] ?? ''),
            'timezone'          => $_POST['timezone'] ?? 'Europe/Istanbul',
            'currency'          => $_POST['currency'] ?? 'TRY',
            'country'           => trim($_POST['country'] ?? 'Turkey'),
            'default_language'  => $newDefaultLang,
            'date_format'       => $_POST['date_format'] ?? 'd.m.Y',
        ]);

        // Also persist in settings table for universal lookup
        require_once ROOT . '/app/models/Setting.php';
        $settingModel = new Setting();
        $settingModel->set('default_language', $newDefaultLang, Auth::companyId() ?: 1);

        // Update in-memory static cache
        if (function_exists('system_default_language')) {
            system_default_language($newDefaultLang);
        }

        // Update language for all users who haven't explicitly chosen their own language
        require_once ROOT . '/app/models/User.php';
        $userModel = new User();
        $userModel->updateDefaultLanguageForNonCustomUsers($newDefaultLang, Auth::companyId());

        // Update super admin's active session locale to match the newly selected default
        if (Auth::check()) {
            $_SESSION['_auth_user']['language'] = $newDefaultLang;
            Lang::setLocale($newDefaultLang);
        }

        $this->flash('success', __('settings.settings_saved'));
        redirect('settings?tab=company');
    }

    public function deleteLogo(): void
    {
        Auth::requireRole(['super_admin', 'company_admin']);

        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $companyModel = new Company();
        $current = $companyModel->find(Auth::companyId());
        if (!empty($current['logo'])) {
            delete_company_logo_file($current['logo']);
            $companyModel->updateCompany(Auth::companyId(), ['logo' => null]);
        }

        $this->flash('success', __('settings.logo_deleted'));
        redirect('settings?tab=company');
    }

    public function deleteFavicon(): void
    {
        Auth::requireRole(['super_admin', 'company_admin']);

        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $companyModel = new Company();
        $current = $companyModel->find(Auth::companyId());
        if (!empty($current['favicon'])) {
            delete_company_favicon_file($current['favicon']);
            $companyModel->updateCompany(Auth::companyId(), ['favicon' => null]);
        }

        $this->flash('success', __('settings.favicon_deleted'));
        redirect('settings?tab=company');
    }

    public function updateSystemSettings(): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);

        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $group = $_POST['setting_group'] ?? 'work';
        $settingModel = new Setting();

        if ($group === 'work') {
            $workingDays = [];
            $halfWorkingDays = [];
            
            if (isset($_POST['day_status']) && is_array($_POST['day_status'])) {
                foreach ($_POST['day_status'] as $dayNum => $status) {
                    $dayNum = (int) $dayNum;
                    if ($status === 'full') {
                        $workingDays[] = $dayNum;
                    } elseif ($status === 'half') {
                        $workingDays[] = $dayNum;
                        $halfWorkingDays[] = $dayNum;
                    }
                }
            } elseif (isset($_POST['working_days']) && is_array($_POST['working_days'])) {
                $workingDays = array_map('intval', $_POST['working_days']);
                if (isset($_POST['half_working_days']) && is_array($_POST['half_working_days'])) {
                    $halfWorkingDays = array_map('intval', $_POST['half_working_days']);
                }
            } else {
                $workingDays = [1, 2, 3, 4, 5];
            }

            $settingModel->setMany([
                'working_days'           => implode(',', $workingDays),
                'half_working_days'      => implode(',', $halfWorkingDays),
                'work_start_time'        => $_POST['work_start_time'] ?? '09:00',
                'work_end_time'          => $_POST['work_end_time'] ?? '18:00',
                'lunch_break_minutes'    => (string) ((int) ($_POST['lunch_break_minutes'] ?? 60)),
                'weekly_work_hours'      => (string) ((int) ($_POST['weekly_work_hours'] ?? 45)),
                'half_day_start_time'    => $_POST['half_day_start_time'] ?? '09:00',
                'half_day_end_time'      => $_POST['half_day_end_time'] ?? '13:00',
                'half_day_break_minutes' => (string) ((int) ($_POST['half_day_break_minutes'] ?? 15)),
                'half_day_hours'         => (string) ((float) ($_POST['half_day_hours'] ?? 4.0)),
                'enable_night_shift'     => !empty($_POST['enable_night_shift']) ? '1' : '0',
                'night_shift_start'      => $_POST['night_shift_start'] ?? '20:00',
                'night_shift_end'        => $_POST['night_shift_end'] ?? '06:00',
                'night_overtime_rate'    => number_format((float) ($_POST['night_overtime_rate'] ?? 1.25), 2, '.', ''),
                'night_max_hours'        => (string) ((float) ($_POST['night_max_hours'] ?? 7.5)),
                'night_break_minutes'    => (string) ((int) ($_POST['night_break_minutes'] ?? 30)),
                'cross_midnight_pdks'    => !empty($_POST['cross_midnight_pdks']) ? '1' : '0',
                'grace_period'           => (string) ((int) ($_POST['grace_period'] ?? 15)),
                'early_leave_tolerance'  => (string) ((int) ($_POST['early_leave_tolerance'] ?? 10)),
                'overtime_rate'          => number_format((float) ($_POST['overtime_rate'] ?? 1.5), 2, '.', ''),
                'weekend_overtime_rate'  => number_format((float) ($_POST['weekend_overtime_rate'] ?? 2.0), 2, '.', ''),
                'auto_deduct_break'      => !empty($_POST['auto_deduct_break']) ? '1' : '0',
                'kiosk_show_employee_list' => Auth::isSuperAdmin() 
                    ? (!empty($_POST['kiosk_show_employee_list']) ? '1' : '0') 
                    : (setting('kiosk_show_employee_list', '1') ?? '1'),
            ]);
            $tab = 'work';
        } elseif ($group === 'leaves') {
            $settingModel->setMany([
                'leave_min_notice_days' => (string) ((int) ($_POST['leave_min_notice_days'] ?? 3)),
                'leave_count_weekends'  => !empty($_POST['leave_count_weekends']) ? '1' : '0',
                'leave_probation'       => !empty($_POST['leave_probation']) ? '1' : '0',
                'leave_max_consecutive' => (string) ((int) ($_POST['leave_max_consecutive'] ?? 30)),
            ]);
            $tab = 'leaves';
        } elseif ($group === 'payroll') {
            $settingModel->setMany([
                'payroll_cutoff_day'  => (string) ((int) ($_POST['payroll_cutoff_day'] ?? 25)),
                'payroll_payment_day' => (string) ((int) ($_POST['payroll_payment_day'] ?? 1)),
                'company_bank_name'   => trim($_POST['company_bank_name'] ?? ''),
                'company_iban'        => trim($_POST['company_iban'] ?? ''),
                'auto_calc_overtime'  => !empty($_POST['auto_calc_overtime']) ? '1' : '0',
                'meal_allowance'      => (string) ((float) ($_POST['meal_allowance'] ?? 0)),
                'transport_allowance' => (string) ((float) ($_POST['transport_allowance'] ?? 0)),
            ]);
            $tab = 'payroll';
        } elseif ($group === 'notifications') {
            $settingModel->setMany([
                'notify_leave_req'   => !empty($_POST['notify_leave_req']) ? '1' : '0',
                'notify_leave_res'   => !empty($_POST['notify_leave_res']) ? '1' : '0',
                'notify_attendance'  => !empty($_POST['notify_attendance']) ? '1' : '0',
                'notify_birthday'    => !empty($_POST['notify_birthday']) ? '1' : '0',
                'notify_recruitment' => !empty($_POST['notify_recruitment']) ? '1' : '0',
                'smtp_host'          => trim($_POST['smtp_host'] ?? ''),
                'smtp_port'          => (string) ((int) ($_POST['smtp_port'] ?? 587)),
                'smtp_encryption'    => $_POST['smtp_encryption'] ?? 'tls',
                'smtp_user'          => trim($_POST['smtp_user'] ?? ''),
                'smtp_pass'          => trim($_POST['smtp_pass'] ?? ''),
                'smtp_from_name'     => trim($_POST['smtp_from_name'] ?? ''),
                'smtp_from_email'    => trim($_POST['smtp_from_email'] ?? ''),
            ]);
            $tab = 'notifications';
        } elseif ($group === 'security') {
            $settingModel->setMany([
                'session_timeout'           => (string) ((int) ($_POST['session_timeout'] ?? 60)),
                'password_min_length'       => (string) ((int) ($_POST['password_min_length'] ?? 8)),
                'password_require_case_num' => !empty($_POST['password_require_case_num']) ? '1' : '0',
                'require_special_char'      => !empty($_POST['require_special_char']) ? '1' : '0',
                'login_throttle'            => !empty($_POST['login_throttle']) ? '1' : '0',
                'enable_social_links'       => !empty($_POST['enable_social_links']) ? '1' : '0',
                'enable_pwa'                => !empty($_POST['enable_pwa']) ? '1' : '0',
                'enable_google_login'       => !empty($_POST['enable_google_login']) ? '1' : '0',
                'google_client_id'          => trim($_POST['google_client_id'] ?? ''),
                'google_client_secret'      => trim($_POST['google_client_secret'] ?? ''),
                'enable_cookie_consent'     => !empty($_POST['enable_cookie_consent']) ? '1' : '0',
                'cookie_consent_type'       => in_array($_POST['cookie_consent_type'] ?? '', ['explicit', 'informative'], true) ? $_POST['cookie_consent_type'] : 'explicit',
                'cookie_allow_analytics'    => !empty($_POST['cookie_allow_analytics']) ? '1' : '0',
                'cookie_allow_functional'   => !empty($_POST['cookie_allow_functional']) ? '1' : '0',
                'cookie_allow_marketing'    => !empty($_POST['cookie_allow_marketing']) ? '1' : '0',
                'privacy_policy_url'        => trim($_POST['privacy_policy_url'] ?? ''),
                'cookie_banner_text'        => trim($_POST['cookie_banner_text'] ?? ''),
            ]);
            $tab = 'security';
        } else {
            $tab = 'company';
        }

        $this->flash('success', __('settings.settings_saved'));
        if ($tab === 'notifications') {
            redirect('settings/notifications');
        } elseif ($tab === 'security') {
            redirect('settings/security');
        } else {
            redirect('settings?tab=' . $tab);
        }
    }

    public function testSmtp(): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);

        if (!verify_csrf()) {
            $this->json(['success' => false, 'message' => 'CSRF doğrulama hatası!'], 403);
            return;
        }

        require_once ROOT . '/app/services/Mailer.php';

        $toEmail = trim($_POST['test_email'] ?? (Auth::user()['email'] ?? ''));
        if (empty($toEmail) || !filter_var($toEmail, FILTER_VALIDATE_EMAIL)) {
            $this->json(['success' => false, 'message' => __('settings.invalid_test_email') ?: 'Lütfen geçerli bir test alıcı e-posta adresi belirtin.']);
            return;
        }

        // Check if custom SMTP parameters were provided in the request
        $config = null;
        if (!empty($_POST['smtp_host'])) {
            $config = [
                'host'       => trim($_POST['smtp_host']),
                'port'       => (int) ($_POST['smtp_port'] ?? 587),
                'encryption' => trim($_POST['smtp_encryption'] ?? 'tls'),
                'username'   => trim($_POST['smtp_user'] ?? ''),
                'password'   => trim($_POST['smtp_pass'] ?? ''),
                'from_name'  => trim($_POST['smtp_from_name'] ?? (Auth::company()['name'] ?? APP_NAME)),
                'from_email' => trim($_POST['smtp_from_email'] ?? 'noreply@localhost'),
            ];
        }

        $mailer = new Mailer($config);
        $result = $mailer->sendTestEmail($toEmail);

        $this->json($result);
    }

    public function updateLanguage(): void
    {
        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $lang = $_POST['language'] ?? 'en';
        if (array_key_exists($lang, APP_LANGUAGES)) {
            Lang::setLocale($lang);
            if (Auth::check()) {
                $userModel = new User();
                $userModel->updateLanguage(Auth::id(), $lang, true);
                $_SESSION['_auth_user']['language'] = $lang;
                $_SESSION['_auth_user']['has_custom_language'] = 1;
            } else {
                $_SESSION['guest_lang'] = $lang;
            }
        }

        $this->flash('success', __('settings.language_updated'));
        back();
    }

    public function switchLanguage(string $lang): void
    {
        if (array_key_exists($lang, APP_LANGUAGES)) {
            Lang::setLocale($lang);
            if (Auth::check()) {
                $userModel = new User();
                $userModel->updateLanguage(Auth::id(), $lang, true);
                $_SESSION['_auth_user']['language'] = $lang;
                $_SESSION['_auth_user']['has_custom_language'] = 1;
            } else {
                $_SESSION['guest_lang'] = $lang;
            }
        }
        back();
    }

    public function users(): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);
        require_once ROOT . '/app/models/Role.php';
        $userModel     = new User();
        $roleModel     = new Role();
        $employeeModel = new Employee();
        $settingModel  = new Setting();

        $users      = $userModel->getAllWithEmployee();
        $roles      = $roleModel->allRoles();
        $employees  = $employeeModel->all([], 'first_name ASC, last_name ASC');
        $settings   = $settingModel->getAll();

        $this->view('settings.users', [
            'pageTitle' => __('settings.tab_users'),
            'users'     => $users,
            'roles'     => $roles,
            'employees' => $employees,
            'settings'  => $settings,
        ]);
    }

    public function security(): void
    {
        Auth::requireRole(['super_admin', 'company_admin']);
        $companyModel = new Company();
        $settingModel = new Setting();

        $company  = $companyModel->find(Auth::companyId());
        $settings = $settingModel->getAll();

        $this->view('settings.security', [
            'pageTitle' => __('settings.tab_security'),
            'company'   => $company,
            'settings'  => $settings,
        ]);
    }

    public function notifications(): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);
        $companyModel = new Company();
        $settingModel = new Setting();

        $company  = $companyModel->find(Auth::companyId());
        $settings = $settingModel->getAll();

        $this->view('settings.notifications', [
            'pageTitle' => __('settings.notification_settings'),
            'company'   => $company,
            'settings'  => $settings,
        ]);
    }

    public function storeUser(): void
    {
        Auth::requireRole(['super_admin', 'company_admin']);

        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $email = trim($_POST['email'] ?? '');
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->flash('error', 'Geçerli bir e-posta adresi giriniz.');
            redirect('settings/users');
            return;
        }

        $userModel = new User();
        $existing = $userModel->findByEmailGlobal($email);
        if ($existing) {
            $this->flash('error', 'Bu e-posta adresi ile kayıtlı bir kullanıcı zaten mevcut.');
            redirect('settings/users');
            return;
        }

        $employeeId = !empty($_POST['employee_id']) ? (int) $_POST['employee_id'] : null;

        $userModel->create([
            'email'         => $email,
            'password_hash' => password_hash($_POST['password'] ?: 'password123', PASSWORD_BCRYPT),
            'role'          => $_POST['role'] ?? 'employee',
            'employee_id'   => $employeeId,
            'language'      => 'tr',
            'is_active'     => 1,
        ]);

        $this->flash('success', __('settings.user_created'));
        redirect('settings/users');
    }

    public function toggleUser(string $id): void
    {
        Auth::requireRole(['super_admin', 'company_admin']);

        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $userModel = new User();
        $u = $userModel->find((int) $id);
        if ($u && (int) $u['id'] !== Auth::id()) {
            $newState = empty($u['is_active']) ? 1 : 0;
            $userModel->update((int) $id, ['is_active' => $newState]);
            $this->flash('success', 'Kullanıcı durumu güncellendi.');
        }

        redirect('settings/users');
    }

    public function updateUserRole(string $id): void
    {
        Auth::requireRole(['super_admin', 'company_admin']);

        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        require_once ROOT . '/app/models/Role.php';
        $roleModel = new Role();

        $role = trim($_POST['role'] ?? 'employee');
        $roleRecord = $roleModel->findBySlug($role);
        if (!$roleRecord) {
            $this->flash('error', __('settings.invalid_role') ?: 'Geçersiz yetki rolü.');
            redirect('settings/users');
            return;
        }

        $userModel = new User();
        $u = $userModel->find((int) $id);
        if ($u) {
            $userModel->update((int) $id, ['role' => $role]);
            $this->flash('success', __('settings.user_role_updated'));
        }

        redirect('settings/users');
    }

    public function leaveTypes(): void
    {
        redirect('settings?tab=leaves');
    }

    public function storeLeaveType(): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);

        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $name = trim($_POST['name'] ?? '');
        if (empty($name)) {
            $this->flash('error', __('settings.leave_type_name_required') ?: 'İzin türü adı zorunludur.');
            redirect('settings?tab=leaves');
            return;
        }

        $leaveTypeModel = new LeaveType();
        $leaveTypeModel->create([
            'name'              => $name,
            'days_per_year'     => (int) ($_POST['days_per_year'] ?? 14),
            'carry_over_days'   => (int) ($_POST['carry_over_days'] ?? 0),
            'is_paid'           => !empty($_POST['is_paid']) ? 1 : 0,
            'requires_approval' => isset($_POST['requires_approval']) ? (!empty($_POST['requires_approval']) ? 1 : 0) : 1,
            'color'             => $_POST['color'] ?? '#3B82F6',
        ]);

        $this->flash('success', __('settings.leave_type_created') ?: 'Yeni izin türü başarıyla tanımlandı.');
        redirect('settings?tab=leaves');
    }

    public function updateLeaveType(string $id): void
    {
        Auth::requireRole(['super_admin', 'company_admin']);

        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $name = trim($_POST['name'] ?? '');
        if (empty($name)) {
            $this->flash('error', __('settings.leave_type_name_required') ?: 'İzin türü adı zorunludur.');
            redirect('settings?tab=leaves');
            return;
        }

        $leaveTypeModel = new LeaveType();
        $leaveType = $leaveTypeModel->find((int) $id);
        if (!$leaveType) {
            $this->flash('error', __('settings.leave_type_not_found') ?: 'İzin türü bulunamadı.');
            redirect('settings?tab=leaves');
            return;
        }

        $leaveTypeModel->update((int) $id, [
            'name'              => $name,
            'days_per_year'     => (int) ($_POST['days_per_year'] ?? 14),
            'carry_over_days'   => (int) ($_POST['carry_over_days'] ?? 0),
            'is_paid'           => !empty($_POST['is_paid']) ? 1 : 0,
            'requires_approval' => isset($_POST['requires_approval']) ? (!empty($_POST['requires_approval']) ? 1 : 0) : 1,
            'color'             => $_POST['color'] ?? '#3B82F6',
        ]);

        $this->flash('success', __('settings.leave_type_updated') ?: 'İzin türü başarıyla güncellendi.');
        redirect('settings?tab=leaves');
    }

    public function deleteLeaveType(string $id): void
    {
        Auth::requireRole(['super_admin', 'company_admin']);

        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $leaveTypeModel = new LeaveType();
        $leaveTypeModel->delete((int) $id);

        $this->flash('success', __('settings.leave_type_deleted') ?: 'İzin türü sistemden kaldırıldı.');
        redirect('settings?tab=leaves');
    }

    public function storeRole(): void
    {
        Auth::requireRole(['super_admin']);

        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $name = trim($_POST['name'] ?? '');
        $slug = trim($_POST['slug'] ?? '');
        $color = trim($_POST['color'] ?? 'blue');
        $description = trim($_POST['description'] ?? '');
        $permissions = $_POST['permissions'] ?? [];

        if (empty($name)) {
            $this->flash('error', __('settings.role_name_required') ?: 'Yetki adı zorunludur.');
            redirect('settings/users');
            return;
        }

        if (empty($slug)) {
            $slug = strtolower(preg_replace('/[^a-zA-Z0-9_]+/', '_', $name));
            $slug = trim($slug, '_');
        } else {
            $slug = strtolower(preg_replace('/[^a-zA-Z0-9_]+/', '_', $slug));
        }

        if (empty($slug)) {
            $slug = 'role_' . time();
        }

        require_once ROOT . '/app/models/Role.php';
        $roleModel = new Role();
        $existing = $roleModel->findBySlug($slug);
        if ($existing) {
            $this->flash('error', __('settings.role_slug_exists') ?: 'Bu kod/ad ile bir yetki zaten mevcut.');
            redirect('settings/users');
            return;
        }

        $roleModel->create([
            'company_id'  => Auth::companyId() ?: 1,
            'slug'        => $slug,
            'name'        => $name,
            'description' => $description,
            'color'       => $color,
            'permissions' => json_encode(array_values(is_array($permissions) ? $permissions : [])),
            'is_system'   => 0,
        ]);

        $this->flash('success', __('settings.role_created') ?: 'Yeni yetki rolü başarıyla oluşturuldu.');
        redirect('settings/users');
    }

    public function updateRole(string $id): void
    {
        Auth::requireRole(['super_admin']);

        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        require_once ROOT . '/app/models/Role.php';
        $roleModel = new Role();
        $role = $roleModel->find((int) $id);
        if (!$role) {
            $this->flash('error', __('settings.role_not_found') ?: 'Yetki rolü bulunamadı.');
            redirect('settings/users');
            return;
        }

        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $color = trim($_POST['color'] ?? ($role['color'] ?? 'blue'));
        $permissions = $_POST['permissions'] ?? [];

        if (empty($name)) {
            $this->flash('error', __('settings.role_name_required') ?: 'Yetki adı zorunludur.');
            redirect('settings/users');
            return;
        }

        $updateData = [
            'name'        => $name,
            'description' => $description,
            'color'       => $color,
            'permissions' => json_encode(array_values(is_array($permissions) ? $permissions : [])),
        ];

        // System super_admin preserves wildcard
        if ($role['slug'] === 'super_admin') {
            $updateData['permissions'] = json_encode(['*']);
        }

        if (empty($role['is_system']) && !empty($_POST['slug'])) {
            $newSlug = strtolower(preg_replace('/[^a-zA-Z0-9_]+/', '_', trim($_POST['slug'])));
            if ($newSlug !== $role['slug']) {
                $existing = $roleModel->findBySlug($newSlug);
                if ($existing && (int)$existing['id'] !== (int)$id) {
                    $this->flash('error', __('settings.role_slug_exists') ?: 'Bu kod/ad ile bir yetki zaten mevcut.');
                    redirect('settings/users');
                    return;
                }
                $updateData['slug'] = $newSlug;
                $db = Database::getInstance();
                $stmt = $db->prepare("UPDATE users SET role = ? WHERE role = ?");
                $stmt->execute([$newSlug, $role['slug']]);
            }
        }

        $roleModel->update((int)$id, $updateData);

        $this->flash('success', __('settings.role_updated') ?: 'Yetki rolü başarıyla güncellendi.');
        redirect('settings/users');
    }

    public function deleteRole(string $id): void
    {
        Auth::requireRole(['super_admin']);

        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        require_once ROOT . '/app/models/Role.php';
        $roleModel = new Role();
        $role = $roleModel->find((int) $id);
        if (!$role) {
            $this->flash('error', __('settings.role_not_found') ?: 'Yetki rolü bulunamadı.');
            redirect('settings/users');
            return;
        }

        if (!empty($role['is_system'])) {
            $this->flash('error', __('settings.cannot_delete_system_role') ?: 'Sistem varsayılan rolleri silinemez.');
            redirect('settings/users');
            return;
        }

        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT COUNT(*) FROM users WHERE role = ?");
        $stmt->execute([$role['slug']]);
        $count = (int)$stmt->fetchColumn();
        if ($count > 0) {
            $this->flash('error', __('settings.cannot_delete_role_assigned') ?: 'Bu role atanmış kullanıcılar olduğu için silinemez.');
            redirect('settings/users');
            return;
        }

        $roleModel->delete((int) $id);
        $this->flash('success', __('settings.role_deleted') ?: 'Yetki rolü silindi.');
        redirect('settings/users');
    }

    public function backupDatabase(): void
    {
        Auth::requireRole('super_admin');

        $db = Database::getInstance();
        $tables = [];
        $stmt = $db->query('SHOW TABLES');
        while ($row = $stmt->fetch(\PDO::FETCH_NUM)) {
            $tables[] = $row[0];
        }

        $sqlDump = "-- ============================================================\n";
        $sqlDump .= "-- İK Yönetim Sistemi — Veritabanı Yedeği (SQL Dump)\n";
        $sqlDump .= "-- Tarih: " . date('Y-m-d H:i:s') . "\n";
        $sqlDump .= "-- Şirket: " . (Auth::company()['name'] ?? APP_NAME) . "\n";
        $sqlDump .= "-- ============================================================\n\n";
        $sqlDump .= "SET FOREIGN_KEY_CHECKS = 0;\n\n";

        foreach ($tables as $table) {
            // Table structure
            $createStmt = $db->query("SHOW CREATE TABLE `{$table}`");
            $createRow = $createStmt->fetch(\PDO::FETCH_NUM);
            $sqlDump .= "DROP TABLE IF EXISTS `{$table}`;\n";
            $sqlDump .= $createRow[1] . ";\n\n";

            // Table data
            $rowsStmt = $db->query("SELECT * FROM `{$table}`");
            $rows = $rowsStmt->fetchAll(\PDO::FETCH_ASSOC);
            if (!empty($rows)) {
                $cols = array_keys($rows[0]);
                $colNames = implode('`, `', $cols);
                $sqlDump .= "INSERT INTO `{$table}` (`{$colNames}`) VALUES\n";

                $valRows = [];
                foreach ($rows as $r) {
                    $escapedVals = [];
                    foreach ($r as $val) {
                        if ($val === null) {
                            $escapedVals[] = 'NULL';
                        } else {
                            $escapedVals[] = $db->quote((string) $val);
                        }
                    }
                    $valRows[] = '(' . implode(', ', $escapedVals) . ')';
                }
                $sqlDump .= implode(",\n", $valRows) . ";\n\n";
            }
        }

        $sqlDump .= "SET FOREIGN_KEY_CHECKS = 1;\n";
        $sqlDump .= "-- Yedekleme tamamlandı.\n";

        $filename = 'ik_hrm_backup_' . date('Y-m-d_His') . '.sql';
        header('Content-Type: application/sql; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . strlen($sqlDump));
        echo $sqlDump;
        exit;
    }
}
