<!DOCTYPE html>
<html lang="<?= Lang::getLocale() ?>" dir="<?= in_array(Lang::getLocale(), ['ar', 'fa']) ? 'rtl' : 'ltr' ?>" class="min-h-full bg-gray-50 dark:bg-slate-950 print:h-auto print:bg-white">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? 'Dashboard') ?> — <?= e(APP_NAME) ?></title>

  <!-- Prevent flash of wrong theme -->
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
            }
          }
        }
      }
    }
  </script>

  <!-- Local Alpine.js -->
  <script defer src="<?= asset('js/alpine.min.js') ?>"></script>

  <!-- Local Chart.js -->
  <script src="<?= asset('js/chart.min.js') ?>"></script>

  <!-- Custom CSS -->
  <link rel="stylesheet" href="<?= asset('css/custom.css') ?>?v=<?= @filemtime(ROOT . '/public/css/custom.css') ?: '1.3' ?>">

  <!-- Inline Root Dark Mode & Table Hover Guard -->
  <style>
    [x-cloak] { display: none !important; }
    html, body {
      max-width: 100vw;
      overflow-x: hidden;
    }
    html.dark, html.dark body, html.dark main, html.dark .min-h-screen, html.dark .lg\:pl-64 {
      background-color: #020617 !important;
    }
    html.dark .card {
      background-color: #0f172a !important;
      border-color: #1e293b !important;
      color: #f1f5f9 !important;
    }
    html.dark tbody tr:hover, html.dark table tbody tr:hover, html.dark tr:hover,
    html.dark tbody tr:hover td, html.dark table tbody tr:hover td, html.dark tr:hover td,
    html.dark tr[class*="hover:bg-"]:hover, html.dark tr[class*="hover:bg-"]:hover td,
    html.dark tr:hover > td, html.dark tbody tr:hover th {
      background-color: #1e293b !important;
      color: inherit !important;
    }
    html.dark div[class*="bg-blue-50"],
    html.dark div[class*="bg-emerald-50"],
    html.dark div[class*="bg-amber-50"],
    html.dark div[class*="bg-sky-50"],
    html.dark div[class*="bg-purple-50"] {
      background-color: #0f172a !important;
    }
  </style>

  <!-- PWA Meta -->
  <?php require ROOT . '/views/layouts/partials/pwa_head.php'; ?>
</head>
<body class="min-h-full font-sans antialiased text-gray-900 bg-gray-50 dark:bg-slate-950 dark:text-slate-100 transition-colors duration-200 print:h-auto print:min-h-0 print:bg-white print:text-slate-900" x-data="{ sidebarOpen: false, darkMode: document.documentElement.classList.contains('dark') }">
  
  <!-- Sidebar -->
  <?php require ROOT . '/views/layouts/partials/sidebar.php'; ?>

  <!-- Main layout container -->
  <div class="lg:pl-64 flex flex-col min-h-screen bg-gray-50 dark:bg-slate-950 print:pl-0 print:min-h-0 print:h-auto print:block">
    <!-- Topbar -->
    <?php require ROOT . '/views/layouts/partials/topbar.php'; ?>

    <!-- Flash message alerts -->
    <div class="px-6 pt-4 print:hidden">
      <?php foreach (get_flash('success') as $success): ?>
        <div class="mb-4 flex items-center justify-between rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 p-4 text-emerald-800 dark:text-emerald-300 shadow-sm" role="alert">
          <div class="flex items-center gap-3">
            <svg class="h-5 w-5 text-emerald-500 shrink-0" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
            <span class="text-sm font-medium"><?= e($success) ?></span>
          </div>
          <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700 dark:hover:text-emerald-300">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
          </button>
        </div>
      <?php endforeach; ?>

      <?php foreach (get_flash('error') as $error): ?>
        <div class="mb-4 flex items-center justify-between rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 p-4 text-rose-800 dark:text-rose-300 shadow-sm" role="alert">
          <div class="flex items-center gap-3">
            <svg class="h-5 w-5 text-rose-500 shrink-0" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
            <span class="text-sm font-medium"><?= e($error) ?></span>
          </div>
          <button type="button" onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700 dark:hover:text-rose-300">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
          </button>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- Main View Content -->
    <main class="flex-1 bg-gray-50 dark:bg-slate-950 p-4 sm:p-6 lg:p-8 print:p-0 print:block print:h-auto print:min-h-0">
      <?= $content ?>
    </main>

    <!-- Footer -->
    <footer class="border-t border-gray-200 dark:border-slate-800 bg-white dark:bg-slate-900 py-4 px-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-gray-500 dark:text-slate-400 print:hidden">
      <div>&copy; <?= date('Y') ?> <?= e(APP_NAME) ?>. <?= __('general.all_rights_reserved') ?></div>
      <div class="flex items-center gap-3">
        <button type="button" @click="$dispatch('open-legal-modal', { tab: 'privacy' })" class="hover:text-blue-600 dark:hover:text-blue-400 transition cursor-pointer"><?= __('front.footer_privacy') ?></button>
        <span>&bull;</span>
        <button type="button" @click="$dispatch('open-legal-modal', { tab: 'terms' })" class="hover:text-blue-600 dark:hover:text-blue-400 transition cursor-pointer"><?= __('front.footer_terms') ?></button>
      </div>
    </footer>
  </div>

  <script src="<?= asset('js/app.js') ?>"></script>

  <!-- PWA Scripts -->
  <?php require ROOT . '/views/layouts/partials/pwa_body.php'; ?>

  <!-- Cookie Consent & Privacy -->
  <?php require ROOT . '/views/layouts/partials/cookie_consent.php'; ?>
  <?php require ROOT . '/views/layouts/partials/legal_modal.php'; ?>
</body>
</html>
