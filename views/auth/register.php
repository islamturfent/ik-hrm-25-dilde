<div x-data="{ showGoogleModal: <?= (!empty($_GET['google']) ? 'true' : 'false') ?>, gmailEmail: '', gmailName: '' }">
  <!-- Google Sign In Button at top of registration -->
  <?php
    $hasGoogleOAuth = !empty(company_setting('google_client_id')) || !empty(getenv('GOOGLE_CLIENT_ID'));
  ?>

  <div class="mb-2.5">
    <?php if ($hasGoogleOAuth): ?>
      <a href="<?= url('auth/google') ?>"
         class="flex w-full items-center justify-center gap-2.5 rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-1.5 sm:py-2 text-xs sm:text-sm font-semibold text-gray-700 dark:text-slate-300 shadow-sm hover:bg-gray-50 dark:hover:bg-slate-800/50 hover:border-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-1 transition">
        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24">
          <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.66-5.17 3.66-9.17z"/>
          <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.1-6.72-4.93H1.25v3.15C3.27 21.39 7.35 24 12 24z"/>
          <path fill="#FBBC05" d="M5.28 14.27c-.25-.72-.38-1.49-.38-2.27s.13-1.55.38-2.27V6.58H1.25C.45 8.18 0 10.03 0 12s.45 3.82 1.25 5.42l4.03-3.15z"/>
          <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.35 0 3.27 2.61 1.25 6.58l4.03 3.15c.95-2.83 3.6-4.98 6.72-4.98z"/>
        </svg>
        <span><?= __('auth.continue_with_google') ?></span>
      </a>
    <?php else: ?>
      <button type="button" @click="showGoogleModal = true"
              class="flex w-full items-center justify-center gap-2.5 rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-1.5 sm:py-2 text-xs sm:text-sm font-semibold text-gray-700 dark:text-slate-300 shadow-sm hover:bg-gray-50 dark:hover:bg-slate-800/50 hover:border-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-1 transition">
        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24">
          <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.66-5.17 3.66-9.17z"/>
          <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.1-6.72-4.93H1.25v3.15C3.27 21.39 7.35 24 12 24z"/>
          <path fill="#FBBC05" d="M5.28 14.27c-.25-.72-.38-1.49-.38-2.27s.13-1.55.38-2.27V6.58H1.25C.45 8.18 0 10.03 0 12s.45 3.82 1.25 5.42l4.03-3.15z"/>
          <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.35 0 3.27 2.61 1.25 6.58l4.03 3.15c.95-2.83 3.6-4.98 6.72-4.98z"/>
        </svg>
        <span><?= __('auth.continue_with_google') ?></span>
      </button>
    <?php endif; ?>

    <div class="relative my-2 sm:my-2.5">
      <div class="absolute inset-0 flex items-center">
        <div class="w-full border-t border-gray-200 dark:border-slate-700"></div>
      </div>
      <div class="relative flex justify-center text-[11px] uppercase">
        <span class="bg-white dark:bg-slate-900 px-2 text-gray-400 dark:text-slate-500 font-medium"><?= __('auth.or_continue_with') ?></span>
      </div>
    </div>
  </div>

  <form method="POST" action="<?= url('register') ?>" class="space-y-2.5 sm:space-y-3">
    <?= csrf_field() ?>

    <div>
      <label for="company_name" class="block text-[11px] sm:text-xs font-semibold text-gray-700 dark:text-slate-300 uppercase tracking-wider"><?= __('auth.company_name') ?></label>
      <div class="mt-0.5 sm:mt-1">
        <input id="company_name" name="company_name" type="text" required
               value="<?= e(Validator::old('company_name')) ?>"
               placeholder="<?= __('auth.company_name_placeholder') ?>"
               class="block w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3 py-1.5 sm:py-2 text-xs sm:text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 transition shadow-sm dark:bg-slate-800 dark:text-white">
        <?php if ($err = Validator::getFlashedErrors()['company_name'][0] ?? null): ?>
          <p class="mt-0.5 text-xs text-rose-600"><?= e($err) ?></p>
        <?php endif; ?>
      </div>
    </div>

    <div class="grid grid-cols-2 gap-2.5">
      <div>
        <label for="first_name" class="block text-[11px] sm:text-xs font-semibold text-gray-700 dark:text-slate-300 uppercase tracking-wider"><?= __('auth.first_name') ?></label>
        <div class="mt-0.5 sm:mt-1">
          <input id="first_name" name="first_name" type="text" required
                 value="<?= e(Validator::old('first_name')) ?>"
                 class="block w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3 py-1.5 sm:py-2 text-xs sm:text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 transition shadow-sm dark:bg-slate-800 dark:text-white">
        </div>
      </div>
      <div>
        <label for="last_name" class="block text-[11px] sm:text-xs font-semibold text-gray-700 dark:text-slate-300 uppercase tracking-wider"><?= __('auth.last_name') ?></label>
        <div class="mt-0.5 sm:mt-1">
          <input id="last_name" name="last_name" type="text" required
                 value="<?= e(Validator::old('last_name')) ?>"
                 class="block w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3 py-1.5 sm:py-2 text-xs sm:text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 transition shadow-sm dark:bg-slate-800 dark:text-white">
        </div>
      </div>
    </div>

    <div>
      <label for="email" class="block text-[11px] sm:text-xs font-semibold text-gray-700 dark:text-slate-300 uppercase tracking-wider"><?= __('auth.email') ?></label>
      <div class="mt-0.5 sm:mt-1">
        <input id="email" name="email" type="email" required
               value="<?= e(Validator::old('email')) ?>"
               placeholder="admin@yourcompany.com"
               class="block w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3 py-1.5 sm:py-2 text-xs sm:text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 transition shadow-sm dark:bg-slate-800 dark:text-white">
        <?php if ($err = Validator::getFlashedErrors()['email'][0] ?? null): ?>
          <p class="mt-0.5 text-xs text-rose-600"><?= e($err) ?></p>
        <?php endif; ?>
      </div>
    </div>

    <div class="grid grid-cols-2 gap-2.5">
      <div>
        <label for="password" class="block text-[11px] sm:text-xs font-semibold text-gray-700 dark:text-slate-300 uppercase tracking-wider"><?= __('auth.password') ?></label>
        <div class="mt-0.5 sm:mt-1">
          <input id="password" name="password" type="password" required minlength="6"
                 class="block w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3 py-1.5 sm:py-2 text-xs sm:text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 transition shadow-sm dark:bg-slate-800 dark:text-white">
        </div>
      </div>
      <div>
        <label for="password_confirmation" class="block text-[11px] sm:text-xs font-semibold text-gray-700 dark:text-slate-300 uppercase tracking-wider"><?= __('auth.password_confirmation') ?></label>
        <div class="mt-0.5 sm:mt-1">
          <input id="password_confirmation" name="password_confirmation" type="password" required minlength="6"
                 class="block w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3 py-1.5 sm:py-2 text-xs sm:text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 transition shadow-sm dark:bg-slate-800 dark:text-white">
        </div>
      </div>
    </div>

    <div class="pt-1.5">
      <button type="submit"
              class="flex w-full justify-center rounded-xl bg-blue-600 px-4 py-2 sm:py-2.5 text-xs sm:text-sm font-semibold text-white shadow-lg shadow-blue-500/25 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition">
        <?= __('auth.register') ?>
      </button>
    </div>
  </form>

  <div class="mt-2.5 border-t border-gray-100 dark:border-slate-800 pt-2 text-center">
    <p class="text-xs text-gray-500 dark:text-slate-400">
      <?= __('auth.already_have_account') ?>
      <a href="<?= url('login') ?>" class="font-semibold text-blue-600 dark:text-blue-400 hover:underline ml-1">
        <?= __('auth.login') ?>
      </a>
    </p>
  </div>

  <!-- Google / Gmail Modal for Instant Sign In & Auto-Registration -->
  <div x-show="showGoogleModal" x-cloak
       class="fixed inset-0 z-50 overflow-y-auto"
       style="display: none;"
       aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-center justify-center min-h-screen px-4 text-center sm:block sm:p-0">
      <div x-show="showGoogleModal"
           x-cloak
           style="display: none;"
           x-transition.opacity
           @click="showGoogleModal = false"
           class="fixed inset-0 bg-slate-900/75 backdrop-blur-sm transition-opacity"></div>

      <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

      <div x-show="showGoogleModal"
           x-cloak
           style="display: none;"
           x-transition
           class="inline-block align-bottom bg-white dark:bg-slate-900 rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md sm:w-full border border-slate-200 p-6 z-10">
        
        <div class="flex items-center justify-between pb-3 border-b border-gray-100 dark:border-slate-800">
          <div class="flex items-center gap-2.5">
            <svg class="h-6 w-6" viewBox="0 0 24 24">
              <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.66-5.17 3.66-9.17z"/>
              <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.1-6.72-4.93H1.25v3.15C3.27 21.39 7.35 24 12 24z"/>
              <path fill="#FBBC05" d="M5.28 14.27c-.25-.72-.38-1.49-.38-2.27s.13-1.55.38-2.27V6.58H1.25C.45 8.18 0 10.03 0 12s.45 3.82 1.25 5.42l4.03-3.15z"/>
              <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.35 0 3.27 2.61 1.25 6.58l4.03 3.15c.95-2.83 3.6-4.98 6.72-4.98z"/>
            </svg>
            <h3 class="text-base font-bold text-gray-900 dark:text-white">
              <?= __('auth.google_instant_signin') ?>
            </h3>
          </div>
          <button type="button" @click="showGoogleModal = false" class="text-gray-400 hover:text-gray-600 transition">
            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
              <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
            </svg>
          </button>
        </div>

        <p class="mt-3 text-xs text-gray-600 leading-relaxed">
          <?= __('auth.google_auto_register_note') ?>
        </p>

        <!-- Form for Instant Gmail Sign In -->
        <form method="POST" action="<?= url('auth/google/instant') ?>" class="mt-4 space-y-3.5">
          <?= csrf_field() ?>

          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 uppercase tracking-wider">
              <?= __('auth.enter_gmail_address') ?> <span class="text-rose-500">*</span>
            </label>
            <div class="mt-1 relative">
              <input type="email" name="email" required x-model="gmailEmail"
                     placeholder="ad.soyad@gmail.com"
                     class="block w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3.5 py-2.5 text-sm placeholder-gray-400 focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 transition shadow-sm dark:bg-slate-800 dark:text-white">
            </div>
          </div>

          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 uppercase tracking-wider">
              <?= __('auth.google_full_name_optional') ?>
            </label>
            <div class="mt-1">
              <input type="text" name="full_name" x-model="gmailName"
                     placeholder="John Doe"
                     class="block w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3.5 py-2 text-sm placeholder-gray-400 focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 transition shadow-sm dark:bg-slate-800 dark:text-white">
            </div>
          </div>

          <!-- Quick Presets -->
          <div class="pt-1">
            <span class="block text-[11px] font-medium text-gray-400 uppercase tracking-wider mb-1.5"><?= __('auth.google_quick_accounts') ?></span>
            <div class="flex flex-wrap gap-1.5">
              <button type="button" @click="gmailEmail = 'john.doe@gmail.com'; gmailName = 'John Doe'"
                      class="text-xs px-2.5 py-1 bg-slate-100 hover:bg-blue-50 hover:text-blue-600 text-slate-700 rounded-lg transition font-mono border border-slate-200">
                john.doe@gmail.com
              </button>
              <button type="button" @click="gmailEmail = 'ayse.kaya@gmail.com'; gmailName = 'Ayşe Kaya'"
                      class="text-xs px-2.5 py-1 bg-slate-100 hover:bg-blue-50 hover:text-blue-600 text-slate-700 rounded-lg transition font-mono border border-slate-200">
                ayse.kaya@gmail.com
              </button>
            </div>
          </div>

          <div class="pt-3 flex gap-2">
            <button type="button" @click="showGoogleModal = false"
                    class="w-1/3 rounded-xl border border-gray-300 dark:border-slate-700 px-4 py-2.5 text-xs font-semibold text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-800/50 dark:bg-slate-800/60 transition">
              <?= __('auth.cancel_modal') ?>
            </button>
            <button type="submit"
                    class="w-2/3 flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-xs font-bold text-white shadow-lg shadow-blue-500/25 hover:bg-blue-700 transition">
              <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24">
                <path fill="#ffffff" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.66-5.17 3.66-9.17z"/>
                <path fill="#ffffff" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.1-6.72-4.93H1.25v3.15C3.27 21.39 7.35 24 12 24z"/>
                <path fill="#ffffff" d="M5.28 14.27c-.25-.72-.38-1.49-.38-2.27s.13-1.55.38-2.27V6.58H1.25C.45 8.18 0 10.03 0 12s.45 3.82 1.25 5.42l4.03-3.15z"/>
                <path fill="#ffffff" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.35 0 3.27 2.61 1.25 6.58l4.03 3.15c.95-2.83 3.6-4.98 6.72-4.98z"/>
              </svg>
              <span><?= __('auth.sign_in_with_google') ?></span>
            </button>
          </div>
        </form>

      </div>
    </div>
  </div>
</div>
