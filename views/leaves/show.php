<div class="max-w-xl mx-auto bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm space-y-4">
  <div class="flex items-center justify-between border-b border-gray-100 dark:border-slate-800 pb-4">
    <div>
      <h1 class="text-xl font-bold text-gray-900 dark:text-white"><?= e($leave['leave_type_name']) ?></h1>
      <p class="text-xs text-gray-500"><?= __('employees.full_name') ?>: <?= e($leave['employee_name']) ?></p>
    </div>
    <?= status_badge($leave['status']) ?>
  </div>

  <dl class="space-y-3 text-xs">
    <div class="flex justify-between">
      <dt class="text-gray-400"><?= __('general.duration') ?></dt>
      <dd class="font-bold text-gray-900 dark:text-white"><?= e($leave['start_date']) ?> &ndash; <?= e($leave['end_date']) ?> (<?= e($leave['days_count']) ?> <?= __('leaves.days') ?>)</dd>
    </div>
    <div class="flex justify-between">
      <dt class="text-gray-400"><?= __('general.reason') ?></dt>
      <dd class="text-gray-700 dark:text-slate-300"><?= e($leave['reason'] ?: __('general.none_provided')) ?></dd>
    </div>
    <?php if ($leave['status'] === 'approved'): ?>
      <div class="flex justify-between">
        <dt class="text-gray-400"><?= __('general.approved_by') ?></dt>
        <dd class="text-emerald-700 font-semibold"><?= e($leave['approver_email'] ?? __('departments.manager')) ?></dd>
      </div>
    <?php endif; ?>
  </dl>

  <div class="pt-4 border-t border-gray-100 dark:border-slate-800">
    <a href="<?= url('leaves') ?>" class="block text-center rounded-xl bg-gray-100 dark:bg-slate-800 py-2.5 text-xs font-semibold text-gray-700 dark:text-slate-300 hover:bg-gray-200 dark:hover:bg-slate-700 transition">
      <?= __('leaves.back_to_leaves') ?>
    </a>
  </div>
</div>
