<?php
/**
 * Email & Notification Preferences View
 * Developed by Islam Turfent islamturfent@gmail.com or helybar@yahoo.com
 *
 * @var array $settings
 * @var array $company
 */
?>

<div class="space-y-6">
  <!-- Page Header -->
  <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm">
    <div class="flex items-center gap-4">
      <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400">
        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
        </svg>
      </div>
      <div>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= __('settings.notification_settings') ?></h1>
        <p class="text-xs sm:text-sm text-gray-500 dark:text-slate-400 mt-0.5"><?= __('settings.smtp_settings_desc') ?></p>
      </div>
    </div>
  </div>

  <form method="POST" action="<?= url('settings/system') ?>" class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm space-y-6">
    <?= csrf_field() ?>
    <input type="hidden" name="setting_group" value="notifications">

    <!-- Event Notification Toggles -->
    <div>
      <h2 class="text-base font-bold text-gray-900 dark:text-white flex items-center gap-2">
        <span>🔔</span>
        <span><?= __('settings.email_notifications') ?></span>
      </h2>
      <p class="text-xs text-gray-500 dark:text-slate-400 mt-0.5"><?= __('settings.notifications_settings_desc') ?></p>
    </div>

    <div class="mt-4 space-y-3">
      <!-- Notify manager on leave request -->
      <label class="flex items-center justify-between p-4 rounded-2xl border border-gray-100 dark:border-slate-800 bg-white dark:bg-slate-900 hover:bg-gray-50/70 dark:hover:bg-slate-800/40 cursor-pointer transition shadow-xs">
        <div class="pr-4">
          <span class="text-sm font-bold text-gray-900 dark:text-white block"><?= __('settings.notify_leave_req') ?></span>
          <span class="text-xs text-gray-500 dark:text-slate-400 block mt-0.5"><?= __('settings.notify_leave_req_desc') ?></span>
        </div>
        <div class="relative inline-flex items-center shrink-0">
          <input type="checkbox" name="notify_leave_req" value="1" <?= !empty($settings['notify_leave_req']) ? 'checked' : '' ?> class="sr-only peer">
          <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
        </div>
      </label>

      <!-- Notify employee on leave approval/rejection -->
      <label class="flex items-center justify-between p-4 rounded-2xl border border-gray-100 dark:border-slate-800 bg-white dark:bg-slate-900 hover:bg-gray-50/70 dark:hover:bg-slate-800/40 cursor-pointer transition shadow-xs">
        <div class="pr-4">
          <span class="text-sm font-bold text-gray-900 dark:text-white block"><?= __('settings.notify_leave_res') ?></span>
          <span class="text-xs text-gray-500 dark:text-slate-400 block mt-0.5"><?= __('settings.notify_leave_res_desc') ?></span>
        </div>
        <div class="relative inline-flex items-center shrink-0">
          <input type="checkbox" name="notify_leave_res" value="1" <?= !empty($settings['notify_leave_res']) ? 'checked' : '' ?> class="sr-only peer">
          <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
        </div>
      </label>

      <!-- Notify HR team on late arrivals / unexcused absences -->
      <label class="flex items-center justify-between p-4 rounded-2xl border border-gray-100 dark:border-slate-800 bg-white dark:bg-slate-900 hover:bg-gray-50/70 dark:hover:bg-slate-800/40 cursor-pointer transition shadow-xs">
        <div class="pr-4">
          <span class="text-sm font-bold text-gray-900 dark:text-white block"><?= __('settings.notify_attendance') ?></span>
          <span class="text-xs text-gray-500 dark:text-slate-400 block mt-0.5"><?= __('settings.notify_attendance_desc') ?></span>
        </div>
        <div class="relative inline-flex items-center shrink-0">
          <input type="checkbox" name="notify_attendance" value="1" <?= !empty($settings['notify_attendance']) ? 'checked' : '' ?> class="sr-only peer">
          <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
        </div>
      </label>

      <!-- Send birthday and work anniversary reminders -->
      <label class="flex items-center justify-between p-4 rounded-2xl border border-gray-100 dark:border-slate-800 bg-white dark:bg-slate-900 hover:bg-gray-50/70 dark:hover:bg-slate-800/40 cursor-pointer transition shadow-xs">
        <div class="pr-4">
          <span class="text-sm font-bold text-gray-900 dark:text-white block"><?= __('settings.notify_birthday') ?></span>
          <span class="text-xs text-gray-500 dark:text-slate-400 block mt-0.5"><?= __('settings.notify_birthday_desc') ?></span>
        </div>
        <div class="relative inline-flex items-center shrink-0">
          <input type="checkbox" name="notify_birthday" value="1" <?= !empty($settings['notify_birthday']) ? 'checked' : '' ?> class="sr-only peer">
          <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
        </div>
      </label>

      <!-- Notify HR when a new candidate applies -->
      <label class="flex items-center justify-between p-4 rounded-2xl border border-gray-100 dark:border-slate-800 bg-white dark:bg-slate-900 hover:bg-gray-50/70 dark:hover:bg-slate-800/40 cursor-pointer transition shadow-xs">
        <div class="pr-4">
          <span class="text-sm font-bold text-gray-900 dark:text-white block"><?= __('settings.notify_recruitment') ?></span>
          <span class="text-xs text-gray-500 dark:text-slate-400 block mt-0.5"><?= __('settings.notify_recruitment_desc') ?></span>
        </div>
        <div class="relative inline-flex items-center shrink-0">
          <input type="checkbox" name="notify_recruitment" value="1" <?= !empty($settings['notify_recruitment']) ? 'checked' : '' ?> class="sr-only peer">
          <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
        </div>
      </label>
    </div>

    <!-- SMTP Server Configuration -->
    <div class="pt-4 border-t border-gray-100 dark:border-slate-800">
      <h2 class="text-base font-bold text-gray-900 dark:text-white flex items-center gap-2">
        <span>📨</span>
        <span><?= __('settings.smtp_settings') ?></span>
      </h2>
      <p class="text-xs text-gray-500 dark:text-slate-400 mt-0.5"><?= __('settings.smtp_settings_desc') ?></p>

      <div class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="sm:col-span-2">
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.smtp_host') ?></label>
          <input type="text" name="smtp_host" value="<?= e($settings['smtp_host'] ?? '') ?>" placeholder="<?= __('settings.smtp_host_placeholder') ?>"
                 class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.smtp_port') ?></label>
          <input type="number" name="smtp_port" value="<?= e($settings['smtp_port'] ?? '587') ?>" placeholder="587, 465, 25"
                 class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.smtp_encryption') ?></label>
          <select name="smtp_encryption" class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
            <option value="tls" <?= ($settings['smtp_encryption'] ?? 'tls') === 'tls' ? 'selected' : '' ?>><?= __('settings.tls_recommended') ?></option>
            <option value="ssl" <?= ($settings['smtp_encryption'] ?? '') === 'ssl' ? 'selected' : '' ?>>SSL</option>
            <option value="none" <?= ($settings['smtp_encryption'] ?? '') === 'none' ? 'selected' : '' ?>><?= __('settings.plain_text') ?></option>
          </select>
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.smtp_user') ?></label>
          <input type="text" name="smtp_user" value="<?= e($settings['smtp_user'] ?? '') ?>" placeholder="noreply@yourcompany.com"
                 class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.smtp_pass') ?></label>
          <input type="password" name="smtp_pass" value="<?= e($settings['smtp_pass'] ?? '') ?>" placeholder="••••••••••••"
                 class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.smtp_from_name') ?></label>
          <input type="text" name="smtp_from_name" value="<?= e($settings['smtp_from_name'] ?? ($company['name'] ?? APP_NAME)) ?>" placeholder="<?= __('settings.smtp_from_name_placeholder') ?>"
                 class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
        </div>

        <div class="sm:col-span-2">
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.smtp_from_email') ?></label>
          <input type="email" name="smtp_from_email" value="<?= e($settings['smtp_from_email'] ?? ($company['email'] ?? '')) ?>" placeholder="ik@yourcompany.com"
                 class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
        </div>
      </div>

      <!-- SMTP Test Connection Box -->
      <div class="mt-4 p-4 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700/80"
           x-data="{
               testing: false,
               testEmail: '<?= e(Auth::user()['email'] ?? '') ?>',
               result: null,
               testSmtp() {
                   if (!this.testEmail) {
                       alert('<?= __('settings.enter_test_email') ?: 'Lütfen bir test e-posta adresi girin.' ?>');
                       return;
                   }
                   this.testing = true;
                   this.result = null;

                   const formData = new FormData();
                   formData.append('csrf_token', '<?= csrf_token() ?>');
                   formData.append('test_email', this.testEmail);
                   formData.append('smtp_host', document.querySelector('input[name=smtp_host]') ? document.querySelector('input[name=smtp_host]').value : '');
                   formData.append('smtp_port', document.querySelector('input[name=smtp_port]') ? document.querySelector('input[name=smtp_port]').value : '');
                   formData.append('smtp_encryption', document.querySelector('select[name=smtp_encryption]') ? document.querySelector('select[name=smtp_encryption]').value : '');
                   formData.append('smtp_user', document.querySelector('input[name=smtp_user]') ? document.querySelector('input[name=smtp_user]').value : '');
                   formData.append('smtp_pass', document.querySelector('input[name=smtp_pass]') ? document.querySelector('input[name=smtp_pass]').value : '');
                   formData.append('smtp_from_name', document.querySelector('input[name=smtp_from_name]') ? document.querySelector('input[name=smtp_from_name]').value : '');
                   formData.append('smtp_from_email', document.querySelector('input[name=smtp_from_email]') ? document.querySelector('input[name=smtp_from_email]').value : '');

                   fetch('<?= url('settings/smtp/test') ?>', {
                       method: 'POST',
                       body: formData
                   })
                   .then(res => res.json())
                   .then(data => {
                       this.testing = false;
                       this.result = data;
                   })
                   .catch(err => {
                       this.testing = false;
                       this.result = { success: false, message: 'Bağlantı hatası: ' + err.message };
                   });
               }
           }">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
          <div>
            <h3 class="text-xs font-bold text-gray-900 dark:text-white flex items-center gap-1.5">
              <span>⚡</span>
              <span><?= __('settings.smtp_test_connection') ?: 'SMTP Bağlantı ve Gönderim Testi' ?></span>
            </h3>
            <p class="text-[11px] text-gray-500 dark:text-slate-400 mt-0.5">
              <?= __('settings.smtp_test_desc') ?: 'Mevcut ayarları test etmek için alıcı e-posta adresini girip test mesajı gönderin.' ?>
            </p>
          </div>
          <div class="flex items-center gap-2">
            <input type="email" x-model="testEmail" placeholder="ornek@alanadi.com"
                   class="rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-1.5 text-xs text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 w-48 sm:w-56">
            <button type="button" @click="testSmtp()" :disabled="testing"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-slate-800 dark:bg-slate-700 hover:bg-slate-900 dark:hover:bg-slate-600 px-3.5 py-1.5 text-xs font-semibold text-white shadow-sm transition disabled:opacity-50">
              <svg x-show="testing" class="animate-spin h-3.5 w-3.5 text-white" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
              <svg x-show="!testing" class="h-3.5 w-3.5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
              </svg>
              <span x-text="testing ? 'Test Ediliyor...' : '<?= __('settings.smtp_test_btn') ?: 'Bağlantıyı Test Et' ?>'"></span>
            </button>
          </div>
        </div>

        <!-- Test Result Alert -->
        <template x-if="result !== null">
          <div class="mt-3 p-3 rounded-xl text-xs"
               :class="result.success ? 'bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-300' : 'bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 text-rose-800 dark:text-rose-300'">
            <div class="flex items-start gap-2">
              <span x-text="result.success ? '✅' : '❌'"></span>
              <div class="flex-1">
                <p class="font-bold" x-text="result.success ? '<?= __('settings.smtp_test_success') ?: 'E-posta Başarıyla Gönderildi!' ?>' : '<?= __('settings.smtp_test_failed') ?: 'Gönderim Başarısız!' ?>'"></p>
                <p class="mt-0.5" x-text="result.message"></p>
                <template x-if="result.logs && result.logs.length > 0">
                  <details class="mt-2 text-[11px] font-mono bg-black/10 dark:bg-black/30 p-2 rounded-lg">
                    <summary class="cursor-pointer font-sans font-semibold">İletişim Günlüğü (SMTP Handshake Logs)</summary>
                    <div class="mt-1 space-y-0.5 overflow-x-auto max-h-36">
                      <template x-for="log in result.logs" :key="log">
                        <div x-text="log"></div>
                      </template>
                    </div>
                  </details>
                </template>
              </div>
            </div>
          </div>
        </template>
      </div>
    </div>

    <div class="flex justify-end pt-3">
      <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-6 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-500/25 hover:bg-blue-700 transition">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
        </svg>
        <span><?= __('general.save') ?></span>
      </button>
    </div>
  </form>
</div>
