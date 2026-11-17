<div class="space-y-6" x-data="{ 
  editModalOpen: false, 
  editShift: { 
    id: 0, 
    name: '', 
    start_time: '09:00', 
    end_time: '18:00', 
    break_minutes: 60, 
    color: '#3B82F6' 
  } 
}">
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
      <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= __('shifts.title') ?></h1>
      <p class="text-sm text-gray-500 mt-1"><?= __('shifts.subtitle') ?></p>
    </div>
    <a href="<?= url('shifts/schedule') ?>" class="rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 transition">
      <?= __('shifts.weekly_schedule') ?> &rarr;
    </a>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Shift Definitions List -->
    <div class="lg:col-span-2 overflow-hidden rounded-2xl bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 shadow-sm">
      <table class="min-w-full divide-y divide-gray-200 dark:divide-slate-800 text-left text-sm">
        <thead class="bg-gray-50 dark:bg-slate-800/60 text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-slate-400">
          <tr>
            <th class="py-3.5 pl-6 pr-3"><?= __('shifts.shift_name') ?></th>
            <th class="px-3 py-3.5"><?= __('attendance.hours_worked') ?></th>
            <th class="px-3 py-3.5"><?= __('shifts.break') ?></th>
            <th class="relative py-3.5 pl-3 pr-6 text-right"><?= __('general.actions') ?></th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-slate-800 text-gray-700 dark:text-slate-300">
          <?php if (empty($shifts)): ?>
            <tr><td colspan="4" class="py-8 text-center text-gray-400 dark:text-slate-500"><?= __('shifts.no_shifts') ?></td></tr>
          <?php else: ?>
            <?php foreach ($shifts as $s): ?>
              <tr class="hover:bg-gray-50 dark:hover:bg-slate-800/50 dark:bg-slate-800/60 transition">
                <td class="py-4 pl-6 pr-3">
                  <div class="flex items-center gap-2">
                    <span class="h-3 w-3 rounded-full shrink-0" style="background-color: <?= e($s['color']) ?>"></span>
                    <span class="font-bold text-gray-900 dark:text-white"><?= e($s['name']) ?></span>
                  </div>
                </td>
                <td class="px-3 py-4 text-xs font-mono text-gray-600 dark:text-slate-400">
                  <?= e(substr($s['start_time'], 0, 5)) ?> &ndash; <?= e(substr($s['end_time'], 0, 5)) ?>
                </td>
                <td class="px-3 py-4 text-xs text-gray-500 dark:text-slate-400"><?= e($s['break_minutes']) ?> <?= __('shifts.mins') ?></td>
                <td class="py-4 pl-3 pr-6 text-right whitespace-nowrap text-xs">
                  <?php if (Auth::isHR()): ?>
                    <div class="flex items-center justify-end gap-2">
                      <!-- Edit Button -->
                      <button type="button" 
                              @click="editShift = { 
                                id: <?= (int)$s['id'] ?>, 
                                name: <?= htmlspecialchars(json_encode((string)$s['name']), ENT_QUOTES, 'UTF-8') ?>, 
                                start_time: '<?= substr(e($s['start_time']), 0, 5) ?>', 
                                end_time: '<?= substr(e($s['end_time']), 0, 5) ?>', 
                                break_minutes: <?= (int)$s['break_minutes'] ?>, 
                                color: '<?= e($s['color']) ?>' 
                              }; editModalOpen = true;"
                              class="inline-flex items-center gap-1 rounded-lg px-2.5 py-1.5 text-xs font-semibold text-blue-600 dark:text-blue-400 hover:text-blue-700 hover:bg-blue-50 dark:hover:bg-blue-950/50 transition"
                              title="<?= __('general.edit') ?>">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        <span><?= __('general.edit') ?></span>
                      </button>

                      <!-- Delete Button -->
                      <form method="POST" action="<?= url('shifts/' . $s['id'] . '/delete') ?>" class="inline" onsubmit="return confirm('<?= __('general.confirm_delete') ?>');">
                        <?= csrf_field() ?>
                        <button type="submit" 
                                class="inline-flex items-center gap-1 rounded-lg px-2.5 py-1.5 text-xs font-semibold text-rose-600 dark:text-rose-400 hover:text-rose-700 hover:bg-rose-50 dark:hover:bg-rose-950/50 transition"
                                title="<?= __('general.delete') ?>">
                          <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                          </svg>
                          <span><?= __('general.delete') ?></span>
                        </button>
                      </form>
                    </div>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <!-- Create Shift Form -->
    <?php if (Auth::isHR()): ?>
      <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm h-fit space-y-4">
        <h2 class="text-base font-bold text-gray-900 dark:text-white border-b border-gray-100 dark:border-slate-800 pb-3"><?= __('shifts.add_shift') ?></h2>
        <form method="POST" action="<?= url('shifts') ?>" class="space-y-4">
          <?= csrf_field() ?>
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('shifts.shift_name') ?> *</label>
            <input type="text" name="name" required placeholder="<?= __('shifts.name_placeholder') ?>"
                   class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3.5 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 dark:bg-slate-800 dark:text-white">
          </div>
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('shifts.start_time') ?> *</label>
              <input type="time" name="start_time" required value="09:00"
                     class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 dark:bg-slate-800 dark:text-white">
            </div>
            <div>
              <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('shifts.end_time') ?> *</label>
              <input type="time" name="end_time" required value="18:00"
                     class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 dark:bg-slate-800 dark:text-white">
            </div>
          </div>
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('shifts.break_minutes') ?></label>
              <input type="number" name="break_minutes" value="60"
                     class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 dark:bg-slate-800 dark:text-white">
            </div>
            <div>
              <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('shifts.badge_color') ?></label>
              <input type="color" name="color" value="#3B82F6"
                     class="mt-1 h-9 w-full rounded-xl border border-gray-300 dark:border-slate-700 p-1 dark:bg-slate-800 dark:text-white">
            </div>
          </div>
          <button type="submit" class="w-full rounded-xl bg-blue-600 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-500/25 hover:bg-blue-700 transition">
            <?= __('shifts.save_template') ?>
          </button>
        </form>
      </div>
    <?php endif; ?>
  </div>

  <!-- Edit Shift Modal -->
  <div x-show="editModalOpen" 
       x-cloak 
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
    <div @click.away="editModalOpen = false"
         class="relative w-full max-w-lg bg-white dark:bg-slate-900 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-800 overflow-hidden transform transition-all p-6 space-y-5">
      <div class="flex items-center justify-between border-b border-gray-100 dark:border-slate-800 pb-3">
        <h3 class="text-base font-bold text-gray-900 dark:text-white flex items-center gap-2">
          <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-blue-100 dark:bg-blue-900/50 text-blue-600 dark:text-blue-300 font-bold text-sm">🕒</span>
          <span><?= __('shifts.edit_shift') ?></span>
        </h3>
        <button @click="editModalOpen = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-slate-200">
          <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
      </div>

      <form method="POST" :action="'<?= url('shifts') ?>/' + editShift.id" class="space-y-4">
        <?= csrf_field() ?>

        <!-- Shift Name -->
        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('shifts.shift_name') ?> *</label>
          <input type="text" name="name" x-model="editShift.name" required
                 class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
        </div>

        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('shifts.start_time') ?> *</label>
            <input type="time" name="start_time" x-model="editShift.start_time" required
                   class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
          </div>
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('shifts.end_time') ?> *</label>
            <input type="time" name="end_time" x-model="editShift.end_time" required
                   class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
          </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('shifts.break_minutes') ?></label>
            <input type="number" name="break_minutes" x-model="editShift.break_minutes"
                   class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
          </div>
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('shifts.badge_color') ?></label>
            <input type="color" name="color" x-model="editShift.color"
                   class="mt-1 h-9 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 p-1">
          </div>
        </div>

        <!-- Actions -->
        <div class="flex justify-end gap-2.5 pt-4 border-t border-gray-100 dark:border-slate-800">
          <button type="button" @click="editModalOpen = false" class="rounded-xl border border-gray-300 dark:border-slate-700 px-4 py-2 text-xs font-semibold text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-800 transition">
            <?= __('general.cancel') ?>
          </button>
          <button type="submit" class="rounded-xl bg-blue-600 px-5 py-2 text-xs font-semibold text-white shadow-md hover:bg-blue-700 transition">
            <?= __('general.save') ?>
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
