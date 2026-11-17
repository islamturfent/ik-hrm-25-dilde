<?php
/**
 * Auth Layout (Login, Register, Forgot Password)
 * Developed by Islam Turfent islamturfent@gmail.com or helybar@yahoo.com
 */
?>
<!DOCTYPE html>
<html lang="<?= Lang::getLocale() ?>" class="h-full">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? 'Auth') ?> — <?= e(APP_NAME) ?></title>

  <!-- Prevent flash of unstyled content / wrong theme -->
  <style>
    [x-cloak] { display: none !important; }
  </style>
  <script>
    if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
      document.documentElement.classList.add('dark');
    } else {
      document.documentElement.classList.remove('dark');
    }
  </script>
  
  <!-- Local Alpine.js -->
  <script defer src="<?= asset('js/alpine.min.js') ?>"></script>
  
  <!-- Local Tailwind CSS -->
  <script src="<?= asset('js/tailwind.min.js') ?>"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            brand: { 50: '#eff6ff', 500: '#3b82f6', 600: '#2563eb', 700: '#1d4ed8' }
          }
        }
      }
    }
  </script>
  <link rel="stylesheet" href="<?= asset('css/inter.css') ?>">
  <link rel="stylesheet" href="<?= asset('css/custom.css') ?>?v=<?= @filemtime(ROOT . '/public/css/custom.css') ?: '1.3' ?>">

  <!-- PWA Meta Tags & Manifest -->
  <?php require ROOT . '/views/layouts/partials/pwa_head.php'; ?>
</head>
<body class="min-h-full bg-gradient-to-br from-slate-900 via-slate-800 to-slate-950 flex flex-col justify-center py-3 sm:py-5 px-3 sm:px-6 lg:px-8 relative">

  <!-- Top-Right: Language Selector Dropdown -->
  <div class="absolute top-3 right-3 sm:top-4 sm:right-4 z-20" x-data="{ open: false }">
    <div class="relative">
      <button type="button"
              @click="open = !open"
              @click.away="open = false"
              class="flex items-center gap-1.5 rounded-xl bg-slate-800/80 border border-slate-700/80 px-2.5 py-1 text-xs font-semibold text-slate-200 shadow-lg backdrop-blur hover:bg-slate-700 hover:text-white transition">
        <span><?= language_flag(Lang::getLocale()) ?></span>
        <span class="tracking-wider uppercase"><?= language_short_code(Lang::getLocale()) ?></span>
        <svg class="h-3 w-3 text-slate-400 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
      </button>

      <div x-show="open"
           x-cloak
           style="display: none;"
           x-transition:enter="transition ease-out duration-100"
           x-transition:enter-start="transform opacity-0 scale-95"
           x-transition:enter-end="transform opacity-100 scale-100"
           x-transition:leave="transition ease-in duration-75"
           x-transition:leave-start="transform opacity-100 scale-100"
           x-transition:leave-end="transform opacity-0 scale-95"
           class="absolute right-0 mt-2 max-h-80 w-36 overflow-y-auto rounded-2xl bg-slate-900 border border-slate-700 shadow-2xl py-1 text-xs z-50">
        <?php foreach (APP_LANGUAGES as $code => $label): ?>
          <a href="<?= url('language/' . $code) ?>"
             title="<?= e($label) ?>"
             class="flex w-full items-center gap-2.5 px-3 py-2 text-left text-xs font-bold transition cursor-pointer <?= Lang::getLocale() === $code ? 'text-blue-400 bg-blue-950/50 font-black' : 'text-slate-200 hover:bg-slate-800 hover:text-white' ?>">
            <?= language_flag($code) ?>
            <span class="tracking-wider"><?= language_short_code($code) ?></span>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <?php
    $authCompany = Auth::company();
    if (!$authCompany) {
        if (!class_exists('Company')) {
            require_once ROOT . '/app/models/Company.php';
        }
        try {
            $compModel = new Company();
            $authCompany = $compModel->find(1);
        } catch (\Throwable $e) {
            $authCompany = null;
        }
    }
    $authLogo = company_logo_url($authCompany['logo'] ?? null);
    $authName = !empty($authCompany['name']) ? $authCompany['name'] : APP_NAME;
    $authSlogan = !empty($authCompany['slogan']) ? $authCompany['slogan'] : 'Yeni Nesil İnsan Kaynaklari Sistemi';
  ?>

  <div class="sm:mx-auto sm:w-full sm:max-w-md text-center">
    <?php if ($authLogo): ?>
      <div class="mx-auto inline-flex items-center justify-center p-1.5 rounded-xl bg-white/10 backdrop-blur-sm border border-white/10 shadow-md mb-1 sm:mb-1.5">
        <img src="<?= e($authLogo) ?>" alt="<?= e($authName) ?>" class="h-8 sm:h-9 max-w-[170px] object-contain">
      </div>
    <?php else: ?>
      <div class="mx-auto flex h-9 w-9 sm:h-10 sm:w-10 items-center justify-center rounded-xl bg-gradient-to-tr from-blue-600 to-indigo-500 font-extrabold text-base sm:text-lg text-white shadow-lg shadow-blue-500/25 mb-1 sm:mb-1.5">
        İK
      </div>
    <?php endif; ?>
    <h2 class="text-lg sm:text-xl font-bold tracking-tight text-white"><?= e($authName) ?></h2>
    <p class="text-[11px] text-slate-400 mt-0.5"><?= e($authSlogan) ?></p>
  </div>

  <div class="mt-3 sm:mt-3.5 sm:mx-auto sm:w-full sm:max-w-md px-2 sm:px-0">
    <div class="rounded-2xl bg-white dark:bg-slate-900 px-5 py-4 sm:px-7 sm:py-5 shadow-2xl text-gray-900 dark:text-white border border-slate-100 dark:border-slate-800">
      
      <?php foreach (get_flash('error') as $error): ?>
        <div class="mb-3 rounded-xl bg-rose-50 border border-rose-200 p-2.5 text-xs text-rose-800 flex items-center gap-2">
          <svg class="h-4 w-4 text-rose-500 shrink-0" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
          <span><?= e($error) ?></span>
        </div>
      <?php endforeach; ?>

      <?php foreach (get_flash('success') as $success): ?>
        <div class="mb-3 rounded-xl bg-emerald-50 border border-emerald-200 p-2.5 text-xs text-emerald-800 flex items-center gap-2">
          <svg class="h-4 w-4 text-emerald-500 shrink-0" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
          <span><?= e($success) ?></span>
        </div>
      <?php endforeach; ?>

      <?= $content ?>
    </div>

    <!-- Auth Footer Links -->
    <div class="mt-2.5 sm:mt-3 text-center text-xs text-slate-400 dark:text-slate-500 flex items-center justify-center gap-3">
      <button type="button" @click="$dispatch('open-legal-modal', { tab: 'privacy' })" class="hover:text-blue-400 transition cursor-pointer"><?= __('front.footer_privacy') ?></button>
      <span>&bull;</span>
      <button type="button" @click="$dispatch('open-legal-modal', { tab: 'terms' })" class="hover:text-blue-400 transition cursor-pointer"><?= __('front.footer_terms') ?></button>
    </div>
  </div>

  <!-- PWA Scripts -->
  <?php require ROOT . '/views/layouts/partials/pwa_body.php'; ?>

  <!-- Cookie Consent & Privacy -->
  <?php require ROOT . '/views/layouts/partials/cookie_consent.php'; ?>

  <!-- Interactive Legal Modal (Privacy & Terms) -->
  <?php require ROOT . '/views/layouts/partials/legal_modal.php'; ?>
</body>
</html>
