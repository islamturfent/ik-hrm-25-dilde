<div class="max-w-2xl mx-auto space-y-6">
  <div class="flex items-center justify-between">
    <div>
      <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= __('leaves.request_leave') ?></h1>
      <p class="text-sm text-gray-500 mt-1"><?= __('leaves.subtitle') ?></p>
    </div>
    <a href="<?= url('leaves') ?>" class="text-sm font-semibold text-gray-600 hover:text-gray-900 dark:text-white">&larr; <?= __('general.back') ?></a>
  </div>

  <form method="POST" action="<?= url('leaves') ?>" class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm space-y-5">
    <?= csrf_field() ?>

    <?php if (Auth::isHR()): ?>
      <div>
        <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('leaves.for_employee') ?></label>
        <select name="employee_id" class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 dark:bg-slate-800 dark:text-white">
          <?php foreach ($employees as $emp): ?>
            <option value="<?= $emp['id'] ?>" <?= (Auth::user()['employee_id'] ?? 0) == $emp['id'] ? 'selected' : '' ?>>
              <?= e($emp['first_name'] . ' ' . $emp['last_name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
    <?php endif; ?>

    <div>
      <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('leaves.leave_type') ?> *</label>
      <select name="leave_type_id" required class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 dark:bg-slate-800 dark:text-white">
        <?php foreach ($leaveTypes as $lt): ?>
          <option value="<?= $lt['id'] ?>"><?= e($lt['name']) ?> (<?= e($lt['days_per_year']) ?> <?= __('leaves.days_per_year') ?>)</option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <div>
        <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('leaves.start_date') ?> *</label>
        <input type="date" name="start_date" required value="<?= date('Y-m-d') ?>"
               class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3.5 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
      </div>
      <div>
        <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('leaves.end_date') ?> *</label>
        <input type="date" name="end_date" required value="<?= date('Y-m-d') ?>"
               class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3.5 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
      </div>
    </div>

    <div>
      <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('leaves.reason') ?></label>
      <textarea name="reason" rows="3" placeholder="<?= __('leaves.reason_placeholder') ?>"
                class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3.5 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600"></textarea>
    </div>

    <div class="flex justify-end gap-3 pt-3">
      <a href="<?= url('leaves') ?>" class="rounded-xl bg-gray-100 dark:bg-slate-800 px-5 py-2.5 text-sm font-semibold text-gray-700 dark:text-slate-300 hover:bg-gray-200 dark:hover:bg-slate-700 transition">
        <?= __('general.cancel') ?>
      </a>
      <button type="submit" class="rounded-xl bg-blue-600 px-6 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-500/25 hover:bg-blue-700 transition">
        <?= __('general.submit') ?>
      </button>
    </div>
  </form>
</div>
