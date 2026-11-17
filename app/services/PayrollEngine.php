<?php
/**
 * PayrollEngine - Advanced Turkish Payroll & Tax Calculation Service
 * Fully compliant with Turkish Labor Law (İş Kanunu No. 4857) and Social Security & Tax Regulations.
 * Developed for HR Management System
 */
class PayrollEngine
{
    // Standard Statutory Constants
    public const SGK_EMPLOYEE_RATE       = 0.14;   // %14 SGK İşçi Payı
    public const UNEMP_EMPLOYEE_RATE     = 0.01;   // %1 İşsizlik Sigortası İşçi Payı
    public const SGK_EMPLOYER_RATE       = 0.155;  // %15.5 SGK İşveren Payı (5510 %5 Hazine teşviki ile)
    public const UNEMP_EMPLOYER_RATE     = 0.02;   // %2 İşveren İşsizlik Payı
    public const STAMP_TAX_RATE          = 0.00759;// ‰7.59 Damga Vergisi

    // Benchmark Gross Minimum Wage (Asgari Ücret) for statutory exemptions
    public const MINIMUM_WAGE_GROSS      = 26005.50; // Güncel Brüt Asgari Ücret
    public const SGK_CEILING_MULTIPLIER  = 7.5;      // SGK Tavanı = 7.5 x Asgari Ücret

    // Income Tax Brackets (Gelir Vergisi Dilimleri)
    public const TAX_BRACKETS = [
        ['limit' => 158000.0,  'rate' => 0.15],
        ['limit' => 330000.0,  'rate' => 0.20],
        ['limit' => 800000.0,  'rate' => 0.27],
        ['limit' => 4300000.0, 'rate' => 0.35],
        ['limit' => PHP_FLOAT_MAX, 'rate' => 0.40],
    ];

    /**
     * Compute full payroll calculation from gross base salary and parameters
     *
     * @param float $baseSalary        Aylık Temel Brüt Ücret
     * @param float $cumulativeTaxBase Dönem Başı Kümülatif Gelir Vergisi Matrahı
     * @param array $options           Ek kazanç, kesinti, puantaj seçenekleri:
     *                                 - work_days (default 30)
     *                                 - missing_days (default 0)
     *                                 - overtime_hours (default 0)
     *                                 - bonus (prim / ikramiye)
     *                                 - allowances (yol / yemek yardımı vb.)
     *                                 - advance_deduction (avans mahsubu)
     *                                 - garnishment_deduction (icra kesintisi)
     *                                 - bes_deduction (bireysel emeklilik kesintisi)
     * @return array
     */
    public static function calculate(float $baseSalary, float $cumulativeTaxBase = 0.0, array $options = []): array
    {
        $workDays        = (int) ($options['work_days'] ?? 30);
        $missingDays     = (int) ($options['missing_days'] ?? 0);
        $overtimeHours   = (float) ($options['overtime_hours'] ?? 0.0);
        $bonus           = (float) ($options['bonus'] ?? 0.0);
        $allowances      = (float) ($options['allowances'] ?? 0.0);
        $advanceDeduct   = (float) ($options['advance_deduction'] ?? 0.0);
        $garnishment     = (float) ($options['garnishment_deduction'] ?? 0.0);
        $besDeduct       = (float) ($options['bes_deduction'] ?? 0.0);

        // 1. Pro-rata base salary according to missing days (30 days basis)
        $dailyRate = $baseSalary / 30.0;
        $earnedBase = max(0.0, $baseSalary - ($dailyRate * $missingDays));

        // 2. Overtime Calculation (Hourly rate = Base / 225 hours * 1.5 multiplier)
        $hourlyRate = $baseSalary > 0 ? ($baseSalary / 225.0) : 0.0;
        $overtimeAmount = round($overtimeHours * $hourlyRate * 1.5, 2);

        // 3. Total Gross Salary (Toplam Brüt Kazanç)
        $totalGross = round($earnedBase + $overtimeAmount + $bonus + $allowances, 2);

        // 4. SGK Base & Ceiling
        $sgkCeiling = self::MINIMUM_WAGE_GROSS * self::SGK_CEILING_MULTIPLIER;
        $sgkBase = min($totalGross, $sgkCeiling);

        // 5. Employee Statutory Social Security Deductions
        $sgkEmployee = round($sgkBase * self::SGK_EMPLOYEE_RATE, 2);
        $unemploymentEmployee = round($sgkBase * self::UNEMP_EMPLOYEE_RATE, 2);
        $totalSgkEmployee = round($sgkEmployee + $unemploymentEmployee, 2);

        // 6. Tax Base (Gelir Vergisi Matrahı)
        $taxBase = max(0.0, round($totalGross - $totalSgkEmployee, 2));

        // 7. Progressive Income Tax Calculation with cumulative base
        $calculatedIncomeTax = self::calculateTaxForBase($taxBase, $cumulativeTaxBase);

        // 8. Minimum Wage Tax Exemption (Asgari Ücret Gelir Vergisi İstisnası)
        $minWageSgk = self::MINIMUM_WAGE_GROSS * (self::SGK_EMPLOYEE_RATE + self::UNEMP_EMPLOYEE_RATE);
        $minWageTaxBase = max(0.0, self::MINIMUM_WAGE_GROSS - $minWageSgk);
        $minWageTaxExemption = self::calculateTaxForBase($minWageTaxBase, 0.0);
        // Exemption cannot exceed calculated tax
        $appliedTaxExemption = min($calculatedIncomeTax, $minWageTaxExemption);
        $payableIncomeTax = max(0.0, round($calculatedIncomeTax - $appliedTaxExemption, 2));

        // 9. Stamp Tax (Damga Vergisi) & Minimum Wage Exemption
        $calculatedStampTax = round($totalGross * self::STAMP_TAX_RATE, 2);
        $stampTaxExemption = round(min($totalGross, self::MINIMUM_WAGE_GROSS) * self::STAMP_TAX_RATE, 2);
        $payableStampTax = max(0.0, round($calculatedStampTax - $stampTaxExemption, 2));

        // 10. Statutory & Special Deductions Total
        $statutoryDeductions = round($totalSgkEmployee + $payableIncomeTax + $payableStampTax, 2);
        $specialDeductions = round($advanceDeduct + $garnishment + $besDeduct, 2);
        $totalDeductions = round($statutoryDeductions + $specialDeductions, 2);

        // 11. Net Salary (Ödenecek Net Ücret)
        $netSalary = max(0.0, round($totalGross - $totalDeductions, 2));

        // 12. Employer Costs (İşveren Maliyeti)
        $sgkEmployer = round($sgkBase * self::SGK_EMPLOYER_RATE, 2);
        $unemploymentEmployer = round($sgkBase * self::UNEMP_EMPLOYER_RATE, 2);
        $totalEmployerCost = round($totalGross + $sgkEmployer + $unemploymentEmployer, 2);

        return [
            'base_salary'             => round($baseSalary, 2),
            'work_days'               => $workDays,
            'missing_days'            => $missingDays,
            'overtime_hours'          => round($overtimeHours, 2),
            'overtime_amount'         => $overtimeAmount,
            'bonus'                   => round($bonus, 2),
            'allowances'              => round($allowances, 2),
            'gross_salary'            => $totalGross,
            'sgk_base'                => $sgkBase,
            'sgk_employee'            => $sgkEmployee,
            'unemployment_employee'   => $unemploymentEmployee,
            'tax_base'                => $taxBase,
            'cumulative_tax_base'     => round($cumulativeTaxBase, 2),
            'new_cumulative_tax_base' => round($cumulativeTaxBase + $taxBase, 2),
            'calculated_income_tax'   => $calculatedIncomeTax,
            'tax_exemption'           => $appliedTaxExemption,
            'income_tax'              => $payableIncomeTax,
            'calculated_stamp_tax'    => $calculatedStampTax,
            'stamp_tax_exemption'     => $stampTaxExemption,
            'stamp_tax'               => $payableStampTax,
            'advance_deduction'       => round($advanceDeduct, 2),
            'garnishment_deduction'   => round($garnishment, 2),
            'bes_deduction'           => round($besDeduct, 2),
            'total_deductions'        => $totalDeductions,
            'net_salary'              => $netSalary,
            'sgk_employer'            => $sgkEmployer,
            'unemployment_employer'   => $unemploymentEmployer,
            'total_employer_cost'     => $totalEmployerCost,
        ];
    }

    /**
     * Helper to compute tax on a given base using progressive brackets
     */
    public static function calculateTaxForBase(float $base, float $cumulativeStart): float
    {
        if ($base <= 0.0) {
            return 0.0;
        }

        $tax = 0.0;
        $currentStart = $cumulativeStart;
        $currentEnd = $cumulativeStart + $base;
        $previousLimit = 0.0;

        foreach (self::TAX_BRACKETS as $bracket) {
            $limit = $bracket['limit'];
            $rate = $bracket['rate'];

            // Portion of current base falling into this bracket
            $bracketStart = max($currentStart, $previousLimit);
            $bracketEnd = min($currentEnd, $limit);

            if ($bracketEnd > $bracketStart) {
                $portion = $bracketEnd - $bracketStart;
                $tax += $portion * $rate;
            }

            $previousLimit = $limit;
            if ($currentEnd <= $limit) {
                break;
            }
        }

        return round($tax, 2);
    }

    /**
     * Reverse calculate gross salary from target net salary (Netten Brüte Simülasyon)
     */
    public static function calculateFromNet(float $targetNet, float $cumulativeTaxBase = 0.0): array
    {
        if ($targetNet <= 0.0) {
            return self::calculate(0.0, $cumulativeTaxBase);
        }

        // Iterative binary search to converge onto exact gross amount
        $low = $targetNet;
        $high = $targetNet * 2.5;
        $bestGross = $targetNet;

        for ($i = 0; $i < 40; $i++) {
            $mid = ($low + $high) / 2.0;
            $res = self::calculate($mid, $cumulativeTaxBase);
            $diff = $res['net_salary'] - $targetNet;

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

        return self::calculate(round($bestGross, 2), $cumulativeTaxBase);
    }
}
