<?php
/**
 * Application Configuration
 * Developed by Islam Turfent islamturfent@gmail.com or helybar@yahoo.com
 */

// App
define('APP_NAME',        'HR Management');
define('APP_URL',         'http://localhost/ik');
define('APP_ENV',         'development'); // development | production
define('APP_TIMEZONE',    'Europe/Istanbul');
define('APP_DEFAULT_LANG','tr');
define('DEMO_MODE',       false); // Set to true on public demo sites to lock administrative mutations

// Supported languages: add more as you translate them
define('APP_LANGUAGES', [
    'en' => 'English',
    'tr' => 'Türkçe',
    'kur' => 'Kurdish (Kurmanci)',
    'de' => 'Deutsch',
    'fr' => 'Français',
    'es' => 'Español',
    'it' => 'Italiano',
    'pt' => 'Português',
    'nl' => 'Nederlands',
    'pl' => 'Polski',
    'cs' => 'Čeština',
    'ru' => 'Русский',
    'ar' => 'العربية',
    'zh' => '中文',
    'ja' => '日本語',
    'ko' => '한국어',
    'hi' => 'हिन्दी',
    'fa' => 'فارسی',
    'id' => 'Bahasa Indonesia',
    'ro' => 'Română',
    'sv' => 'Svenska',
    'da' => 'Dansk',
    'fi' => 'Suomi',
    'uk' => 'Українська',
    'az' => 'Azərbaycan',
]);

// Session
define('SESSION_LIFETIME', 86400); // 24 hours in seconds
define('SESSION_NAME',     'ik_hrm_session');

// Pagination
define('ITEMS_PER_PAGE', 20);

// File uploads
define('UPLOAD_PATH',     ROOT . '/public/uploads');
define('UPLOAD_URL',      APP_URL . '/uploads');
define('MAX_FILE_SIZE',   5 * 1024 * 1024); // 5 MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);
define('ALLOWED_DOC_TYPES',   ['application/pdf', 'application/msword',
    'application/vnd.openxmlformats-officedocument.wordprocessingml.document']);

// Date / time
define('DATE_FORMAT',      'd/m/Y');
define('DATETIME_FORMAT',  'd/m/Y H:i');
define('TIME_FORMAT',      'H:i');

// Set timezone
date_default_timezone_set(APP_TIMEZONE);
