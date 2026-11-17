<div class="space-y-6" x-data="{
  viewMode: 'fit', // 'fit' (Kompakt Sığdırılmış) or 'full' (Genişletilmiş Çarşaf)
  showEditModal: false,
  activeItem: {
    id: 0,
    employee_name: '',
    base_salary: 0,
    missing_days: 0,
    overtime_hours: 0,
    bonus: 0,
    allowances: 0,
    advance_deduction: 0,
    garnishment_deduction: 0,
    bes_deduction: 0
  },
  openEdit(item) {
    this.activeItem = {
      id: item.id,
      employee_name: item.employee_name || '',
      base_salary: parseFloat(item.base_salary) || 0,
      missing_days: parseInt(item.missing_days) || 0,
      overtime_hours: parseFloat(item.overtime_hours) || 0,
      bonus: parseFloat(item.bonus) || 0,
      allowances: parseFloat(item.allowances) || 0,
      advance_deduction: parseFloat(item.advance_deduction) || 0,
      garnishment_deduction: parseFloat(item.garnishment_deduction) || 0,
      bes_deduction: parseFloat(item.bes_deduction) || 0
    };
    this.showEditModal = true;
  }
}">

  <!-- Header Banner -->
  <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
      <div class="flex items-center gap-3">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= e(format_payroll_period_name($period)) ?></h1>
        <span class="inline-flex items-center rounded-md px-2.5 py-1 text-xs font-semibold
          <?php if ($period['status'] === 'paid'): ?>
            bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300
          <?php elseif ($period['status'] === 'completed'): ?>
            bg-blue-100 text-blue-800 dark:bg-blue-950/60 dark:text-blue-300
          <?php else: ?>
            bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300
          <?php endif; ?>">
          <?= __('payroll.status_' . $period['status']) ?? ucfirst($period['status']) ?>
        </span>
      </div>
      <p class="text-sm text-gray-500 dark:text-slate-400 mt-1">
        <?= __('payroll.month_' . (int)$period['month']) ?? date('F', mktime(0, 0, 0, $period['month'], 1)) ?> <?= e($period['year']) ?> &bull; 
        <?= e(count($items)) ?> <?= __('general.staff') ?> <?= __('payroll.included') ?>
        <?php if (!empty($period['processed_at'])): ?>
          &bull; <?= __('payroll.last_calculated') ?>: <?= date('d.m.Y H:i', strtotime($period['processed_at'])) ?>
        <?php endif; ?>
      </p>
    </div>

    <div class="flex items-center gap-2.5 flex-wrap">
      <a href="<?= url('payroll') ?>" class="rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-xs font-semibold text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-700 transition">
        &larr; <?= __('general.back') ?>
      </a>

      <!-- Bank Payment List Download -->
      <a href="<?= url('payroll/' . $period['id'] . '/bank-list') ?>" class="inline-flex items-center gap-2 rounded-xl border border-indigo-200 dark:border-indigo-800 bg-indigo-50 dark:bg-indigo-950/40 px-3.5 py-2.5 text-xs font-semibold text-indigo-700 dark:text-indigo-300 hover:bg-indigo-100 dark:hover:bg-indigo-900/60 transition shadow-sm">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
        </svg>
        <?= __('payroll.bank_transfer_list') ?>
      </a>

      <!-- Payroll Sheet CSV Export -->
      <a href="<?= url('payroll/' . $period['id'] . '/export-sheet') ?>" class="inline-flex items-center gap-2 rounded-xl border border-emerald-200 dark:border-emerald-800 bg-emerald-50 dark:bg-emerald-950/40 px-3.5 py-2.5 text-xs font-semibold text-emerald-700 dark:text-emerald-300 hover:bg-emerald-100 dark:hover:bg-emerald-900/60 transition shadow-sm">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
        </svg>
        <?= __('payroll.export_sheet') ?>
      </a>

      <?php if (Auth::isHR()): ?>
        <!-- Run / Recalculate Payroll from Modules -->
        <form method="POST" action="<?= url('payroll/' . $period['id'] . '/process') ?>" onsubmit="return confirm('<?= __('payroll.confirm_process') ?>');">
          <?= csrf_field() ?>
          <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-blue-700 transition" title="<?= __('payroll.auto_sync_desc') ?>">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
            </svg>
            <span><?= __('payroll.calculate_run') ?></span>
          </button>
        </form>
      <?php endif; ?>
    </div>
  </div>

  <!-- KPI Summary Cards -->
  <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
    <!-- Total Gross -->
    <div class="rounded-2xl bg-white dark:bg-slate-900 p-4 border border-gray-100 dark:border-slate-800 shadow-sm">
      <p class="text-xs font-medium text-gray-500 dark:text-slate-400"><?= __('payroll.total_gross') ?></p>
      <p class="text-lg font-bold text-gray-900 dark:text-white mt-1">
        <?= number_format((float) ($summary['total_gross'] ?? 0), 2, ',', '.') ?> ₺
      </p>
      <span class="text-[11px] text-gray-400"><?= __('payroll.summary_gross_sub') ?></span>
    </div>

    <!-- Total Net Payout -->
    <div class="rounded-2xl bg-emerald-50 dark:bg-emerald-950/40 p-4 border border-emerald-100 dark:border-emerald-900/50 shadow-sm">
      <p class="text-xs font-semibold text-emerald-800 dark:text-emerald-300"><?= __('payroll.total_net_payout') ?></p>
      <p class="text-lg font-black text-emerald-600 dark:text-emerald-400 mt-1">
        <?= number_format((float) ($summary['total_net'] ?? 0), 2, ',', '.') ?> ₺
      </p>
      <span class="text-[11px] text-emerald-700 dark:text-emerald-400/80"><?= __('payroll.summary_net_sub') ?></span>
    </div>

    <!-- SGK Employee Deductions -->
    <div class="rounded-2xl bg-white dark:bg-slate-900 p-4 border border-gray-100 dark:border-slate-800 shadow-sm">
      <p class="text-xs font-medium text-gray-500 dark:text-slate-400"><?= __('payroll.sgk_employee') ?></p>
      <p class="text-lg font-bold text-gray-900 dark:text-white mt-1">
        <?= number_format((float) (($summary['total_sgk_employee'] ?? 0) + ($summary['total_unemployment_employee'] ?? 0)), 2, ',', '.') ?> ₺
      </p>
      <span class="text-[11px] text-gray-400"><?= __('payroll.summary_sgk_sub') ?></span>
    </div>

    <!-- Total Taxes -->
    <div class="rounded-2xl bg-white dark:bg-slate-900 p-4 border border-gray-100 dark:border-slate-800 shadow-sm">
      <p class="text-xs font-medium text-gray-500 dark:text-slate-400"><?= __('payroll.total_taxes') ?></p>
      <p class="text-lg font-bold text-gray-900 dark:text-white mt-1">
        <?= number_format((float) (($summary['total_income_tax'] ?? 0) + ($summary['total_stamp_tax'] ?? 0)), 2, ',', '.') ?> ₺
      </p>
      <span class="text-[11px] text-gray-400"><?= __('payroll.summary_taxes_sub') ?></span>
    </div>

    <!-- SGK Employer Deductions -->
    <div class="rounded-2xl bg-white dark:bg-slate-900 p-4 border border-gray-100 dark:border-slate-800 shadow-sm">
      <p class="text-xs font-medium text-gray-500 dark:text-slate-400"><?= __('payroll.sgk_employer') ?></p>
      <p class="text-lg font-bold text-gray-900 dark:text-white mt-1">
        <?= number_format((float) (($summary['total_sgk_employer'] ?? 0) + ($summary['total_unemployment_employer'] ?? 0)), 2, ',', '.') ?> ₺
      </p>
      <span class="text-[11px] text-gray-400"><?= __('payroll.summary_employer_sgk_sub') ?></span>
    </div>

    <!-- Total Employer Cost -->
    <div class="rounded-2xl bg-blue-50 dark:bg-blue-950/40 p-4 border border-blue-100 dark:border-blue-900/50 shadow-sm">
      <p class="text-xs font-semibold text-blue-800 dark:text-blue-300"><?= __('payroll.total_employer_cost') ?></p>
      <p class="text-lg font-black text-blue-600 dark:text-blue-400 mt-1">
        <?= number_format((float) ($summary['total_employer_cost'] ?? 0), 2, ',', '.') ?> ₺
      </p>
      <span class="text-[11px] text-blue-700 dark:text-blue-400/80"><?= __('payroll.summary_employer_cost_sub') ?></span>
    </div>
  </div>

  <!-- Çarşaf Bordro (Full Matrix Table) -->
  <div class="overflow-hidden rounded-2xl bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 shadow-sm">
    <div class="p-5 border-b border-gray-100 dark:border-slate-800 flex items-center justify-between flex-wrap gap-4">
      <div>
        <h2 class="text-base font-bold text-gray-900 dark:text-white flex items-center gap-2">
          <span><?= __('payroll.payroll_sheet') ?></span>
          <span class="rounded-md bg-gray-100 dark:bg-slate-800 px-2 py-0.5 text-xs text-gray-600 dark:text-slate-300"><?= count($items) ?> <?= __('general.records') ?? 'Kayıt' ?></span>
        </h2>
        <p class="text-xs text-gray-400 mt-0.5"><?= __('payroll.sheet_subtitle') ?></p>
      </div>

      <!-- View Density / Fit Toggle Buttons -->
      <div class="flex items-center gap-2">
        <div class="inline-flex rounded-xl bg-gray-100 dark:bg-slate-800 p-1 text-xs">
          <button type="button" @click="viewMode = 'fit'" :class="viewMode === 'fit' ? 'bg-white dark:bg-slate-700 font-bold text-blue-600 dark:text-blue-300 shadow-sm' : 'text-gray-500 hover:text-gray-900 dark:hover:text-white'" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg transition">
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg>
            <span><?= __('payroll.compact_view') ?></span>
          </button>
          <button type="button" @click="viewMode = 'full'" :class="viewMode === 'full' ? 'bg-white dark:bg-slate-700 font-bold text-blue-600 dark:text-blue-300 shadow-sm' : 'text-gray-500 hover:text-gray-900 dark:hover:text-white'" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg transition">
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2"/></svg>
            <span><?= __('payroll.extended_view') ?></span>
          </button>
        </div>
      </div>
    </div>

    <!-- TABLE CONTAINER (Horizontal Scroll Enabled) -->
    <div class="overflow-x-auto w-full">
      <!-- 1. COMPACT PAGE-FITTED TABLE (DEFAULT) -->
      <table x-show="viewMode === 'fit'" class="min-w-full divide-y divide-gray-200 dark:divide-slate-800 text-left text-xs whitespace-nowrap">
        <thead class="bg-gray-50 dark:bg-slate-800/60 font-semibold uppercase tracking-wider text-gray-500 dark:text-slate-400 text-[11px]">
          <tr>
            <th class="py-3 pl-5 pr-2 sticky left-0 bg-gray-50 dark:bg-slate-800 z-10"><?= __('employees.employee') ?></th>
            <th class="px-2.5 py-3"><?= __('payroll.base_salary') ?></th>
            <th class="px-2.5 py-3 text-indigo-600 dark:text-indigo-400"><?= __('payroll.overtime') ?></th>
            <th class="px-2.5 py-3"><?= __('payroll.bonus_allowance') ?></th>
            <th class="px-2.5 py-3 font-bold text-slate-800 dark:text-slate-200"><?= __('payroll.gross_salary') ?></th>
            <th class="px-2.5 py-3"><?= __('payroll.sgk_employee') ?></th>
            <th class="px-2.5 py-3"><?= __('payroll.income_tax') ?></th>
            <th class="px-2.5 py-3"><?= __('payroll.stamp_tax') ?></th>
            <th class="px-2.5 py-3"><?= __('payroll.special_deductions') ?></th>
            <th class="px-2.5 py-3 text-rose-600 font-semibold"><?= __('payroll.total_deductions') ?></th>
            <th class="px-2.5 py-3 font-bold text-emerald-600 dark:text-emerald-400"><?= __('payroll.net_salary') ?></th>
            <th class="px-2.5 py-3 text-blue-600 dark:text-blue-400 font-semibold"><?= __('payroll.employer_cost') ?></th>
            <th class="py-3 pl-2 pr-5 text-right"><?= __('general.actions') ?></th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-slate-800 text-gray-700 dark:text-slate-300 text-xs">
          <?php if (empty($items)): ?>
            <tr>
              <td colspan="13" class="py-12 text-center text-gray-400">
                <?= __('payroll.no_items') ?? 'Henüz bordro kalemi oluşturulmamış. "Modüllerden Otomatik Çek & Hesapla" butonuna tıklayarak hesaplayabilirsiniz.' ?>
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($items as $item): ?>
              <?php 
                $totalBonus = (float)($item['bonus'] ?? 0) + (float)($item['allowances'] ?? 0);
                $sgkEmp = (float)($item['sgk_employee'] ?? 0) + (float)($item['unemployment_employee'] ?? 0);
                $specDeduct = (float)($item['advance_deduction'] ?? 0) + (float)($item['garnishment_deduction'] ?? 0) + (float)($item['bes_deduction'] ?? 0);
              ?>
              <tr class="hover:bg-gray-50/80 dark:hover:bg-slate-800/50 transition">
                <!-- Personel -->
                <td class="py-3 pl-5 pr-2 sticky left-0 bg-white dark:bg-slate-900 z-10 shadow-[2px_0_5px_-2px_rgba(0,0,0,0.05)]">
                  <div class="min-w-0">
                    <div class="font-bold text-gray-900 dark:text-white truncate text-xs"><?= e($item['employee_name']) ?></div>
                    <div class="text-[10px] text-gray-400 truncate"><?= e($item['employee_code'] ?? '') ?> &bull; <?= e($item['department_name'] ?? '') ?></div>
                  </div>
                </td>

                <!-- Temel & Gün -->
                <td class="px-2.5 py-3 leading-tight">
                  <div class="font-medium text-gray-900 dark:text-white"><?= number_format((float) $item['base_salary'], 2, ',', '.') ?> ₺</div>
                  <div class="text-[10px] text-gray-400 mt-0.5">
                    <span class="text-emerald-600 font-semibold"><?= (int) ($item['work_days'] ?? 30) ?> <?= __('payroll.days_suffix') ?></span>
                    <?php if (!empty($item['missing_days'])): ?>
                      <span class="text-rose-500 font-bold ml-1">(-<?= (int)$item['missing_days'] ?> <?= __('payroll.missing_suffix') ?>)</span>
                    <?php endif; ?>
                  </div>
                </td>

                <!-- Fazla Mesai Ücreti -->
                <td class="px-2.5 py-3 leading-tight">
                  <?php if ((float) ($item['overtime_amount'] ?? 0) > 0): ?>
                    <div class="font-bold text-indigo-600 dark:text-indigo-400">+<?= number_format((float) $item['overtime_amount'], 2, ',', '.') ?> ₺</div>
                    <div class="text-[10px] text-gray-400 mt-0.5"><?= (float) $item['overtime_hours'] ?> <?= __('payroll.overtime_hours_suffix') ?></div>
                  <?php else: ?>
                    <span class="text-gray-400">-</span>
                  <?php endif; ?>
                </td>

                <!-- Prim / Yan Hak -->
                <td class="px-2.5 py-3 leading-tight">
                  <?php if ($totalBonus > 0): ?>
                    <div class="font-semibold text-emerald-600 dark:text-emerald-400">+<?= number_format($totalBonus, 2, ',', '.') ?> ₺</div>
                    <div class="text-[10px] text-gray-400 mt-0.5 truncate max-w-[90px]">
                      <?= (float)$item['bonus'] > 0 ? (__('payroll.bonus') . ' ') : '' ?>
                      <?= (float)$item['allowances'] > 0 ? __('payroll.allowances') : '' ?>
                    </div>
                  <?php else: ?>
                    <span class="text-gray-400">-</span>
                  <?php endif; ?>
                </td>

                <!-- Toplam Brüt -->
                <td class="px-2.5 py-3 font-bold text-gray-900 dark:text-white">
                  <?= number_format((float) $item['gross_salary'], 2, ',', '.') ?> ₺
                </td>

                <!-- SGK İşçi (%14+1) -->
                <td class="px-2.5 py-3 leading-tight">
                  <div class="font-medium text-gray-900 dark:text-white"><?= number_format($sgkEmp, 2, ',', '.') ?> ₺</div>
                  <div class="text-[10px] text-gray-400 mt-0.5"><?= __('payroll.sgk_breakdown') ?></div>
                </td>

                <!-- Gelir Vergisi -->
                <td class="px-2.5 py-3 leading-tight">
                  <div class="font-medium text-gray-900 dark:text-white"><?= number_format((float) ($item['income_tax'] ?? 0), 2, ',', '.') ?> ₺</div>
                  <?php if ((float) ($item['tax_exemption'] ?? 0) > 0): ?>
                    <div class="text-[10px] text-emerald-500 mt-0.5 truncate max-w-[95px]" title="<?= __('payroll.minimum_wage_tax_exemption') ?? 'Asgari Ücret GV İstisnası' ?>">
                      -<?= number_format((float) $item['tax_exemption'], 2, ',', '.') ?> <?= __('payroll.exemption_label') ?>
                    </div>
                  <?php endif; ?>
                </td>

                <!-- Damga Vergisi -->
                <td class="px-2.5 py-3 leading-tight">
                  <div class="font-medium text-gray-900 dark:text-white"><?= number_format((float) ($item['stamp_tax'] ?? 0), 2, ',', '.') ?> ₺</div>
                  <?php if ((float) ($item['stamp_tax_exemption'] ?? 0) > 0): ?>
                    <div class="text-[10px] text-emerald-500 mt-0.5 truncate max-w-[90px]" title="<?= __('payroll.minimum_wage_tax_exemption') ?? 'Asgari Ücret DV İstisnası' ?>">
                      -<?= number_format((float) $item['stamp_tax_exemption'], 2, ',', '.') ?> <?= __('payroll.exemption_label') ?>
                    </div>
                  <?php endif; ?>
                </td>

                <!-- Özel Kesintiler -->
                <td class="px-2.5 py-3 leading-tight">
                  <?php if ($specDeduct > 0): ?>
                    <div class="font-semibold text-rose-500">-<?= number_format($specDeduct, 2, ',', '.') ?> ₺</div>
                    <div class="text-[10px] text-gray-400 mt-0.5 truncate max-w-[85px]">
                      <?= (float)$item['advance_deduction'] > 0 ? ((__('payroll.advance') ?? 'Avans') . ' ') : '' ?>
                      <?= (float)$item['garnishment_deduction'] > 0 ? ((__('payroll.garnishment') ?? 'İcra') . ' ') : '' ?>
                      <?= (float)$item['bes_deduction'] > 0 ? 'BES' : '' ?>
                    </div>
                  <?php else: ?>
                    <span class="text-gray-400">-</span>
                  <?php endif; ?>
                </td>

                <!-- Toplam Kesinti -->
                <td class="px-2.5 py-3 font-semibold text-rose-600 dark:text-rose-400">
                  <?= number_format((float) $item['total_deductions'], 2, ',', '.') ?> ₺
                </td>

                <!-- Net Maaş -->
                <td class="px-2.5 py-3">
                  <div class="inline-block px-2.5 py-1 rounded-lg bg-emerald-50 dark:bg-emerald-950/60 font-black text-emerald-600 dark:text-emerald-400 text-xs">
                    <?= number_format((float) $item['net_salary'], 2, ',', '.') ?> ₺
                  </div>
                </td>

                <!-- İşveren Maliyeti -->
                <td class="px-2.5 py-3 leading-tight">
                  <div class="font-bold text-blue-600 dark:text-blue-400"><?= number_format((float) ($item['total_employer_cost'] ?? 0), 2, ',', '.') ?> ₺</div>
                  <div class="text-[10px] text-gray-400 mt-0.5"><?= __('payroll.employer_sgk_label') ?> <?= number_format((float)(($item['sgk_employer']??0)+($item['unemployment_employer']??0)), 2, ',', '.') ?></div>
                </td>

                <!-- İşlemler -->
                <td class="py-3 pl-2 pr-5 text-right">
                  <div class="flex items-center justify-end gap-1.5">
                    <?php if (Auth::isHR()): ?>
                      <button type="button" @click='openEdit(<?= json_encode($item) ?>)' class="rounded-lg bg-gray-100 dark:bg-slate-800 p-1.5 text-gray-700 dark:text-slate-300 hover:bg-gray-200 dark:hover:bg-slate-700 transition" title="<?= __('general.edit') ?>">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                      </button>
                    <?php endif; ?>

                    <a href="<?= url('payroll/' . $period['id'] . '/slip/' . $item['employee_id']) ?>" target="_blank" class="rounded-lg bg-blue-50 dark:bg-blue-950/60 p-1.5 text-blue-600 dark:text-blue-400 hover:bg-blue-100 dark:hover:bg-blue-900 transition" title="<?= __('payroll.payslip') ?? 'Pusula' ?>">
                      <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                    </a>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>

      <!-- 2. FULL EXTENDED SPREADSHEET (AVAILABLE VIA TOGGLE) -->
      <table x-show="viewMode === 'full'" class="min-w-full divide-y divide-gray-200 dark:divide-slate-800 text-left text-xs whitespace-nowrap">
        <thead class="bg-gray-50 dark:bg-slate-800/60 font-semibold uppercase tracking-wider text-gray-500 dark:text-slate-400">
          <tr>
            <th class="py-3.5 pl-6 pr-3 sticky left-0 bg-gray-50 dark:bg-slate-800 z-10"><?= __('employees.employee') ?></th>
            <th class="px-3 py-3.5"><?= __('payroll.base_salary') ?></th>
            <th class="px-3 py-3.5 text-center"><?= __('payroll.days') ?></th>
            <th class="px-3 py-3.5 text-indigo-600 dark:text-indigo-400 font-semibold"><?= __('payroll.overtime') ?></th>
            <th class="px-3 py-3.5"><?= __('payroll.bonus_allowance') ?></th>
            <th class="px-3 py-3.5 font-bold text-slate-800 dark:text-slate-200"><?= __('payroll.gross_salary') ?></th>
            <th class="px-3 py-3.5"><?= __('payroll.sgk_employee') ?></th>
            <th class="px-3 py-3.5"><?= __('payroll.income_tax') ?></th>
            <th class="px-3 py-3.5"><?= __('payroll.stamp_tax') ?></th>
            <th class="px-3 py-3.5"><?= __('payroll.special_deductions') ?></th>
            <th class="px-3 py-3.5 text-rose-600 font-semibold"><?= __('payroll.total_deductions') ?></th>
            <th class="px-3 py-3.5 font-bold text-emerald-600 dark:text-emerald-400 text-sm"><?= __('payroll.net_salary') ?></th>
            <th class="px-3 py-3.5 text-blue-600 dark:text-blue-400 font-semibold"><?= __('payroll.employer_cost') ?></th>
            <th class="py-3.5 pl-3 pr-6 text-right"><?= __('general.actions') ?></th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-slate-800 text-gray-700 dark:text-slate-300">
          <?php if (empty($items)): ?>
            <tr>
              <td colspan="14" class="py-12 text-center text-gray-400">
                <?= __('payroll.no_items') ?? 'Henüz bordro kalemi oluşturulmamış.' ?>
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($items as $item): ?>
              <tr class="hover:bg-gray-50/80 dark:hover:bg-slate-800/50 transition">
                <td class="py-3.5 pl-6 pr-3 sticky left-0 bg-white dark:bg-slate-900 z-10 shadow-[2px_0_5px_-2px_rgba(0,0,0,0.05)]">
                  <div>
                    <div class="font-bold text-gray-900 dark:text-white"><?= e($item['employee_name']) ?></div>
                    <div class="text-[11px] text-gray-400"><?= e($item['employee_code'] ?? '') ?> &bull; <?= e($item['department_name'] ?? '') ?></div>
                  </div>
                </td>
                <td class="px-3 py-3.5 font-medium"><?= number_format((float) $item['base_salary'], 2, ',', '.') ?> ₺</td>
                <td class="px-3 py-3.5 text-center">
                  <span class="inline-flex items-center gap-1">
                    <span class="font-semibold text-emerald-600"><?= (int) ($item['work_days'] ?? 30) ?><?= __('payroll.days_suffix') ?></span>
                    <?php if (!empty($item['missing_days'])): ?><span class="text-rose-500 font-bold">(-<?= (int) $item['missing_days'] ?>)</span><?php endif; ?>
                  </span>
                </td>
                <td class="px-3 py-3.5">
                  <?php if ((float) ($item['overtime_amount'] ?? 0) > 0): ?>
                    <span class="font-semibold text-indigo-600 dark:text-indigo-400">+<?= number_format((float) $item['overtime_amount'], 2, ',', '.') ?> ₺</span>
                    <span class="text-[10px] text-gray-400 block"><?= (float) $item['overtime_hours'] ?> <?= __('payroll.overtime_hours_suffix') ?></span>
                  <?php else: ?><span class="text-gray-400">-</span><?php endif; ?>
                </td>
                <td class="px-3 py-3.5">
                  <?php $totalBonus = (float) ($item['bonus'] ?? 0) + (float) ($item['allowances'] ?? 0); ?>
                  <?php if ($totalBonus > 0): ?>
                    <span class="font-semibold text-emerald-600"><?= number_format($totalBonus, 2, ',', '.') ?> ₺</span>
                  <?php else: ?><span class="text-gray-400">-</span><?php endif; ?>
                </td>
                <td class="px-3 py-3.5 font-bold text-gray-900 dark:text-white"><?= number_format((float) $item['gross_salary'], 2, ',', '.') ?> ₺</td>
                <td class="px-3 py-3.5">
                  <div><?= number_format((float) (($item['sgk_employee'] ?? 0) + ($item['unemployment_employee'] ?? 0)), 2, ',', '.') ?> ₺</div>
                  <span class="text-[10px] text-gray-400 block"><?= __('payroll.sgk_breakdown') ?></span>
                </td>
                <td class="px-3 py-3.5">
                  <span class="font-medium"><?= number_format((float) ($item['income_tax'] ?? 0), 2, ',', '.') ?> ₺</span>
                  <?php if ((float) ($item['tax_exemption'] ?? 0) > 0): ?>
                    <span class="text-[10px] text-emerald-500 block"><?= __('payroll.exemption_label') ?>: -<?= number_format((float) $item['tax_exemption'], 2, ',', '.') ?></span>
                  <?php endif; ?>
                </td>
                <td class="px-3 py-3.5">
                  <div><?= number_format((float) ($item['stamp_tax'] ?? 0), 2, ',', '.') ?> ₺</div>
                  <?php if ((float) ($item['stamp_tax_exemption'] ?? 0) > 0): ?>
                    <span class="text-[10px] text-emerald-500 block"><?= __('payroll.exemption_label') ?>: -<?= number_format((float) $item['stamp_tax_exemption'], 2, ',', '.') ?></span>
                  <?php endif; ?>
                </td>
                <td class="px-3 py-3.5">
                  <?php $specDeduct = (float) ($item['advance_deduction'] ?? 0) + (float) ($item['garnishment_deduction'] ?? 0) + (float) ($item['bes_deduction'] ?? 0); ?>
                  <?php if ($specDeduct > 0): ?>
                    <span class="font-semibold text-rose-500"><?= number_format($specDeduct, 2, ',', '.') ?> ₺</span>
                  <?php else: ?><span class="text-gray-400">-</span><?php endif; ?>
                </td>
                <td class="px-3 py-3.5 font-semibold text-rose-600 dark:text-rose-400"><?= number_format((float) $item['total_deductions'], 2, ',', '.') ?> ₺</td>
                <td class="px-3 py-3.5 font-black text-emerald-600 dark:text-emerald-400 text-sm"><?= number_format((float) $item['net_salary'], 2, ',', '.') ?> ₺</td>
                <td class="px-3 py-3.5 font-bold text-blue-600 dark:text-blue-400 leading-tight">
                  <div><?= number_format((float) ($item['total_employer_cost'] ?? 0), 2, ',', '.') ?> ₺</div>
                  <span class="text-[10px] text-gray-400 font-normal block"><?= __('payroll.employer_sgk_label') ?> <?= number_format((float)(($item['sgk_employer']??0)+($item['unemployment_employer']??0)), 2, ',', '.') ?></span>
                </td>
                <td class="py-3.5 pl-3 pr-6 text-right">
                  <div class="flex items-center justify-end gap-1.5">
                    <?php if (Auth::isHR()): ?>
                      <button type="button" @click='openEdit(<?= json_encode($item) ?>)' class="rounded-lg bg-gray-100 dark:bg-slate-800 px-2.5 py-1 text-xs font-semibold text-gray-700 dark:text-slate-300 hover:bg-gray-200 dark:hover:bg-slate-700 transition">
                        <?= __('general.edit') ?>
                      </button>
                    <?php endif; ?>
                    <a href="<?= url('payroll/' . $period['id'] . '/slip/' . $item['employee_id']) ?>" target="_blank" class="rounded-lg bg-blue-50 dark:bg-blue-950/60 px-2.5 py-1 text-xs font-semibold text-blue-600 dark:text-blue-400 hover:bg-blue-100 dark:hover:bg-blue-900 transition">
                      <?= __('payroll.payslip') ?? 'Pusula' ?> &rarr;
                    </a>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Edit Item Modal (Alpine.js) -->
  <div x-show="showEditModal" 
       x-cloak
       x-transition:enter="transition ease-out duration-200"
       x-transition:enter-start="opacity-0"
       x-transition:enter-end="opacity-100"
       x-transition:leave="transition ease-in duration-150"
       x-transition:leave-start="opacity-100"
       x-transition:leave-end="opacity-0"
       class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4" 
       style="display: none;"
       aria-labelledby="modal-title" 
       role="dialog" 
       aria-modal="true">
    <div @click.away="showEditModal = false"
         class="relative w-full max-w-xl bg-white dark:bg-slate-900 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-800 overflow-hidden transform transition-all p-6 space-y-4">
      <div class="flex items-center justify-between border-b border-gray-100 dark:border-slate-800 pb-4">
        <div class="flex items-center gap-3">
          <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-100 dark:bg-blue-900/50 text-blue-600 dark:text-blue-300 font-bold text-sm">
            💰
          </div>
          <div>
            <h3 class="text-base font-bold text-gray-900 dark:text-white"><?= __('payroll.edit_payroll_item') ?></h3>
            <p class="text-xs text-gray-500 mt-0.5" x-text="activeItem.employee_name"></p>
          </div>
        </div>
        <button @click="showEditModal = false" type="button" class="text-gray-400 hover:text-gray-600 dark:hover:text-slate-200">
          <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
      </div>

      <form method="POST" :action="'<?= url('payroll/' . $period['id'] . '/items/') ?>' + activeItem.id + '/update'" class="space-y-4">
        <?= csrf_field() ?>

        <div class="grid grid-cols-2 gap-4">
          <!-- Base Salary -->
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('payroll.base_salary') ?></label>
            <input type="number" step="0.01" name="base_salary" x-model="activeItem.base_salary" required class="mt-1 block w-full rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-500 focus:ring-blue-500">
          </div>

          <!-- Missing Days -->
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('payroll.missing_days') ?></label>
            <input type="number" step="1" min="0" max="30" name="missing_days" x-model="activeItem.missing_days" class="mt-1 block w-full rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-500 focus:ring-blue-500">
          </div>

          <!-- Overtime Hours -->
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('payroll.overtime_hours') ?></label>
            <input type="number" step="0.5" min="0" name="overtime_hours" x-model="activeItem.overtime_hours" class="mt-1 block w-full rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-500 focus:ring-blue-500">
            <span class="text-[10px] text-gray-400"><?= __('payroll.overtime_calc_hint') ?></span>
          </div>

          <!-- Bonus -->
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('payroll.bonus') ?></label>
            <input type="number" step="0.01" min="0" name="bonus" x-model="activeItem.bonus" class="mt-1 block w-full rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-500 focus:ring-blue-500">
          </div>

          <!-- Allowances (Road, Food) -->
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('payroll.allowances') ?></label>
            <input type="number" step="0.01" min="0" name="allowances" x-model="activeItem.allowances" class="mt-1 block w-full rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-500 focus:ring-blue-500">
          </div>

          <!-- Advance Deduction -->
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('payroll.advance_deduction') ?></label>
            <input type="number" step="0.01" min="0" name="advance_deduction" x-model="activeItem.advance_deduction" class="mt-1 block w-full rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-500 focus:ring-blue-500">
          </div>

          <!-- Garnishment (İcra Kesintisi) -->
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('payroll.garnishment_deduction') ?></label>
            <input type="number" step="0.01" min="0" name="garnishment_deduction" x-model="activeItem.garnishment_deduction" class="mt-1 block w-full rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-500 focus:ring-blue-500">
          </div>

          <!-- BES Deduction -->
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('payroll.bes_deduction') ?></label>
            <input type="number" step="0.01" min="0" name="bes_deduction" x-model="activeItem.bes_deduction" class="mt-1 block w-full rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-500 focus:ring-blue-500">
          </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100 dark:border-slate-800">
          <button @click="showEditModal = false" type="button" class="rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-4 py-2 text-xs font-semibold text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-700 transition">
            <?= __('general.cancel') ?>
          </button>
          <button type="submit" class="rounded-xl bg-blue-600 px-5 py-2 text-xs font-semibold text-white shadow-sm hover:bg-blue-700 transition">
            <?= __('payroll.save_and_recalc') ?>
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
