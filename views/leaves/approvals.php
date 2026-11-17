<div class="space-y-6">
  <div>
    <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= __('leaves.pending_approvals') ?></h1>
    <p class="text-sm text-gray-500 mt-1"><?= __('leaves.pending_approvals_desc') ?></p>
  </div>

  <div class="overflow-hidden rounded-2xl bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 shadow-sm">
    <table class="min-w-full divide-y divide-gray-200 dark:divide-slate-800 text-left text-sm">
      <thead class="bg-gray-50 dark:bg-slate-800/60 text-xs font-semibold uppercase tracking-wider text-gray-500">
        <tr>
          <th class="py-3.5 pl-6 pr-3"><?= __('employees.full_name') ?></th>
          <th class="px-3 py-3.5"><?= __('leaves.leave_type') ?></th>
          <th class="px-3 py-3.5"><?= __('leaves.start_date') ?> &ndash; <?= __('leaves.end_date') ?></th>
          <th class="px-3 py-3.5"><?= __('leaves.days') ?></th>
          <th class="px-3 py-3.5"><?= __('general.reason') ?></th>
          <th class="relative py-3.5 pl-3 pr-6 text-right"><?= __('general.actions') ?></th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100 dark:divide-slate-800 text-gray-700 dark:text-slate-300">
        <?php if (empty($leaves)): ?>
          <tr><td colspan="6" class="py-12 text-center text-gray-400"><?= __('leaves.all_clear_approvals') ?></td></tr>
        <?php else: ?>
          <?php foreach ($leaves as $l): ?>
            <tr class="hover:bg-gray-50 dark:hover:bg-slate-800/60 transition">
              <td class="whitespace-nowrap py-4 pl-6 pr-3">
                <div class="font-bold text-gray-900 dark:text-white"><?= e($l['employee_name']) ?></div>
                <div class="text-xs text-gray-400"><?= e($l['department_name'] ?? '—') ?></div>
              </td>
              <td class="whitespace-nowrap px-3 py-4 text-xs font-medium">
                <?= e($l['leave_type_name']) ?>
              </td>
              <td class="whitespace-nowrap px-3 py-4 text-xs text-gray-500">
                <?= e($l['start_date']) ?> &rarr; <?= e($l['end_date']) ?>
              </td>
              <td class="whitespace-nowrap px-3 py-4 font-bold text-gray-900 dark:text-white">
                <?= e($l['days_count']) ?>
              </td>
              <td class="px-3 py-4 text-xs text-gray-500 max-w-xs truncate">
                <?= e($l['reason'] ?: __('leaves.no_explanation')) ?>
              </td>
              <td class="whitespace-nowrap py-4 pl-3 pr-6 text-right text-xs">
                <div class="flex items-center justify-end gap-2">
                  <form method="POST" action="<?= url('leaves/' . $l['id'] . '/approve') ?>">
                    <?= csrf_field() ?>
                    <button type="submit" class="rounded-lg bg-emerald-600 px-3 py-1.5 font-semibold text-white shadow-sm hover:bg-emerald-700 transition">
                      <?= __('leaves.approve') ?>
                    </button>
                  </form>
                  <form method="POST" action="<?= url('leaves/' . $l['id'] . '/reject') ?>">
                    <?= csrf_field() ?>
                    <button type="submit" class="rounded-lg bg-rose-50 px-3 py-1.5 font-semibold text-rose-600 hover:bg-rose-100 transition">
                      <?= __('leaves.reject') ?>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
