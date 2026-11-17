<div class="space-y-6">
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
      <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= __('recruitment.pipeline') ?></h1>
      <p class="text-sm text-gray-500 mt-1"><?= __('recruitment.pipeline_desc') ?></p>
    </div>
    <a href="<?= url('recruitment') ?>" class="text-sm font-semibold text-gray-600 hover:text-gray-900 dark:text-white">&larr; <?= __('recruitment.back_to_recruitment') ?></a>
  </div>

  <!-- Kanban Columns -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4 overflow-x-auto pb-4">
    <?php
    $stages = [
      'applied'   => ['title' => __('recruitment.stages_applied'),   'color' => 'bg-slate-100 text-slate-700'],
      'screening' => ['title' => __('recruitment.stages_screening'), 'color' => 'bg-blue-50 text-blue-700'],
      'interview' => ['title' => __('recruitment.stages_interview'), 'color' => 'bg-indigo-50 text-indigo-700'],
      'offer'     => ['title' => __('recruitment.stages_offer'),     'color' => 'bg-purple-50 text-purple-700'],
      'hired'     => ['title' => __('recruitment.stages_hired'),     'color' => 'bg-emerald-50 text-emerald-700'],
      'rejected'  => ['title' => __('recruitment.stages_rejected'),  'color' => 'bg-rose-50 text-rose-700'],
    ];
    ?>

    <?php foreach ($stages as $stageKey => $sInfo): 
      $cards = $kanban[$stageKey] ?? [];
    ?>
      <div class="bg-gray-50 dark:bg-slate-800/60/75 rounded-2xl p-3 border border-gray-200 dark:border-slate-700/60 min-w-[200px] flex flex-col min-h-[450px]">
        <div class="flex items-center justify-between px-2 py-1 mb-2">
          <span class="text-xs font-bold uppercase tracking-wider <?= $sInfo['color'] ?> px-2 py-0.5 rounded-md">
            <?= $sInfo['title'] ?>
          </span>
          <span class="text-xs font-bold text-gray-400"><?= count($cards) ?></span>
        </div>

        <div class="space-y-2.5 flex-1">
          <?php foreach ($cards as $c): ?>
            <div class="bg-white dark:bg-slate-900 p-3 rounded-xl border border-gray-100 dark:border-slate-800 shadow-sm space-y-2 hover:shadow transition">
              <div class="font-bold text-xs text-gray-900 dark:text-white"><?= e($c['first_name'] . ' ' . $c['last_name']) ?></div>
              <div class="text-[11px] text-gray-500 font-medium truncate"><?= e($c['posting_title']) ?></div>
              
              <!-- Quick stage move buttons -->
              <?php if (Auth::isHR()): ?>
                <form method="POST" action="<?= url('recruitment/applicants/' . $c['id'] . '/stage') ?>" class="pt-1 border-t border-gray-50 flex items-center justify-between text-[10px]">
                  <?= csrf_field() ?>
                  <select name="stage" onchange="this.form.submit()" class="rounded border border-gray-200 dark:border-slate-700 bg-gray-50 dark:bg-slate-800/60 px-1 py-0.5 text-[10px] text-gray-700 dark:text-slate-300">
                    <?php foreach ($stages as $sk => $si): ?>
                      <option value="<?= $sk ?>" <?= $sk === $stageKey ? 'selected' : '' ?>><?= $si['title'] ?></option>
                    <?php endforeach; ?>
                  </select>
                </form>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>
