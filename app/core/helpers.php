<?php
/**
 * Global Helper Functions
 * Loaded before everything else. Pure utility functions.
 * Developed by Islam Turfent islamturfent@gmail.com or helybar@yahoo.com
 */

// ── HTML / Output ────────────────────────────────────────────────────────────

/** HTML-escape a string */
function e(mixed $value): string
{
    if (is_array($value)) {
        return implode(', ', array_map(fn($item) => e($item), $value));
    }
    if (is_object($value)) {
        if (method_exists($value, '__toString')) {
            $value = (string) $value;
        } else {
            $value = json_encode($value);
        }
    }
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Generate a URL relative to APP_URL */
function url(string $path = ''): string
{
    return rtrim(APP_URL, '/') . '/' . ltrim($path, '/');
}

/** Generate a URL to a public asset */
function asset(string $path): string
{
    return url('public/' . ltrim($path, '/'));
}

/** Dump a value for debugging and stop execution */
function dd(mixed ...$values): never
{
    foreach ($values as $v) {
        echo '<pre style="background:#1e1e2e;color:#cdd6f4;padding:1rem;border-radius:8px;overflow:auto;margin:8px 0">';
        echo e(print_r($v, true));
        echo '</pre>';
    }
    exit;
}

// ── Redirect / URL ───────────────────────────────────────────────────────────

/** Redirect to a URL (relative to APP_URL) and stop execution */
function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

/** Go back to the previous page */
function back(): never
{
    header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? url('dashboard')));
    exit;
}

// ── Flash messages ───────────────────────────────────────────────────────────

/** Store a flash message */
function flash(string $type, string $message): void
{
    $_SESSION['flash'][$type][] = $message;
}

/** Retrieve and clear flash messages of a type */
function get_flash(string $type): array
{
    $msgs = $_SESSION['flash'][$type] ?? [];
    unset($_SESSION['flash'][$type]);
    if (!is_array($msgs)) {
        return ($msgs !== '' && $msgs !== null) ? [(string) $msgs] : [];
    }
    return $msgs;
}

/** Retrieve the first flash message of a type or null */
function first_flash(string $type): ?string
{
    $msgs = get_flash($type);
    return $msgs[0] ?? null;
}

// ── Strings ───────────────────────────────────────────────────────────────────

/** Truncate a string to $maxLen, appending $ellipsis if truncated */
function str_truncate(string $str, int $maxLen, string $ellipsis = '…'): string
{
    if (mb_strlen($str) <= $maxLen) return $str;
    return mb_substr($str, 0, $maxLen) . $ellipsis;
}

/** Convert a string to a URL-friendly slug */
function slugify(string $str): string
{
    $str = mb_strtolower(trim($str));
    $str = preg_replace('/[^a-z0-9\s-]/', '', $str);
    $str = preg_replace('/[\s-]+/', '-', $str);
    return trim($str, '-');
}

/** Generate a random alphanumeric token */
function generate_token(int $length = 32): string
{
    return bin2hex(random_bytes($length / 2));
}

// ── Dates ────────────────────────────────────────────────────────────────────

/** Format a date string or timestamp */
function format_date(mixed $date, string $format = DATE_FORMAT): string
{
    if (!$date) return '—';
    $ts = is_numeric($date) ? (int) $date : strtotime((string) $date);
    return $ts ? date($format, $ts) : '—';
}

/** Format a datetime */
function format_datetime(mixed $date): string
{
    return format_date($date, DATETIME_FORMAT);
}

/** Calculate the number of working days between two dates (Mon–Fri) */
function working_days(string $start, string $end): int
{
    $startTs = strtotime($start);
    $endTs   = strtotime($end);
    if ($startTs > $endTs) return 0;

    $days = 0;
    $current = $startTs;
    while ($current <= $endTs) {
        $dow = (int) date('N', $current); // 1=Mon … 7=Sun
        if ($dow <= 5) $days++;
        $current = strtotime('+1 day', $current);
    }
    return $days;
}

/** Return "x days ago" / "just now" human-readable diff */
function time_ago(string $datetime): string
{
    $diff = time() - strtotime($datetime);
    if ($diff < 60)   return 'just now';
    if ($diff < 3600) return (int)($diff / 60) . ' min ago';
    if ($diff < 86400) return (int)($diff / 3600) . ' hr ago';
    if ($diff < 604800) return (int)($diff / 86400) . ' days ago';
    return format_date($datetime);
}

// ── Numbers ───────────────────────────────────────────────────────────────────

/** Format a number as currency */
function format_currency(float $amount, string $currency = 'USD'): string
{
    return $currency . ' ' . number_format($amount, 2);
}

/** Clamp a number between min and max */
function clamp(float $value, float $min, float $max): float
{
    return max($min, min($max, $value));
}

// ── Arrays ────────────────────────────────────────────────────────────────────

/** Return a value from a nested array using dot notation */
function array_get(array $array, string $key, mixed $default = null): mixed
{
    foreach (explode('.', $key) as $segment) {
        if (!is_array($array) || !array_key_exists($segment, $array)) {
            return $default;
        }
        $array = $array[$segment];
    }
    return $array;
}

// ── Security ─────────────────────────────────────────────────────────────────

/** Generate a CSRF token and store in session */
function csrf_token(): string
{
    if (empty($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf_token'];
}

/** Render a hidden CSRF input field */
function csrf_field(): string
{
    return '<input type="hidden" name="_csrf_token" value="' . csrf_token() . '">';
}

/** Verify the CSRF token from POST, headers, or JSON payload */
function verify_csrf(): bool
{
    $token = $_POST['_csrf_token']
        ?? $_SERVER['HTTP_X_CSRF_TOKEN']
        ?? $_SERVER['HTTP_X_XSRF_TOKEN']
        ?? null;

    if ($token === null) {
        $raw = @file_get_contents('php://input');
        if ($raw) {
            $json = json_decode($raw, true);
            if (is_array($json) && !empty($json['_csrf_token'])) {
                $token = $json['_csrf_token'];
            }
        }
    }

    if (!is_string($token) || $token === '') {
        return false;
    }

    return hash_equals(csrf_token(), $token);
}

/** Assert valid CSRF token, abort with 403 if invalid */
function csrf_check(): void
{
    if (!verify_csrf()) {
        http_response_code(403);
        $errFile = ROOT . '/views/errors/403.php';
        if (file_exists($errFile)) {
            require $errFile;
        } else {
            echo '<h1>403 Forbidden</h1><p>Invalid or expired CSRF token. Please refresh the page.</p>';
        }
        exit;
    }
}

/** Sanitize CSV cell values to prevent CSV Formula Injection (CWE-1236) */
function sanitize_csv_cell(mixed $val): string
{
    $str = (string)($val ?? '');
    if ($str !== '' && in_array($str[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
        return "'" . $str;
    }
    return $str;
}

/** Sanitize an entire row for CSV output */
function sanitize_csv_row(array $row): array
{
    return array_map(function($val) {
        if (is_int($val) || is_float($val)) return $val;
        return sanitize_csv_cell($val);
    }, $row);
}

/** Render a hidden method-override field (for PUT/DELETE via HTML forms) */
function method_field(string $method): string
{
    return '<input type="hidden" name="_method" value="' . strtoupper($method) . '">';
}

// ── Pagination HTML ───────────────────────────────────────────────────────────

/** Render simple pagination links */
function pagination(array $paginator, string $baseUrl): string
{
    if ($paginator['last_page'] <= 1) return '';

    $html  = '<nav class="flex items-center gap-1">';
    $current = $paginator['current_page'];
    $last    = $paginator['last_page'];

    for ($p = 1; $p <= $last; $p++) {
        $active = $p === $current
            ? 'bg-blue-600 text-white'
            : 'bg-white text-gray-700 hover:bg-gray-100';
        $separator = str_contains($baseUrl, '?') ? '&' : '?';
        $html .= "<a href=\"{$baseUrl}{$separator}page={$p}\" "
               . "class=\"px-3 py-1.5 rounded-md text-sm border {$active}\">{$p}</a>";
    }

    $html .= '</nav>';
    return $html;
}

// ── Role badge ────────────────────────────────────────────────────────────────

/** Return a coloured Tailwind badge for a role string */
function role_badge(string $role): string
{
    static $rolesCache = null;
    if ($rolesCache === null) {
        $rolesCache = [];
        if (class_exists('Role') || file_exists(ROOT . '/app/models/Role.php')) {
            require_once ROOT . '/app/models/Role.php';
            try {
                $rModel = new Role();
                $all = $rModel->allRoles();
                foreach ($all as $r) {
                    $rolesCache[$r['slug']] = [
                        'name' => $r['name'],
                        'color' => $r['color'] ?? 'gray'
                    ];
                }
            } catch (\Throwable $e) {
                // Ignore fallback to defaults
            }
        }
    }

    $colorMap = [
        'purple' => 'bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-300',
        'blue'   => 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300',
        'green'  => 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300',
        'yellow' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-300',
        'amber'  => 'bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-300',
        'red'    => 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300',
        'rose'   => 'bg-rose-100 text-rose-800 dark:bg-rose-900/30 dark:text-rose-300',
        'indigo' => 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900/30 dark:text-indigo-300',
        'cyan'   => 'bg-cyan-100 text-cyan-800 dark:bg-cyan-900/30 dark:text-cyan-300',
        'teal'   => 'bg-teal-100 text-teal-800 dark:bg-teal-900/30 dark:text-teal-300',
        'gray'   => 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300',
    ];

    $label = null;
    $colorKey = 'gray';

    if (isset($rolesCache[$role])) {
        $label = $rolesCache[$role]['name'];
        $colorKey = $rolesCache[$role]['color'];
    }

    if (!$label) {
        $staticLabels = [
            'super_admin'         => 'Super Admin',
            'company_admin'       => 'Company Admin',
            'hr_manager'          => 'HR Manager',
            'department_manager'  => 'Dept Manager',
            'employee'            => 'Employee',
        ];
        $label = $staticLabels[$role] ?? ucwords(str_replace('_', ' ', $role));
        $staticColors = [
            'super_admin'         => 'purple',
            'company_admin'       => 'blue',
            'hr_manager'          => 'green',
            'department_manager'  => 'yellow',
            'employee'            => 'gray',
        ];
        $colorKey = $staticColors[$role] ?? 'gray';
    }

    $cls = $colorMap[$colorKey] ?? 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300';
    $labelEsc = htmlspecialchars($label, ENT_QUOTES, 'UTF-8');
    return "<span class=\"inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {$cls}\">{$labelEsc}</span>";
}

/** Return a coloured badge for a status string */
function status_badge(string $status): string
{
    $map = [
        'active'      => 'bg-green-100 text-green-800',
        'inactive'    => 'bg-gray-100 text-gray-600',
        'pending'     => 'bg-yellow-100 text-yellow-800',
        'approved'    => 'bg-green-100 text-green-800',
        'rejected'    => 'bg-red-100 text-red-800',
        'cancelled'   => 'bg-gray-100 text-gray-500',
        'present'     => 'bg-green-100 text-green-800',
        'absent'      => 'bg-red-100 text-red-800',
        'late'        => 'bg-orange-100 text-orange-800',
        'terminated'  => 'bg-red-100 text-red-800',
        'open'        => 'bg-green-100 text-green-800',
        'closed'      => 'bg-gray-100 text-gray-600',
        'draft'       => 'bg-blue-100 text-blue-800',
        'completed'   => 'bg-green-100 text-green-800',
        'paid'        => 'bg-teal-100 text-teal-800',
        'hired'       => 'bg-green-100 text-green-800',
    ];
    $cls   = $map[$status] ?? 'bg-gray-100 text-gray-600';
    $label = ucfirst(str_replace('_', ' ', $status));
    return "<span class=\"inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {$cls}\">{$label}</span>";
}

/** Return profile avatar URL or a dynamic initials avatar */
function avatar_url(?string $avatar, string $name = 'User'): string
{
    if (!empty($avatar)) {
        if (str_starts_with($avatar, 'http://') || str_starts_with($avatar, 'https://')) {
            return $avatar;
        }
        return url('public/uploads/avatars/' . rawurlencode(basename($avatar)));
    }

    // Offline-safe initials avatar (inline SVG data URI, no external service)
    $parts    = preg_split('/[\s@._-]+/u', trim($name), -1, PREG_SPLIT_NO_EMPTY) ?: ['U'];
    $initials = mb_strtoupper(mb_substr($parts[0], 0, 1) . (isset($parts[1]) ? mb_substr($parts[1], 0, 1) : ''));
    $palette  = ['#2563eb', '#7c3aed', '#059669', '#d97706', '#dc2626', '#0891b2', '#db2777', '#4f46e5'];
    $color    = $palette[abs(crc32($name)) % count($palette)];

    $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="160" height="160" viewBox="0 0 160 160">'
         . '<rect width="160" height="160" fill="' . $color . '"/>'
         . '<text x="50%" y="50%" dy=".35em" text-anchor="middle" font-family="Inter,Arial,sans-serif" '
         . 'font-size="64" font-weight="700" fill="#ffffff">' . htmlspecialchars($initials, ENT_QUOTES, 'UTF-8') . '</text></svg>';

    return 'data:image/svg+xml;base64,' . base64_encode($svg);
}

/**
 * Handle an optional avatar upload.
 * Returns: new filename on success, null if no file was sent, false on validation error.
 */
function upload_avatar(string $field, string $prefix = 'avatar'): string|null|false
{
    if (empty($_FILES[$field]) || ($_FILES[$field]['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null; // optional — nothing uploaded
    }

    $file = $_FILES[$field];
    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > MAX_FILE_SIZE) {
        return false;
    }

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $extensions = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif',
    ];
    if (!isset($extensions[$mime]) || @getimagesize($file['tmp_name']) === false) {
        return false;
    }

    $dir = UPLOAD_PATH . '/avatars';
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }

    $filename = $prefix . '_' . bin2hex(random_bytes(8)) . '.' . $extensions[$mime];
    return move_uploaded_file($file['tmp_name'], $dir . '/' . $filename) ? $filename : false;
}

/** Delete a previously uploaded avatar file (ignores external URLs) */
function delete_avatar_file(?string $filename): void
{
    if (empty($filename) || str_contains($filename, '://')) return;
    $path = UPLOAD_PATH . '/avatars/' . basename($filename);
    if (is_file($path)) {
        @unlink($path);
    }
}

/** Return company logo URL or null */
function company_logo_url(?string $logo): ?string
{
    if (empty($logo)) {
        return null;
    }
    if (str_starts_with($logo, 'http://') || str_starts_with($logo, 'https://') || str_starts_with($logo, 'data:')) {
        return $logo;
    }
    return url('public/uploads/logos/' . rawurlencode(basename($logo)));
}

/**
 * Handle company logo upload.
 * Returns: new filename on success, null if no file was sent, false on validation error.
 */
function upload_company_logo(string $field = 'logo'): string|null|false
{
    if (empty($_FILES[$field]) || ($_FILES[$field]['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    $file = $_FILES[$field];
    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > (MAX_FILE_SIZE * 2)) {
        return false;
    }

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $extensions = [
        'image/jpeg'    => 'jpg',
        'image/png'     => 'png',
        'image/webp'    => 'webp',
        'image/svg+xml' => 'svg',
    ];
    if (!isset($extensions[$mime])) {
        return false;
    }

    $dir = UPLOAD_PATH . '/logos';
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }

    $filename = 'logo_' . bin2hex(random_bytes(8)) . '.' . $extensions[$mime];
    return move_uploaded_file($file['tmp_name'], $dir . '/' . $filename) ? $filename : false;
}

/** Delete a previously uploaded company logo file */
function delete_company_logo_file(?string $filename): void
{
    if (empty($filename) || str_contains($filename, '://')) return;
    $path = UPLOAD_PATH . '/logos/' . basename($filename);
    if (is_file($path)) {
        @unlink($path);
    }
}

/** Return company favicon URL or fallback default icon URL */
function company_favicon_url(?string $favicon = null): string
{
    if (empty($favicon)) {
        $company = Auth::company();
        if (!$company && class_exists('Company')) {
            try {
                $cModel = new Company();
                $company = $cModel->find(1);
            } catch (\Throwable $e) {}
        }
        $favicon = $company['favicon'] ?? null;
    }

    if (!empty($favicon)) {
        if (str_starts_with($favicon, 'http://') || str_starts_with($favicon, 'https://') || str_starts_with($favicon, 'data:')) {
            return $favicon;
        }
        $path = UPLOAD_PATH . '/favicons/' . basename($favicon);
        if (is_file($path)) {
            return url('public/uploads/favicons/' . rawurlencode(basename($favicon)));
        }
    }

    return url('public/icons/icon-192.png');
}

/**
 * Handle company favicon upload.
 * Returns: new filename on success, null if no file was sent, false on validation error.
 */
function upload_company_favicon(string $field = 'favicon'): string|null|false
{
    if (empty($_FILES[$field]) || ($_FILES[$field]['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    $file = $_FILES[$field];
    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > (2 * 1024 * 1024)) {
        return false;
    }

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $extensions = [
        'image/x-icon'                => 'ico',
        'image/vnd.microsoft.icon'    => 'ico',
        'image/png'                   => 'png',
        'image/jpeg'                  => 'jpg',
        'image/webp'                  => 'webp',
        'image/svg+xml'               => 'svg',
        'image/gif'                   => 'gif',
    ];
    $origExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $ext = $extensions[$mime] ?? ($origExt === 'ico' ? 'ico' : null);

    if (!$ext) {
        return false;
    }

    $dir = UPLOAD_PATH . '/favicons';
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }

    $filename = 'favicon_' . bin2hex(random_bytes(8)) . '.' . $ext;
    return move_uploaded_file($file['tmp_name'], $dir . '/' . $filename) ? $filename : false;
}

/** Delete a previously uploaded company favicon file */
function delete_company_favicon_file(?string $filename): void
{
    if (empty($filename) || str_contains($filename, '://')) return;
    $path = UPLOAD_PATH . '/favicons/' . basename($filename);
    if (is_file($path)) {
        @unlink($path);
    }
}

/** Get a company setting value with in-memory caching */
function company_setting(string $key, ?string $default = null): ?string
{
    static $cache = null;
    if ($cache === null) {
        if (!class_exists('Setting')) {
            require_once ROOT . '/app/models/Setting.php';
        }
        try {
            $model = new Setting();
            $cache = $model->getAll();
        } catch (\Throwable $e) {
            $cache = [];
        }
    }
    return $cache[$key] ?? $default;
}

/** Alias for company_setting */
function setting(string $key, ?string $default = null): ?string
{
    return company_setting($key, $default);
}

/**
 * Get the global system default language selected by Super Admin
 */
function system_default_language(?string $override = null): string
{
    static $default = null;
    if ($override !== null) {
        $default = $override;
        return $default;
    }
    if ($default !== null) {
        return $default;
    }

    try {
        if (class_exists('Database')) {
            $db = Database::getInstance();
            // 1. Check settings table
            $stmt = $db->query("SELECT value FROM settings WHERE `key` = 'default_language' AND value != '' LIMIT 1");
            $val = $stmt ? $stmt->fetchColumn() : false;
            if ($val && defined('APP_LANGUAGES') && array_key_exists((string)$val, APP_LANGUAGES)) {
                $default = (string)$val;
                return $default;
            }

            // 2. Check companies table
            $stmt2 = $db->query("SELECT default_language FROM companies WHERE default_language IS NOT NULL AND default_language != '' ORDER BY id ASC LIMIT 1");
            $cVal = $stmt2 ? $stmt2->fetchColumn() : false;
            if ($cVal && defined('APP_LANGUAGES') && array_key_exists((string)$cVal, APP_LANGUAGES)) {
                $default = (string)$cVal;
                return $default;
            }
        }
    } catch (\Throwable $e) {
        // Fallback
    }

    $default = defined('APP_DEFAULT_LANG') ? APP_DEFAULT_LANG : 'tr';
    return $default;
}

/**
 * Return national flag SVG element or emoji emblem for a language code.
 */
function language_flag(string $code, bool $asHtml = true): string
{
    $clean = strtolower(trim($code));
    if ($asHtml) {
        $flagFile = ROOT . '/public/images/flags/' . $clean . '.svg';
        if (file_exists($flagFile)) {
            $url = asset('images/flags/' . $clean . '.svg');
            return '<img src="' . e($url) . '" alt="' . e($clean) . '" class="w-5 h-3.5 object-cover rounded-[2px] shadow-xs shrink-0 inline-block align-middle border border-slate-300/60 dark:border-slate-600/60 pointer-events-none" loading="lazy">';
        }
    }

    static $flags = [
        'tr'  => '🇹🇷',
        'en'  => '🇬🇧',
        'kur' => '☀️',
        'de'  => '🇩🇪',
        'fr'  => '🇫🇷',
        'es'  => '🇪🇸',
        'it'  => '🇮🇹',
        'pt'  => '🇵🇹',
        'nl'  => '🇳🇱',
        'pl'  => '🇵🇱',
        'cs'  => '🇨🇿',
        'ru'  => '🇷🇺',
        'ar'  => '🇸🇦',
        'zh'  => '🇨🇳',
        'ja'  => '🇯🇵',
        'ko'  => '🇰🇷',
        'hi'  => '🇮🇳',
        'fa'  => '🇮🇷',
        'id'  => '🇮🇩',
        'ro'  => '🇷🇴',
        'sv'  => '🇸🇪',
        'da'  => '🇩🇰',
        'fi'  => '🇫🇮',
        'uk'  => '🇺🇦',
        'az'  => '🇦🇿',
    ];
    return $flags[$clean] ?? '🌐';
}

/**
 * Return short 2-letter uppercase display code for a language code (e.g. kur -> KU, en -> EN).
 */
function language_short_code(string $code): string
{
    $c = strtolower(trim($code));
    if ($c === 'kur') {
        return 'KU';
    }
    return strtoupper(substr($c, 0, 2));
}

/**
 * Format a social media handle or URL into a clean, clickable destination URL.
 */
function format_social_url(string $platform, ?string $value): string
{
    $val = trim((string)$value);
    if ($val === '') {
        return '';
    }
    if (str_starts_with($val, 'http://') || str_starts_with($val, 'https://')) {
        return $val;
    }
    $val = ltrim($val, '@');
    return match ($platform) {
        'linkedin'  => str_starts_with($val, 'linkedin.com') ? 'https://' . $val : 'https://www.linkedin.com/in/' . $val,
        'github'    => str_starts_with($val, 'github.com') ? 'https://' . $val : 'https://github.com/' . $val,
        'twitter'   => (str_starts_with($val, 'x.com') || str_starts_with($val, 'twitter.com')) ? 'https://' . $val : 'https://x.com/' . $val,
        'instagram' => str_starts_with($val, 'instagram.com') ? 'https://' . $val : 'https://instagram.com/' . $val,
        default     => 'https://' . $val,
    };
}

/**
 * Return all standard PHP timezones grouped by geographical region with UTC offsets.
 */
function app_timezones(): array
{
    static $cached = null;
    if ($cached !== null) {
        return $cached;
    }
    $identifiers = DateTimeZone::listIdentifiers();
    $grouped = [];
    $now = new DateTime('now', new DateTimeZone('UTC'));
    foreach ($identifiers as $tz) {
        $parts = explode('/', $tz, 2);
        $region = count($parts) > 1 ? $parts[0] : 'General';
        try {
            $d = new DateTimeZone($tz);
            $offsetSec = $d->getOffset($now);
            $hours = intdiv($offsetSec, 3600);
            $mins = abs(intdiv($offsetSec % 3600, 60));
            $sign = $hours >= 0 ? '+' : '-';
            $offsetStr = sprintf('UTC%s%02d:%02d', $sign, abs($hours), $mins);
        } catch (\Throwable $e) {
            $offsetStr = 'UTC';
        }
        $grouped[$region][$tz] = "{$tz} ({$offsetStr})";
    }
    return $cached = $grouped;
}

/**
 * Return comprehensive ISO 4217 world currencies list.
 */
function app_currencies(): array
{
    static $currencies = [
        'TRY' => 'TRY (₺ - Turkish Lira)',
        'USD' => 'USD ($ - US Dollar)',
        'EUR' => 'EUR (€ - Euro)',
        'GBP' => 'GBP (£ - British Pound)',
        'JPY' => 'JPY (¥ - Japanese Yen)',
        'CHF' => 'CHF (CHF - Swiss Franc)',
        'CAD' => 'CAD ($ - Canadian Dollar)',
        'AUD' => 'AUD ($ - Australian Dollar)',
        'CNY' => 'CNY (¥ - Chinese Yuan)',
        'AED' => 'AED (د.إ - UAE Dirham)',
        'AFN' => 'AFN (؋ - Afghan Afghani)',
        'ALL' => 'ALL (L - Albanian Lek)',
        'AMD' => 'AMD (֏ - Armenian Dram)',
        'ANG' => 'ANG (ƒ - Netherlands Antillean Guilder)',
        'AOA' => 'AOA (Kz - Angolan Kwanza)',
        'ARS' => 'ARS ($ - Argentine Peso)',
        'AWG' => 'AWG (ƒ - Aruban Florin)',
        'AZN' => 'AZN (₼ - Azerbaijani Manat)',
        'BAM' => 'BAM (KM - Bosnia-Herzegovina Convertible Mark)',
        'BBD' => 'BBD ($ - Barbadian Dollar)',
        'BDT' => 'BDT (৳ - Bangladeshi Taka)',
        'BGN' => 'BGN (лв - Bulgarian Lev)',
        'BHD' => 'BHD (.د.ب - Bahraini Dinar)',
        'BIF' => 'BIF (FBu - Burundian Franc)',
        'BMD' => 'BMD ($ - Bermudan Dollar)',
        'BND' => 'BND ($ - Brunei Dollar)',
        'BOB' => 'BOB (Bs. - Bolivian Boliviano)',
        'BRL' => 'BRL (R$ - Brazilian Real)',
        'BSD' => 'BSD ($ - Bahamian Dollar)',
        'BTN' => 'BTN (Nu. - Bhutanese Ngultrum)',
        'BWP' => 'BWP (P - Botswanan Pula)',
        'BYN' => 'BYN (Br - Belarusian Ruble)',
        'BZD' => 'BZD ($ - Belize Dollar)',
        'CDF' => 'CDF (FC - Congolese Franc)',
        'CLP' => 'CLP ($ - Chilean Peso)',
        'COP' => 'COP ($ - Colombian Peso)',
        'CRC' => 'CRC (₡ - Costa Rican Colón)',
        'CUC' => 'CUC ($ - Cuban Convertible Peso)',
        'CUP' => 'CUP ($ - Cuban Peso)',
        'CVE' => 'CVE ($ - Cape Verdean Escudo)',
        'CZK' => 'CZK (Kč - Czech Koruna)',
        'DJF' => 'DJF (Fdj - Djiboutian Franc)',
        'DKK' => 'DKK (kr - Danish Krone)',
        'DOP' => 'DOP ($ - Dominican Peso)',
        'DZD' => 'DZD (د.ج - Algerian Dinar)',
        'EGP' => 'EGP (E£ - Egyptian Pound)',
        'ERN' => 'ERN (Nfk - Eritrean Nakfa)',
        'ETB' => 'ETB (Br - Ethiopian Birr)',
        'FJD' => 'FJD ($ - Fijian Dollar)',
        'FKP' => 'FKP (£ - Falkland Islands Pound)',
        'GEL' => 'GEL (₾ - Georgian Lari)',
        'GHS' => 'GHS (GH₵ - Ghanaian Cedi)',
        'GIP' => 'GIP (£ - Gibraltar Pound)',
        'GMD' => 'GMD (D - Gambian Dalasi)',
        'GNF' => 'GNF (FG - Guinean Franc)',
        'GTQ' => 'GTQ (Q - Guatemalan Quetzal)',
        'GYD' => 'GYD ($ - Guyanaese Dollar)',
        'HKD' => 'HKD ($ - Hong Kong Dollar)',
        'HNL' => 'HNL (L - Honduran Lempira)',
        'HRK' => 'HRK (kn - Croatian Kuna)',
        'HTG' => 'HTG (G - Haitian Gourde)',
        'HUF' => 'HUF (Ft - Hungarian Forint)',
        'IDR' => 'IDR (Rp - Indonesian Rupiah)',
        'ILS' => 'ILS (₪ - Israeli New Shekel)',
        'INR' => 'INR (₹ - Indian Rupee)',
        'IQD' => 'IQD (ع.د - Iraqi Dinar)',
        'IRR' => 'IRR (﷼ - Iranian Rial)',
        'ISK' => 'ISK (kr - Icelandic Króna)',
        'JMD' => 'JMD ($ - Jamaican Dollar)',
        'JOD' => 'JOD (JD - Jordanian Dinar)',
        'KES' => 'KES (KSh - Kenyan Shilling)',
        'KGS' => 'KGS (с - Kyrgystani Som)',
        'KHR' => 'KHR (៛ - Cambodian Riel)',
        'KMF' => 'KMF (CF - Comorian Franc)',
        'KPW' => 'KPW (₩ - North Korean Won)',
        'KRW' => 'KRW (₩ - South Korean Won)',
        'KWD' => 'KWD (KD - Kuwaiti Dinar)',
        'KYD' => 'KYD ($ - Cayman Islands Dollar)',
        'KZT' => 'KZT (₸ - Kazakhstani Tenge)',
        'LAK' => 'LAK (₭ - Laotian Kip)',
        'LBP' => 'LBP (L£ - Lebanese Pound)',
        'LKR' => 'LKR (Rs - Sri Lankan Rupee)',
        'LRD' => 'LRD ($ - Liberian Dollar)',
        'LSL' => 'LSL (L - Lesotho Loti)',
        'LYD' => 'LYD (LD - Libyan Dinar)',
        'MAD' => 'MAD (DH - Moroccan Dirham)',
        'MDL' => 'MDL (L - Moldovan Leu)',
        'MGA' => 'MGA (Ar - Malagasy Ariary)',
        'MKD' => 'MKD (ден - Macedonian Denar)',
        'MMK' => 'MMK (K - Myanmar Kyat)',
        'MNT' => 'MNT (₮ - Mongolian Tugrik)',
        'MOP' => 'MOP (MOP$ - Macanese Pataca)',
        'MRU' => 'MRU (UM - Mauritanian Ouguiya)',
        'MUR' => 'MUR (Rs - Mauritian Rupee)',
        'MVR' => 'MVR (Rf - Maldivian Rufiyaa)',
        'MWK' => 'MWK (MK - Malawian Kwacha)',
        'MXN' => 'MXN ($ - Mexican Peso)',
        'MYR' => 'MYR (RM - Malaysian Ringgit)',
        'MZN' => 'MZN (MT - Mozambican Metical)',
        'NAD' => 'NAD ($ - Namibian Dollar)',
        'NGN' => 'NGN (₦ - Nigerian Naira)',
        'NIO' => 'NIO (C$ - Nicaraguan Córdoba)',
        'NOK' => 'NOK (kr - Norwegian Krone)',
        'NPR' => 'NPR (Rs - Nepalese Rupee)',
        'NZD' => 'NZD ($ - New Zealand Dollar)',
        'OMR' => 'OMR (RO - Omani Rial)',
        'PAB' => 'PAB (B/. - Panamanian Balboa)',
        'PEN' => 'PEN (S/. - Peruvian Sol)',
        'PGK' => 'PGK (K - Papua New Guinean Kina)',
        'PHP' => 'PHP (₱ - Philippine Peso)',
        'PKR' => 'PKR (Rs - Pakistani Rupee)',
        'PLN' => 'PLN (zł - Polish Zloty)',
        'PYG' => 'PYG (₲ - Paraguayan Guarani)',
        'QAR' => 'QAR (QR - Qatari Rial)',
        'RON' => 'RON (lei - Romanian Leu)',
        'RSD' => 'RSD (дин. - Serbian Dinar)',
        'RUB' => 'RUB (₽ - Russian Ruble)',
        'RWF' => 'RWF (RF - Rwandan Franc)',
        'SAR' => 'SAR (SR - Saudi Riyal)',
        'SBD' => 'SBD ($ - Solomon Islands Dollar)',
        'SCR' => 'SCR (SR - Seychellois Rupee)',
        'SDG' => 'SDG (SDG - Sudanese Pound)',
        'SEK' => 'SEK (kr - Swedish Krona)',
        'SGD' => 'SGD ($ - Singapore Dollar)',
        'SHP' => 'SHP (£ - St. Helena Pound)',
        'SLL' => 'SLL (Le - Sierra Leonean Leone)',
        'SOS' => 'SOS (Sh.So. - Somali Shilling)',
        'SRD' => 'SRD ($ - Surinamese Dollar)',
        'SSP' => 'SSP (£ - South Sudanese Pound)',
        'STN' => 'STN (Db - São Tomé & Príncipe Dobra)',
        'SVC' => 'SVC (₡ - Salvadoran Colón)',
        'SYP' => 'SYP (LS - Syrian Pound)',
        'SZL' => 'SZL (E - Swazi Lilangeni)',
        'THB' => 'THB (฿ - Thai Baht)',
        'TJS' => 'TJS (SM - Tajikistani Somoni)',
        'TMT' => 'TMT (T - Turkmenistani Manat)',
        'TND' => 'TND (DT - Tunisian Dinar)',
        'TOP' => 'TOP (T$ - Tongan Paʻanga)',
        'TTD' => 'TTD ($ - Trinidad & Tobago Dollar)',
        'TWD' => 'TWD (NT$ - New Taiwan Dollar)',
        'TZS' => 'TZS (TSh - Tanzanian Shilling)',
        'UAH' => 'UAH (₴ - Ukrainian Hryvnia)',
        'UGX' => 'UGX (USh - Ugandan Shilling)',
        'UYU' => 'UYU ($ - Uruguayan Peso)',
        'UZS' => 'UZS (soʻm - Uzbekistani Som)',
        'VES' => 'VES (Bs. - Venezuelan Bolívar)',
        'VND' => 'VND (₫ - Vietnamese Dong)',
        'VUV' => 'VUV (VT - Vanuatu Vatu)',
        'WST' => 'WST (WS$ - Samoan Tala)',
        'XAF' => 'XAF (FCFA - Central African CFA Franc)',
        'XCD' => 'XCD ($ - East Caribbean Dollar)',
        'XOF' => 'XOF (CFA - West African CFA Franc)',
        'XPF' => 'XPF (₣ - CFP Franc)',
        'YER' => 'YER (﷼ - Yemeni Rial)',
        'ZAR' => 'ZAR (R - South African Rand)',
        'ZMW' => 'ZMW (ZK - Zambian Kwacha)',
        'ZWL' => 'ZWL ($ - Zimbabwean Dollar)',
    ];
    return $currencies;
}

/**
 * Return full list of countries ordered alphabetically in English, including Kurdistan.
 */
function app_countries(): array
{
    static $countries = [
        'Afghanistan',
        'Albania',
        'Algeria',
        'Andorra',
        'Angola',
        'Antigua and Barbuda',
        'Argentina',
        'Armenia',
        'Australia',
        'Austria',
        'Azerbaijan',
        'Bahamas',
        'Bahrain',
        'Bangladesh',
        'Barbados',
        'Belarus',
        'Belgium',
        'Belize',
        'Benin',
        'Bhutan',
        'Bolivia',
        'Bosnia and Herzegovina',
        'Botswana',
        'Brazil',
        'Brunei',
        'Bulgaria',
        'Burkina Faso',
        'Burundi',
        'Cabo Verde',
        'Cambodia',
        'Cameroon',
        'Canada',
        'Central African Republic',
        'Chad',
        'Chile',
        'China',
        'Colombia',
        'Comoros',
        'Congo (Brazzaville)',
        'Congo (Kinshasa)',
        'Costa Rica',
        'Croatia',
        'Cuba',
        'Cyprus',
        'Czech Republic',
        'Denmark',
        'Djibouti',
        'Dominica',
        'Dominican Republic',
        'East Timor',
        'Ecuador',
        'Egypt',
        'El Salvador',
        'Equatorial Guinea',
        'Eritrea',
        'Estonia',
        'Eswatini',
        'Ethiopia',
        'Fiji',
        'Finland',
        'France',
        'Gabon',
        'Gambia',
        'Georgia',
        'Germany',
        'Ghana',
        'Greece',
        'Grenada',
        'Guatemala',
        'Guinea',
        'Guinea-Bissau',
        'Guyana',
        'Haiti',
        'Honduras',
        'Hungary',
        'Iceland',
        'India',
        'Indonesia',
        'Iran',
        'Iraq',
        'Ireland',
        'Israel',
        'Italy',
        'Ivory Coast',
        'Jamaica',
        'Japan',
        'Jordan',
        'Kazakhstan',
        'Kenya',
        'Kiribati',
        'Korea, North',
        'Korea, South',
        'Kosovo',
        'Kurdistan',
        'Kuwait',
        'Kyrgyzstan',
        'Laos',
        'Latvia',
        'Lebanon',
        'Lesotho',
        'Liberia',
        'Libya',
        'Liechtenstein',
        'Lithuania',
        'Luxembourg',
        'Madagascar',
        'Malawi',
        'Malaysia',
        'Maldives',
        'Mali',
        'Malta',
        'Marshall Islands',
        'Mauritania',
        'Mauritius',
        'Mexico',
        'Micronesia',
        'Moldova',
        'Monaco',
        'Mongolia',
        'Montenegro',
        'Morocco',
        'Mozambique',
        'Myanmar',
        'Namibia',
        'Nauru',
        'Nepal',
        'Netherlands',
        'New Zealand',
        'Nicaragua',
        'Niger',
        'Nigeria',
        'North Macedonia',
        'Norway',
        'Oman',
        'Pakistan',
        'Palau',
        'Palestine',
        'Panama',
        'Papua New Guinea',
        'Paraguay',
        'Peru',
        'Philippines',
        'Poland',
        'Portugal',
        'Qatar',
        'Romania',
        'Russia',
        'Rwanda',
        'Saint Kitts and Nevis',
        'Saint Lucia',
        'Saint Vincent and the Grenadines',
        'Samoa',
        'San Marino',
        'Sao Tome and Principe',
        'Saudi Arabia',
        'Senegal',
        'Serbia',
        'Seychelles',
        'Sierra Leone',
        'Singapore',
        'Slovakia',
        'Slovenia',
        'Solomon Islands',
        'Somalia',
        'South Africa',
        'South Sudan',
        'Spain',
        'Sri Lanka',
        'Sudan',
        'Suriname',
        'Sweden',
        'Switzerland',
        'Syria',
        'Taiwan',
        'Tajikistan',
        'Tanzania',
        'Thailand',
        'Togo',
        'Tonga',
        'Trinidad and Tobago',
        'Tunisia',
        'Turkey',
        'Turkmenistan',
        'Tuvalu',
        'Uganda',
        'Ukraine',
        'United Arab Emirates',
        'United Kingdom',
        'United States',
        'Uruguay',
        'Uzbekistan',
        'Vanuatu',
        'Vatican City',
        'Venezuela',
        'Vietnam',
        'Yemen',
        'Zambia',
        'Zimbabwe',
    ];
    return $countries;
}


/**
 * Format a payroll period name dynamically in the currently active language.
 * Localizes standard names like "Payroll November 2026", "Eylül 2026 Bordrosu", etc.
 */
function format_payroll_period_name(array|object $period): string
{
    $p = (array) $period;
    $month = (int) ($p['month'] ?? 0);
    $year  = (int) ($p['year'] ?? 0);
    $rawName = trim((string)($p['name'] ?? ''));

    // Check if the period name follows a default pattern
    $isDefaultPattern = empty($rawName)
        || preg_match('/^(Payroll|Bordro)/i', $rawName)
        || preg_match('/(Payroll|Bordro|Bordrosu)$/i', $rawName)
        || preg_match('/^[A-Za-zçğıöşüÇĞİÖŞÜ\s]+\s+\d{4}\s*(Bordrosu|Payroll)?$/iu', $rawName);

    if ($month >= 1 && $month <= 12 && $year > 0 && ($isDefaultPattern || empty($rawName))) {
        $monthName = __('payroll.month_' . $month);
        return __('payroll.period_title', [
            'month' => $monthName,
            'year' => (string) $year
        ]);
    }

    return $rawName ?: __('general.payroll');
}

/**
 * Check if the application is running in Public Demo Mode
 */
function is_demo_mode(): bool
{
    return defined('DEMO_MODE') && DEMO_MODE === true;
}

/**
 * Enforce Demo Mode restrictions on mutating sensitive actions
 * Returns true if action is blocked by Demo Mode
 */
function check_demo_mode(): bool
{
    if (is_demo_mode()) {
        $_SESSION['flash']['error'][] = __('general.demo_mode_restriction') ?: 'Bu işlem canlı demo sürümünde güvenlik nedeniyle devre dışı bırakılmıştır.';
        return true;
    }
    return false;
}

