<?php
/**
 * Payroll Controller
 * Fully equipped with Turkish Labor Law (İş Kanunu No. 4857) calculation engine,
 * Detailed Çarşaf Bordro (Payroll Sheet), Bank Transfer Export, and Payslips.
 * Developed for HR Management System
 */
require_once ROOT . '/app/models/PayrollPeriod.php';
require_once ROOT . '/app/models/PayrollItem.php';
require_once ROOT . '/app/models/Employee.php';
require_once ROOT . '/app/services/PayrollEngine.php';

class PayrollController extends Controller
{
    public function index(): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);

        $periodModel = new PayrollPeriod();
        $periods     = $periodModel->getAllWithItemCount();

        $this->view('payroll.index', [
            'pageTitle' => __('payroll.title'),
            'periods'   => $periods,
        ]);
    }

    public function simulator(): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);

        // Check if ajax request for instant calculation
        if (isset($_GET['ajax']) && $_GET['ajax'] == '1') {
            header('Content-Type: application/json; charset=utf-8');
            $type        = trim($_GET['type'] ?? 'gross_to_net');
            $amount      = (float) ($_GET['amount'] ?? 0.0);
            $cumulative  = (float) ($_GET['cumulative'] ?? 0.0);
            $otHours     = (float) ($_GET['overtime_hours'] ?? 0.0);
            $bonus       = (float) ($_GET['bonus'] ?? 0.0);
            $allowances  = (float) ($_GET['allowances'] ?? 0.0);
            $advance     = (float) ($_GET['advance'] ?? 0.0);
            $garnishment = (float) ($_GET['garnishment'] ?? 0.0);
            $bes         = (float) ($_GET['bes'] ?? 0.0);

            if ($type === 'net_to_gross') {
                $calc = PayrollEngine::calculateFromNet($amount, $cumulative);
            } else {
                $calc = PayrollEngine::calculate($amount, $cumulative, [
                    'overtime_hours'        => $otHours,
                    'bonus'                 => $bonus,
                    'allowances'            => $allowances,
                    'advance_deduction'     => $advance,
                    'garnishment_deduction' => $garnishment,
                    'bes_deduction'         => $bes,
                ]);
            }
            echo json_encode(['status' => 'success', 'data' => $calc]);
            exit;
        }

        $this->view('payroll.simulator', [
            'pageTitle' => __('payroll.simulator_title') ?? 'Bordro & Maaş Simülatörü',
        ]);
    }

    public function create(): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);

        $this->view('payroll.create', [
            'pageTitle' => __('payroll.create_period'),
        ]);
    }

    public function store(): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);

        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $year  = (int) $_POST['year'];
        $month = (int) $_POST['month'];
        $name  = trim($_POST['name'] ?? __('payroll.period_title', ['month' => __('payroll.month_' . $month), 'year' => $year]));

        $periodModel = new PayrollPeriod();
        $id = $periodModel->create([
            'year'   => $year,
            'month'  => $month,
            'name'   => $name,
            'status' => 'draft',
        ]);

        $this->flash('success', __('payroll.period_created') ?? 'Bordro dönemi başarıyla oluşturuldu.');
        redirect('payroll/' . $id);
    }

    public function show(string $id): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);

        $periodModel = new PayrollPeriod();
        $itemModel   = new PayrollItem();

        $period = $periodModel->find((int) $id);
        if (!$period) {
            $this->abort(404);
            return;
        }

        $items = $itemModel->getByPeriod((int) $id);
        // If period has no items yet, automatically pull data from modules and calculate
        if (empty($items)) {
            $this->calculatePeriodItems((int) $id);
            $items = $itemModel->getByPeriod((int) $id);
        }

        $summary = $itemModel->getSummaryForPeriod((int) $id);

        $this->view('payroll.show', [
            'pageTitle' => $period['name'] ?? 'Bordro Dönemi',
            'period'    => $period,
            'items'     => $items,
            'summary'   => $summary,
        ]);
    }

    public function process(string $id): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);

        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $count = $this->calculatePeriodItems((int) $id);

        $this->flash('success', sprintf(__('payroll.payroll_processed') ?? 'Tüm çalışanlar (%d kişi) için PDKS, izin ve bordro verileri otomatik çekilerek bordro hesaplandı.', $count));
        redirect('payroll/' . $id);
    }

    /**
     * Pull data automatically from Employees, PDKS Attendance Logs, Shifts and Leave Requests,
     * then execute statutory Turkish payroll calculation via PayrollEngine.
     */
    private function calculatePeriodItems(int $periodId): int
    {
        $periodModel = new PayrollPeriod();
        $itemModel   = new PayrollItem();
        $empModel    = new Employee();

        $period = $periodModel->find($periodId);
        if (!$period) {
            return 0;
        }

        $companyId   = Auth::companyId();
        $periodYear  = (int) $period['year'];
        $periodMonth = (int) $period['month'];

        $employees = $empModel->all(['status' => 'active', 'company_id' => $companyId]);
        if (empty($employees)) {
            return 0;
        }

        $dateStart = sprintf('%04d-%02d-01', $periodYear, $periodMonth);
        $dateEnd   = date('Y-m-t', strtotime($dateStart));

        foreach ($employees as $emp) {
            $empId = (int) $emp['id'];

            // 1. Fetch existing item if any to preserve custom manual adjustments
            $existing = $itemModel->queryFirst(
                "SELECT * FROM payroll_items WHERE period_id = ? AND employee_id = ? AND company_id = ?",
                [$periodId, $empId, $companyId]
            );

            // 2. Base Salary: From employee profile, fallback to statutory minimum wage if empty
            $baseSalary = (float) ($emp['base_salary'] ?? 0);
            if ($baseSalary <= 0) {
                $baseSalary = ($existing && (float)$existing['base_salary'] > 0) ? (float)$existing['base_salary'] : PayrollEngine::MINIMUM_WAGE_GROSS;
            }

            // 3. Calculate cumulative income tax base for this year prior to this month
            $prevTaxBaseRow = $itemModel->queryFirst(
                "SELECT COALESCE(SUM(pi.tax_base), 0) AS cum_tax
                 FROM payroll_items pi
                 JOIN payroll_periods pp ON pp.id = pi.period_id
                 WHERE pi.employee_id = ? AND pi.company_id = ? AND pp.year = ? AND pp.month < ?",
                [$empId, $companyId, $periodYear, $periodMonth]
            );
            $cumulativeTaxBase = (float) ($prevTaxBaseRow['cum_tax'] ?? 0.0);

            // 4. PDKS Attendance Data (Overtime Hours from attendance_logs)
            $attData = $itemModel->queryFirst(
                "SELECT 
                    COUNT(id) AS days_logged,
                    COALESCE(SUM(
                        CASE 
                            WHEN hours_worked IS NOT NULL AND hours_worked > 8.0 THEN (hours_worked - 8.0)
                            WHEN clock_in IS NOT NULL AND clock_out IS NOT NULL AND (TIMESTAMPDIFF(MINUTE, clock_in, clock_out) / 60.0) > 8.0 THEN ((TIMESTAMPDIFF(MINUTE, clock_in, clock_out) / 60.0) - 8.0)
                            ELSE 0 
                        END
                    ), 0) AS calc_overtime
                 FROM attendance_logs
                 WHERE employee_id = ? AND company_id = ? AND date BETWEEN ? AND ?",
                [$empId, $companyId, $dateStart, $dateEnd]
            );
            $autoOvertime = (float) ($attData['calc_overtime'] ?? 0.0);

            // 5. Missing days: Unpaid approved leaves + unexcused absences
            $leaveData = $itemModel->queryFirst(
                "SELECT COALESCE(SUM(lr.days_count), 0) AS unpaid_days
                 FROM leave_requests lr
                 JOIN leave_types lt ON lt.id = lr.leave_type_id
                 WHERE lr.employee_id = ? AND lr.company_id = ? AND lr.status = 'approved' 
                   AND lt.is_paid = 0
                   AND lr.start_date <= ? AND lr.end_date >= ?",
                [$empId, $companyId, $dateEnd, $dateStart]
            );
            $unpaidDays = (int) ($leaveData['unpaid_days'] ?? 0);

            $absentData = $itemModel->queryFirst(
                "SELECT COUNT(*) AS absent_days
                 FROM attendance_logs
                 WHERE employee_id = ? AND company_id = ? AND date BETWEEN ? AND ?
                   AND status = 'absent'",
                [$empId, $companyId, $dateStart, $dateEnd]
            );
            $absentDays = (int) ($absentData['absent_days'] ?? 0);
            $autoMissingDays = $unpaidDays + $absentDays;

            // Merge options: use manual adjustment if set previously, otherwise auto-detected
            $overtimeHours = ($existing && isset($existing['overtime_hours']) && (float)$existing['overtime_hours'] > 0) ? (float) $existing['overtime_hours'] : $autoOvertime;
            $missingDays   = ($existing && isset($existing['missing_days']) && (int)$existing['missing_days'] > 0) ? (int) $existing['missing_days'] : $autoMissingDays;
            $bonus         = $existing ? (float) $existing['bonus'] : 0.0;
            $allowances    = $existing ? (float) $existing['allowances'] : 0.0;
            $advanceDeduct = $existing ? (float) $existing['advance_deduction'] : 0.0;
            $garnishment   = $existing ? (float) $existing['garnishment_deduction'] : 0.0;
            $besDeduct     = $existing ? (float) $existing['bes_deduction'] : 0.0;

            // 6. Run full statutory PayrollEngine calculation
            $calc = PayrollEngine::calculate($baseSalary, $cumulativeTaxBase, [
                'work_days'             => max(0, 30 - $missingDays),
                'missing_days'          => $missingDays,
                'overtime_hours'        => $overtimeHours,
                'bonus'                 => $bonus,
                'allowances'            => $allowances,
                'advance_deduction'     => $advanceDeduct,
                'garnishment_deduction' => $garnishment,
                'bes_deduction'         => $besDeduct,
            ]);

            $payload = [
                'base_salary'           => $calc['base_salary'],
                'work_days'             => $calc['work_days'],
                'missing_days'          => $calc['missing_days'],
                'overtime_hours'        => $calc['overtime_hours'],
                'overtime_amount'       => $calc['overtime_amount'],
                'bonus'                 => $calc['bonus'],
                'allowances'            => $calc['allowances'],
                'gross_salary'          => $calc['gross_salary'],
                'sgk_employee'          => $calc['sgk_employee'],
                'unemployment_employee' => $calc['unemployment_employee'],
                'tax_base'              => $calc['tax_base'],
                'cumulative_tax_base'   => $calc['cumulative_tax_base'],
                'income_tax'            => $calc['income_tax'],
                'tax_exemption'         => $calc['tax_exemption'],
                'stamp_tax'             => $calc['stamp_tax'],
                'stamp_tax_exemption'   => $calc['stamp_tax_exemption'],
                'advance_deduction'     => $calc['advance_deduction'],
                'garnishment_deduction' => $calc['garnishment_deduction'],
                'bes_deduction'         => $calc['bes_deduction'],
                'total_deductions'      => $calc['total_deductions'],
                'net_salary'            => $calc['net_salary'],
                'sgk_employer'          => $calc['sgk_employer'],
                'unemployment_employer' => $calc['unemployment_employer'],
                'total_employer_cost'   => $calc['total_employer_cost'],
            ];

            if ($existing) {
                $itemModel->update((int) $existing['id'], $payload);
            } else {
                $payload['period_id']   = $periodId;
                $payload['employee_id'] = $empId;
                $payload['company_id']  = $companyId;
                $itemModel->create($payload);
            }
        }

        $periodModel->update($periodId, [
            'status'       => 'completed',
            'processed_at' => date('Y-m-d H:i:s'),
        ]);

        return count($employees);
    }

    public function updateItem(string $id, string $itemId): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);

        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $itemModel = new PayrollItem();
        $item = $itemModel->find((int) $itemId);
        if (!$item || $item['period_id'] != (int) $id) {
            $this->abort(404);
            return;
        }

        $baseSalary     = (float) ($_POST['base_salary'] ?? $item['base_salary']);
        $missingDays    = (int) ($_POST['missing_days'] ?? 0);
        $overtimeHours  = (float) ($_POST['overtime_hours'] ?? 0.0);
        $bonus          = (float) ($_POST['bonus'] ?? 0.0);
        $allowances     = (float) ($_POST['allowances'] ?? 0.0);
        $advanceDeduct  = (float) ($_POST['advance_deduction'] ?? 0.0);
        $garnishment    = (float) ($_POST['garnishment_deduction'] ?? 0.0);
        $besDeduct      = (float) ($_POST['bes_deduction'] ?? 0.0);

        $calc = PayrollEngine::calculate($baseSalary, (float) $item['cumulative_tax_base'], [
            'work_days'             => max(0, 30 - $missingDays),
            'missing_days'          => $missingDays,
            'overtime_hours'        => $overtimeHours,
            'bonus'                 => $bonus,
            'allowances'            => $allowances,
            'advance_deduction'     => $advanceDeduct,
            'garnishment_deduction' => $garnishment,
            'bes_deduction'         => $besDeduct,
        ]);

        $itemModel->update((int) $itemId, [
            'base_salary'           => $calc['base_salary'],
            'work_days'             => $calc['work_days'],
            'missing_days'          => $calc['missing_days'],
            'overtime_hours'        => $calc['overtime_hours'],
            'overtime_amount'       => $calc['overtime_amount'],
            'bonus'                 => $calc['bonus'],
            'allowances'            => $calc['allowances'],
            'gross_salary'          => $calc['gross_salary'],
            'sgk_employee'          => $calc['sgk_employee'],
            'unemployment_employee' => $calc['unemployment_employee'],
            'tax_base'              => $calc['tax_base'],
            'income_tax'            => $calc['income_tax'],
            'tax_exemption'         => $calc['tax_exemption'],
            'stamp_tax'             => $calc['stamp_tax'],
            'stamp_tax_exemption'   => $calc['stamp_tax_exemption'],
            'advance_deduction'     => $calc['advance_deduction'],
            'garnishment_deduction' => $calc['garnishment_deduction'],
            'bes_deduction'         => $calc['bes_deduction'],
            'total_deductions'      => $calc['total_deductions'],
            'net_salary'            => $calc['net_salary'],
            'sgk_employer'          => $calc['sgk_employer'],
            'unemployment_employer' => $calc['unemployment_employer'],
            'total_employer_cost'   => $calc['total_employer_cost'],
        ]);

        $this->flash('success', __('payroll.item_updated') ?? 'Bordro kalemi başarıyla güncellendi.');
        redirect('payroll/' . $id);
    }

    public function bankList(string $id): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);

        $periodModel = new PayrollPeriod();
        $itemModel   = new PayrollItem();

        $period = $periodModel->find((int) $id);
        if (!$period) {
            $this->abort(404);
            return;
        }

        $items = $itemModel->getByPeriod((int) $id);

        $filename = 'Banka_Odeme_Listesi_' . preg_replace('/[^A-Za-z0-9_-]/', '_', $period['name']) . '.csv';

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        $output = fopen('php://output', 'w');
        // UTF-8 BOM for Excel Turkish character compatibility
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

        // Header Row
        fputcsv($output, [
            'Sıra No',
            'Personel Kodu',
            'Adı Soyadı',
            'TC Kimlik No',
            'Banka Adı',
            'IBAN',
            'Ödenecek Net Tutar (TL)',
            'Para Birimi',
            'Açıklama'
        ], ';');

        $rowNum = 1;
        $desc = $period['name'] . ' Maaş Ödemesi';

        foreach ($items as $item) {
            fputcsv($output, [
                $rowNum++,
                $item['employee_code'] ?? '',
                $item['employee_name'] ?? '',
                $item['national_id'] ?? '',
                $item['bank_name'] ?? 'Banka Belirtilmemiş',
                $item['iban'] ?? '',
                number_format((float) $item['net_salary'], 2, ',', ''),
                'TRY',
                $desc
            ], ';');
        }

        fclose($output);
        exit;
    }

    public function exportSheet(string $id): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);

        $periodModel = new PayrollPeriod();
        $itemModel   = new PayrollItem();

        $period = $periodModel->find((int) $id);
        if (!$period) {
            $this->abort(404);
            return;
        }

        $items = $itemModel->getByPeriod((int) $id);

        $filename = 'Carsaf_Bordro_' . preg_replace('/[^A-Za-z0-9_-]/', '_', $period['name']) . '.csv';

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        $output = fopen('php://output', 'w');
        // UTF-8 BOM
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

        // Column Headers
        fputcsv($output, [
            'Personel Kodu',
            'Ad Soyad',
            'TC Kimlik No',
            'Departman',
            'Pozisyon',
            'Temel Brüt Ücret',
            'Çalışılan Gün',
            'Eksik Gün',
            'Mesai Saati',
            'Mesai Tutarı',
            'Prim/İkramiye',
            'Yardımlar',
            'Toplam Brüt',
            'SGK İşçi (%14)',
            'İşsizlik İşçi (%1)',
            'GV Matrahı',
            'Kümülatif GV Matrahı',
            'Hesaplanan GV',
            'Asgari Ücret GV İstisnası',
            'Ödenecek GV',
            'Damga Vergisi',
            'DV İstisnası',
            'Ödenecek DV',
            'Avans Mahsubu',
            'İcra Kesintisi',
            'BES Kesintisi',
            'Toplam Kesintiler',
            'ÖDENECEK NET MAAŞ',
            'SGK İşveren (%15.5)',
            'İşveren İşsizlik (%2)',
            'TOPLAM İŞVEREN MALİYETİ'
        ], ';');

        foreach ($items as $item) {
            fputcsv($output, [
                $item['employee_code'] ?? '',
                $item['employee_name'] ?? '',
                $item['national_id'] ?? '',
                $item['department_name'] ?? '',
                $item['position_title'] ?? '',
                number_format((float) $item['base_salary'], 2, ',', ''),
                $item['work_days'] ?? 30,
                $item['missing_days'] ?? 0,
                $item['overtime_hours'] ?? 0,
                number_format((float) $item['overtime_amount'], 2, ',', ''),
                number_format((float) $item['bonus'], 2, ',', ''),
                number_format((float) $item['allowances'], 2, ',', ''),
                number_format((float) $item['gross_salary'], 2, ',', ''),
                number_format((float) $item['sgk_employee'], 2, ',', ''),
                number_format((float) $item['unemployment_employee'], 2, ',', ''),
                number_format((float) $item['tax_base'], 2, ',', ''),
                number_format((float) $item['cumulative_tax_base'], 2, ',', ''),
                number_format((float) ($item['income_tax'] + $item['tax_exemption']), 2, ',', ''),
                number_format((float) $item['tax_exemption'], 2, ',', ''),
                number_format((float) $item['income_tax'], 2, ',', ''),
                number_format((float) ($item['stamp_tax'] + $item['stamp_tax_exemption']), 2, ',', ''),
                number_format((float) $item['stamp_tax_exemption'], 2, ',', ''),
                number_format((float) $item['stamp_tax'], 2, ',', ''),
                number_format((float) $item['advance_deduction'], 2, ',', ''),
                number_format((float) $item['garnishment_deduction'], 2, ',', ''),
                number_format((float) $item['bes_deduction'], 2, ',', ''),
                number_format((float) $item['total_deductions'], 2, ',', ''),
                number_format((float) $item['net_salary'], 2, ',', ''),
                number_format((float) $item['sgk_employer'], 2, ',', ''),
                number_format((float) $item['unemployment_employer'], 2, ',', ''),
                number_format((float) $item['total_employer_cost'], 2, ',', '')
            ], ';');
        }

        fclose($output);
        exit;
    }

    public function slip(string $id, string $empId): void
    {
        $itemModel = new PayrollItem();
        $slip = $itemModel->getSlip((int) $id, (int) $empId);

        if (!$slip) {
            $this->abort(404);
            return;
        }

        $this->view('payroll.slip', [
            'pageTitle' => __('payroll.payslip') . ' - ' . ($slip['first_name'] ?? '') . ' ' . ($slip['last_name'] ?? ''),
            'slip'      => $slip,
        ]);
    }
}
