<div class="space-y-6">
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
      <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= __('recruitment.title') ?></h1>
      <p class="text-sm text-gray-500 mt-1"><?= __('recruitment.subtitle') ?></p>
    </div>
    <div class="flex items-center gap-3">
      <a href="<?= url('recruitment/pipeline') ?>" class="rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800 transition">
        <?= __('recruitment.pipeline') ?>
      </a>
      <?php if (Auth::isHR()): ?>
        <a href="<?= url('recruitment/postings/create') ?>" class="rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 transition">
          <?= __('recruitment.create_posting') ?>
        </a>
      <?php endif; ?>
    </div>
  </div>

  <!-- KPI Cards -->
  <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
    <div class="bg-white dark:bg-slate-900 p-5 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm">
      <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider"><?= __('recruitment.open_positions') ?></span>
      <div class="mt-2 text-3xl font-extrabold text-blue-600"><?= e($stats['open_postings']) ?></div>
    </div>
    <div class="bg-white dark:bg-slate-900 p-5 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm">
      <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider"><?= __('recruitment.total_applicants') ?></span>
      <div class="mt-2 text-3xl font-extrabold text-gray-900 dark:text-white"><?= e($stats['total_applicants']) ?></div>
    </div>
    <div class="bg-white dark:bg-slate-900 p-5 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm">
      <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider"><?= __('recruitment.hired_candidates') ?></span>
      <div class="mt-2 text-3xl font-extrabold text-emerald-600"><?= e($stats['hired_count']) ?></div>
    </div>
  </div>

  <!-- Active Jobs Table -->
  <div class="overflow-hidden rounded-2xl bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 shadow-sm">
    <div class="px-6 py-4 border-b border-gray-100 dark:border-slate-800 flex items-center justify-between">
      <h2 class="text-base font-bold text-gray-900 dark:text-white"><?= __('recruitment.active_postings') ?></h2>
      <a href="<?= url('recruitment/postings') ?>" class="text-xs font-semibold text-blue-600 hover:text-blue-500"><?= __('recruitment.view_all') ?> &rarr;</a>
    </div>
    <table class="min-w-full divide-y divide-gray-200 dark:divide-slate-800 text-left text-sm">
      <thead class="bg-gray-50 dark:bg-slate-800/60 text-xs font-semibold uppercase tracking-wider text-gray-500">
        <tr>
          <th class="py-3.5 pl-6 pr-3"><?= __('recruitment.job_title') ?></th>
          <th class="px-3 py-3.5"><?= __('employees.department') ?></th>
          <th class="px-3 py-3.5"><?= __('employees.employment_type') ?></th>
          <th class="px-3 py-3.5"><?= __('recruitment.applicants') ?></th>
          <th class="px-3 py-3.5"><?= __('general.status') ?></th>
          <th class="relative py-3.5 pl-3 pr-6 text-right"><?= __('general.actions') ?></th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100 dark:divide-slate-800 text-gray-700 dark:text-slate-300">
        <?php if (empty($postings)): ?>
          <tr><td colspan="6" class="py-12 text-center text-gray-400"><?= __('recruitment.no_active_postings') ?></td></tr>
        <?php else: ?>
          <?php foreach ($postings as $p): ?>
            <tr class="hover:bg-gray-50 dark:hover:bg-slate-800/60 transition">
              <td class="whitespace-nowrap py-4 pl-6 pr-3 font-bold text-gray-900 dark:text-white">
                <?= e($p['title']) ?>
              </td>
              <td class="whitespace-nowrap px-3 py-4 text-xs text-gray-500">
                <?= e($p['department_name'] ?? '—') ?>
              </td>
              <td class="whitespace-nowrap px-3 py-4 text-xs capitalize text-gray-600">
                <?= str_replace('_', ' ', e($p['type'])) ?>
              </td>
              <td class="whitespace-nowrap px-3 py-4 font-bold text-blue-600">
                <?= e($p['applicant_count']) ?> <?= __('general.candidates') ?>
              </td>
              <td class="whitespace-nowrap px-3 py-4">
                <?= status_badge($p['status']) ?>
              </td>
              <td class="whitespace-nowrap py-4 pl-3 pr-6 text-right text-xs">
                <a href="<?= url('recruitment/postings/' . $p['id']) ?>" class="rounded-lg bg-gray-100 dark:bg-slate-800 px-3 py-1.5 font-semibold text-gray-700 dark:text-slate-300 hover:bg-gray-200 dark:hover:bg-slate-700 transition">
                  <?= __('payroll.manage') ?> &rarr;
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
