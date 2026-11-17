<?php
/**
 * Lang — Internationalisation (i18n) helper
 * Developed by Islam Turfent islamturfent@gmail.com or helybar@yahoo.com
 *
 * Usage:
 *   Lang::get('general.welcome')          → translated string
 *   __('general.welcome')                 → shorthand alias
 *   __('employees.greeting', ['name'=>'Ali']) → with replacements
 */
class Lang
{
    private static string $locale = APP_DEFAULT_LANG;

    /** @var array<string, array<string, string>> Cache of loaded translation files */
    private static array $cache = [];

    /**
     * Initialise the language from (in priority order):
     *   1. If logged in and user has chosen a personal custom language -> user's language
     *   2. If logged in without custom language -> Super Admin's system default language
     *   3. If guest on public pages (login, register, front) -> Super Admin's system default language
     */
    public static function init(): void
    {
        $sysDefault = function_exists('system_default_language') ? system_default_language() : APP_DEFAULT_LANG;

        if (Auth::check()) {
            $user = Auth::user();

            // Lazy-load has_custom_language if missing in session
            if (!isset($user['has_custom_language']) && Auth::id()) {
                try {
                    if (class_exists('Database')) {
                        $db = Database::getInstance();
                        $stmt = $db->prepare("SELECT language, has_custom_language FROM users WHERE id = ? LIMIT 1");
                        $stmt->execute([Auth::id()]);
                        $row = $stmt->fetch();
                        if ($row) {
                            $_SESSION['_auth_user']['language'] = $row['language'];
                            $_SESSION['_auth_user']['has_custom_language'] = (int) $row['has_custom_language'];
                            $user = $_SESSION['_auth_user'];
                        }
                    }
                } catch (\Throwable $e) {}
            }

            if (!empty($user['has_custom_language']) && !empty($user['language']) && array_key_exists($user['language'], APP_LANGUAGES)) {
                $locale = $user['language'];
            } else {
                $locale = $sysDefault;
                $_SESSION['_auth_user']['language'] = $sysDefault;
            }
        } else {
            // Guest / Public pages (login, register, front)
            if (!empty($_SESSION['guest_lang']) && array_key_exists($_SESSION['guest_lang'], APP_LANGUAGES)) {
                $locale = $_SESSION['guest_lang'];
            } else {
                $locale = $sysDefault;
            }
        }

        // Validate it's a supported language
        $supported = array_keys(APP_LANGUAGES);
        if (!in_array($locale, $supported, true)) {
            $locale = $sysDefault;
        }

        self::$locale = $locale;
        $_SESSION['lang'] = $locale;
    }

    /** Override locale at runtime and persist to session */
    public static function setLocale(string $locale): void
    {
        $supported = array_keys(APP_LANGUAGES);
        if (in_array($locale, $supported, true)) {
            self::$locale = $locale;
            $_SESSION['lang'] = $locale;
        }
    }

    /** Get current locale code */
    public static function getLocale(): string
    {
        return self::$locale;
    }

    /**
     * Translate a key.
     *
     * @param string               $key      "file.key" format (e.g. "general.save")
     * @param array<string,string> $replace  Placeholder replacements, e.g. [':name' => 'Ali']
     * @param string|null          $locale   Override locale for this call
     */
    public static function get(string $key, array $replace = [], ?string $locale = null): string
    {
        $locale ??= self::$locale;
        [$file, $dotKey] = self::parseKey($key);

        // Load translation file if not cached
        $translations = self::load($file, $locale);

        // Fallback to English if missing
        if (!isset($translations[$dotKey]) && $locale !== 'en') {
            $translations = self::load($file, 'en');
        }

        $text = $translations[$dotKey] ?? $key; // Return raw key if not found

        // Apply replacements
        foreach ($replace as $placeholder => $value) {
            $text = str_replace(':' . ltrim($placeholder, ':'), $value, $text);
        }

        return $text;
    }

    /** Load a translation file into cache */
    private static function load(string $file, string $locale): array
    {
        $cacheKey = "{$locale}.{$file}";
        if (isset(self::$cache[$cacheKey])) {
            return self::$cache[$cacheKey];
        }

        $path = ROOT . "/lang/{$locale}/{$file}.php";
        if (!file_exists($path)) {
            self::$cache[$cacheKey] = [];
            return [];
        }

        $data = require $path;
        self::$cache[$cacheKey] = is_array($data) ? self::flatten($data) : [];
        return self::$cache[$cacheKey];
    }

    /** Parse "file.key" — first segment is file name, rest is the key */
    private static function parseKey(string $key): array
    {
        $parts = explode('.', $key, 2);
        return count($parts) === 2 ? $parts : ['general', $key];
    }

    /** Flatten nested array: ['a' => ['b' => 'c']] → ['a.b' => 'c'] */
    private static function flatten(array $array, string $prefix = ''): array
    {
        $result = [];
        foreach ($array as $k => $v) {
            $newKey = $prefix ? "{$prefix}.{$k}" : (string) $k;
            if (is_array($v)) {
                $result += self::flatten($v, $newKey);
            } else {
                $result[$newKey] = (string) $v;
            }
        }
        return $result;
    }
}

// Global shorthand function — use __ () in views and controllers
function __(string $key, array $replace = []): string
{
    return Lang::get($key, $replace);
}
