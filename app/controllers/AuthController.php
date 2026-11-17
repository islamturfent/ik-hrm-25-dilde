<?php
/**
 * Auth Controller
 * Developed by Islam Turfent islamturfent@gmail.com or helybar@yahoo.com
 */
require_once ROOT . '/app/models/User.php';
require_once ROOT . '/app/models/Company.php';
require_once ROOT . '/app/models/Department.php';
require_once ROOT . '/app/models/Employee.php';

class AuthController extends Controller
{
    protected string $layout = 'auth';

    public function redirectRoot(): void
    {
        if (Auth::check()) {
            redirect('dashboard');
        } else {
            redirect('login');
        }
    }

    public function loginForm(): void
    {
        if (Auth::check()) {
            redirect('dashboard');
        }

        // Front auth pages always default to super admin's system default language unless guest toggled
        if (empty($_SESSION['guest_lang'])) {
            $sysDef = function_exists('system_default_language') ? system_default_language() : APP_DEFAULT_LANG;
            Lang::setLocale($sysDef);
        }

        $this->view('auth.login', [
            'pageTitle' => __('auth.login'),
        ]);
    }

    public function login(): void
    {
        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $validator = new Validator();
        $isValid = $validator->validate($_POST, [
            'email'    => 'required|email',
            'password' => 'required|min:4',
        ]);

        if (!$isValid) {
            $validator->flashErrors();
            redirect('login');
        }

        $email    = trim($this->input('email', ''));
        $password = (string) $this->input('password', '');

        // Check Login Throttling (5 failed attempts locks for 15 minutes)
        $throttleEnabled = (company_setting('login_throttle', '1') === '1');
        $throttleKey = 'login_throttle_' . md5(strtolower($email));
        if ($throttleEnabled && !empty($_SESSION[$throttleKey])) {
            $lockData = $_SESSION[$throttleKey];
            if (($lockData['count'] ?? 0) >= 5 && time() < ($lockData['lock_until'] ?? 0)) {
                $this->flash('error', __('auth.throttle_locked'));
                redirect('login');
                return;
            } elseif (time() >= ($lockData['lock_until'] ?? 0)) {
                unset($_SESSION[$throttleKey]);
            }
        }

        $userModel = new User();
        $user = $userModel->findByEmailGlobal($email);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            if ($throttleEnabled) {
                if (empty($_SESSION[$throttleKey])) {
                    $_SESSION[$throttleKey] = ['count' => 1, 'lock_until' => 0];
                } else {
                    $_SESSION[$throttleKey]['count']++;
                }
                if ($_SESSION[$throttleKey]['count'] >= 5) {
                    $_SESSION[$throttleKey]['lock_until'] = time() + (15 * 60);
                }
            }
            $this->flash('error', __('auth.invalid_credentials'));
            redirect('login');
            return;
        }

        // On successful login: reset throttle
        if (isset($_SESSION[$throttleKey])) {
            unset($_SESSION[$throttleKey]);
        }

        if (empty($user['is_active'])) {
            $this->flash('error', __('auth.account_inactive'));
            redirect('login');
        }

        // Login user into session
        Auth::login($user);
        $userModel->updateLastLogin((int) $user['id']);

        $this->flash('success', __('auth.login_success'));

        $intended = $_SESSION['_intended_url'] ?? null;
        unset($_SESSION['_intended_url']);

        if ($intended && !str_contains($intended, 'login') && !str_contains($intended, 'logout')) {
            header('Location: ' . $intended);
            exit;
        }

        redirect('dashboard');
    }

    public function logout(): void
    {
        unset($_SESSION['guest_lang'], $_SESSION['lang']);
        Auth::logout();
        $this->flash('success', __('auth.logout_success'));
        redirect('login');
    }

    public function registerForm(): void
    {
        if (Auth::check()) {
            redirect('dashboard');
        }

        // Front auth pages always default to super admin's system default language unless guest toggled
        if (empty($_SESSION['guest_lang'])) {
            $sysDef = function_exists('system_default_language') ? system_default_language() : APP_DEFAULT_LANG;
            Lang::setLocale($sysDef);
        }

        $this->view('auth.register', [
            'pageTitle' => __('auth.register'),
        ]);
    }

    public function register(): void
    {
        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $validator = new Validator();
        $isValid = $validator->validate($_POST, [
            'company_name'          => 'required|min:2',
            'first_name'            => 'required|min:2',
            'last_name'             => 'required|min:2',
            'email'                 => 'required|email',
            'password'              => 'required|min:6',
            'password_confirmation' => 'required',
        ]);

        if (!$isValid) {
            $validator->flashErrors();
            redirect('register');
        }

        $password = (string) $this->input('password');
        $confirmation = (string) $this->input('password_confirmation');
        if ($password !== $confirmation) {
            $this->flash('error', 'Passwords do not match.');
            redirect('register');
            return;
        }

        if (company_setting('password_require_case_num', '0') === '1') {
            if (!preg_match('/[A-Z]/', $password) || !preg_match('/[0-9]/', $password)) {
                $this->flash('error', __('auth.password_requires_case_num'));
                redirect('register');
                return;
            }
        }

        $email = trim($this->input('email'));
        $userModel = new User();
        $existing = $userModel->findByEmailGlobal($email);
        if ($existing) {
            $this->flash('error', 'An account with this email already exists.');
            redirect('register');
        }

        // Create Company
        $companyModel = new Company();
        $companyName  = trim($this->input('company_name'));
        $slug         = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $companyName)) . '-' . time();
        $sysDef       = function_exists('system_default_language') ? system_default_language() : 'tr';

        $companyId = $companyModel->create([
            'name'             => $companyName,
            'slug'             => $slug,
            'default_language' => $sysDef,
            'timezone'         => 'Europe/Istanbul',
            'currency'         => 'TRY',
            'plan'             => 'professional',
            'status'           => 'active',
            'email'            => $email,
        ]);

        // Create Admin User
        $userId = $userModel->create([
            'company_id'          => $companyId,
            'email'               => $email,
            'password_hash'       => password_hash($password, PASSWORD_BCRYPT),
            'role'                => 'company_admin',
            'language'            => $sysDef,
            'has_custom_language' => 0,
            'is_active'           => 1,
        ]);

        // Create default department
        $deptModel = new Department();
        $deptModel->create([
            'company_id' => $companyId,
            'name'       => 'General',
        ]);

        $user = $userModel->findGlobal($userId);
        Auth::login($user);

        $this->flash('success', __('auth.register_success'));
        redirect('dashboard');
    }

    public function forgotPasswordForm(): void
    {
        $this->view('auth.forgot-password', [
            'pageTitle' => __('auth.forgot_password'),
        ]);
    }

    public function forgotPassword(): void
    {
        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $email = trim((string) $this->input('email', ''));

        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->flash('error', __('auth.email_required') ?: 'Lütfen geçerli bir e-posta adresi girin.');
            redirect('forgot-password');
            return;
        }

        $userModel = new User();
        $user = $userModel->findByEmailGlobal($email);

        if ($user && !empty($user['is_active'])) {
            try {
                // Generate cryptographically secure 64-character token
                $token = bin2hex(random_bytes(32));
                $db = Database::getInstance();

                // Delete previous unconsumed tokens for this email
                $delStmt = $db->prepare("DELETE FROM password_resets WHERE email = ?");
                $delStmt->execute([$email]);

                // Store token with 1 hour expiration
                $insStmt = $db->prepare("
                    INSERT INTO password_resets (email, token, created_at, expires_at)
                    VALUES (?, ?, NOW(), DATE_ADD(NOW(), INTERVAL 1 HOUR))
                ");
                $insStmt->execute([$email, $token]);

                // Determine recipient name
                $userName = $email;
                $userWithEmp = $userModel->getWithEmployee((int) $user['id']);
                if (!empty($userWithEmp['first_name'])) {
                    $userName = trim($userWithEmp['first_name'] . ' ' . ($userWithEmp['last_name'] ?? ''));
                }

                // Construct full reset URL
                $resetUrl = url('reset-password/' . $token);

                // Dispatch email
                require_once ROOT . '/app/services/Mailer.php';
                $mailer = new Mailer();
                $mailer->sendPasswordResetEmail($email, $resetUrl, $userName);
            } catch (\Throwable $e) {
                error_log("Password reset error: " . $e->getMessage());
            }
        }

        // Generic success message to protect against user enumeration
        $this->flash('success', __('auth.password_reset_sent'));
        redirect('forgot-password');
    }

    public function resetPasswordForm(string $token): void
    {
        if (Auth::check()) {
            redirect('dashboard');
            return;
        }

        $token = trim($token);
        if (empty($token) || strlen($token) < 16) {
            $this->flash('error', __('auth.invalid_token'));
            redirect('forgot-password');
            return;
        }

        $db = Database::getInstance();
        $stmt = $db->prepare("
            SELECT * FROM password_resets 
            WHERE token = ? AND used_at IS NULL AND expires_at > NOW() 
            LIMIT 1
        ");
        $stmt->execute([$token]);
        $resetRecord = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$resetRecord) {
            $this->flash('error', __('auth.invalid_token'));
            redirect('forgot-password');
            return;
        }

        $this->view('auth.reset-password', [
            'pageTitle' => __('auth.reset_password'),
            'token'     => $token,
            'email'     => $resetRecord['email'],
        ]);
    }

    public function resetPassword(): void
    {
        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $token = trim((string) $this->input('token', ''));
        $password = (string) $this->input('password', '');
        $passwordConfirmation = (string) $this->input('password_confirmation', '');

        if (empty($token)) {
            $this->flash('error', __('auth.invalid_token'));
            redirect('forgot-password');
            return;
        }

        $db = Database::getInstance();
        $stmt = $db->prepare("
            SELECT * FROM password_resets 
            WHERE token = ? AND used_at IS NULL AND expires_at > NOW() 
            LIMIT 1
        ");
        $stmt->execute([$token]);
        $resetRecord = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$resetRecord) {
            $this->flash('error', __('auth.invalid_token'));
            redirect('forgot-password');
            return;
        }

        // Password validation
        $minLength = (int) company_setting('password_min_length', '6');
        if ($minLength < 4) $minLength = 6;
        if (strlen($password) < $minLength) {
            $this->flash('error', __('auth.password_too_short') ?: "Şifre en az {$minLength} karakter olmalıdır.");
            redirect('reset-password/' . $token);
            return;
        }

        if ($password !== $passwordConfirmation) {
            $this->flash('error', __('auth.passwords_not_match'));
            redirect('reset-password/' . $token);
            return;
        }

        if (company_setting('password_require_case_num', '0') === '1') {
            if (!preg_match('/[A-Z]/', $password) || !preg_match('/[0-9]/', $password)) {
                $this->flash('error', __('auth.password_requires_case_num'));
                redirect('reset-password/' . $token);
                return;
            }
        }

        // Find user by reset record email
        $userModel = new User();
        $user = $userModel->findByEmailGlobal($resetRecord['email']);
        if (!$user) {
            $this->flash('error', __('auth.invalid_token'));
            redirect('forgot-password');
            return;
        }

        // Update password hash
        $userModel->updatePassword((int) $user['id'], $password);

        // Mark token as used
        $updateStmt = $db->prepare("UPDATE password_resets SET used_at = NOW() WHERE id = ?");
        $updateStmt->execute([(int) $resetRecord['id']]);

        $this->flash('success', __('auth.password_reset_success'));
        redirect('login');
    }

    /**
     * Redirect to Google OAuth2 or trigger instant Gmail sign-in
     */
    public function redirectToGoogle(): void
    {
        if (Auth::check()) {
            redirect('dashboard');
            return;
        }

        $clientId = company_setting('google_client_id') ?: (getenv('GOOGLE_CLIENT_ID') ?: '');
        if (!empty($clientId)) {
            $redirectUri = url('auth/google/callback');
            $state = bin2hex(random_bytes(16));
            $_SESSION['google_oauth_state'] = $state;

            $params = http_build_query([
                'client_id'     => $clientId,
                'redirect_uri'  => $redirectUri,
                'response_type' => 'code',
                'scope'         => 'openid email profile',
                'state'         => $state,
                'prompt'        => 'select_account',
            ]);

            header('Location: https://accounts.google.com/o/oauth2/v2/auth?' . $params);
            exit;
        }

        // If OAuth client ID is not configured, redirect to login with instant Google modal trigger
        redirect('login?google=1');
    }

    /**
     * Handle OAuth2 Callback from Google
     */
    public function handleGoogleCallback(): void
    {
        if (Auth::check()) {
            redirect('dashboard');
            return;
        }

        $code = $_GET['code'] ?? null;
        $state = $_GET['state'] ?? null;
        $savedState = $_SESSION['google_oauth_state'] ?? null;
        unset($_SESSION['google_oauth_state']);

        $clientId = company_setting('google_client_id') ?: (getenv('GOOGLE_CLIENT_ID') ?: '');
        $clientSecret = company_setting('google_client_secret') ?: (getenv('GOOGLE_CLIENT_SECRET') ?: '');

        if (!$code || empty($clientId) || empty($clientSecret)) {
            $this->flash('error', __('auth.google_auth_failed'));
            redirect('login');
            return;
        }

        // Exchange code for token
        $tokenUrl = 'https://oauth2.googleapis.com/token';
        $postData = [
            'code'          => $code,
            'client_id'     => $clientId,
            'client_secret' => $clientSecret,
            'redirect_uri'  => url('auth/google/callback'),
            'grant_type'    => 'authorization_code',
        ];

        $ch = curl_init($tokenUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $res = curl_exec($ch);
        curl_close($ch);

        $tokenData = json_decode((string)$res, true);
        $accessToken = $tokenData['access_token'] ?? null;

        if (!$accessToken) {
            $this->flash('error', __('auth.google_auth_failed'));
            redirect('login');
            return;
        }

        // Fetch user profile
        $userinfoUrl = 'https://www.googleapis.com/oauth2/v3/userinfo';
        $ch = curl_init($userinfoUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $accessToken]);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $userinfoRes = curl_exec($ch);
        curl_close($ch);

        $profile = json_decode((string)$userinfoRes, true);
        if (empty($profile['email'])) {
            $this->flash('error', __('auth.google_auth_failed'));
            redirect('login');
            return;
        }

        $this->processGoogleUser([
            'email'      => $profile['email'],
            'google_id'  => $profile['sub'] ?? ('g_' . md5($profile['email'])),
            'first_name' => $profile['given_name'] ?? null,
            'last_name'  => $profile['family_name'] ?? null,
            'name'       => $profile['name'] ?? null,
            'picture'    => $profile['picture'] ?? null,
        ], true);
    }

    /**
     * Handle Instant Gmail Login & Automatic Registration
     */
    public function handleInstantGoogleLogin(): void
    {
        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        // In production, instant simulation without OAuth token verification is blocked
        if (defined('APP_ENV') && APP_ENV === 'production') {
            $this->flash('error', __('auth.oauth_required_in_production') ?? 'Google ile giriş için OAuth entegrasyonu gereklidir.');
            redirect('login');
            return;
        }

        $email = trim((string)$this->input('email', ''));
        $fullName = trim((string)$this->input('full_name', ''));

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->flash('error', __('auth.invalid_gmail'));
            redirect('login?google=1');
            return;
        }

        $googleId = 'gmail_' . md5(strtolower($email));

        $this->processGoogleUser([
            'email'      => $email,
            'google_id'  => $googleId,
            'name'       => $fullName ?: null,
        ], false);
    }

    /**
     * Process Google User: Login if exists, or Automatically Register in users & employees
     */
    private function processGoogleUser(array $data, bool $isOAuthVerified = true): void
    {
        $email = strtolower(trim($data['email']));
        $googleId = $data['google_id'] ?? ('g_' . md5($email));
        $avatar = $data['picture'] ?? null;

        $userModel = new User();
        $employeeModel = new Employee();

        // 1. Search for existing user by google_id or email
        $user = $userModel->findByGoogleId($googleId);
        if (!$user) {
            $user = $userModel->findByEmailGlobal($email);
        }

        $isNewUser = false;

        if ($user) {
            // Existing user
            // SECURITY: If not cryptographically verified via OAuth, require password to prevent account takeover
            if (!$isOAuthVerified) {
                $this->flash('error', __('auth.existing_account_login_password') ?? 'Bu e-posta adresiyle kayıtlı bir hesap mevcuttur. Lütfen şifrenizi girerek güvenli giriş yapınız.');
                redirect('login');
                return;
            }

            if (empty($user['is_active'])) {
                $this->flash('error', __('auth.account_inactive'));
                redirect('login');
                return;
            }

            // Update google_id if not set
            if (empty($user['google_id'])) {
                $userModel->updateGoogleId((int)$user['id'], $googleId);
            }
            if (!empty($avatar) && empty($user['avatar'])) {
                $userModel->updateAvatar((int)$user['id'], $avatar);
            }

            // Ensure employee record exists and is linked
            if (empty($user['employee_id'])) {
                $emp = $employeeModel->findByEmail($email, (int)($user['company_id'] ?: 1));
                if ($emp) {
                    $userModel->setEmployeeId((int)$user['id'], (int)$emp['id']);
                    $employeeModel->setUserId((int)$emp['id'], (int)$user['id']);
                    $user['employee_id'] = $emp['id'];
                }
            }
        } else {
            // 2. AUTOMATIC REGISTRATION
            $isNewUser = true;
            $companyId = 1; // Default primary company

            // Determine first and last name
            $firstName = trim($data['first_name'] ?? '');
            $lastName = trim($data['last_name'] ?? '');

            if ($firstName === '' && !empty($data['name'])) {
                $parts = explode(' ', trim($data['name']), 2);
                $firstName = $parts[0] ?? '';
                $lastName = $parts[1] ?? '';
            }

            if ($firstName === '') {
                // Parse from email prefix (e.g. john.doe@gmail.com -> John Doe)
                $prefix = explode('@', $email)[0];
                $parts = preg_split('/[\._\-+]/', $prefix);
                $firstName = ucfirst(strtolower($parts[0] ?? 'Google'));
                $lastName = isset($parts[1]) ? ucfirst(strtolower($parts[1])) : 'User';
            }
            if ($lastName === '') {
                $lastName = 'User';
            }

            // Generate unique employee code: e.g. EMP-XXXXX
            $employeeCode = 'EMP-' . strtoupper(substr(uniqid(), -5));

            // Check if employee record already exists with this email
            $existingEmp = $employeeModel->findByEmail($email, $companyId);
            if ($existingEmp) {
                $empId = (int)$existingEmp['id'];
                $companyId = (int)($existingEmp['company_id'] ?: 1);
            } else {
                // Insert employee
                $empId = $employeeModel->create([
                    'company_id'      => $companyId,
                    'first_name'      => $firstName,
                    'last_name'       => $lastName,
                    'email'           => $email,
                    'employee_code'   => $employeeCode,
                    'status'          => 'active',
                    'employment_type' => 'full_time',
                    'hire_date'       => date('Y-m-d'),
                    'photo'           => $avatar,
                ]);
            }

            $sysDef = function_exists('system_default_language') ? system_default_language() : 'tr';
            // Create user record
            $userId = $userModel->create([
                'company_id'          => $companyId,
                'employee_id'         => $empId,
                'email'               => $email,
                'password_hash'       => password_hash(bin2hex(random_bytes(16)), PASSWORD_BCRYPT),
                'role'                => 'employee',
                'language'            => $sysDef,
                'has_custom_language' => 0,
                'avatar'              => $avatar,
                'google_id'           => $googleId,
                'is_active'           => 1,
            ]);

            // Link employee to user
            $employeeModel->setUserId($empId, $userId);

            // Fetch newly created user
            $user = $userModel->findGlobal($userId);
        }

        // Reset throttle session if any
        $throttleKey = 'login_throttle_' . md5(strtolower($email));
        if (isset($_SESSION[$throttleKey])) {
            unset($_SESSION[$throttleKey]);
        }

        // Log the user in
        Auth::login($user);
        $userModel->updateLastLogin((int)$user['id']);

        if ($isNewUser) {
            $this->flash('success', __('auth.google_register_success'));
        } else {
            $this->flash('success', __('auth.google_login_success'));
        }

        $intended = $_SESSION['_intended_url'] ?? null;
        unset($_SESSION['_intended_url']);

        if ($intended && !str_contains($intended, 'login') && !str_contains($intended, 'logout')) {
            header('Location: ' . $intended);
            exit;
        }

        redirect('dashboard');
    }
}
