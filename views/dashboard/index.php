<div class="space-y-6">
  <!-- Welcome header -->
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm">
    <div>
      <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
        <?= __('dashboard.welcome_headline', ['name' => e(Auth::name())]) ?>
      </h1>
      <p class="text-sm text-gray-500 dark:text-slate-400 mt-1"><?= __('dashboard.welcome_sub') ?></p>
    </div>

    <!-- Quick Clock-In / Out Button if employee linked -->
    <div class="flex items-center gap-3">
      <?php if (!empty(Auth::user()['employee_id'])): ?>
        <?php if (!$todayAttendance || !$todayAttendance['clock_in']): ?>
          <form method="POST" action="<?= url('attendance/clock-in') ?>">
            <?= csrf_field() ?>
            <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-emerald-700 transition">
              <span class="h-2 w-2 rounded-full bg-emerald-200 animate-pulse"></span>
              <?= __('dashboard.clock_in_now') ?>
            </button>
          </form>
        <?php elseif (!$todayAttendance['clock_out']): ?>
          <form method="POST" action="<?= url('attendance/clock-out') ?>">
            <?= csrf_field() ?>
            <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-amber-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-amber-700 transition">
              <span class="h-2 w-2 rounded-full bg-amber-200 animate-pulse"></span>
              <?= __('dashboard.clock_out', ['time' => e($todayAttendance['clock_in'])]) ?>
            </button>
          </form>
        <?php else: ?>
          <span class="inline-flex items-center gap-2 rounded-xl bg-gray-100 dark:bg-slate-800 px-4 py-2.5 text-sm font-medium text-gray-600 dark:text-slate-300">
            ✅ <?= __('dashboard.clocked_out', ['hours' => e($todayAttendance['hours_worked'])]) ?>
          </span>
        <?php endif; ?>
      <?php endif; ?>

      <a href="<?= url('leaves/create') ?>" class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 transition">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        <?= __('leaves.request_leave') ?>
      </a>
    </div>
  </div>

  <!-- KPI Stats Grid -->
  <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
    <!-- Stat 1 -->
    <div class="relative overflow-hidden rounded-2xl bg-white dark:bg-slate-900 p-5 border border-gray-100 dark:border-slate-800 shadow-sm">
      <div class="flex items-center justify-between">
        <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider"><?= __('employees.total_employees') ?></span>
        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 dark:bg-blue-950/40 text-blue-600 dark:text-blue-400">
          <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
        </div>
      </div>
      <div class="mt-4 flex items-baseline">
        <span class="text-3xl font-extrabold text-gray-900 dark:text-white"><?= e($stats['total_employees']) ?></span>
        <span class="ml-2 text-xs text-emerald-600 font-semibold"><?= __('dashboard.active_staff') ?></span>
      </div>
    </div>

    <!-- Stat 2 -->
    <div class="relative overflow-hidden rounded-2xl bg-white dark:bg-slate-900 p-5 border border-gray-100 dark:border-slate-800 shadow-sm">
      <div class="flex items-center justify-between">
        <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider"><?= __('dashboard.present_today') ?></span>
        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400">
          <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
      </div>
      <div class="mt-4 flex items-baseline">
        <span class="text-3xl font-extrabold text-gray-900 dark:text-white"><?= e($stats['present_today']) ?></span>
        <span class="ml-2 text-xs text-gray-500"><?= __('dashboard.clocked_in') ?></span>
      </div>
    </div>

    <!-- Stat 3 -->
    <div class="relative overflow-hidden rounded-2xl bg-white dark:bg-slate-900 p-5 border border-gray-100 dark:border-slate-800 shadow-sm">
      <div class="flex items-center justify-between">
        <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider"><?= __('dashboard.pending_leaves') ?></span>
        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 dark:bg-amber-950/40 text-amber-600 dark:text-amber-400">
          <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
      </div>
      <div class="mt-4 flex items-baseline">
        <span class="text-3xl font-extrabold text-gray-900 dark:text-white"><?= e($stats['pending_leaves']) ?></span>
        <span class="ml-2 text-xs text-amber-600 font-semibold"><?= __('dashboard.needs_review') ?></span>
      </div>
    </div>

    <!-- Stat 4 -->
    <div class="relative overflow-hidden rounded-2xl bg-white dark:bg-slate-900 p-5 border border-gray-100 dark:border-slate-800 shadow-sm">
      <div class="flex items-center justify-between">
        <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider"><?= __('dashboard.open_positions') ?></span>
        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-purple-50 dark:bg-purple-950/40 text-purple-600 dark:text-purple-400">
          <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
        </div>
      </div>
      <div class="mt-4 flex items-baseline">
        <span class="text-3xl font-extrabold text-gray-900 dark:text-white"><?= e($stats['open_jobs']) ?></span>
        <span class="ml-2 text-xs text-purple-600 font-semibold"><?= __('dashboard.hiring_active') ?></span>
      </div>
    </div>
  </div>

  <!-- Today's Birthdays & Today's Leave (Side-by-side Two Columns) -->
  <?php if (Auth::isHR() || Auth::isManager()): ?>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <!-- Today's Birthdays Card -->
      <div class="relative overflow-hidden rounded-2xl bg-white dark:bg-slate-900 border border-pink-200/80 dark:border-pink-900/40 shadow-sm flex flex-col">
        <!-- Card Header -->
        <div class="p-5 sm:p-6 pb-4 flex items-center justify-between border-b border-gray-100 dark:border-slate-800">
          <div>
            <h2 class="text-base sm:text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
              <span><?= __('dashboard.todays_birthdays') ?></span>
            </h2>
            <p class="text-xs text-gray-500 dark:text-slate-400 mt-0.5"><?= __('dashboard.celebrate_with_team') ?></p>
          </div>
          <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-pink-50 dark:bg-pink-950/50 text-pink-500 text-xl shadow-xs">
            🎉
          </div>
        </div>

        <!-- Card Body / List -->
        <div class="p-2 sm:p-3 flex-1 max-h-[340px] overflow-y-auto divide-y divide-gray-50 dark:divide-slate-800/60">
          <?php if (empty($todayBirthdays)): ?>
            <div class="py-12 text-center text-xs text-gray-400 dark:text-slate-500 flex flex-col items-center justify-center gap-2">
              <span class="text-2xl opacity-60">🎂</span>
              <span><?= __('dashboard.no_birthdays_today') ?></span>
            </div>
          <?php else: ?>
            <?php foreach ($todayBirthdays as $b): ?>
              <div class="flex items-center justify-between p-3 rounded-xl hover:bg-pink-50/40 dark:hover:bg-slate-800/40 transition">
                <div class="flex items-center gap-3 min-w-0">
                  <img src="<?= e(avatar_url($b['photo'] ?? null, $b['full_name'])) ?>" 
                       alt="<?= e($b['full_name']) ?>" 
                       class="h-10 w-10 shrink-0 rounded-full object-cover ring-2 ring-pink-100 dark:ring-pink-950">
                  <div class="min-w-0">
                    <p class="text-sm font-bold text-gray-900 dark:text-white truncate"><?= e($b['full_name']) ?></p>
                    <p class="text-xs text-gray-500 dark:text-slate-400 truncate">
                      <?= e($b['position_title'] ?? $b['department_name'] ?? __('general.employee')) ?>
                    </p>
                  </div>
                </div>
                <span class="shrink-0 text-xs font-semibold px-2.5 py-1 rounded-xl bg-pink-50 dark:bg-pink-950/60 text-pink-600 dark:text-pink-400 border border-pink-200/60 dark:border-pink-900/40 flex items-center gap-1">
                  <span>🎂</span>
                  <span><?= __('dashboard.birthday_today') ?></span>
                </span>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>

      <!-- Today's Leave Card -->
      <div class="relative overflow-hidden rounded-2xl bg-white dark:bg-slate-900 border border-amber-200/80 dark:border-amber-900/40 shadow-sm flex flex-col">
        <!-- Card Header -->
        <div class="p-5 sm:p-6 pb-4 flex items-center justify-between border-b border-gray-100 dark:border-slate-800">
          <div>
            <h2 class="text-base sm:text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
              <span><?= __('dashboard.todays_leave') ?></span>
            </h2>
            <p class="text-xs text-gray-500 dark:text-slate-400 mt-0.5"><?= __('dashboard.employees_on_leave_today') ?></p>
          </div>
          <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-amber-50 dark:bg-amber-950/50 text-amber-500 text-xl shadow-xs">
            📅
          </div>
        </div>

        <!-- Card Body / List -->
        <div class="p-2 sm:p-3 flex-1 max-h-[340px] overflow-y-auto divide-y divide-gray-50 dark:divide-slate-800/60">
          <?php if (empty($todayLeaves)): ?>
            <div class="py-12 text-center text-xs text-gray-400 dark:text-slate-500 flex flex-col items-center justify-center gap-2">
              <span class="text-2xl opacity-60">🌴</span>
              <span><?= __('dashboard.no_leaves_today') ?></span>
            </div>
          <?php else: ?>
            <?php foreach ($todayLeaves as $l): ?>
              <div class="flex items-center justify-between p-3 rounded-xl hover:bg-amber-50/40 dark:hover:bg-slate-800/40 transition">
                <div class="flex items-center gap-3 min-w-0">
                  <img src="<?= e(avatar_url($l['employee_photo'] ?? null, $l['employee_name'])) ?>" 
                       alt="<?= e($l['employee_name']) ?>" 
                       class="h-10 w-10 shrink-0 rounded-full object-cover ring-2 ring-amber-100 dark:ring-amber-950">
                  <div class="min-w-0">
                    <p class="text-sm font-bold text-gray-900 dark:text-white truncate"><?= e($l['employee_name']) ?></p>
                    <p class="text-xs text-gray-500 dark:text-slate-400 truncate">
                      <?= e($l['position_title'] ?? $l['department_name'] ?? __('general.employee')) ?>
                    </p>
                  </div>
                </div>
                <span class="shrink-0 text-xs font-semibold px-3 py-1 rounded-xl bg-amber-50/80 dark:bg-amber-950/40 text-amber-700 dark:text-amber-300 border border-amber-300 dark:border-amber-700/60 shadow-xs">
                  <?= e($l['leave_type_name']) ?>
                </span>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
    </div>
  <?php endif; ?>

  <!-- Charts & Lists Section -->
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Department Chart -->
    <div class="lg:col-span-2 bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm">
      <div class="flex items-center justify-between mb-4">
        <h2 class="text-base font-bold text-gray-900 dark:text-white"><?= __('dashboard.dept_distribution') ?></h2>
        <a href="<?= url('departments') ?>" class="text-xs font-semibold text-blue-600 hover:text-blue-500"><?= __('dashboard.view_all') ?></a>
      </div>
      <div class="h-64">
        <canvas id="deptChart"></canvas>
      </div>
    </div>

    <!-- Pending Leave Requests Card -->
    <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm flex flex-col justify-between">
      <div>
        <div class="flex items-center justify-between mb-4">
          <h2 class="text-base font-bold text-gray-900 dark:text-white"><?= __('dashboard.recent_leave_requests') ?></h2>
          <a href="<?= url('leaves') ?>" class="text-xs font-semibold text-blue-600 hover:text-blue-500"><?= __('dashboard.view_all') ?></a>
        </div>
        <div class="space-y-3">
          <?php if (empty($recentLeaves)): ?>
            <div class="py-8 text-center text-sm text-gray-400">
              <?= __('dashboard.no_pending_leaves') ?>
            </div>
          <?php else: ?>
            <?php foreach ($recentLeaves as $lr): ?>
              <div class="flex items-center justify-between p-3 rounded-xl bg-gray-50 dark:bg-slate-800/50 border border-gray-100 dark:border-slate-800">
                <div class="min-w-0">
                  <p class="text-xs font-bold text-gray-900 dark:text-white truncate"><?= e($lr['employee_name']) ?></p>
                  <p class="text-[11px] text-gray-500 dark:text-slate-400"><?= e($lr['leave_type_name']) ?> &bull; <?= e($lr['days_count']) ?> <?= __('leaves.days') ?></p>
                </div>
                <div class="shrink-0">
                  <?= status_badge($lr['status']) ?>
                </div>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
      <a href="<?= url('leaves/approvals') ?>" class="mt-4 block w-full text-center rounded-xl bg-slate-50 dark:bg-slate-800 py-2.5 text-xs font-bold text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 transition border border-slate-200 dark:border-slate-700">
        <?= __('dashboard.review_approvals') ?>
      </a>
    </div>
  </div>

  <!-- Announcements & Quick Module Actions Row -->
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Announcements Bulletin Card -->
    <div class="lg:col-span-2 bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm">
      <div class="flex items-center justify-between mb-4">
        <div class="flex items-center gap-2">
          <span class="text-lg">📢</span>
          <h2 class="text-base font-bold text-gray-900 dark:text-white"><?= __('general.announcements') ?></h2>
        </div>
        <a href="<?= url('announcements') ?>" class="text-xs font-semibold text-blue-600 hover:text-blue-500"><?= __('general.all') ?> &rarr;</a>
      </div>

      <?php if (empty($recentAnnouncements)): ?>
        <div class="py-8 text-center text-sm text-gray-400 dark:text-slate-500">
          <?= __('general.no_announcements') ?>
        </div>
      <?php else: ?>
        <div class="space-y-3">
          <?php foreach ($recentAnnouncements as $ann): ?>
            <div class="p-3.5 rounded-xl border border-gray-100 dark:border-slate-800 hover:border-blue-200 dark:hover:border-blue-800 transition flex items-start justify-between gap-3 bg-gray-50/50 dark:bg-slate-800/30">
              <div class="space-y-1 min-w-0">
                <div class="flex items-center gap-2 flex-wrap">
                  <?php if (!empty($ann['is_pinned'])): ?>
                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300">📌 <?= __('dashboard.pinned') ?></span>
                  <?php endif; ?>
                  <span class="text-xs font-bold text-gray-900 dark:text-white truncate"><?= e($ann['title']) ?></span>
                </div>
                <p class="text-xs text-gray-600 dark:text-slate-300 line-clamp-1"><?= e(mb_substr(strip_tags($ann['content']), 0, 120)) ?>...</p>
                <div class="text-[11px] text-gray-400 flex items-center gap-2">
                  <span><?= e(date('d.m.Y H:i', strtotime($ann['published_at'] ?? $ann['created_at']))) ?></span>
                  <span>&bull;</span>
                  <span class="capitalize"><?= e($ann['category']) ?></span>
                </div>
              </div>
              <a href="<?= url('announcements') ?>" class="shrink-0 text-xs text-blue-600 hover:text-blue-700 font-medium"><?= __('general.read') ?></a>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <!-- Quick Tools: Puantaj, PDKS & Acil Durum -->
    <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm flex flex-col justify-between">
      <div>
        <h2 class="text-base font-bold text-gray-900 dark:text-white mb-4"><?= __('dashboard.quick_modules') ?></h2>
        <div class="space-y-2.5">
          <a href="<?= url('puantaj') ?>" class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 dark:bg-slate-800/50 hover:bg-blue-50 dark:hover:bg-blue-900/20 border border-slate-100 dark:border-slate-800 transition group">
            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-100 dark:bg-blue-900/50 text-blue-600 text-base group-hover:scale-110 transition">📊</span>
            <div class="min-w-0">
              <p class="text-xs font-bold text-gray-900 dark:text-white"><?= __('general.puantaj') ?></p>
              <p class="text-[11px] text-gray-500 dark:text-slate-400"><?= __('dashboard.timesheet_matrix_sub') ?></p>
            </div>
          </a>

          <a href="<?= url('attendance/qr') ?>" class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 dark:bg-slate-800/50 hover:bg-emerald-50 dark:hover:bg-emerald-900/20 border border-slate-100 dark:border-slate-800 transition group">
            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-100 dark:bg-emerald-900/50 text-emerald-600 text-base group-hover:scale-110 transition">📱</span>
            <div class="min-w-0">
              <p class="text-xs font-bold text-gray-900 dark:text-white"><?= __('general.qr_pdks') ?></p>
              <p class="text-[11px] text-gray-500 dark:text-slate-400"><?= __('dashboard.qr_pdks_sub') ?></p>
            </div>
          </a>

          <a href="<?= url('emergency') ?>" class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 dark:bg-slate-800/50 hover:bg-rose-50 dark:hover:bg-rose-900/20 border border-slate-100 dark:border-slate-800 transition group">
            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-rose-100 dark:bg-rose-900/50 text-rose-600 text-base group-hover:scale-110 transition">🚨</span>
            <div class="min-w-0">
              <p class="text-xs font-bold text-gray-900 dark:text-white"><?= __('general.emergency') ?></p>
              <p class="text-[11px] text-gray-500 dark:text-slate-400"><?= __('dashboard.emergency_safety_sub') ?></p>
            </div>
          </a>
        </div>
      </div>

      <div class="mt-4 p-3 rounded-xl bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800 text-center">
        <span class="text-[11px] text-amber-800 dark:text-amber-300 font-semibold">
          🚨 <?= __('dashboard.emergency_stats_bar', ['safe' => e($emergencyStats['safe'] ?? 0), 'help' => e($emergencyStats['need_help'] ?? 0)]) ?>
        </span>
      </div>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('deptChart');
    if (ctx) {
      new Chart(ctx, {
        type: 'bar',
        data: {
          labels: <?= json_encode($deptChartData['labels']) ?>,
          datasets: [{
            label: <?= json_encode(__('dashboard.headcount')) ?>,
            data: <?= json_encode($deptChartData['data']) ?>,
            backgroundColor: 'rgba(59, 130, 246, 0.85)',
            borderRadius: 8,
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: { display: false }
          },
          scales: {
            y: {
              beginAtZero: true,
              ticks: { precision: 0 }
            }
          }
        }
      });
    }
  });
</script>
