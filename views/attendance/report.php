<div class="space-y-6">
  <div class="flex items-center justify-between">
    <div>
      <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= __('attendance.summary_report') ?></h1>
      <p class="text-sm text-gray-500 mt-1"><?= __('attendance.summary_desc') ?></p>
    </div>
    <button onclick="window.print()" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800 transition">
      <?= __('general.print_export_pdf') ?>
    </button>
  </div>

  <div class="overflow-hidden rounded-2xl bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 shadow-sm p-6">
    <div class="mb-4 pb-4 border-b border-gray-100 dark:border-slate-800 flex items-center justify-between">
      <div>
        <h2 class="text-lg font-bold text-gray-900 dark:text-white"><?= e(APP_NAME) ?> - <?= __('attendance.daily_report') ?></h2>
        <p class="text-xs text-gray-400"><?= __('attendance.date') ?>: <?= date('d/m/Y') ?></p>
      </div>
      <div class="text-right">
        <span class="text-xs font-semibold text-emerald-600 bg-emerald-50 px-3 py-1 rounded-full"><?= __('general.official_record') ?></span>
      </div>
    </div>

    <table class="w-full text-left text-xs divide-y divide-gray-200 dark:divide-slate-800">
      <thead class="text-gray-400 uppercase tracking-wider font-semibold">
        <tr>
          <th class="py-2"><?= __('employees.full_name') ?></th>
          <th class="py-2"><?= __('employees.employee_code') ?></th>
          <th class="py-2"><?= __('employees.department') ?></th>
          <th class="py-2"><?= __('attendance.clock_in') ?></th>
          <th class="py-2"><?= __('attendance.clock_out') ?></th>
          <th class="py-2"><?= __('attendance.hours_worked') ?></th>
          <th class="py-2"><?= __('attendance.status') ?></th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100 dark:divide-slate-800 text-gray-700 dark:text-slate-300">
        <?php foreach ($teamLogs as $row): ?>
          <tr>
            <td class="py-2.5 font-bold text-gray-900 dark:text-white"><?= e($row['employee_name']) ?></td>
            <td class="py-2.5 text-gray-500"><?= e($row['employee_code'] ?? '—') ?></td>
            <td class="py-2.5 text-gray-500"><?= e($row['department_name'] ?? '—') ?></td>
            <td class="py-2.5 font-mono"><?= e($row['clock_in'] ?: '—') ?></td>
            <td class="py-2.5 font-mono"><?= e($row['clock_out'] ?: '—') ?></td>
            <td class="py-2.5 font-semibold"><?= e($row['hours_worked'] ? $row['hours_worked'] . ' hrs' : '—') ?></td>
            <td class="py-2.5"><?= status_badge($row['attendance_status']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
