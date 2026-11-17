<div class="space-y-6">
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm">
    <div>
      <div class="flex items-center gap-3">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= e($posting['title']) ?></h1>
        <?= status_badge($posting['status']) ?>
      </div>
      <p class="text-sm text-gray-500 mt-1"><?= e($posting['department_name'] ?? '—') ?> &bull; <?= e($posting['location'] ?? 'Remote') ?></p>
    </div>
    <div class="flex items-center gap-2">
      <a href="<?= url('recruitment/postings') ?>" class="rounded-xl bg-gray-100 dark:bg-slate-800 px-4 py-2 text-sm font-semibold text-gray-700 dark:text-slate-300 hover:bg-gray-200 dark:hover:bg-slate-700 transition">
        &larr; <?= __('general.back') ?>
      </a>
      <form method="POST" action="<?= url('recruitment/postings/' . $posting['id'] . '/delete') ?>" onsubmit="return confirm('<?= __('general.confirm_delete') ?>');">
        <?= csrf_field() ?>
        <button type="submit" class="rounded-xl bg-rose-50 px-4 py-2 text-sm font-semibold text-rose-600 hover:bg-rose-100 transition">
          <?= __('general.delete') ?>
        </button>
      </form>
    </div>
  </div>

  <!-- Applicants for this posting -->
  <div class="overflow-hidden rounded-2xl bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 shadow-sm">
    <div class="px-6 py-4 border-b border-gray-100 dark:border-slate-800 flex items-center justify-between">
      <h2 class="text-base font-bold text-gray-900 dark:text-white"><?= __('recruitment.applicants') ?> (<?= count($applicants) ?>)</h2>
      <a href="<?= url('recruitment/pipeline') ?>" class="text-xs font-semibold text-blue-600 hover:text-blue-500"><?= __('recruitment.view_pipeline') ?> &rarr;</a>
    </div>

    <table class="min-w-full divide-y divide-gray-200 dark:divide-slate-800 text-left text-sm">
      <thead class="bg-gray-50 dark:bg-slate-800/60 text-xs font-semibold uppercase tracking-wider text-gray-500">
        <tr>
          <th class="py-3.5 pl-6 pr-3"><?= __('recruitment.applicant_name') ?></th>
          <th class="px-3 py-3.5"><?= __('recruitment.contact') ?></th>
          <th class="px-3 py-3.5"><?= __('recruitment.stage') ?></th>
          <th class="px-3 py-3.5"><?= __('recruitment.applied_date') ?></th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100 dark:divide-slate-800 text-gray-700 dark:text-slate-300">
        <?php if (empty($applicants)): ?>
          <tr><td colspan="4" class="py-8 text-center text-gray-400"><?= __('recruitment.no_applicants_post') ?></td></tr>
        <?php else: ?>
          <?php foreach ($applicants as $app): ?>
            <tr class="hover:bg-gray-50 dark:hover:bg-slate-800/60 transition">
              <td class="whitespace-nowrap py-4 pl-6 pr-3 font-bold text-gray-900 dark:text-white"><?= e($app['first_name'] . ' ' . $app['last_name']) ?></td>
              <td class="whitespace-nowrap px-3 py-4 text-xs text-gray-500"><?= e($app['email']) ?></td>
              <td class="whitespace-nowrap px-3 py-4"><?= status_badge($app['stage']) ?></td>
              <td class="whitespace-nowrap px-3 py-4 text-xs text-gray-400"><?= e($app['created_at']) ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
