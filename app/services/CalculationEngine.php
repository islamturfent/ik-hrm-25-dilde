<?php
/**
 * CalculationEngine - Comprehensive HR, Payroll & Labor Law Calculation Service
 * Fully compliant with Turkish Labor Law (İş Kanunu No. 4857), Social Security (5510) and Income Tax Regulations.
 * Developed for HR Management System
 */
class CalculationEngine
{
    // Statutory Constants (2026 Benchmarks)
    public const MINIMUM_WAGE_GROSS      = 26005.50; // Güncel Brüt Asgari Ücret
    public const SGK_CEILING_MULTIPLIER  = 7.5;      // SGK Tavan Katsayısı
    public const SEVERANCE_CAP_2026      = 46655.40; // 2026 Kıdem Tazminatı Tavanı
    public const STAMP_TAX_RATE          = 0.00759;  // ‰7.59 Damga Vergisi
    public const DAILY_MEAL_TAX_EXEMPT   = 240.00;   // Günlük Yemek Gelir Vergisi İstisnası
    public const DAILY_MEAL_SGK_EXEMPT   = 205.18;   // Günlük Yemek SGK Prim İstisnası

    // Standard Rates
    public const SGK_EMPLOYEE_NORMAL     = 0.14;   // %14
    public const UNEMP_EMPLOYEE_NORMAL   = 0.01;   // %1
    public const SGK_EMPLOYER_NORMAL     = 0.155;  // %15.5 (5510 %5 Hazine indirimi ile)
    public const UNEMP_EMPLOYER_NORMAL   = 0.02;   // %2

    // Retired (SGDP) Rates
    public const SGDP_EMPLOYEE_RETIRED   = 0.075;  // %7.5 İşçi SGDP
    public const UNEMP_EMPLOYEE_RETIRED  = 0.0;    // Emeklide işsizlik kesintisi yok
    public const SGDP_EMPLOYER_RETIRED   = 0.245;  // %24.5 İşveren SGDP
    public const UNEMP_EMPLOYER_RETIRED  = 0.0;    // Emeklide işveren işsizlik yok

    // Progressive Income Tax Brackets (2026)
    public const TAX_BRACKETS = [
        ['limit' => 158000.0,  'rate' => 0.15],
        ['limit' => 330000.0,  'rate' => 0.20],
        ['limit' => 800000.0,  'rate' => 0.27],
        ['limit' => 4300000.0, 'rate' => 0.35],
        ['limit' => PHP_FLOAT_MAX, 'rate' => 0.40],
    ];

    /**
     * 1. Salary Calculation (Brütten Nete & Netten Brüte with SGDP / Retired support)
     */
    public static function calculateSalary(float $amount, string $type = 'gross_to_net', bool $isRetired = false, float $cumulative = 0.0, array $options = []): array
    {
        $amount = max(0.0, $amount);
        $cumulative = max(0.0, $cumulative);

        if ($type === 'net_to_gross') {
            return self::calculateNetToGross($amount, $isRetired, $cumulative, $options);
        }

        return self::calculateGrossToNet($amount, $isRetired, $cumulative, $options);
    }

    /**
     * Calculate Gross to Net
     */
    public static function calculateGrossToNet(float $baseGross, bool $isRetired = false, float $cumulative = 0.0, array $options = []): array
    {
        $overtimeHours   = (float)($options['overtime_hours'] ?? 0.0);
        $holidayHours    = (float)($options['holiday_hours'] ?? 0.0);
        $bonus           = (float)($options['bonus'] ?? 0.0);
        $allowances      = (float)($options['allowances'] ?? 0.0);
        $advanceDeduct   = (float)($options['advance_deduction'] ?? 0.0);
        $garnishment     = (float)($options['garnishment_deduction'] ?? 0.0);
        $besDeduct       = (float)($options['bes_deduction'] ?? 0.0);

        // Hourly base rate = base / 225
        $hourlyRate = $baseGross > 0 ? ($baseGross / 225.0) : 0.0;
        $overtimeAmount = round(($overtimeHours * $hourlyRate * 1.5) + ($holidayHours * $hourlyRate * 2.0), 2);

        $totalGross = round($baseGross + $overtimeAmount + $bonus + $allowances, 2);

        // SGK Base & Ceiling
        $sgkCeiling = self::MINIMUM_WAGE_GROSS * self::SGK_CEILING_MULTIPLIER;
        $sgkBase = min($totalGross, $sgkCeiling);

        // Employee Rates
        $sgkEmployeeRate = $isRetired ? self::SGDP_EMPLOYEE_RETIRED : self::SGK_EMPLOYEE_NORMAL;
        $unempEmployeeRate = $isRetired ? self::UNEMP_EMPLOYEE_RETIRED : self::UNEMP_EMPLOYEE_NORMAL;

        $sgkEmployee = round($sgkBase * $sgkEmployeeRate, 2);
        $unempEmployee = round($sgkBase * $unempEmployeeRate, 2);
        $totalSgkEmployee = round($sgkEmployee + $unempEmployee, 2);

        // Tax Base
        $taxBase = max(0.0, round($totalGross - $totalSgkEmployee, 2));

        // Income tax with brackets
        $calcIncomeTax = self::computeProgressiveTax($taxBase, $cumulative);

        // Minimum Wage Tax Exemption (Asgari Ücret İstisnası)
        $minWageSgk = self::MINIMUM_WAGE_GROSS * (self::SGK_EMPLOYEE_NORMAL + self::UNEMP_EMPLOYEE_NORMAL);
        $minWageTaxBase = max(0.0, self::MINIMUM_WAGE_GROSS - $minWageSgk);
        $minWageTaxExemption = self::computeProgressiveTax($minWageTaxBase, 0.0);
        $appliedTaxExemption = min($calcIncomeTax, $minWageTaxExemption);
        $payableIncomeTax = max(0.0, round($calcIncomeTax - $appliedTaxExemption, 2));

        // Stamp Tax & Exemption
        $calcStampTax = round($totalGross * self::STAMP_TAX_RATE, 2);
        $stampTaxExemption = round(min($totalGross, self::MINIMUM_WAGE_GROSS) * self::STAMP_TAX_RATE, 2);
        $payableStampTax = max(0.0, round($calcStampTax - $stampTaxExemption, 2));

        // Total Deductions
        $statutoryDeductions = round($totalSgkEmployee + $payableIncomeTax + $payableStampTax, 2);
        $specialDeductions = round($advanceDeduct + $garnishment + $besDeduct, 2);
        $totalDeductions = round($statutoryDeductions + $specialDeductions, 2);

        $netSalary = max(0.0, round($totalGross - $totalDeductions, 2));

        // Employer Costs
        $sgkEmployerRate = $isRetired ? self::SGDP_EMPLOYER_RETIRED : self::SGK_EMPLOYER_NORMAL;
        $unempEmployerRate = $isRetired ? self::UNEMP_EMPLOYER_RETIRED : self::UNEMP_EMPLOYER_NORMAL;

        $sgkEmployer = round($sgkBase * $sgkEmployerRate, 2);
        $unempEmployer = round($sgkBase * $unempEmployerRate, 2);
        $totalEmployerCost = round($totalGross + $sgkEmployer + $unempEmployer, 2);

        return [
            'type'                    => 'gross_to_net',
            'is_retired'              => $isRetired,
            'base_salary'             => round($baseGross, 2),
            'overtime_amount'         => $overtimeAmount,
            'bonus'                   => round($bonus, 2),
            'allowances'              => round($allowances, 2),
            'gross_salary'            => $totalGross,
            'sgk_base'                => $sgkBase,
            'sgk_employee'            => $sgkEmployee,
            'unemployment_employee'   => $unempEmployee,
            'total_sgk_employee'      => $totalSgkEmployee,
            'tax_base'                => $taxBase,
            'cumulative_tax_base'     => round($cumulative, 2),
            'new_cumulative_tax_base' => round($cumulative + $taxBase, 2),
            'calculated_income_tax'   => $calcIncomeTax,
            'tax_exemption'           => $appliedTaxExemption,
            'income_tax'              => $payableIncomeTax,
            'calculated_stamp_tax'    => $calcStampTax,
            'stamp_tax_exemption'     => $stampTaxExemption,
            'stamp_tax'               => $payableStampTax,
            'total_statutory'         => $statutoryDeductions,
            'advance_deduction'       => round($advanceDeduct, 2),
            'garnishment_deduction'   => round($garnishment, 2),
            'bes_deduction'           => round($besDeduct, 2),
            'total_deductions'        => $totalDeductions,
            'net_salary'              => $netSalary,
            'sgk_employer'            => $sgkEmployer,
            'unemployment_employer'   => $unempEmployer,
            'total_employer_cost'     => $totalEmployerCost,
        ];
    }

    /**
     * Binary Search Convergence for Net to Gross
     */
    public static function calculateNetToGross(float $targetNet, bool $isRetired = false, float $cumulative = 0.0, array $options = []): array
    {
        if ($targetNet <= 0.0) {
            return self::calculateGrossToNet(0.0, $isRetired, $cumulative, $options);
        }

        $low = $targetNet;
        $high = $targetNet * 2.8;
        $bestGross = $targetNet;

        for ($i = 0; $i < 40; $i++) {
            $mid = ($low + $high) / 2.0;
            $calc = self::calculateGrossToNet($mid, $isRetired, $cumulative, $options);
            $diff = $calc['net_salary'] - $targetNet;

            if (abs($diff) < 0.01) {
                $bestGross = $mid;
                break;
            }

            if ($diff < 0) {
                $low = $mid;
            } else {
                $high = $mid;
            }
            $bestGross = $mid;
        }

        $result = self::calculateGrossToNet($bestGross, $isRetired, $cumulative, $options);
        $result['type'] = 'net_to_gross';
        $result['target_net'] = round($targetNet, 2);
        return $result;
    }

    /**
     * 2. Severance Pay Calculation (Kıdem Tazminatı)
     */
    public static function calculateSeverance(string $startDate, string $endDate, float $baseGross, float $monthlyAllowances = 0.0, ?float $customCap = null): array
    {
        $dStart = new DateTime($startDate);
        $dEnd = new DateTime($endDate);

        if ($dEnd < $dStart) {
            $temp = $dStart;
            $dStart = $dEnd;
            $dEnd = $temp;
        }

        $diff = $dStart->diff($dEnd);
        $years = $diff->y;
        $months = $diff->m;
        $days = $diff->d;

        $totalDays = (int)$dStart->diff($dEnd)->format('%a');
        $eligible = ($totalDays >= 365); // 1 tam yıl kıdem şartı

        // Giydirilmiş Brüt Ücret = Temel Brüt + Düzenli Aylık Yan Haklar (Yol, yemek, ikramiye vb.)
        $clothedGross = max(0.0, $baseGross + $monthlyAllowances);

        $cap = $customCap !== null && $customCap > 0 ? $customCap : self::SEVERANCE_CAP_2026;
        $cappedSalary = min($clothedGross, $cap);
        $isCapped = ($clothedGross > $cap);

        if (!$eligible) {
            return [
                'eligible'             => false,
                'total_days'           => $totalDays,
                'years'                => $years,
                'months'               => $months,
                'days'                 => $days,
                'base_gross'           => round($baseGross, 2),
                'monthly_allowances'   => round($monthlyAllowances, 2),
                'clothed_gross'        => round($clothedGross, 2),
                'statutory_cap'        => $cap,
                'capped_salary'        => round($cappedSalary, 2),
                'is_capped'            => $isCapped,
                'gross_severance'      => 0.0,
                'stamp_tax'            => 0.0,
                'net_severance'        => 0.0,
                'notice_note'          => 'Kıdem tazminatına hak kazanmak için en az 1 tam yıl (365 gün) çalışma şartı gereklidir.',
            ];
        }

        // Calculation: 30 days of salary for each full year + pro-rata for months and days
        $grossForYears = $cappedSalary * $years;
        $grossForMonths = ($cappedSalary / 12.0) * $months;
        $grossForDays = ($cappedSalary / 365.0) * $days;
        $totalGrossSeverance = round($grossForYears + $grossForMonths + $grossForDays, 2);

        // Severance is EXEMPT from income tax and SGK; ONLY Stamp Tax (0.00759) applies
        $stampTax = round($totalGrossSeverance * self::STAMP_TAX_RATE, 2);
        $netSeverance = max(0.0, round($totalGrossSeverance - $stampTax, 2));

        return [
            'eligible'             => true,
            'total_days'           => $totalDays,
            'years'                => $years,
            'months'               => $months,
            'days'                 => $days,
            'base_gross'           => round($baseGross, 2),
            'monthly_allowances'   => round($monthlyAllowances, 2),
            'clothed_gross'        => round($clothedGross, 2),
            'statutory_cap'        => $cap,
            'capped_salary'        => round($cappedSalary, 2),
            'is_capped'            => $isCapped,
            'gross_severance'      => $totalGrossSeverance,
            'stamp_tax'            => $stampTax,
            'net_severance'        => $netSeverance,
        ];
    }

    /**
     * 3. Notice Pay & Period Calculation (İhbar Tazminatı ve Süresi)
     * Labor Law No. 4857 Article 17
     */
    public static function calculateNotice(float $tenureMonths, float $baseGross, float $taxBracketRate = 0.15): array
    {
        $baseGross = max(0.0, $baseGross);
        $dailyRate = $baseGross > 0 ? ($baseGross / 30.0) : 0.0;

        // Determine statutory notice period based on tenure
        if ($tenureMonths < 6.0) {
            $weeks = 2;
            $statutoryDays = 14;
        } elseif ($tenureMonths < 18.0) { // 6 ay - 1.5 yıl
            $weeks = 4;
            $statutoryDays = 28;
        } elseif ($tenureMonths <= 36.0) { // 1.5 yıl - 3 yıl
            $weeks = 6;
            $statutoryDays = 42;
        } else { // 3 yıldan fazla
            $weeks = 8;
            $statutoryDays = 56;
        }

        $grossNotice = round($dailyRate * $statutoryDays, 2);

        // Subject to Income Tax and Stamp Tax (No SGK deduction on notice pay)
        $incomeTax = round($grossNotice * $taxBracketRate, 2);
        $stampTax = round($grossNotice * self::STAMP_TAX_RATE, 2);
        $netNotice = max(0.0, round($grossNotice - ($incomeTax + $stampTax), 2));

        return [
            'tenure_months'        => round($tenureMonths, 1),
            'notice_weeks'         => $weeks,
            'notice_days'          => $statutoryDays,
            'daily_gross'          => round($dailyRate, 2),
            'gross_notice'         => $grossNotice,
            'tax_bracket_rate'     => $taxBracketRate,
            'income_tax'           => $incomeTax,
            'stamp_tax'            => $stampTax,
            'net_notice'           => $netNotice,
        ];
    }

    /**
     * 4. Unused Annual Leave Compensation (Kullanılmayan Yıllık İzin Karşılığı)
     */
    public static function calculateUnusedLeave(int $leaveDays, float $baseGross, float $taxBracketRate = 0.15): array
    {
        $leaveDays = max(0, $leaveDays);
        $baseGross = max(0.0, $baseGross);
        $dailyGross = $baseGross > 0 ? ($baseGross / 30.0) : 0.0;

        $grossLeavePay = round($dailyGross * $leaveDays, 2);

        // Subject to SGK Employee (14%), Unemployment (1%), Income Tax and Stamp Tax
        $sgkEmployee = round($grossLeavePay * self::SGK_EMPLOYEE_NORMAL, 2);
        $unempEmployee = round($grossLeavePay * self::UNEMP_EMPLOYEE_NORMAL, 2);
        $taxBase = max(0.0, round($grossLeavePay - ($sgkEmployee + $unempEmployee), 2));

        $incomeTax = round($taxBase * $taxBracketRate, 2);
        $stampTax = round($grossLeavePay * self::STAMP_TAX_RATE, 2);
        $totalDeductions = round($sgkEmployee + $unempEmployee + $incomeTax + $stampTax, 2);
        $netLeavePay = max(0.0, round($grossLeavePay - $totalDeductions, 2));

        return [
            'leave_days'       => $leaveDays,
            'base_gross'       => round($baseGross, 2),
            'daily_gross'      => round($dailyGross, 2),
            'gross_leave_pay'  => $grossLeavePay,
            'sgk_employee'     => $sgkEmployee,
            'unemp_employee'   => $unempEmployee,
            'income_tax'       => $incomeTax,
            'stamp_tax'        => $stampTax,
            'total_deductions' => $totalDeductions,
            'net_leave_pay'    => $netLeavePay,
        ];
    }

    /**
     * 5. Overtime & Holiday Pay Calculation (Fazla Mesai & UBGT)
     */
    public static function calculateOvertime(float $baseGross, float $normalOtHours = 0.0, float $holidayOtHours = 0.0): array
    {
        $baseGross = max(0.0, $baseGross);
        $hourlyRate = $baseGross > 0 ? ($baseGross / 225.0) : 0.0;

        $normalRate = $hourlyRate * 1.5; // %50 zamlı
        $holidayRate = $hourlyRate * 2.0; // %100 zamlı (resmi tatil/bayram)

        $grossNormal = round($normalOtHours * $normalRate, 2);
        $grossHoliday = round($holidayOtHours * $holidayRate, 2);
        $totalGross = round($grossNormal + $grossHoliday, 2);

        // Approximate net (SGK %15 + Income Tax %15 + Stamp Tax ‰7.59)
        $sgk = round($totalGross * 0.15, 2);
        $taxBase = max(0.0, $totalGross - $sgk);
        $incomeTax = round($taxBase * 0.15, 2);
        $stampTax = round($totalGross * self::STAMP_TAX_RATE, 2);
        $totalDeductions = round($sgk + $incomeTax + $stampTax, 2);
        $totalNet = max(0.0, round($totalGross - $totalDeductions, 2));

        return [
            'base_gross'         => round($baseGross, 2),
            'hourly_rate'        => round($hourlyRate, 2),
            'normal_rate'        => round($normalRate, 2),
            'holiday_rate'       => round($holidayRate, 2),
            'normal_hours'       => round($normalOtHours, 1),
            'holiday_hours'      => round($holidayOtHours, 1),
            'gross_normal'       => $grossNormal,
            'gross_holiday'      => $grossHoliday,
            'total_gross'        => $totalGross,
            'sgk_deduction'      => $sgk,
            'tax_deduction'      => $incomeTax,
            'stamp_deduction'    => $stampTax,
            'total_net'          => $totalNet,
        ];
    }

    /**
     * 6. Salary Raise & Extra Employer Cost Simulator (Maaş Zammı & Maliyet)
     */
    public static function calculateSalaryRaise(float $currentGross, float $raisePercent = 0.0, ?float $targetGross = null): array
    {
        $currentGross = max(0.0, $currentGross);
        
        if ($targetGross !== null && $targetGross > 0) {
            $newGross = $targetGross;
            $raisePercent = $currentGross > 0 ? round((($newGross - $currentGross) / $currentGross) * 100, 2) : 0.0;
        } else {
            $newGross = round($currentGross * (1 + ($raisePercent / 100.0)), 2);
        }

        $grossDiff = round($newGross - $currentGross, 2);

        // Calculate old and new net & employer costs
        $oldCalc = self::calculateGrossToNet($currentGross);
        $newCalc = self::calculateGrossToNet($newGross);

        $netDiffMonthly = round($newCalc['net_salary'] - $oldCalc['net_salary'], 2);
        $costDiffMonthly = round($newCalc['total_employer_cost'] - $oldCalc['total_employer_cost'], 2);
        $costDiffAnnual = round($costDiffMonthly * 12.0, 2);

        return [
            'current_gross'      => $currentGross,
            'new_gross'          => $newGross,
            'gross_diff'         => $grossDiff,
            'raise_percent'      => round($raisePercent, 2),
            'old_net'            => $oldCalc['net_salary'],
            'new_net'            => $newCalc['net_salary'],
            'net_diff_monthly'   => $netDiffMonthly,
            'old_employer_cost'  => $oldCalc['total_employer_cost'],
            'new_employer_cost'  => $newCalc['total_employer_cost'],
            'cost_diff_monthly'  => $costDiffMonthly,
            'cost_diff_annual'   => $costDiffAnnual,
        ];
    }

    /**
     * 7. Meal Card / Allowance Tax Exemption & Savings (Yemek Kartı Tasarruf Analizi)
     */
    public static function calculateMealSavings(float $dailyMealAmount, int $workDays = 22, int $employeeCount = 1): array
    {
        $dailyMealAmount = max(0.0, $dailyMealAmount);
        $workDays = max(1, $workDays);
        $employeeCount = max(1, $employeeCount);

        $monthlyTotalPerEmp = round($dailyMealAmount * $workDays, 2);

        // Exemption benchmarks
        $dailyExempt = self::DAILY_MEAL_TAX_EXEMPT; // 240 TL
        $monthlyExemptPerEmp = round($dailyExempt * $workDays, 2);

        // Compare:
        // Cash payment without meal card exemption: subject to SGK (%15 + %17.5 = 32.5%), Income tax (avg 20%), Stamp tax (0.759%)
        // With Meal Card: 100% exempt from SGK, Income Tax and Stamp Tax up to statutory threshold, and 100% deductible corporate expense.
        $taxablePartPerEmp = max(0.0, $monthlyTotalPerEmp - $monthlyExemptPerEmp);
        $exemptPartPerEmp = min($monthlyTotalPerEmp, $monthlyExemptPerEmp);

        // Employer savings per month per employee (SGK Employer %17.5 + SGK Employee %15 + Income Tax ~%20 + Stamp Tax ‰7.59)
        // Benefit of using meal card vs grossing up in cash:
        $savedSgkPerEmp = round($exemptPartPerEmp * (self::SGK_EMPLOYEE_NORMAL + self::UNEMP_EMPLOYEE_NORMAL + self::SGK_EMPLOYER_NORMAL + self::UNEMP_EMPLOYER_NORMAL), 2);
        $savedTaxPerEmp = round($exemptPartPerEmp * 0.20, 2);
        $savedStampPerEmp = round($exemptPartPerEmp * self::STAMP_TAX_RATE, 2);
        $totalSavedPerEmpMonthly = round($savedSgkPerEmp + $savedTaxPerEmp + $savedStampPerEmp, 2);

        $totalMonthlySavingsAll = round($totalSavedPerEmpMonthly * $employeeCount, 2);
        $totalAnnualSavingsAll = round($totalMonthlySavingsAll * 12.0, 2);

        return [
            'daily_amount'              => $dailyMealAmount,
            'work_days'                 => $workDays,
            'employee_count'            => $employeeCount,
            'monthly_total_per_emp'     => $monthlyTotalPerEmp,
            'statutory_daily_exemption' => $dailyExempt,
            'exempt_monthly_per_emp'    => $exemptPartPerEmp,
            'taxable_monthly_per_emp'   => $taxablePartPerEmp,
            'saved_sgk_per_emp'         => $savedSgkPerEmp,
            'saved_tax_per_emp'         => $savedTaxPerEmp,
            'saved_stamp_per_emp'       => $savedStampPerEmp,
            'savings_per_emp_monthly'   => $totalSavedPerEmpMonthly,
            'total_monthly_savings'     => $totalMonthlySavingsAll,
            'total_annual_savings'      => $totalAnnualSavingsAll,
        ];
    }

    /**
     * Compute progressive tax on base
     */
    public static function computeProgressiveTax(float $base, float $cumulativeStart): float
    {
        if ($base <= 0.0) return 0.0;

        $tax = 0.0;
        $currentStart = $cumulativeStart;
        $currentEnd = $cumulativeStart + $base;
        $previousLimit = 0.0;

        foreach (self::TAX_BRACKETS as $bracket) {
            $limit = $bracket['limit'];
            $rate = $bracket['rate'];

            $bracketStart = max($currentStart, $previousLimit);
            $bracketEnd = min($currentEnd, $limit);

            if ($bracketEnd > $bracketStart) {
                $taxableInBracket = $bracketEnd - $bracketStart;
                $tax += $taxableInBracket * $rate;
            }

            $previousLimit = $limit;
            if ($currentEnd <= $limit) break;
        }

        return round($tax, 2);
    }
}
