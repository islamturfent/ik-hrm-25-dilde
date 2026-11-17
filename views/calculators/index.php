<?php
/**
 * Central Calculation Tools Hub (Hesaplama Araçları)
 * HR Management System
 */
$pageTitle = __('calculators.title');
?>

<div class="space-y-6" x-data="calculatorsHub('<?= $activeTab ?>')">

  <!-- ==================== HEADER BANNER ==================== -->
  <div class="rounded-2xl bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 p-6 shadow-xs">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
      
      <div class="flex items-center gap-3.5">
        <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-amber-500 to-indigo-600 flex items-center justify-center text-white shadow-lg shadow-amber-500/20 shrink-0">
          <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
          </svg>
        </div>
        <div>
          <div class="flex items-center gap-2">
            <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white"><?= __('calculators.title') ?></h1>
            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 border border-emerald-200/60 dark:border-emerald-800/40">
              <?= __('calculators.badge_up_to_date') ?>
            </span>
          </div>
          <p class="text-xs text-gray-500 dark:text-slate-400 mt-1"><?= __('calculators.subtitle') ?></p>
        </div>
      </div>

      <!-- Action Toolbar (Benchmarks Pills & Print Button) -->
      <div class="flex flex-wrap items-center gap-2">
        <div class="hidden sm:inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-gray-50 dark:bg-slate-800/80 border border-gray-100 dark:border-slate-700/80 text-[11px] text-gray-600 dark:text-slate-300">
          <span class="text-gray-400"><?= __('calculators.statutory_min_wage') ?>:</span>
          <span class="font-bold text-gray-900 dark:text-white">26.005,50 ₺</span>
        </div>
        <div class="hidden md:inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-gray-50 dark:bg-slate-800/80 border border-gray-100 dark:border-slate-700/80 text-[11px] text-gray-600 dark:text-slate-300">
          <span class="text-gray-400"><?= __('calculators.statutory_severance_cap') ?>:</span>
          <span class="font-bold text-gray-900 dark:text-white">46.655,40 ₺</span>
        </div>

        <button type="button" @click="window.print()"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs font-semibold text-gray-700 dark:text-slate-200 hover:bg-gray-50 dark:hover:bg-slate-700/60 transition shadow-xs">
          <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
          </svg>
          <span><?= __('calculators.btn_print') ?></span>
        </button>
      </div>

    </div>

    <!-- Navigation Tabs Bar -->
    <div class="mt-6 pt-4 border-t border-gray-100 dark:border-slate-800 overflow-x-auto scrollbar-thin">
      <div class="flex items-center gap-1.5 min-w-max pb-1">
        
        <button type="button" @click="setTab('salary')"
                :class="tab === 'salary' ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-600/30' : 'bg-gray-100 dark:bg-slate-800 text-gray-700 dark:text-slate-300 hover:bg-gray-200 dark:hover:bg-slate-700'"
                class="px-3.5 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2">
          <span>💰</span>
          <span><?= __('calculators.tab_salary') ?></span>
        </button>

        <button type="button" @click="setTab('severance')"
                :class="tab === 'severance' ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-600/30' : 'bg-gray-100 dark:bg-slate-800 text-gray-700 dark:text-slate-300 hover:bg-gray-200 dark:hover:bg-slate-700'"
                class="px-3.5 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2">
          <span>📜</span>
          <span><?= __('calculators.tab_severance') ?></span>
        </button>

        <button type="button" @click="setTab('notice')"
                :class="tab === 'notice' ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-600/30' : 'bg-gray-100 dark:bg-slate-800 text-gray-700 dark:text-slate-300 hover:bg-gray-200 dark:hover:bg-slate-700'"
                class="px-3.5 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2">
          <span>⏱️</span>
          <span><?= __('calculators.tab_notice') ?></span>
        </button>

        <button type="button" @click="setTab('unused_leave')"
                :class="tab === 'unused_leave' ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-600/30' : 'bg-gray-100 dark:bg-slate-800 text-gray-700 dark:text-slate-300 hover:bg-gray-200 dark:hover:bg-slate-700'"
                class="px-3.5 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2">
          <span>🏖️</span>
          <span><?= __('calculators.tab_unused_leave') ?></span>
        </button>

        <button type="button" @click="setTab('overtime')"
                :class="tab === 'overtime' ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-600/30' : 'bg-gray-100 dark:bg-slate-800 text-gray-700 dark:text-slate-300 hover:bg-gray-200 dark:hover:bg-slate-700'"
                class="px-3.5 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2">
          <span>⚡</span>
          <span><?= __('calculators.tab_overtime') ?></span>
        </button>

        <button type="button" @click="setTab('raise')"
                :class="tab === 'raise' ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-600/30' : 'bg-gray-100 dark:bg-slate-800 text-gray-700 dark:text-slate-300 hover:bg-gray-200 dark:hover:bg-slate-700'"
                class="px-3.5 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2">
          <span>📈</span>
          <span><?= __('calculators.tab_raise') ?></span>
        </button>

        <button type="button" @click="setTab('meal')"
                :class="tab === 'meal' ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-600/30' : 'bg-gray-100 dark:bg-slate-800 text-gray-700 dark:text-slate-300 hover:bg-gray-200 dark:hover:bg-slate-700'"
                class="px-3.5 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2">
          <span>🍽️</span>
          <span><?= __('calculators.tab_meal') ?></span>
        </button>

      </div>
    </div>
  </div>

  <!-- ==================== 1. SALARY CALCULATOR ==================== -->
  <div x-show="tab === 'salary'" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-6">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
      
      <!-- Controls Panel (5 cols) -->
      <div class="lg:col-span-5 rounded-2xl bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 p-5 shadow-xs space-y-4">
        <div>
          <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-500 dark:text-slate-400 mb-1.5"><?= __('calculators.calc_mode') ?></label>
          <div class="grid grid-cols-2 gap-2 bg-gray-100 dark:bg-slate-800 p-1 rounded-xl">
            <button type="button" @click="salary.type = 'gross_to_net'; runSalary()" :class="salary.type === 'gross_to_net' ? 'bg-white dark:bg-slate-700 text-indigo-600 dark:text-white shadow-xs' : 'text-gray-500 hover:text-gray-900 dark:hover:text-white'" class="py-2 text-xs font-bold rounded-lg transition text-center">
              <?= __('calculators.gross_to_net') ?>
            </button>
            <button type="button" @click="salary.type = 'net_to_gross'; runSalary()" :class="salary.type === 'net_to_gross' ? 'bg-white dark:bg-slate-700 text-indigo-600 dark:text-white shadow-xs' : 'text-gray-500 hover:text-gray-900 dark:hover:text-white'" class="py-2 text-xs font-bold rounded-lg transition text-center">
              <?= __('calculators.net_to_gross') ?>
            </button>
          </div>
        </div>

        <div>
          <label class="block text-xs font-bold text-gray-700 dark:text-slate-200 mb-1" x-text="salary.type === 'gross_to_net' ? '<?= __('calculators.lbl_base_gross') ?> (₺)' : '<?= __('calculators.lbl_target_net') ?> (₺)'"></label>
          <input type="number" step="100" min="0" x-model.number="salary.amount" @input.debounce.300ms="runSalary()"
                 class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-base font-bold text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
        </div>

        <!-- Retired / SGDP Toggle -->
        <div class="p-3.5 rounded-xl bg-gray-50 dark:bg-slate-800/60 border border-gray-100 dark:border-slate-800 flex items-center justify-between">
          <div>
            <span class="block text-xs font-bold text-gray-800 dark:text-slate-200"><?= __('calculators.retired_employee_title') ?></span>
            <span class="block text-[11px] text-gray-400"><?= __('calculators.retired_employee_hint') ?></span>
          </div>
          <label class="relative inline-flex items-center cursor-pointer">
            <input type="checkbox" x-model="salary.is_retired" @change="runSalary()" class="sr-only peer">
            <div class="w-10 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-indigo-600"></div>
          </label>
        </div>

        <!-- Cumulative Tax Base -->
        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1"><?= __('calculators.lbl_cumulative_base') ?> (₺)</label>
          <input type="number" step="100" min="0" x-model.number="salary.cumulative" @input.debounce.300ms="runSalary()"
                 class="w-full px-3 py-2 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
        </div>

        <!-- Additional Allowances & Overtime -->
        <div class="border-t border-gray-100 dark:border-slate-800 pt-3 space-y-2.5">
          <span class="block text-xs font-bold text-gray-700 dark:text-slate-300"><?= __('calculators.additional_components') ?></span>
          <div class="grid grid-cols-2 gap-2.5 text-xs">
            <div>
              <label class="block text-[11px] text-gray-400 mb-1"><?= __('calculators.overtime_hours') ?></label>
              <input type="number" step="0.5" min="0" x-model.number="salary.options.overtime_hours" @input.debounce.300ms="runSalary()" class="w-full px-2.5 py-1.5 rounded-lg border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-gray-900 dark:text-white">
            </div>
            <div>
              <label class="block text-[11px] text-gray-400 mb-1"><?= __('calculators.bonus_allowance') ?> (₺)</label>
              <input type="number" step="100" min="0" x-model.number="salary.options.bonus" @input.debounce.300ms="runSalary()" class="w-full px-2.5 py-1.5 rounded-lg border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-gray-900 dark:text-white">
            </div>
            <div>
              <label class="block text-[11px] text-gray-400 mb-1"><?= __('calculators.allowances') ?> (₺)</label>
              <input type="number" step="100" min="0" x-model.number="salary.options.allowances" @input.debounce.300ms="runSalary()" class="w-full px-2.5 py-1.5 rounded-lg border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-gray-900 dark:text-white">
            </div>
            <div>
              <label class="block text-[11px] text-gray-400 mb-1"><?= __('calculators.bes_deduction') ?> (₺)</label>
              <input type="number" step="50" min="0" x-model.number="salary.options.bes_deduction" @input.debounce.300ms="runSalary()" class="w-full px-2.5 py-1.5 rounded-lg border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-gray-900 dark:text-white">
            </div>
          </div>
        </div>
      </div>

      <!-- Results Panel (7 cols) -->
      <div class="lg:col-span-7 space-y-4">
        <!-- Main Highlight Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div class="rounded-2xl bg-gradient-to-br from-emerald-600 to-teal-800 text-white p-5 shadow-sm relative overflow-hidden">
            <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-100"><?= __('calculators.net_salary_payable') ?></span>
            <div class="text-3xl font-black mt-2" x-text="formatMoney(salaryResult?.net_salary)"></div>
            <p class="text-xs text-emerald-100 mt-1"><?= __('calculators.net_salary_hint') ?></p>
          </div>

          <div class="rounded-2xl bg-gradient-to-br from-indigo-600 to-blue-800 text-white p-5 shadow-sm relative overflow-hidden">
            <span class="text-[11px] font-bold uppercase tracking-wider text-indigo-100"><?= __('calculators.total_employer_cost') ?></span>
            <div class="text-3xl font-black mt-2" x-text="formatMoney(salaryResult?.total_employer_cost)"></div>
            <p class="text-xs text-indigo-100 mt-1" x-text="salary.is_retired ? '<?= __('calculators.employer_sgdp_cost_hint') ?>' : '<?= __('calculators.employer_normal_cost_hint') ?>'"></p>
          </div>
        </div>

        <!-- Breakdown Table -->
        <div class="rounded-2xl bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 overflow-hidden text-xs shadow-xs">
          <div class="px-5 py-3 border-b border-gray-100 dark:border-slate-800 font-bold text-gray-900 dark:text-white flex items-center justify-between">
            <span><?= __('calculators.salary_breakdown_title') ?></span>
            <span class="text-[11px] text-gray-400 font-normal"><?= __('calculators.statutory_breakdown') ?></span>
          </div>

          <div class="divide-y divide-gray-100 dark:divide-slate-800">
            <div class="px-5 py-2.5 flex items-center justify-between">
              <span class="text-gray-600 dark:text-slate-400"><?= __('calculators.total_gross_income') ?></span>
              <span class="font-bold text-gray-900 dark:text-white" x-text="formatMoney(salaryResult?.gross_salary)"></span>
            </div>
            <div class="px-5 py-2.5 flex items-center justify-between">
              <span class="text-gray-600 dark:text-slate-400" x-text="salary.is_retired ? '<?= __('calculators.sgdp_employee_rate') ?> (%7.5)' : '<?= __('calculators.sgk_employee_rate') ?> (%14)'"></span>
              <span class="font-medium text-gray-900 dark:text-white" x-text="formatMoney(salaryResult?.sgk_employee)"></span>
            </div>
            <div class="px-5 py-2.5 flex items-center justify-between" x-show="!salary.is_retired">
              <span class="text-gray-600 dark:text-slate-400"><?= __('calculators.unemployment_employee_rate') ?> (%1)</span>
              <span class="font-medium text-gray-900 dark:text-white" x-text="formatMoney(salaryResult?.unemployment_employee)"></span>
            </div>
            <div class="px-5 py-2.5 flex items-center justify-between">
              <span class="text-gray-600 dark:text-slate-400"><?= __('calculators.tax_base') ?></span>
              <span class="font-medium text-gray-900 dark:text-white" x-text="formatMoney(salaryResult?.tax_base)"></span>
            </div>
            <div class="px-5 py-2.5 flex items-center justify-between">
              <span class="text-gray-600 dark:text-slate-400"><?= __('calculators.calculated_income_tax') ?></span>
              <span class="font-medium text-gray-900 dark:text-white" x-text="formatMoney(salaryResult?.calculated_income_tax)"></span>
            </div>
            <div class="px-5 py-2.5 flex items-center justify-between text-emerald-600 dark:text-emerald-400">
              <span><?= __('calculators.min_wage_tax_exemption') ?> (-)</span>
              <span class="font-medium" x-text="formatMoney(salaryResult?.tax_exemption)"></span>
            </div>
            <div class="px-5 py-2.5 flex items-center justify-between">
              <span class="text-gray-600 dark:text-slate-400"><?= __('calculators.payable_income_tax') ?></span>
              <span class="font-bold text-gray-900 dark:text-white" x-text="formatMoney(salaryResult?.income_tax)"></span>
            </div>
            <div class="px-5 py-2.5 flex items-center justify-between">
              <span class="text-gray-600 dark:text-slate-400"><?= __('calculators.payable_stamp_tax') ?></span>
              <span class="font-medium text-gray-900 dark:text-white" x-text="formatMoney(salaryResult?.stamp_tax)"></span>
            </div>
            <div class="px-5 py-2.5 flex items-center justify-between bg-gray-50/60 dark:bg-slate-800/40">
              <span class="font-bold text-gray-700 dark:text-slate-300"><?= __('calculators.total_employee_deductions') ?></span>
              <span class="font-bold text-rose-600 dark:text-rose-400" x-text="formatMoney(salaryResult?.total_deductions)"></span>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>

  <!-- ==================== 2. SEVERANCE PAY CALCULATOR ==================== -->
  <div x-show="tab === 'severance'" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-6" style="display: none;">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
      
      <div class="lg:col-span-5 rounded-2xl bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 p-5 shadow-xs space-y-4">
        <h2 class="text-sm font-bold text-gray-900 dark:text-white pb-2 border-b border-gray-100 dark:border-slate-800 flex items-center gap-2">
          <span>📜</span> <?= __('calculators.severance_input_title') ?>
        </h2>

        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1"><?= __('calculators.hire_date') ?></label>
          <input type="date" x-model="severance.start_date" @change="runSeverance()"
                 class="w-full px-3 py-2 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-gray-900 dark:text-white">
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1"><?= __('calculators.termination_date') ?></label>
          <input type="date" x-model="severance.end_date" @change="runSeverance()"
                 class="w-full px-3 py-2 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-gray-900 dark:text-white">
        </div>

        <div>
          <label class="block text-xs font-bold text-gray-700 dark:text-slate-300 mb-1"><?= __('calculators.base_gross_salary') ?> (₺)</label>
          <input type="number" step="100" min="0" x-model.number="severance.base_gross" @input.debounce.300ms="runSeverance()"
                 class="w-full px-3.5 py-2 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm font-bold text-gray-900 dark:text-white">
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1"><?= __('calculators.regular_allowances') ?> (₺)</label>
          <input type="number" step="50" min="0" x-model.number="severance.allowances" @input.debounce.300ms="runSeverance()"
                 class="w-full px-3 py-2 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-gray-900 dark:text-white">
          <p class="text-[11px] text-gray-400 mt-1"><?= __('calculators.allowances_hint') ?></p>
        </div>
      </div>

      <div class="lg:col-span-7 space-y-4">
        <!-- Results Card -->
        <div class="rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-900 text-white p-6 shadow-sm relative overflow-hidden">
          <div class="flex items-center justify-between">
            <span class="text-xs font-bold uppercase tracking-wider text-blue-200"><?= __('calculators.net_severance_payout') ?></span>
            <span class="text-xs px-2.5 py-0.5 rounded-full font-bold" :class="severanceResult?.eligible ? 'bg-emerald-500/30 text-emerald-200' : 'bg-rose-500/30 text-rose-200'" x-text="severanceResult?.eligible ? '<?= __('calculators.eligible') ?>' : '<?= __('calculators.not_eligible') ?>'"></span>
          </div>
          <div class="text-3xl sm:text-4xl font-black mt-2" x-text="formatMoney(severanceResult?.net_severance)"></div>
          
          <div class="mt-4 pt-3 border-t border-white/10 grid grid-cols-3 gap-2 text-center text-xs">
            <div>
              <span class="text-blue-200 block text-[11px]"><?= __('calculators.tenure_years') ?></span>
              <span class="font-bold text-sm" x-text="severanceResult?.years + ' <?= __('calculators.unit_year') ?>'"></span>
            </div>
            <div>
              <span class="text-blue-200 block text-[11px]"><?= __('calculators.tenure_months') ?></span>
              <span class="font-bold text-sm" x-text="severanceResult?.months + ' <?= __('calculators.unit_month') ?>'"></span>
            </div>
            <div>
              <span class="text-blue-200 block text-[11px]"><?= __('calculators.tenure_days') ?></span>
              <span class="font-bold text-sm" x-text="severanceResult?.days + ' <?= __('calculators.unit_day') ?>'"></span>
            </div>
          </div>
        </div>

        <div class="rounded-2xl bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 overflow-hidden text-xs shadow-xs">
          <div class="divide-y divide-gray-100 dark:divide-slate-800">
            <div class="px-5 py-2.5 flex items-center justify-between">
              <span class="text-gray-600 dark:text-slate-400"><?= __('calculators.clothed_gross') ?></span>
              <span class="font-bold text-gray-900 dark:text-white" x-text="formatMoney(severanceResult?.clothed_gross)"></span>
            </div>
            <div class="px-5 py-2.5 flex items-center justify-between">
              <span class="text-gray-600 dark:text-slate-400"><?= __('calculators.severance_cap_applied') ?></span>
              <div class="text-right">
                <span class="font-bold text-gray-900 dark:text-white" x-text="formatMoney(severanceResult?.capped_salary)"></span>
                <span x-show="severanceResult?.is_capped" class="text-[10px] text-amber-500 block font-semibold">(<?= __('calculators.cap_exceeded_capped') ?>)</span>
              </div>
            </div>
            <div class="px-5 py-2.5 flex items-center justify-between">
              <span class="text-gray-600 dark:text-slate-400"><?= __('calculators.gross_severance') ?></span>
              <span class="font-bold text-gray-900 dark:text-white" x-text="formatMoney(severanceResult?.gross_severance)"></span>
            </div>
            <div class="px-5 py-2.5 flex items-center justify-between text-rose-600 dark:text-rose-400">
              <span><?= __('calculators.stamp_tax_rate') ?> (‰7.59) (-)</span>
              <span class="font-bold" x-text="formatMoney(severanceResult?.stamp_tax)"></span>
            </div>
            <div class="px-5 py-2.5 flex items-center justify-between bg-emerald-50/60 dark:bg-emerald-950/20 text-emerald-800 dark:text-emerald-300">
              <span class="font-bold"><?= __('calculators.net_severance_payout') ?></span>
              <span class="font-black text-sm" x-text="formatMoney(severanceResult?.net_severance)"></span>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>

  <!-- ==================== 3. NOTICE PAY CALCULATOR ==================== -->
  <div x-show="tab === 'notice'" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-6" style="display: none;">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
      
      <div class="lg:col-span-5 rounded-2xl bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 p-5 shadow-xs space-y-4">
        <h2 class="text-sm font-bold text-gray-900 dark:text-white pb-2 border-b border-gray-100 dark:border-slate-800 flex items-center gap-2">
          <span>⏱️</span> <?= __('calculators.notice_input_title') ?>
        </h2>

        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1"><?= __('calculators.tenure_in_months') ?></label>
          <input type="number" step="1" min="1" x-model.number="notice.tenure_months" @input.debounce.300ms="runNotice()"
                 class="w-full px-3 py-2 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-gray-900 dark:text-white">
          <p class="text-[11px] text-gray-400 mt-1"><?= __('calculators.tenure_months_hint') ?></p>
        </div>

        <div>
          <label class="block text-xs font-bold text-gray-700 dark:text-slate-300 mb-1"><?= __('calculators.base_gross_salary') ?> (₺)</label>
          <input type="number" step="100" min="0" x-model.number="notice.base_gross" @input.debounce.300ms="runNotice()"
                 class="w-full px-3.5 py-2 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm font-bold text-gray-900 dark:text-white">
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1"><?= __('calculators.tax_bracket_rate') ?></label>
          <select x-model.number="notice.tax_bracket_rate" @change="runNotice()"
                  class="w-full px-3 py-2 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-gray-900 dark:text-white">
            <option value="0.15">%15 (1. Dilim)</option>
            <option value="0.20">%20 (2. Dilim)</option>
            <option value="0.27">%27 (3. Dilim)</option>
            <option value="0.35">%35 (4. Dilim)</option>
            <option value="0.40">%40 (5. Dilim)</option>
          </select>
        </div>
      </div>

      <div class="lg:col-span-7 space-y-4">
        <div class="rounded-2xl bg-gradient-to-br from-amber-500 to-orange-700 text-white p-6 shadow-sm relative overflow-hidden">
          <span class="text-xs font-bold uppercase tracking-wider text-amber-100"><?= __('calculators.net_notice_payout') ?></span>
          <div class="text-3xl sm:text-4xl font-black mt-2" x-text="formatMoney(noticeResult?.net_notice)"></div>
          
          <div class="mt-4 pt-3 border-t border-white/10 flex items-center justify-between text-xs">
            <div>
              <span class="text-amber-200 block text-[11px]"><?= __('calculators.statutory_notice_weeks') ?></span>
              <span class="font-bold text-sm" x-text="noticeResult?.notice_weeks + ' <?= __('calculators.unit_weeks') ?>'"></span>
            </div>
            <div>
              <span class="text-amber-200 block text-[11px]"><?= __('calculators.statutory_notice_days') ?></span>
              <span class="font-bold text-sm" x-text="noticeResult?.notice_days + ' <?= __('calculators.unit_day') ?>'"></span>
            </div>
            <div>
              <span class="text-amber-200 block text-[11px]"><?= __('calculators.daily_gross_rate') ?></span>
              <span class="font-bold text-sm" x-text="formatMoney(noticeResult?.daily_gross)"></span>
            </div>
          </div>
        </div>

        <div class="rounded-2xl bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 overflow-hidden text-xs shadow-xs divide-y divide-gray-100 dark:divide-slate-800">
          <div class="px-5 py-2.5 flex items-center justify-between">
            <span class="text-gray-600 dark:text-slate-400"><?= __('calculators.gross_notice_amount') ?></span>
            <span class="font-bold text-gray-900 dark:text-white" x-text="formatMoney(noticeResult?.gross_notice)"></span>
          </div>
          <div class="px-5 py-2.5 flex items-center justify-between text-rose-600 dark:text-rose-400">
            <span><?= __('calculators.income_tax_deduction') ?> (<span x-text="(noticeResult?.tax_bracket_rate * 100) + '%'"></span>) (-)</span>
            <span class="font-bold" x-text="formatMoney(noticeResult?.income_tax)"></span>
          </div>
          <div class="px-5 py-2.5 flex items-center justify-between text-rose-600 dark:text-rose-400">
            <span><?= __('calculators.stamp_tax_rate') ?> (‰7.59) (-)</span>
            <span class="font-bold" x-text="formatMoney(noticeResult?.stamp_tax)"></span>
          </div>
          <div class="px-5 py-2.5 flex items-center justify-between bg-amber-50/60 dark:bg-amber-950/20 text-amber-900 dark:text-amber-300">
            <span class="font-bold"><?= __('calculators.net_notice_payout') ?></span>
            <span class="font-black text-sm" x-text="formatMoney(noticeResult?.net_notice)"></span>
          </div>
        </div>
      </div>

    </div>
  </div>

  <!-- ==================== 4. UNUSED LEAVE CALCULATOR ==================== -->
  <div x-show="tab === 'unused_leave'" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-6" style="display: none;">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
      
      <div class="lg:col-span-5 rounded-2xl bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 p-5 shadow-xs space-y-4">
        <h2 class="text-sm font-bold text-gray-900 dark:text-white pb-2 border-b border-gray-100 dark:border-slate-800 flex items-center gap-2">
          <span>🏖️</span> <?= __('calculators.leave_input_title') ?>
        </h2>

        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1"><?= __('calculators.unused_leave_days_count') ?></label>
          <input type="number" step="1" min="1" x-model.number="leave.leave_days" @input.debounce.300ms="runLeave()"
                 class="w-full px-3 py-2 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-gray-900 dark:text-white">
        </div>

        <div>
          <label class="block text-xs font-bold text-gray-700 dark:text-slate-300 mb-1"><?= __('calculators.base_gross_salary') ?> (₺)</label>
          <input type="number" step="100" min="0" x-model.number="leave.base_gross" @input.debounce.300ms="runLeave()"
                 class="w-full px-3.5 py-2 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm font-bold text-gray-900 dark:text-white">
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1"><?= __('calculators.tax_bracket_rate') ?></label>
          <select x-model.number="leave.tax_bracket_rate" @change="runLeave()"
                  class="w-full px-3 py-2 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-gray-900 dark:text-white">
            <option value="0.15">%15 (1. Dilim)</option>
            <option value="0.20">%20 (2. Dilim)</option>
            <option value="0.27">%27 (3. Dilim)</option>
            <option value="0.35">%35 (4. Dilim)</option>
            <option value="0.40">%40 (5. Dilim)</option>
          </select>
        </div>
      </div>

      <div class="lg:col-span-7 space-y-4">
        <div class="rounded-2xl bg-gradient-to-br from-teal-500 to-cyan-800 text-white p-6 shadow-sm relative overflow-hidden">
          <span class="text-xs font-bold uppercase tracking-wider text-teal-100"><?= __('calculators.net_leave_payout') ?></span>
          <div class="text-3xl sm:text-4xl font-black mt-2" x-text="formatMoney(leaveResult?.net_leave_pay)"></div>
          <p class="text-xs text-teal-100 mt-1"><?= __('calculators.leave_payout_hint') ?></p>
        </div>

        <div class="rounded-2xl bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 overflow-hidden text-xs shadow-xs divide-y divide-gray-100 dark:divide-slate-800">
          <div class="px-5 py-2.5 flex items-center justify-between">
            <span class="text-gray-600 dark:text-slate-400"><?= __('calculators.gross_leave_amount') ?></span>
            <span class="font-bold text-gray-900 dark:text-white" x-text="formatMoney(leaveResult?.gross_leave_pay)"></span>
          </div>
          <div class="px-5 py-2.5 flex items-center justify-between text-rose-600 dark:text-rose-400">
            <span><?= __('calculators.sgk_employee_rate') ?> (%14) (-)</span>
            <span class="font-medium" x-text="formatMoney(leaveResult?.sgk_employee)"></span>
          </div>
          <div class="px-5 py-2.5 flex items-center justify-between text-rose-600 dark:text-rose-400">
            <span><?= __('calculators.unemployment_employee_rate') ?> (%1) (-)</span>
            <span class="font-medium" x-text="formatMoney(leaveResult?.unemp_employee)"></span>
          </div>
          <div class="px-5 py-2.5 flex items-center justify-between text-rose-600 dark:text-rose-400">
            <span><?= __('calculators.income_tax_deduction') ?> (-)</span>
            <span class="font-medium" x-text="formatMoney(leaveResult?.income_tax)"></span>
          </div>
          <div class="px-5 py-2.5 flex items-center justify-between text-rose-600 dark:text-rose-400">
            <span><?= __('calculators.payable_stamp_tax') ?> (-)</span>
            <span class="font-medium" x-text="formatMoney(leaveResult?.stamp_tax)"></span>
          </div>
          <div class="px-5 py-2.5 flex items-center justify-between bg-teal-50/60 dark:bg-teal-950/20 text-teal-900 dark:text-teal-300">
            <span class="font-bold"><?= __('calculators.net_leave_payout') ?></span>
            <span class="font-black text-sm" x-text="formatMoney(leaveResult?.net_leave_pay)"></span>
          </div>
        </div>
      </div>

    </div>
  </div>

  <!-- ==================== 5. OVERTIME & HOLIDAY CALCULATOR ==================== -->
  <div x-show="tab === 'overtime'" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-6" style="display: none;">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
      
      <div class="lg:col-span-5 rounded-2xl bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 p-5 shadow-xs space-y-4">
        <h2 class="text-sm font-bold text-gray-900 dark:text-white pb-2 border-b border-gray-100 dark:border-slate-800 flex items-center gap-2">
          <span>⚡</span> <?= __('calculators.overtime_input_title') ?>
        </h2>

        <div>
          <label class="block text-xs font-bold text-gray-700 dark:text-slate-300 mb-1"><?= __('calculators.base_gross_salary') ?> (₺)</label>
          <input type="number" step="100" min="0" x-model.number="ot.base_gross" @input.debounce.300ms="runOvertime()"
                 class="w-full px-3.5 py-2 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm font-bold text-gray-900 dark:text-white">
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1"><?= __('calculators.normal_overtime_hours') ?> (%50 Zamlı / 1.5x)</label>
          <input type="number" step="0.5" min="0" x-model.number="ot.normal_hours" @input.debounce.300ms="runOvertime()"
                 class="w-full px-3 py-2 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-gray-900 dark:text-white">
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1"><?= __('calculators.holiday_overtime_hours') ?> (%100 Zamlı / 2.0x)</label>
          <input type="number" step="0.5" min="0" x-model.number="ot.holiday_hours" @input.debounce.300ms="runOvertime()"
                 class="w-full px-3 py-2 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-gray-900 dark:text-white">
          <p class="text-[11px] text-gray-400 mt-1"><?= __('calculators.holiday_ot_hint') ?></p>
        </div>
      </div>

      <div class="lg:col-span-7 space-y-4">
        <div class="rounded-2xl bg-gradient-to-br from-purple-600 to-indigo-800 text-white p-6 shadow-sm relative overflow-hidden">
          <span class="text-xs font-bold uppercase tracking-wider text-purple-200"><?= __('calculators.total_net_overtime') ?></span>
          <div class="text-3xl sm:text-4xl font-black mt-2" x-text="formatMoney(otResult?.total_net)"></div>
          <p class="text-xs text-purple-100 mt-1"><?= __('calculators.total_gross_overtime') ?>: <strong x-text="formatMoney(otResult?.total_gross)"></strong></p>
        </div>

        <div class="rounded-2xl bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 overflow-hidden text-xs shadow-xs divide-y divide-gray-100 dark:divide-slate-800">
          <div class="px-5 py-2.5 flex items-center justify-between">
            <span class="text-gray-600 dark:text-slate-400"><?= __('calculators.hourly_base_rate') ?> (Maaş / 225)</span>
            <span class="font-bold text-gray-900 dark:text-white" x-text="formatMoney(otResult?.hourly_rate)"></span>
          </div>
          <div class="px-5 py-2.5 flex items-center justify-between">
            <span class="text-gray-600 dark:text-slate-400"><?= __('calculators.normal_overtime_rate') ?> (1.5x)</span>
            <span class="font-bold text-gray-900 dark:text-white" x-text="formatMoney(otResult?.normal_rate)"></span>
          </div>
          <div class="px-5 py-2.5 flex items-center justify-between">
            <span class="text-gray-600 dark:text-slate-400"><?= __('calculators.holiday_overtime_rate') ?> (2.0x)</span>
            <span class="font-bold text-gray-900 dark:text-white" x-text="formatMoney(otResult?.holiday_rate)"></span>
          </div>
          <div class="px-5 py-2.5 flex items-center justify-between">
            <span class="text-gray-600 dark:text-slate-400"><?= __('calculators.gross_normal_overtime') ?></span>
            <span class="font-bold text-gray-900 dark:text-white" x-text="formatMoney(otResult?.gross_normal)"></span>
          </div>
          <div class="px-5 py-2.5 flex items-center justify-between">
            <span class="text-gray-600 dark:text-slate-400"><?= __('calculators.gross_holiday_overtime') ?></span>
            <span class="font-bold text-gray-900 dark:text-white" x-text="formatMoney(otResult?.gross_holiday)"></span>
          </div>
        </div>
      </div>

    </div>
  </div>

  <!-- ==================== 6. SALARY RAISE & COST CALCULATOR ==================== -->
  <div x-show="tab === 'raise'" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-6" style="display: none;">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
      
      <div class="lg:col-span-5 rounded-2xl bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 p-5 shadow-xs space-y-4">
        <h2 class="text-sm font-bold text-gray-900 dark:text-white pb-2 border-b border-gray-100 dark:border-slate-800 flex items-center gap-2">
          <span>📈</span> <?= __('calculators.raise_input_title') ?>
        </h2>

        <div>
          <label class="block text-xs font-bold text-gray-700 dark:text-slate-300 mb-1"><?= __('calculators.current_gross_salary') ?> (₺)</label>
          <input type="number" step="100" min="0" x-model.number="raise.current_gross" @input.debounce.300ms="runRaise()"
                 class="w-full px-3.5 py-2 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm font-bold text-gray-900 dark:text-white">
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1"><?= __('calculators.raise_percentage') ?> (%)</label>
          <div class="flex items-center gap-3">
            <input type="range" min="0" max="100" step="1" x-model.number="raise.raise_percent" @input="runRaise()" class="w-full accent-indigo-600">
            <span class="w-16 font-bold text-xs text-indigo-600 dark:text-indigo-400" x-text="'%' + raise.raise_percent"></span>
          </div>
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1"><?= __('calculators.or_target_gross') ?> (₺)</label>
          <input type="number" step="100" min="0" x-model.number="raise.target_gross" @input.debounce.300ms="runRaiseTarget()"
                 placeholder="<?= __('calculators.enter_direct_target_gross') ?>"
                 class="w-full px-3 py-2 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-gray-900 dark:text-white">
        </div>
      </div>

      <div class="lg:col-span-7 space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div class="rounded-2xl bg-gradient-to-br from-emerald-600 to-teal-800 text-white p-5 shadow-sm">
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-100"><?= __('calculators.employee_net_gain') ?></span>
            <div class="text-2xl sm:text-3xl font-black mt-2" x-text="'+ ' + formatMoney(raiseResult?.net_diff_monthly)"></div>
            <p class="text-xs text-emerald-100 mt-1"><?= __('calculators.monthly_net_increase') ?></p>
          </div>

          <div class="rounded-2xl bg-gradient-to-br from-rose-600 to-red-800 text-white p-5 shadow-sm">
            <span class="text-xs font-bold uppercase tracking-wider text-rose-100"><?= __('calculators.employer_monthly_extra') ?></span>
            <div class="text-2xl sm:text-3xl font-black mt-2" x-text="'+ ' + formatMoney(raiseResult?.cost_diff_monthly)"></div>
            <p class="text-xs text-rose-100 mt-1"><?= __('calculators.employer_annual_extra') ?>: <strong x-text="formatMoney(raiseResult?.cost_diff_annual)"></strong></p>
          </div>
        </div>

        <div class="rounded-2xl bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 overflow-hidden text-xs shadow-xs divide-y divide-gray-100 dark:divide-slate-800">
          <div class="px-5 py-2.5 flex items-center justify-between">
            <span class="text-gray-600 dark:text-slate-400"><?= __('calculators.current_net_salary') ?></span>
            <span class="font-bold text-gray-900 dark:text-white" x-text="formatMoney(raiseResult?.old_net)"></span>
          </div>
          <div class="px-5 py-2.5 flex items-center justify-between text-emerald-600 dark:text-emerald-400">
            <span class="font-bold"><?= __('calculators.new_net_salary') ?></span>
            <span class="font-black text-sm" x-text="formatMoney(raiseResult?.new_net)"></span>
          </div>
          <div class="px-5 py-2.5 flex items-center justify-between">
            <span class="text-gray-600 dark:text-slate-400"><?= __('calculators.current_employer_cost') ?></span>
            <span class="font-bold text-gray-900 dark:text-white" x-text="formatMoney(raiseResult?.old_employer_cost)"></span>
          </div>
          <div class="px-5 py-2.5 flex items-center justify-between text-indigo-600 dark:text-indigo-400">
            <span class="font-bold"><?= __('calculators.new_employer_cost') ?></span>
            <span class="font-black text-sm" x-text="formatMoney(raiseResult?.new_employer_cost)"></span>
          </div>
        </div>
      </div>

    </div>
  </div>

  <!-- ==================== 7. MEAL SAVINGS CALCULATOR ==================== -->
  <div x-show="tab === 'meal'" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-6" style="display: none;">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
      
      <div class="lg:col-span-5 rounded-2xl bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 p-5 shadow-xs space-y-4">
        <h2 class="text-sm font-bold text-gray-900 dark:text-white pb-2 border-b border-gray-100 dark:border-slate-800 flex items-center gap-2">
          <span>🍽️</span> <?= __('calculators.meal_input_title') ?>
        </h2>

        <div>
          <label class="block text-xs font-bold text-gray-700 dark:text-slate-300 mb-1"><?= __('calculators.daily_meal_amount') ?> (₺)</label>
          <input type="number" step="10" min="0" x-model.number="meal.daily_amount" @input.debounce.300ms="runMeal()"
                 class="w-full px-3.5 py-2 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm font-bold text-gray-900 dark:text-white">
          <p class="text-[11px] text-gray-400 mt-1"><?= __('calculators.statutory_meal_exempt_note') ?></p>
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1"><?= __('calculators.monthly_work_days') ?></label>
          <input type="number" step="1" min="1" max="31" x-model.number="meal.work_days" @input.debounce.300ms="runMeal()"
                 class="w-full px-3 py-2 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-gray-900 dark:text-white">
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1"><?= __('calculators.employee_headcount') ?></label>
          <input type="number" step="1" min="1" x-model.number="meal.employee_count" @input.debounce.300ms="runMeal()"
                 class="w-full px-3 py-2 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-gray-900 dark:text-white">
        </div>
      </div>

      <div class="lg:col-span-7 space-y-4">
        <div class="rounded-2xl bg-gradient-to-br from-emerald-600 to-green-900 text-white p-6 shadow-sm relative overflow-hidden">
          <span class="text-xs font-bold uppercase tracking-wider text-emerald-200"><?= __('calculators.company_annual_savings') ?></span>
          <div class="text-3xl sm:text-4xl font-black mt-2" x-text="formatMoney(mealResult?.total_annual_savings)"></div>
          <p class="text-xs text-emerald-100 mt-1"><?= __('calculators.company_monthly_savings') ?>: <strong x-text="formatMoney(mealResult?.total_monthly_savings)"></strong></p>
        </div>

        <div class="rounded-2xl bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 overflow-hidden text-xs shadow-xs divide-y divide-gray-100 dark:divide-slate-800">
          <div class="px-5 py-2.5 flex items-center justify-between">
            <span class="text-gray-600 dark:text-slate-400"><?= __('calculators.monthly_meal_budget_per_emp') ?></span>
            <span class="font-bold text-gray-900 dark:text-white" x-text="formatMoney(mealResult?.monthly_total_per_emp)"></span>
          </div>
          <div class="px-5 py-2.5 flex items-center justify-between text-emerald-600 dark:text-emerald-400">
            <span><?= __('calculators.exempt_amount_per_emp') ?></span>
            <span class="font-bold" x-text="formatMoney(mealResult?.exempt_monthly_per_emp)"></span>
          </div>
          <div class="px-5 py-2.5 flex items-center justify-between">
            <span class="text-gray-600 dark:text-slate-400"><?= __('calculators.sgk_savings_per_emp') ?></span>
            <span class="font-medium text-gray-900 dark:text-white" x-text="formatMoney(mealResult?.saved_sgk_per_emp)"></span>
          </div>
          <div class="px-5 py-2.5 flex items-center justify-between">
            <span class="text-gray-600 dark:text-slate-400"><?= __('calculators.tax_savings_per_emp') ?></span>
            <span class="font-medium text-gray-900 dark:text-white" x-text="formatMoney(mealResult?.saved_tax_per_emp)"></span>
          </div>
          <div class="px-5 py-2.5 flex items-center justify-between bg-emerald-50/60 dark:bg-emerald-950/20 text-emerald-900 dark:text-emerald-300">
            <span class="font-bold"><?= __('calculators.total_savings_per_emp_monthly') ?></span>
            <span class="font-black text-sm" x-text="formatMoney(mealResult?.savings_per_emp_monthly)"></span>
          </div>
        </div>
      </div>

    </div>
  </div>

</div>

<!-- ==================== CLIENT SCRIPT & STATE ==================== -->
<script>
function calculatorsHub(initialTab = 'salary') {
  return {
    tab: initialTab,

    // Salary state
    salary: {
      type: 'gross_to_net',
      amount: 45000,
      is_retired: false,
      cumulative: 0,
      options: {
        overtime_hours: 0,
        bonus: 0,
        allowances: 0,
        bes_deduction: 0
      }
    },
    salaryResult: null,

    // Severance state
    severance: {
      start_date: new Date(Date.now() - 3 * 365 * 86400000).toISOString().split('T')[0],
      end_date: new Date().toISOString().split('T')[0],
      base_gross: 40000,
      allowances: 0
    },
    severanceResult: null,

    // Notice state
    notice: {
      tenure_months: 24,
      base_gross: 40000,
      tax_bracket_rate: 0.15
    },
    noticeResult: null,

    // Unused leave state
    leave: {
      leave_days: 14,
      base_gross: 40000,
      tax_bracket_rate: 0.15
    },
    leaveResult: null,

    // Overtime state
    ot: {
      base_gross: 40000,
      normal_hours: 10,
      holiday_hours: 0
    },
    otResult: null,

    // Raise state
    raise: {
      current_gross: 40000,
      raise_percent: 25,
      target_gross: null
    },
    raiseResult: null,

    // Meal state
    meal: {
      daily_amount: 300,
      work_days: 22,
      employee_count: 10
    },
    mealResult: null,

    init() {
      this.runSalary();
      this.runSeverance();
      this.runNotice();
      this.runLeave();
      this.runOvertime();
      this.runRaise();
      this.runMeal();
    },

    setTab(t) {
      this.tab = t;
      const url = new URL(window.location);
      url.searchParams.set('tab', t);
      window.history.replaceState({}, '', url);
    },

    formatMoney(val) {
      if (val === undefined || val === null || isNaN(val)) return '0,00 ₺';
      return new Intl.NumberFormat('tr-TR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(val) + ' ₺';
    },

    async callApi(payload) {
      try {
        const res = await fetch('<?= url('calculators/calculate') ?>', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(payload)
        });
        const json = await res.json();
        return json.success ? json.data : null;
      } catch (e) {
        console.error('Calculation API error', e);
        return null;
      }
    },

    async runSalary() {
      this.salaryResult = await this.callApi({
        tool: 'salary',
        amount: this.salary.amount,
        type: this.salary.type,
        is_retired: this.salary.is_retired,
        cumulative: this.salary.cumulative,
        options: this.salary.options
      });
    },

    async runSeverance() {
      this.severanceResult = await this.callApi({
        tool: 'severance',
        start_date: this.severance.start_date,
        end_date: this.severance.end_date,
        base_gross: this.severance.base_gross,
        allowances: this.severance.allowances
      });
    },

    async runNotice() {
      this.noticeResult = await this.callApi({
        tool: 'notice',
        tenure_months: this.notice.tenure_months,
        base_gross: this.notice.base_gross,
        tax_bracket_rate: this.notice.tax_bracket_rate
      });
    },

    async runLeave() {
      this.leaveResult = await this.callApi({
        tool: 'unused_leave',
        leave_days: this.leave.leave_days,
        base_gross: this.leave.base_gross,
        tax_bracket_rate: this.leave.tax_bracket_rate
      });
    },

    async runOvertime() {
      this.otResult = await this.callApi({
        tool: 'overtime',
        base_gross: this.ot.base_gross,
        normal_hours: this.ot.normal_hours,
        holiday_hours: this.ot.holiday_hours
      });
    },

    async runRaise() {
      this.raise.target_gross = null;
      this.raiseResult = await this.callApi({
        tool: 'raise',
        current_gross: this.raise.current_gross,
        raise_percent: this.raise.raise_percent
      });
    },

    async runRaiseTarget() {
      if (this.raise.target_gross && this.raise.target_gross > 0) {
        this.raiseResult = await this.callApi({
          tool: 'raise',
          current_gross: this.raise.current_gross,
          target_gross: this.raise.target_gross
        });
        if (this.raiseResult) {
          this.raise.raise_percent = this.raiseResult.raise_percent;
        }
      }
    },

    async runMeal() {
      this.mealResult = await this.callApi({
        tool: 'meal',
        daily_amount: this.meal.daily_amount,
        work_days: this.meal.work_days,
        employee_count: this.meal.employee_count
      });
    }
  };
}
</script>
