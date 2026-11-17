<div class="space-y-6">
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
      <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= __('attendance.monthly_timesheet') ?></h1>
      <p class="text-sm text-gray-500 mt-1"><?= __('attendance.timesheet_desc') ?></p>
    </div>
    <a href="<?= url('attendance') ?>" class="text-sm font-semibold text-gray-600 hover:text-gray-900 dark:text-white">&larr; <?= __('attendance.back_to_today') ?></a>
  </div>

  <!-- Filter Selector -->
  <div class="bg-white dark:bg-slate-900 p-4 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm">
    <form method="GET" action="<?= url('attendance/timesheet') ?>" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
      <?php if (Auth::isHR()): ?>
        <div>
          <select name="employee_id" class="w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 dark:bg-slate-800 dark:text-white">
            <?php foreach ($employees as $emp): ?>
              <option value="<?= $emp['id'] ?>" <?= $empId == $emp['id'] ? 'selected' : '' ?>>
                <?= e($emp['first_name'] . ' ' . $emp['last_name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      <?php endif; ?>
      <div>
        <select name="month" class="w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 dark:bg-slate-800 dark:text-white">
          <?php for ($m = 1; $m <= 12; $m++): ?>
            <option value="<?= $m ?>" <?= $month == $m ? 'selected' : '' ?>>
              <?= date('F', mktime(0, 0, 0, $m, 1)) ?>
            </option>
          <?php endfor; ?>
        </select>
      </div>
      <div>
        <select name="year" class="w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 dark:bg-slate-800 dark:text-white">
          <?php for ($y = date('Y') - 1; $y <= date('Y') + 1; $y++): ?>
            <option value="<?= $y ?>" <?= $year == $y ? 'selected' : '' ?>><?= $y ?></option>
          <?php endfor; ?>
        </select>
      </div>
      <div>
        <button type="submit" class="w-full rounded-xl bg-blue-600 py-2 text-sm font-semibold text-white hover:bg-blue-700 transition">
          <?= __('attendance.view_timesheet') ?>
        </button>
      </div>
    </form>
  </div>

  <!-- Timesheet Table -->
  <div class="overflow-hidden rounded-2xl bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 shadow-sm">
    <table class="min-w-full divide-y divide-gray-200 dark:divide-slate-800 text-left text-sm">
      <thead class="bg-gray-50 dark:bg-slate-800/60 text-xs font-semibold uppercase tracking-wider text-gray-500">
        <tr>
          <th class="py-3.5 pl-6 pr-3"><?= __('attendance.date') ?></th>
          <th class="px-3 py-3.5"><?= __('attendance.day') ?></th>
          <th class="px-3 py-3.5"><?= __('attendance.clock_in') ?></th>
          <th class="px-3 py-3.5"><?= __('attendance.clock_out') ?></th>
          <th class="px-3 py-3.5"><?= __('attendance.hours_worked') ?></th>
          <th class="px-3 py-3.5"><?= __('attendance.status') ?></th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100 dark:divide-slate-800 text-gray-700 dark:text-slate-300">
        <?php if (empty($logs)): ?>
          <tr><td colspan="6" class="py-12 text-center text-gray-400"><?= __('attendance.no_records_period') ?></td></tr>
        <?php else: ?>
          <?php foreach ($logs as $row): ?>
            <tr class="hover:bg-gray-50 dark:hover:bg-slate-800/60 transition">
              <td class="whitespace-nowrap py-4 pl-6 pr-3 font-semibold text-gray-900 dark:text-white"><?= e($row['date']) ?></td>
              <td class="whitespace-nowrap px-3 py-4 text-xs text-gray-500"><?= date('l', strtotime($row['date'])) ?></td>
              <td class="whitespace-nowrap px-3 py-4 text-xs font-mono"><?= e($row['clock_in'] ?: '—') ?></td>
              <td class="whitespace-nowrap px-3 py-4 text-xs font-mono"><?= e($row['clock_out'] ?: '—') ?></td>
              <td class="whitespace-nowrap px-3 py-4 font-bold text-gray-900 dark:text-white"><?= e($row['hours_worked'] ? $row['hours_worked'] . ' hrs' : '—') ?></td>
              <td class="whitespace-nowrap px-3 py-4"><?= status_badge($row['status']) ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
