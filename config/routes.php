<?php
/**
 * Application Routes
 * Developed by Islam Turfent islamturfent@gmail.com or helybar@yahoo.com
 * Uses the global $app (App instance) created in index.php
 *
 * Route format:
 *   $app->get('/path', 'ControllerClass', 'method', [Middleware::class]);
 *   $app->post('/path', 'ControllerClass', 'method', [Middleware::class]);
 *
 * URL parameters use {param} syntax, e.g. /employees/{id}
 */

// ─── Public / Front & Auth ──────────────────────────────────────────────────
$app->get('/',                    'HomeController',        'index');
$app->get('/privacy',             'HomeController',        'privacy');
$app->get('/manifest.json',       'HomeController',        'manifest');
$app->get('/sw.js',               'HomeController',        'serviceWorker');
$app->get('/login',               'AuthController',        'loginForm');
$app->post('/login',              'AuthController',        'login');
$app->get('/logout',              'AuthController',        'logout');
$app->get('/register',            'AuthController',        'registerForm');
$app->post('/register',           'AuthController',        'register');
$app->get('/forgot-password',     'AuthController',        'forgotPasswordForm');
$app->post('/forgot-password',    'AuthController',        'forgotPassword');
$app->get('/reset-password/{token}', 'AuthController',     'resetPasswordForm');
$app->post('/reset-password',        'AuthController',     'resetPassword');
$app->get('/auth/google',         'AuthController',        'redirectToGoogle');
$app->get('/auth/google/callback','AuthController',        'handleGoogleCallback');
$app->post('/auth/google/instant','AuthController',        'handleInstantGoogleLogin');

// ─── Dashboard ──────────────────────────────────────────────────────────────
$app->get('/dashboard',           'DashboardController',   'index',    ['AuthMiddleware']);

// ─── Profile ────────────────────────────────────────────────────────────────
$app->get('/profile',             'EmployeeController',    'profile',  ['AuthMiddleware']);
$app->post('/profile',            'EmployeeController',    'updateProfile', ['AuthMiddleware']);

// ─── Employees ───────────────────────────────────────────────────────────────
$app->get('/employees',           'EmployeeController',    'index',    ['AuthMiddleware']);
$app->get('/employees/export',    'EmployeeController',    'export',   ['AuthMiddleware']);
$app->post('/employees/import',   'EmployeeController',    'import',   ['AuthMiddleware']);
$app->get('/employees/sample-csv','EmployeeController',    'sampleCsv',['AuthMiddleware']);
$app->post('/employees/{id}/reset-password', 'EmployeeController', 'resetPassword', ['AuthMiddleware']);
$app->post('/employees/{id}/toggle-status',  'EmployeeController', 'toggleStatus',  ['AuthMiddleware']);
$app->get('/employees/create',    'EmployeeController',    'create',   ['AuthMiddleware']);
$app->post('/employees',          'EmployeeController',    'store',    ['AuthMiddleware']);
$app->get('/employees/{id}',      'EmployeeController',    'show',     ['AuthMiddleware']);
$app->get('/employees/{id}/edit', 'EmployeeController',    'edit',     ['AuthMiddleware']);
$app->post('/employees/{id}',     'EmployeeController',    'update',   ['AuthMiddleware']);
$app->post('/employees/{id}/delete','EmployeeController',  'destroy',  ['AuthMiddleware']);
$app->post('/employees/{id}/certifications',         'EmployeeController', 'addCertification',    ['AuthMiddleware']);
$app->post('/employees/{id}/certifications/{certId}/delete', 'EmployeeController', 'deleteCertification', ['AuthMiddleware']);
$app->post('/employees/{id}/documents',              'EmployeeController', 'uploadDocument',       ['AuthMiddleware']);
$app->post('/employees/{id}/documents/{docId}/delete', 'EmployeeController', 'deleteDocument',     ['AuthMiddleware']);

// ─── Organization Chart ──────────────────────────────────────────────────────
$app->get('/organization',        'OrganizationController','index',    ['AuthMiddleware']);

// ─── Departments ─────────────────────────────────────────────────────────────
$app->get('/departments',         'DepartmentController',  'index',    ['AuthMiddleware']);
$app->post('/departments',        'DepartmentController',  'store',    ['AuthMiddleware']);
$app->post('/departments/{id}',   'DepartmentController',  'update',   ['AuthMiddleware']);
$app->post('/departments/{id}/delete','DepartmentController','destroy',['AuthMiddleware']);

// ─── Leaves ──────────────────────────────────────────────────────────────────
$app->get('/leaves',              'LeaveController',       'index',    ['AuthMiddleware']);
$app->get('/leaves/create',       'LeaveController',       'create',   ['AuthMiddleware']);
$app->post('/leaves',             'LeaveController',       'store',    ['AuthMiddleware']);
$app->get('/leaves/approvals',    'LeaveController',       'approvals',['AuthMiddleware']);
$app->get('/leaves/{id}',         'LeaveController',       'show',     ['AuthMiddleware']);
$app->post('/leaves/{id}/approve','LeaveController',       'approve',  ['AuthMiddleware']);
$app->post('/leaves/{id}/reject', 'LeaveController',       'reject',   ['AuthMiddleware']);
$app->post('/leaves/{id}/cancel', 'LeaveController',       'cancel',   ['AuthMiddleware']);

// ─── Attendance & PDKS ────────────────────────────────────────────────────────
$app->get('/attendance',          'AttendanceController',  'index',    ['AuthMiddleware']);
$app->post('/attendance/clock-in','AttendanceController',  'clockIn',  ['AuthMiddleware']);
$app->post('/attendance/clock-out','AttendanceController', 'clockOut', ['AuthMiddleware']);
$app->get('/attendance/timesheet','AttendanceController',  'timesheet',['AuthMiddleware']);
$app->get('/attendance/report',   'AttendanceController',  'report',   ['AuthMiddleware']);
$app->get('/attendance/qr',       'AttendanceController',  'qr',       ['AuthMiddleware']);
$app->post('/attendance/qr/punch','AttendanceController',  'qrPunch',  ['AuthMiddleware']);
$app->post('/attendance/kiosk/lookup','AttendanceController','kioskLookup',['AuthMiddleware']);
$app->post('/attendance/kiosk/punch', 'AttendanceController','kioskPunch', ['AuthMiddleware']);
$app->post('/attendance/kiosk/toggle-list', 'AttendanceController','toggleKioskList', ['AuthMiddleware']);

// ─── Puantaj (Monthly Timesheet Grid) ─────────────────────────────────────────
$app->get('/puantaj',             'PuantajController',     'index',    ['AuthMiddleware']);
$app->get('/puantaj/export',      'PuantajController',     'export',   ['AuthMiddleware']);
$app->post('/puantaj/update-legend', 'PuantajController',   'updateLegend', ['AuthMiddleware']);

// ─── Announcements ────────────────────────────────────────────────────────────
$app->get('/announcements',       'AnnouncementController','index',    ['AuthMiddleware']);
$app->post('/announcements',      'AnnouncementController','store',    ['AuthMiddleware']);
$app->post('/announcements/{id}/delete','AnnouncementController','delete',['AuthMiddleware']);
$app->post('/announcements/categories',            'AnnouncementController','storeCategory', ['AuthMiddleware']);
$app->post('/announcements/categories/{id}/update', 'AnnouncementController','updateCategory',['AuthMiddleware']);
$app->post('/announcements/categories/{id}/delete', 'AnnouncementController','deleteCategory',['AuthMiddleware']);

// ─── Emergency & Crisis Safety ────────────────────────────────────────────────
$app->get('/emergency',           'EmergencyController',   'index',    ['AuthMiddleware']);
$app->post('/emergency/checkin',  'EmergencyController',   'checkin',  ['AuthMiddleware']);

// ─── Payroll ─────────────────────────────────────────────────────────────────
$app->get('/payroll',                       'PayrollController',     'index',       ['AuthMiddleware']);
$app->get('/payroll/simulator',             'PayrollController',     'simulator',   ['AuthMiddleware']);
$app->get('/payroll/create',                'PayrollController',     'create',      ['AuthMiddleware']);
$app->post('/payroll',                      'PayrollController',     'store',       ['AuthMiddleware']);
$app->get('/payroll/{id}',                  'PayrollController',     'show',        ['AuthMiddleware']);
$app->post('/payroll/{id}/process',         'PayrollController',     'process',     ['AuthMiddleware']);
$app->get('/payroll/{id}/bank-list',        'PayrollController',     'bankList',    ['AuthMiddleware']);
$app->get('/payroll/{id}/export-sheet',     'PayrollController',     'exportSheet', ['AuthMiddleware']);
$app->post('/payroll/{id}/items/{itemId}/update', 'PayrollController', 'updateItem', ['AuthMiddleware']);
$app->get('/payroll/{id}/slip/{empId}',     'PayrollController',     'slip',        ['AuthMiddleware']);

// ─── Compensation & Salary Review ──────────────────────────────────────────
$app->get('/compensation',                              'CompensationController', 'index',                ['AuthMiddleware']);
$app->post('/compensation/create',                      'CompensationController', 'store',                ['AuthMiddleware']);
$app->get('/compensation/{id}',                         'CompensationController', 'show',                 ['AuthMiddleware']);
$app->post('/compensation/{id}/edit',                   'CompensationController', 'update',               ['AuthMiddleware']);
$app->post('/compensation/{id}/proposals/save',         'CompensationController', 'saveProposal',         ['AuthMiddleware']);
$app->post('/compensation/{id}/proposals/bulk-submit',  'CompensationController', 'bulkSubmit',           ['AuthMiddleware']);
$app->post('/compensation/{id}/proposals/{propId}/status', 'CompensationController', 'updateProposalStatus', ['AuthMiddleware']);
$app->post('/compensation/{id}/proposals/{propId}/resubmit', 'CompensationController', 'reSubmitProposal', ['AuthMiddleware']);
$app->get('/compensation/{id}/proposals/{propId}/letter', 'CompensationController', 'letter', ['AuthMiddleware']);
$app->get('/compensation/{id}/letters',                   'CompensationController', 'letters', ['AuthMiddleware']);
$app->post('/compensation/{id}/bulk-approve',           'CompensationController', 'bulkApprove',          ['AuthMiddleware']);
$app->post('/compensation/{id}/apply',                  'CompensationController', 'apply',                ['AuthMiddleware']);
$app->get('/compensation/{id}/export',                  'CompensationController', 'export',               ['AuthMiddleware']);
$app->post('/compensation/{id}/export',                 'CompensationController', 'export',               ['AuthMiddleware']);
$app->post('/compensation/{id}/delete',                 'CompensationController', 'delete',               ['AuthMiddleware']);

// ─── Shifts ──────────────────────────────────────────────────────────────────
$app->get('/shifts',                  'ShiftController',       'index',          ['AuthMiddleware']);
$app->get('/shifts/schedule',         'ShiftController',       'schedule',       ['AuthMiddleware']);
$app->get('/shifts/schedule/export',  'ShiftController',       'exportSchedule', ['AuthMiddleware']);
$app->post('/shifts',                 'ShiftController',       'store',          ['AuthMiddleware']);
$app->post('/shifts/{id}',            'ShiftController',       'update',         ['AuthMiddleware']);
$app->post('/shifts/assign',          'ShiftController',       'assign',         ['AuthMiddleware']);
$app->post('/shifts/bulk-assign',     'ShiftController',       'bulkAssign',     ['AuthMiddleware']);
$app->post('/shifts/{id}/delete',     'ShiftController',       'destroy',        ['AuthMiddleware']);

// ─── Performance ─────────────────────────────────────────────────────────────
$app->get('/performance',         'PerformanceController', 'index',    ['AuthMiddleware']);
$app->get('/performance/goals',   'PerformanceController', 'goals',    ['AuthMiddleware']);
$app->post('/performance/goals',  'PerformanceController', 'storeGoal',['AuthMiddleware']);
$app->post('/performance/goals/{id}','PerformanceController','updateGoal',['AuthMiddleware']);
$app->get('/performance/reviews', 'PerformanceController', 'reviews',  ['AuthMiddleware']);
$app->post('/performance/reviews','PerformanceController', 'storeReview',['AuthMiddleware']);
$app->get('/performance/reviews/{id}','PerformanceController','showReview',['AuthMiddleware']);
$app->post('/performance/reviews/{id}/remind','PerformanceController','sendReminder',['AuthMiddleware']);

// ─── Recruitment ─────────────────────────────────────────────────────────────
$app->get('/recruitment',         'RecruitmentController', 'index',    ['AuthMiddleware']);
$app->get('/recruitment/postings','RecruitmentController', 'postings', ['AuthMiddleware']);
$app->get('/recruitment/postings/create','RecruitmentController','createPosting',['AuthMiddleware']);
$app->post('/recruitment/postings','RecruitmentController','storePosting',['AuthMiddleware']);
$app->get('/recruitment/postings/{id}','RecruitmentController','showPosting',['AuthMiddleware']);
$app->post('/recruitment/postings/{id}/delete','RecruitmentController','deletePosting',['AuthMiddleware']);
$app->get('/recruitment/pipeline','RecruitmentController', 'pipeline', ['AuthMiddleware']);
$app->post('/recruitment/applicants/{id}/stage','RecruitmentController','updateStage',['AuthMiddleware']);

// ─── Analytics & Reports ───────────────────────────────────────────────────────
$app->get('/analytics',           'AnalyticsController',  'index',    ['AuthMiddleware']);
$app->get('/analytics/export',    'AnalyticsController',  'export',   ['AuthMiddleware']);
$app->get('/reports',             'AnalyticsController',  'index',    ['AuthMiddleware']);
$app->get('/reports/export',      'AnalyticsController',  'export',   ['AuthMiddleware']);
$app->get('/reports/builder',               'ReportBuilderController', 'index',   ['AuthMiddleware']);
$app->post('/reports/builder/preview',      'ReportBuilderController', 'preview', ['AuthMiddleware']);
$app->post('/reports/builder/save',         'ReportBuilderController', 'store',   ['AuthMiddleware']);
$app->post('/reports/builder/{id}/delete',  'ReportBuilderController', 'delete',  ['AuthMiddleware']);
$app->get('/reports/builder/export',        'ReportBuilderController', 'export',  ['AuthMiddleware']);
$app->post('/reports/builder/export',       'ReportBuilderController', 'export',  ['AuthMiddleware']);

// ─── Calculation Tools (Hesaplama Araçları) ──────────────────────────────────
$app->get('/calculators',                   'CalculatorController',    'index',     ['AuthMiddleware']);
$app->get('/hesaplama-araclari',            'CalculatorController',    'index',     ['AuthMiddleware']);
$app->post('/calculators/calculate',        'CalculatorController',    'calculate', ['AuthMiddleware']);

// ─── Settings ────────────────────────────────────────────────────────────────
$app->get('/settings',                     'SettingsController', 'index',                ['AuthMiddleware']);
$app->post('/settings/company',            'SettingsController', 'updateCompany',        ['AuthMiddleware']);
$app->post('/settings/system',             'SettingsController', 'updateSystemSettings', ['AuthMiddleware']);
$app->post('/settings/logo/delete',        'SettingsController', 'deleteLogo',           ['AuthMiddleware']);
$app->post('/settings/favicon/delete',     'SettingsController', 'deleteFavicon',        ['AuthMiddleware']);
$app->get('/settings/backup',              'SettingsController', 'backupDatabase',       ['AuthMiddleware']);
$app->post('/settings/smtp/test',          'SettingsController', 'testSmtp',             ['AuthMiddleware']);
$app->post('/settings/language',           'SettingsController', 'updateLanguage',       []);
$app->get('/language/{lang}',              'SettingsController', 'switchLanguage',       []);
$app->get('/settings/users',               'SettingsController', 'users',                ['AuthMiddleware']);
$app->get('/settings/security',            'SettingsController', 'security',             ['AuthMiddleware']);
$app->get('/settings/notifications',       'SettingsController', 'notifications',        ['AuthMiddleware']);
$app->post('/settings/users',              'SettingsController', 'storeUser',            ['AuthMiddleware']);
$app->post('/settings/users/{id}/toggle',  'SettingsController', 'toggleUser',           ['AuthMiddleware']);
$app->post('/settings/users/{id}/role',    'SettingsController', 'updateUserRole',       ['AuthMiddleware']);
$app->get('/settings/leave-types',         'SettingsController', 'leaveTypes',           ['AuthMiddleware']);
$app->post('/settings/leave-types',        'SettingsController', 'storeLeaveType',       ['AuthMiddleware']);
$app->post('/settings/leave-types/{id}',   'SettingsController', 'updateLeaveType',      ['AuthMiddleware']);
$app->post('/settings/leave-types/{id}/delete','SettingsController','deleteLeaveType',   ['AuthMiddleware']);
$app->post('/settings/roles',              'SettingsController', 'storeRole',            ['AuthMiddleware']);
$app->post('/settings/roles/{id}',         'SettingsController', 'updateRole',           ['AuthMiddleware']);
$app->post('/settings/roles/{id}/delete',  'SettingsController', 'deleteRole',           ['AuthMiddleware']);

// ─── Notifications ───────────────────────────────────────────────────────────
$app->get('/notifications',       'NotificationController','index',   ['AuthMiddleware']);
$app->post('/notifications/{id}/read','NotificationController','markRead',['AuthMiddleware']);
$app->post('/notifications/read-all','NotificationController','markAllRead',['AuthMiddleware']);
