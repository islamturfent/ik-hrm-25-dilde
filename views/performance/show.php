<?php
  $compArray = $review['competency_array'] ?? [];
  $evalType = $review['evaluation_type'] ?? '90_manager';
  $role = $review['reviewer_role'] ?? 'manager';
  $compScore = (float)($review['competency_score'] ?? 0);
  $goalScore = (float)($review['goal_score'] ?? 0);
  $finalScore = (float)($review['score'] ?? 0);

  // 9-Box Matrix Position
  if ($finalScore >= 85 && $compScore >= 80) {
      $nineBox = __('performance.nine_box_high_pot_high_perf');
      $nineBoxClass = 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300 border-emerald-200 dark:border-emerald-800';
  } elseif ($finalScore >= 70) {
      $nineBox = __('performance.nine_box_core_performer');
      $nineBoxClass = 'bg-blue-50 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300 border-blue-200 dark:border-blue-800';
  } else {
      $nineBox = __('performance.nine_box_development');
      $nineBoxClass = 'bg-amber-50 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300 border-amber-200 dark:border-amber-800';
  }
?>

<div class="max-w-4xl mx-auto space-y-6">
  <!-- Top Navigation & Action Header -->
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
      <div class="flex items-center gap-2">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= __('performance.performance_card') ?></h1>
        <span class="rounded-md bg-purple-100 text-purple-800 dark:bg-purple-950/60 dark:text-purple-300 px-2 py-0.5 text-xs font-bold">
          <?= substr($evalType, 0, 4) ?>° <?= __('performance.eval_degree') ?>
        </span>
      </div>
      <p class="text-sm text-gray-500 mt-1">
        <?= e($review['employee_name']) ?> (<?= e($review['employee_code'] ?? '') ?>) &bull; <?= e($review['department_name'] ?? '—') ?> &bull; <?= e($review['position_title'] ?? '') ?>
      </p>
    </div>

    <div class="flex items-center gap-2">
      <a href="<?= url('performance/reviews') ?>" class="rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-xs font-semibold text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-700 transition">
        &larr; <?= __('performance.back_to_overview') ?>
      </a>

      <?php if (Auth::isHR()): ?>
        <form method="POST" action="<?= url('performance/reviews/' . $review['id'] . '/remind') ?>" class="inline" onsubmit="return confirm('<?= __('performance.send_reminder') ?>?');">
          <?= csrf_field() ?>
          <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl border border-amber-200 dark:border-amber-800 bg-amber-50 dark:bg-amber-950/40 px-3.5 py-2 text-xs font-semibold text-amber-700 dark:text-amber-300 hover:bg-amber-100 transition shadow-sm">
            🔔 <?= __('performance.send_reminder') ?>
          </button>
        </form>
      <?php endif; ?>

      <button type="button" onclick="window.print()" class="inline-flex items-center gap-1.5 rounded-xl bg-blue-600 px-3.5 py-2 text-xs font-semibold text-white shadow-sm hover:bg-blue-700 transition">
        🖨️ <?= __('general.print') ?>
      </button>
    </div>
  </div>

  <!-- Score Summary Cards -->
  <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
    <!-- Overall Final Score -->
    <div class="rounded-2xl bg-white dark:bg-slate-900 p-4 border border-gray-100 dark:border-slate-800 shadow-sm">
      <span class="text-xs text-gray-400 font-semibold uppercase"><?= __('performance.overall_success_score') ?></span>
      <p class="text-3xl font-black text-blue-600 mt-1"><?= number_format($finalScore, 1) ?> <span class="text-xs text-gray-400 font-medium">/ 100</span></p>
      <span class="inline-block mt-1 px-2 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300 capitalize">
        <?= str_replace('_', ' ', e($review['overall_rating'])) ?>
      </span>
    </div>

    <!-- Competency Score -->
    <div class="rounded-2xl bg-white dark:bg-slate-900 p-4 border border-gray-100 dark:border-slate-800 shadow-sm">
      <span class="text-xs text-gray-400 font-semibold uppercase"><?= __('performance.competency_score') ?></span>
      <p class="text-3xl font-black text-indigo-600 mt-1"><?= number_format($compScore, 1) ?> <span class="text-xs text-gray-400 font-medium">/ 100</span></p>
      <span class="text-[11px] text-gray-400">%50 Ağırlıklı</span>
    </div>

    <!-- Goal / OKR Score -->
    <div class="rounded-2xl bg-white dark:bg-slate-900 p-4 border border-gray-100 dark:border-slate-800 shadow-sm">
      <span class="text-xs text-gray-400 font-semibold uppercase"><?= __('performance.goal_score') ?></span>
      <p class="text-3xl font-black text-emerald-600 mt-1"><?= number_format($goalScore, 1) ?> <span class="text-xs text-gray-400 font-medium">/ 100</span></p>
      <span class="text-[11px] text-gray-400">%50 Ağırlıklı</span>
    </div>

    <!-- 9-Box Position -->
    <div class="rounded-2xl bg-white dark:bg-slate-900 p-4 border border-gray-100 dark:border-slate-800 shadow-sm">
      <span class="text-xs text-gray-400 font-semibold uppercase"><?= __('performance.nine_box_matrix') ?></span>
      <div class="mt-2">
        <span class="inline-block px-2.5 py-1 rounded-xl text-xs font-bold border <?= $nineBoxClass ?>">
          <?= $nineBox ?>
        </span>
      </div>
    </div>
  </div>

  <!-- Competencies Breakdown Section -->
  <div class="rounded-2xl bg-white dark:bg-slate-900 p-6 border border-gray-100 dark:border-slate-800 shadow-sm space-y-4">
    <div class="flex items-center justify-between border-b border-gray-100 dark:border-slate-800 pb-3">
      <div>
        <h2 class="text-base font-bold text-gray-900 dark:text-white"><?= __('performance.competency_evaluation') ?></h2>
        <p class="text-xs text-gray-400 mt-0.5">5 Temel Başarı Boyutunda 1-5 Puan Skalası Dökümü</p>
      </div>
      <span class="text-xs font-bold text-indigo-600 dark:text-indigo-400 bg-indigo-50 dark:bg-indigo-950/60 px-3 py-1 rounded-xl">
        Ort: <?= !empty($compArray) ? round(array_sum($compArray)/count($compArray), 1) : 4.0 ?> / 5.0
      </span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
      <?php 
        $compNames = [
          'communication'   => __('performance.competency_communication'),
          'leadership'      => __('performance.competency_leadership'),
          'problem_solving' => __('performance.competency_problem_solving'),
          'task_management' => __('performance.competency_task_management'),
          'adaptability'    => __('performance.competency_adaptability'),
        ];
        foreach ($compNames as $cKey => $cTitle): 
          $val = (float)($compArray[$cKey] ?? 4.0);
          $pct = ($val / 5.0) * 100;
      ?>
        <div class="p-3.5 rounded-xl bg-gray-50 dark:bg-slate-800/60 border border-gray-100 dark:border-slate-800 space-y-2">
          <div class="flex items-center justify-between font-bold">
            <span class="text-gray-900 dark:text-white"><?= $cTitle ?></span>
            <span class="text-indigo-600 dark:text-indigo-400"><?= $val ?> / 5.0</span>
          </div>
          <div class="w-full bg-gray-200 dark:bg-slate-700 rounded-full h-2">
            <div class="bg-indigo-600 h-2 rounded-full transition-all" style="width: <?= $pct ?>%"></div>
          </div>
          <div class="flex justify-between text-[10px] text-gray-400">
            <span>1 (Yetersiz)</span>
            <span>3 (Beklenen)</span>
            <span>5 (Üstün)</span>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- 360 Multi-Rater / Gap Analysis -->
  <?php if (!empty($reviews360) && count($reviews360) > 1): ?>
    <div class="rounded-2xl bg-white dark:bg-slate-900 p-6 border border-gray-100 dark:border-slate-800 shadow-sm space-y-4">
      <div class="border-b border-gray-100 dark:border-slate-800 pb-3">
        <h2 class="text-base font-bold text-gray-900 dark:text-white"><?= __('performance.evaluator_comparison') ?></h2>
        <p class="text-xs text-gray-400 mt-0.5">360° Çoklu Değerlendirici Puanları & Fark / Uyum Analizi</p>
      </div>

      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-slate-800 text-left text-xs">
          <thead class="bg-gray-50 dark:bg-slate-800/60 text-gray-500 font-semibold uppercase text-[11px]">
            <tr>
              <th class="py-2.5 px-3"><?= __('performance.evaluator') ?></th>
              <th class="py-2.5 px-3"><?= __('performance.reviewer') ?></th>
              <th class="py-2.5 px-3"><?= __('performance.competency_score') ?></th>
              <th class="py-2.5 px-3"><?= __('performance.goal_score') ?></th>
              <th class="py-2.5 px-3"><?= __('performance.total_score') ?></th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100 dark:divide-slate-800 text-gray-700 dark:text-slate-300">
            <?php foreach ($reviews360 as $r3): ?>
              <tr>
                <td class="py-2.5 px-3 font-bold text-gray-900 dark:text-white"><?= e($r3['reviewer_name'] ?? 'HR') ?></td>
                <td class="py-2.5 px-3">
                  <span class="inline-block px-2 py-0.5 rounded text-[10px] font-semibold bg-gray-100 dark:bg-slate-800 text-gray-700 dark:text-slate-300">
                    <?= __('performance.role_' . ($r3['reviewer_role'] ?? 'manager')) ?>
                  </span>
                </td>
                <td class="py-2.5 px-3 font-semibold text-indigo-600 dark:text-indigo-400"><?= number_format((float)($r3['competency_score']??0), 1) ?></td>
                <td class="py-2.5 px-3 font-semibold text-emerald-600 dark:text-emerald-400"><?= number_format((float)($r3['goal_score']??0), 1) ?></td>
                <td class="py-2.5 px-3 font-black text-blue-600 dark:text-blue-400"><?= number_format((float)$r3['score'], 1) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  <?php endif; ?>

  <!-- Employee Active Goals / OKRs in Period -->
  <?php if (!empty($goals)): ?>
    <div class="rounded-2xl bg-white dark:bg-slate-900 p-6 border border-gray-100 dark:border-slate-800 shadow-sm space-y-4">
      <div class="flex items-center justify-between border-b border-gray-100 dark:border-slate-800 pb-3">
        <div>
          <h2 class="text-base font-bold text-gray-900 dark:text-white"><?= __('performance.performance_goals') ?> (OKR)</h2>
          <p class="text-xs text-gray-400 mt-0.5">Dönem Hedefleri ve Gerçekleşme Oranları</p>
        </div>
        <span class="text-xs font-semibold text-emerald-600 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950/60 px-2.5 py-1 rounded-lg">
          <?= count($goals) ?> Hedef
        </span>
      </div>

      <div class="space-y-3 text-xs">
        <?php foreach ($goals as $g): ?>
          <div class="p-3.5 rounded-xl bg-gray-50 dark:bg-slate-800/60 border border-gray-100 dark:border-slate-800 space-y-2">
            <div class="flex items-center justify-between flex-wrap gap-2">
              <span class="font-bold text-gray-900 dark:text-white"><?= e($g['title']) ?></span>
              <div class="flex items-center gap-2">
                <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-gray-200 dark:bg-slate-700 text-gray-700 dark:text-slate-300">
                  <?= __('performance.goal_weight') ?>: %<?= (int)($g['weight'] ?? 20) ?>
                </span>
                <span class="font-mono font-bold text-blue-600 dark:text-blue-400"><?= e($g['progress_percentage']) ?>%</span>
              </div>
            </div>
            <div class="w-full bg-gray-200 dark:bg-slate-700 rounded-full h-1.5">
              <div class="bg-blue-600 h-1.5 rounded-full" style="width: <?= min(100, (int)$g['progress_percentage']) ?>%"></div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endif; ?>

  <!-- Qualitative Feedback: Strengths & Development Areas -->
  <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
    <!-- Strengths -->
    <div class="rounded-2xl bg-white dark:bg-slate-900 p-5 border border-gray-100 dark:border-slate-800 shadow-sm space-y-2">
      <div class="flex items-center gap-2 text-emerald-600 dark:text-emerald-400 font-bold border-b border-gray-100 dark:border-slate-800 pb-2">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
        <span><?= __('performance.strengths') ?></span>
      </div>
      <p class="text-gray-700 dark:text-slate-300 leading-relaxed bg-gray-50 dark:bg-slate-800/60 p-3 rounded-xl min-h-[80px]">
        <?= nl2br(e($review['strengths'] ?: __('performance.no_details'))) ?>
      </p>
    </div>

    <!-- Improvements -->
    <div class="rounded-2xl bg-white dark:bg-slate-900 p-5 border border-gray-100 dark:border-slate-800 shadow-sm space-y-2">
      <div class="flex items-center gap-2 text-amber-600 dark:text-amber-400 font-bold border-b border-gray-100 dark:border-slate-800 pb-2">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
        <span><?= __('performance.improvements') ?></span>
      </div>
      <p class="text-gray-700 dark:text-slate-300 leading-relaxed bg-gray-50 dark:bg-slate-800/60 p-3 rounded-xl min-h-[80px]">
        <?= nl2br(e($review['improvements'] ?: __('performance.no_details'))) ?>
      </p>
    </div>
  </div>

  <!-- Signoff & Footer -->
  <div class="p-4 rounded-2xl bg-gray-50 dark:bg-slate-900 border border-gray-100 dark:border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between text-xs text-gray-500 gap-2">
    <span><?= __('performance.evaluator') ?>: <strong class="text-gray-800 dark:text-white"><?= e($review['reviewer_name'] ?? 'HR') ?></strong></span>
    <span><?= __('attendance.date') ?>: <strong class="text-gray-800 dark:text-white"><?= e($review['review_date']) ?></strong></span>
    <?php if (!empty($review['due_date'])): ?>
      <span><?= __('performance.due_date') ?>: <strong class="text-gray-800 dark:text-white"><?= e($review['due_date']) ?></strong></span>
    <?php endif; ?>
  </div>
</div>
