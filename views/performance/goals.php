<div class="space-y-6">
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
      <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= __('performance.performance_goals') ?></h1>
      <p class="text-sm text-gray-500 mt-1"><?= __('performance.goals_subtitle') ?></p>
    </div>
    <a href="<?= url('performance') ?>" class="text-sm font-semibold text-gray-600 hover:text-gray-900 dark:text-white">&larr; <?= __('performance.back_to_overview') ?></a>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Goals List -->
    <div class="lg:col-span-2 space-y-4">
      <?php if (empty($goals)): ?>
        <div class="bg-white dark:bg-slate-900 p-12 text-center text-gray-400 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm">
          <?= __('performance.no_goals') ?>
        </div>
      <?php else: ?>
        <?php foreach ($goals as $g): ?>
          <div class="bg-white dark:bg-slate-900 p-5 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm space-y-3">
            <div class="flex items-center justify-between flex-wrap gap-2">
              <div>
                <div class="flex items-center gap-2">
                  <h3 class="text-sm font-bold text-gray-900 dark:text-white"><?= e($g['title']) ?></h3>
                  <span class="inline-flex items-center rounded-md px-2 py-0.5 text-[10px] font-semibold <?= ($g['goal_type'] ?? 'numeric') === 'numeric' ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950/60 dark:text-indigo-300' : 'bg-purple-50 text-purple-700 dark:bg-purple-950/60 dark:text-purple-300' ?>">
                    <?= ($g['goal_type'] ?? 'numeric') === 'numeric' ? __('performance.goal_type_numeric') : __('performance.goal_type_qualitative') ?>
                  </span>
                  <span class="inline-flex items-center rounded-md bg-amber-50 dark:bg-amber-950/60 px-2 py-0.5 text-[10px] font-semibold text-amber-700 dark:text-amber-300">
                    <?= __('performance.goal_weight') ?>: %<?= (int) ($g['weight'] ?? 20) ?>
                  </span>
                </div>
                <p class="text-xs text-gray-400 mt-1"><?= e($g['employee_name']) ?> &bull; <?= __('general.due') ?>: <?= e($g['due_date'] ?? __('general.n_a')) ?></p>
              </div>
              <span class="rounded-lg bg-blue-50 dark:bg-blue-950/60 px-2.5 py-1 text-xs font-bold text-blue-700 dark:text-blue-300 capitalize">
                <?= e($g['priority']) ?>
              </span>
            </div>

            <?php if (!empty($g['description'])): ?>
              <p class="text-xs text-gray-600 dark:text-slate-300"><?= e($g['description']) ?></p>
            <?php endif; ?>

            <div class="space-y-1">
              <div class="flex justify-between text-xs text-gray-500">
                <span><?= __('performance.progress') ?>: <?= e($g['current_progress'] ?: '0') ?> / <?= e($g['target_value'] ?: '100%') ?></span>
                <span class="font-bold text-gray-900 dark:text-white"><?= e($g['progress_percentage']) ?>%</span>
              </div>
              <div class="w-full bg-gray-100 dark:bg-slate-800 rounded-full h-2">
                <div class="bg-blue-600 h-2 rounded-full" style="width: <?= min(100, (int)$g['progress_percentage']) ?>%"></div>
              </div>
            </div>

            <!-- Update Progress Form Inline -->
            <form method="POST" action="<?= url('performance/goals/' . $g['id']) ?>" class="flex items-center gap-2 pt-2 border-t border-gray-50 dark:border-slate-800 text-xs">
              <?= csrf_field() ?>
              <input type="number" min="0" max="100" name="progress_percentage" value="<?= e($g['progress_percentage']) ?>" placeholder="%"
                     class="w-20 rounded-lg border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-2.5 py-1 text-xs text-gray-900 dark:text-white focus:outline-none focus:border-blue-600">
              <input type="text" name="current_progress" value="<?= e($g['current_progress'] ?? '') ?>" placeholder="<?= __('performance.target_metric') ?>"
                     class="flex-1 rounded-lg border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-2.5 py-1 text-xs text-gray-900 dark:text-white focus:outline-none focus:border-blue-600">
              <button type="submit" class="rounded-lg bg-slate-900 dark:bg-slate-700 px-3 py-1 font-semibold text-white hover:bg-slate-800 dark:hover:bg-slate-600 transition">
                <?= __('performance.update_progress') ?>
              </button>
            </form>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <!-- Create Goal Form -->
    <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm h-fit space-y-4">
      <h2 class="text-base font-bold text-gray-900 dark:text-white border-b border-gray-100 dark:border-slate-800 pb-2"><?= __('performance.create_goal') ?></h2>
      <form method="POST" action="<?= url('performance/goals') ?>" class="space-y-3">
        <?= csrf_field() ?>
        <?php if (Auth::isHR()): ?>
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('performance.assign_to') ?></label>
            <select name="employee_id" class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 dark:bg-slate-800 dark:text-white">
              <?php foreach ($employees as $emp): ?>
                <option value="<?= $emp['id'] ?>"><?= e($emp['first_name'] . ' ' . $emp['last_name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        <?php endif; ?>

        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('performance.goal_title') ?> *</label>
          <input type="text" name="title" required placeholder="<?= __('performance.target_metric_ph') ?>"
                 class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
        </div>

        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('performance.goal_type') ?></label>
            <select name="goal_type" class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none">
              <option value="numeric"><?= __('performance.goal_type_numeric') ?></option>
              <option value="qualitative"><?= __('performance.goal_type_qualitative') ?></option>
            </select>
          </div>
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('performance.goal_weight') ?></label>
            <input type="number" min="1" max="100" name="weight" value="20"
                   class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none">
          </div>
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('performance.target_metric') ?></label>
          <input type="text" name="target_value" placeholder="<?= __('performance.target_metric_ph') ?>"
                 class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
        </div>

        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('performance.due_date') ?></label>
            <input type="date" name="due_date" value="<?= date('Y-m-d', strtotime('+90 days')) ?>"
                   class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
          </div>
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('performance.priority') ?></label>
            <select name="priority" class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 dark:bg-slate-800 dark:text-white">
              <option value="medium"><?= __('performance.priority_medium') ?></option>
              <option value="high"><?= __('performance.priority_high') ?></option>
              <option value="low"><?= __('performance.priority_low') ?></option>
            </select>
          </div>
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('performance.description') ?></label>
          <textarea name="description" rows="2" placeholder="<?= __('performance.description') ?>..."
                    class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600"></textarea>
        </div>

        <button type="submit" class="w-full rounded-xl bg-blue-600 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-500/25 hover:bg-blue-700 transition">
          <?= __('performance.add_goal') ?>
        </button>
      </form>
    </div>
  </div>
</div>
