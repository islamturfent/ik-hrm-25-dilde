<?php
/**
 * Security & System Maintenance View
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
      <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400">
        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
        </svg>
      </div>
      <div>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= __('settings.tab_security') ?></h1>
        <p class="text-xs sm:text-sm text-gray-500 dark:text-slate-400 mt-0.5"><?= __('settings.security_settings_desc') ?></p>
      </div>
    </div>

    <!-- Quick action: SQL backup -->
    <?php if (Auth::isAdmin()): ?>
    <a href="<?= url('settings/backup') ?>" class="inline-flex items-center gap-2 rounded-xl bg-slate-100 dark:bg-slate-800 px-4 py-2.5 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 transition">
      <svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
      </svg>
      <span><?= __('settings.download_backup') ?></span>
    </a>
    <?php endif; ?>
  </div>

  <form method="POST" action="<?= url('settings/system') ?>" class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm space-y-6">
    <?= csrf_field() ?>
    <input type="hidden" name="setting_group" value="security">

    <div>
      <h2 class="text-base font-bold text-gray-900 dark:text-white flex items-center gap-2">
        <span>🛡️</span>
        <span><?= __('settings.security_settings') ?></span>
      </h2>
      <p class="text-xs text-gray-500 dark:text-slate-400 mt-0.5"><?= __('settings.security_settings_desc') ?></p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <div>
        <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.session_timeout') ?></label>
        <select name="session_timeout" class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
          <option value="15" <?= ($settings['session_timeout'] ?? '60') === '15' ? 'selected' : '' ?>>15 <?= __('settings.minutes_unit') ?></option>
          <option value="30" <?= ($settings['session_timeout'] ?? '60') === '30' ? 'selected' : '' ?>>30 <?= __('settings.minutes_unit') ?></option>
          <option value="60" <?= ($settings['session_timeout'] ?? '60') === '60' ? 'selected' : '' ?>>60 <?= __('settings.minutes_unit') ?> (1 <?= __('settings.hours_recommended') ?>)</option>
          <option value="120" <?= ($settings['session_timeout'] ?? '60') === '120' ? 'selected' : '' ?>>120 <?= __('settings.minutes_unit') ?> (2 <?= __('settings.hours_unit') ?>)</option>
          <option value="480" <?= ($settings['session_timeout'] ?? '60') === '480' ? 'selected' : '' ?>>480 <?= __('settings.minutes_unit') ?> (8 <?= __('settings.hours_unit') ?>)</option>
        </select>
      </div>

      <div>
        <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.password_min_length') ?></label>
        <select name="password_min_length" class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
          <option value="8" <?= ($settings['password_min_length'] ?? '8') === '8' ? 'selected' : '' ?>><?= __('settings.min_chars_unit', [':num' => '8']) ?></option>
          <option value="10" <?= ($settings['password_min_length'] ?? '8') === '10' ? 'selected' : '' ?>><?= __('settings.min_chars_unit', [':num' => '10']) ?></option>
          <option value="12" <?= ($settings['password_min_length'] ?? '8') === '12' ? 'selected' : '' ?>><?= __('settings.min_chars_unit', [':num' => '12']) ?> (<?= __('settings.high_security') ?>)</option>
        </select>
      </div>
    </div>

    <div class="space-y-3 pt-2">
      <!-- PWA (Progressive Web App) Support Toggle -->
      <label class="flex items-center justify-between p-4 rounded-2xl border border-gray-100 dark:border-slate-800 bg-white dark:bg-slate-900 hover:bg-gray-50/70 dark:hover:bg-slate-800/40 cursor-pointer transition shadow-xs">
        <div class="pr-4">
          <span class="text-sm font-bold text-gray-900 dark:text-white flex items-center gap-2">
            <span class="text-base">📱</span>
            <span><?= __('settings.enable_pwa') ?></span>
          </span>
          <span class="text-xs text-gray-500 dark:text-slate-400 block mt-0.5"><?= __('settings.enable_pwa_desc') ?></span>
        </div>
        <div class="relative inline-flex items-center shrink-0">
          <input type="checkbox" name="enable_pwa" value="1" <?= ($settings['enable_pwa'] ?? '1') === '1' ? 'checked' : '' ?> class="sr-only peer">
          <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
        </div>
      </label>

      <!-- Require uppercase letters and numbers -->
      <label class="flex items-center justify-between p-4 rounded-2xl border border-gray-100 dark:border-slate-800 bg-white dark:bg-slate-900 hover:bg-gray-50/70 dark:hover:bg-slate-800/40 cursor-pointer transition shadow-xs">
        <div class="pr-4">
          <span class="text-sm font-bold text-gray-900 dark:text-white flex items-center gap-2">
            <span class="text-base">🔤</span>
            <span><?= __('settings.password_require_case_num') ?></span>
          </span>
          <span class="text-xs text-gray-500 dark:text-slate-400 block mt-0.5"><?= __('settings.password_require_case_num_desc') ?></span>
        </div>
        <div class="relative inline-flex items-center shrink-0">
          <input type="checkbox" name="password_require_case_num" value="1" <?= !empty($settings['password_require_case_num']) ? 'checked' : '' ?> class="sr-only peer">
          <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
        </div>
      </label>

      <!-- Require special character -->
      <label class="flex items-center justify-between p-4 rounded-2xl border border-gray-100 dark:border-slate-800 bg-white dark:bg-slate-900 hover:bg-gray-50/70 dark:hover:bg-slate-800/40 cursor-pointer transition shadow-xs">
        <div class="pr-4">
          <span class="text-sm font-bold text-gray-900 dark:text-white flex items-center gap-2">
            <span class="text-base">✨</span>
            <span><?= __('settings.require_special_char') ?></span>
          </span>
          <span class="text-xs text-gray-500 dark:text-slate-400 block mt-0.5"><?= __('settings.require_special_char_desc') ?></span>
        </div>
        <div class="relative inline-flex items-center shrink-0">
          <input type="checkbox" name="require_special_char" value="1" <?= !empty($settings['require_special_char']) ? 'checked' : '' ?> class="sr-only peer">
          <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
        </div>
      </label>

      <!-- Login throttle -->
      <label class="flex items-center justify-between p-4 rounded-2xl border border-gray-100 dark:border-slate-800 bg-white dark:bg-slate-900 hover:bg-gray-50/70 dark:hover:bg-slate-800/40 cursor-pointer transition shadow-xs">
        <div class="pr-4">
          <span class="text-sm font-bold text-gray-900 dark:text-white flex items-center gap-2">
            <span class="text-base">⏱️</span>
            <span><?= __('settings.login_throttle') ?></span>
          </span>
          <span class="text-xs text-gray-500 dark:text-slate-400 block mt-0.5"><?= __('settings.login_throttle_desc') ?></span>
        </div>
        <div class="relative inline-flex items-center shrink-0">
          <input type="checkbox" name="login_throttle" value="1" <?= ($settings['login_throttle'] ?? '1') === '1' ? 'checked' : '' ?> class="sr-only peer">
          <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
        </div>
      </label>
    </div>

    <!-- Google OAuth Login Integration -->
    <div class="pt-4 border-t border-gray-100 dark:border-slate-800">
      <div class="flex items-center justify-between mb-4">
        <div>
          <h3 class="text-sm font-bold text-gray-900 dark:text-white flex items-center gap-2">
            <svg class="h-4 w-4" viewBox="0 0 24 24"><path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.66-5.17 3.66-9.17z"/><path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.1-6.72-4.93H1.25v3.15C3.27 21.39 7.35 24 12 24z"/><path fill="#FBBC05" d="M5.28 14.27c-.25-.72-.38-1.49-.38-2.27s.13-1.55.38-2.27V6.58H1.25C.45 8.18 0 10.03 0 12s.45 3.82 1.25 5.42l4.03-3.15z"/><path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.35 0 3.27 2.61 1.25 6.58l4.03 3.15c.95-2.83 3.6-4.98 6.72-4.98z"/></svg>
            <span><?= __('settings.google_oauth_settings') ?></span>
          </h3>
          <p class="text-xs text-gray-500 dark:text-slate-400 mt-0.5"><?= __('settings.google_oauth_desc') ?></p>
        </div>
        <label class="relative inline-flex items-center shrink-0 cursor-pointer">
          <input type="checkbox" name="enable_google_login" value="1" <?= !empty($settings['enable_google_login']) ? 'checked' : '' ?> class="sr-only peer">
          <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
        </label>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.google_client_id') ?></label>
          <input type="text" name="google_client_id" value="<?= e($settings['google_client_id'] ?? '') ?>" placeholder="xxxxxxx.apps.googleusercontent.com"
                 class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
        </div>
        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.google_client_secret') ?></label>
          <input type="password" name="google_client_secret" value="<?= e($settings['google_client_secret'] ?? '') ?>" placeholder="••••••••••••"
                 class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
        </div>
      </div>
    </div>

    <!-- KVKK & Cookie Consent Banner Settings -->
    <div class="pt-4 border-t border-gray-100 dark:border-slate-800">
      <div class="flex items-center justify-between mb-4">
        <div>
          <h3 class="text-sm font-bold text-gray-900 dark:text-white flex items-center gap-2">
            <span>🍪</span>
            <span><?= __('settings.cookie_consent_settings') ?></span>
          </h3>
          <p class="text-xs text-gray-500 dark:text-slate-400 mt-0.5"><?= __('settings.cookie_consent_desc') ?></p>
        </div>
        <label class="relative inline-flex items-center shrink-0 cursor-pointer">
          <input type="checkbox" name="enable_cookie_consent" value="1" <?= ($settings['enable_cookie_consent'] ?? '1') === '1' ? 'checked' : '' ?> class="sr-only peer">
          <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
        </label>
      </div>

      <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-800/40 border border-slate-100 dark:border-slate-800 space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1">
              <?= __('settings.cookie_consent_type') ?>
            </label>
            <select name="cookie_consent_type" 
                    class="w-full rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs text-gray-900 dark:text-white focus:border-blue-500 focus:outline-none">
              <option value="explicit" <?= ($settings['cookie_consent_type'] ?? 'explicit') === 'explicit' ? 'selected' : '' ?>>
                <?= __('settings.cookie_consent_explicit') ?>
              </option>
              <option value="informative" <?= ($settings['cookie_consent_type'] ?? 'explicit') === 'informative' ? 'selected' : '' ?>>
                <?= __('settings.cookie_consent_informative') ?>
              </option>
            </select>
          </div>

          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1">
              <?= __('settings.privacy_policy_url') ?>
            </label>
            <input type="text" name="privacy_policy_url" 
                   value="<?= e($settings['privacy_policy_url'] ?? url('privacy')) ?>"
                   placeholder="<?= url('privacy') ?>"
                   class="w-full rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs text-gray-900 dark:text-white focus:border-blue-500 focus:outline-none">
          </div>
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-2">
            <?= __('settings.cookie_categories_allowed') ?>
          </label>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div class="flex items-center justify-between p-3 rounded-xl bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-700">
              <div class="pr-3">
                <span class="text-xs font-semibold text-gray-800 dark:text-slate-200 block"><?= __('general.cookie_analytics') ?></span>
                <span class="text-[11px] text-gray-500 dark:text-slate-400 block mt-0.5"><?= __('general.cookie_analytics_desc') ?></span>
              </div>
              <label class="relative inline-flex items-center shrink-0 cursor-pointer">
                <input type="checkbox" name="cookie_allow_analytics" value="1" 
                       <?= !empty($settings['cookie_allow_analytics']) ? 'checked' : '' ?> 
                       class="sr-only peer">
                <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
              </label>
            </div>

            <div class="flex items-center justify-between p-3 rounded-xl bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-700">
              <div class="pr-3">
                <span class="text-xs font-semibold text-gray-800 dark:text-slate-200 block"><?= __('general.cookie_marketing') ?></span>
                <span class="text-[11px] text-gray-500 dark:text-slate-400 block mt-0.5"><?= __('general.cookie_marketing_desc') ?></span>
              </div>
              <label class="relative inline-flex items-center shrink-0 cursor-pointer">
                <input type="checkbox" name="cookie_allow_marketing" value="1" 
                       <?= !empty($settings['cookie_allow_marketing']) ? 'checked' : '' ?> 
                       class="sr-only peer">
                <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
              </label>
            </div>
          </div>

          <!-- Optional Custom Banner Text -->
          <div class="mt-3">
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1">
              <?= __('settings.cookie_banner_text') ?>
            </label>
            <textarea name="cookie_banner_text" rows="2" 
                      placeholder="<?= e(__('general.cookie_banner_message')) ?>"
                      class="w-full rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-2.5 text-xs text-gray-900 dark:text-white focus:border-blue-500 focus:outline-none"><?= e($settings['cookie_banner_text'] ?? '') ?></textarea>
            <p class="text-[11px] text-gray-400 dark:text-slate-500 mt-1"><?= __('settings.cookie_banner_text_desc') ?></p>
          </div>
        </div>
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

  <!-- System Info & Maintenance Box -->
  <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm space-y-4">
    <h2 class="text-base font-bold text-gray-900 dark:text-white flex items-center gap-2">
      <span>💻</span>
      <span><?= __('settings.system_info') ?></span>
    </h2>

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs">
      <div class="p-3.5 rounded-xl bg-gray-50 dark:bg-slate-800/60 border border-gray-100 dark:border-slate-800">
        <span class="text-gray-400 dark:text-slate-500 block"><?= __('settings.php_version') ?></span>
        <span class="font-bold text-gray-900 dark:text-white text-sm"><?= PHP_VERSION ?></span>
      </div>

      <div class="p-3.5 rounded-xl bg-gray-50 dark:bg-slate-800/60 border border-gray-100 dark:border-slate-800">
        <span class="text-gray-400 dark:text-slate-500 block"><?= __('settings.database') ?></span>
        <span class="font-bold text-gray-900 dark:text-white text-sm">MySQL / InnoDB</span>
      </div>

      <div class="p-3.5 rounded-xl bg-gray-50 dark:bg-slate-800/60 border border-gray-100 dark:border-slate-800">
        <span class="text-gray-400 dark:text-slate-500 block"><?= __('settings.server_time') ?></span>
        <span class="font-bold text-gray-900 dark:text-white text-sm"><?= date('H:i:s') ?></span>
      </div>

      <div class="p-3.5 rounded-xl bg-gray-50 dark:bg-slate-800/60 border border-gray-100 dark:border-slate-800">
        <span class="text-gray-400 dark:text-slate-500 block"><?= __('settings.max_upload') ?></span>
        <span class="font-bold text-gray-900 dark:text-white text-sm"><?= round(MAX_FILE_SIZE / (1024 * 1024)) ?> MB</span>
      </div>
    </div>

    <div class="pt-3 border-t border-gray-100 dark:border-slate-800 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
      <div>
        <p class="text-xs font-semibold text-gray-900 dark:text-white"><?= __('settings.database_backup') ?></p>
        <p class="text-[11px] text-gray-500 dark:text-slate-400"><?= __('settings.download_backup_help') ?></p>
      </div>
      <a href="<?= url('settings/backup') ?>" class="inline-flex items-center gap-2 rounded-xl bg-slate-900 text-white dark:bg-slate-700 dark:hover:bg-slate-600 px-4 py-2.5 text-xs font-semibold shadow-sm hover:bg-slate-800 transition">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
        </svg>
        <span><?= __('settings.download_backup') ?></span>
      </a>
    </div>
  </div>
</div>
