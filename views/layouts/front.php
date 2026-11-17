<!DOCTYPE html>
<html lang="<?= e(Lang::getLocale()) ?>" dir="<?= in_array(Lang::getLocale(), ['ar', 'fa']) ? 'rtl' : 'ltr' ?>" class="scroll-smooth h-full">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? __('front.hero_title')) ?> — <?= e(!empty($company['name']) ? $company['name'] : APP_NAME) ?></title>
  
  <!-- Prevent flash of unstyled content / wrong theme -->
  <style>
    [x-cloak] { display: none !important; }
    .hero-glow {
      background: radial-gradient(circle 600px at 50% 10%, rgba(59, 130, 246, 0.12), transparent 70%);
    }
    .card-glow:hover {
      box-shadow: 0 20px 40px -15px rgba(37, 99, 235, 0.12);
    }
  </style>
  <script>
    if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
      document.documentElement.classList.add('dark');
    } else {
      document.documentElement.classList.remove('dark');
    }
  </script>

  <!-- Local Inter font -->
  <link rel="stylesheet" href="<?= asset('css/inter.css') ?>">
  
  <!-- Local Tailwind CSS -->
  <script src="<?= asset('js/tailwind.min.js') ?>"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          fontFamily: {
            sans: ['Inter', 'sans-serif'],
          },
          colors: {
            brand: {
              50: '#eff6ff',
              100: '#dbeafe',
              500: '#3b82f6',
              600: '#2563eb',
              700: '#1d4ed8',
              800: '#1e40af',
              900: '#1e3a8a',
            }
          }
        }
      }
    }
  </script>

  <!-- Local Alpine.js -->
  <script defer src="<?= asset('js/alpine.min.js') ?>"></script>

  <!-- PWA Meta -->
  <?php require ROOT . '/views/layouts/partials/pwa_head.php'; ?>
  <script>
    (function() {
      var isStandalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;
      if (isStandalone) {
        window.location.replace('<?= url(Auth::check() ? 'dashboard' : 'login?source=pwa') ?>');
      }
    })();
  </script>
</head>
<body class="min-h-full font-sans antialiased bg-slate-50 text-slate-800 dark:bg-slate-950 dark:text-slate-100 selection:bg-blue-600 selection:text-white flex flex-col transition-colors duration-200"
      x-data="{ mobileNav: false, langDropdown: false, darkMode: document.documentElement.classList.contains('dark') }">

  <!-- Header / Navigation -->
  <header class="sticky top-0 z-50 backdrop-blur-xl bg-white/80 dark:bg-slate-950/80 border-b border-slate-200/80 dark:border-slate-800/80 transition-all duration-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-20">
        
        <!-- Brand Logo & Name -->
        <?php 
          $companyLogo = company_logo_url($company['logo'] ?? null);
          $companyName = !empty($company['name']) ? $company['name'] : APP_NAME;
          $companySlogan = !empty($company['slogan']) ? $company['slogan'] : __('front.tagline_badge');
        ?>
        <a href="<?= url('/') ?>" class="flex items-center gap-3.5 group">
          <?php if ($companyLogo): ?>
            <div class="h-11 w-11 rounded-2xl bg-white p-1.5 shadow-md shadow-blue-500/10 border border-slate-200 dark:border-slate-700/60 overflow-hidden flex items-center justify-center group-hover:scale-105 transition-transform duration-200">
              <img src="<?= e($companyLogo) ?>" alt="<?= e($companyName) ?>" class="h-full w-full object-contain">
            </div>
          <?php else: ?>
            <div class="h-11 w-11 rounded-2xl bg-gradient-to-tr from-blue-600 to-indigo-600 flex items-center justify-center font-black text-xl text-white shadow-lg shadow-blue-500/30 group-hover:scale-105 transition-transform duration-200">
              İK
            </div>
          <?php endif; ?>
          <div class="flex flex-col">
            <span class="text-base font-extrabold tracking-tight text-slate-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors"><?= e($companyName) ?></span>
            <span class="text-[11px] text-slate-500 dark:text-slate-400 font-medium tracking-wide"><?= e($companySlogan) ?></span>
          </div>
        </a>

        <!-- Desktop Navigation Links -->
        <nav class="hidden md:flex items-center gap-8 text-sm font-semibold text-slate-600 dark:text-slate-300">
          <a href="#modules" class="hover:text-slate-900 dark:hover:text-white transition-colors"><?= __('front.nav_modules') ?></a>
          <a href="#preview" class="hover:text-slate-900 dark:hover:text-white transition-colors"><?= __('front.preview_badge') ?></a>
          <a href="#benefits" class="hover:text-slate-900 dark:hover:text-white transition-colors"><?= __('front.nav_features') ?></a>
          <a href="#security" class="hover:text-slate-900 dark:hover:text-white transition-colors"><?= __('front.nav_security') ?></a>
        </nav>

        <!-- Right Side: Theme Toggle, Language Switcher & Auth Buttons -->
        <div class="hidden sm:flex items-center gap-3">

          <!-- Light / Dark Mode Toggle Button -->
          <button 
            @click="darkMode = !darkMode; if (darkMode) { document.documentElement.classList.add('dark'); localStorage.setItem('theme', 'dark'); } else { document.documentElement.classList.remove('dark'); localStorage.setItem('theme', 'light'); } window.dispatchEvent(new Event('themechanged'));"
            type="button"
            class="relative rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/90 p-2 text-slate-600 hover:text-slate-900 hover:bg-slate-100 dark:text-slate-300 dark:hover:text-white dark:hover:bg-slate-800 transition cursor-pointer shadow-xs"
            :title="darkMode ? 'Açık Mod' : 'Karanlık Mod'">
            <!-- Sun icon (shown when dark) -->
            <svg x-show="darkMode" class="h-4 w-4 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display: none;">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
            <!-- Moon icon (shown when light) -->
            <svg x-show="!darkMode" class="h-4 w-4 text-slate-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
            </svg>
          </button>

          <!-- Language Selector -->
          <div class="relative" x-data="{ open: false }">
            <button @click="open = !open" @click.outside="open = false" type="button"
                    class="flex items-center gap-2 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/90 px-3 py-2 text-xs font-bold text-slate-700 dark:text-slate-200 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800 transition cursor-pointer shadow-xs">
              <?= language_flag(Lang::getLocale()) ?>
              <span class="font-bold tracking-wider uppercase"><?= language_short_code(Lang::getLocale()) ?></span>
              <svg class="h-3 w-3 text-slate-400 transition-transform duration-150" :class="open ? 'rotate-180' : ''" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
              </svg>
            </button>

            <div x-show="open" 
                 x-transition:enter="transition ease-out duration-100"
                 x-transition:enter-start="transform opacity-0 scale-95"
                 x-transition:enter-end="transform opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-75"
                 x-transition:leave-start="transform opacity-100 scale-100"
                 x-transition:leave-end="transform opacity-0 scale-95"
                 class="absolute right-0 mt-2 w-28 max-h-80 overflow-y-auto rounded-xl border border-slate-200 dark:border-slate-800 bg-white/95 dark:bg-slate-900/95 backdrop-blur-xl py-1 shadow-2xl z-50 text-xs divide-y divide-slate-100 dark:divide-slate-800/60" 
                 style="display: none;">
              <?php foreach (APP_LANGUAGES as $code => $label): ?>
                <a href="<?= url('language/' . $code) ?>"
                   title="<?= e($label) ?>"
                   class="flex items-center gap-2.5 px-3 py-2 text-left text-xs font-bold transition cursor-pointer <?= Lang::getLocale() === $code ? 'text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-950/50 font-black' : 'text-slate-700 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-200 dark:hover:bg-slate-800 dark:hover:text-white' ?>">
                  <?= language_flag($code) ?>
                  <span class="tracking-wider uppercase"><?= language_short_code($code) ?></span>
                </a>
              <?php endforeach; ?>
            </div>
          </div>

          <!-- Auth Actions -->
          <?php if (Auth::check()): ?>
            <a href="<?= url('dashboard') ?>" 
               class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 px-5 py-2.5 text-xs font-bold text-white shadow-lg shadow-blue-500/25 hover:from-blue-500 hover:to-indigo-500 transition-all hover:scale-[1.02]">
              <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
              </svg>
              <?= __('front.btn_dashboard') ?>
            </a>
          <?php else: ?>
            <a href="<?= url('login') ?>" 
               class="rounded-xl px-4 py-2 text-xs font-semibold text-slate-700 hover:text-slate-900 hover:bg-slate-100 border border-slate-200 dark:border-transparent dark:text-slate-300 dark:hover:text-white dark:hover:bg-slate-900 dark:hover:border-slate-800 transition">
              <?= __('front.btn_login') ?>
            </a>
            <a href="<?= url('register') ?>" 
               class="inline-flex items-center gap-1.5 rounded-xl bg-blue-600 px-4 py-2 text-xs font-bold text-white shadow-lg shadow-blue-500/20 hover:bg-blue-500 transition hover:scale-[1.02]">
              <?= __('front.btn_register') ?>
            </a>
          <?php endif; ?>
        </div>

        <!-- Mobile Menu Toggle Button & Mobile Theme Toggle -->
        <div class="flex items-center gap-2 sm:hidden">
          
          <!-- Mobile Theme Toggle -->
          <button 
            @click="darkMode = !darkMode; if (darkMode) { document.documentElement.classList.add('dark'); localStorage.setItem('theme', 'dark'); } else { document.documentElement.classList.remove('dark'); localStorage.setItem('theme', 'light'); } window.dispatchEvent(new Event('themechanged'));"
            type="button"
            class="p-1.5 rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300">
            <svg x-show="darkMode" class="h-4 w-4 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display: none;">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
            <svg x-show="!darkMode" class="h-4 w-4 text-slate-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
            </svg>
          </button>

          <!-- Mobile Language Switcher -->
          <div class="relative" x-data="{ open: false }">
            <button @click="open = !open" @click.outside="open = false" type="button"
                    class="flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-xs font-bold text-slate-700 dark:text-slate-200">
              <?= language_flag(Lang::getLocale()) ?>
              <span class="font-bold uppercase"><?= language_short_code(Lang::getLocale()) ?></span>
            </button>
            <div x-show="open" 
                 class="absolute right-0 mt-2 w-28 max-h-80 overflow-y-auto rounded-xl border border-slate-200 dark:border-slate-800 bg-white/95 dark:bg-slate-900/95 backdrop-blur-xl py-1 shadow-2xl z-50 text-xs divide-y divide-slate-100 dark:divide-slate-800/60" 
                 style="display: none;">
              <?php foreach (APP_LANGUAGES as $code => $label): ?>
                <a href="<?= url('language/' . $code) ?>"
                   title="<?= e($label) ?>"
                   class="flex items-center gap-2.5 px-3 py-2 text-left text-xs font-bold transition <?= Lang::getLocale() === $code ? 'text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-950/50 font-black' : 'text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800 dark:hover:text-white' ?>">
                  <?= language_flag($code) ?>
                  <span class="tracking-wider uppercase"><?= language_short_code($code) ?></span>
                </a>
              <?php endforeach; ?>
            </div>
          </div>

          <button @click="mobileNav = !mobileNav" type="button" 
                  class="p-2 rounded-xl text-slate-500 hover:text-slate-900 hover:bg-slate-100 dark:text-slate-400 dark:hover:text-white dark:hover:bg-slate-900 transition">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path x-show="!mobileNav" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
              <path x-show="mobileNav" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" style="display: none;"/>
            </svg>
          </button>
        </div>

      </div>
    </div>

    <!-- Mobile Drawer -->
    <div x-show="mobileNav" x-cloak class="md:hidden border-b border-slate-200 dark:border-slate-800 bg-white/95 dark:bg-slate-950/95 backdrop-blur-xl px-4 pt-3 pb-6 space-y-3">
      <a href="#modules" @click="mobileNav = false" class="block py-2 text-sm font-semibold text-slate-700 hover:text-blue-600 dark:text-slate-300 dark:hover:text-white"><?= __('front.nav_modules') ?></a>
      <a href="#preview" @click="mobileNav = false" class="block py-2 text-sm font-semibold text-slate-700 hover:text-blue-600 dark:text-slate-300 dark:hover:text-white"><?= __('front.preview_badge') ?></a>
      <a href="#benefits" @click="mobileNav = false" class="block py-2 text-sm font-semibold text-slate-700 hover:text-blue-600 dark:text-slate-300 dark:hover:text-white"><?= __('front.nav_features') ?></a>
      <a href="#security" @click="mobileNav = false" class="block py-2 text-sm font-semibold text-slate-700 hover:text-blue-600 dark:text-slate-300 dark:hover:text-white"><?= __('front.nav_security') ?></a>
      <div class="pt-4 border-t border-slate-200 dark:border-slate-800/80 flex flex-col gap-2">
        <?php if (Auth::check()): ?>
          <a href="<?= url('dashboard') ?>" class="w-full text-center rounded-xl bg-blue-600 py-2.5 text-xs font-bold text-white">
            <?= __('front.btn_dashboard') ?>
          </a>
        <?php else: ?>
          <a href="<?= url('login') ?>" class="w-full text-center rounded-xl bg-slate-100 hover:bg-slate-200 border border-slate-200 dark:bg-slate-900 dark:border-slate-800 py-2.5 text-xs font-semibold text-slate-800 dark:text-slate-200">
            <?= __('front.btn_login') ?>
          </a>
          <a href="<?= url('register') ?>" class="w-full text-center rounded-xl bg-blue-600 py-2.5 text-xs font-bold text-white shadow-lg shadow-blue-500/20">
            <?= __('front.btn_register') ?>
          </a>
        <?php endif; ?>
      </div>
    </div>
  </header>

  <!-- Main Content Body -->
  <main class="flex-grow">
    <?= $content ?>
  </main>

  <!-- Footer -->
  <footer class="bg-slate-100 dark:bg-slate-950 border-t border-slate-200 dark:border-slate-900 pt-16 pb-12 text-slate-600 dark:text-slate-400 text-xs transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-10 mb-12">
        
        <!-- Col 1: Brand & Bio -->
        <div class="md:col-span-2 space-y-4">
          <div class="flex items-center gap-3">
            <?php if ($companyLogo): ?>
              <img src="<?= e($companyLogo) ?>" alt="Logo" class="h-8 max-w-[120px] object-contain">
            <?php else: ?>
              <div class="h-8 w-8 rounded-xl bg-blue-600 flex items-center justify-center font-bold text-white text-sm">
                İK
              </div>
            <?php endif; ?>
            <span class="text-base font-bold text-slate-900 dark:text-white"><?= e($companyName) ?></span>
          </div>
          <p class="text-slate-600 dark:text-slate-400 max-w-sm leading-relaxed">
            <?= __('front.footer_desc') ?>
          </p>
          <div class="flex items-center gap-2 pt-2">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-100 dark:bg-blue-950/60 border border-blue-200 dark:border-blue-800/40 text-blue-700 dark:text-blue-400 text-[11px] font-semibold">
              <span class="h-1.5 w-1.5 rounded-full bg-blue-500 animate-pulse"></span>
              <?= __('front.badge_stat_uptime') ?>
            </span>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 dark:bg-emerald-950/60 border border-emerald-200 dark:border-emerald-800/40 text-emerald-700 dark:text-emerald-400 text-[11px] font-semibold">
              <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
              <?= __('front.badge_stat_security') ?>
            </span>
          </div>
        </div>

        <!-- Col 2: Quick Links -->
        <div class="space-y-3">
          <h4 class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-wider"><?= __('front.footer_quick_links') ?></h4>
          <ul class="space-y-2">
            <li><a href="#modules" class="hover:text-blue-600 dark:hover:text-white transition-colors"><?= __('front.nav_modules') ?></a></li>
            <li><a href="#preview" class="hover:text-blue-600 dark:hover:text-white transition-colors"><?= __('front.preview_badge') ?></a></li>
            <li><a href="#benefits" class="hover:text-blue-600 dark:hover:text-white transition-colors"><?= __('front.nav_features') ?></a></li>
            <li><a href="<?= url('login') ?>" class="hover:text-blue-600 dark:hover:text-white transition-colors"><?= __('front.btn_login') ?></a></li>
          </ul>
        </div>

        <!-- Col 3: Legal & Language -->
        <div class="space-y-3">
          <h4 class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-wider"><?= __('front.footer_legal') ?></h4>
          <ul class="space-y-2">
            <li><a href="<?= url('privacy') ?>" @click.prevent="$dispatch('open-legal-modal', { tab: 'privacy' })" class="hover:text-blue-600 dark:hover:text-white transition-colors cursor-pointer"><?= __('front.footer_privacy') ?></a></li>
            <li><a href="#security" @click.prevent="$dispatch('open-legal-modal', { tab: 'terms' })" class="hover:text-blue-600 dark:hover:text-white transition-colors cursor-pointer"><?= __('front.footer_terms') ?></a></li>
            <li><a href="<?= url('emergency') ?>" class="text-rose-600 dark:text-rose-400 hover:text-rose-700 dark:hover:text-rose-300 transition-colors font-medium"><?= __('general.emergency') ?></a></li>
          </ul>
        </div>

      </div>

      <!-- Bottom Bar -->
      <div class="border-t border-slate-200 dark:border-slate-900 pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-[11px] text-slate-500">
        <p>&copy; <?= date('Y') ?> <?= e($companyName) ?>. <?= __('front.footer_rights') ?></p>
        <p class="flex items-center gap-1">
          <span>Enterprise HR Management System</span>
          <span>&bull;</span>
          <span class="text-slate-600 dark:text-slate-400">v<?= APP_VERSION ?></span>
        </p>
      </div>
    </div>
  </footer>

  <!-- PWA Scripts -->
  <?php require ROOT . '/views/layouts/partials/pwa_body.php'; ?>

  <!-- Cookie Consent & Privacy -->
  <?php require ROOT . '/views/layouts/partials/cookie_consent.php'; ?>
  <?php require ROOT . '/views/layouts/partials/legal_modal.php'; ?>
</body>
</html>
