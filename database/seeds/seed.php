<?php
/**
 * Database Seeder
 * Creates the database, runs schema.sql, and inserts demo data.
 * Run once: http://localhost/ik/database/seeds/seed.php
 */

define('ROOT', dirname(__DIR__, 2));
require_once ROOT . '/config/database.php';

// ── Connect without selecting a database (to create it if needed) ────────────
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";charset=" . DB_CHARSET,
        DB_USER, DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    echo "<pre>\n✅ Connected to MySQL\n";

    // Create database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `" . DB_NAME . "`");
    echo "✅ Database '" . DB_NAME . "' ready\n";

    // Run schema
    $schema = file_get_contents(ROOT . '/database/schema.sql');
    $lines = explode("\n", $schema);
    $cleanLines = [];
    foreach ($lines as $line) {
        $trimmed = trim($line);
        if (!str_starts_with($trimmed, '--') && !str_starts_with($trimmed, '/*')) {
            $cleanLines[] = $line;
        }
    }
    $cleanSql = implode("\n", $cleanLines);
    $statements = array_filter(array_map('trim', explode(';', $cleanSql)));
    foreach ($statements as $stmt) {
        if (!empty($stmt)) {
            $pdo->exec($stmt);
        }
    }
    echo "✅ Schema applied\n";

} catch (PDOException $e) {
    die("❌ Connection failed: " . $e->getMessage());
}

// ── Seed Data ────────────────────────────────────────────────────────────────

// 1. Company
$pdo->exec("DELETE FROM companies");
$pdo->exec("ALTER TABLE companies AUTO_INCREMENT = 1");
$pdo->exec("
    INSERT INTO companies (name, slug, default_language, timezone, currency, plan, status, email, phone)
    VALUES ('Demo Company', 'demo-company', 'en', 'UTC', 'USD', 'professional', 'active', 'admin@demo.com', '+1-555-0100')
");
$companyId = 1;
echo "✅ Company seeded\n";

// 2. Users
$password = password_hash('password', PASSWORD_BCRYPT);
$users = [
    ['admin@demo.com',   'Admin',   'User',    'super_admin'],
    ['hr@demo.com',      'HR',      'Manager', 'hr_manager'],
    ['manager@demo.com', 'Dept',    'Manager', 'department_manager'],
    ['alice@demo.com',   'Alice',   'Johnson', 'employee'],
    ['bob@demo.com',     'Bob',     'Smith',   'employee'],
    ['carol@demo.com',   'Carol',   'Davis',   'employee'],
];

$pdo->exec("DELETE FROM users");
$stmt = $pdo->prepare("
    INSERT INTO users (company_id, email, password_hash, role, language)
    VALUES ($companyId, ?, ?, ?, 'en')
");
foreach ($users as $u) {
    $stmt->execute([$u[0], $password, $u[3]]);
}
echo "✅ Users seeded (password: 'password')\n";

// Get user IDs
$adminUserId = $pdo->query("SELECT id FROM users WHERE email='admin@demo.com' AND company_id=$companyId")->fetchColumn();
$hrUserId    = $pdo->query("SELECT id FROM users WHERE email='hr@demo.com'   AND company_id=$companyId")->fetchColumn();

// 3. Departments
$pdo->exec("DELETE FROM departments");
$pdo->exec("
    INSERT INTO departments (company_id, name) VALUES
    ($companyId, 'Human Resources'),
    ($companyId, 'Engineering'),
    ($companyId, 'Marketing'),
    ($companyId, 'Sales'),
    ($companyId, 'Finance')
");
echo "✅ Departments seeded\n";

// 4. Positions
$pdo->exec("DELETE FROM positions");
$pdo->exec("
    INSERT INTO positions (company_id, title, department_id) VALUES
    ($companyId, 'HR Manager',         1),
    ($companyId, 'HR Specialist',      1),
    ($companyId, 'Software Engineer',  2),
    ($companyId, 'Senior Engineer',    2),
    ($companyId, 'Marketing Manager',  3),
    ($companyId, 'Sales Representative',4),
    ($companyId, 'Accountant',         5)
");
echo "✅ Positions seeded\n";

// 5. Employees
$pdo->exec("DELETE FROM employees");
$pdo->exec("
    INSERT INTO employees (company_id, first_name, last_name, email, phone, gender, department_id, position_id, hire_date, base_salary, currency, status, employment_type) VALUES
    ($companyId, 'Alice',   'Johnson', 'alice@demo.com',   '+1-555-0101', 'female', 2, 3, '2022-03-15', 75000, 'USD', 'active', 'full_time'),
    ($companyId, 'Bob',     'Smith',   'bob@demo.com',     '+1-555-0102', 'male',   2, 3, '2021-07-01', 80000, 'USD', 'active', 'full_time'),
    ($companyId, 'Carol',   'Davis',   'carol@demo.com',   '+1-555-0103', 'female', 3, 5, '2023-01-10', 65000, 'USD', 'active', 'full_time'),
    ($companyId, 'David',   'Wilson',  'david@demo.com',   '+1-555-0104', 'male',   4, 6, '2022-09-20', 55000, 'USD', 'active', 'full_time'),
    ($companyId, 'Eve',     'Brown',   'eve@demo.com',     '+1-555-0105', 'female', 1, 1, '2020-05-12', 70000, 'USD', 'active', 'full_time'),
    ($companyId, 'Frank',   'Miller',  'frank@demo.com',   '+1-555-0106', 'male',   5, 7, '2021-11-03', 60000, 'USD', 'active', 'full_time')
");
echo "✅ Employees seeded\n";

// 6. Leave Types
$pdo->exec("DELETE FROM leave_types");
$pdo->exec("
    INSERT INTO leave_types (company_id, name, days_per_year, carry_over_days, is_paid, requires_approval, color) VALUES
    ($companyId, 'Annual Leave',     20, 5, 1, 1, '#3B82F6'),
    ($companyId, 'Sick Leave',       10, 0, 1, 1, '#EF4444'),
    ($companyId, 'Unpaid Leave',      0, 0, 0, 1, '#6B7280'),
    ($companyId, 'Maternity Leave',  90, 0, 1, 1, '#EC4899'),
    ($companyId, 'Paternity Leave',  10, 0, 1, 1, '#8B5CF6')
");
echo "✅ Leave types seeded\n";

// 7. Shifts
$pdo->exec("DELETE FROM shifts");
$pdo->exec("
    INSERT INTO shifts (company_id, name, start_time, end_time, break_minutes, color) VALUES
    ($companyId, 'Morning Shift',   '08:00:00', '17:00:00', 60, '#3B82F6'),
    ($companyId, 'Afternoon Shift', '13:00:00', '22:00:00', 60, '#8B5CF6'),
    ($companyId, 'Night Shift',     '22:00:00', '06:00:00', 60, '#1E293B'),
    ($companyId, 'Flexible',        '09:00:00', '18:00:00', 60, '#10B981')
");
echo "✅ Shifts seeded\n";

// 8. Sample Leave Requests
$today = date('Y-m-d');
$pdo->exec("DELETE FROM leave_requests");
$pdo->exec("
    INSERT INTO leave_requests (company_id, employee_id, leave_type_id, start_date, end_date, days_count, reason, status) VALUES
    ($companyId, 1, 1, '$today', DATE_ADD('$today', INTERVAL 3 DAY), 4, 'Family vacation', 'pending'),
    ($companyId, 2, 2, DATE_SUB('$today', INTERVAL 2 DAY), DATE_SUB('$today', INTERVAL 1 DAY), 2, 'Feeling unwell', 'approved'),
    ($companyId, 3, 1, DATE_ADD('$today', INTERVAL 7 DAY), DATE_ADD('$today', INTERVAL 11 DAY), 5, 'Holiday trip', 'pending')
");
echo "✅ Leave requests seeded\n";

// 9. Attendance for today
$pdo->exec("DELETE FROM attendance_logs WHERE date = '$today'");
$pdo->exec("
    INSERT INTO attendance_logs (company_id, employee_id, date, clock_in, clock_out, hours_worked, status) VALUES
    ($companyId, 1, '$today', '08:02:00', '17:05:00', 8.05, 'present'),
    ($companyId, 2, '$today', '08:15:00', NULL, NULL, 'present'),
    ($companyId, 3, '$today', '09:30:00', NULL, NULL, 'late'),
    ($companyId, 4, '$today', NULL, NULL, NULL, 'absent'),
    ($companyId, 5, '$today', '08:00:00', '17:00:00', 8.00, 'present')
");
echo "✅ Attendance seeded\n";

// 10. Job Postings
$pdo->exec("DELETE FROM job_postings");
$pdo->exec("
    INSERT INTO job_postings (company_id, title, department_id, description, requirements, type, status, deadline) VALUES
    ($companyId, 'Senior PHP Developer', 2, 'We are looking for an experienced PHP developer.', '5+ years PHP, MySQL, REST APIs', 'full_time', 'open', DATE_ADD('$today', INTERVAL 30 DAY)),
    ($companyId, 'Marketing Specialist', 3, 'Join our growing marketing team.', '3+ years marketing experience', 'full_time', 'open', DATE_ADD('$today', INTERVAL 21 DAY))
");
echo "✅ Job postings seeded\n";

// 11. Sample Payroll Period
$year  = date('Y');
$month = date('n');
$pdo->exec("DELETE FROM payroll_periods WHERE company_id=$companyId");
$pdo->exec("
    INSERT INTO payroll_periods (company_id, year, month, name, status)
    VALUES ($companyId, $year, $month, 'Payroll " . date('F Y') . "', 'draft')
");
echo "✅ Payroll period seeded\n";

echo "\n🎉 Seeding complete! You can now log in at http://localhost/ik\n";
echo "\nAdmin login:\n";
echo "  Email:    admin@demo.com\n";
echo "  Password: password\n";
echo "</pre>";
