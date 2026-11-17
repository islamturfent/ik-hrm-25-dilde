<?php if (company_setting('enable_pwa', '1') === '1'): ?>
  <!-- PWA Service Worker & Install Banner -->
  <div id="pwa-install-container" class="hidden fixed bottom-5 right-5 z-50 max-w-sm w-full bg-slate-900/95 backdrop-blur-md border border-blue-500/30 p-4 rounded-2xl shadow-2xl text-white transition-all transform duration-300 print:hidden">
    <div class="flex items-start gap-3">
      <?php if ($pwaBannerLogo = company_logo_url(Auth::company()['logo'] ?? null)): ?>
        <div class="h-10 w-10 rounded-xl bg-white p-1 flex items-center justify-center shrink-0 border border-blue-500/30 overflow-hidden shadow-sm">
          <img src="<?= e($pwaBannerLogo) ?>" alt="Logo" class="h-full w-full object-contain">
        </div>
      <?php else: ?>
        <div class="h-10 w-10 rounded-xl bg-blue-600/20 text-blue-400 flex items-center justify-center shrink-0 border border-blue-500/30">
          <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
          </svg>
        </div>
      <?php endif; ?>
      <div class="flex-1">
        <h4 class="text-xs font-bold text-white"><?= e(APP_NAME) ?> <?= __('general.pwa_install_title') ?></h4>
        <p class="text-[11px] text-slate-300 mt-0.5 leading-snug"><?= __('general.pwa_install_desc') ?></p>
        <div class="mt-3 flex items-center gap-2">
          <button type="button" onclick="triggerPwaInstall()"
                  class="rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-bold text-white shadow-sm hover:bg-blue-500 transition">
            📱 <?= __('general.pwa_install_btn') ?>
          </button>
          <button type="button" onclick="dismissPwaBanner()"
                  class="rounded-lg bg-slate-800 border border-slate-700 px-2.5 py-1.5 text-xs text-slate-300 hover:text-white transition">
            <?= __('general.pwa_later') ?>
          </button>
        </div>
      </div>
      <button type="button" onclick="dismissPwaBanner()" class="text-slate-400 hover:text-white text-xs">
        &times;
      </button>
    </div>
  </div>

  <script>
    if ('serviceWorker' in navigator) {
      window.addEventListener('load', () => {
        navigator.serviceWorker.register('<?= url('sw.js') ?>', { scope: '<?= url('') ?>/' })
          .then((reg) => {
            console.log('[PWA] Service Worker registered with scope:', reg.scope);
          })
          .catch((err) => {
            console.warn('[PWA] Service Worker registration failed:', err);
          });
      });
    }

    let pwaDeferredPrompt = null;
    window.addEventListener('beforeinstallprompt', (e) => {
      e.preventDefault();
      pwaDeferredPrompt = e;
      if (!sessionStorage.getItem('pwa_banner_dismissed')) {
        const container = document.getElementById('pwa-install-container');
        if (container) container.classList.remove('hidden');
      }
    });

    function triggerPwaInstall() {
      if (pwaDeferredPrompt) {
        pwaDeferredPrompt.prompt();
        pwaDeferredPrompt.userChoice.then((choice) => {
          if (choice.outcome === 'accepted') {
            console.log('[PWA] User accepted installation');
          }
          pwaDeferredPrompt = null;
          dismissPwaBanner();
        });
      }
    }

    function dismissPwaBanner() {
      const container = document.getElementById('pwa-install-container');
      if (container) container.classList.add('hidden');
      sessionStorage.setItem('pwa_banner_dismissed', '1');
    }
  </script>
<?php else: ?>
  <!-- PWA Disabled by Super Admin: unregister any registered service workers -->
  <script>
    if ('serviceWorker' in navigator) {
      navigator.serviceWorker.getRegistrations().then((registrations) => {
        for (let registration of registrations) {
          registration.unregister();
        }
      });
    }
  </script>
<?php endif; ?>
