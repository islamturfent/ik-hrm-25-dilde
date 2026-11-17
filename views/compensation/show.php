<?php
/**
 * Compensation Workspace - Cycle Details, Live Simulator & Approvals
 * HR Management System
 */
$pageTitle = e($cycle['name']) . ' — ' . __('compensation.title');
?>

<div class="space-y-6" x-data="compensationWorkspace()">

  <!-- Breadcrumbs & Back -->
  <div class="flex items-center gap-2 text-xs text-gray-500 dark:text-slate-400">
    <a href="<?= url('compensation') ?>" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition font-medium">
      <?= __('compensation.title') ?>
    </a>
    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
    <span class="text-gray-900 dark:text-white font-semibold"><?= e($cycle['name']) ?></span>
  </div>

  <!-- Header Banner & Action Bar -->
  <div class="rounded-2xl bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 p-6 shadow-xs">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
      
      <!-- Left info -->
      <div class="space-y-2">
        <div class="flex flex-wrap items-center gap-3">
          <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white"><?= e($cycle['name']) ?></h1>
          
          <!-- Status Badge -->
          <?php
          $statusBadges = [
            'draft'        => ['class' => 'bg-gray-100 text-gray-700 dark:bg-slate-800 dark:text-slate-300', 'text' => __('compensation.status_draft')],
            'active'       => ['class' => 'bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300', 'text' => __('compensation.status_active')],
            'under_review' => ['class' => 'bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300', 'text' => __('compensation.status_under_review')],
            'approved'     => ['class' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300', 'text' => __('compensation.status_approved')],
            'applied'      => ['class' => 'bg-violet-100 text-violet-700 dark:bg-violet-900/40 dark:text-violet-300', 'text' => __('compensation.status_applied')],
            'closed'       => ['class' => 'bg-slate-200 text-slate-800 dark:bg-slate-700 dark:text-slate-300', 'text' => __('compensation.status_closed')],
          ];
          $badge = $statusBadges[$cycle['status']] ?? ['class' => 'bg-gray-100 text-gray-700', 'text' => $cycle['status']];
          ?>
          <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold <?= $badge['class'] ?>">
            <?= $badge['text'] ?>
          </span>

          <!-- Type Badge -->
          <?php
          $typeLabels = [
            'annual'         => __('compensation.type_annual'),
            'merit'          => __('compensation.type_merit'),
            'mid_year'       => __('compensation.type_mid_year'),
            'promotion'      => __('compensation.type_promotion'),
            'cost_of_living' => __('compensation.type_cost_of_living'),
          ];
          ?>
          <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 dark:bg-indigo-950/40 dark:text-indigo-300 border border-indigo-200 dark:border-indigo-900">
            <?= $typeLabels[$cycle['cycle_type']] ?? $cycle['cycle_type'] ?>
          </span>
        </div>

        <div class="flex flex-wrap items-center gap-4 text-xs text-gray-500 dark:text-slate-400">
          <div>
            <span class="font-medium text-gray-600 dark:text-slate-400"><?= __('compensation.col_period') ?>:</span>
            <?= e($cycle['start_date']) ?> → <?= e($cycle['end_date']) ?>
          </div>
          <span class="text-gray-300 dark:text-slate-700">•</span>
          <div>
            <span class="font-medium text-gray-600 dark:text-slate-400"><?= __('compensation.col_effective_date') ?>:</span>
            <span class="font-semibold text-indigo-600 dark:text-indigo-400"><?= e($cycle['effective_date']) ?></span>
          </div>
          <span class="text-gray-300 dark:text-slate-700">•</span>
          <div>
            <span class="font-medium text-gray-600 dark:text-slate-400"><?= __('compensation.col_target_budget') ?>:</span>
            <?php if ($cycle['budget_type'] === 'percentage'): ?>
              <span class="font-bold text-gray-900 dark:text-white">%<?= number_format((float)$cycle['budget_value'], 2, ',', '.') ?></span>
            <?php else: ?>
              <span class="font-bold text-gray-900 dark:text-white"><?= number_format((float)$cycle['budget_value'], 2, ',', '.') ?> <?= e($cycle['currency'] ?: 'TRY') ?></span>
            <?php endif; ?>
          </div>
        </div>

        <?php if (!empty($cycle['notes'])): ?>
        <p class="text-xs text-gray-500 dark:text-slate-400 pt-1 italic">
          "<?= e($cycle['notes']) ?>"
        </p>
        <?php endif; ?>
      </div>

      <!-- Right action buttons -->
      <div class="flex flex-wrap items-center gap-2.5 shrink-0">
        
        <!-- Export CSV -->
        <a href="<?= url('compensation/' . $cycle['id'] . '/export') ?>"
           class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-semibold bg-gray-100 hover:bg-gray-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-gray-700 dark:text-slate-300 transition">
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
          </svg>
          <?= __('compensation.btn_export_csv') ?>
        </a>

        <!-- All Revision Letters (Printable / PDF) -->
        <a href="<?= url('compensation/' . $cycle['id'] . '/letters') ?>" target="_blank"
           class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-semibold bg-white dark:bg-slate-800 hover:bg-gray-50 dark:hover:bg-slate-700 text-gray-700 dark:text-slate-300 border border-gray-200 dark:border-slate-700 shadow-xs transition">
          <svg class="w-4 h-4 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
          </svg>
          <?= __('compensation.btn_batch_letters') ?>
        </a>

        <!-- Submit Proposals (Manager / Draft) -->
        <?php if ($cycle['status'] !== 'applied' && $cycle['status'] !== 'closed' && $pendingCount > 0): ?>
        <form action="<?= url('compensation/' . $cycle['id'] . '/proposals/bulk-submit') ?>" method="POST"
              onsubmit="return confirm('<?= __('compensation.confirm_bulk_submit') ?>')">
          <?= csrf_field() ?>
          <button type="submit"
                  class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-semibold bg-indigo-600 hover:bg-indigo-700 text-white shadow-xs transition">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <?= __('compensation.btn_bulk_submit') ?> (<?= $pendingCount ?>)
          </button>
        </form>
        <?php endif; ?>

        <!-- Bulk Approve (HR / Admin) -->
        <?php if ($isHRAdmin && $cycle['status'] !== 'applied' && $cycle['status'] !== 'closed' && ($submittedCount > 0 || $pendingCount > 0)): ?>
        <form action="<?= url('compensation/' . $cycle['id'] . '/bulk-approve') ?>" method="POST"
              onsubmit="return confirm('<?= __('compensation.confirm_bulk_approve') ?>')">
          <?= csrf_field() ?>
          <button type="submit"
                  class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-semibold bg-emerald-600 hover:bg-emerald-700 text-white shadow-xs transition">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <?= __('compensation.btn_bulk_approve') ?>
          </button>
        </form>
        <?php endif; ?>

        <!-- Apply to Payroll (1-Click) -->
        <?php if ($isHRAdmin && $cycle['status'] !== 'applied'): ?>
        <form action="<?= url('compensation/' . $cycle['id'] . '/apply') ?>" method="POST"
              onsubmit="return confirm('<?= __('compensation.confirm_apply_payroll') ?>')">
          <?= csrf_field() ?>
          <button type="submit"
                  class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold bg-gradient-to-r from-violet-600 to-indigo-600 hover:from-violet-700 hover:to-indigo-700 text-white shadow-md shadow-indigo-600/20 transition">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
            </svg>
            <?= __('compensation.btn_apply_to_payroll') ?>
          </button>
        </form>
        <?php elseif ($cycle['status'] === 'applied'): ?>
        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-900">
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
          </svg>
          <?= __('compensation.applied_to_payroll_badge') ?>
        </span>
        <?php endif; ?>

      </div>
    </div>
  </div>

  <!-- Live Financial KPI Tiles -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <!-- Current Total Payroll -->
    <div class="p-5 rounded-2xl bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 shadow-xs">
      <div class="text-xs font-medium text-gray-500 dark:text-slate-400"><?= __('compensation.kpi_current_payroll') ?></div>
      <div class="text-2xl font-bold text-gray-900 dark:text-white mt-1">
        <?= number_format($currentPayroll, 2, ',', '.') ?> <span class="text-xs font-normal text-gray-400"><?= e($cycle['currency'] ?: 'TRY') ?></span>
      </div>
      <div class="text-[11px] text-gray-400 mt-1"><?= count($proposals) ?> <?= __('compensation.employees_evaluated') ?></div>
    </div>

    <!-- Proposed New Payroll -->
    <div class="p-5 rounded-2xl bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 shadow-xs">
      <div class="text-xs font-medium text-gray-500 dark:text-slate-400"><?= __('compensation.kpi_proposed_payroll') ?></div>
      <div class="text-2xl font-bold text-indigo-600 dark:text-indigo-400 mt-1">
        <span x-text="formatMoney(summary.proposedPayroll)"></span> <span class="text-xs font-normal text-gray-400"><?= e($cycle['currency'] ?: 'TRY') ?></span>
      </div>
      <div class="text-[11px] text-indigo-500 mt-1">
        +<span x-text="summary.overallPercent.toFixed(2)"></span>% <?= __('compensation.average_increase') ?>
      </div>
    </div>

    <!-- Total Net Increase -->
    <div class="p-5 rounded-2xl bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 shadow-xs">
      <div class="text-xs font-medium text-gray-500 dark:text-slate-400"><?= __('compensation.kpi_net_increase') ?></div>
      <div class="text-2xl font-bold text-emerald-600 dark:text-emerald-400 mt-1">
        +<span x-text="formatMoney(summary.totalIncrease)"></span> <span class="text-xs font-normal text-gray-400"><?= e($cycle['currency'] ?: 'TRY') ?></span>
      </div>
      <div class="text-[11px] text-emerald-600 dark:text-emerald-400 mt-1">
        <?= __('compensation.monthly_payroll_impact') ?>
      </div>
    </div>

    <!-- Review Progress -->
    <div class="p-5 rounded-2xl bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 shadow-xs">
      <div class="text-xs font-medium text-gray-500 dark:text-slate-400"><?= __('compensation.kpi_approval_progress') ?></div>
      <div class="flex items-baseline gap-2 mt-1">
        <span class="text-2xl font-bold text-gray-900 dark:text-white"><?= $approvedCount ?></span>
        <span class="text-xs text-gray-400">/ <?= count($proposals) ?> <?= __('compensation.approved_badge') ?></span>
      </div>
      <!-- Progress Bar -->
      <?php $pctDone = count($proposals) > 0 ? round(($approvedCount / count($proposals)) * 100) : 0; ?>
      <div class="w-full bg-gray-100 dark:bg-slate-800 h-2 rounded-full overflow-hidden mt-2.5">
        <div class="bg-emerald-500 h-full rounded-full transition-all duration-300" style="width: <?= $pctDone ?>%"></div>
      </div>
    </div>
  </div>

  <!-- Department Budgets Simulation Grid (if defined) -->
  <?php if (!empty($deptBudgets)): ?>
  <div class="p-5 rounded-2xl bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 shadow-xs space-y-4">
    <div class="flex items-center justify-between">
      <h3 class="text-sm font-bold text-gray-900 dark:text-white flex items-center gap-2">
        <svg class="w-4 h-4 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
        </svg>
        <?= __('compensation.dept_budgets_title') ?>
      </h3>
      <span class="text-xs text-gray-500"><?= __('compensation.dept_budgets_hint') ?></span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
      <?php foreach ($deptBudgets as $db): ?>
      <?php
      $allocated = (float)$db['allocated_budget'];
      $used = (float)$db['used_budget'];
      $usedPct = $allocated > 0 ? min(100, round(($used / $allocated) * 100)) : 0;
      $isOver = $allocated > 0 && $used > $allocated;
      ?>
      <div class="p-3.5 rounded-xl border <?= $isOver ? 'border-rose-300 dark:border-rose-900 bg-rose-50/40 dark:bg-rose-950/20' : 'border-gray-100 dark:border-slate-800 bg-gray-50/50 dark:bg-slate-800/40' ?>">
        <div class="flex items-center justify-between text-xs font-semibold text-gray-800 dark:text-slate-200">
          <span><?= e($db['department_name']) ?></span>
          <span class="<?= $isOver ? 'text-rose-600 font-bold' : 'text-gray-500' ?>">
            <?= number_format($used, 2, ',', '.') ?> / <?= number_format($allocated, 2, ',', '.') ?>
          </span>
        </div>
        <div class="w-full bg-gray-200 dark:bg-slate-700 h-2 rounded-full overflow-hidden mt-2">
          <div class="<?= $isOver ? 'bg-rose-500' : 'bg-indigo-600' ?> h-full rounded-full transition-all duration-300" style="width: <?= $usedPct ?>%"></div>
        </div>
        <div class="flex items-center justify-between text-[11px] text-gray-400 mt-1">
          <span>%<?= $usedPct ?> <?= __('compensation.budget_used') ?></span>
          <?php if ($isOver): ?>
          <span class="text-rose-600 font-bold"><?= __('compensation.budget_exceeded') ?></span>
          <?php endif; ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>

  <!-- Filters & Search Toolbar -->
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div class="flex flex-wrap items-center gap-3">
      <!-- Search Employee -->
      <div class="relative w-64">
        <svg class="w-4 h-4 text-gray-400 absolute left-3 top-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg>
        <input type="text" x-model="searchQuery" placeholder="<?= __('compensation.search_placeholder') ?>"
               class="w-full pl-9 pr-3 py-2 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
      </div>

      <!-- Department Filter -->
      <select x-model="selectedDepartment"
              class="px-3 py-2 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
        <option value=""><?= __('compensation.filter_all_departments') ?></option>
        <?php foreach ($departments as $d): ?>
        <option value="<?= $d['id'] ?>" <?= $selectedDept == $d['id'] ? 'selected' : '' ?>><?= e($d['name']) ?></option>
        <?php endforeach; ?>
      </select>

      <!-- Status Filter -->
      <select x-model="selectedStatus"
              class="px-3 py-2 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
        <option value=""><?= __('compensation.filter_all_statuses') ?></option>
        <option value="draft"><?= __('compensation.status_draft') ?></option>
        <option value="submitted"><?= __('compensation.status_submitted') ?></option>
        <option value="revision_requested"><?= __('compensation.status_revision_requested') ?></option>
        <option value="final_approved"><?= __('compensation.status_approved') ?></option>
        <option value="rejected"><?= __('compensation.status_rejected') ?></option>
      </select>
    </div>

    <!-- Live Save Indicator -->
    <div class="text-xs flex items-center gap-2">
      <span x-show="isSaving" class="text-amber-500 flex items-center gap-1.5" style="display: none;">
        <svg class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
        </svg>
        <?= __('compensation.saving_changes') ?>...
      </span>
      <span x-show="lastSaved" class="text-emerald-600 dark:text-emerald-400 font-medium" style="display: none;">
        ✓ <?= __('compensation.all_changes_saved') ?>
      </span>
    </div>
  </div>

  <!-- Proposals Data Table -->
  <div class="rounded-2xl bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
      <table class="min-w-full divide-y divide-gray-200 dark:divide-slate-800 text-left text-sm">
        <thead class="bg-gray-50/75 dark:bg-slate-800/40 text-xs font-semibold uppercase text-gray-500 dark:text-slate-400">
          <tr>
            <th class="px-5 py-3.5"><?= __('compensation.col_employee') ?></th>
            <th class="px-4 py-3.5"><?= __('compensation.col_department_position') ?></th>
            <th class="px-4 py-3.5 text-center"><?= __('compensation.col_perf_merit') ?></th>
            <th class="px-4 py-3.5 text-right"><?= __('compensation.col_current_salary') ?></th>
            <th class="px-3 py-3.5 text-center" style="min-width: 110px;"><?= __('compensation.col_compa_ratio') ?></th>
            <th class="px-4 py-3.5 text-center" style="min-width: 130px;"><?= __('compensation.col_proposed_pct') ?></th>
            <th class="px-4 py-3.5 text-right" style="min-width: 140px;"><?= __('compensation.col_proposed_increase') ?></th>
            <th class="px-4 py-3.5 text-right" style="min-width: 150px;"><?= __('compensation.col_proposed_salary') ?></th>
            <th class="px-4 py-3.5 text-center"><?= __('compensation.col_status') ?></th>
            <th class="px-5 py-3.5 text-right"><?= __('compensation.col_actions') ?></th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-slate-800">
          <template x-for="(p, index) in filteredProposals" :key="p.id">
            <tr class="hover:bg-gray-50/50 dark:hover:bg-slate-800/30 transition">
              
              <!-- Employee Avatar + Name + Code -->
              <td class="px-5 py-3.5">
                <div class="flex items-center gap-3">
                  <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-indigo-500 to-violet-500 text-white font-bold text-xs flex items-center justify-center shrink-0">
                    <span x-text="p.first_name ? p.first_name[0] : 'E'"></span>
                  </div>
                  <div>
                    <div class="font-bold text-gray-900 dark:text-white text-xs" x-text="p.first_name + ' ' + p.last_name"></div>
                    <div class="text-[11px] text-gray-400 font-mono" x-text="p.employee_code || '#'+p.employee_id"></div>
                  </div>
                </div>
              </td>

              <!-- Dept & Position -->
              <td class="px-4 py-3.5">
                <div class="text-xs font-semibold text-gray-800 dark:text-slate-200" x-text="p.department_name || '-'"></div>
                <div class="text-[11px] text-gray-400" x-text="p.position_title || '-'"></div>
              </td>

              <!-- Performance & Merit Guideline Recommendation -->
              <td class="px-4 py-3.5 text-center">
                <div class="inline-flex flex-col items-center gap-1">
                  <!-- Performance score -->
                  <template x-if="p.performance_score !== null">
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold"
                          :class="getPerfClass(p.performance_score)">
                      ★ <span x-text="parseFloat(p.performance_score).toFixed(1)"></span> / 5.0
                    </span>
                  </template>
                  <template x-if="p.performance_score === null">
                    <span class="text-[11px] text-gray-400 italic"><?= __('compensation.no_perf_review') ?></span>
                  </template>

                  <!-- Guideline badge -->
                  <template x-if="p.merit_guideline_percent > 0">
                    <span class="text-[10px] text-indigo-600 dark:text-indigo-400 font-semibold">
                      <?= __('compensation.merit_target') ?>: %<span x-text="p.merit_guideline_percent"></span>
                    </span>
                  </template>
                </div>
              </td>

              <!-- Current Base Salary -->
              <td class="px-4 py-3.5 text-right font-medium text-xs text-gray-600 dark:text-slate-400">
                <span x-text="formatMoney(p.current_salary)"></span>
              </td>

              <!-- Compa-Ratio & Position Band Position -->
              <td class="px-3 py-3.5 text-center">
                <template x-if="p.compa_ratio !== null && p.compa_ratio !== undefined">
                  <div class="inline-flex flex-col items-center gap-0.5">
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold"
                          :class="getCompaBadgeClass(p.compa_ratio)">
                      %<span x-text="p.compa_ratio"></span>
                    </span>
                    <span class="text-[9px] font-medium text-gray-400" x-text="getCompaLabel(p.compa_ratio)"></span>
                  </div>
                </template>
                <template x-if="p.compa_ratio === null || p.compa_ratio === undefined">
                  <span class="text-xs text-gray-400">-</span>
                </template>
              </td>

              <!-- Proposed Increase % (Input) -->
              <td class="px-4 py-3.5 text-center">
                <div class="relative inline-flex items-center">
                  <span class="absolute left-2.5 text-xs text-gray-400 font-bold">%</span>
                  <input type="number" step="0.1" min="0" max="200"
                         :disabled="cycleStatus === 'applied' || cycleStatus === 'closed'"
                         x-model.number="p.proposed_increase_percent"
                         @input="onPercentChanged(p)"
                         @change="saveProposalAsync(p)"
                         class="w-24 pl-6 pr-2 py-1.5 rounded-lg border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs font-bold text-center text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
                </div>
              </td>

              <!-- Proposed Increase Amount (Input) -->
              <td class="px-4 py-3.5 text-right">
                <input type="number" step="1" min="0"
                       :disabled="cycleStatus === 'applied' || cycleStatus === 'closed'"
                       x-model.number="p.proposed_increase_amount"
                       @input="onAmountChanged(p)"
                       @change="saveProposalAsync(p)"
                       class="w-28 px-2 py-1.5 rounded-lg border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs font-bold text-right text-emerald-600 dark:text-emerald-400 focus:ring-2 focus:ring-indigo-500">
              </td>

              <!-- Proposed New Salary (Auto) -->
              <td class="px-4 py-3.5 text-right font-bold text-xs text-gray-900 dark:text-white">
                <span x-text="formatMoney(p.proposed_salary)"></span>
                <!-- Approved Salary if different -->
                <template x-if="p.status === 'final_approved' && p.approved_salary && p.approved_salary != p.proposed_salary">
                  <div class="text-[10px] text-emerald-600 font-semibold">
                    <?= __('compensation.approved_salary_label') ?>: <span x-text="formatMoney(p.approved_salary)"></span>
                  </div>
                </template>
              </td>

              <!-- Status Badge -->
              <td class="px-4 py-3.5 text-center">
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold"
                      :class="getStatusBadgeClass(p.status)">
                  <span x-text="getStatusLabel(p.status)"></span>
                </span>
              </td>

              <!-- Actions (Manager Note, Revision Note, Re-submit, Print Letter + HR Action) -->
              <td class="px-5 py-3.5 text-right">
                <div class="flex items-center justify-end gap-1.5">
                  <!-- Note Icon Button -->
                  <button type="button"
                          @click="openNoteModal(p)"
                          :title="p.manager_note || '<?= __('compensation.add_note') ?>'"
                          class="p-1.5 rounded-lg text-gray-400 hover:text-indigo-600 dark:hover:text-indigo-400 hover:bg-gray-100 dark:hover:bg-slate-800 transition"
                          :class="{'text-indigo-600 dark:text-indigo-400': p.manager_note}">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
                    </svg>
                  </button>

                  <!-- Revision Feedback Note Button (when revision requested) -->
                  <button type="button"
                          x-show="p.revision_note"
                          @click="openRevisionNoteModal(p)"
                          title="<?= __('compensation.revision_note_label') ?>"
                          class="p-1.5 rounded-lg text-amber-600 dark:text-amber-400 hover:bg-amber-50 dark:hover:bg-amber-950/40 transition">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                  </button>

                  <!-- Re-submit button (when proposal status is revision_requested) -->
                  <form :action="'<?= url('compensation/' . $cycle['id'] . '/proposals') ?>/' + p.id + '/resubmit'" method="POST"
                        x-show="p.status === 'revision_requested' && cycleStatus !== 'applied' && cycleStatus !== 'closed'"
                        class="inline">
                    <?= csrf_field() ?>
                    <button type="submit"
                            title="<?= __('compensation.btn_resubmit') ?>"
                            class="px-2 py-1 rounded-lg text-xs font-semibold bg-amber-500 hover:bg-amber-600 text-white transition shadow-xs">
                      <?= __('compensation.btn_resubmit') ?>
                    </button>
                  </form>

                  <!-- Salary Increase Letter (for approved proposals) -->
                  <a :href="'<?= url('compensation/' . $cycle['id'] . '/proposals') ?>/' + p.id + '/letter'"
                     target="_blank"
                     x-show="p.status === 'final_approved' || cycleStatus === 'applied'"
                     title="<?= __('compensation.btn_letter') ?>"
                     class="p-1.5 rounded-lg text-emerald-600 dark:text-emerald-400 hover:bg-emerald-50 dark:hover:bg-emerald-950/40 transition">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                  </a>

                  <!-- HR Approval Modal Trigger -->
                  <?php if ($isHRAdmin): ?>
                  <button type="button"
                          @click="openApprovalModal(p)"
                          title="<?= __('compensation.btn_manage_approval') ?>"
                          class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-gray-100 hover:bg-gray-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-gray-700 dark:text-slate-200 transition">
                    <?= __('compensation.btn_review') ?>
                  </button>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
          </template>

          <template x-if="filteredProposals.length === 0">
            <tr>
              <td colspan="10" class="px-6 py-12 text-center text-gray-400 dark:text-slate-500 text-xs">
                <?= __('compensation.no_proposals_match_filters') ?>
              </td>
            </tr>
          </template>
        </tbody>
      </table>
    </div>
  </div>

  <!-- ==================== NOTE MODAL ==================== -->
  <!-- STRICT RULE: bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4 -->
  <div x-show="noteModalOpen"
       x-transition:enter="transition ease-out duration-200"
       x-transition:enter-start="opacity-0"
       x-transition:enter-end="opacity-100"
       x-transition:leave="transition ease-in duration-150"
       x-transition:leave-start="opacity-100"
       x-transition:leave-end="opacity-0"
       class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4"
       style="display: none;">
    <div @click.away="noteModalOpen = false"
         class="relative w-full max-w-md bg-white dark:bg-slate-900 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-800 p-6 space-y-4 my-8">
      
      <div class="flex items-center justify-between pb-2 border-b border-gray-100 dark:border-slate-800">
        <h3 class="text-sm font-bold text-gray-900 dark:text-white flex items-center gap-2">
          <svg class="w-4 h-4 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
          </svg>
          <span x-text="activeProposal ? activeProposal.first_name + ' ' + activeProposal.last_name : ''"></span>
        </h3>
        <button type="button" @click="noteModalOpen = false" class="text-gray-400 hover:text-gray-600">
          <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
        </button>
      </div>

      <div>
        <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1.5"><?= __('compensation.col_manager_note') ?></label>
        <textarea x-model="modalNote" rows="4" placeholder="<?= __('compensation.manager_note_placeholder') ?>"
                  class="w-full px-3.5 py-2 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500"></textarea>
      </div>

      <div class="flex items-center justify-end gap-3 pt-3 border-t border-gray-100 dark:border-slate-800">
        <button type="button" @click="noteModalOpen = false"
                class="px-4 py-2 rounded-xl text-xs font-semibold bg-gray-100 hover:bg-gray-200 dark:bg-slate-800 text-gray-700 dark:text-slate-300">
          <?= __('general.cancel') ?>
        </button>
        <button type="button" @click="saveModalNote()"
                class="px-4 py-2 rounded-xl text-xs font-semibold bg-indigo-600 hover:bg-indigo-700 text-white">
          <?= __('general.save_changes') ?>
        </button>
      </div>
    </div>
  </div>

  <!-- ==================== HR APPROVAL / ADJUSTMENT MODAL ==================== -->
  <!-- STRICT RULE: bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4 -->
  <div x-show="approvalModalOpen"
       x-transition:enter="transition ease-out duration-200"
       x-transition:enter-start="opacity-0"
       x-transition:enter-end="opacity-100"
       x-transition:leave="transition ease-in duration-150"
       x-transition:leave-start="opacity-100"
       x-transition:leave-end="opacity-0"
       class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4"
       style="display: none;">
    <div @click.away="approvalModalOpen = false"
         class="relative w-full max-w-lg bg-white dark:bg-slate-900 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-800 p-6 space-y-5 my-8">

      <!-- Header -->
      <div class="flex items-center justify-between pb-3 border-b border-gray-100 dark:border-slate-800">
        <div class="flex items-center gap-3">
          <div class="w-9 h-9 rounded-xl bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 flex items-center justify-center font-bold">
            ✓
          </div>
          <div>
            <h3 class="text-base font-bold text-gray-900 dark:text-white"><?= __('compensation.modal_approval_title') ?></h3>
            <p class="text-xs text-gray-500" x-text="activeProposal ? activeProposal.first_name + ' ' + activeProposal.last_name + ' (' + (activeProposal.department_name || '') + ')' : ''"></p>
          </div>
        </div>
        <button type="button" @click="approvalModalOpen = false" class="text-gray-400 hover:text-gray-600">
          <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
        </button>
      </div>

      <!-- Comparison Summary -->
      <div class="grid grid-cols-2 gap-3 p-3.5 rounded-xl bg-gray-50 dark:bg-slate-800/60 border border-gray-100 dark:border-slate-800 text-xs">
        <div>
          <span class="text-gray-400"><?= __('compensation.col_current_salary') ?>:</span>
          <div class="font-bold text-gray-800 dark:text-white" x-text="activeProposal ? formatMoney(activeProposal.current_salary) : ''"></div>
        </div>
        <div>
          <span class="text-gray-400"><?= __('compensation.col_proposed_salary') ?>:</span>
          <div class="font-bold text-indigo-600 dark:text-indigo-400" x-text="activeProposal ? formatMoney(activeProposal.proposed_salary) : ''"></div>
        </div>
      </div>

      <!-- Action Form -->
      <form :action="'<?= url('compensation/' . $cycle['id'] . '/proposals') ?>/' + (activeProposal ? activeProposal.id : 0) + '/status'" method="POST" class="space-y-4">
        <?= csrf_field() ?>
        
        <!-- Approved Salary Override -->
        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1.5"><?= __('compensation.form_approved_salary') ?></label>
          <input type="number" step="0.01" min="0" name="approved_salary" x-model="modalApprovedSalary"
                 class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm font-bold text-emerald-600 dark:text-emerald-400 focus:ring-2 focus:ring-emerald-500">
        </div>

        <!-- Approver Note -->
        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1.5"><?= __('compensation.form_approver_note') ?></label>
          <textarea name="approver_note" rows="2" placeholder="<?= __('compensation.approver_note_placeholder') ?>"
                    class="w-full px-3.5 py-2 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-gray-900 dark:text-white"></textarea>
        </div>

        <!-- Revision Feedback Note (Used if Revize İste is clicked) -->
        <div>
          <label class="block text-xs font-semibold text-amber-700 dark:text-amber-400 mb-1.5 flex items-center gap-1.5">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <?= __('compensation.revision_note_label') ?>
          </label>
          <textarea name="revision_note" rows="2" placeholder="<?= __('compensation.revision_note_placeholder') ?>"
                    class="w-full px-3.5 py-2 rounded-xl border border-amber-200 dark:border-amber-900/60 bg-amber-50/40 dark:bg-amber-950/20 text-xs text-gray-900 dark:text-white focus:ring-2 focus:ring-amber-500"></textarea>
        </div>

        <div class="flex items-center justify-between pt-4 border-t border-gray-100 dark:border-slate-800">
          <!-- Reject button -->
          <button type="submit" name="action" value="reject"
                  onclick="return confirm('<?= __('compensation.confirm_reject_proposal') ?>')"
                  class="px-3 py-2 rounded-xl text-xs font-semibold text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/40 transition">
            <?= __('compensation.btn_reject_proposal') ?>
          </button>

          <div class="flex items-center gap-2">
            <!-- Request Revision button -->
            <button type="submit" name="action" value="request_revision"
                    class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-amber-500 hover:bg-amber-600 text-white transition shadow-sm">
              <?= __('compensation.btn_request_revision') ?>
            </button>

            <button type="button" @click="approvalModalOpen = false"
                    class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-gray-100 hover:bg-gray-200 dark:bg-slate-800 text-gray-700 dark:text-slate-300">
              <?= __('general.cancel') ?>
            </button>

            <!-- Approve button -->
            <button type="submit" name="action" value="approve"
                    class="px-4 py-2 rounded-xl text-xs font-semibold bg-emerald-600 hover:bg-emerald-700 text-white shadow-md shadow-emerald-600/20 transition">
              <?= __('compensation.btn_approve_proposal') ?>
            </button>
          </div>
        </div>
      </form>

    </div>
  </div>

  <!-- ==================== REVISION NOTE VIEW MODAL ==================== -->
  <!-- STRICT RULE: bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4 -->
  <div x-show="revisionNoteModalOpen"
       x-transition:enter="transition ease-out duration-200"
       x-transition:enter-start="opacity-0"
       x-transition:enter-end="opacity-100"
       x-transition:leave="transition ease-in duration-150"
       x-transition:leave-start="opacity-100"
       x-transition:leave-end="opacity-0"
       class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4"
       style="display: none;">
    <div @click.away="revisionNoteModalOpen = false"
         class="relative w-full max-w-md bg-white dark:bg-slate-900 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-800 p-6 space-y-4 my-8">
      
      <div class="flex items-center justify-between pb-2 border-b border-gray-100 dark:border-slate-800">
        <h3 class="text-sm font-bold text-gray-900 dark:text-white flex items-center gap-2">
          <svg class="w-4 h-4 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
          </svg>
          <?= __('compensation.modal_revision_title') ?>
        </h3>
        <button type="button" @click="revisionNoteModalOpen = false" class="text-gray-400 hover:text-gray-600">
          <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
        </button>
      </div>

      <div>
        <div class="text-xs text-gray-500 dark:text-slate-400 mb-1" x-text="activeProposal ? activeProposal.first_name + ' ' + activeProposal.last_name : ''"></div>
        <div class="p-3.5 rounded-xl bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-900/50 text-xs text-amber-900 dark:text-amber-200 leading-relaxed whitespace-pre-line font-medium"
             x-text="activeRevisionNote"></div>
      </div>

      <div class="flex items-center justify-end pt-3 border-t border-gray-100 dark:border-slate-800">
        <button type="button" @click="revisionNoteModalOpen = false"
                class="px-4 py-2 rounded-xl text-xs font-semibold bg-gray-100 hover:bg-gray-200 dark:bg-slate-800 text-gray-700 dark:text-slate-300">
          <?= __('general.close') ?>
        </button>
      </div>
    </div>
  </div>

</div>

<script>
function compensationWorkspace() {
  const initialProposals = <?= json_encode($proposals, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
  
  return {
    cycleId: <?= (int)$cycle['id'] ?>,
    cycleStatus: '<?= e($cycle['status']) ?>',
    proposals: initialProposals.map(p => ({
      ...p,
      current_salary: parseFloat(p.current_salary || 0),
      proposed_increase_percent: parseFloat(p.proposed_increase_percent || 0),
      proposed_increase_amount: parseFloat(p.proposed_increase_amount || 0),
      proposed_salary: parseFloat(p.proposed_salary || p.current_salary || 0),
      approved_salary: p.approved_salary ? parseFloat(p.approved_salary) : null,
      merit_guideline_percent: parseFloat(p.merit_guideline_percent || 0),
      compa_ratio: (p.compa_ratio !== null && p.compa_ratio !== undefined) ? parseFloat(p.compa_ratio) : null,
      new_compa_ratio: (p.new_compa_ratio !== null && p.new_compa_ratio !== undefined) ? parseFloat(p.new_compa_ratio) : null,
      revision_note: p.revision_note || '',
    })),
    searchQuery: '',
    selectedDepartment: '<?= $selectedDept ? (int)$selectedDept : '' ?>',
    selectedStatus: '',
    isSaving: false,
    lastSaved: false,

    // Modal state
    noteModalOpen: false,
    approvalModalOpen: false,
    revisionNoteModalOpen: false,
    activeProposal: null,
    modalNote: '',
    modalApprovedSalary: 0,
    activeRevisionNote: '',

    get filteredProposals() {
      return this.proposals.filter(p => {
        // Department filter
        if (this.selectedDepartment && p.department_id != this.selectedDepartment) {
          return false;
        }
        // Status filter
        if (this.selectedStatus && p.status !== this.selectedStatus) {
          return false;
        }
        // Search
        if (this.searchQuery.trim() !== '') {
          const q = this.searchQuery.toLowerCase();
          const fullName = (p.first_name + ' ' + p.last_name).toLowerCase();
          const code = (p.employee_code || '').toLowerCase();
          if (!fullName.includes(q) && !code.includes(q)) {
            return false;
          }
        }
        return true;
      });
    },

    get summary() {
      let currentPayroll = 0;
      let proposedPayroll = 0;
      let totalIncrease = 0;

      for (const p of this.proposals) {
        currentPayroll += p.current_salary;
        proposedPayroll += p.proposed_salary;
        totalIncrease += p.proposed_increase_amount;
      }

      const overallPercent = currentPayroll > 0 ? (totalIncrease / currentPayroll) * 100 : 0;

      return {
        currentPayroll,
        proposedPayroll,
        totalIncrease,
        overallPercent
      };
    },

    onPercentChanged(p) {
      const pct = parseFloat(p.proposed_increase_percent) || 0;
      p.proposed_increase_amount = Math.round((p.current_salary * pct) / 100);
      p.proposed_salary = p.current_salary + p.proposed_increase_amount;
    },

    onAmountChanged(p) {
      const amt = parseFloat(p.proposed_increase_amount) || 0;
      p.proposed_salary = p.current_salary + amt;
      p.proposed_increase_percent = p.current_salary > 0 ? parseFloat(((amt / p.current_salary) * 100).toFixed(2)) : 0;
    },

    async saveProposalAsync(p) {
      this.isSaving = true;
      this.lastSaved = false;

      try {
        const res = await fetch('<?= url('compensation/' . $cycle['id'] . '/proposals/save') ?>', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
          },
          body: JSON.stringify({
            proposal_id: p.id,
            proposed_increase_percent: p.proposed_increase_percent,
            proposed_increase_amount: p.proposed_increase_amount,
            proposed_salary: p.proposed_salary,
            manager_note: p.manager_note
          })
        });

        const data = await res.json();
        if (data.success) {
          this.lastSaved = true;
          setTimeout(() => { this.lastSaved = false; }, 3000);
        }
      } catch (err) {
        console.error('Save failed', err);
      } finally {
        this.isSaving = false;
      }
    },

    openNoteModal(p) {
      this.activeProposal = p;
      this.modalNote = p.manager_note || '';
      this.noteModalOpen = true;
    },

    async saveModalNote() {
      if (!this.activeProposal) return;
      this.activeProposal.manager_note = this.modalNote;
      await this.saveProposalAsync(this.activeProposal);
      this.noteModalOpen = false;
    },

    openApprovalModal(p) {
      this.activeProposal = p;
      this.modalApprovedSalary = p.approved_salary || p.proposed_salary;
      this.approvalModalOpen = true;
    },

    openRevisionNoteModal(p) {
      this.activeProposal = p;
      this.activeRevisionNote = p.revision_note || '';
      this.revisionNoteModalOpen = true;
    },

    formatMoney(val) {
      return (parseFloat(val) || 0).toLocaleString('tr-TR', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
      });
    },

    getPerfClass(score) {
      const s = parseFloat(score);
      if (s >= 4.5) return 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300';
      if (s >= 3.5) return 'bg-blue-50 text-blue-700 dark:bg-blue-950/40 dark:text-blue-300';
      if (s >= 2.5) return 'bg-amber-50 text-amber-700 dark:bg-amber-950/40 dark:text-amber-300';
      return 'bg-rose-50 text-rose-700 dark:bg-rose-950/40 dark:text-rose-300';
    },

    getCompaBadgeClass(ratio) {
      const r = parseFloat(ratio);
      if (r < 80) return 'bg-amber-100 text-amber-700 dark:bg-amber-950/40 dark:text-amber-300';
      if (r > 120) return 'bg-purple-100 text-purple-700 dark:bg-purple-950/40 dark:text-purple-300';
      return 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300';
    },

    getCompaLabel(ratio) {
      const r = parseFloat(ratio);
      if (r < 80) return '<?= __('compensation.compa_below') ?>';
      if (r > 120) return '<?= __('compensation.compa_above') ?>';
      return '<?= __('compensation.compa_in_range') ?>';
    },

    getStatusBadgeClass(status) {
      const map = {
        'draft': 'bg-gray-100 text-gray-700 dark:bg-slate-800 dark:text-slate-300',
        'submitted': 'bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300',
        'revision_requested': 'bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300',
        'manager_approved': 'bg-indigo-100 text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-300',
        'hr_approved': 'bg-purple-100 text-purple-700 dark:bg-purple-900/40 dark:text-purple-300',
        'final_approved': 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300',
        'rejected': 'bg-rose-100 text-rose-700 dark:bg-rose-900/40 dark:text-rose-300'
      };
      return map[status] || 'bg-gray-100 text-gray-700';
    },

    getStatusLabel(status) {
      const map = {
        'draft': '<?= __('compensation.status_draft') ?>',
        'submitted': '<?= __('compensation.status_submitted') ?>',
        'revision_requested': '<?= __('compensation.status_revision_requested') ?>',
        'manager_approved': '<?= __('compensation.status_manager_approved') ?>',
        'hr_approved': '<?= __('compensation.status_hr_approved') ?>',
        'final_approved': '<?= __('compensation.status_approved') ?>',
        'rejected': '<?= __('compensation.status_rejected') ?>'
      };
      return map[status] || status;
    }
  };
}
</script>
