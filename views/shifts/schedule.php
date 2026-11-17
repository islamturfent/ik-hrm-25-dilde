<div class="space-y-6" x-data="{
  showBulkModal: false,
  targetType: 'all', // 'all', 'department', 'selected'
  selectedDept: '<?= (int) ($selectedDeptId ?? 0) ?>',
  bulkShiftId: '<?= !empty($shifts) ? $shifts[0]['id'] : '' ?>',
  bulkStartDate: '<?= e($startOfWeek) ?>',
  bulkEndDate: '<?= e($endOfWeek) ?>',
  skipWeekends: true,

  showQuickModal: false,
  quickEmpId: '',
  quickEmpName: '',
  quickDate: '',
  quickShiftId: '',

  openQuickAssign(empId, empName, date, currentShiftId = '') {
    this.quickEmpId = empId;
    this.quickEmpName = empName;
    this.quickDate = date;
    this.quickShiftId = currentShiftId || '<?= !empty($shifts) ? $shifts[0]['id'] : '' ?>';
    this.showQuickModal = true;
  }
}">
  <!-- Top Navigation & Action Header -->
  <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm print:hidden">
    <div>
      <div class="flex items-center gap-3">
        <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-indigo-50 dark:bg-indigo-950/60 text-indigo-600 dark:text-indigo-400">
          <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
          </svg>
        </div>
        <div>
          <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= __('shifts.shift_schedule') ?></h1>
          <p class="text-xs sm:text-sm text-gray-500 dark:text-slate-400 mt-0.5">
            <?= __('shifts.week_of') ?>: <span class="font-semibold text-gray-800 dark:text-slate-200"><?= date('d.m.Y', strtotime($startOfWeek)) ?> &ndash; <?= date('d.m.Y', strtotime($endOfWeek)) ?></span>
          </p>
        </div>
      </div>
    </div>

    <!-- Navigation Controls & Action Buttons -->
    <div class="flex items-center gap-2.5 flex-wrap">
      <!-- Date Week Pager -->
      <div class="inline-flex rounded-xl bg-gray-100 dark:bg-slate-800 p-1 text-xs shadow-inner">
        <a href="<?= url('shifts/schedule?date=' . $prevWeek . ($selectedDeptId ? '&department_id=' . $selectedDeptId : '')) ?>" class="px-2.5 py-1.5 rounded-lg text-gray-600 dark:text-slate-300 hover:bg-white dark:hover:bg-slate-700 transition" title="<?= __('shifts.previous_week') ?? 'Önceki Hafta' ?>">
          &larr; <?= __('shifts.prev_week') ?? 'Önceki' ?>
        </a>
        <a href="<?= url('shifts/schedule' . ($selectedDeptId ? '?department_id=' . $selectedDeptId : '')) ?>" class="px-3 py-1.5 rounded-lg <?= $isCurrentWeek ? 'bg-white dark:bg-slate-700 font-bold text-blue-600 dark:text-white shadow-sm' : 'text-gray-600 dark:text-slate-300 hover:bg-white dark:hover:bg-slate-700' ?> transition">
          <?= __('shifts.this_week') ?? 'Bugün' ?>
        </a>
        <a href="<?= url('shifts/schedule?date=' . $nextWeek . ($selectedDeptId ? '&department_id=' . $selectedDeptId : '')) ?>" class="px-2.5 py-1.5 rounded-lg text-gray-600 dark:text-slate-300 hover:bg-white dark:hover:bg-slate-700 transition" title="<?= __('shifts.next_week') ?? 'Sonraki Hafta' ?>">
          <?= __('shifts.next_week') ?? 'Sonraki' ?> &rarr;
        </a>
      </div>

      <!-- Bulk Assignment Modal Trigger -->
      <?php if (Auth::isHR()): ?>
        <button type="button" @click="showBulkModal = true" class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-3.5 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-indigo-700 transition">
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
          </svg>
          <?= __('shifts.bulk_assign') ?? 'Toplu Vardiya Ata' ?>
        </button>
      <?php endif; ?>

      <!-- Export Excel (CSV) -->
      <a href="<?= url('shifts/schedule/export?date=' . $startOfWeek . ($selectedDeptId ? '&department_id=' . $selectedDeptId : '')) ?>" class="inline-flex items-center gap-1.5 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2.5 text-xs font-semibold text-gray-700 dark:text-slate-200 shadow-sm hover:bg-gray-50 dark:hover:bg-slate-700 transition">
        <svg class="h-4 w-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
        </svg>
        <?= __('shifts.export_excel') ?? 'Excel İndir' ?>
      </a>

      <!-- Print Button -->
      <button onclick="window.print()" type="button" class="inline-flex items-center gap-1.5 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2.5 text-xs font-semibold text-gray-700 dark:text-slate-200 shadow-sm hover:bg-gray-50 dark:hover:bg-slate-700 transition">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
        </svg>
        <?= __('shifts.print') ?? 'Yazdır' ?>
      </button>

      <!-- Manage Templates -->
      <a href="<?= url('shifts') ?>" class="rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-xs font-semibold text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-700 transition">
        <?= __('shifts.manage_templates') ?>
      </a>
    </div>
  </div>

  <!-- Filter & PDKS Deviation Stats Bar -->
  <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white dark:bg-slate-900 p-4 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm print:hidden">
    <!-- Department Filter Dropdown -->
    <div class="flex items-center gap-3">
      <span class="text-xs font-bold text-gray-500 uppercase tracking-wider"><?= __('employees.department') ?? 'Departman' ?>:</span>
      <form method="GET" action="<?= url('shifts/schedule') ?>" class="flex items-center gap-2">
        <?php if (!empty($startOfWeek)): ?>
          <input type="hidden" name="date" value="<?= e($startOfWeek) ?>">
        <?php endif; ?>
        <select name="department_id" onchange="this.form.submit()" class="rounded-xl border border-gray-200 dark:border-slate-700 bg-gray-50 dark:bg-slate-800 px-3 py-1.5 text-xs font-semibold text-gray-800 dark:text-slate-200 focus:outline-none focus:ring-1 focus:ring-blue-600">
          <option value="0"><?= __('shifts.all_departments') ?? 'Tüm Departmanlar' ?> (<?= count($employees) ?> Personel)</option>
          <?php foreach ($departments as $d): ?>
            <option value="<?= $d['id'] ?>" <?= $selectedDeptId === (int)$d['id'] ? 'selected' : '' ?>>
              <?= e($d['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </form>
    </div>

    <!-- PDKS Real-Time Deviation Summary Chips -->
    <div class="flex items-center gap-2 text-xs flex-wrap">
      <span class="text-gray-400 text-[11px] font-semibold uppercase tracking-wider mr-1">PDKS Uyumu:</span>
      <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300 font-semibold border border-emerald-200 dark:border-emerald-900/60" title="Zamanında gelenler">
        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
        <span><?= $stats['on_time'] ?> <?= __('shifts.on_time') ?? 'Zamanında' ?></span>
      </span>
      <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-300 font-semibold border border-amber-200 dark:border-amber-900/60" title="5 dakikadan fazla gecikenler">
        <span class="h-2 w-2 rounded-full bg-amber-500"></span>
        <span><?= $stats['late'] ?> <?= __('shifts.late') ?? 'Gecikme' ?></span>
      </span>
      <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-blue-50 dark:bg-blue-950/40 text-blue-700 dark:text-blue-300 font-semibold border border-blue-200 dark:border-blue-900/60" title="Vardiya bitiminden sonra çalışanlar">
        <span class="h-2 w-2 rounded-full bg-blue-500"></span>
        <span><?= $stats['overtime'] ?> <?= __('shifts.overtime') ?? 'Fazla Mesai' ?></span>
      </span>
      <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-300 font-semibold border border-rose-200 dark:border-rose-900/60" title="Geçmiş vardiyada giriş yapmayanlar">
        <span class="h-2 w-2 rounded-full bg-rose-500"></span>
        <span><?= $stats['absent'] ?> <?= __('shifts.absent') ?? 'Giriş Yok' ?></span>
      </span>
    </div>
  </div>

  <!-- Weekly Interactive Schedule Grid -->
  <div class="overflow-x-auto rounded-2xl bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 shadow-sm p-4">
    <table class="min-w-full text-left text-xs divide-y divide-gray-200 dark:divide-slate-800">
      <thead class="bg-gray-50 dark:bg-slate-800/60 uppercase tracking-wider text-gray-500 font-bold">
        <tr>
          <th class="py-3 px-4 w-56 sticky left-0 bg-gray-50 dark:bg-slate-800 z-10"><?= __('employees.employee') ?? 'Personel' ?></th>
          <?php for ($i = 0; $i < 7; $i++): 
            $dayDate = date('Y-m-d', strtotime("$startOfWeek +$i days"));
            $isToday = ($dayDate === date('Y-m-d'));
          ?>
            <th class="py-3 px-2 text-center <?= $isToday ? 'bg-blue-50/70 dark:bg-blue-950/40 text-blue-600 dark:text-blue-400 rounded-t-xl' : '' ?>">
              <div class="font-bold text-xs"><?= date('D', strtotime($dayDate)) ?></div>
              <div class="text-[10px] text-gray-400 font-normal"><?= date('d M', strtotime($dayDate)) ?></div>
              <?php if ($isToday): ?>
                <span class="inline-block px-1.5 py-0.5 rounded text-[9px] bg-blue-600 text-white font-bold mt-0.5"><?= __('shifts.today') ?? 'Bugün' ?></span>
              <?php endif; ?>
            </th>
          <?php endfor; ?>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100 dark:divide-slate-800 text-gray-700 dark:text-slate-300">
        <?php if (empty($employees)): ?>
          <tr>
            <td colspan="8" class="py-12 text-center text-gray-400">
              <?= __('shifts.no_employees') ?? 'Bu departmanda aktif çalışan bulunamadı.' ?>
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($employees as $emp): ?>
            <tr class="hover:bg-gray-50/70 dark:hover:bg-slate-800/40 transition">
              <!-- Employee Info (Sticky Left Column) -->
              <td class="py-3 px-4 font-bold text-gray-900 dark:text-white sticky left-0 bg-white dark:bg-slate-900 z-10 shadow-[2px_0_5px_-2px_rgba(0,0,0,0.05)] whitespace-nowrap">
                <div class="text-xs"><?= e(($emp['first_name'] ?? '') . ' ' . ($emp['last_name'] ?? '')) ?></div>
                <div class="text-[10px] text-gray-400 font-normal">
                  <?= e($emp['employee_code'] ?? '') ?> &bull; <?= e($emp['department_name'] ?? 'Genel') ?>
                </div>
              </td>

              <!-- 7 Days Grid -->
              <?php for ($i = 0; $i < 7; $i++): 
                $dayDate   = date('Y-m-d', strtotime("$startOfWeek +$i days"));
                $isToday   = ($dayDate === date('Y-m-d'));
                $assigned  = $grid[$emp['id']][$dayDate] ?? null;
                $attLog    = $attendanceGrid[$emp['id']][$dayDate] ?? null;

                // PDKS Deviation Analysis
                $deviation = null;
                if ($assigned) {
                    $shiftStart = $assigned['start_time'];
                    $shiftEnd   = $assigned['end_time'];

                    if ($attLog && !empty($attLog['clock_in'])) {
                        $diffStartMin = round((strtotime($attLog['clock_in']) - strtotime($shiftStart)) / 60);
                        if ($diffStartMin > 5) {
                            $deviation = [
                                'type'  => 'late',
                                'label' => $diffStartMin . ' dk geç',
                                'badge' => 'bg-amber-100 text-amber-800 dark:bg-amber-950/80 dark:text-amber-300 border border-amber-200 dark:border-amber-800'
                            ];
                        } else {
                            $deviation = [
                                'type'  => 'ontime',
                                'label' => __('shifts.on_time') ?? 'Zamanında',
                                'badge' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/80 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800'
                            ];
                        }

                        if (!empty($attLog['clock_out'])) {
                            $diffEndMin = round((strtotime($attLog['clock_out']) - strtotime($shiftEnd)) / 60);
                            if ($diffEndMin > 30) {
                                $deviation['overtime'] = '+' . $diffEndMin . ' dk mesai';
                            } elseif ($diffEndMin < -10) {
                                $deviation['early'] = abs($diffEndMin) . ' dk erken';
                            }
                        }
                    } elseif ($dayDate < date('Y-m-d')) {
                        $deviation = [
                            'type'  => 'absent',
                            'label' => __('shifts.absent_no_show') ?? 'Giriş Yok',
                            'badge' => 'bg-rose-100 text-rose-800 dark:bg-rose-950/80 dark:text-rose-300 border border-rose-200 dark:border-rose-800'
                        ];
                    }
                }
              ?>
                <td class="py-2 px-1.5 text-center align-top <?= $isToday ? 'bg-blue-50/30 dark:bg-blue-950/20' : '' ?>">
                  <div class="min-h-[64px] flex flex-col justify-center items-center gap-1 p-1 rounded-xl group/cell relative hover:bg-gray-100/60 dark:hover:bg-slate-800/60 transition">
                    <?php if ($assigned): ?>
                      <!-- Scheduled Shift Badge -->
                      <div class="w-full text-center rounded-lg px-2 py-1.5 text-[11px] font-bold text-white shadow-sm cursor-pointer hover:opacity-90 transition"
                           style="background-color: <?= e($assigned['shift_color'] ?? '#3B82F6') ?>"
                           <?php if (Auth::isHR()): ?>
                             @click="openQuickAssign('<?= $emp['id'] ?>', '<?= e(addslashes(($emp['first_name'] ?? '') . ' ' . ($emp['last_name'] ?? ''))) ?>', '<?= $dayDate ?>', '<?= $assigned['shift_id'] ?>')"
                           <?php endif; ?>
                           title="<?= e($assigned['shift_name']) ?> (<?= substr($assigned['start_time'], 0, 5) ?> - <?= substr($assigned['end_time'], 0, 5) ?>)">
                        <div class="truncate"><?= e($assigned['shift_name']) ?></div>
                        <div class="text-[9px] font-normal opacity-90"><?= substr($assigned['start_time'], 0, 5) ?>-<?= substr($assigned['end_time'], 0, 5) ?></div>
                      </div>

                      <!-- PDKS Deviation Tag -->
                      <?php if ($deviation): ?>
                        <div class="mt-0.5 inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[9px] font-semibold <?= $deviation['badge'] ?? '' ?> max-w-full truncate"
                             title="Giriş: <?= !empty($attLog['clock_in']) ? $attLog['clock_in'] : 'Yok' ?> &bull; Çıkış: <?= !empty($attLog['clock_out']) ? $attLog['clock_out'] : 'Yok' ?>">
                          <span><?= e($deviation['label']) ?></span>
                        </div>
                        <?php if (!empty($deviation['overtime'])): ?>
                          <span class="inline-block text-[8px] font-bold text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-950/60 px-1 rounded truncate">
                            <?= e($deviation['overtime']) ?>
                          </span>
                        <?php endif; ?>
                      <?php endif; ?>

                    <?php else: ?>
                      <!-- No Shift Assigned / Quick Assign Trigger -->
                      <?php if (Auth::isHR()): ?>
                        <button type="button" 
                                @click="openQuickAssign('<?= $emp['id'] ?>', '<?= e(addslashes(($emp['first_name'] ?? '') . ' ' . ($emp['last_name'] ?? ''))) ?>', '<?= $dayDate ?>')"
                                class="opacity-0 group-hover/cell:opacity-100 rounded-lg border border-dashed border-gray-300 dark:border-slate-700 px-2 py-1 text-[10px] text-gray-500 hover:border-blue-500 hover:text-blue-600 transition">
                          + Ata
                        </button>
                      <?php else: ?>
                        <span class="text-gray-300 dark:text-slate-700 text-xs">&ndash;</span>
                      <?php endif; ?>
                    <?php endif; ?>
                  </div>
                </td>
              <?php endfor; ?>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- 1. BULK SHIFT ASSIGNMENT MODAL (Alpine.js) -->
  <div x-show="showBulkModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto print:hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-0">
      <div x-show="showBulkModal" x-transition.opacity class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" @click="showBulkModal = false"></div>

      <div x-show="showBulkModal" x-transition class="relative transform overflow-hidden rounded-2xl bg-white dark:bg-slate-900 p-6 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-gray-100 dark:border-slate-800">
        <div class="flex items-center justify-between border-b border-gray-100 dark:border-slate-800 pb-4">
          <div class="flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 dark:bg-indigo-950/60 text-indigo-600 dark:text-indigo-400">
              <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
              </svg>
            </div>
            <div>
              <h3 class="text-base font-bold text-gray-900 dark:text-white"><?= __('shifts.bulk_assign') ?? 'Toplu Vardiya Atama' ?></h3>
              <p class="text-xs text-gray-500 mt-0.5">Departman veya tüm personele tarih aralığıyla hızlı vardiya dağıtımı</p>
            </div>
          </div>
          <button @click="showBulkModal = false" type="button" class="text-gray-400 hover:text-gray-500">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
          </button>
        </div>

        <form method="POST" action="<?= url('shifts/bulk-assign') ?>" class="mt-5 space-y-4">
          <?= csrf_field() ?>

          <!-- Target Selection -->
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('shifts.target_audience') ?? 'Atama Yapılacak Grup' ?></label>
            <div class="grid grid-cols-2 gap-2 mt-1.5">
              <label class="flex items-center gap-2 p-2.5 rounded-xl border border-gray-200 dark:border-slate-700 cursor-pointer text-xs font-semibold"
                     :class="targetType === 'all' ? 'bg-indigo-50 border-indigo-500 text-indigo-700 dark:bg-indigo-950/40 dark:text-indigo-300' : 'text-gray-700 dark:text-slate-300'">
                <input type="radio" name="target_type" value="all" x-model="targetType" class="text-indigo-600">
                <span><?= __('shifts.all_employees') ?? 'Tüm Personel' ?></span>
              </label>

              <label class="flex items-center gap-2 p-2.5 rounded-xl border border-gray-200 dark:border-slate-700 cursor-pointer text-xs font-semibold"
                     :class="targetType === 'department' ? 'bg-indigo-50 border-indigo-500 text-indigo-700 dark:bg-indigo-950/40 dark:text-indigo-300' : 'text-gray-700 dark:text-slate-300'">
                <input type="radio" name="target_type" value="department" x-model="targetType" class="text-indigo-600">
                <span><?= __('employees.department') ?? 'Departman Bazlı' ?></span>
              </label>
            </div>
          </div>

          <!-- Department Selector if department chosen -->
          <div x-show="targetType === 'department'" class="space-y-1">
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('employees.department') ?? 'Departman Seçin' ?></label>
            <select name="department_id" class="w-full rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs text-gray-900 dark:text-white">
              <?php foreach ($departments as $d): ?>
                <option value="<?= $d['id'] ?>"><?= e($d['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <!-- Shift Template Selector -->
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('shifts.shift_template') ?? 'Uygulanacak Vardiya' ?></label>
            <select name="shift_id" x-model="bulkShiftId" required class="mt-1 w-full rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs text-gray-900 dark:text-white">
              <?php foreach ($shifts as $s): ?>
                <option value="<?= $s['id'] ?>"><?= e($s['name']) ?> (<?= substr($s['start_time'], 0, 5) ?> - <?= substr($s['end_time'], 0, 5) ?>)</option>
              <?php endforeach; ?>
            </select>
          </div>

          <!-- Date Range Pickers -->
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('attendance.start_date') ?? 'Başlangıç Tarihi' ?></label>
              <input type="date" name="start_date" x-model="bulkStartDate" required class="mt-1 w-full rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs text-gray-900 dark:text-white">
            </div>
            <div>
              <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('attendance.end_date') ?? 'Bitiş Tarihi' ?></label>
              <input type="date" name="end_date" x-model="bulkEndDate" required class="mt-1 w-full rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs text-gray-900 dark:text-white">
            </div>
          </div>

          <!-- Skip Weekends Checkbox -->
          <div class="pt-2">
            <label class="flex items-center gap-2 cursor-pointer">
              <input type="checkbox" name="skip_weekends" value="1" x-model="skipWeekends" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
              <span class="text-xs text-gray-700 dark:text-slate-300 font-medium"><?= __('shifts.skip_weekends') ?? 'Hafta sonlarını atla (Cumartesi & Pazar günleri atanmasın)' ?></span>
            </label>
          </div>

          <!-- Buttons -->
          <div class="mt-6 flex items-center justify-end gap-3 pt-4 border-t border-gray-100 dark:border-slate-800">
            <button @click="showBulkModal = false" type="button" class="rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-4 py-2 text-xs font-semibold text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-700 transition">
              <?= __('general.cancel') ?>
            </button>
            <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2 text-xs font-semibold text-white shadow-sm hover:bg-indigo-700 transition">
              <?= __('shifts.apply_bulk_shifts') ?? 'Toplu Vardiyaları Ata' ?>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- 2. QUICK INDIVIDUAL SHIFT ASSIGN MODAL (Alpine.js) -->
  <div x-show="showQuickModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto print:hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-0">
      <div x-show="showQuickModal" x-transition.opacity class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" @click="showQuickModal = false"></div>

      <div x-show="showQuickModal" x-transition class="relative transform overflow-hidden rounded-2xl bg-white dark:bg-slate-900 p-6 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-md border border-gray-100 dark:border-slate-800">
        <div class="flex items-center justify-between border-b border-gray-100 dark:border-slate-800 pb-3">
          <div>
            <h3 class="text-sm font-bold text-gray-900 dark:text-white"><?= __('shifts.assign_shift') ?? 'Vardiya Ata / Değiştir' ?></h3>
            <p class="text-xs text-gray-400 mt-0.5"><span x-text="quickEmpName"></span> &bull; <span x-text="quickDate"></span></p>
          </div>
          <button @click="showQuickModal = false" type="button" class="text-gray-400 hover:text-gray-500">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
          </button>
        </div>

        <form method="POST" action="<?= url('shifts/assign') ?>" class="mt-4 space-y-4">
          <?= csrf_field() ?>
          <input type="hidden" name="employee_id" :value="quickEmpId">
          <input type="hidden" name="date" :value="quickDate">

          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('shifts.shift_template') ?? 'Vardiya Seçin' ?></label>
            <select name="shift_id" x-model="quickShiftId" required class="mt-1 w-full rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs text-gray-900 dark:text-white">
              <?php foreach ($shifts as $s): ?>
                <option value="<?= $s['id'] ?>"><?= e($s['name']) ?> (<?= substr($s['start_time'], 0, 5) ?> - <?= substr($s['end_time'], 0, 5) ?>)</option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="mt-5 flex items-center justify-end gap-3 pt-3 border-t border-gray-100 dark:border-slate-800">
            <button @click="showQuickModal = false" type="button" class="rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-4 py-2 text-xs font-semibold text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-700 transition">
              <?= __('general.cancel') ?>
            </button>
            <button type="submit" class="rounded-xl bg-blue-600 px-5 py-2 text-xs font-semibold text-white shadow-sm hover:bg-blue-700 transition">
              <?= __('shifts.assign') ?? 'Ata' ?>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
