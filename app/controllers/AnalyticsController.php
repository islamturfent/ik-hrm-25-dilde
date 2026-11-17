<?php
/**
 * Analytics & Advanced Reports Controller
 * Multi-dimensional visual HR reports: Demographics, Payroll, Attendance, Leaves, Performance, ATS Funnel.
 * Developed by Islam Turfent islamturfent@gmail.com or helybar@yahoo.com
 */
require_once ROOT . '/app/models/Employee.php';
require_once ROOT . '/app/models/LeaveRequest.php';
require_once ROOT . '/app/models/AttendanceLog.php';
require_once ROOT . '/app/models/Department.php';
require_once ROOT . '/app/models/PayrollPeriod.php';

class AnalyticsController extends Controller
{
    private function dbQuery(string $sql, array $params = []): array
    {
        $stmt = Database::getInstance()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function dbQueryFirst(string $sql, array $params = []): ?array
    {
        $stmt = Database::getInstance()->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    private function dbValue(string $sql, array $params = []): mixed
    {
        $stmt = Database::getInstance()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn();
    }

    public function index(): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);

        $companyId = Auth::companyId();
        $selectedYear = (int) ($this->query('year') ?? date('Y'));
        $selectedDept = (int) ($this->query('department_id') ?? 0);
        $activeTab    = trim((string) ($this->query('tab') ?? 'overview'));

        $empModel = new Employee();
        $stats = $empModel->getStats();
        $departments = (new Department())->all([], 'name ASC');

        // ══════════════════════════════════════════════════════════════════════
        // 1. WORKFORCE & DEMOGRAPHICS
        // ══════════════════════════════════════════════════════════════════════
        
        // Department Distribution
        $deptSql = "SELECT d.name, COUNT(e.id) as count, COALESCE(AVG(e.base_salary), 0) as avg_salary, COALESCE(SUM(e.base_salary), 0) as total_salary
                    FROM departments d
                    LEFT JOIN employees e ON e.department_id = d.id AND e.status = 'active'
                    WHERE d.company_id = ?
                    GROUP BY d.id
                    ORDER BY count DESC";
        $deptRows = $this->dbQuery($deptSql, [$companyId]);
        $deptMap = [
            'human resources'   => __('general.dept_hr'),
            'insan kaynakları'  => __('general.dept_hr'),
            'i̇nsan kaynakları' => __('general.dept_hr'),
            'engineering'       => __('general.dept_engineering'),
            'mühendislik'       => __('general.dept_engineering'),
            'marketing'         => __('general.dept_marketing'),
            'pazarlama'         => __('general.dept_marketing'),
            'sales'             => __('general.dept_sales'),
            'satış'             => __('general.dept_sales'),
            'finance'           => __('general.dept_finance'),
            'finans'            => __('general.dept_finance'),
        ];
        $localizeDept = function($name) use ($deptMap) {
            $clean = mb_strtolower(trim((string)$name), 'UTF-8');
            return $deptMap[$clean] ?? (string)$name;
        };
        $deptLabels = array_map($localizeDept, array_column($deptRows, 'name'));
        $deptCounts = array_map('intval', array_column($deptRows, 'count'));
        $deptAvgSalaries = array_map('round', array_column($deptRows, 'avg_salary'));
        $deptTotalSalaries = array_map('round', array_column($deptRows, 'total_salary'));

        // Gender Distribution
        $genderSql = "SELECT gender, COUNT(*) as count 
                      FROM employees 
                      WHERE company_id = ? AND status = 'active' 
                      GROUP BY gender";
        $genderRows = $this->dbQuery($genderSql, [$companyId]);
        $genderLabels = [];
        $genderCounts = [];
        $genderMap = ['female' => __('employees.female'), 'male' => __('employees.male'), 'other' => __('general.other')];
        foreach ($genderRows as $gr) {
            $g = $gr['gender'] ?? 'other';
            $genderLabels[] = $genderMap[$g] ?? ucfirst($g);
            $genderCounts[] = (int) $gr['count'];
        }

        // Age Group Distribution (<25, 25-34, 35-44, 45-54, 55+)
        $ageSql = "SELECT 
                    SUM(CASE WHEN TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE()) < 25 THEN 1 ELSE 0 END) as under_25,
                    SUM(CASE WHEN TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE()) BETWEEN 25 AND 34 THEN 1 ELSE 0 END) as age_25_34,
                    SUM(CASE WHEN TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE()) BETWEEN 35 AND 44 THEN 1 ELSE 0 END) as age_35_44,
                    SUM(CASE WHEN TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE()) BETWEEN 45 AND 54 THEN 1 ELSE 0 END) as age_45_54,
                    SUM(CASE WHEN TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE()) >= 55 THEN 1 ELSE 0 END) as age_55_plus,
                    SUM(CASE WHEN date_of_birth IS NULL THEN 1 ELSE 0 END) as age_unknown
                   FROM employees 
                   WHERE company_id = ? AND status = 'active'";
        $ageRow = $this->dbQueryFirst($ageSql, [$companyId]);
        $ageLabels = ['< 25 (Gen Z)', '25 - 34', '35 - 44', '45 - 54', '55+'];
        $ageCounts = [
            (int) ($ageRow['under_25'] ?? 0),
            (int) ($ageRow['age_25_34'] ?? 0),
            (int) ($ageRow['age_35_44'] ?? 0),
            (int) ($ageRow['age_45_54'] ?? 0),
            (int) ($ageRow['age_55_plus'] ?? 0),
        ];

        // Tenure (Seniority) Distribution (<1 yr, 1-2 yrs, 3-5 yrs, 5+ yrs)
        $tenureSql = "SELECT 
                        SUM(CASE WHEN TIMESTAMPDIFF(YEAR, hire_date, CURDATE()) < 1 THEN 1 ELSE 0 END) as yr_0_1,
                        SUM(CASE WHEN TIMESTAMPDIFF(YEAR, hire_date, CURDATE()) BETWEEN 1 AND 2 THEN 1 ELSE 0 END) as yr_1_2,
                        SUM(CASE WHEN TIMESTAMPDIFF(YEAR, hire_date, CURDATE()) BETWEEN 3 AND 5 THEN 1 ELSE 0 END) as yr_3_5,
                        SUM(CASE WHEN TIMESTAMPDIFF(YEAR, hire_date, CURDATE()) > 5 THEN 1 ELSE 0 END) as yr_5_plus
                      FROM employees 
                      WHERE company_id = ? AND status = 'active'";
        $tenureRow = $this->dbQueryFirst($tenureSql, [$companyId]);
        $tenureLabels = [
            '< 1 ' . __('analytics.tenure_year'),
            '1 - 2 ' . __('analytics.tenure_years'),
            '3 - 5 ' . __('analytics.tenure_years'),
            '5+ ' . __('analytics.tenure_years')
        ];
        $tenureCounts = [
            (int) ($tenureRow['yr_0_1'] ?? 0),
            (int) ($tenureRow['yr_1_2'] ?? 0),
            (int) ($tenureRow['yr_3_5'] ?? 0),
            (int) ($tenureRow['yr_5_plus'] ?? 0),
        ];

        // Employment Type Breakdown (Full-time, Part-time, Intern, Contractor)
        $typeSql = "SELECT employment_type, COUNT(*) as count 
                    FROM employees 
                    WHERE company_id = ? AND status = 'active' 
                    GROUP BY employment_type";
        $typeRows = $this->dbQuery($typeSql, [$companyId]);
        $typeLabels = [];
        $typeCounts = [];
        $typeMap = [
            'full_time'  => __('employees.full_time'),
            'part_time'  => __('employees.part_time'),
            'intern'     => __('employees.intern'),
            'contractor' => __('employees.contractor')
        ];
        foreach ($typeRows as $tr) {
            $t = !empty($tr['employment_type']) ? $tr['employment_type'] : 'full_time';
            $typeLabels[] = $typeMap[$t] ?? ucfirst((string)$t);
            $typeCounts[] = (int) $tr['count'];
        }

        // ══════════════════════════════════════════════════════════════════════
        // 2. PAYROLL & COMPENSATION ANALYTICS
        // ══════════════════════════════════════════════════════════════════════

        // Monthly Payroll Cost Trend (Last 6 processed/paid periods)
        $payrollTrendSql = "SELECT pp.year, pp.month, pp.name,
                                   COALESCE(SUM(pi.gross_salary), 0) as total_gross,
                                   COALESCE(SUM(pi.net_salary), 0) as total_net,
                                   COALESCE(SUM(pi.total_deductions), 0) as total_deductions
                            FROM payroll_periods pp
                            LEFT JOIN payroll_items pi ON pi.period_id = pp.id
                            WHERE pp.company_id = ?
                            GROUP BY pp.id
                            ORDER BY pp.year ASC, pp.month ASC
                            LIMIT 6";
        $monthNames = [
            1 => __('analytics.month_jan'),
            2 => __('analytics.month_feb'),
            3 => __('analytics.month_mar'),
            4 => __('analytics.month_apr'),
            5 => __('analytics.month_may'),
            6 => __('analytics.month_jun'),
            7 => __('analytics.month_jul'),
            8 => __('analytics.month_aug'),
            9 => __('analytics.month_sep'),
            10 => __('analytics.month_oct'),
            11 => __('analytics.month_nov'),
            12 => __('analytics.month_dec'),
        ];
        $payrollTrendRows = $this->dbQuery($payrollTrendSql, [$companyId]);
        $payrollMonths = [];
        $payrollGross = [];
        $payrollNet = [];
        $payrollDeductions = [];
        foreach ($payrollTrendRows as $ptr) {
            $mNum = (int) $ptr['month'];
            $monthName = $monthNames[$mNum] ?? date('M', mktime(0, 0, 0, $mNum, 10));
            $payrollMonths[] = $monthName . ' ' . $ptr['year'];
            $payrollGross[] = (float) $ptr['total_gross'];
            $payrollNet[] = (float) $ptr['total_net'];
            $payrollDeductions[] = (float) $ptr['total_deductions'];
        }

        // Salary Brackets (<50k, 50k-70k, 70k-90k, 90k+)
        $bracketSql = "SELECT 
                        SUM(CASE WHEN base_salary < 50000 THEN 1 ELSE 0 END) as b1,
                        SUM(CASE WHEN base_salary BETWEEN 50000 AND 69999 THEN 1 ELSE 0 END) as b2,
                        SUM(CASE WHEN base_salary BETWEEN 70000 AND 89999 THEN 1 ELSE 0 END) as b3,
                        SUM(CASE WHEN base_salary >= 90000 THEN 1 ELSE 0 END) as b4
                       FROM employees 
                       WHERE company_id = ? AND status = 'active'";
        $bracketRow = $this->dbQueryFirst($bracketSql, [$companyId]);
        $salaryBracketLabels = ['< 50.000 ₺', '50.000 - 70.000 ₺', '70.000 - 90.000 ₺', '90.000+ ₺'];
        $salaryBracketCounts = [
            (int) ($bracketRow['b1'] ?? 0),
            (int) ($bracketRow['b2'] ?? 0),
            (int) ($bracketRow['b3'] ?? 0),
            (int) ($bracketRow['b4'] ?? 0),
        ];

        // ══════════════════════════════════════════════════════════════════════
        // 3. ATTENDANCE & PDKS METRICS
        // ══════════════════════════════════════════════════════════════════════

        // Daily Attendance Count (Last 14 days)
        $attDaysSql = "SELECT date, 
                              SUM(CASE WHEN status IN ('present', 'late') THEN 1 ELSE 0 END) as present_count,
                              SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) as late_count
                       FROM attendance_logs
                       WHERE company_id = ? AND date >= DATE_SUB(CURDATE(), INTERVAL 14 DAY)
                       GROUP BY date
                       ORDER BY date ASC";
        $attDaysRows = $this->dbQuery($attDaysSql, [$companyId]);
        $attTrendDates = [];
        $attTrendPresents = [];
        $attTrendLates = [];
        foreach ($attDaysRows as $adr) {
            $dTs = strtotime($adr['date']);
            $dayNum = date('d', $dTs);
            $mIndex = (int) date('n', $dTs);
            $monthShort = $monthNames[$mIndex] ?? date('M', $dTs);
            $attTrendDates[] = $dayNum . ' ' . $monthShort;
            $attTrendPresents[] = (int) $adr['present_count'];
            $attTrendLates[] = (int) $adr['late_count'];
        }

        // Punctuality & Status Distribution
        $attStatusSql = "SELECT status, COUNT(*) as count 
                         FROM attendance_logs 
                         WHERE company_id = ? 
                         GROUP BY status";
        $attStatusRows = $this->dbQuery($attStatusSql, [$companyId]);
        $attStatusLabels = [];
        $attStatusCounts = [];
        $attMap = [
            'present'  => __('attendance.status_present'),
            'late'     => __('attendance.status_late'),
            'absent'   => __('attendance.status_absent'),
            'half_day' => __('attendance.status_half_day'),
        ];
        foreach ($attStatusRows as $asr) {
            $s = $asr['status'] ?? 'present';
            $attStatusLabels[] = $attMap[$s] ?? ucfirst($s);
            $attStatusCounts[] = (int) $asr['count'];
        }

        // ══════════════════════════════════════════════════════════════════════
        // 4. LEAVES & ABSENTEEISM
        // ══════════════════════════════════════════════════════════════════════

        // Leave Types breakdown
        $leaveModel = new LeaveRequest();
        $leaveUsage = $leaveModel->query("
            SELECT lt.name, COALESCE(SUM(lr.days_count), 0) AS total_days
            FROM leave_types lt
            LEFT JOIN leave_requests lr ON lr.leave_type_id = lt.id AND lr.status = 'approved'
            WHERE lt.company_id = ?
            GROUP BY lt.id
        ", [$companyId]);

        $leaveTypeMap = [
            'annual leave'        => __('leaves.annual_leave'),
            'yıllık izin'         => __('leaves.annual_leave'),
            'sick leave'          => __('leaves.sick_leave'),
            'hastalık izni'       => __('leaves.sick_leave'),
            'unpaid leave'        => __('leaves.unpaid_leave'),
            'ücretsiz izin'       => __('leaves.unpaid_leave'),
            'maternity leave'     => __('leaves.maternity_leave'),
            'doğum izni'          => __('leaves.maternity_leave'),
            'paternity leave'     => __('leaves.paternity_leave'),
            'babalık izni'        => __('leaves.paternity_leave'),
            'emergency leave'     => __('leaves.emergency_leave'),
            'acil durum izni'     => __('leaves.emergency_leave'),
            'compassionate leave' => __('leaves.compassionate_leave'),
            'vefat izni'          => __('leaves.compassionate_leave'),
            'study leave'         => __('leaves.study_leave'),
            'eğitim izni'         => __('leaves.study_leave'),
        ];
        $localizeLeave = function($name) use ($leaveTypeMap) {
            $clean = mb_strtolower(trim((string)$name), 'UTF-8');
            return $leaveTypeMap[$clean] ?? (string)$name;
        };
        $leaveLabels = [];
        $leaveDays   = [];
        foreach ($leaveUsage as $lu) {
            $leaveLabels[] = $localizeLeave($lu['name']);
            $leaveDays[]   = (float) $lu['total_days'];
        }

        // Monthly Leave Days Trend (over the current year)
        $leaveMonthSql = "SELECT MONTH(start_date) as month, SUM(days_count) as total_days
                          FROM leave_requests
                          WHERE company_id = ? AND status = 'approved' AND YEAR(start_date) = ?
                          GROUP BY MONTH(start_date)
                          ORDER BY month ASC";
        $leaveMonthRows = $this->dbQuery($leaveMonthSql, [$companyId, $selectedYear]);
        $leaveMonthlyMap = array_fill(1, 12, 0);
        foreach ($leaveMonthRows as $lmr) {
            $leaveMonthlyMap[(int) $lmr['month']] = (float) $lmr['total_days'];
        }
        $leaveTrendMonths = [
            __('analytics.month_jan'), __('analytics.month_feb'), __('analytics.month_mar'),
            __('analytics.month_apr'), __('analytics.month_may'), __('analytics.month_jun'),
            __('analytics.month_jul'), __('analytics.month_aug'), __('analytics.month_sep'),
            __('analytics.month_oct'), __('analytics.month_nov'), __('analytics.month_dec')
        ];
        $leaveTrendDays   = array_values($leaveMonthlyMap);

        // ══════════════════════════════════════════════════════════════════════
        // 5. RECRUITMENT ATS & PERFORMANCE
        // ══════════════════════════════════════════════════════════════════════

        // Applicant Stages Funnel
        $appStageSql = "SELECT stage, COUNT(*) as count 
                        FROM applicants 
                        WHERE company_id = ? 
                        GROUP BY stage";
        $appStageRows = $this->dbQuery($appStageSql, [$companyId]);
        $stageOrder = ['applied', 'screening', 'interview', 'offered', 'hired', 'rejected'];
        $stageMap = [
            'applied'   => __('recruitment.stage_applied'),
            'screening' => __('recruitment.stage_screening'),
            'interview' => __('recruitment.stage_interview'),
            'offered'   => __('recruitment.stage_offered'),
            'hired'     => __('recruitment.stage_hired'),
            'rejected'  => __('recruitment.stage_rejected'),
        ];
        $stageRowMap = [];
        foreach ($appStageRows as $asr) {
            $stageRowMap[$asr['stage']] = (int) $asr['count'];
        }
        $funnelLabels = [];
        $funnelCounts = [];
        foreach ($stageOrder as $stg) {
            $funnelLabels[] = $stageMap[$stg] ?? ucfirst($stg);
            $funnelCounts[] = $stageRowMap[$stg] ?? 0;
        }

        // Performance Ratings & Average Scores
        $perfSql = "SELECT overall_rating, COUNT(*) as count, AVG(score) as avg_score
                    FROM performance_reviews 
                    WHERE company_id = ? 
                    GROUP BY overall_rating";
        $perfRows = $this->dbQuery($perfSql, [$companyId]);
        $perfRatingMap = [
            'excellent'         => __('performance.rating_excellent') . ' (90-100)',
            'good'              => __('performance.rating_good') . ' (75-89)',
            'satisfactory'      => __('performance.rating_satisfactory') . ' (60-74)',
            'needs_improvement' => __('performance.rating_needs_improvement') . ' (<60)',
        ];
        $perfLabels = [];
        $perfCounts = [];
        foreach ($perfRows as $pr) {
            $r = $pr['overall_rating'] ?? 'good';
            $perfLabels[] = $perfRatingMap[$r] ?? ucfirst($r);
            $perfCounts[] = (int) $pr['count'];
        }

        // Department Average Performance Scores (Radar Chart)
        $perfDeptSql = "SELECT d.name, COALESCE(AVG(pr.score), 0) as avg_score
                        FROM departments d
                        LEFT JOIN employees e ON e.department_id = d.id
                        LEFT JOIN performance_reviews pr ON pr.employee_id = e.id
                        WHERE d.company_id = ?
                        GROUP BY d.id
                        HAVING avg_score > 0";
        $perfDeptRows = $this->dbQuery($perfDeptSql, [$companyId]);
        $radarDeptLabels = array_map($localizeDept, array_column($perfDeptRows, 'name'));
        $radarDeptScores = array_map(function($v) { return round((float)$v, 1); }, array_column($perfDeptRows, 'avg_score'));

        // High-level Overall KPI Summary calculations
        $totalEmployees = (int) ($stats['total'] ?? 0);
        $activeEmployees = (int) ($stats['active'] ?? 0);
        $avgSalaryAll = (float) $this->dbValue("SELECT AVG(base_salary) FROM employees WHERE company_id = ? AND status = 'active'", [$companyId]);
        $totalMonthlyCost = (float) $this->dbValue("SELECT SUM(base_salary) FROM employees WHERE company_id = ? AND status = 'active'", [$companyId]);
        $totalLeaveApproved = (float) array_sum($leaveDays);
        $turnoverRate = $totalEmployees > 0 ? round(((int)($stats['terminated'] ?? 0) / $totalEmployees) * 100, 1) : 0;

        // Peopleoma Flight Risk Prediction Engine & Overtime Cost Analytics
        $flightRisk = $this->getFlightRiskAnalysis($companyId, $avgSalaryAll);
        $overtimeStats = $this->getOvertimeAnalytics($companyId, $selectedYear, $avgSalaryAll);

        $this->view('analytics.index', [
            'pageTitle'           => __('general.analytics'),
            'selectedYear'        => $selectedYear,
            'selectedDept'        => $selectedDept,
            'activeTab'           => $activeTab,
            'departments'         => $departments,
            'stats'               => $stats,
            'kpis'                => [
                'total_employees'   => $totalEmployees,
                'active_employees'  => $activeEmployees,
                'avg_salary'        => $avgSalaryAll,
                'total_salary_cost' => $totalMonthlyCost,
                'total_leaves'      => $totalLeaveApproved,
                'turnover_rate'     => $turnoverRate,
                'total_applicants'  => array_sum($funnelCounts),
            ],
            'flightRisk'          => $flightRisk,
            'overtimeStats'       => $overtimeStats,
            // Demographics
            'deptLabels'          => $deptLabels,
            'deptCounts'          => $deptCounts,
            'deptAvgSalaries'     => $deptAvgSalaries,
            'deptTotalSalaries'   => $deptTotalSalaries,
            'genderLabels'        => $genderLabels,
            'genderCounts'        => $genderCounts,
            'ageLabels'           => $ageLabels,
            'ageCounts'           => $ageCounts,
            'tenureLabels'        => $tenureLabels,
            'tenureCounts'        => $tenureCounts,
            'typeLabels'          => $typeLabels,
            'typeCounts'          => $typeCounts,
            // Payroll
            'payrollMonths'       => $payrollMonths,
            'payrollGross'        => $payrollGross,
            'payrollNet'          => $payrollNet,
            'payrollDeductions'   => $payrollDeductions,
            'salaryBracketLabels' => $salaryBracketLabels,
            'salaryBracketCounts' => $salaryBracketCounts,
            // Attendance
            'attTrendDates'       => $attTrendDates,
            'attTrendPresents'    => $attTrendPresents,
            'attTrendLates'       => $attTrendLates,
            'attStatusLabels'     => $attStatusLabels,
            'attStatusCounts'     => $attStatusCounts,
            // Leaves
            'leaveLabels'         => $leaveLabels,
            'leaveDays'           => $leaveDays,
            'leaveTrendMonths'    => $leaveTrendMonths,
            'leaveTrendDays'      => $leaveTrendDays,
            // ATS & Performance
            'funnelLabels'        => $funnelLabels,
            'funnelCounts'        => $funnelCounts,
            'perfLabels'          => $perfLabels,
            'perfCounts'          => $perfCounts,
            'radarDeptLabels'     => $radarDeptLabels,
            'radarDeptScores'     => $radarDeptScores,
        ]);
    }

    public function export(): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);

        $type = trim((string) ($this->query('type') ?? 'workforce'));
        $db = Database::getInstance();
        $companyId = Auth::companyId();

        if ($type === 'payroll') {
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename=payroll_report_' . date('Ymd_His') . '.csv');
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM
            fputcsv($out, [
                __('analytics.csv_period'),
                __('analytics.csv_employee_code'),
                __('analytics.csv_employee'),
                __('analytics.csv_department'),
                __('analytics.csv_base_salary'),
                __('analytics.csv_gross_salary'),
                __('analytics.csv_total_deductions'),
                __('analytics.csv_net_salary')
            ]);

            $sql = "SELECT pp.name as period_name, e.employee_code, CONCAT(e.first_name, ' ', e.last_name) as full_name,
                           d.name as dept_name, pi.base_salary, pi.gross_salary, pi.total_deductions, pi.net_salary
                    FROM payroll_items pi
                    JOIN payroll_periods pp ON pi.period_id = pp.id
                    JOIN employees e ON pi.employee_id = e.id
                    LEFT JOIN departments d ON e.department_id = d.id
                    WHERE pi.company_id = ?
                    ORDER BY pp.year DESC, pp.month DESC, e.first_name ASC";
            $stmt = $db->prepare($sql);
            $stmt->execute([$companyId]);
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            foreach ($rows as $r) {
                fputcsv($out, [
                    sanitize_csv_cell($r['period_name']),
                    sanitize_csv_cell($r['employee_code']),
                    sanitize_csv_cell($r['full_name']),
                    sanitize_csv_cell($r['dept_name']),
                    sanitize_csv_cell($r['base_salary']),
                    sanitize_csv_cell($r['gross_salary']),
                    sanitize_csv_cell($r['total_deductions']),
                    sanitize_csv_cell($r['net_salary']),
                ]);
            }
            fclose($out);
            exit;
        } elseif ($type === 'leaves') {
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename=leaves_report_' . date('Ymd_His') . '.csv');
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM
            fputcsv($out, [
                __('analytics.csv_employee'),
                __('analytics.csv_department'),
                __('analytics.csv_leave_type'),
                __('analytics.csv_start_date'),
                __('analytics.csv_end_date'),
                __('analytics.csv_days_count'),
                __('analytics.csv_status'),
                __('analytics.csv_reason')
            ]);

            $sql = "SELECT CONCAT(e.first_name, ' ', e.last_name) as full_name, d.name as dept_name,
                           lt.name as leave_type, lr.start_date, lr.end_date, lr.days_count, lr.status, lr.reason
                    FROM leave_requests lr
                    JOIN employees e ON lr.employee_id = e.id
                    LEFT JOIN departments d ON e.department_id = d.id
                    JOIN leave_types lt ON lr.leave_type_id = lt.id
                    WHERE lr.company_id = ?
                    ORDER BY lr.start_date DESC";
            $stmt = $db->prepare($sql);
            $stmt->execute([$companyId]);
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            foreach ($rows as $r) {
                fputcsv($out, [
                    sanitize_csv_cell($r['full_name']),
                    sanitize_csv_cell($r['dept_name']),
                    sanitize_csv_cell($r['leave_type']),
                    sanitize_csv_cell($r['start_date']),
                    sanitize_csv_cell($r['end_date']),
                    sanitize_csv_cell($r['days_count']),
                    sanitize_csv_cell($r['status']),
                    sanitize_csv_cell($r['reason']),
                ]);
            }
            fclose($out);
            exit;
        }

        // Default: Workforce CSV
        $empModel = new Employee();
        $employees = $empModel->query("
            SELECT e.*, d.name as department_name, p.title as position_title
            FROM employees e
            LEFT JOIN departments d ON e.department_id = d.id
            LEFT JOIN positions p ON e.position_id = p.id
            WHERE e.company_id = ?
            ORDER BY e.first_name ASC
        ", [$companyId]);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=workforce_report_' . date('Ymd_His') . '.csv');

        $out = fopen('php://output', 'w');
        fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM
        fputcsv($out, [
            __('analytics.csv_id'),
            __('analytics.csv_employee_code'),
            __('analytics.csv_first_name'),
            __('analytics.csv_last_name'),
            __('analytics.csv_email'),
            __('analytics.csv_phone'),
            __('analytics.csv_department'),
            __('analytics.csv_position'),
            __('analytics.csv_hire_date'),
            __('analytics.csv_employment_type'),
            __('analytics.csv_status'),
            __('analytics.csv_base_salary'),
            __('analytics.csv_currency')
        ]);

        foreach ($employees as $e) {
            fputcsv($out, [
                $e['id'],
                $e['employee_code'],
                $e['first_name'],
                $e['last_name'],
                $e['email'],
                $e['phone'],
                $e['department_name'] ?? '—',
                $e['position_title'] ?? '—',
                $e['hire_date'],
                $e['employment_type'],
                $e['status'],
                $e['base_salary'],
                $e['currency'],
            ]);
        }

        fclose($out);
        exit;
    }

    /**
     * Peopleoma Flight Risk Prediction Engine & Executive Highlights
     */
    private function getFlightRiskAnalysis(int $companyId, float $avgCompanySalary): array
    {
        $sql = "SELECT e.id, e.first_name, e.last_name, e.photo, e.employee_code, e.hire_date, e.base_salary,
                       d.name as department_name, pos.title as position_title,
                       (SELECT pr.score FROM performance_reviews pr WHERE pr.employee_id = e.id ORDER BY pr.created_at DESC LIMIT 1) as perf_score,
                       (SELECT MAX(sh.effective_date) FROM salary_history sh WHERE sh.employee_id = e.id) as last_salary_change,
                       (SELECT COUNT(*) FROM attendance_logs al WHERE al.employee_id = e.id AND al.status = 'late' AND al.date >= DATE_SUB(CURDATE(), INTERVAL 60 DAY)) as recent_lates,
                       (SELECT COALESCE(SUM(lr.days_count), 0) FROM leave_requests lr WHERE lr.employee_id = e.id AND lr.status = 'approved' AND YEAR(lr.start_date) = YEAR(CURDATE())) as used_leaves
                FROM employees e
                LEFT JOIN departments d ON d.id = e.department_id
                LEFT JOIN positions pos ON pos.id = e.position_id
                WHERE e.company_id = ? AND e.status = 'active'";
        $rows = $this->dbQuery($sql, [$companyId]);

        $evaluated = [];
        $highCount = 0;
        $medCount = 0;
        $lowCount = 0;

        foreach ($rows as $r) {
            $score = 15; // baseline
            $drivers = [];

            // 1. Tenure factor (6 to 24 months is prime flight risk window)
            $tenureDays = !empty($r['hire_date']) ? (int)((time() - strtotime($r['hire_date'])) / 86400) : 0;
            if ($tenureDays >= 180 && $tenureDays <= 730) {
                $score += 25;
                $drivers[] = __('analytics.risk_driver_tenure_window');
            } elseif ($tenureDays > 1095) {
                $score += 15;
                $drivers[] = __('analytics.risk_driver_stagnation');
            }

            // 2. Salary stagnation factor
            $lastSalDate = $r['last_salary_change'] ?: $r['hire_date'];
            if ($lastSalDate) {
                $salDays = (int)((time() - strtotime($lastSalDate)) / 86400);
                if ($salDays > 365) {
                    $score += 25;
                    $drivers[] = __('analytics.risk_driver_salary_stagnant');
                }
            }
            if ((float)$r['base_salary'] > 0 && (float)$r['base_salary'] < ($avgCompanySalary * 0.8)) {
                $score += 15;
                $drivers[] = __('analytics.risk_driver_below_market');
            }

            // 3. Performance score factor
            if ($r['perf_score'] !== null) {
                $pScore = (float)$r['perf_score'];
                if ($pScore < 3.0) {
                    $score += 20;
                    $drivers[] = __('analytics.risk_driver_low_performance');
                } elseif ($pScore >= 4.5) {
                    $score += 10;
                    $drivers[] = __('analytics.risk_driver_star_headhunt');
                }
            }

            // 4. Attendance irregularities
            $lates = (int)$r['recent_lates'];
            if ($lates >= 3) {
                $score += 15;
                $drivers[] = __('analytics.risk_driver_attendance_drop');
            }

            // 5. High unused leave / potential burnout
            if ((float)$r['used_leaves'] == 0 && $tenureDays > 365) {
                $score += 10;
                $drivers[] = __('analytics.risk_driver_burnout_no_leave');
            }

            $score = min(98, max(5, $score));

            if ($score >= 65) {
                $level = 'high';
                $highCount++;
                $recAction = __('analytics.rec_action_review_compensation');
            } elseif ($score >= 40) {
                $level = 'medium';
                $medCount++;
                $recAction = __('analytics.rec_action_one_on_one');
            } else {
                $level = 'low';
                $lowCount++;
                $recAction = __('analytics.rec_action_maintain');
            }

            $evaluated[] = [
                'id'              => $r['id'],
                'first_name'      => $r['first_name'],
                'last_name'       => $r['last_name'],
                'employee_code'   => $r['employee_code'],
                'photo'           => $r['photo'],
                'department_name' => $r['department_name'] ?? '—',
                'position_title'  => $r['position_title'] ?? '—',
                'hire_date'       => $r['hire_date'],
                'risk_score'      => $score,
                'risk_level'      => $level,
                'drivers'         => array_slice($drivers, 0, 2),
                'primary_driver'  => !empty($drivers[0]) ? $drivers[0] : __('analytics.risk_driver_general'),
                'rec_action'      => $recAction,
            ];
        }

        // Sort by risk score DESC
        usort($evaluated, fn($a, $b) => $b['risk_score'] <=> $a['risk_score']);

        return [
            'total_evaluated' => count($evaluated),
            'high_count'      => $highCount,
            'med_count'       => $medCount,
            'low_count'       => $lowCount,
            'high_risk_list'  => array_slice($evaluated, 0, 8),
            'all_employees'   => $evaluated,
        ];
    }

    /**
     * Overtime (FM) & Undertime (EM) Cost Analysis
     */
    private function getOvertimeAnalytics(int $companyId, int $year, float $avgSalaryAll): array
    {
        $sql = "SELECT d.name as dept_name,
                       COALESCE(SUM(CASE WHEN al.hours_worked > 8 THEN (al.hours_worked - 8) ELSE 0 END), 0) as overtime_hours,
                       COALESCE(SUM(CASE WHEN al.hours_worked < 8 AND al.status = 'present' THEN (8 - al.hours_worked) ELSE 0 END), 0) as undertime_hours
                FROM departments d
                LEFT JOIN employees e ON e.department_id = d.id AND e.company_id = ?
                LEFT JOIN attendance_logs al ON al.employee_id = e.id AND al.company_id = ? AND YEAR(al.date) = ?
                WHERE d.company_id = ?
                GROUP BY d.id
                ORDER BY overtime_hours DESC";
        $rows = $this->dbQuery($sql, [$companyId, $companyId, $year, $companyId]);

        $totalOvertime = 0.0;
        $totalUndertime = 0.0;
        $deptLabels = [];
        $deptHours = [];

        foreach ($rows as $r) {
            $ot = (float)$r['overtime_hours'];
            $ut = (float)$r['undertime_hours'];
            $totalOvertime += $ot;
            $totalUndertime += $ut;
            if ($ot > 0 || count($deptLabels) < 5) {
                $deptLabels[] = $r['dept_name'];
                $deptHours[] = round($ot, 1);
            }
        }

        // Standard hourly rate estimate = base salary / 225 hours * 1.5 overtime factor
        $hourlyRate = $avgSalaryAll > 0 ? ($avgSalaryAll / 225) : 150.0;
        $estOvertimeCost = round($totalOvertime * ($hourlyRate * 1.5), 2);

        return [
            'total_overtime_hours'  => round($totalOvertime, 1),
            'total_undertime_hours' => round($totalUndertime, 1),
            'est_overtime_cost'     => $estOvertimeCost,
            'dept_labels'           => $deptLabels,
            'dept_hours'            => $deptHours,
        ];
    }
}
