<div class="space-y-6">
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
      <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= __('performance.performance_reviews') ?></h1>
      <p class="text-sm text-gray-500 mt-1"><?= __('performance.reviews_subtitle') ?></p>
    </div>
    <div class="flex items-center gap-2">
      <a href="<?= url('performance') ?>" class="rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-xs font-semibold text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-700 transition">
        &larr; <?= __('performance.back_to_overview') ?>
      </a>
    </div>
  </div>

  <!-- KPI Badges for 360 & Competency Overview -->
  <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
    <div class="rounded-2xl bg-white dark:bg-slate-900 p-4 border border-gray-100 dark:border-slate-800 shadow-sm">
      <p class="text-xs font-medium text-gray-500 dark:text-slate-400"><?= __('performance.total_score') ?></p>
      <p class="text-2xl font-black text-blue-600 mt-1"><?= $stats['avg_score'] ?? 0 ?> <span class="text-xs font-normal text-gray-400">/ 100</span></p>
      <span class="text-[11px] text-gray-400"><?= __('performance.overall_success_score') ?></span>
    </div>
    <div class="rounded-2xl bg-white dark:bg-slate-900 p-4 border border-gray-100 dark:border-slate-800 shadow-sm">
      <p class="text-xs font-medium text-gray-500 dark:text-slate-400"><?= __('performance.competency_score') ?></p>
      <p class="text-2xl font-black text-indigo-600 mt-1"><?= $stats['avg_competency'] ?? 0 ?> <span class="text-xs font-normal text-gray-400">/ 100</span></p>
      <span class="text-[11px] text-gray-400"><?= __('performance.competency_evaluation') ?></span>
    </div>
    <div class="rounded-2xl bg-white dark:bg-slate-900 p-4 border border-gray-100 dark:border-slate-800 shadow-sm">
      <p class="text-xs font-medium text-gray-500 dark:text-slate-400"><?= __('performance.goal_score') ?></p>
      <p class="text-2xl font-black text-emerald-600 mt-1"><?= $stats['avg_goal'] ?? 0 ?> <span class="text-xs font-normal text-gray-400">/ 100</span></p>
      <span class="text-[11px] text-gray-400"><?= __('performance.completion_rate') ?></span>
    </div>
    <div class="rounded-2xl bg-white dark:bg-slate-900 p-4 border border-gray-100 dark:border-slate-800 shadow-sm">
      <p class="text-xs font-medium text-gray-500 dark:text-slate-400"><?= __('performance.eval_degree') ?></p>
      <p class="text-2xl font-black text-purple-600 mt-1"><?= $stats['total_reviews'] ?? 0 ?></p>
      <span class="text-[11px] text-gray-400">90° - 360° <?= __('general.records') ?></span>
    </div>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Reviews Table -->
    <div class="lg:col-span-2 overflow-hidden rounded-2xl bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 shadow-sm">
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-slate-800 text-left text-xs whitespace-nowrap">
          <thead class="bg-gray-50 dark:bg-slate-800/60 font-semibold uppercase tracking-wider text-gray-500 text-[11px]">
            <tr>
              <th class="py-3.5 pl-5 pr-2"><?= __('employees.full_name') ?></th>
              <th class="px-2.5 py-3.5"><?= __('performance.evaluator') ?></th>
              <th class="px-2.5 py-3.5"><?= __('performance.eval_degree') ?></th>
              <th class="px-2.5 py-3.5"><?= __('performance.competency_score') ?></th>
              <th class="px-2.5 py-3.5"><?= __('performance.goal_score') ?></th>
              <th class="px-2.5 py-3.5 font-bold text-gray-900 dark:text-white"><?= __('performance.total_score') ?></th>
              <th class="py-3.5 pl-2 pr-5 text-right"><?= __('general.actions') ?></th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100 dark:divide-slate-800 text-gray-700 dark:text-slate-300">
            <?php if (empty($reviews)): ?>
              <tr><td colspan="7" class="py-12 text-center text-gray-400"><?= __('performance.no_reviews') ?></td></tr>
            <?php else: ?>
              <?php foreach ($reviews as $r): ?>
                <?php 
                  $evalType = $r['evaluation_type'] ?? '90_manager';
                  $role = $r['reviewer_role'] ?? 'manager';
                ?>
                <tr class="hover:bg-gray-50 dark:hover:bg-slate-800/60 transition">
                  <td class="py-3.5 pl-5 pr-2">
                    <div class="font-bold text-gray-900 dark:text-white"><?= e($r['employee_name']) ?></div>
                    <div class="text-[10px] text-gray-400"><?= e($r['department_name'] ?? '—') ?> &bull; <?= e($r['period_name']) ?></div>
                  </td>
                  <td class="px-2.5 py-3.5">
                    <div class="font-medium text-gray-900 dark:text-white"><?= e($r['reviewer_name'] ?? 'HR') ?></div>
                    <span class="inline-block px-1.5 py-0.5 rounded text-[10px] font-semibold bg-gray-100 dark:bg-slate-800 text-gray-600 dark:text-slate-300">
                      <?= __('performance.role_' . $role) ?>
                    </span>
                  </td>
                  <td class="px-2.5 py-3.5">
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold
                      <?php if ($evalType === '360_full'): ?>bg-purple-50 text-purple-700 dark:bg-purple-950/60 dark:text-purple-300
                      <?php elseif ($evalType === '270_peer'): ?>bg-indigo-50 text-indigo-700 dark:bg-indigo-950/60 dark:text-indigo-300
                      <?php elseif ($evalType === '180_manager_self'): ?>bg-blue-50 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300
                      <?php else: ?>bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300<?php endif; ?>">
                      <?= substr($evalType, 0, 4) ?>°
                    </span>
                  </td>
                  <td class="px-2.5 py-3.5 font-medium text-indigo-600 dark:text-indigo-400">
                    <?= number_format((float) ($r['competency_score'] ?? 0), 1) ?>
                  </td>
                  <td class="px-2.5 py-3.5 font-medium text-emerald-600 dark:text-emerald-400">
                    <?= number_format((float) ($r['goal_score'] ?? 0), 1) ?>
                  </td>
                  <td class="px-2.5 py-3.5">
                    <span class="inline-flex items-center gap-1 font-black text-blue-600 dark:text-blue-400">
                      <?= number_format((float) $r['score'], 1) ?> / 100
                    </span>
                  </td>
                  <td class="py-3.5 pl-2 pr-5 text-right">
                    <div class="flex items-center justify-end gap-1.5">
                      <?php if (Auth::isHR()): ?>
                        <form method="POST" action="<?= url('performance/reviews/' . $r['id'] . '/remind') ?>" class="inline" onsubmit="return confirm('<?= __('performance.send_reminder') ?>?');">
                          <?= csrf_field() ?>
                          <button type="submit" class="rounded-lg border border-amber-200 dark:border-amber-800 bg-amber-50 dark:bg-amber-950/40 px-2 py-1 text-[11px] font-semibold text-amber-700 dark:text-amber-300 hover:bg-amber-100 transition" title="<?= __('performance.send_reminder') ?>">
                            🔔
                          </button>
                        </form>
                      <?php endif; ?>
                      <a href="<?= url('performance/reviews/' . $r['id']) ?>" class="rounded-lg bg-blue-50 dark:bg-blue-950/60 px-2.5 py-1 text-[11px] font-semibold text-blue-600 dark:text-blue-400 hover:bg-blue-100 dark:hover:bg-blue-900 transition">
                        <?= __('performance.details') ?> &rarr;
                      </a>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Create / Launch 360 Review Form -->
    <?php if (Auth::isHR() || Auth::isManager()): ?>
      <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm h-fit space-y-4">
        <h2 class="text-base font-bold text-gray-900 dark:text-white border-b border-gray-100 dark:border-slate-800 pb-2 flex items-center justify-between">
          <span><?= __('performance.create_review') ?></span>
          <span class="rounded-md bg-purple-100 text-purple-800 dark:bg-purple-950/60 dark:text-purple-300 px-2 py-0.5 text-[10px] font-bold">90° - 360°</span>
        </h2>

        <form method="POST" action="<?= url('performance/reviews') ?>" class="space-y-3.5">
          <?= csrf_field() ?>

          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('general.select_employee') ?> *</label>
            <select name="employee_id" required class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none">
              <?php foreach ($employees as $emp): ?>
                <option value="<?= $emp['id'] ?>"><?= e($emp['first_name'] . ' ' . $emp['last_name']) ?> (<?= e($emp['employee_code'] ?? '') ?>)</option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('performance.eval_degree') ?></label>
              <select name="evaluation_type" class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none">
                <option value="90_manager"><?= __('performance.eval_90') ?></option>
                <option value="180_manager_self"><?= __('performance.eval_180') ?></option>
                <option value="270_peer"><?= __('performance.eval_270') ?></option>
                <option value="360_full" selected><?= __('performance.eval_360') ?></option>
              </select>
            </div>
            <div>
              <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('performance.reviewer') ?></label>
              <select name="reviewer_role" class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none">
                <option value="manager"><?= __('performance.role_manager') ?></option>
                <option value="self"><?= __('performance.role_self') ?></option>
                <option value="peer"><?= __('performance.role_peer') ?></option>
                <option value="subordinate"><?= __('performance.role_subordinate') ?></option>
              </select>
            </div>
          </div>

          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('performance.review_cycle') ?></label>
            <input type="text" name="period_name" value="<?= date('Y') ?> Q4 Değerlendirmesi"
                   class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none">
          </div>

          <!-- Competencies Rating Set (1-5 Star / Scale) -->
          <div class="rounded-xl border border-indigo-100 dark:border-indigo-900/50 bg-indigo-50/50 dark:bg-indigo-950/20 p-3 space-y-2.5">
            <h3 class="text-xs font-bold text-indigo-950 dark:text-indigo-300 flex items-center justify-between">
              <span><?= __('performance.competency_evaluation') ?></span>
              <span class="text-[10px] font-normal text-indigo-600 dark:text-indigo-400">1 - 5 Puan Skalası</span>
            </h3>

            <!-- 1. Communication -->
            <div class="flex items-center justify-between gap-2 text-xs">
              <span class="text-gray-700 dark:text-slate-300 truncate text-[11px]"><?= __('performance.competency_communication') ?></span>
              <select name="comp_communication" class="rounded-lg border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-2 py-1 text-xs font-bold text-indigo-600 dark:text-indigo-400">
                <option value="5">5 ★ <?= __('performance.comp_scale_5') ?></option>
                <option value="4" selected>4 ★ <?= __('performance.comp_scale_4') ?></option>
                <option value="3">3 ★ <?= __('performance.comp_scale_3') ?></option>
                <option value="2">2 ★ <?= __('performance.comp_scale_2') ?></option>
                <option value="1">1 ★ <?= __('performance.comp_scale_1') ?></option>
              </select>
            </div>

            <!-- 2. Leadership -->
            <div class="flex items-center justify-between gap-2 text-xs">
              <span class="text-gray-700 dark:text-slate-300 truncate text-[11px]"><?= __('performance.competency_leadership') ?></span>
              <select name="comp_leadership" class="rounded-lg border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-2 py-1 text-xs font-bold text-indigo-600 dark:text-indigo-400">
                <option value="5">5 ★ <?= __('performance.comp_scale_5') ?></option>
                <option value="4" selected>4 ★ <?= __('performance.comp_scale_4') ?></option>
                <option value="3">3 ★ <?= __('performance.comp_scale_3') ?></option>
                <option value="2">2 ★ <?= __('performance.comp_scale_2') ?></option>
                <option value="1">1 ★ <?= __('performance.comp_scale_1') ?></option>
              </select>
            </div>

            <!-- 3. Problem Solving -->
            <div class="flex items-center justify-between gap-2 text-xs">
              <span class="text-gray-700 dark:text-slate-300 truncate text-[11px]"><?= __('performance.competency_problem_solving') ?></span>
              <select name="comp_problem_solving" class="rounded-lg border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-2 py-1 text-xs font-bold text-indigo-600 dark:text-indigo-400">
                <option value="5">5 ★ <?= __('performance.comp_scale_5') ?></option>
                <option value="4" selected>4 ★ <?= __('performance.comp_scale_4') ?></option>
                <option value="3">3 ★ <?= __('performance.comp_scale_3') ?></option>
                <option value="2">2 ★ <?= __('performance.comp_scale_2') ?></option>
                <option value="1">1 ★ <?= __('performance.comp_scale_1') ?></option>
              </select>
            </div>

            <!-- 4. Task Management -->
            <div class="flex items-center justify-between gap-2 text-xs">
              <span class="text-gray-700 dark:text-slate-300 truncate text-[11px]"><?= __('performance.competency_task_management') ?></span>
              <select name="comp_task_management" class="rounded-lg border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-2 py-1 text-xs font-bold text-indigo-600 dark:text-indigo-400">
                <option value="5">5 ★ <?= __('performance.comp_scale_5') ?></option>
                <option value="4" selected>4 ★ <?= __('performance.comp_scale_4') ?></option>
                <option value="3">3 ★ <?= __('performance.comp_scale_3') ?></option>
                <option value="2">2 ★ <?= __('performance.comp_scale_2') ?></option>
                <option value="1">1 ★ <?= __('performance.comp_scale_1') ?></option>
              </select>
            </div>

            <!-- 5. Adaptability -->
            <div class="flex items-center justify-between gap-2 text-xs">
              <span class="text-gray-700 dark:text-slate-300 truncate text-[11px]"><?= __('performance.competency_adaptability') ?></span>
              <select name="comp_adaptability" class="rounded-lg border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-2 py-1 text-xs font-bold text-indigo-600 dark:text-indigo-400">
                <option value="5">5 ★ <?= __('performance.comp_scale_5') ?></option>
                <option value="4" selected>4 ★ <?= __('performance.comp_scale_4') ?></option>
                <option value="3">3 ★ <?= __('performance.comp_scale_3') ?></option>
                <option value="2">2 ★ <?= __('performance.comp_scale_2') ?></option>
                <option value="1">1 ★ <?= __('performance.comp_scale_1') ?></option>
              </select>
            </div>
          </div>

          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('attendance.date') ?></label>
              <input type="date" name="review_date" value="<?= date('Y-m-d') ?>"
                     class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-1.5 text-xs text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none">
            </div>
            <div>
              <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('performance.due_date') ?></label>
              <input type="date" name="due_date" value="<?= date('Y-m-d', strtotime('+30 days')) ?>"
                     class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-1.5 text-xs text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none">
            </div>
          </div>

          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('performance.strengths') ?></label>
            <textarea name="strengths" rows="2" placeholder="<?= __('performance.strengths') ?>..."
                      class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-1.5 text-xs text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none"></textarea>
          </div>

          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('performance.improvements') ?></label>
            <textarea name="improvements" rows="2" placeholder="<?= __('performance.improvements') ?>..."
                      class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-1.5 text-xs text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none"></textarea>
          </div>

          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('performance.comments') ?></label>
            <textarea name="comments" rows="2" placeholder="<?= __('performance.comments') ?>..."
                      class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-1.5 text-xs text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none"></textarea>
          </div>

          <button type="submit" class="w-full rounded-xl bg-blue-600 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-500/25 hover:bg-blue-700 transition">
            <?= __('performance.submit_review') ?>
          </button>
        </form>
      </div>
    <?php endif; ?>
  </div>
</div>
