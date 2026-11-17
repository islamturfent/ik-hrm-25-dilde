<?php
/**
 * Announcements View
 * Developed for HR Management System
 */
$categoryList = $categoryList ?? [];
$categories   = $categories ?? [];
?>

<div class="space-y-6" x-data="{ 
  showModal: false, 
  showCategoryModal: false,
  showEditCategoryModal: false,
  editingCat: { id: 0, name: '', color: 'blue' },
  openEditCat(cat) {
    this.editingCat = { id: cat.id, name: cat.name, color: cat.color || 'blue' };
    this.showEditCategoryModal = true;
  }
}">
  <!-- Header -->
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm">
    <div class="flex items-center gap-4">
      <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-50 dark:bg-indigo-950/60 text-indigo-600 dark:text-indigo-400">
        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
        </svg>
      </div>
      <div>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= __('announcements.title') ?></h1>
        <p class="text-xs sm:text-sm text-gray-500 dark:text-slate-400 mt-0.5">
          <?= __('announcements.subtitle') ?>
        </p>
      </div>
    </div>

    <?php if (Auth::isHR()): ?>
      <div class="flex items-center gap-2.5 flex-wrap">
        <!-- Manage Categories Button -->
        <button @click="showCategoryModal = true" type="button" class="inline-flex items-center gap-2 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-xs font-semibold text-gray-700 dark:text-slate-200 shadow-sm hover:bg-gray-50 dark:hover:bg-slate-700 transition cursor-pointer">
          <svg class="h-4 w-4 text-purple-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
          </svg>
          <span><?= __('announcements.manage_categories') ?></span>
        </button>

        <!-- Publish New Announcement Button -->
        <button @click="showModal = true" type="button" class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-blue-700 transition cursor-pointer">
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
          </svg>
          <span><?= __('announcements.publish_new') ?></span>
        </button>
      </div>
    <?php endif; ?>
  </div>

  <!-- Category Filter Bar -->
  <div class="flex flex-wrap items-center gap-2">
    <a href="<?= url('announcements') ?>" class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition <?= empty($category) ? 'bg-blue-600 text-white shadow-sm' : 'bg-white dark:bg-slate-900 text-gray-600 dark:text-slate-300 border border-gray-200 dark:border-slate-800 hover:bg-gray-50 dark:hover:bg-slate-800' ?>">
      <?= __('general.all') ?>
    </a>
    <?php foreach ($categories as $catKey => $catData): ?>
      <a href="<?= url('announcements?category=' . urlencode($catKey)) ?>" class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition <?= $category === $catKey ? 'bg-blue-600 text-white shadow-sm' : 'bg-white dark:bg-slate-900 text-gray-600 dark:text-slate-300 border border-gray-200 dark:border-slate-800 hover:bg-gray-50 dark:hover:bg-slate-800' ?>">
        <span><?= e($catData['name']) ?></span>
        <?php if (!empty($catData['count'])): ?>
          <span class="ml-1 text-[10px] opacity-75">(<?= (int)$catData['count'] ?>)</span>
        <?php endif; ?>
      </a>
    <?php endforeach; ?>
  </div>

  <!-- Announcements List -->
  <div class="space-y-4">
    <?php if (empty($announcements)): ?>
      <div class="bg-white dark:bg-slate-900 p-12 text-center rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm">
        <span class="text-4xl block mb-2">📢</span>
        <h3 class="text-sm font-bold text-gray-900 dark:text-white"><?= __('announcements.no_announcements') ?></h3>
        <p class="text-xs text-gray-400 mt-1"><?= __('general.no_data') ?></p>
      </div>
    <?php else: ?>
      <?php foreach ($announcements as $ann): 
        $catData = $categories[$ann['category']] ?? [
            'name'  => ucfirst($ann['category']),
            'badge' => AnnouncementController::colorClasses('blue')
        ];
      ?>
        <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border <?= $ann['is_pinned'] ? 'border-blue-300 dark:border-blue-800/80 ring-1 ring-blue-500/10' : 'border-gray-100 dark:border-slate-800' ?> shadow-sm space-y-3 relative transition hover:shadow-md">
          <div class="flex items-start justify-between gap-4">
            <div class="space-y-1">
              <div class="flex items-center gap-2 flex-wrap">
                <?php if ($ann['is_pinned']): ?>
                  <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300">
                    📌 <?= __('announcements.pinned') ?>
                  </span>
                <?php endif; ?>
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold border <?= $catData['badge'] ?>">
                  <?= e($catData['name']) ?>
                </span>
                <span class="text-[11px] text-gray-400 dark:text-slate-500">
                  <?= format_date($ann['published_at']) ?> (<?= time_ago($ann['published_at']) ?>)
                </span>
              </div>
              <h2 class="text-base font-bold text-gray-900 dark:text-white"><?= e($ann['title']) ?></h2>
            </div>

            <?php if (Auth::isHR()): ?>
              <form method="POST" action="<?= url('announcements/' . $ann['id'] . '/delete') ?>" onsubmit="return confirm('<?= __('announcements.delete_confirm') ?>');">
                <?= csrf_field() ?>
                <button type="submit" class="text-gray-400 hover:text-rose-600 transition p-1" title="<?= __('general.delete') ?>">
                  <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                  </svg>
                </button>
              </form>
            <?php endif; ?>
          </div>

          <div class="text-xs sm:text-sm text-gray-700 dark:text-slate-300 leading-relaxed whitespace-pre-line">
            <?= e($ann['content']) ?>
          </div>

          <div class="pt-2 flex items-center gap-2 text-xs text-gray-400 dark:text-slate-500 border-t border-gray-50 dark:border-slate-800/60">
            <span><?= __('announcements.published_by') ?>:</span>
            <span class="font-semibold text-gray-700 dark:text-slate-300">
              <?= e($ann['first_name'] ? ($ann['first_name'] . ' ' . $ann['last_name']) : $ann['author_email']) ?>
            </span>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

  <!-- Publish Announcement Modal (Alpine.js) -->
  <div x-show="showModal"
       class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/80 backdrop-blur-sm flex items-center justify-center p-4"
       style="display: none;"
       x-transition>
    <div @click.outside="showModal = false" class="bg-white dark:bg-slate-900 rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-gray-100 dark:border-slate-800 space-y-4">
      <div class="flex items-center justify-between border-b border-gray-100 dark:border-slate-800 pb-3">
        <h3 class="text-base font-bold text-gray-900 dark:text-white"><?= __('announcements.publish_new') ?></h3>
        <button @click="showModal = false" type="button" class="text-gray-400 hover:text-gray-600 dark:hover:text-slate-200">
          <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </button>
      </div>

      <form method="POST" action="<?= url('announcements') ?>" class="space-y-4">
        <?= csrf_field() ?>

        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('announcements.announcement_title') ?> *</label>
          <input type="text" name="title" required placeholder="<?= __('announcements.announcement_title') ?>"
                 class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none">
        </div>

        <div>
          <div class="flex items-center justify-between">
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('announcements.category') ?> *</label>
            <button type="button" @click="showModal = false; showCategoryModal = true" class="text-[11px] font-semibold text-blue-600 dark:text-blue-400 hover:underline">
              + <?= __('announcements.manage_categories') ?>
            </button>
          </div>
          <select name="category" class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none">
            <?php foreach ($categories as $catKey => $catData): ?>
              <option value="<?= e($catKey) ?>"><?= e($catData['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('announcements.content') ?> *</label>
          <textarea name="content" rows="5" required placeholder="<?= __('announcements.content') ?>"
                    class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none"></textarea>
        </div>

        <div>
          <label class="flex items-center gap-2 cursor-pointer">
            <input type="checkbox" name="is_pinned" value="1" class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
            <span class="text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('announcements.pin_help') ?></span>
          </label>
        </div>

        <div class="flex items-center justify-end gap-3 pt-2 border-t border-gray-100 dark:border-slate-800">
          <button @click="showModal = false" type="button" class="rounded-xl border border-gray-200 dark:border-slate-700 px-4 py-2 text-xs font-semibold text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-800">
            <?= __('general.cancel') ?>
          </button>
          <button type="submit" class="rounded-xl bg-blue-600 px-5 py-2 text-xs font-semibold text-white shadow-sm hover:bg-blue-700 transition">
            <?= __('general.submit') ?>
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Manage Categories Modal (Add, Edit, Delete) -->
  <div x-show="showCategoryModal"
       class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/80 backdrop-blur-sm flex items-center justify-center p-4"
       style="display: none;"
       x-transition>
    <div @click.outside="showCategoryModal = false" class="bg-white dark:bg-slate-900 rounded-2xl max-w-xl w-full p-6 shadow-2xl border border-gray-100 dark:border-slate-800 space-y-6">
      
      <!-- Modal Header -->
      <div class="flex items-center justify-between border-b border-gray-100 dark:border-slate-800 pb-3">
        <div class="flex items-center gap-2.5">
          <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-purple-50 dark:bg-purple-950/60 text-purple-600 dark:text-purple-400">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
            </svg>
          </div>
          <div>
            <h3 class="text-base font-bold text-gray-900 dark:text-white"><?= __('announcements.manage_categories') ?></h3>
            <p class="text-xs text-gray-500 dark:text-slate-400"><?= __('announcements.category_subtitle') ?? 'Add, edit or delete announcement categories' ?></p>
          </div>
        </div>
        <button @click="showCategoryModal = false" type="button" class="text-gray-400 hover:text-gray-600 dark:hover:text-slate-200">
          <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </button>
      </div>

      <!-- Add New Category Form -->
      <form method="POST" action="<?= url('announcements/categories') ?>" class="p-4 rounded-xl bg-gray-50 dark:bg-slate-800/50 border border-gray-200/80 dark:border-slate-700/80 space-y-3">
        <?= csrf_field() ?>
        <h4 class="text-xs font-bold text-gray-900 dark:text-white uppercase tracking-wider flex items-center gap-1.5">
          <svg class="h-3.5 w-3.5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
          <?= __('announcements.add_category') ?>
        </h4>
        
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
          <div class="sm:col-span-2">
            <label class="block text-[11px] font-semibold text-gray-600 dark:text-slate-300 mb-1"><?= __('announcements.category_name') ?> *</label>
            <input type="text" name="name" required placeholder="<?= __('announcements.category_name') ?>"
                   class="w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-1.5 text-xs text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none">
          </div>
          <div>
            <label class="block text-[11px] font-semibold text-gray-600 dark:text-slate-300 mb-1"><?= __('announcements.category_color') ?></label>
            <select name="color" class="w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-2.5 py-1.5 text-xs text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none">
              <option value="blue">Blue</option>
              <option value="purple">Purple</option>
              <option value="amber">Amber / Yellow</option>
              <option value="rose">Rose / Red</option>
              <option value="emerald">Emerald / Green</option>
              <option value="sky">Sky Blue</option>
              <option value="indigo">Indigo</option>
              <option value="slate">Slate / Gray</option>
            </select>
          </div>
        </div>

        <div class="flex justify-end pt-1">
          <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl bg-purple-600 hover:bg-purple-700 px-4 py-2 text-xs font-semibold text-white shadow-sm transition">
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span><?= __('announcements.add_category') ?></span>
          </button>
        </div>
      </form>

      <!-- Existing Categories List Table -->
      <div class="space-y-2">
        <h4 class="text-xs font-bold text-gray-700 dark:text-slate-300 uppercase tracking-wider">
          <?= __('announcements.existing_categories') ?? 'Existing Categories' ?> (<?= count($categoryList) ?>)
        </h4>

        <div class="border border-gray-200 dark:border-slate-800 rounded-xl overflow-hidden divide-y divide-gray-100 dark:divide-slate-800">
          <?php foreach ($categoryList as $catItem): 
            $badgeClass = AnnouncementController::colorClasses($catItem['color'] ?? 'blue');
            $annCount = $categories[$catItem['slug']]['count'] ?? 0;
          ?>
            <div class="flex items-center justify-between p-3 bg-white dark:bg-slate-900 hover:bg-gray-50/80 dark:hover:bg-slate-800/50 transition">
              <div class="flex items-center gap-3">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold border <?= $badgeClass ?>">
                  <?= e($catItem['name']) ?>
                </span>
                <span class="text-xs text-gray-400 dark:text-slate-500 font-mono">
                  <?= e($catItem['slug']) ?>
                </span>
                <span class="text-[11px] text-gray-500 dark:text-slate-400 bg-gray-100 dark:bg-slate-800 px-2 py-0.5 rounded-md font-semibold">
                  <?= $annCount ?> <?= __('announcements.announcements_count') ?? 'Announcements' ?>
                </span>
              </div>

              <!-- Actions: Edit & Delete -->
              <div class="flex items-center gap-2">
                <!-- Edit button -->
                <button type="button" 
                        @click="openEditCat(<?= htmlspecialchars(json_encode($catItem), ENT_QUOTES, 'UTF-8') ?>)"
                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-semibold text-blue-600 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-950/40 transition cursor-pointer">
                  <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                  </svg>
                  <span><?= __('general.edit') ?></span>
                </button>

                <!-- Delete button -->
                <?php if (count($categoryList) > 1): ?>
                  <form method="POST" action="<?= url('announcements/categories/' . $catItem['id'] . '/delete') ?>" onsubmit="return confirm('<?= __('announcements.delete_category_confirm') ?>');" class="inline m-0">
                    <?= csrf_field() ?>
                    <button type="submit" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-semibold text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/40 transition cursor-pointer">
                      <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                      </svg>
                      <span><?= __('general.delete') ?></span>
                    </button>
                  </form>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="flex justify-end pt-3 border-t border-gray-100 dark:border-slate-800">
        <button @click="showCategoryModal = false" type="button" class="rounded-xl border border-gray-200 dark:border-slate-700 px-4 py-2 text-xs font-semibold text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-800">
          <?= __('general.close') ?>
        </button>
      </div>
    </div>
  </div>

  <!-- Edit Category Modal -->
  <div x-show="showEditCategoryModal"
       class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/80 backdrop-blur-sm flex items-center justify-center p-4"
       style="display: none;"
       x-transition>
    <div @click.outside="showEditCategoryModal = false" class="bg-white dark:bg-slate-900 rounded-2xl max-w-md w-full p-6 shadow-2xl border border-gray-100 dark:border-slate-800 space-y-4">
      <div class="flex items-center justify-between border-b border-gray-100 dark:border-slate-800 pb-3">
        <h3 class="text-base font-bold text-gray-900 dark:text-white"><?= __('announcements.edit_category') ?></h3>
        <button @click="showEditCategoryModal = false" type="button" class="text-gray-400 hover:text-gray-600 dark:hover:text-slate-200">
          <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </button>
      </div>

      <form method="POST" :action="'<?= url('announcements/categories') ?>/' + editingCat.id + '/update'" class="space-y-4">
        <?= csrf_field() ?>

        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('announcements.category_name') ?> *</label>
          <input type="text" name="name" x-model="editingCat.name" required
                 class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none">
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('announcements.category_color') ?></label>
          <select name="color" x-model="editingCat.color" class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none">
            <option value="blue">Blue</option>
            <option value="purple">Purple</option>
            <option value="amber">Amber / Yellow</option>
            <option value="rose">Rose / Red</option>
            <option value="emerald">Emerald / Green</option>
            <option value="sky">Sky Blue</option>
            <option value="indigo">Indigo</option>
            <option value="slate">Slate / Gray</option>
          </select>
        </div>

        <div class="flex items-center justify-end gap-3 pt-3 border-t border-gray-100 dark:border-slate-800">
          <button @click="showEditCategoryModal = false" type="button" class="rounded-xl border border-gray-200 dark:border-slate-700 px-4 py-2 text-xs font-semibold text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-800">
            <?= __('general.cancel') ?>
          </button>
          <button type="submit" class="rounded-xl bg-blue-600 px-5 py-2 text-xs font-semibold text-white shadow-sm hover:bg-blue-700 transition">
            <?= __('general.save') ?>
          </button>
        </div>
      </form>
    </div>
  </div>

</div>
