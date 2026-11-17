<?php
/**
 * Puantaj (Monthly Timesheet Grid) View
 * Unified Time Management & Attendance Hub
 */
$monthNames = [];
for ($mIdx = 1; $mIdx <= 12; $mIdx++) {
    $monthNames[$mIdx] = __('payroll.month_' . $mIdx);
}

// Calculate previous & next month/year
$prevMonth = $month - 1;
$prevYear  = $year;
if ($prevMonth < 1) {
    $prevMonth = 12;
    $prevYear--;
}

$nextMonth = $month + 1;
$nextYear  = $year;
if ($nextMonth > 12) {
    $nextMonth = 1;
    $nextYear++;
}
?>

<div x-data="puantajManager()" class="space-y-6">

  <!-- Top Hero Card: Title, Month Navigation & Export -->
  <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm">
    <div class="flex items-center gap-4">
      <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 text-xl shadow-xs border border-blue-100 dark:border-blue-900/50">
        ⏱️
      </div>
      <div>
        <div class="flex items-center gap-2.5">
          <h1 class="text-xl sm:text-2xl font-bold text-gray-900 dark:text-white">
            <?= __('puantaj.time_management_hub') ?>
          </h1>
          <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-100 dark:bg-blue-900/50 text-blue-800 dark:text-blue-300">
            <?= $monthNames[$month] ?> <?= $year ?>
          </span>
        </div>
        <p class="text-xs sm:text-sm text-gray-500 dark:text-slate-400 mt-1">
          <?= __('puantaj.time_management_subtitle') ?>
        </p>
      </div>
    </div>

    <!-- Quick Navigation & Export -->
    <div class="flex flex-wrap items-center gap-2.5">
      <!-- Month Navigation Arrows -->
      <div class="inline-flex items-center rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-1 shadow-xs">
        <a href="<?= url("puantaj?year={$prevYear}&month={$prevMonth}&department_id={$selectedDept}") ?>" 
           class="p-1.5 rounded-lg text-gray-600 dark:text-slate-300 hover:bg-gray-100 dark:hover:bg-slate-700 transition"
           title="<?= __('puantaj.previous_month') ?>">
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <a href="<?= url("puantaj?year=" . date('Y') . "&month=" . date('n') . "&department_id={$selectedDept}") ?>" 
           class="px-2.5 py-1 text-xs font-semibold text-gray-700 dark:text-slate-200 hover:text-blue-600 dark:hover:text-blue-400">
          <?= date('d.m.Y') ?>
        </a>
        <a href="<?= url("puantaj?year={$nextYear}&month={$nextMonth}&department_id={$selectedDept}") ?>" 
           class="p-1.5 rounded-lg text-gray-600 dark:text-slate-300 hover:bg-gray-100 dark:hover:bg-slate-700 transition"
           title="<?= __('puantaj.next_month') ?>">
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>
      </div>

      <!-- CSV / Excel Export -->
      <a href="<?= url("puantaj/export?year={$year}&month={$month}&department_id={$selectedDept}") ?>"
         class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-emerald-700 transition">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
        </svg>
        <span><?= __('puantaj.export_csv') ?></span>
      </a>
    </div>
  </div>

  <!-- KPI Overview Cards (7 Interactive Metric Tiles) -->
  <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-7 gap-3">
    
    <!-- 1. Workforce -->
    <div class="rounded-2xl border border-gray-100 dark:border-slate-800 bg-white dark:bg-slate-900 p-4 shadow-xs">
      <div class="flex items-center justify-between text-xs text-gray-500 dark:text-slate-400">
        <span>👥 <?= __('puantaj.stat_workforce') ?></span>
      </div>
      <div class="mt-2 text-xl font-black text-gray-900 dark:text-white">
        <?= $globalStats['total_employees'] ?>
      </div>
      <div class="mt-1 text-[11px] text-gray-400 dark:text-slate-500">
        <?= count($matrix) ?> <?= __('puantaj.active_employees') ?>
      </div>
    </div>

    <!-- 2. Present / Worked Hours -->
    <div class="rounded-2xl border border-gray-100 dark:border-slate-800 bg-white dark:bg-slate-900 p-4 shadow-xs">
      <div class="flex items-center justify-between text-xs text-gray-500 dark:text-slate-400">
        <span>💼 <?= __('puantaj.stat_present') ?></span>
      </div>
      <div class="mt-2 text-xl font-black text-emerald-600 dark:text-emerald-400">
        <?= $globalStats['total_worked_hours'] ?><span class="text-xs font-bold text-gray-500 ml-1"><?= __('puantaj.unit_hours') ?></span>
      </div>
      <div class="mt-1 text-[11px] text-gray-400 dark:text-slate-500">
        <?= $globalStats['total_worked_days'] ?> <?= __('puantaj.actual_work_days') ?>
      </div>
    </div>

    <!-- 3. Overtime (+FM) -->
    <div class="rounded-2xl border border-teal-100 dark:border-teal-900/40 bg-teal-50/40 dark:bg-teal-950/20 p-4 shadow-xs">
      <div class="flex items-center justify-between text-xs text-teal-700 dark:text-teal-400 font-semibold">
        <span>⚡ <?= __('puantaj.stat_overtime') ?></span>
      </div>
      <div class="mt-2 text-xl font-black text-teal-700 dark:text-teal-300">
        +<?= $globalStats['total_overtime'] ?><span class="text-xs font-bold text-teal-600/80 ml-1"><?= __('puantaj.unit_hours') ?></span>
      </div>
      <div class="mt-1 text-[11px] text-teal-600/70 dark:text-teal-400/60">
        <?= __('puantaj.kpi_overtime_sub') ?>
      </div>
    </div>

    <!-- 4. Undertime (-EM) -->
    <div class="rounded-2xl border border-amber-100 dark:border-amber-900/40 bg-amber-50/40 dark:bg-amber-950/20 p-4 shadow-xs">
      <div class="flex items-center justify-between text-xs text-amber-700 dark:text-amber-400 font-semibold">
        <span>⏳ <?= __('puantaj.stat_undertime') ?></span>
      </div>
      <div class="mt-2 text-xl font-black text-amber-700 dark:text-amber-300">
        -<?= $globalStats['total_undertime'] ?><span class="text-xs font-bold text-amber-600/80 ml-1"><?= __('puantaj.unit_hours') ?></span>
      </div>
      <div class="mt-1 text-[11px] text-amber-600/70 dark:text-amber-400/60">
        <?= __('puantaj.kpi_undertime_sub') ?>
      </div>
    </div>

    <!-- 5. Leaves Taken -->
    <div class="rounded-2xl border border-blue-100 dark:border-blue-900/40 bg-blue-50/40 dark:bg-blue-950/20 p-4 shadow-xs">
      <div class="flex items-center justify-between text-xs text-blue-700 dark:text-blue-400 font-semibold">
        <span>🏖️ <?= __('puantaj.stat_leaves') ?></span>
      </div>
      <div class="mt-2 text-xl font-black text-blue-700 dark:text-blue-300">
        <?= $globalStats['total_leave_days'] ?><span class="text-xs font-bold text-blue-600/80 ml-1"><?= __('puantaj.unit_days') ?></span>
      </div>
      <div class="mt-1 text-[11px] text-blue-600/70 dark:text-blue-400/60">
        <?= __('puantaj.kpi_leaves_sub') ?>
      </div>
    </div>

    <!-- 6. Public Holidays -->
    <div class="rounded-2xl border border-purple-100 dark:border-purple-900/40 bg-purple-50/40 dark:bg-purple-950/20 p-4 shadow-xs">
      <div class="flex items-center justify-between text-xs text-purple-700 dark:text-purple-400 font-semibold">
        <span>🚩 <?= __('puantaj.stat_holidays') ?></span>
      </div>
      <div class="mt-2 text-xl font-black text-purple-700 dark:text-purple-300">
        <?= $globalStats['total_holiday_days'] ?><span class="text-xs font-bold text-purple-600/80 ml-1"><?= __('puantaj.unit_days') ?></span>
      </div>
      <div class="mt-1 text-[11px] text-purple-600/70 dark:text-purple-400/60">
        <?= __('puantaj.kpi_holidays_sub') ?>
      </div>
    </div>

    <!-- 7. Absences -->
    <div class="rounded-2xl border border-rose-100 dark:border-rose-900/40 bg-rose-50/40 dark:bg-rose-950/20 p-4 shadow-xs">
      <div class="flex items-center justify-between text-xs text-rose-700 dark:text-rose-400 font-semibold">
        <span>❌ <?= __('puantaj.stat_absent') ?></span>
      </div>
      <div class="mt-2 text-xl font-black text-rose-700 dark:text-rose-400">
        <?= $globalStats['total_absent_days'] ?><span class="text-xs font-bold text-rose-600/80 ml-1"><?= __('puantaj.unit_days') ?></span>
      </div>
      <div class="mt-1 text-[11px] text-rose-600/70 dark:text-rose-400/60">
        <?= __('puantaj.kpi_absent_sub') ?>
      </div>
    </div>

  </div>

  <!-- Filters & View Mode Selector -->
  <div class="bg-white dark:bg-slate-900 p-5 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm space-y-4">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
      
      <!-- Filter Controls Form -->
      <form method="GET" action="<?= url('puantaj') ?>" class="flex flex-wrap items-center gap-2.5">
        
        <!-- Month Select -->
        <div>
          <select name="month" class="rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs font-semibold text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none">
            <?php foreach ($monthNames as $mNum => $mLabel): ?>
              <option value="<?= $mNum ?>" <?= $month === $mNum ? 'selected' : '' ?>><?= $mLabel ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <!-- Year Select -->
        <div>
          <select name="year" class="rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs font-semibold text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none">
            <?php for ($y = date('Y') - 2; $y <= date('Y') + 1; $y++): ?>
              <option value="<?= $y ?>" <?= $year === $y ? 'selected' : '' ?>><?= $y ?></option>
            <?php endfor; ?>
          </select>
        </div>

        <!-- Department Select -->
        <div>
          <select name="department_id" class="rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs font-semibold text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none">
            <option value=""><?= __('puantaj.all_departments') ?></option>
            <?php foreach ($departments as $dept): ?>
              <option value="<?= $dept['id'] ?>" <?= $selectedDept === (int)$dept['id'] ? 'selected' : '' ?>><?= e($dept['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <button type="submit" class="rounded-xl bg-blue-600 px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-blue-700 transition">
          <?= __('general.filter') ?>
        </button>
      </form>

      <!-- Search & View Mode Switcher -->
      <div class="flex flex-wrap items-center gap-3">
        <!-- Live Employee Search -->
        <div class="relative">
          <input type="text" 
                 x-model="searchQuery" 
                 placeholder="<?= __('puantaj.search_employee') ?>"
                 class="h-9 w-48 sm:w-64 rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 pl-8 pr-3 text-xs text-gray-800 dark:text-slate-200 placeholder-gray-400 focus:border-blue-500 focus:outline-none">
          <svg class="pointer-events-none absolute left-2.5 top-2.5 h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
          </svg>
        </div>

        <!-- View Mode: Compact vs Detailed -->
        <div class="inline-flex rounded-xl border border-gray-200 dark:border-slate-700 bg-gray-50 dark:bg-slate-800 p-0.5 shadow-xs">
          <button type="button" 
                  @click="viewMode = 'compact'"
                  :class="viewMode === 'compact' ? 'bg-white dark:bg-slate-700 text-blue-600 dark:text-blue-400 shadow-xs font-bold' : 'text-gray-500 dark:text-slate-400 hover:text-gray-900'"
                  class="rounded-lg px-2.5 py-1 text-xs transition flex items-center gap-1.5">
            <span>🔲</span>
            <span class="hidden sm:inline"><?= __('puantaj.view_compact') ?></span>
          </button>
          <button type="button" 
                  @click="viewMode = 'detailed'"
                  :class="viewMode === 'detailed' ? 'bg-white dark:bg-slate-700 text-blue-600 dark:text-blue-400 shadow-xs font-bold' : 'text-gray-500 dark:text-slate-400 hover:text-gray-900'"
                  class="rounded-lg px-2.5 py-1 text-xs transition flex items-center gap-1.5">
            <span>📋</span>
            <span class="hidden sm:inline"><?= __('puantaj.view_detailed') ?></span>
          </button>
        </div>
      </div>
    </div>

    <!-- Status Legend -->
    <div class="flex flex-wrap items-center gap-2 pt-2 border-t border-gray-100 dark:border-slate-800 text-[11px]">
      <span class="font-bold text-gray-400 dark:text-slate-500 mr-1"><?= __('puantaj.legend') ?>:</span>
      
      <?php foreach ($legendDefs as $legId => $leg): ?>
        <div class="inline-flex items-center gap-1.5 py-0.5 px-2 rounded-lg bg-gray-50/80 dark:bg-slate-800/50 border border-gray-200/60 dark:border-slate-700/60 hover:border-blue-400 dark:hover:border-blue-600 transition group/leg">
          <span class="inline-flex items-center justify-center min-w-[22px] px-1.5 py-0.5 rounded-md text-[11px] <?= $leg['badge_class'] ?>">
            <span x-text="legendItems['<?= $legId ?>'] ? legendItems['<?= $legId ?>'].code : '<?= e($leg['code']) ?>'"></span>
          </span>
          <span class="text-gray-700 dark:text-slate-200 font-medium"
                x-text="legendItems['<?= $legId ?>'] ? legendItems['<?= $legId ?>'].label : '<?= e($leg['label']) ?>'"></span>
          <?php if (Auth::hasRole(['super_admin', 'company_admin', 'hr_manager'])): ?>
            <button type="button" 
                    @click="openLegendEditor('<?= $legId ?>')" 
                    class="p-0.5 text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition rounded opacity-60 group-hover/leg:opacity-100 cursor-pointer"
                    title="<?= __('puantaj.edit') ?>: <?= e($leg['label']) ?>">
              <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
              </svg>
            </button>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Unified Matrix Table -->
  <div class="overflow-hidden rounded-2xl bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 shadow-sm">
    <div class="overflow-x-auto">
      <table class="min-w-full text-center text-xs divide-y divide-gray-200 dark:divide-slate-800">
        
        <!-- Table Header -->
        <thead class="bg-gray-50 dark:bg-slate-800/80 text-gray-700 dark:text-slate-200 font-bold uppercase tracking-wider text-[11px]">
          <tr>
            <!-- Sticky Employee Column -->
            <th class="sticky left-0 z-20 bg-gray-50 dark:bg-slate-800 py-3.5 px-3.5 text-left min-w-[220px] shadow-sm">
              <?= __('puantaj.employee') ?>
            </th>

            <!-- Calendar Days (1..N) -->
            <?php for ($d = 1; $d <= $daysInMonth; $d++): ?>
              <?php 
                $dInfo = $daysInfo[$d];
                $isWeekend = $dInfo['is_weekend'];
                $isHoliday = $dInfo['is_holiday'];
                $isToday   = $dInfo['is_today'];

                $headerBg = 'bg-gray-50 dark:bg-slate-800/60';
                $textClr  = 'text-gray-700 dark:text-slate-300';
                if ($isToday) {
                    $headerBg = 'bg-blue-100 dark:bg-blue-950/80 text-blue-700 dark:text-blue-300 ring-1 ring-blue-500';
                } elseif ($isHoliday) {
                    $headerBg = 'bg-purple-100/80 dark:bg-purple-950/60 text-purple-800 dark:text-purple-300';
                } elseif ($isWeekend) {
                    $headerBg = 'bg-slate-100/90 dark:bg-slate-800/90 text-slate-500 dark:text-slate-400';
                }
              ?>
              <th class="py-2 px-1 min-w-[34px] border-l border-gray-100 dark:border-slate-800/80 <?= $headerBg ?>"
                  title="<?= $dInfo['date'] ?><?= $isHoliday ? ' - ' . $dInfo['holiday_name'] : '' ?>">
                <div class="text-[11px] font-bold"><?= $d ?></div>
                <div class="text-[9px] font-medium opacity-80"><?= e($dInfo['day_name']) ?></div>
              </th>
            <?php endfor; ?>

            <!-- Summary Column Headers -->
            <th class="py-3.5 px-2 bg-emerald-50/70 dark:bg-emerald-950/40 text-emerald-800 dark:text-emerald-300 border-l border-gray-100 dark:border-slate-800" title="<?= __('puantaj.worked_days') ?>">
              <?= __('puantaj.col_present') ?>
            </th>
            <th class="py-3.5 px-2 bg-blue-50/70 dark:bg-blue-950/40 text-blue-800 dark:text-blue-300 border-l border-gray-100 dark:border-slate-800" title="<?= __('puantaj.total_hours') ?>">
              <?= __('puantaj.col_hours') ?>
            </th>
            <th class="py-3.5 px-2 bg-teal-50/70 dark:bg-teal-950/40 text-teal-800 dark:text-teal-300 border-l border-gray-100 dark:border-slate-800" title="<?= __('puantaj.overtime_hours') ?>">
              <?= __('puantaj.col_overtime') ?>
            </th>
            <th class="py-3.5 px-2 bg-amber-50/70 dark:bg-amber-950/40 text-amber-800 dark:text-amber-300 border-l border-gray-100 dark:border-slate-800" title="<?= __('puantaj.undertime_hours') ?>">
              <?= __('puantaj.col_undertime') ?>
            </th>
            <th class="py-3.5 px-2 bg-blue-50/50 dark:bg-blue-950/30 text-blue-700 dark:text-blue-300 border-l border-gray-100 dark:border-slate-800" title="<?= __('puantaj.leave_days') ?>">
              <?= __('puantaj.col_leave') ?>
            </th>
            <th class="py-3.5 px-2 bg-purple-50/50 dark:bg-purple-950/30 text-purple-700 dark:text-purple-300 border-l border-gray-100 dark:border-slate-800" title="<?= __('puantaj.holiday_days') ?>">
              <?= __('puantaj.col_holiday') ?>
            </th>
            <th class="py-3.5 px-2 bg-rose-50/70 dark:bg-rose-950/40 text-rose-800 dark:text-rose-300 border-l border-gray-100 dark:border-slate-800" title="<?= __('puantaj.absent_days') ?>">
              <?= __('puantaj.col_absent') ?>
            </th>
            <th class="py-3.5 px-2 bg-slate-50 dark:bg-slate-800/60 text-slate-600 dark:text-slate-300 border-l border-gray-100 dark:border-slate-800" title="<?= __('puantaj.break_time') ?>">
              <?= __('puantaj.col_break') ?>
            </th>
          </tr>
        </thead>

        <!-- Table Body -->
        <tbody class="divide-y divide-gray-100 dark:divide-slate-800/80 bg-white dark:bg-slate-900">
          <?php if (empty($matrix)): ?>
            <tr>
              <td colspan="<?= $daysInMonth + 9 ?>" class="py-12 text-center text-sm text-gray-400">
                <?= __('puantaj.no_records') ?>
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($matrix as $rIdx => $row): ?>
              <?php 
                $emp = $row['employee'];
                $empName = trim($emp['first_name'] . ' ' . $emp['last_name']);
                $empCode = $emp['employee_code'] ?? ('EMP' . str_pad((string)$emp['id'], 5, '0', STR_PAD_LEFT));
                $empSearchKey = mb_strtolower($empName . ' ' . $empCode . ' ' . ($emp['department_name'] ?? ''));
              ?>
              <tr x-show="matchesSearch(<?= json_encode($empSearchKey) ?>)" 
                  class="hover:bg-slate-50/70 dark:hover:bg-slate-800/40 transition">
                
                <!-- Sticky Employee Cell -->
                <td class="sticky left-0 z-10 bg-white dark:bg-slate-900 py-2.5 px-3.5 text-left border-r border-gray-100 dark:border-slate-800 shadow-sm">
                  <div class="flex items-center gap-2.5 min-w-0">
                    <img src="<?= e(avatar_url($emp['photo'] ?? null, $empName)) ?>" 
                         alt="<?= e($empName) ?>" 
                         class="h-8 w-8 rounded-full object-cover ring-1 ring-gray-200 dark:ring-slate-700 shrink-0">
                    <div class="min-w-0">
                      <div class="font-bold text-gray-900 dark:text-white truncate text-xs hover:text-blue-600 transition" title="<?= e($empName) ?>">
                        <?= e($empName) ?>
                      </div>
                      <div class="text-[10px] text-gray-400 dark:text-slate-500 truncate flex items-center gap-1.5">
                        <span class="font-mono"><?= e($empCode) ?></span>
                        <span>&bull;</span>
                        <span class="truncate"><?= e($emp['department_name'] ?? '—') ?></span>
                      </div>
                    </div>
                  </div>
                </td>

                <!-- Calendar Days 1..N Cells -->
                <?php for ($d = 1; $d <= $daysInMonth; $d++): ?>
                  <?php 
                    $dayData = $row['days'][$d];
                    $dInfo = $daysInfo[$d];
                    $isWeekend = $dInfo['is_weekend'];
                    $isHoliday = $dInfo['is_holiday'];
                    $isToday   = $dInfo['is_today'];

                    // Prepare modal payload
                    $cellPayload = [
                        'employee_name'  => $empName,
                        'employee_code'  => $empCode,
                        'department'     => $emp['department_name'] ?? '—',
                        'photo'          => avatar_url($emp['photo'] ?? null, $empName),
                        'date'           => $dInfo['date'],
                        'day'            => $d,
                        'day_name'       => $dInfo['day_name'],
                        'code'           => $dayData['code'],
                        'label'          => $dayData['label'],
                        'badge_type'     => $dayData['badge_type'],
                        'clock_in'       => $dayData['clock_in'] ?: '—',
                        'clock_out'      => $dayData['clock_out'] ?: ($dayData['is_working_now'] ? __('puantaj.working_now') : '—'),
                        'hours'          => $dayData['hours'],
                        'overtime'       => $dayData['overtime'],
                        'undertime'      => $dayData['undertime'],
                        'break_minutes'  => $dayData['break_minutes'],
                        'holiday_name'   => $dayData['holiday_name'],
                        'leave_name'     => $dayData['leave_name'],
                        'notes'          => $dayData['notes'],
                        'is_working_now' => $dayData['is_working_now'],
                    ];
                    $jsonPayload = htmlspecialchars(json_encode($cellPayload), ENT_QUOTES, 'UTF-8');
                  ?>
                  <td class="p-1 border-l border-gray-100 dark:border-slate-800/60 <?= $isToday ? 'bg-blue-50/30 dark:bg-blue-950/20' : '' ?>"
                      @click="openDayDetail(<?= $jsonPayload ?>)">
                    
                    <!-- Compact Mode -->
                    <template x-if="viewMode === 'compact'">
                      <div class="h-7 w-7 mx-auto rounded-lg flex items-center justify-center text-[11px] cursor-pointer hover:scale-110 transition-transform <?= $dayData['color'] ?>"
                           title="<?= e($dayData['label']) ?>">
                        <?= $dayData['code'] ?>
                      </div>
                    </template>

                    <!-- Detailed Mode -->
                    <template x-if="viewMode === 'detailed'">
                      <div class="min-w-[42px] py-0.5 px-1 rounded-lg text-center cursor-pointer hover:scale-105 transition-transform <?= $dayData['color'] ?>"
                           title="<?= e($dayData['label']) ?>">
                        <div class="text-[10px] font-bold leading-tight"><?= $dayData['code'] ?></div>
                        <?php if (!empty($dayData['hours']) && $dayData['hours'] > 0): ?>
                          <div class="text-[9px] font-mono leading-none mt-0.5"><?= number_format($dayData['hours'], 1) ?><?= __('puantaj.unit_hours_short') ?></div>
                        <?php endif; ?>
                      </div>
                    </template>

                  </td>
                <?php endfor; ?>

                <!-- Summaries Per Employee -->
                <td class="py-2 px-2 font-bold text-emerald-700 dark:text-emerald-400 bg-emerald-50/30 dark:bg-emerald-950/20 border-l border-gray-100 dark:border-slate-800">
                  <?= $row['summary']['present_days'] ?>
                </td>
                <td class="py-2 px-2 font-bold text-blue-700 dark:text-blue-400 bg-blue-50/30 dark:bg-blue-950/20 border-l border-gray-100 dark:border-slate-800">
                  <?= number_format($row['summary']['total_hours'], 1) ?>
                </td>
                <td class="py-2 px-2 font-bold text-teal-700 dark:text-teal-400 bg-teal-50/30 dark:bg-teal-950/20 border-l border-gray-100 dark:border-slate-800">
                  <?= $row['summary']['total_overtime'] > 0 ? '+' . number_format($row['summary']['total_overtime'], 1) : '0' ?>
                </td>
                <td class="py-2 px-2 font-bold text-amber-700 dark:text-amber-400 bg-amber-50/30 dark:bg-amber-950/20 border-l border-gray-100 dark:border-slate-800">
                  <?= $row['summary']['total_undertime'] > 0 ? '-' . number_format($row['summary']['total_undertime'], 1) : '0' ?>
                </td>
                <td class="py-2 px-2 font-bold text-blue-600 dark:text-blue-400 bg-blue-50/20 dark:bg-blue-950/10 border-l border-gray-100 dark:border-slate-800">
                  <?= $row['summary']['leave_days'] ?>
                </td>
                <td class="py-2 px-2 font-bold text-purple-600 dark:text-purple-400 bg-purple-50/20 dark:bg-purple-950/10 border-l border-gray-100 dark:border-slate-800">
                  <?= $row['summary']['holiday_days'] ?>
                </td>
                <td class="py-2 px-2 font-bold text-rose-600 dark:text-rose-400 bg-rose-50/30 dark:bg-rose-950/20 border-l border-gray-100 dark:border-slate-800">
                  <?= $row['summary']['absent_days'] ?>
                </td>
                <td class="py-2 px-2 text-gray-500 dark:text-slate-400 border-l border-gray-100 dark:border-slate-800 font-mono text-[11px]">
                  <?= $row['summary']['total_break_minutes'] ?><?= __('puantaj.unit_minutes_short') ?>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Interactive Day Detail Modal -->
  <div x-show="modalOpen" 
       x-transition:enter="transition ease-out duration-200"
       x-transition:enter-start="opacity-0"
       x-transition:enter-end="opacity-100"
       x-transition:leave="transition ease-in duration-150"
       x-transition:leave-start="opacity-100"
       x-transition:leave-end="opacity-0"
       class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4"
       style="display: none;">
    <div @click.away="modalOpen = false"
         class="relative w-full max-w-md bg-white dark:bg-slate-900 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-800 overflow-hidden transform transition-all p-6 space-y-4">
      
      <!-- Header: Personel & Date -->
      <div class="flex items-start justify-between border-b border-gray-100 dark:border-slate-800 pb-3">
        <div class="flex items-center gap-3">
          <img :src="activeDay.photo" :alt="activeDay.employee_name" class="h-11 w-11 rounded-full object-cover ring-2 ring-blue-500 shadow-sm shrink-0">
          <div>
            <h3 class="text-sm font-bold text-gray-900 dark:text-white" x-text="activeDay.employee_name"></h3>
            <p class="text-xs text-gray-500 dark:text-slate-400" x-text="activeDay.department + ' • ' + activeDay.employee_code"></p>
          </div>
        </div>
        <button type="button" @click="modalOpen = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-slate-200 transition">
          <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
      </div>

      <!-- Date & Status Banner -->
      <div class="flex items-center justify-between p-3 rounded-xl bg-gray-50 dark:bg-slate-800/60 border border-gray-100 dark:border-slate-800">
        <div>
          <div class="text-xs text-gray-400 dark:text-slate-500"><?= __('general.date') ?></div>
          <div class="text-xs font-bold text-gray-900 dark:text-white mt-0.5" x-text="activeDay.date"></div>
        </div>
        <span class="px-3 py-1 rounded-full text-xs font-bold"
              :class="{
                'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300': activeDay.badge_type === 'present',
                'bg-teal-100 text-teal-800 dark:bg-teal-950 dark:text-teal-300': activeDay.badge_type === 'overtime',
                'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300': activeDay.badge_type === 'undertime',
                'bg-blue-100 text-blue-800 dark:bg-blue-950 dark:text-blue-300': activeDay.badge_type === 'leave',
                'bg-purple-100 text-purple-800 dark:bg-purple-950 dark:text-purple-300': activeDay.badge_type === 'holiday',
                'bg-rose-100 text-rose-800 dark:bg-rose-950 dark:text-rose-300': activeDay.badge_type === 'absent',
                'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300': activeDay.badge_type === 'weekend' || activeDay.badge_type === 'future'
              }"
              x-text="activeDay.label"></span>
      </div>

      <!-- 6 Metrics Grid -->
      <div class="grid grid-cols-2 gap-2.5 text-xs">
        <div class="p-2.5 rounded-xl border border-gray-100 dark:border-slate-800 bg-white dark:bg-slate-800/40">
          <span class="text-gray-400 dark:text-slate-500 flex items-center gap-1">
            <span>🟢</span>
            <span><?= __('puantaj.clock_in') ?></span>
          </span>
          <div class="text-sm font-bold font-mono text-gray-900 dark:text-white mt-1" x-text="activeDay.clock_in"></div>
        </div>

        <div class="p-2.5 rounded-xl border border-gray-100 dark:border-slate-800 bg-white dark:bg-slate-800/40">
          <span class="text-gray-400 dark:text-slate-500 flex items-center gap-1">
            <span>🔴</span>
            <span><?= __('puantaj.clock_out') ?></span>
          </span>
          <div class="text-sm font-bold font-mono text-gray-900 dark:text-white mt-1" x-text="activeDay.clock_out"></div>
        </div>

        <div class="p-2.5 rounded-xl border border-gray-100 dark:border-slate-800 bg-white dark:bg-slate-800/40">
          <span class="text-gray-400 dark:text-slate-500 flex items-center gap-1">
            <span>☕</span>
            <span><?= __('puantaj.break_time') ?></span>
          </span>
          <div class="text-sm font-bold text-gray-900 dark:text-white mt-1">
            <span x-text="activeDay.break_minutes"></span> <?= __('puantaj.unit_minutes') ?>
          </div>
        </div>

        <div class="p-2.5 rounded-xl border border-gray-100 dark:border-slate-800 bg-white dark:bg-slate-800/40">
          <span class="text-gray-400 dark:text-slate-500 flex items-center gap-1">
            <span>⏱️</span>
            <span><?= __('puantaj.net_worked_hours') ?></span>
          </span>
          <div class="text-sm font-bold text-emerald-600 dark:text-emerald-400 mt-1">
            <span x-text="activeDay.hours"></span> <?= __('puantaj.unit_hours') ?>
          </div>
        </div>

        <div class="p-2.5 rounded-xl border border-teal-100 dark:border-teal-900/50 bg-teal-50/50 dark:bg-teal-950/30">
          <span class="text-teal-700 dark:text-teal-400 font-semibold flex items-center gap-1">
            <span>⚡</span>
            <span><?= __('puantaj.overtime_hours') ?></span>
          </span>
          <div class="text-sm font-bold text-teal-700 dark:text-teal-300 mt-1">
            +<span x-text="activeDay.overtime"></span> <?= __('puantaj.unit_hours') ?>
          </div>
        </div>

        <div class="p-2.5 rounded-xl border border-amber-100 dark:border-amber-900/50 bg-amber-50/50 dark:bg-amber-950/30">
          <span class="text-amber-700 dark:text-amber-400 font-semibold flex items-center gap-1">
            <span>⏳</span>
            <span><?= __('puantaj.undertime_hours') ?></span>
          </span>
          <div class="text-sm font-bold text-amber-700 dark:text-amber-300 mt-1">
            -<span x-text="activeDay.undertime"></span> <?= __('puantaj.unit_hours') ?>
          </div>
        </div>
      </div>

      <!-- Extra Note -->
      <template x-if="activeDay.holiday_name || activeDay.leave_name || activeDay.notes">
        <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-800/70 border border-slate-200/80 dark:border-slate-700 text-xs">
          <div class="font-bold text-gray-700 dark:text-slate-200 mb-1"><?= __('puantaj.note_detail') ?>:</div>
          <div class="text-gray-600 dark:text-slate-300 leading-relaxed" 
               x-text="activeDay.holiday_name || activeDay.leave_name || activeDay.notes"></div>
        </div>
      </template>

      <!-- Footer -->
      <div class="pt-2 flex justify-end">
        <button type="button" @click="modalOpen = false" class="rounded-xl bg-gray-900 dark:bg-slate-800 px-5 py-2 text-xs font-semibold text-white hover:bg-gray-800 dark:hover:bg-slate-700 transition">
          <?= __('general.close') ?>
        </button>
      </div>

    </div>
  </div>

  <!-- Edit Status Legend Item Modal -->
  <div x-show="legendEditModalOpen" 
       x-transition:enter="transition ease-out duration-200"
       x-transition:enter-start="opacity-0"
       x-transition:enter-end="opacity-100"
       x-transition:leave="transition ease-in duration-150"
       x-transition:leave-start="opacity-100"
       x-transition:leave-end="opacity-0"
       class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4"
       style="display: none;">
    <div @click.away="legendEditModalOpen = false"
         class="relative w-full max-w-md bg-white dark:bg-slate-900 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-800 overflow-hidden transform transition-all p-6 space-y-4">
      
      <div class="flex items-center justify-between border-b border-gray-100 dark:border-slate-800 pb-3">
        <div class="flex items-center gap-2.5">
          <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 border border-blue-200/60 dark:border-blue-800/60 text-sm">
            ✏️
          </span>
          <h3 class="text-sm font-bold text-gray-900 dark:text-white"><?= __('puantaj.edit_legend_title') ?></h3>
        </div>
        <button type="button" @click="legendEditModalOpen = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-slate-200 transition">
          <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
      </div>

      <p class="text-xs text-gray-500 dark:text-slate-400 leading-relaxed">
        <?= __('puantaj.edit_legend_hint') ?>
      </p>

      <!-- Preview Badge Card -->
      <div class="p-3.5 rounded-xl bg-gray-50 dark:bg-slate-800/60 border border-gray-100 dark:border-slate-800 flex items-center justify-between">
        <div class="text-xs font-semibold text-gray-500 dark:text-slate-400"><?= __('puantaj.preview') ?>:</div>
        <div class="flex items-center gap-2">
          <span class="inline-flex items-center justify-center min-w-[24px] px-2 py-0.5 rounded-md text-xs"
                :class="activeLegendEdit.badge_class">
            <span x-text="editForm.code || activeLegendEdit.code"></span>
          </span>
          <span class="text-xs font-bold text-gray-900 dark:text-white"
                x-text="editForm.label || activeLegendEdit.label"></span>
        </div>
      </div>

      <form @submit.prevent="saveLegendEdit()" class="space-y-4">
        <!-- Short Code Input -->
        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1">
            <?= __('puantaj.edit_legend_code') ?> (1-4 Karakter)
          </label>
          <input type="text" 
                 x-model="editForm.code" 
                 maxlength="5" 
                 class="w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs text-gray-900 dark:text-white font-mono uppercase focus:border-blue-600 focus:outline-none" 
                 required>
        </div>

        <!-- Label Input -->
        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1">
            <?= __('puantaj.edit_legend_label') ?>
          </label>
          <input type="text" 
                 x-model="editForm.label" 
                 maxlength="100" 
                 class="w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none" 
                 required>
        </div>

        <div class="pt-3 flex items-center justify-between border-t border-gray-100 dark:border-slate-800">
          <button type="button" 
                  @click="resetLegendToDefault()" 
                  class="text-xs font-semibold text-rose-600 dark:text-rose-400 hover:underline cursor-pointer">
            <?= __('puantaj.edit_legend_reset') ?>
          </button>
          <div class="flex items-center gap-2">
            <button type="button" 
                    @click="legendEditModalOpen = false" 
                    class="px-3.5 py-1.5 rounded-xl border border-gray-300 dark:border-slate-700 text-xs font-semibold text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-800 transition cursor-pointer">
              <?= __('general.cancel') ?>
            </button>
            <button type="submit" 
                    :disabled="isSavingLegend"
                    class="px-4 py-1.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-xs font-semibold text-white shadow-sm transition disabled:opacity-50 cursor-pointer">
              <span x-show="!isSavingLegend"><?= __('puantaj.edit_legend_save') ?></span>
              <span x-show="isSavingLegend">...</span>
            </button>
          </div>
        </div>
      </form>

    </div>
  </div>

</div>

<script>
function puantajManager() {
  const initialLegend = <?= json_encode($legendDefs, JSON_UNESCAPED_UNICODE) ?>;
  return {
    viewMode: 'compact',
    searchQuery: '',
    modalOpen: false,
    activeDay: {},
    legendItems: initialLegend,
    legendEditModalOpen: false,
    activeLegendEdit: {},
    editForm: { id: '', code: '', label: '' },
    isSavingLegend: false,

    matchesSearch(key) {
      if (!this.searchQuery.trim()) return true;
      const q = this.searchQuery.toLowerCase().trim();
      return key.includes(q);
    },

    openDayDetail(payload) {
      this.activeDay = payload;
      this.modalOpen = true;
    },

    openLegendEditor(legId) {
      const item = this.legendItems[legId] || initialLegend[legId];
      if (!item) return;
      this.activeLegendEdit = item;
      this.editForm = {
        id: legId,
        code: item.code,
        label: item.label
      };
      this.legendEditModalOpen = true;
    },

    async saveLegendEdit() {
      this.isSavingLegend = true;
      try {
        const res = await fetch('<?= url("puantaj/update-legend") ?>', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '<?= csrf_token() ?>'
          },
          body: JSON.stringify(this.editForm)
        });
        const result = await res.json();
        if (result.success) {
          this.legendItems[this.editForm.id].code = this.editForm.code;
          this.legendItems[this.editForm.id].label = this.editForm.label;
          this.legendEditModalOpen = false;
        } else {
          alert(result.message || 'Error saving legend');
        }
      } catch (e) {
        console.error(e);
        alert('Server communication error');
      } finally {
        this.isSavingLegend = false;
      }
    },

    async resetLegendToDefault() {
      if (!confirm('<?= __('puantaj.edit_legend_reset') ?>?')) return;
      this.isSavingLegend = true;
      try {
        const res = await fetch('<?= url("puantaj/update-legend") ?>', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '<?= csrf_token() ?>'
          },
          body: JSON.stringify({ id: this.editForm.id, reset: 1 })
        });
        const result = await res.json();
        if (result.success) {
          const def = this.activeLegendEdit.default_label;
          const defCode = this.activeLegendEdit.default_code;
          this.legendItems[this.editForm.id].code = defCode;
          this.legendItems[this.editForm.id].label = def;
          this.legendEditModalOpen = false;
        }
      } catch (e) {
        console.error(e);
      } finally {
        this.isSavingLegend = false;
      }
    }
  };
}
</script>