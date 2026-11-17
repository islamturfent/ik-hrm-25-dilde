<?php
/**
 * Compensation Review & Planning Cycles - Index View
 * HR Management System
 */
$pageTitle = __('compensation.title');
?>

<div class="space-y-6" x-data="{
  createModalOpen: false,
  editModalOpen: false,
  editCycle: {
    id: '',
    name: '',
    cycle_type: 'annual',
    start_date: '',
    end_date: '',
    effective_date: '',
    budget_type: 'percentage',
    budget_value: 0,
    currency: 'TRY',
    status: 'active',
    notes: ''
  },
  openEditModal(cycle) {
    this.editCycle = {
      id: cycle.id,
      name: cycle.name,
      cycle_type: cycle.cycle_type,
      start_date: cycle.start_date,
      end_date: cycle.end_date,
      effective_date: cycle.effective_date,
      budget_type: cycle.budget_type,
      budget_value: cycle.budget_value,
      currency: cycle.currency || 'TRY',
      status: cycle.status,
      notes: cycle.notes || ''
    };
    this.editModalOpen = true;
  }
}">

  <!-- Header Banner -->
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-indigo-600 to-violet-500 flex items-center justify-center text-white shadow-lg shadow-indigo-500/20">
          <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
        </div>
        <div>
          <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white"><?= __('compensation.title') ?></h1>
          <p class="text-sm text-gray-500 dark:text-slate-400"><?= __('compensation.subtitle') ?></p>
        </div>
      </div>
    </div>

    <?php if (!$isManager): ?>
    <div class="flex items-center gap-3">
      <button type="button"
              @click="createModalOpen = true"
              class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-md shadow-indigo-600/20 transition">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        <?= __('compensation.btn_create_cycle') ?>
      </button>
    </div>
    <?php endif; ?>
  </div>

  <!-- KPI Overview Cards -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <!-- Active Cycles -->
    <div class="p-5 rounded-2xl bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 shadow-xs flex items-center gap-4">
      <div class="w-12 h-12 rounded-xl bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
        </svg>
      </div>
      <div>
        <div class="text-xs font-medium text-gray-500 dark:text-slate-400"><?= __('compensation.kpi_active_cycles') ?></div>
        <div class="text-2xl font-bold text-gray-900 dark:text-white mt-0.5"><?= number_format($activeCyclesCount) ?></div>
      </div>
    </div>

    <!-- Total Employees in Review -->
    <div class="p-5 rounded-2xl bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 shadow-xs flex items-center gap-4">
      <div class="w-12 h-12 rounded-xl bg-violet-50 dark:bg-violet-900/30 text-violet-600 dark:text-violet-400 flex items-center justify-center shrink-0">
        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
        </svg>
      </div>
      <div>
        <div class="text-xs font-medium text-gray-500 dark:text-slate-400"><?= __('compensation.kpi_reviewed_employees') ?></div>
        <div class="text-2xl font-bold text-gray-900 dark:text-white mt-0.5"><?= number_format($totalReviewedEmployees) ?></div>
      </div>
    </div>

    <!-- Total Proposed Increases -->
    <div class="p-5 rounded-2xl bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 shadow-xs flex items-center gap-4">
      <div class="w-12 h-12 rounded-xl bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
        </svg>
      </div>
      <div>
        <div class="text-xs font-medium text-gray-500 dark:text-slate-400"><?= __('compensation.kpi_total_proposed_increase') ?></div>
        <div class="text-2xl font-bold text-emerald-600 dark:text-emerald-400 mt-0.5">
          +<?= number_format($totalProposedIncrease, 2, ',', '.') ?>
        </div>
      </div>
    </div>

    <!-- Total Allocated Budget -->
    <div class="p-5 rounded-2xl bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 shadow-xs flex items-center gap-4">
      <div class="w-12 h-12 rounded-xl bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3" />
        </svg>
      </div>
      <div>
        <div class="text-xs font-medium text-gray-500 dark:text-slate-400"><?= __('compensation.kpi_total_budget') ?></div>
        <div class="text-2xl font-bold text-gray-900 dark:text-white mt-0.5">
          <?= number_format($totalAllocatedBudget, 2, ',', '.') ?>
        </div>
      </div>
    </div>
  </div>

  <!-- Cycles Table Card -->
  <div class="rounded-2xl bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 shadow-xs overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 dark:border-slate-800 flex items-center justify-between">
      <div class="flex items-center gap-2">
        <h2 class="text-base font-bold text-gray-900 dark:text-white"><?= __('compensation.cycles_list_title') ?></h2>
        <span class="text-xs px-2.5 py-0.5 rounded-full font-semibold bg-gray-100 dark:bg-slate-800 text-gray-600 dark:text-slate-300">
          <?= count($cycles) ?>
        </span>
      </div>
    </div>

    <div class="overflow-x-auto">
      <table class="min-w-full divide-y divide-gray-200 dark:divide-slate-800 text-left text-sm">
        <thead class="bg-gray-50/75 dark:bg-slate-800/40 text-xs font-semibold uppercase text-gray-500 dark:text-slate-400">
          <tr>
            <th class="px-6 py-3.5"><?= __('compensation.col_cycle_name') ?></th>
            <th class="px-6 py-3.5"><?= __('compensation.col_cycle_type') ?></th>
            <th class="px-6 py-3.5"><?= __('compensation.col_period_effective') ?></th>
            <th class="px-6 py-3.5"><?= __('compensation.col_budget') ?></th>
            <th class="px-6 py-3.5"><?= __('compensation.col_proposals_stats') ?></th>
            <th class="px-6 py-3.5"><?= __('compensation.col_status') ?></th>
            <th class="px-6 py-3.5 text-right"><?= __('compensation.col_actions') ?></th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-slate-800">
          <?php if (empty($cycles)): ?>
          <tr>
            <td colspan="7" class="px-6 py-12 text-center text-gray-400 dark:text-slate-500">
              <svg class="w-12 h-12 mx-auto mb-3 opacity-40" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
              </svg>
              <div class="font-medium"><?= __('compensation.empty_cycles') ?></div>
              <p class="text-xs mt-1 text-gray-400"><?= __('compensation.empty_cycles_hint') ?></p>
            </td>
          </tr>
          <?php else: ?>
            <?php foreach ($cycles as $c): ?>
            <tr class="hover:bg-gray-50/50 dark:hover:bg-slate-800/30 transition">
              <!-- Name & notes -->
              <td class="px-6 py-4">
                <a href="<?= url('compensation/' . $c['id']) ?>" class="font-semibold text-gray-900 dark:text-white hover:text-indigo-600 dark:hover:text-indigo-400 transition">
                  <?= e($c['name']) ?>
                </a>
                <?php if (!empty($c['notes'])): ?>
                <div class="text-xs text-gray-400 dark:text-slate-500 mt-0.5 line-clamp-1"><?= e($c['notes']) ?></div>
                <?php endif; ?>
              </td>

              <!-- Cycle Type -->
              <td class="px-6 py-4">
                <?php
                $typeLabels = [
                  'annual'         => ['class' => 'bg-blue-50 text-blue-700 dark:bg-blue-950/40 dark:text-blue-300 border-blue-200 dark:border-blue-900', 'text' => __('compensation.type_annual')],
                  'merit'          => ['class' => 'bg-purple-50 text-purple-700 dark:bg-purple-950/40 dark:text-purple-300 border-purple-200 dark:border-purple-900', 'text' => __('compensation.type_merit')],
                  'mid_year'       => ['class' => 'bg-amber-50 text-amber-700 dark:bg-amber-950/40 dark:text-amber-300 border-amber-200 dark:border-amber-900', 'text' => __('compensation.type_mid_year')],
                  'promotion'      => ['class' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300 border-emerald-200 dark:border-emerald-900', 'text' => __('compensation.type_promotion')],
                  'cost_of_living' => ['class' => 'bg-rose-50 text-rose-700 dark:bg-rose-950/40 dark:text-rose-300 border-rose-200 dark:border-rose-900', 'text' => __('compensation.type_cost_of_living')],
                ];
                $typeConf = $typeLabels[$c['cycle_type']] ?? ['class' => 'bg-gray-50 text-gray-700 border-gray-200', 'text' => $c['cycle_type']];
                ?>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold border <?= $typeConf['class'] ?>">
                  <?= $typeConf['text'] ?>
                </span>
              </td>

              <!-- Period & Effective Date -->
              <td class="px-6 py-4">
                <div class="text-xs font-medium text-gray-700 dark:text-slate-300">
                  <?= e($c['start_date']) ?> → <?= e($c['end_date']) ?>
                </div>
                <div class="text-[11px] text-gray-400 dark:text-slate-500 mt-0.5">
                  <?= __('compensation.effective_label') ?>: <span class="font-semibold text-gray-600 dark:text-slate-400"><?= e($c['effective_date']) ?></span>
                </div>
              </td>

              <!-- Budget -->
              <td class="px-6 py-4">
                <?php if ($c['budget_type'] === 'percentage'): ?>
                <div class="text-xs font-bold text-gray-900 dark:text-white">
                  %<?= number_format((float)$c['budget_value'], 2, ',', '.') ?>
                </div>
                <div class="text-[11px] text-gray-400 dark:text-slate-500"><?= __('compensation.budget_type_percentage') ?></div>
                <?php else: ?>
                <div class="text-xs font-bold text-gray-900 dark:text-white">
                  <?= number_format((float)$c['budget_value'], 2, ',', '.') ?> <?= e($c['currency'] ?: 'TRY') ?>
                </div>
                <div class="text-[11px] text-gray-400 dark:text-slate-500"><?= __('compensation.budget_type_fixed_amount') ?></div>
                <?php endif; ?>
              </td>

              <!-- Proposals Stats -->
              <td class="px-6 py-4">
                <div class="flex items-center gap-2">
                  <span class="text-xs font-bold text-gray-900 dark:text-white"><?= (int)$c['total_proposals'] ?> <?= __('compensation.employees_count') ?></span>
                </div>
                <div class="text-[11px] text-emerald-600 dark:text-emerald-400 font-semibold mt-0.5">
                  +<?= number_format((float)$c['total_proposed_increase'], 2, ',', '.') ?> <?= e($c['currency'] ?: 'TRY') ?>
                </div>
              </td>

              <!-- Status -->
              <td class="px-6 py-4">
                <?php
                $statusBadges = [
                  'draft'        => ['class' => 'bg-gray-100 text-gray-700 dark:bg-slate-800 dark:text-slate-300', 'text' => __('compensation.status_draft')],
                  'active'       => ['class' => 'bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300', 'text' => __('compensation.status_active')],
                  'under_review' => ['class' => 'bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300', 'text' => __('compensation.status_under_review')],
                  'approved'     => ['class' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300', 'text' => __('compensation.status_approved')],
                  'applied'      => ['class' => 'bg-violet-100 text-violet-700 dark:bg-violet-900/40 dark:text-violet-300', 'text' => __('compensation.status_applied')],
                  'closed'       => ['class' => 'bg-slate-200 text-slate-800 dark:bg-slate-700 dark:text-slate-300', 'text' => __('compensation.status_closed')],
                ];
                $badge = $statusBadges[$c['status']] ?? ['class' => 'bg-gray-100 text-gray-700', 'text' => $c['status']];
                ?>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold <?= $badge['class'] ?>">
                  <?= $badge['text'] ?>
                </span>
              </td>

              <!-- Actions -->
              <td class="px-6 py-4 text-right">
                <div class="flex items-center justify-end gap-2">
                  <a href="<?= url('compensation/' . $c['id']) ?>"
                     class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-gray-100 hover:bg-gray-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-gray-700 dark:text-slate-200 transition">
                    <?= __('compensation.btn_workspace') ?>
                  </a>

                  <?php if (!$isManager): ?>
                  <button type="button"
                          @click="openEditModal(<?= htmlspecialchars(json_encode($c), ENT_QUOTES, 'UTF-8') ?>)"
                          class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 dark:hover:text-slate-200 hover:bg-gray-100 dark:hover:bg-slate-800 transition">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                    </svg>
                  </button>

                  <a href="<?= url('compensation/' . $c['id'] . '/export') ?>"
                     title="<?= __('compensation.btn_export_csv') ?>"
                     class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 dark:hover:text-slate-200 hover:bg-gray-100 dark:hover:bg-slate-800 transition">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                  </a>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- ==================== CREATE CYCLE MODAL ==================== -->
  <!-- STRICT RULE: bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4 -->
  <div x-show="createModalOpen"
       x-transition:enter="transition ease-out duration-200"
       x-transition:enter-start="opacity-0"
       x-transition:enter-end="opacity-100"
       x-transition:leave="transition ease-in duration-150"
       x-transition:leave-start="opacity-100"
       x-transition:leave-end="opacity-0"
       class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4"
       style="display: none;">
    <div @click.away="createModalOpen = false"
         class="relative w-full max-w-xl bg-white dark:bg-slate-900 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-800 p-6 space-y-5 my-8">

      <!-- Header -->
      <div class="flex items-center justify-between pb-3 border-b border-gray-100 dark:border-slate-800">
        <div class="flex items-center gap-3">
          <div class="w-9 h-9 rounded-xl bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 flex items-center justify-center">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
          </div>
          <div>
            <h3 class="text-base font-bold text-gray-900 dark:text-white"><?= __('compensation.modal_create_title') ?></h3>
            <p class="text-xs text-gray-500 dark:text-slate-400"><?= __('compensation.modal_create_desc') ?></p>
          </div>
        </div>
        <button type="button" @click="createModalOpen = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-slate-200">
          <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
        </button>
      </div>

      <!-- Form -->
      <form action="<?= url('compensation/create') ?>" method="POST" class="space-y-4">
        <?= csrf_field() ?>

        <!-- Cycle Name -->
        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1.5"><?= __('compensation.form_name') ?> *</label>
          <input type="text" name="name" required placeholder="<?= __('compensation.form_name_placeholder') ?>"
                 class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
        </div>

        <!-- Cycle Type & Currency -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1.5"><?= __('compensation.form_type') ?> *</label>
            <select name="cycle_type" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
              <option value="annual"><?= __('compensation.type_annual') ?></option>
              <option value="merit"><?= __('compensation.type_merit') ?></option>
              <option value="mid_year"><?= __('compensation.type_mid_year') ?></option>
              <option value="promotion"><?= __('compensation.type_promotion') ?></option>
              <option value="cost_of_living"><?= __('compensation.type_cost_of_living') ?></option>
            </select>
          </div>

          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1.5"><?= __('compensation.form_currency') ?></label>
            <select name="currency"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
              <option value="TRY">TRY (₺)</option>
              <option value="USD">USD ($)</option>
              <option value="EUR">EUR (€)</option>
              <option value="GBP">GBP (£)</option>
            </select>
          </div>
        </div>

        <!-- Dates (Start, End, Effective) -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1.5"><?= __('compensation.form_start_date') ?> *</label>
            <input type="date" name="start_date" required value="<?= date('Y-m-01') ?>"
                   class="w-full px-3 py-2 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
          </div>
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1.5"><?= __('compensation.form_end_date') ?> *</label>
            <input type="date" name="end_date" required value="<?= date('Y-m-t') ?>"
                   class="w-full px-3 py-2 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
          </div>
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1.5"><?= __('compensation.form_effective_date') ?> *</label>
            <input type="date" name="effective_date" required value="<?= date('Y-m-01', strtotime('+1 month')) ?>"
                   class="w-full px-3 py-2 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
          </div>
        </div>

        <!-- Budget Type & Budget Value -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1.5"><?= __('compensation.form_budget_type') ?></label>
            <select name="budget_type"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
              <option value="percentage"><?= __('compensation.budget_type_percentage') ?> (%)</option>
              <option value="fixed_amount"><?= __('compensation.budget_type_fixed_amount') ?></option>
            </select>
          </div>

          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1.5"><?= __('compensation.form_budget_value') ?></label>
            <input type="number" step="0.01" min="0" name="budget_value" placeholder="e.g. 15.00 or 500000"
                   class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
          </div>
        </div>

        <!-- Notes -->
        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1.5"><?= __('compensation.form_notes') ?></label>
          <textarea name="notes" rows="2" placeholder="<?= __('compensation.form_notes_placeholder') ?>"
                    class="w-full px-3.5 py-2 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500"></textarea>
        </div>

        <div class="p-3 rounded-xl bg-blue-50 dark:bg-blue-900/20 text-blue-800 dark:text-blue-300 text-xs flex items-center gap-2">
          <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          <span><?= __('compensation.cycle_autopopulate_hint') ?></span>
        </div>

        <!-- Modal Actions -->
        <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100 dark:border-slate-800">
          <button type="button" @click="createModalOpen = false"
                  class="px-4 py-2.5 rounded-xl text-xs font-semibold bg-gray-100 hover:bg-gray-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-gray-700 dark:text-slate-300 transition">
            <?= __('general.cancel') ?>
          </button>
          <button type="submit"
                  class="px-5 py-2.5 rounded-xl text-xs font-semibold bg-indigo-600 hover:bg-indigo-700 text-white shadow-md shadow-indigo-600/20 transition">
            <?= __('compensation.btn_create_cycle') ?>
          </button>
        </div>
      </form>

    </div>
  </div>

  <!-- ==================== EDIT CYCLE MODAL ==================== -->
  <div x-show="editModalOpen"
       x-transition:enter="transition ease-out duration-200"
       x-transition:enter-start="opacity-0"
       x-transition:enter-end="opacity-100"
       x-transition:leave="transition ease-in duration-150"
       x-transition:leave-start="opacity-100"
       x-transition:leave-end="opacity-0"
       class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4"
       style="display: none;">
    <div @click.away="editModalOpen = false"
         class="relative w-full max-w-xl bg-white dark:bg-slate-900 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-800 p-6 space-y-5 my-8">

      <!-- Header -->
      <div class="flex items-center justify-between pb-3 border-b border-gray-100 dark:border-slate-800">
        <div class="flex items-center gap-3">
          <div class="w-9 h-9 rounded-xl bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 flex items-center justify-center">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
            </svg>
          </div>
          <div>
            <h3 class="text-base font-bold text-gray-900 dark:text-white"><?= __('compensation.modal_edit_title') ?></h3>
            <p class="text-xs text-gray-500 dark:text-slate-400"><?= __('compensation.modal_edit_desc') ?></p>
          </div>
        </div>
        <button type="button" @click="editModalOpen = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-slate-200">
          <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
        </button>
      </div>

      <!-- Form -->
      <form :action="'<?= url('compensation') ?>/' + editCycle.id + '/edit'" method="POST" class="space-y-4">
        <?= csrf_field() ?>

        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1.5"><?= __('compensation.form_name') ?> *</label>
          <input type="text" name="name" x-model="editCycle.name" required
                 class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1.5"><?= __('compensation.form_type') ?></label>
            <select name="cycle_type" x-model="editCycle.cycle_type"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-gray-900 dark:text-white">
              <option value="annual"><?= __('compensation.type_annual') ?></option>
              <option value="merit"><?= __('compensation.type_merit') ?></option>
              <option value="mid_year"><?= __('compensation.type_mid_year') ?></option>
              <option value="promotion"><?= __('compensation.type_promotion') ?></option>
              <option value="cost_of_living"><?= __('compensation.type_cost_of_living') ?></option>
            </select>
          </div>

          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1.5"><?= __('compensation.col_status') ?></label>
            <select name="status" x-model="editCycle.status"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-gray-900 dark:text-white">
              <option value="draft"><?= __('compensation.status_draft') ?></option>
              <option value="active"><?= __('compensation.status_active') ?></option>
              <option value="under_review"><?= __('compensation.status_under_review') ?></option>
              <option value="approved"><?= __('compensation.status_approved') ?></option>
              <option value="applied"><?= __('compensation.status_applied') ?></option>
              <option value="closed"><?= __('compensation.status_closed') ?></option>
            </select>
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1.5"><?= __('compensation.form_start_date') ?></label>
            <input type="date" name="start_date" x-model="editCycle.start_date"
                   class="w-full px-3 py-2 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-gray-900 dark:text-white">
          </div>
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1.5"><?= __('compensation.form_end_date') ?></label>
            <input type="date" name="end_date" x-model="editCycle.end_date"
                   class="w-full px-3 py-2 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-gray-900 dark:text-white">
          </div>
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1.5"><?= __('compensation.form_effective_date') ?></label>
            <input type="date" name="effective_date" x-model="editCycle.effective_date"
                   class="w-full px-3 py-2 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-gray-900 dark:text-white">
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1.5"><?= __('compensation.form_budget_type') ?></label>
            <select name="budget_type" x-model="editCycle.budget_type"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-gray-900 dark:text-white">
              <option value="percentage"><?= __('compensation.budget_type_percentage') ?> (%)</option>
              <option value="fixed_amount"><?= __('compensation.budget_type_fixed_amount') ?></option>
            </select>
          </div>

          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1.5"><?= __('compensation.form_budget_value') ?></label>
            <input type="number" step="0.01" min="0" name="budget_value" x-model="editCycle.budget_value"
                   class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-gray-900 dark:text-white">
          </div>
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1.5"><?= __('compensation.form_notes') ?></label>
          <textarea name="notes" rows="2" x-model="editCycle.notes"
                    class="w-full px-3.5 py-2 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-gray-900 dark:text-white"></textarea>
        </div>

        <!-- Modal Actions -->
        <div class="flex items-center justify-between pt-4 border-t border-gray-100 dark:border-slate-800">
          <!-- Delete button -->
          <button type="submit"
                  :formaction="'<?= url('compensation') ?>/' + editCycle.id + '/delete'"
                  onclick="return confirm('<?= __('compensation.confirm_delete_cycle') ?>')"
                  class="px-3 py-2 rounded-xl text-xs font-semibold text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/40 transition">
            <?= __('compensation.btn_delete_cycle') ?>
          </button>

          <div class="flex items-center gap-3">
            <button type="button" @click="editModalOpen = false"
                    class="px-4 py-2.5 rounded-xl text-xs font-semibold bg-gray-100 hover:bg-gray-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-gray-700 dark:text-slate-300 transition">
              <?= __('general.cancel') ?>
            </button>
            <button type="submit"
                    class="px-5 py-2.5 rounded-xl text-xs font-semibold bg-blue-600 hover:bg-blue-700 text-white shadow-md shadow-blue-600/20 transition">
              <?= __('general.save_changes') ?>
            </button>
          </div>
        </div>
      </form>

    </div>
  </div>

</div>
