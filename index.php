<?php
/**
 * HR Management System
 * Entry Point / Front Controller
 * Developed by Islam Turfent islamturfent@gmail.com or helybar@yahoo.com
 */

define('ROOT', __DIR__);
define('APP_START', microtime(true));
define('APP_VERSION', '1.0.0');

// Automatic redirect to Web Installer if not installed yet
if (!file_exists(ROOT . '/storage/installed') && file_exists(ROOT . '/install/index.php')) {
    $scriptDir = rtrim(str_replace('/index.php', '', $_SERVER['SCRIPT_NAME'] ?? ''), '/');
    header('Location: ' . $scriptDir . '/install/');
    exit;
}

// Load helpers first (functions available globally)
require_once ROOT . '/app/core/helpers.php';

// Load configuration
require_once ROOT . '/config/app.php';
require_once ROOT . '/config/database.php';

// Error reporting (secure defaults for production)
if (defined('APP_ENV') && APP_ENV === 'production') {
    error_reporting(0);
    ini_set('display_errors', '0');
    ini_set('display_startup_errors', '0');
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
}

// Global HTTP Security Headers
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: strict-origin-when-cross-origin');

// Start session with secure cookie parameters
if (session_status() === PHP_SESSION_NONE) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443)
        || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');

    session_name(SESSION_NAME);
    session_set_cookie_params([
        'lifetime' => defined('SESSION_LIFETIME') ? SESSION_LIFETIME : 86400,
        'path'     => '/',
        'domain'   => '',
        'secure'   => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// Load core classes
require_once ROOT . '/app/core/Database.php';
require_once ROOT . '/app/core/Model.php';
require_once ROOT . '/app/core/Controller.php';
require_once ROOT . '/app/core/Auth.php';
require_once ROOT . '/app/core/Lang.php';
require_once ROOT . '/app/core/Validator.php';
require_once ROOT . '/app/core/App.php';

// Load middleware
require_once ROOT . '/app/middleware/AuthMiddleware.php';
require_once ROOT . '/app/middleware/RoleMiddleware.php';

// Initialize language system
Lang::init();

// Create application and load routes
$app = new App();
require_once ROOT . '/config/routes.php';

// Run the application
$app->run();
