<?php
/**
 * Auth — Session-based authentication helper (static interface)
 * Developed by Islam Turfent islamturfent@gmail.com or helybar@yahoo.com
 */
class Auth
{
    private const SESSION_KEY = '_auth_user';

    // ── Authentication ────────────────────────────────────────────────────

    /** Log in a user (stores user array in session) */
    public static function login(array $user): void
    {
        // Regenerate session ID to prevent fixation
        session_regenerate_id(true);
        $_SESSION[self::SESSION_KEY] = $user;
        $_SESSION['_last_activity']  = time();

        $sysDefault = function_exists('system_default_language') ? system_default_language() : APP_DEFAULT_LANG;

        if (!empty($user['has_custom_language']) && !empty($user['language']) && defined('APP_LANGUAGES') && array_key_exists($user['language'], APP_LANGUAGES)) {
            // User explicitly chose their own language!
            Lang::setLocale($user['language']);
        } else {
            // User did not choose a custom language -> follow Super Admin's default language!
            $_SESSION[self::SESSION_KEY]['language'] = $sysDefault;
            Lang::setLocale($sysDefault);
        }
    }

    /** Destroy the session and log out */
    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(), '', time() - 42000,
                $params['path'], $params['domain'],
                $params['secure'], $params['httponly']
            );
        }
        session_destroy();

        // Always reset active locale to system default for subsequent public pages
        $sysDefault = function_exists('system_default_language') ? system_default_language() : (defined('APP_DEFAULT_LANG') ? APP_DEFAULT_LANG : 'tr');
        if (class_exists('Lang')) {
            Lang::setLocale($sysDefault);
        }
    }

    /** Check if someone is logged in */
    public static function check(): bool
    {
        return isset($_SESSION[self::SESSION_KEY]);
    }

    /** Alias for check() */
    public static function guest(): bool
    {
        return !self::check();
    }

    // ── Accessors ─────────────────────────────────────────────────────────

    /** Get the full user array */
    public static function user(): ?array
    {
        return $_SESSION[self::SESSION_KEY] ?? null;
    }

    /** Get a specific field from the logged-in user */
    public static function get(string $field): mixed
    {
        return $_SESSION[self::SESSION_KEY][$field] ?? null;
    }

    /** Get the logged-in user's ID */
    public static function id(): ?int
    {
        $id = self::get('id');
        return $id !== null ? (int) $id : null;
    }

    /** Get the logged-in user's company_id */
    public static function companyId(): ?int
    {
        $id = self::get('company_id');
        return $id !== null ? (int) $id : null;
    }

    /** Get the logged-in user's company record */
    public static function company(): ?array
    {
        $companyId = self::companyId();
        if (!$companyId) return null;

        static $cached = null;
        if ($cached === null || ($cached['id'] ?? null) !== $companyId) {
            require_once ROOT . '/app/models/Company.php';
            $model = new Company();
            $cached = $model->find($companyId);
        }
        return $cached;
    }

    /** Get the logged-in user's role */
    public static function role(): ?string
    {
        return self::get('role');
    }

    /**
     * Get the logged-in user's display name (First + Last Name, or employee name, or email username)
     */
    public static function name(): string
    {
        $user = self::user();
        if (!$user) {
            return 'User';
        }

        // 1. Check if first_name / last_name already present in user session
        $name = trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''));
        if ($name !== '') {
            return $name;
        }

        // 2. If employee_id is set, lookup employee and cache in session
        if (!empty($user['employee_id'])) {
            try {
                require_once ROOT . '/app/models/Employee.php';
                $empModel = new Employee();
                $emp = $empModel->find((int) $user['employee_id']);
                if ($emp) {
                    $empName = trim(($emp['first_name'] ?? '') . ' ' . ($emp['last_name'] ?? ''));
                    if ($empName !== '') {
                        $_SESSION[self::SESSION_KEY]['first_name'] = $emp['first_name'] ?? '';
                        $_SESSION[self::SESSION_KEY]['last_name']  = $emp['last_name'] ?? '';
                        return $empName;
                    }
                }
            } catch (\Throwable $e) {}
        }

        // 3. Fallback to username from email
        $email = (string) ($user['email'] ?? '');
        if ($email !== '') {
            $parts = explode('@', $email);
            return ucfirst($parts[0]);
        }

        return 'User';
    }

    /** Get the logged-in user's preferred language */
    public static function language(): string
    {
        $sysDefault = function_exists('system_default_language') ? system_default_language() : (defined('APP_DEFAULT_LANG') ? APP_DEFAULT_LANG : 'tr');
        return self::get('language') ?? $sysDefault;
    }

    // ── Authorisation ─────────────────────────────────────────────────────

    /**
     * Check if the current user has one of the given roles.
     *
     * @param string|string[] $roles
     */
    public static function hasRole(string|array $roles): bool
    {
        $userRole = self::role();
        if ($userRole === null) return false;
        return in_array($userRole, (array) $roles, true);
    }

    /** Shorthand: current user is super_admin */
    public static function isSuperAdmin(): bool
    {
        return self::hasRole('super_admin');
    }

    /** Shorthand: current user is company_admin or higher */
    public static function isAdmin(): bool
    {
        return self::hasRole(['super_admin', 'company_admin']);
    }

    /** Shorthand: current user is hr_manager or higher */
    public static function isHR(): bool
    {
        return self::hasRole(['super_admin', 'company_admin', 'hr_manager']);
    }

    /** Shorthand: current user is department_manager or higher */
    public static function isManager(): bool
    {
        return self::hasRole(['super_admin', 'company_admin', 'hr_manager', 'department_manager']);
    }

    /**
     * Check if the current user has permission for a specific module or action.
     * Super admin always has full access.
     */
    public static function can(string $module): bool
    {
        if (self::isSuperAdmin()) {
            return true;
        }
        $role = self::role();
        if (!$role) {
            return false;
        }
        require_once ROOT . '/app/models/Role.php';
        return Role::checkPermission($role, $module, self::companyId());
    }

    /**
     * Ensure user is logged in; redirect to login page if guest.
     */
    public static function requireLogin(): void
    {
        if (!self::check()) {
            if (session_status() === PHP_SESSION_ACTIVE) {
                $_SESSION['_intended_url'] = $_SERVER['REQUEST_URI'] ?? '';
            }
            redirect('login');
        }
        self::refreshActivity();
    }

    /**
     * Abort with 403 if user lacks permission for the given module.
     */
    public static function requirePermission(string $module): void
    {
        if (!self::can($module)) {
            http_response_code(403);
            $file = ROOT . '/views/errors/403.php';
            if (file_exists($file)) require $file;
            else echo '<h1>403 Forbidden</h1>';
            exit;
        }
    }

    /**
     * Abort with 403 if user does not have required role(s).
     * @param string|string[] $roles
     */
    public static function requireRole(string|array $roles): void
    {
        if (!self::hasRole($roles)) {
            http_response_code(403);
            $file = ROOT . '/views/errors/403.php';
            if (file_exists($file)) require $file;
            else echo '<h1>403 Forbidden</h1>';
            exit;
        }
    }

    // ── Session refresh ───────────────────────────────────────────────────

    /** Refresh last-activity timestamp (call on each request) */
    public static function refreshActivity(): void
    {
        $_SESSION['_last_activity'] = time();
    }

    /** Update a field on the in-session user (e.g. after profile update) */
    public static function refresh(array $fields): void
    {
        if (isset($_SESSION[self::SESSION_KEY])) {
            $_SESSION[self::SESSION_KEY] = array_merge($_SESSION[self::SESSION_KEY], $fields);
        }
    }
}
