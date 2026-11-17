<div class="max-w-xl mx-auto space-y-6">
  <div class="flex items-center justify-between">
    <div>
      <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= __('payroll.create_period') ?></h1>
      <p class="text-sm text-gray-500 mt-1"><?= __('payroll.cycle_desc') ?></p>
    </div>
    <a href="<?= url('payroll') ?>" class="text-sm font-semibold text-gray-600 hover:text-gray-900 dark:text-white">&larr; <?= __('general.back') ?></a>
  </div>

  <form method="POST" action="<?= url('payroll') ?>" class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm space-y-4">
    <?= csrf_field() ?>

    <div>
      <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('payroll.period_name') ?></label>
      <input type="text" name="name" placeholder="<?= __('payroll.period_name_placeholder') ?>"
             class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3.5 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
    </div>

    <div class="grid grid-cols-2 gap-4">
      <div>
        <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('payroll.month') ?> *</label>
        <select name="month" class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 dark:bg-slate-800 dark:text-white">
          <?php for ($m = 1; $m <= 12; $m++): ?>
            <option value="<?= $m ?>" <?= date('n') == $m ? 'selected' : '' ?>>
              <?= __('payroll.month_' . $m) ?>
            </option>
          <?php endfor; ?>
        </select>
      </div>
      <div>
        <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('payroll.year') ?> *</label>
        <select name="year" class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 dark:bg-slate-800 dark:text-white">
          <?php for ($y = date('Y') - 1; $y <= date('Y') + 1; $y++): ?>
            <option value="<?= $y ?>" <?= date('Y') == $y ? 'selected' : '' ?>><?= $y ?></option>
          <?php endfor; ?>
        </select>
      </div>
    </div>

    <div class="flex justify-end gap-3 pt-3">
      <a href="<?= url('payroll') ?>" class="rounded-xl bg-gray-100 dark:bg-slate-800 px-5 py-2.5 text-sm font-semibold text-gray-700 dark:text-slate-300 hover:bg-gray-200 dark:hover:bg-slate-700 transition">
        <?= __('general.cancel') ?>
      </a>
      <button type="submit" class="rounded-xl bg-blue-600 px-6 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-500/25 hover:bg-blue-700 transition">
        <?= __('payroll.create_cycle') ?>
      </button>
    </div>
  </form>
</div>
