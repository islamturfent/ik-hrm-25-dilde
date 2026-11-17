<div class="space-y-6" x-data="{ 
  leaveTab: 'all'
}">
  <!-- Page Header -->
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
      <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= __('leaves.title') ?></h1>
      <p class="text-sm text-gray-500 mt-1"><?= __('leaves.subtitle') ?></p>
    </div>
    <div class="flex flex-wrap items-center gap-3">
      <?php if (Auth::isHR() || Auth::isManager()): ?>
        <a href="<?= url('leaves/approvals') ?>" class="inline-flex items-center gap-2 rounded-xl bg-slate-100 dark:bg-slate-800 border border-transparent dark:border-slate-700 px-4 py-2.5 text-sm font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 transition">
          <svg class="h-4 w-4 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
          <?= __('leaves.pending_approvals') ?>
        </a>
      <?php endif; ?>
      <a href="<?= url('leaves/create') ?>" class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 transition">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        <?= __('leaves.request_leave') ?>
      </a>
    </div>
  </div>

  <!-- Leave KPI Summary Cards (Used vs Remaining vs Upcoming) -->
  <?php if (!empty($leaveKPIs)): ?>
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
      <!-- Total Entitlement -->
      <div class="bg-white dark:bg-slate-900 p-4 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm flex items-center gap-3">
        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-50 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400">
          <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        </div>
        <div>
          <span class="text-xs text-gray-500 dark:text-slate-400 font-medium"><?= __('leaves.total_entitlement') ?></span>
          <div class="text-xl font-bold text-gray-900 dark:text-white mt-0.5">
            <?= $leaveKPIs['total_entitlement'] ?> <span class="text-xs font-normal text-gray-500"><?= __('leaves.days') ?></span>
          </div>
        </div>
      </div>

      <!-- Used Days -->
      <div class="bg-white dark:bg-slate-900 p-4 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm flex items-center gap-3">
        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 dark:bg-emerald-900/40 text-emerald-600 dark:text-emerald-400">
          <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div>
          <span class="text-xs text-gray-500 dark:text-slate-400 font-medium"><?= __('leaves.used_days') ?></span>
          <div class="text-xl font-bold text-emerald-600 dark:text-emerald-400 mt-0.5">
            <?= $leaveKPIs['used_days'] ?> <span class="text-xs font-normal text-gray-500"><?= __('leaves.days') ?></span>
          </div>
        </div>
      </div>

      <!-- Remaining Days -->
      <div class="bg-white dark:bg-slate-900 p-4 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm flex items-center gap-3">
        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-teal-50 dark:bg-teal-900/40 text-teal-600 dark:text-teal-400">
          <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div>
          <span class="text-xs text-gray-500 dark:text-slate-400 font-medium"><?= __('leaves.remaining_days') ?></span>
          <div class="text-xl font-bold text-teal-600 dark:text-teal-400 mt-0.5">
            <?= $leaveKPIs['remaining_days'] ?> <span class="text-xs font-normal text-gray-500"><?= __('leaves.days') ?></span>
          </div>
        </div>
      </div>

      <!-- Upcoming Leaves -->
      <div class="bg-white dark:bg-slate-900 p-4 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm flex items-center gap-3">
        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-purple-50 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400">
          <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
        </div>
        <div>
          <span class="text-xs text-gray-500 dark:text-slate-400 font-medium"><?= __('leaves.upcoming_leaves') ?></span>
          <div class="text-xl font-bold text-purple-600 dark:text-purple-400 mt-0.5">
            <?= $leaveKPIs['upcoming_count'] ?> <span class="text-xs font-normal text-gray-500"><?= __('general.actions') ?></span>
          </div>
        </div>
      </div>
    </div>
  <?php endif; ?>

  <!-- Leave Balances & Progress Breakdown -->
  <?php if (!empty($leaveBalances)): ?>
    <div class="bg-white dark:bg-slate-900 p-5 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm space-y-4">
      <div class="flex items-center justify-between border-b border-gray-100 dark:border-slate-800 pb-3">
        <h2 class="text-sm font-bold text-gray-900 dark:text-white flex items-center gap-2">
          <span>📊</span>
          <span><?= str_replace(':year', (string)$currentYear, __('leaves.my_leave_balances')) ?></span>
        </h2>
        <span class="text-xs text-gray-400"><?= __('leaves.leave_summary') ?></span>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <?php foreach ($leaveBalances as $lt): ?>
          <div class="rounded-xl border border-gray-100 dark:border-slate-800 p-3.5 bg-gray-50/50 dark:bg-slate-800/40 space-y-2">
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-2 min-w-0">
                <span class="h-2.5 w-2.5 rounded-full shrink-0" style="background-color: <?= e($lt['color'] ?? '#3b82f6') ?>"></span>
                <span class="text-xs font-bold text-gray-900 dark:text-white truncate"><?= e($lt['name']) ?></span>
              </div>
              <span class="text-[11px] font-semibold text-gray-500 dark:text-slate-400">
                <?= $lt['used_days'] ?> / <?= $lt['days_per_year'] ?> <?= __('leaves.days') ?>
              </span>
            </div>

            <!-- Progress Bar -->
            <div class="w-full bg-gray-200 dark:bg-slate-700 h-1.5 rounded-full overflow-hidden">
              <div class="h-full rounded-full transition-all duration-300" 
                   style="width: <?= $lt['usage_percent'] ?>%; background-color: <?= e($lt['color'] ?? '#3b82f6') ?>"></div>
            </div>

            <div class="flex items-center justify-between text-[11px] text-gray-500 dark:text-slate-400 pt-0.5">
              <span><?= __('leaves.remaining_days') ?>: <strong class="text-gray-900 dark:text-white"><?= $lt['remaining_days'] ?> <?= __('leaves.days') ?></strong></span>
              <?php if (!empty($lt['pending_days']) && $lt['pending_days'] > 0): ?>
                <span class="text-amber-600 dark:text-amber-400 font-medium"><?= $lt['pending_days'] ?> <?= __('leaves.pending_days') ?></span>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endif; ?>

  <!-- Upcoming Leaves Card Section (Highlight when present) -->
  <?php if (!empty($upcomingLeaves)): ?>
    <div class="bg-gradient-to-r from-purple-500/10 via-blue-500/10 to-transparent border border-purple-200/60 dark:border-purple-900/40 rounded-2xl p-5 space-y-3">
      <div class="flex items-center justify-between">
        <h3 class="text-sm font-bold text-purple-900 dark:text-purple-300 flex items-center gap-2">
          <span>🚀</span>
          <span><?= __('leaves.upcoming_leaves') ?></span>
        </h3>
        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-purple-100 dark:bg-purple-900/60 text-purple-700 dark:text-purple-300">
          <?= count($upcomingLeaves) ?> <?= __('leaves.days') ?>
        </span>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
        <?php 
          $todayTs = strtotime(date('Y-m-d'));
          foreach ($upcomingLeaves as $ul): 
            $startTs = strtotime($ul['start_date']);
            $endTs   = strtotime($ul['end_date']);
            $diffDays = (int) round(($startTs - $todayTs) / 86400);

            $statusText = '';
            $statusClass = 'bg-blue-100 text-blue-800 dark:bg-blue-900/50 dark:text-blue-300';
            if ($startTs <= $todayTs && $endTs >= $todayTs) {
                $statusText = __('leaves.currently_on_leave');
                $statusClass = 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-300 animate-pulse';
            } elseif ($diffDays === 0) {
                $statusText = __('leaves.starts_today');
                $statusClass = 'bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-300';
            } else {
                $statusText = str_replace(':days', (string)$diffDays, __('leaves.starts_in_days'));
            }
        ?>
          <div class="bg-white dark:bg-slate-900 rounded-xl p-3.5 border border-purple-100 dark:border-slate-800 shadow-sm flex flex-col justify-between space-y-2.5">
            <div class="flex items-center justify-between">
              <span class="inline-flex items-center gap-1.5 text-xs font-bold text-gray-900 dark:text-white">
                <span class="h-2.5 w-2.5 rounded-full" style="background-color: <?= e($ul['leave_type_color'] ?? '#3b82f6') ?>"></span>
                <?= e($ul['leave_type_name']) ?>
              </span>
              <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full <?= $statusClass ?>">
                <?= e($statusText) ?>
              </span>
            </div>

            <div class="text-xs text-gray-600 dark:text-slate-300 font-mono">
              📅 <?= date('d.m.Y', strtotime($ul['start_date'])) ?> &rarr; <?= date('d.m.Y', strtotime($ul['end_date'])) ?>
              <span class="font-bold text-gray-900 dark:text-white ml-1">(<?= $ul['days_count'] ?> <?= __('leaves.days') ?>)</span>
            </div>

            <div class="flex items-center justify-between pt-1 border-t border-gray-100 dark:border-slate-800/80 text-xs">
              <?= status_badge($ul['status']) ?>
              <?php if (!empty($ul['reason'])): ?>
                <span class="text-[11px] text-gray-400 truncate max-w-[150px]" title="<?= e($ul['reason']) ?>"><?= e($ul['reason']) ?></span>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endif; ?>

  <!-- Interactive Leaves Table & Filter Tabs -->
  <div class="overflow-hidden rounded-2xl bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 shadow-sm">
    <!-- Filter Tabs Header -->
    <div class="px-6 py-4 border-b border-gray-100 dark:border-slate-800 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
      <div class="flex flex-wrap items-center gap-1.5 bg-gray-100 dark:bg-slate-800 p-1 rounded-xl text-xs">
        <!-- All Leaves Tab -->
        <button type="button" 
                @click="leaveTab = 'all'"
                class="px-3 py-1.5 rounded-lg font-semibold transition"
                :class="leaveTab === 'all' ? 'bg-white dark:bg-slate-900 text-blue-600 dark:text-blue-400 shadow-sm' : 'text-gray-600 dark:text-slate-400 hover:text-gray-900'">
          <?= __('leaves.all_leaves') ?> (<?= count($leaves) ?>)
        </button>

        <!-- Upcoming Leaves Tab -->
        <button type="button" 
                @click="leaveTab = 'upcoming'"
                class="px-3 py-1.5 rounded-lg font-semibold transition flex items-center gap-1"
                :class="leaveTab === 'upcoming' ? 'bg-white dark:bg-slate-900 text-blue-600 dark:text-blue-400 shadow-sm' : 'text-gray-600 dark:text-slate-400 hover:text-gray-900'">
          <span>🚀 <?= __('leaves.upcoming_leaves') ?></span>
          <span class="text-[10px] px-1.5 py-0.2 rounded-full bg-purple-100 dark:bg-purple-900/50 text-purple-700 dark:text-purple-300 font-bold"><?= count($upcomingLeaves) ?></span>
        </button>

        <!-- Used / Past Leaves Tab -->
        <button type="button" 
                @click="leaveTab = 'used'"
                class="px-3 py-1.5 rounded-lg font-semibold transition flex items-center gap-1"
                :class="leaveTab === 'used' ? 'bg-white dark:bg-slate-900 text-blue-600 dark:text-blue-400 shadow-sm' : 'text-gray-600 dark:text-slate-400 hover:text-gray-900'">
          <span>✅ <?= __('leaves.used_leaves_history') ?></span>
          <span class="text-[10px] px-1.5 py-0.2 rounded-full bg-emerald-100 dark:bg-emerald-900/50 text-emerald-700 dark:text-emerald-300 font-bold"><?= count($usedLeaves) ?></span>
        </button>

        <!-- Pending Approvals Tab -->
        <?php
          $pendingCount = count(array_filter($leaves, fn($l) => $l['status'] === 'pending'));
        ?>
        <button type="button" 
                @click="leaveTab = 'pending'"
                class="px-3 py-1.5 rounded-lg font-semibold transition flex items-center gap-1"
                :class="leaveTab === 'pending' ? 'bg-white dark:bg-slate-900 text-blue-600 dark:text-blue-400 shadow-sm' : 'text-gray-600 dark:text-slate-400 hover:text-gray-900'">
          <span>⏳ <?= __('leaves.pending_approvals') ?></span>
          <span class="text-[10px] px-1.5 py-0.2 rounded-full bg-amber-100 dark:bg-amber-900/50 text-amber-700 dark:text-amber-300 font-bold"><?= $pendingCount ?></span>
        </button>
      </div>
    </div>

    <!-- Table -->
    <table class="min-w-full divide-y divide-gray-200 dark:divide-slate-800 text-left text-sm">
      <thead class="bg-gray-50 dark:bg-slate-800/60 text-xs font-semibold uppercase tracking-wider text-gray-500">
        <tr>
          <th class="py-3.5 pl-6 pr-3"><?= __('employees.full_name') ?></th>
          <th class="px-3 py-3.5"><?= __('leaves.leave_type') ?></th>
          <th class="px-3 py-3.5"><?= __('leaves.start_date') ?> &ndash; <?= __('leaves.end_date') ?></th>
          <th class="px-3 py-3.5"><?= __('leaves.days') ?></th>
          <th class="px-3 py-3.5"><?= __('general.status') ?></th>
          <th class="px-3 py-3.5"><?= __('leaves.reason') ?></th>
          <th class="relative py-3.5 pl-3 pr-6 text-right"><?= __('general.actions') ?></th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100 dark:divide-slate-800 text-gray-700 dark:text-slate-300">
        <?php if (empty($leaves)): ?>
          <tr><td colspan="7" class="py-12 text-center text-gray-400 dark:text-slate-500"><?= __('general.no_records_found') ?></td></tr>
        <?php else: ?>
          <?php 
            $todayStr = date('Y-m-d');
            foreach ($leaves as $l): 
              $isUpcoming = ($l['end_date'] >= $todayStr && in_array($l['status'], ['approved', 'pending']));
              $isUsed     = ($l['end_date'] < $todayStr && $l['status'] === 'approved');
              $isPending  = ($l['status'] === 'pending');
          ?>
            <tr x-show="leaveTab === 'all' || 
                        (leaveTab === 'upcoming' && <?= $isUpcoming ? 'true' : 'false' ?>) || 
                        (leaveTab === 'used' && <?= $isUsed ? 'true' : 'false' ?>) || 
                        (leaveTab === 'pending' && <?= $isPending ? 'true' : 'false' ?>)"
                class="hover:bg-gray-50 dark:hover:bg-slate-800/60 transition">
              <td class="whitespace-nowrap py-4 pl-6 pr-3 font-semibold text-gray-900 dark:text-white">
                <?= e($l['employee_name']) ?>
              </td>
              <td class="whitespace-nowrap px-3 py-4">
                <span class="inline-flex items-center gap-1.5 font-medium text-xs text-gray-800 dark:text-slate-100">
                  <span class="h-2.5 w-2.5 rounded-full" style="background-color: <?= e($l['leave_type_color'] ?? '#3b82f6') ?>"></span>
                  <?= e($l['leave_type_name']) ?>
                </span>
              </td>
              <td class="whitespace-nowrap px-3 py-4 text-xs font-mono text-gray-600 dark:text-slate-400">
                <?= date('d.m.Y', strtotime($l['start_date'])) ?> &rarr; <?= date('d.m.Y', strtotime($l['end_date'])) ?>
              </td>
              <td class="whitespace-nowrap px-3 py-4 font-bold text-gray-900 dark:text-white">
                <?= e($l['days_count']) ?> <?= __('leaves.day') ?>
              </td>
              <td class="whitespace-nowrap px-3 py-4">
                <?= status_badge($l['status']) ?>
              </td>
              <td class="px-3 py-4 text-xs text-gray-500 dark:text-slate-400 max-w-[200px] truncate" title="<?= e($l['reason'] ?? '') ?>">
                <?= !empty($l['reason']) ? e($l['reason']) : '—' ?>
              </td>
              <td class="whitespace-nowrap py-4 pl-3 pr-6 text-right text-xs">
                <?php if ($l['status'] === 'pending'): ?>
                  <form method="POST" action="<?= url('leaves/' . $l['id'] . '/cancel') ?>" class="inline" onsubmit="return confirm('<?= __('leaves.cancel_confirm') ?>');">
                    <?= csrf_field() ?>
                    <button type="submit" class="text-rose-600 dark:text-rose-400 hover:text-rose-800 font-medium"><?= __('general.cancel') ?></button>
                  </form>
                <?php else: ?>
                  <span class="text-gray-400">—</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
