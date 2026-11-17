<div class="max-w-2xl mx-auto space-y-6">
  <div class="flex items-center justify-between">
    <div>
      <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= __('general.notifications') ?></h1>
      <p class="text-sm text-gray-500 mt-1"><?= __('general.notifications_subtitle') ?></p>
    </div>
    <form method="POST" action="<?= url('notifications/read-all') ?>">
      <?= csrf_field() ?>
      <button type="submit" class="text-xs font-semibold text-blue-600 hover:text-blue-800">
        <?= __('general.mark_all_read') ?>
      </button>
    </form>
  </div>

  <div class="bg-white dark:bg-slate-900 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm divide-y divide-gray-100 dark:divide-slate-800 overflow-hidden">
    <?php if (empty($notifications)): ?>
      <div class="p-12 text-center text-sm text-gray-400">
        <?= __('general.all_caught_up') ?>
      </div>
    <?php else: ?>
      <?php foreach ($notifications as $n): ?>
        <div class="p-4 flex items-start justify-between gap-4 <?= $n['read_at'] ? 'bg-white dark:bg-slate-900 opacity-70' : 'bg-blue-50/20' ?>">
          <div class="space-y-1">
            <h3 class="text-xs font-bold text-gray-900 dark:text-white"><?= e($n['title']) ?></h3>
            <p class="text-xs text-gray-600"><?= e($n['body']) ?></p>
            <span class="text-[10px] text-gray-400"><?= e($n['created_at']) ?></span>
          </div>
          <?php if (!$n['read_at']): ?>
            <form method="POST" action="<?= url('notifications/' . $n['id'] . '/read') ?>">
              <?= csrf_field() ?>
              <button type="submit" class="rounded-lg bg-gray-100 dark:bg-slate-800 px-2 py-1 text-[10px] font-semibold text-gray-600 hover:bg-gray-200 dark:hover:bg-slate-700">
                <?= __('general.mark_read') ?>
              </button>
            </form>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>
