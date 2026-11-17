<div class="space-y-6">
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
      <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= __('performance.title') ?></h1>
      <p class="text-sm text-gray-500 mt-1"><?= __('performance.subtitle') ?></p>
    </div>
    <div class="flex items-center gap-3">
      <a href="<?= url('performance/goals') ?>" class="rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-4 py-2.5 text-sm font-semibold text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-700 transition">
        <?= __('performance.performance_goals') ?>
      </a>
      <a href="<?= url('performance/reviews') ?>" class="rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 transition">
        <?= __('performance.performance_reviews') ?>
      </a>
    </div>
  </div>

  <!-- Top KPI Cards -->
  <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="rounded-2xl bg-white dark:bg-slate-900 p-4 border border-gray-100 dark:border-slate-800 shadow-sm">
      <p class="text-xs font-medium text-gray-500 dark:text-slate-400"><?= __('performance.overall_success_score') ?></p>
      <p class="text-2xl font-black text-blue-600 mt-1"><?= $stats['avg_score'] ?? 0 ?> <span class="text-xs font-normal text-gray-400">/ 100</span></p>
      <span class="text-[11px] text-gray-400"><?= $stats['total_reviews'] ?? 0 ?> <?= __('performance.performance_reviews') ?></span>
    </div>
    <div class="rounded-2xl bg-white dark:bg-slate-900 p-4 border border-gray-100 dark:border-slate-800 shadow-sm">
      <p class="text-xs font-medium text-gray-500 dark:text-slate-400"><?= __('performance.competency_score') ?></p>
      <p class="text-2xl font-black text-indigo-600 mt-1"><?= $stats['avg_competency'] ?? 0 ?> <span class="text-xs font-normal text-gray-400">/ 100</span></p>
      <span class="text-[11px] text-gray-400">5 Temel Yetkinlik</span>
    </div>
    <div class="rounded-2xl bg-white dark:bg-slate-900 p-4 border border-gray-100 dark:border-slate-800 shadow-sm">
      <p class="text-xs font-medium text-gray-500 dark:text-slate-400"><?= __('performance.goal_score') ?></p>
      <p class="text-2xl font-black text-emerald-600 mt-1"><?= $stats['avg_goal'] ?? 0 ?> <span class="text-xs font-normal text-gray-400">/ 100</span></p>
      <span class="text-[11px] text-gray-400"><?= count($goals) ?> Aktif Hedef / OKR</span>
    </div>
    <div class="rounded-2xl bg-white dark:bg-slate-900 p-4 border border-gray-100 dark:border-slate-800 shadow-sm">
      <p class="text-xs font-medium text-gray-500 dark:text-slate-400"><?= __('performance.eval_degree') ?></p>
      <div class="flex items-center gap-1.5 mt-2 flex-wrap">
        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300">90°</span>
        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-blue-50 dark:bg-blue-950/60 text-blue-700 dark:text-blue-300">180°</span>
        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-50 dark:bg-indigo-950/60 text-indigo-700 dark:text-indigo-300">270°</span>
        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-purple-50 dark:bg-purple-950/60 text-purple-700 dark:text-purple-300">360°</span>
      </div>
      <span class="text-[11px] text-gray-400 mt-1 block">Çok Yönlü Değerlendirme</span>
    </div>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Goals Overview -->
    <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm space-y-4">
      <div class="flex items-center justify-between border-b border-gray-100 dark:border-slate-800 pb-3">
        <h2 class="text-base font-bold text-gray-900 dark:text-white"><?= __('performance.active_goals') ?></h2>
        <a href="<?= url('performance/goals') ?>" class="text-xs font-semibold text-blue-600 hover:text-blue-500"><?= __('performance.view_all') ?> &rarr;</a>
      </div>
      <div class="space-y-3">
        <?php if (empty($goals)): ?>
          <p class="text-xs text-gray-400 py-6 text-center"><?= __('performance.no_goals') ?></p>
        <?php else: ?>
          <?php foreach (array_slice($goals, 0, 4) as $g): ?>
            <div class="p-3 rounded-xl bg-gray-50 dark:bg-slate-800/60 border border-gray-100 dark:border-slate-800 space-y-2">
              <div class="flex items-center justify-between">
                <div class="flex items-center gap-1.5">
                  <span class="text-xs font-bold text-gray-900 dark:text-white"><?= e($g['title']) ?></span>
                  <span class="text-[10px] font-semibold text-gray-400">%<?= (int)($g['weight'] ?? 20) ?></span>
                </div>
                <span class="text-xs font-mono font-bold text-blue-600"><?= e($g['progress_percentage']) ?>%</span>
              </div>
              <div class="w-full bg-gray-200 dark:bg-slate-700 rounded-full h-1.5">
                <div class="bg-blue-600 h-1.5 rounded-full" style="width: <?= min(100, (int)$g['progress_percentage']) ?>%"></div>
              </div>
              <p class="text-[11px] text-gray-400"><?= e($g['employee_name']) ?> &bull; <?= __('general.due') ?>: <?= e($g['due_date'] ?? __('general.n_a')) ?></p>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>

    <!-- Recent Appraisals -->
    <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm space-y-4">
      <div class="flex items-center justify-between border-b border-gray-100 dark:border-slate-800 pb-3">
        <h2 class="text-base font-bold text-gray-900 dark:text-white"><?= __('performance.recent_reviews') ?></h2>
        <a href="<?= url('performance/reviews') ?>" class="text-xs font-semibold text-blue-600 hover:text-blue-500"><?= __('performance.view_all') ?> &rarr;</a>
      </div>
      <div class="space-y-3">
        <?php if (empty($reviews)): ?>
          <p class="text-xs text-gray-400 py-6 text-center"><?= __('performance.no_reviews') ?></p>
        <?php else: ?>
          <?php foreach (array_slice($reviews, 0, 4) as $r): ?>
            <div class="flex items-center justify-between p-3 rounded-xl bg-gray-50 dark:bg-slate-800/60 border border-gray-100 dark:border-slate-800">
              <div>
                <div class="flex items-center gap-1.5">
                  <p class="text-xs font-bold text-gray-900 dark:text-white"><?= e($r['employee_name']) ?></p>
                  <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-purple-50 text-purple-700 dark:bg-purple-950/60 dark:text-purple-300">
                    <?= substr($r['evaluation_type'] ?? '90', 0, 4) ?>°
                  </span>
                </div>
                <p class="text-[11px] text-gray-500"><?= e($r['period_name']) ?> &bull; <?= __('performance.evaluator') ?>: <?= e($r['reviewer_name'] ?? 'HR') ?></p>
              </div>
              <div class="text-right">
                <span class="text-sm font-black text-emerald-600"><?= number_format((float)$r['score'], 1) ?> / 100</span>
                <span class="block text-[10px] uppercase font-bold text-gray-400"><?= str_replace('_', ' ', e($r['overall_rating'] ?? 'good')) ?></span>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
