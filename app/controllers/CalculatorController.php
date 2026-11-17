<?php
/**
 * Calculator Controller
 * Central Calculation Tools Hub (Hesaplama Araçları)
 * Developed for HR Management System
 */
require_once ROOT . '/app/services/CalculationEngine.php';

class CalculatorController extends Controller
{
    /**
     * Main Calculation Tools Hub View
     */
    public function index(): void
    {
        Auth::requireLogin();

        $activeTab = trim((string)($this->query('tab') ?? 'salary'));
        $validTabs = ['salary', 'severance', 'notice', 'unused_leave', 'overtime', 'raise', 'meal'];
        if (!in_array($activeTab, $validTabs, true)) {
            $activeTab = 'salary';
        }

        // Benchmark defaults for 2026
        $benchmarks = [
            'minimum_wage_gross' => CalculationEngine::MINIMUM_WAGE_GROSS,
            'severance_cap'      => CalculationEngine::SEVERANCE_CAP_2026,
            'daily_meal_exempt'  => CalculationEngine::DAILY_MEAL_TAX_EXEMPT,
            'stamp_tax_rate'     => CalculationEngine::STAMP_TAX_RATE,
        ];

        $this->view('calculators.index', [
            'pageTitle'  => __('calculators.title'),
            'activeTab'  => $activeTab,
            'benchmarks' => $benchmarks,
        ]);
    }

    /**
     * Unified AJAX API endpoint for live calculations
     */
    public function calculate(): void
    {
        if (!Auth::check()) {
            http_response_code(401);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['error' => 'Unauthenticated']);
            exit;
        }

        $input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
        $tool = trim((string)($input['tool'] ?? 'salary'));

        header('Content-Type: application/json; charset=utf-8');

        try {
            switch ($tool) {
                case 'salary':
                    $amount     = (float)($input['amount'] ?? 45000);
                    $type       = trim((string)($input['type'] ?? 'gross_to_net'));
                    $isRetired  = !empty($input['is_retired']);
                    $cumulative = (float)($input['cumulative'] ?? 0.0);
                    $options    = (array)($input['options'] ?? []);
                    $result     = CalculationEngine::calculateSalary($amount, $type, $isRetired, $cumulative, $options);
                    break;

                case 'severance':
                    $startDate  = trim((string)($input['start_date'] ?? date('Y-m-d', strtotime('-3 years'))));
                    $endDate    = trim((string)($input['end_date'] ?? date('Y-m-d')));
                    $baseGross  = (float)($input['base_gross'] ?? 40000);
                    $allowances = (float)($input['allowances'] ?? 0.0);
                    $customCap  = !empty($input['custom_cap']) ? (float)$input['custom_cap'] : null;
                    $result     = CalculationEngine::calculateSeverance($startDate, $endDate, $baseGross, $allowances, $customCap);
                    break;

                case 'notice':
                    $tenureMonths = (float)($input['tenure_months'] ?? 24);
                    $baseGross    = (float)($input['base_gross'] ?? 40000);
                    $taxBracket   = (float)($input['tax_bracket_rate'] ?? 0.15);
                    $result       = CalculationEngine::calculateNotice($tenureMonths, $baseGross, $taxBracket);
                    break;

                case 'unused_leave':
                    $leaveDays  = (int)($input['leave_days'] ?? 14);
                    $baseGross  = (float)($input['base_gross'] ?? 40000);
                    $taxBracket = (float)($input['tax_bracket_rate'] ?? 0.15);
                    $result     = CalculationEngine::calculateUnusedLeave($leaveDays, $baseGross, $taxBracket);
                    break;

                case 'overtime':
                    $baseGross    = (float)($input['base_gross'] ?? 40000);
                    $normalHours  = (float)($input['normal_hours'] ?? 10);
                    $holidayHours = (float)($input['holiday_hours'] ?? 0);
                    $result       = CalculationEngine::calculateOvertime($baseGross, $normalHours, $holidayHours);
                    break;

                case 'raise':
                    $currentGross = (float)($input['current_gross'] ?? 40000);
                    $raisePercent = (float)($input['raise_percent'] ?? 25);
                    $targetGross  = !empty($input['target_gross']) ? (float)$input['target_gross'] : null;
                    $result       = CalculationEngine::calculateSalaryRaise($currentGross, $raisePercent, $targetGross);
                    break;

                case 'meal':
                    $dailyAmount   = (float)($input['daily_amount'] ?? 300);
                    $workDays      = (int)($input['work_days'] ?? 22);
                    $employeeCount = (int)($input['employee_count'] ?? 10);
                    $result        = CalculationEngine::calculateMealSavings($dailyAmount, $workDays, $employeeCount);
                    break;

                default:
                    throw new InvalidArgumentException("Unknown calculation tool: $tool");
            }

            echo json_encode(['success' => true, 'data' => $result]);
        } catch (\Throwable $e) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
        exit;
    }
}
