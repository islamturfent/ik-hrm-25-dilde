<div class="space-y-6">
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm">
    <div class="flex items-center gap-4">
      <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400">
        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
        </svg>
      </div>
      <div>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= __('payroll.title') ?></h1>
        <p class="text-xs sm:text-sm text-gray-500 dark:text-slate-400 mt-0.5"><?= __('payroll.subtitle') ?></p>
      </div>
    </div>
    
    <div class="flex items-center gap-3 flex-wrap">
      <!-- Simulator Link -->
      <a href="<?= url('payroll/simulator') ?>" class="inline-flex items-center gap-2 rounded-xl border border-indigo-200 dark:border-indigo-800 bg-indigo-50 dark:bg-indigo-950/40 px-4 py-2.5 text-sm font-semibold text-indigo-700 dark:text-indigo-300 hover:bg-indigo-100 dark:hover:bg-indigo-900/60 transition shadow-sm">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
        </svg>
        <?= __('payroll.simulator_title') ?>
      </a>

      <!-- Create Period -->
      <a href="<?= url('payroll/create') ?>" class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 transition">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        <?= __('payroll.create_period') ?>
      </a>
    </div>
  </div>

  <div class="overflow-hidden rounded-2xl bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 shadow-sm">
    <div class="overflow-x-auto">
      <table class="min-w-full divide-y divide-gray-200 dark:divide-slate-800 text-left text-sm">
        <thead class="bg-gray-50 dark:bg-slate-800/60 text-xs font-semibold uppercase tracking-wider text-gray-500">
          <tr>
            <th class="py-3.5 pl-6 pr-3"><?= __('payroll.period') ?></th>
            <th class="px-3 py-3.5"><?= __('payroll.cycle') ?></th>
            <th class="px-3 py-3.5"><?= __('payroll.employees_included') ?></th>
            <th class="px-3 py-3.5"><?= __('payroll.total_gross') ?></th>
            <th class="px-3 py-3.5"><?= __('payroll.total_net_payout') ?></th>
            <th class="px-3 py-3.5"><?= __('payroll.total_employer_cost') ?></th>
            <th class="px-3 py-3.5"><?= __('general.status') ?></th>
            <th class="relative py-3.5 pl-3 pr-6 text-right"><?= __('general.actions') ?></th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-slate-800 text-gray-700 dark:text-slate-300">
          <?php if (empty($periods)): ?>
            <tr><td colspan="8" class="py-12 text-center text-gray-400"><?= __('payroll.no_periods_yet') ?></td></tr>
          <?php else: ?>
            <?php foreach ($periods as $p): ?>
              <tr class="hover:bg-gray-50 dark:hover:bg-slate-800/60 transition">
                <td class="whitespace-nowrap py-4 pl-6 pr-3 font-bold text-gray-900 dark:text-white">
                  <?= e(format_payroll_period_name($p)) ?>
                </td>
                <td class="whitespace-nowrap px-3 py-4 text-xs text-gray-500">
                  <?= __('payroll.month_' . (int)$p['month']) ?? date('F', mktime(0, 0, 0, $p['month'], 1)) ?> <?= e($p['year']) ?>
                </td>
                <td class="whitespace-nowrap px-3 py-4 font-semibold text-gray-700 dark:text-slate-300">
                  <span class="inline-flex items-center gap-1.5 rounded-lg bg-gray-100 dark:bg-slate-800 px-2.5 py-1 text-xs font-medium text-gray-700 dark:text-slate-300">
                    <svg class="h-3.5 w-3.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    <?= e($p['item_count']) ?> <?= __('general.staff') ?>
                  </span>
                </td>
                <td class="whitespace-nowrap px-3 py-4 font-semibold text-slate-800 dark:text-slate-200">
                  <?= number_format((float) ($p['total_gross'] ?? 0), 2, ',', '.') ?> ₺
                </td>
                <td class="whitespace-nowrap px-3 py-4 font-bold text-emerald-600 dark:text-emerald-400">
                  <?= number_format((float) $p['total_net'], 2, ',', '.') ?> ₺
                </td>
                <td class="whitespace-nowrap px-3 py-4 font-semibold text-blue-600 dark:text-blue-400">
                  <?= number_format((float) ($p['total_employer_cost'] ?? 0), 2, ',', '.') ?> ₺
                </td>
                <td class="whitespace-nowrap px-3 py-4">
                  <?= status_badge($p['status']) ?>
                </td>
                <td class="whitespace-nowrap py-4 pl-3 pr-6 text-right text-xs">
                  <a href="<?= url('payroll/' . $p['id']) ?>" class="inline-flex items-center gap-1.5 rounded-lg bg-blue-50 dark:bg-blue-950/60 px-3 py-1.5 font-semibold text-blue-600 dark:text-blue-400 hover:bg-blue-100 dark:hover:bg-blue-900/60 transition">
                    <?= __('payroll.manage') ?> &rarr;
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
