<header class="sticky top-0 z-30 flex h-16 shrink-0 items-center justify-between border-b border-gray-200 dark:border-slate-800 bg-white dark:bg-slate-900 px-4 sm:px-6 transition-colors duration-200 print:hidden">
  <!-- Mobile hamburger & breadcrumb -->
  <div class="flex items-center gap-4">
    <button @click="sidebarOpen = true" class="text-gray-500 hover:text-gray-700 dark:text-slate-400 dark:hover:text-slate-200 lg:hidden">
      <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
    </button>
    <div class="hidden sm:flex sm:items-center sm:gap-2 text-sm text-gray-500 dark:text-slate-400">
      <span class="font-medium text-gray-900 dark:text-white"><?= e(APP_NAME) ?></span>
      <span>/</span>
      <span class="text-blue-600 dark:text-blue-400 font-semibold"><?= e($pageTitle ?? __('general.dashboard')) ?></span>
    </div>
  </div>

  <!-- Right menu items: Dark mode toggle, Language switcher, Notifications, Profile dropdown -->
  <div class="flex items-center gap-2 sm:gap-3">
    <!-- Dark Mode Toggle Button -->
    <button 
      @click="darkMode = !darkMode; if (darkMode) { document.documentElement.classList.add('dark'); localStorage.setItem('theme', 'dark'); } else { document.documentElement.classList.remove('dark'); localStorage.setItem('theme', 'light'); } window.dispatchEvent(new Event('themechanged'));"
      type="button"
      class="relative rounded-xl p-2 text-gray-500 hover:bg-gray-100 dark:bg-slate-800 hover:text-gray-700 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-slate-200 transition"
      title="Toggle Light / Dark Mode">
      <!-- Sun icon (shown when dark mode is active) -->
      <svg x-show="darkMode" class="h-5 w-5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display: none;">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
      </svg>
      <!-- Moon icon (shown when light mode is active) -->
      <svg x-show="!darkMode" class="h-5 w-5 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
      </svg>
    </button>

    <!-- Language Switcher -->
    <div x-data="{ open: false }" class="relative">
      <button @click="open = !open" @click.outside="open = false" type="button"
              class="flex items-center gap-2 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-2.5 py-1.5 text-xs font-bold text-gray-800 dark:text-slate-200 shadow-sm hover:bg-gray-50 dark:hover:bg-slate-700/60 transition cursor-pointer">
        <?= language_flag(Lang::getLocale()) ?>
        <span class="font-bold tracking-wider"><?= language_short_code(Lang::getLocale()) ?></span>
        <svg class="h-3.5 w-3.5 text-gray-400 dark:text-slate-400 transition-transform duration-150" :class="open ? 'rotate-180' : ''" viewBox="0 0 20 20" fill="currentColor">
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
           class="absolute right-0 mt-2 w-28 max-h-80 overflow-y-auto rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-900 py-1 shadow-2xl z-50 text-xs divide-y divide-gray-100/70 dark:divide-slate-800/60" 
           style="display: none;">
        <?php foreach (APP_LANGUAGES as $code => $label): ?>
          <form method="POST" action="<?= url('settings/language') ?>" class="m-0 p-0">
            <?= csrf_field() ?>
            <input type="hidden" name="language" value="<?= e($code) ?>">
            <button type="submit" 
                    title="<?= e($label) ?>"
                    class="flex w-full items-center gap-2.5 px-3 py-2 text-left text-xs font-bold transition cursor-pointer <?= Lang::getLocale() === $code ? 'text-blue-600 dark:text-blue-400 bg-blue-50/70 dark:bg-slate-800 font-black' : 'text-slate-800 dark:text-slate-200 hover:bg-gray-100 dark:hover:bg-slate-800/80' ?>">
              <?= language_flag($code) ?>
              <span class="tracking-wider"><?= language_short_code($code) ?></span>
            </button>
          </form>
        <?php endforeach; ?>
      </div>
    </div>
<!-- Notification icon -->
    <a href="<?= url('notifications') ?>" class="relative rounded-xl p-2 text-gray-500 hover:bg-gray-100 dark:bg-slate-800 hover:text-gray-700 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-slate-200 transition">
      <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
    </a>

    <!-- Profile Dropdown -->
    <div x-data="{ open: false }" class="relative">
      <?php $userAvatar = avatar_url(Auth::user()['avatar'] ?? null, Auth::user()['email'] ?? 'User'); ?>
      <button @click="open = !open" @click.outside="open = false" class="flex items-center gap-2 rounded-full p-0.5 hover:ring-2 hover:ring-blue-500/30 transition">
        <img src="<?= e($userAvatar) ?>" alt="Avatar" class="h-8 w-8 rounded-full object-cover shadow-sm border border-gray-200 dark:border-slate-700">
      </button>
      <div x-show="open" x-transition class="absolute right-0 mt-2 w-48 rounded-xl border border-gray-100 dark:border-slate-800 bg-white dark:bg-slate-800 py-1 shadow-lg z-50 text-sm" style="display: none;">
        <div class="px-4 py-2 border-b border-gray-100 dark:border-slate-700/60">
          <p class="truncate text-xs font-bold text-gray-900 dark:text-white"><?= e(Auth::name()) ?></p>
          <p class="truncate text-[11px] text-gray-500 dark:text-slate-400 mt-0.5"><?= e(Auth::user()['email'] ?? '') ?></p>
        </div>
        <a href="<?= url('profile') ?>" class="flex items-center gap-2 px-4 py-2 text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-700/50">
          <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
          <span><?= __('general.profile') ?></span>
        </a>
        <?php if (Auth::isHR()): ?>
        <a href="<?= url('settings') ?>" class="flex items-center gap-2 px-4 py-2 text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-700/50">
          <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
          <span><?= __('general.settings') ?></span>
        </a>
        <?php endif; ?>
        <div class="border-t border-gray-100 dark:border-slate-700/60 my-1"></div>
        <a href="<?= url('logout') ?>" class="flex items-center gap-2 px-4 py-2 text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/40">
          <svg class="h-4 w-4 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
          <span><?= __('general.logout') ?></span>
        </a>
      </div>
    </div>
  </div>
</header>
