<div class="space-y-6" x-data="{ 
  hrTab: 'workforce',
  selectedMonth: 'all'
}">
  <!-- Page Header & Clock Action Card -->
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm">
    <div>
      <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= __('general.attendance') ?></h1>
      <p class="text-sm text-gray-500 mt-1"><?= str_replace(':date', date('d/m/Y'), __('attendance.today_is')) ?></p>
    </div>

    <!-- Clock Widget -->
    <div class="flex flex-wrap items-center gap-3">
      <?php if (!$myLog || !$myLog['clock_in']): ?>
        <form method="POST" action="<?= url('attendance/clock-in') ?>">
          <?= csrf_field() ?>
          <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-emerald-700 transition">
            <span class="h-2 w-2 rounded-full bg-emerald-200 animate-pulse"></span>
            <?= __('attendance.clock_in') ?>
          </button>
        </form>
      <?php elseif (!$myLog['clock_out']): ?>
        <form method="POST" action="<?= url('attendance/clock-out') ?>">
          <?= csrf_field() ?>
          <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-amber-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-amber-700 transition">
            <span class="h-2 w-2 rounded-full bg-amber-200 animate-pulse"></span>
            <?= __('attendance.clock_out') ?> (<?= __('attendance.clock_in') ?>: <?= e(substr($myLog['clock_in'], 0, 5)) ?>)
          </button>
        </form>
      <?php else: ?>
        <span class="rounded-xl bg-gray-100 dark:bg-slate-800 px-4 py-2 text-xs font-semibold text-gray-600 dark:text-slate-300">
          <?= str_replace([':in', ':out', ':hours'], [e(substr($myLog['clock_in'], 0, 5)), e(substr($myLog['clock_out'], 0, 5)), e($myLog['hours_worked'])], __('attendance.done_work')) ?>
        </span>
      <?php endif; ?>

      <a href="<?= url('attendance/timesheet') ?>" class="rounded-xl bg-slate-900 dark:bg-slate-800 border border-transparent dark:border-slate-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800 dark:hover:bg-slate-700 transition">
        <?= __('attendance.monthly_timesheet') ?>
      </a>
    </div>
  </div>

  <?php if ($isHR): ?>
    <!-- HR Tab Switcher: Workforce Today vs My Last 3 Months -->
    <div class="flex items-center gap-2 border-b border-gray-200 dark:border-slate-800 pb-2">
      <button type="button" 
              @click="hrTab = 'workforce'" 
              class="px-4 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2"
              :class="hrTab === 'workforce' ? 'bg-blue-600 text-white shadow-sm' : 'text-gray-600 dark:text-slate-400 hover:bg-gray-100 dark:hover:bg-slate-800'">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
        <span><?= __('attendance.workforce_today') ?></span>
      </button>

      <?php if (!empty($recentLogs)): ?>
        <button type="button" 
                @click="hrTab = 'personal'" 
                class="px-4 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2"
                :class="hrTab === 'personal' ? 'bg-blue-600 text-white shadow-sm' : 'text-gray-600 dark:text-slate-400 hover:bg-gray-100 dark:hover:bg-slate-800'">
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
          <span><?= __('attendance.my_recent_logs') ?></span>
        </button>
      <?php endif; ?>
    </div>

    <!-- HR Today's Workforce Attendance -->
    <div x-show="hrTab === 'workforce'" class="overflow-hidden rounded-2xl bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 shadow-sm">
      <div class="px-6 py-4 border-b border-gray-100 dark:border-slate-800 flex items-center justify-between">
        <h2 class="text-base font-bold text-gray-900 dark:text-white"><?= __('attendance.workforce_today') ?></h2>
        <span class="text-xs text-gray-500"><?= count($teamLogs) ?> <?= __('attendance.active_staff') ?></span>
      </div>

      <table class="min-w-full divide-y divide-gray-200 dark:divide-slate-800 text-left text-sm">
        <thead class="bg-gray-50 dark:bg-slate-800/60 text-xs font-semibold uppercase tracking-wider text-gray-500">
          <tr>
            <th class="py-3.5 pl-6 pr-3"><?= __('employees.full_name') ?></th>
            <th class="px-3 py-3.5"><?= __('employees.department') ?></th>
            <th class="px-3 py-3.5"><?= __('attendance.clock_in') ?></th>
            <th class="px-3 py-3.5"><?= __('attendance.clock_out') ?></th>
            <th class="px-3 py-3.5"><?= __('attendance.hours_worked') ?></th>
            <th class="px-3 py-3.5"><?= __('attendance.status') ?></th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-slate-800 text-gray-700 dark:text-slate-300">
          <?php if (empty($teamLogs)): ?>
            <tr>
              <td colspan="6" class="py-8 text-center text-gray-400 dark:text-slate-500">
                <?= __('general.no_records_found') ?>
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($teamLogs as $log): ?>
              <tr class="hover:bg-gray-50 dark:hover:bg-slate-800/60 transition">
                <td class="whitespace-nowrap py-4 pl-6 pr-3 font-semibold text-gray-900 dark:text-white">
                  <?= e($log['employee_name']) ?>
                </td>
                <td class="whitespace-nowrap px-3 py-4 text-xs text-gray-600 dark:text-slate-400">
                  <?= e($log['department_name'] ?? '—') ?>
                </td>
                <td class="whitespace-nowrap px-3 py-4 text-xs font-mono text-gray-700 dark:text-slate-300">
                  <?= e($log['clock_in'] ? substr($log['clock_in'], 0, 5) : '—') ?>
                </td>
                <td class="whitespace-nowrap px-3 py-4 text-xs font-mono text-gray-700 dark:text-slate-300">
                  <?= e($log['clock_out'] ? substr($log['clock_out'], 0, 5) : '—') ?>
                </td>
                <td class="whitespace-nowrap px-3 py-4 font-bold text-gray-900 dark:text-white">
                  <?= e($log['hours_worked'] ? $log['hours_worked'] . ' ' . __('shifts.mins') : '—') ?>
                </td>
                <td class="whitespace-nowrap px-3 py-4">
                  <?= status_badge($log['attendance_status']) ?>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>

  <!-- Employee Last 3 Months PDKS View (Always shown for Employee, toggleable for HR) -->
  <div <?= $isHR ? 'x-show="hrTab === \'personal\'"' : '' ?> class="space-y-6">
    <!-- KPI Summary Cards (Last 3 Months) -->
    <?php if ($recentStats): ?>
      <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Total Worked Hours -->
        <div class="bg-white dark:bg-slate-900 p-4 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm flex items-center gap-3">
          <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-50 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
          </div>
          <div>
            <span class="text-xs text-gray-500 dark:text-slate-400 font-medium"><?= __('attendance.total_worked_hours') ?></span>
            <div class="text-xl font-bold text-gray-900 dark:text-white mt-0.5"><?= $recentStats['total_hours'] ?> <span class="text-xs font-normal text-gray-500"><?= __('shifts.mins') ?></span></div>
          </div>
        </div>

        <!-- Days Attended -->
        <div class="bg-white dark:bg-slate-900 p-4 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm flex items-center gap-3">
          <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 dark:bg-emerald-900/40 text-emerald-600 dark:text-emerald-400">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
          </div>
          <div>
            <span class="text-xs text-gray-500 dark:text-slate-400 font-medium"><?= __('attendance.attended_days') ?></span>
            <div class="text-xl font-bold text-gray-900 dark:text-white mt-0.5"><?= $recentStats['days_present'] ?> <span class="text-xs font-normal text-gray-500"><?= __('attendance.day') ?></span></div>
          </div>
        </div>

        <!-- On-Time Entries -->
        <div class="bg-white dark:bg-slate-900 p-4 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm flex items-center gap-3">
          <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-teal-50 dark:bg-teal-900/40 text-teal-600 dark:text-teal-400">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
          </div>
          <div>
            <span class="text-xs text-gray-500 dark:text-slate-400 font-medium"><?= __('attendance.on_time_entries') ?></span>
            <div class="text-xl font-bold text-gray-900 dark:text-white mt-0.5"><?= $recentStats['on_time_count'] ?></div>
          </div>
        </div>

        <!-- Late or Leaves -->
        <div class="bg-white dark:bg-slate-900 p-4 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm flex items-center gap-3">
          <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-amber-50 dark:bg-amber-900/40 text-amber-600 dark:text-amber-400">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
          </div>
          <div>
            <span class="text-xs text-gray-500 dark:text-slate-400 font-medium"><?= __('attendance.late_or_leaves') ?></span>
            <div class="text-xl font-bold text-gray-900 dark:text-white mt-0.5"><?= $recentStats['late_count'] + $recentStats['absent_count'] ?></div>
          </div>
        </div>
      </div>
    <?php endif; ?>

    <!-- Last 3 Months Attendance Table -->
    <div class="overflow-hidden rounded-2xl bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 shadow-sm">
      <div class="px-6 py-4 border-b border-gray-100 dark:border-slate-800 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
          <h2 class="text-base font-bold text-gray-900 dark:text-white flex items-center gap-2">
            <span>📅</span>
            <span><?= __('attendance.my_recent_logs') ?></span>
          </h2>
          <p class="text-xs text-gray-400 mt-0.5">
            <?= count($recentLogs) ?> <?= __('attendance.records') ?> &bull; <?= __('attendance.all_3_months') ?>
          </p>
        </div>

        <!-- Quick Month Filter Tabs -->
        <?php
          // Compute the distinct months present in the last 3 months
          $availableMonths = [];
          for ($i = 0; $i < 3; $i++) {
              $mKey = date('Y-m', strtotime("-$i month"));
              $mLabel = date('F Y', strtotime("-$i month"));
              $availableMonths[$mKey] = $mLabel;
          }
        ?>
        <div class="flex items-center gap-1.5 bg-gray-100 dark:bg-slate-800 p-1 rounded-xl text-xs overflow-x-auto">
          <button type="button" 
                  @click="selectedMonth = 'all'"
                  class="px-2.5 py-1 rounded-lg font-semibold transition whitespace-nowrap"
                  :class="selectedMonth === 'all' ? 'bg-white dark:bg-slate-900 text-blue-600 dark:text-blue-400 shadow-sm' : 'text-gray-600 dark:text-slate-400 hover:text-gray-900'">
            <?= __('attendance.all_3_months') ?>
          </button>
          <?php foreach ($availableMonths as $mKey => $mLabel): ?>
            <button type="button" 
                    @click="selectedMonth = '<?= $mKey ?>'"
                    class="px-2.5 py-1 rounded-lg font-semibold transition whitespace-nowrap"
                    :class="selectedMonth === '<?= $mKey ?>' ? 'bg-white dark:bg-slate-900 text-blue-600 dark:text-blue-400 shadow-sm' : 'text-gray-600 dark:text-slate-400 hover:text-gray-900'">
              <?= e($mLabel) ?>
            </button>
          <?php endforeach; ?>
        </div>
      </div>

      <table class="min-w-full divide-y divide-gray-200 dark:divide-slate-800 text-left text-sm">
        <thead class="bg-gray-50 dark:bg-slate-800/60 text-xs font-semibold uppercase tracking-wider text-gray-500">
          <tr>
            <th class="py-3.5 pl-6 pr-3"><?= __('attendance.date') ?></th>
            <th class="px-3 py-3.5"><?= __('attendance.day') ?></th>
            <th class="px-3 py-3.5"><?= __('attendance.clock_in') ?></th>
            <th class="px-3 py-3.5"><?= __('attendance.clock_out') ?></th>
            <th class="px-3 py-3.5"><?= __('attendance.hours_worked') ?></th>
            <th class="px-3 py-3.5"><?= __('attendance.status') ?></th>
            <th class="py-3.5 pl-3 pr-6 text-right"><?= __('shifts.notes') ?></th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-slate-800 text-gray-700 dark:text-slate-300">
          <?php if (empty($recentLogs)): ?>
            <tr>
              <td colspan="7" class="py-12 text-center text-gray-400 dark:text-slate-500">
                <div class="flex flex-col items-center justify-center space-y-2">
                  <span class="text-3xl">📋</span>
                  <span><?= __('attendance.no_logs_found') ?></span>
                </div>
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($recentLogs as $log): ?>
              <?php
                $logMonth = date('Y-m', strtotime($log['date']));
                $dayKey = strtolower(date('l', strtotime($log['date'])));
                $dayName = __('shifts.days.' . $dayKey);
              ?>
              <tr x-show="selectedMonth === 'all' || selectedMonth === '<?= $logMonth ?>'" 
                  class="hover:bg-gray-50 dark:hover:bg-slate-800/60 transition">
                <td class="whitespace-nowrap py-3.5 pl-6 pr-3 font-semibold text-gray-900 dark:text-white">
                  <?= date('d.m.Y', strtotime($log['date'])) ?>
                </td>
                <td class="whitespace-nowrap px-3 py-3.5 text-xs text-gray-500 dark:text-slate-400">
                  <?= e($dayName) ?>
                </td>
                <td class="whitespace-nowrap px-3 py-3.5 text-xs font-mono font-bold text-emerald-600 dark:text-emerald-400">
                  <?= e($log['clock_in'] ? substr($log['clock_in'], 0, 5) : '—') ?>
                </td>
                <td class="whitespace-nowrap px-3 py-3.5 text-xs font-mono font-bold text-amber-600 dark:text-amber-400">
                  <?= e($log['clock_out'] ? substr($log['clock_out'], 0, 5) : '—') ?>
                </td>
                <td class="whitespace-nowrap px-3 py-3.5 font-bold text-gray-900 dark:text-white text-xs">
                  <?= e($log['hours_worked'] ? $log['hours_worked'] . ' ' . __('shifts.mins') : '—') ?>
                </td>
                <td class="whitespace-nowrap px-3 py-3.5">
                  <?= status_badge($log['status'] ?? 'present') ?>
                </td>
                <td class="whitespace-nowrap py-3.5 pl-3 pr-6 text-right text-xs text-gray-400 dark:text-slate-500">
                  <?= !empty($log['notes']) ? e($log['notes']) : '—' ?>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
