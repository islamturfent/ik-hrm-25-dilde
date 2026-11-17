<div class="space-y-6" x-data="{ 
  editModalOpen: false, 
  editDept: { id: 0, name: '', manager_id: '' } 
}">
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
      <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= __('general.departments') ?></h1>
      <p class="text-sm text-gray-500 dark:text-slate-400 mt-1"><?= __('departments.subtitle') ?></p>
    </div>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- List / Table -->
    <div class="lg:col-span-2 overflow-hidden rounded-2xl bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 shadow-sm">
      <table class="min-w-full divide-y divide-gray-200 dark:divide-slate-800 text-left text-sm">
        <thead class="bg-gray-50 dark:bg-slate-800/60 text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-slate-400">
          <tr>
            <th class="py-3.5 pl-6 pr-3"><?= __('departments.name') ?></th>
            <th class="px-3 py-3.5"><?= __('departments.manager') ?></th>
            <th class="px-3 py-3.5"><?= __('departments.staff_count') ?></th>
            <th class="relative py-3.5 pl-3 pr-6 text-right"><?= __('general.actions') ?></th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-slate-800 text-gray-700 dark:text-slate-300">
          <?php if (empty($departments)): ?>
            <tr><td colspan="4" class="py-8 text-center text-gray-400 dark:text-slate-500"><?= __('departments.no_departments') ?></td></tr>
          <?php else: ?>
            <?php foreach ($departments as $dept): ?>
              <tr class="hover:bg-gray-50 dark:hover:bg-slate-800/50 transition">
                <td class="py-4 pl-6 pr-3 font-bold text-gray-900 dark:text-white"><?= e($dept['name']) ?></td>
                <td class="px-3 py-4 text-gray-600 dark:text-slate-400"><?= e($dept['manager_name'] ?? __('departments.not_assigned')) ?></td>
                <td class="px-3 py-4 font-semibold text-blue-600 dark:text-blue-400"><?= e($dept['employee_count']) ?> <?= __('general.members') ?></td>
                <td class="py-4 pl-3 pr-6 text-right whitespace-nowrap">
                  <?php if (Auth::isHR()): ?>
                    <div class="flex items-center justify-end gap-2">
                      <!-- Edit Button -->
                      <button type="button" 
                              @click="editDept = { id: <?= (int)$dept['id'] ?>, name: <?= htmlspecialchars(json_encode((string)$dept['name']), ENT_QUOTES, 'UTF-8') ?>, manager_id: '<?= e($dept['manager_id'] ?? '') ?>' }; editModalOpen = true;"
                              class="inline-flex items-center gap-1 rounded-lg px-2.5 py-1 text-xs font-semibold text-blue-600 dark:text-blue-400 hover:text-blue-700 hover:bg-blue-50 dark:hover:bg-blue-950/50 transition"
                              title="<?= __('general.edit') ?>">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        <span><?= __('general.edit') ?></span>
                      </button>

                      <!-- Delete Button -->
                      <?php if (Auth::isAdmin()): ?>
                        <form method="POST" action="<?= url('departments/' . $dept['id'] . '/delete') ?>" class="inline" onsubmit="return confirm('<?= __('general.confirm_delete') ?>');">
                          <?= csrf_field() ?>
                          <button type="submit" 
                                  class="inline-flex items-center gap-1 rounded-lg px-2.5 py-1 text-xs font-semibold text-rose-600 dark:text-rose-400 hover:text-rose-700 hover:bg-rose-50 dark:hover:bg-rose-950/50 transition"
                                  title="<?= __('general.delete') ?>">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                            <span><?= __('general.delete') ?></span>
                          </button>
                        </form>
                      <?php endif; ?>
                    </div>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <!-- Create Department Form -->
    <?php if (Auth::isHR()): ?>
      <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm h-fit space-y-4">
        <h2 class="text-base font-bold text-gray-900 dark:text-white border-b border-gray-100 dark:border-slate-800 pb-3"><?= __('departments.add_department') ?></h2>
        <form method="POST" action="<?= url('departments') ?>" class="space-y-4">
          <?= csrf_field() ?>
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('departments.name') ?> *</label>
            <input type="text" name="name" required placeholder="<?= __('departments.placeholder_name') ?>"
                   class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 shadow-sm">
          </div>
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('departments.manager') ?></label>
            <select name="manager_id" class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 shadow-sm">
              <option value=""><?= __('departments.none') ?></option>
              <?php foreach ($employees as $mgr): ?>
                <option value="<?= $mgr['id'] ?>"><?= e($mgr['first_name'] . ' ' . $mgr['last_name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <button type="submit" class="w-full rounded-xl bg-blue-600 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-500/25 hover:bg-blue-700 transition">
            <?= __('departments.add_department') ?>
          </button>
        </form>
      </div>
    <?php endif; ?>
  </div>

  <!-- Edit Department Modal -->
  <div x-show="editModalOpen" 
       x-transition:enter="transition ease-out duration-200"
       x-transition:enter-start="opacity-0"
       x-transition:enter-end="opacity-100"
       x-transition:leave="transition ease-in duration-150"
       x-transition:leave-start="opacity-100"
       x-transition:leave-end="opacity-0"
       class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4" 
       style="display: none;"
       aria-labelledby="modal-title" 
       role="dialog" 
       aria-modal="true">
    
    <!-- Modal panel -->
    <div @click.away="editModalOpen = false"
         class="relative w-full max-w-lg bg-white dark:bg-slate-900 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-800 overflow-hidden transform transition-all">
      
      <form method="POST" :action="'<?= url('departments') ?>/' + editDept.id" class="p-6 space-y-5">
          <?= csrf_field() ?>
          
          <div class="flex items-center justify-between border-b border-gray-100 dark:border-slate-800 pb-4">
            <div class="flex items-center gap-3">
              <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
              </div>
              <div>
                <h3 class="text-base font-bold text-gray-900 dark:text-white" id="modal-title">
                  <?= __('departments.edit_department') ?>
                </h3>
                <p class="text-xs text-gray-500 dark:text-slate-400 mt-0.5">
                  <?= __('departments.subtitle') ?>
                </p>
              </div>
            </div>
            <button type="button" 
                    @click="editModalOpen = false"
                    class="rounded-lg p-1.5 text-gray-400 hover:text-gray-500 hover:bg-gray-100 dark:hover:bg-slate-800 transition">
              <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
              </svg>
            </button>
          </div>

          <!-- Name -->
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('departments.name') ?> *</label>
            <input type="text" name="name" x-model="editDept.name" required
                   class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 shadow-sm">
          </div>

          <!-- Manager -->
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('departments.manager') ?></label>
            <select name="manager_id" x-model="editDept.manager_id"
                    class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 shadow-sm">
              <option value=""><?= __('departments.none') ?></option>
              <?php foreach ($employees as $mgr): ?>
                <option value="<?= $mgr['id'] ?>"><?= e($mgr['first_name'] . ' ' . $mgr['last_name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <!-- Actions -->
          <div class="flex items-center justify-end gap-3 pt-3 border-t border-gray-100 dark:border-slate-800">
            <button type="button" 
                    @click="editModalOpen = false"
                    class="rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-4 py-2 text-xs font-semibold text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-700 transition">
              <?= __('general.cancel') ?>
            </button>
            <button type="submit" 
                    class="rounded-xl bg-blue-600 px-5 py-2 text-xs font-semibold text-white shadow-lg shadow-blue-500/25 hover:bg-blue-700 transition">
              <?= __('general.save') ?>
            </button>
          </div>
        </form>
      </div>
  </div>
</div>
