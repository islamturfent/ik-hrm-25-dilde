<div class="max-w-2xl mx-auto space-y-6">
  <div class="flex items-center justify-between">
    <div>
      <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= __('recruitment.create_posting') ?></h1>
      <p class="text-sm text-gray-500 mt-1"><?= __('recruitment.postings_desc') ?></p>
    </div>
    <a href="<?= url('recruitment/postings') ?>" class="text-sm font-semibold text-gray-600 hover:text-gray-900 dark:text-white">&larr; <?= __('general.back') ?></a>
  </div>

  <form method="POST" action="<?= url('recruitment/postings') ?>" class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm space-y-4">
    <?= csrf_field() ?>

    <div>
      <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('recruitment.job_title') ?> *</label>
      <input type="text" name="title" required placeholder="<?= __('recruitment.title_placeholder') ?>"
             class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3.5 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
    </div>

    <div class="grid grid-cols-2 gap-4">
      <div>
        <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('recruitment.department') ?></label>
        <select name="department_id" class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 dark:bg-slate-800 dark:text-white">
          <option value=""><?= __('departments.none') ?></option>
          <?php foreach ($departments as $dept): ?>
            <option value="<?= $dept['id'] ?>"><?= e($dept['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('recruitment.employment_type') ?></label>
        <select name="type" class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 dark:bg-slate-800 dark:text-white">
          <option value="full_time"><?= __('employees.full_time') ?></option>
          <option value="part_time"><?= __('employees.part_time') ?></option>
          <option value="contract"><?= __('employees.contract') ?></option>
          <option value="intern"><?= __('employees.intern') ?></option>
        </select>
      </div>
    </div>

    <div class="grid grid-cols-2 gap-4">
      <div>
        <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('recruitment.location') ?></label>
        <input type="text" name="location" value="Istanbul, Turkey (Hybrid)"
               class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3.5 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 dark:bg-slate-800 dark:text-white">
      </div>
      <div>
        <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('recruitment.deadline') ?></label>
        <input type="date" name="deadline" value="<?= date('Y-m-d', strtotime('+30 days')) ?>"
               class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3.5 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
      </div>
    </div>

    <div>
      <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('recruitment.description') ?></label>
      <textarea name="description" rows="3" placeholder="<?= __('recruitment.job_description') ?>"
                class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3 py-2 text-xs focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600"></textarea>
    </div>

    <div>
      <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('recruitment.requirements') ?></label>
      <textarea name="requirements" rows="3" placeholder="<?= __('recruitment.requirements') ?>..."
                class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3 py-2 text-xs focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600"></textarea>
    </div>

    <div class="flex justify-end gap-3 pt-3">
      <a href="<?= url('recruitment/postings') ?>" class="rounded-xl bg-gray-100 dark:bg-slate-800 px-5 py-2.5 text-sm font-semibold text-gray-700 dark:text-slate-300 hover:bg-gray-200 dark:hover:bg-slate-700 transition">
        <?= __('general.cancel') ?>
      </a>
      <button type="submit" class="rounded-xl bg-blue-600 px-6 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-500/25 hover:bg-blue-700 transition">
        <?= __('recruitment.publish_posting') ?>
      </button>
    </div>
  </form>
</div>
