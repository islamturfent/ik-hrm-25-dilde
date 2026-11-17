<?php
/**
 * Reusable optional avatar upload field.
 * Expected variables:
 *   $avatarField   string  input name (e.g. 'photo' or 'avatar')
 *   $removeField   string  checkbox name for removal (e.g. 'remove_photo')
 *   $avatarCurrent ?string stored filename (null if none)
 *   $avatarName    string  name used for initials fallback
 */
$avatarField   = $avatarField   ?? 'photo';
$removeField   = $removeField   ?? 'remove_photo';
$avatarCurrent = $avatarCurrent ?? null;
$avatarName    = $avatarName    ?? 'User';
$fallbackUrl   = avatar_url(null, $avatarName);
$initialUrl    = avatar_url($avatarCurrent, $avatarName);
?>
<div class="flex flex-col sm:flex-row items-center gap-5 p-4 bg-gray-50/70 dark:bg-slate-800/40 rounded-2xl border border-gray-100"
     x-data="{
       preview: <?= e(json_encode($initialUrl)) ?>,
       fallback: <?= e(json_encode($fallbackUrl)) ?>,
       hasPhoto: <?= $avatarCurrent ? 'true' : 'false' ?>,
       remove: false,
       pick(e) {
         const f = e.target.files[0];
         if (!f) return;
         if (f.size > <?= (int) MAX_FILE_SIZE ?>) { alert(<?= e(json_encode(__('employees.photo_too_large'))) ?>); e.target.value = ''; return; }
         this.preview = URL.createObjectURL(f); this.hasPhoto = true; this.remove = false;
       },
       clear() {
         this.$refs.file.value = ''; this.preview = this.fallback; this.hasPhoto = false; this.remove = true;
       }
     }">
  <img :src="preview" alt="Avatar"
       class="h-24 w-24 shrink-0 rounded-2xl object-cover shadow-md border-2 border-white ring-2 ring-blue-500/20">

  <div class="space-y-2 text-center sm:text-left">
    <label class="block text-sm font-bold text-gray-900 dark:text-white">
      <?= __('employees.profile_photo') ?>
      <span class="ml-1 text-xs font-normal text-gray-400">(<?= __('general.optional') ?>)</span>
    </label>
    <p class="text-xs text-gray-500"><?= __('employees.photo_hint') ?></p>

    <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2 pt-1">
      <label class="inline-flex items-center gap-2 rounded-xl bg-blue-50 px-4 py-2 text-xs font-semibold text-blue-700 hover:bg-blue-100 cursor-pointer transition">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
        <?= __('employees.choose_photo') ?>
        <input type="file" name="<?= e($avatarField) ?>" x-ref="file"
               accept="image/jpeg,image/png,image/webp,image/gif" class="hidden" @change="pick($event)">
      </label>

      <button type="button" x-show="hasPhoto" @click="clear()"
              class="inline-flex items-center gap-1.5 rounded-xl bg-rose-50 px-4 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-100 transition">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
        <?= __('employees.remove_photo') ?>
      </button>
    </div>
    <input type="hidden" name="<?= e($removeField) ?>" :value="remove ? 1 : 0">
  </div>
</div>
