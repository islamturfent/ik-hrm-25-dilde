<div class="relative overflow-hidden">

  <!-- HERO SECTION -->
  <section class="relative pt-16 pb-20 lg:pt-24 lg:pb-32 hero-glow">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
      
      <!-- Top Pill Badge -->
      <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-blue-100/80 border border-blue-200 text-blue-700 dark:bg-blue-950/70 dark:border-blue-800/50 dark:text-blue-300 shadow-inner mb-8">
        <span class="flex h-2 w-2 rounded-full bg-blue-500 animate-ping"></span>
        <span class="text-xs font-semibold tracking-wide uppercase">
          <?= __('front.tagline_badge') ?>
        </span>
      </div>

      <!-- Main Headline -->
      <h1 class="text-4xl sm:text-6xl lg:text-7xl font-black tracking-tight text-slate-900 dark:text-white max-w-5xl mx-auto leading-[1.1] transition-colors">
        <?= __('front.hero_title') ?>
      </h1>

      <!-- Subheadline -->
      <p class="mt-6 text-base sm:text-lg lg:text-xl text-slate-600 dark:text-slate-300 max-w-3xl mx-auto font-normal leading-relaxed transition-colors">
        <?= __('front.hero_description') ?>
      </p>

      <!-- Action Buttons -->
      <div class="mt-10 flex flex-col sm:flex-row items-center justify-center gap-4">
        <?php if ($isLoggedIn): ?>
          <a href="<?= url('dashboard') ?>" 
             class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-blue-600 via-blue-500 to-indigo-600 px-8 py-4 text-sm font-bold text-white shadow-xl shadow-blue-500/30 hover:scale-105 transition-all duration-200">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
            </svg>
            <?= __('front.btn_dashboard') ?>
          </a>
        <?php else: ?>
          <a href="<?= url('login') ?>" 
             class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-blue-600 via-blue-500 to-indigo-600 px-8 py-4 text-sm font-bold text-white shadow-xl shadow-blue-500/30 hover:scale-105 transition-all duration-200">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
            </svg>
            <?= __('front.btn_get_started') ?>
          </a>
          <a href="<?= url('register') ?>" 
             class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-2xl bg-white border border-slate-200 hover:border-slate-300 text-slate-800 hover:text-slate-900 shadow-sm dark:bg-slate-900 dark:border-slate-800 dark:hover:border-slate-700 dark:text-slate-200 dark:hover:text-white transition-all duration-200">
            <?= __('front.btn_register') ?>
          </a>
        <?php endif; ?>

        <a href="#modules" 
           class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-2xl border border-slate-200 bg-white/80 text-slate-600 hover:text-slate-900 hover:border-slate-300 shadow-xs dark:border-slate-800 dark:bg-slate-950/60 dark:text-slate-400 dark:hover:text-white dark:hover:border-slate-700 transition">
          <?= __('front.btn_explore_modules') ?> &darr;
        </a>
      </div>

      <!-- Trust Badges Row -->
      <div class="mt-14 pt-10 border-t border-slate-200 dark:border-slate-900 grid grid-cols-2 md:grid-cols-4 gap-4 max-w-4xl mx-auto transition-colors">
        <div class="flex items-center justify-center gap-2.5 text-xs text-slate-600 dark:text-slate-400 font-medium">
          <svg class="h-4 w-4 text-blue-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
          <span><?= __('front.badge_stat_modules') ?></span>
        </div>
        <div class="flex items-center justify-center gap-2.5 text-xs text-slate-600 dark:text-slate-400 font-medium">
          <svg class="h-4 w-4 text-emerald-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
          <span><?= __('front.badge_stat_security') ?></span>
        </div>
        <div class="flex items-center justify-center gap-2.5 text-xs text-slate-600 dark:text-slate-400 font-medium">
          <svg class="h-4 w-4 text-indigo-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/></svg>
          <span><?= __('front.badge_stat_bilingual') ?></span>
        </div>
        <div class="flex items-center justify-center gap-2.5 text-xs text-slate-600 dark:text-slate-400 font-medium">
          <svg class="h-4 w-4 text-amber-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
          <span><?= __('front.badge_stat_uptime') ?></span>
        </div>
      </div>

    </div>
  </section>

  <!-- INTERACTIVE SHOWCASE / DASHBOARD PREVIEW SECTION -->
  <section id="preview" class="py-16 bg-slate-100/70 dark:bg-slate-900/40 border-y border-slate-200 dark:border-slate-900 relative transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      
      <div class="text-center max-w-3xl mx-auto mb-12">
        <span class="inline-block px-3 py-1 rounded-full bg-blue-100 border border-blue-200 text-blue-700 dark:bg-blue-950/60 dark:border-blue-800/40 dark:text-blue-400 text-xs font-semibold uppercase tracking-wider mb-3">
          <?= __('front.preview_badge') ?>
        </span>
        <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight">
          <?= __('front.preview_title') ?>
        </h2>
        <p class="mt-3 text-sm sm:text-base text-slate-600 dark:text-slate-400">
          <?= __('front.preview_subtitle') ?>
        </p>
      </div>

      <!-- Dashboard Mockup Window -->
      <div class="rounded-3xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 shadow-2xl overflow-hidden max-w-5xl mx-auto transition-colors">
        
        <!-- Mockup Top Bar -->
        <div class="bg-slate-100 dark:bg-slate-900 px-4 py-3 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between transition-colors">
          <div class="flex items-center gap-2">
            <span class="h-3 w-3 rounded-full bg-rose-500/80 inline-block"></span>
            <span class="h-3 w-3 rounded-full bg-amber-500/80 inline-block"></span>
            <span class="h-3 w-3 rounded-full bg-emerald-500/80 inline-block"></span>
            <span class="ml-4 text-xs font-mono text-slate-600 dark:text-slate-400">Dashboard</span>
          </div>
          <div class="flex items-center gap-3 text-xs text-slate-600 dark:text-slate-400">
            <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
            <span><?= __('front.preview_live_system') ?></span>
          </div>
        </div>

        <!-- Mockup Inner Content -->
        <div class="p-6 sm:p-8 space-y-6 bg-slate-50 dark:bg-slate-950 transition-colors">
          
          <!-- Mockup Greeting & Quick Clock -->
          <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 p-5 rounded-2xl bg-gradient-to-r from-blue-50 via-indigo-50/60 to-white dark:from-blue-950/40 dark:via-slate-900/60 dark:to-slate-900/80 border border-blue-200 dark:border-blue-900/30 transition-colors">
            <div>
              <h3 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white"><?= __('dashboard.welcome') ?>, John Doe 👋</h3>
              <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5"><?= date('l, F j, Y') ?> &bull; <?= __('attendance.on_time') ?></p>
            </div>
            <div class="flex items-center gap-3">
              <span class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2 text-xs font-semibold text-white shadow-sm">
                <span class="h-2 w-2 rounded-full bg-emerald-200 animate-pulse"></span>
                <?= __('front.preview_punch_btn') ?>
              </span>
            </div>
          </div>

          <!-- Mockup KPI Cards Row -->
          <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="p-4 rounded-2xl bg-white border border-slate-200 shadow-xs dark:bg-slate-900/90 dark:border-slate-800 transition-colors">
              <span class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider"><?= __('front.preview_kpi_active') ?></span>
              <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-blue-600 dark:text-blue-400">48</div>
              <span class="text-[10px] text-emerald-600 dark:text-emerald-400 mt-1 inline-block"><?= __('front.preview_kpi_growth') ?></span>
            </div>
            <div class="p-4 rounded-2xl bg-white border border-slate-200 shadow-xs dark:bg-slate-900/90 dark:border-slate-800 transition-colors">
              <span class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider"><?= __('front.preview_kpi_presence') ?></span>
              <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-emerald-600 dark:text-emerald-400">%96.2</div>
              <span class="text-[10px] text-slate-500 dark:text-slate-400 mt-1 inline-block"><?= __('front.preview_kpi_sub_staff') ?></span>
            </div>
            <div class="p-4 rounded-2xl bg-white border border-slate-200 shadow-xs dark:bg-slate-900/90 dark:border-slate-800 transition-colors">
              <span class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider"><?= __('front.preview_kpi_pending_leaves') ?></span>
              <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-amber-600 dark:text-amber-400">3</div>
              <span class="text-[10px] text-slate-500 dark:text-slate-400 mt-1 inline-block"><?= __('front.preview_kpi_sub_pending') ?></span>
            </div>
            <div class="p-4 rounded-2xl bg-white border border-slate-200 shadow-xs dark:bg-slate-900/90 dark:border-slate-800 transition-colors">
              <span class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider"><?= __('front.preview_kpi_payroll') ?></span>
              <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-purple-600 dark:text-purple-400"><?= __('front.preview_completed') ?></div>
              <span class="text-[10px] text-purple-600 dark:text-purple-400 mt-1 inline-block"><?= __('front.preview_kpi_sub_payroll') ?></span>
            </div>
          </div>

        </div>

      </div>

    </div>
  </section>

  <!-- MODULES GRID SECTION -->
  <section id="modules" class="py-20 lg:py-28 relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      
      <!-- Section Header -->
      <div class="text-center max-w-3xl mx-auto mb-16">
        <span class="inline-block px-3 py-1 rounded-full bg-blue-100 border border-blue-200 text-blue-700 dark:bg-blue-950/60 dark:border-blue-800/40 dark:text-blue-400 text-xs font-semibold uppercase tracking-wider mb-3">
          <?= __('front.nav_modules') ?>
        </span>
        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black text-slate-900 dark:text-white tracking-tight transition-colors">
          <?= __('front.modules_title') ?>
        </h2>
        <p class="mt-4 text-base text-slate-600 dark:text-slate-400 leading-relaxed transition-colors">
          <?= __('front.modules_subtitle') ?>
        </p>
      </div>

      <!-- 12 Modules Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        
        <!-- 1. Personnel -->
        <div class="rounded-3xl bg-white border border-slate-200/80 p-7 hover:border-blue-500/50 shadow-xs hover:shadow-md transition-all duration-300 card-glow group dark:bg-slate-900/60 dark:border-slate-800/80">
          <div class="h-12 w-12 rounded-2xl bg-blue-50 border border-blue-200 text-blue-600 dark:bg-blue-500/10 dark:border-blue-500/20 dark:text-blue-400 flex items-center justify-center mb-5 group-hover:scale-110 group-hover:bg-blue-100 dark:group-hover:bg-blue-500/20 transition-all">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
          </div>
          <h3 class="text-lg font-bold text-slate-900 group-hover:text-blue-600 dark:text-white dark:group-hover:text-blue-400 transition-colors"><?= __('front.mod_personnel_title') ?></h3>
          <p class="mt-2 text-sm text-slate-600 dark:text-slate-400 leading-relaxed"><?= __('front.mod_personnel_desc') ?></p>
        </div>

        <!-- 2. Attendance & QR -->
        <div class="rounded-3xl bg-white border border-slate-200/80 p-7 hover:border-teal-500/50 shadow-xs hover:shadow-md transition-all duration-300 card-glow group dark:bg-slate-900/60 dark:border-slate-800/80">
          <div class="h-12 w-12 rounded-2xl bg-teal-50 border border-teal-200 text-teal-600 dark:bg-teal-500/10 dark:border-teal-500/20 dark:text-teal-400 flex items-center justify-center mb-5 group-hover:scale-110 group-hover:bg-teal-100 dark:group-hover:bg-teal-500/20 transition-all">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
          </div>
          <h3 class="text-lg font-bold text-slate-900 group-hover:text-teal-600 dark:text-white dark:group-hover:text-teal-400 transition-colors"><?= __('front.mod_pdks_title') ?></h3>
          <p class="mt-2 text-sm text-slate-600 dark:text-slate-400 leading-relaxed"><?= __('front.mod_pdks_desc') ?></p>
        </div>

        <!-- 3. Leaves -->
        <div class="rounded-3xl bg-white border border-slate-200/80 p-7 hover:border-amber-500/50 shadow-xs hover:shadow-md transition-all duration-300 card-glow group dark:bg-slate-900/60 dark:border-slate-800/80">
          <div class="h-12 w-12 rounded-2xl bg-amber-50 border border-amber-200 text-amber-600 dark:bg-amber-500/10 dark:border-amber-500/20 dark:text-amber-400 flex items-center justify-center mb-5 group-hover:scale-110 group-hover:bg-amber-100 dark:group-hover:bg-amber-500/20 transition-all">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
          </div>
          <h3 class="text-lg font-bold text-slate-900 group-hover:text-amber-600 dark:text-white dark:group-hover:text-amber-400 transition-colors"><?= __('front.mod_leaves_title') ?></h3>
          <p class="mt-2 text-sm text-slate-600 dark:text-slate-400 leading-relaxed"><?= __('front.mod_leaves_desc') ?></p>
        </div>

        <!-- 4. Payroll -->
        <div class="rounded-3xl bg-white border border-slate-200/80 p-7 hover:border-emerald-500/50 shadow-xs hover:shadow-md transition-all duration-300 card-glow group dark:bg-slate-900/60 dark:border-slate-800/80">
          <div class="h-12 w-12 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-600 dark:bg-emerald-500/10 dark:border-emerald-500/20 dark:text-emerald-400 flex items-center justify-center mb-5 group-hover:scale-110 group-hover:bg-emerald-100 dark:group-hover:bg-emerald-500/20 transition-all">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
          </div>
          <h3 class="text-lg font-bold text-slate-900 group-hover:text-emerald-600 dark:text-white dark:group-hover:text-emerald-400 transition-colors"><?= __('front.mod_payroll_title') ?></h3>
          <p class="mt-2 text-sm text-slate-600 dark:text-slate-400 leading-relaxed"><?= __('front.mod_payroll_desc') ?></p>
        </div>

        <!-- 5. Analytics -->
        <div class="rounded-3xl bg-white border border-slate-200/80 p-7 hover:border-indigo-500/50 shadow-xs hover:shadow-md transition-all duration-300 card-glow group dark:bg-slate-900/60 dark:border-slate-800/80">
          <div class="h-12 w-12 rounded-2xl bg-indigo-50 border border-indigo-200 text-indigo-600 dark:bg-indigo-500/10 dark:border-indigo-500/20 dark:text-indigo-400 flex items-center justify-center mb-5 group-hover:scale-110 group-hover:bg-indigo-100 dark:group-hover:bg-indigo-500/20 transition-all">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/></svg>
          </div>
          <h3 class="text-lg font-bold text-slate-900 group-hover:text-indigo-600 dark:text-white dark:group-hover:text-indigo-400 transition-colors"><?= __('front.mod_analytics_title') ?></h3>
          <p class="mt-2 text-sm text-slate-600 dark:text-slate-400 leading-relaxed"><?= __('front.mod_analytics_desc') ?></p>
        </div>

        <!-- 6. Performance -->
        <div class="rounded-3xl bg-white border border-slate-200/80 p-7 hover:border-purple-500/50 shadow-xs hover:shadow-md transition-all duration-300 card-glow group dark:bg-slate-900/60 dark:border-slate-800/80">
          <div class="h-12 w-12 rounded-2xl bg-purple-50 border border-purple-200 text-purple-600 dark:bg-purple-500/10 dark:border-purple-500/20 dark:text-purple-400 flex items-center justify-center mb-5 group-hover:scale-110 group-hover:bg-purple-100 dark:group-hover:bg-purple-500/20 transition-all">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
          </div>
          <h3 class="text-lg font-bold text-slate-900 group-hover:text-purple-600 dark:text-white dark:group-hover:text-purple-400 transition-colors"><?= __('front.mod_performance_title') ?></h3>
          <p class="mt-2 text-sm text-slate-600 dark:text-slate-400 leading-relaxed"><?= __('front.mod_performance_desc') ?></p>
        </div>

        <!-- 7. Recruitment -->
        <div class="rounded-3xl bg-white border border-slate-200/80 p-7 hover:border-sky-500/50 shadow-xs hover:shadow-md transition-all duration-300 card-glow group dark:bg-slate-900/60 dark:border-slate-800/80">
          <div class="h-12 w-12 rounded-2xl bg-sky-50 border border-sky-200 text-sky-600 dark:bg-sky-500/10 dark:border-sky-500/20 dark:text-sky-400 flex items-center justify-center mb-5 group-hover:scale-110 group-hover:bg-sky-100 dark:group-hover:bg-sky-500/20 transition-all">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
          </div>
          <h3 class="text-lg font-bold text-slate-900 group-hover:text-sky-600 dark:text-white dark:group-hover:text-sky-400 transition-colors"><?= __('front.mod_recruitment_title') ?></h3>
          <p class="mt-2 text-sm text-slate-600 dark:text-slate-400 leading-relaxed"><?= __('front.mod_recruitment_desc') ?></p>
        </div>

        <!-- 8. Shifts -->
        <div class="rounded-3xl bg-white border border-slate-200/80 p-7 hover:border-cyan-500/50 shadow-xs hover:shadow-md transition-all duration-300 card-glow group dark:bg-slate-900/60 dark:border-slate-800/80">
          <div class="h-12 w-12 rounded-2xl bg-cyan-50 border border-cyan-200 text-cyan-600 dark:bg-cyan-500/10 dark:border-cyan-500/20 dark:text-cyan-400 flex items-center justify-center mb-5 group-hover:scale-110 group-hover:bg-cyan-100 dark:group-hover:bg-cyan-500/20 transition-all">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
          </div>
          <h3 class="text-lg font-bold text-slate-900 group-hover:text-cyan-600 dark:text-white dark:group-hover:text-cyan-400 transition-colors"><?= __('front.mod_shifts_title') ?></h3>
          <p class="mt-2 text-sm text-slate-600 dark:text-slate-400 leading-relaxed"><?= __('front.mod_shifts_desc') ?></p>
        </div>

        <!-- 9. Puantaj -->
        <div class="rounded-3xl bg-white border border-slate-200/80 p-7 hover:border-emerald-500/50 shadow-xs hover:shadow-md transition-all duration-300 card-glow group dark:bg-slate-900/60 dark:border-slate-800/80">
          <div class="h-12 w-12 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-600 dark:bg-emerald-500/10 dark:border-emerald-500/20 dark:text-emerald-400 flex items-center justify-center mb-5 group-hover:scale-110 group-hover:bg-emerald-100 dark:group-hover:bg-emerald-500/20 transition-all">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2"/></svg>
          </div>
          <h3 class="text-lg font-bold text-slate-900 group-hover:text-emerald-600 dark:text-white dark:group-hover:text-emerald-400 transition-colors"><?= __('front.mod_puantaj_title') ?></h3>
          <p class="mt-2 text-sm text-slate-600 dark:text-slate-400 leading-relaxed"><?= __('front.mod_puantaj_desc') ?></p>
        </div>

        <!-- 10. Announcements -->
        <div class="rounded-3xl bg-white border border-slate-200/80 p-7 hover:border-rose-500/50 shadow-xs hover:shadow-md transition-all duration-300 card-glow group dark:bg-slate-900/60 dark:border-slate-800/80">
          <div class="h-12 w-12 rounded-2xl bg-rose-50 border border-rose-200 text-rose-600 dark:bg-rose-500/10 dark:border-rose-500/20 dark:text-rose-400 flex items-center justify-center mb-5 group-hover:scale-110 group-hover:bg-rose-100 dark:group-hover:bg-rose-500/20 transition-all">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
          </div>
          <h3 class="text-lg font-bold text-slate-900 group-hover:text-rose-600 dark:text-white dark:group-hover:text-rose-400 transition-colors"><?= __('front.mod_announcements_title') ?></h3>
          <p class="mt-2 text-sm text-slate-600 dark:text-slate-400 leading-relaxed"><?= __('front.mod_announcements_desc') ?></p>
        </div>

        <!-- 11. Emergency & Safety -->
        <div class="rounded-3xl bg-white border border-rose-200 p-7 hover:border-rose-400 shadow-xs hover:shadow-md transition-all duration-300 card-glow group bg-gradient-to-br from-rose-50/40 to-white dark:from-slate-900/80 dark:to-rose-950/20 dark:border-rose-900/40 dark:bg-slate-900/60">
          <div class="h-12 w-12 rounded-2xl bg-rose-50 border border-rose-200 text-rose-600 dark:bg-rose-500/10 dark:border-rose-500/30 dark:text-rose-400 flex items-center justify-center mb-5 group-hover:scale-110 group-hover:bg-rose-100 dark:group-hover:bg-rose-500/30 transition-all">
            <svg class="h-6 w-6 animate-pulse" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
          </div>
          <h3 class="text-lg font-bold text-slate-900 group-hover:text-rose-600 dark:text-white dark:group-hover:text-rose-400 transition-colors flex items-center gap-2">
            <span><?= __('front.mod_emergency_title') ?></span>
            <span class="h-2 w-2 rounded-full bg-rose-500"></span>
          </h3>
          <p class="mt-2 text-sm text-slate-600 dark:text-slate-400 leading-relaxed"><?= __('front.mod_emergency_desc') ?></p>
        </div>

        <!-- 12. Settings -->
        <div class="rounded-3xl bg-white border border-slate-200/80 p-7 hover:border-slate-400 shadow-xs hover:shadow-md transition-all duration-300 card-glow group dark:bg-slate-900/60 dark:border-slate-800/80 dark:hover:border-slate-600">
          <div class="h-12 w-12 rounded-2xl bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300 flex items-center justify-center mb-5 group-hover:scale-110 transition-all">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
          </div>
          <h3 class="text-lg font-bold text-slate-900 group-hover:text-blue-600 dark:text-white dark:group-hover:text-blue-400 transition-colors"><?= __('front.mod_settings_title') ?></h3>
          <p class="mt-2 text-sm text-slate-600 dark:text-slate-400 leading-relaxed"><?= __('front.mod_settings_desc') ?></p>
        </div>

      </div>

    </div>
  </section>

  <!-- ENTERPRISE BENEFITS / ADVANTAGES SECTION -->
  <section id="benefits" class="py-20 bg-slate-100/60 border-t border-slate-200 dark:bg-slate-900/30 dark:border-slate-900 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      
      <div class="text-center max-w-3xl mx-auto mb-16">
        <span class="inline-block px-3 py-1 rounded-full bg-blue-100 border border-blue-200 text-blue-700 dark:bg-blue-950/60 dark:border-blue-800/40 dark:text-blue-400 text-xs font-semibold uppercase tracking-wider mb-3">
          <?= __('front.nav_features') ?>
        </span>
        <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight transition-colors">
          <?= __('front.benefits_title') ?>
        </h2>
        <p class="mt-3 text-sm sm:text-base text-slate-600 dark:text-slate-400 transition-colors">
          <?= __('front.benefits_subtitle') ?>
        </p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        
        <div class="p-8 rounded-3xl bg-white border border-slate-200 shadow-xs dark:bg-slate-900/60 dark:border-slate-800 flex items-start gap-5 transition-colors">
          <div class="h-12 w-12 rounded-2xl bg-blue-50 border border-blue-200 text-blue-600 dark:bg-blue-500/10 dark:border-blue-500/20 dark:text-blue-400 flex items-center justify-center shrink-0">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
          </div>
          <div>
            <h3 class="text-lg font-bold text-slate-900 dark:text-white transition-colors"><?= __('front.benefit_1_title') ?></h3>
            <p class="mt-2 text-sm text-slate-600 dark:text-slate-400 leading-relaxed transition-colors"><?= __('front.benefit_1_desc') ?></p>
          </div>
        </div>

        <div class="p-8 rounded-3xl bg-white border border-slate-200 shadow-xs dark:bg-slate-900/60 dark:border-slate-800 flex items-start gap-5 transition-colors">
          <div class="h-12 w-12 rounded-2xl bg-teal-50 border border-teal-200 text-teal-600 dark:bg-teal-500/10 dark:border-teal-500/20 dark:text-teal-400 flex items-center justify-center shrink-0">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
          </div>
          <div>
            <h3 class="text-lg font-bold text-slate-900 dark:text-white transition-colors"><?= __('front.benefit_2_title') ?></h3>
            <p class="mt-2 text-sm text-slate-600 dark:text-slate-400 leading-relaxed transition-colors"><?= __('front.benefit_2_desc') ?></p>
          </div>
        </div>

        <div class="p-8 rounded-3xl bg-white border border-slate-200 shadow-xs dark:bg-slate-900/60 dark:border-slate-800 flex items-start gap-5 transition-colors">
          <div class="h-12 w-12 rounded-2xl bg-rose-50 border border-rose-200 text-rose-600 dark:bg-rose-500/10 dark:border-rose-500/20 dark:text-rose-400 flex items-center justify-center shrink-0">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
          </div>
          <div>
            <h3 class="text-lg font-bold text-slate-900 dark:text-white transition-colors"><?= __('front.benefit_3_title') ?></h3>
            <p class="mt-2 text-sm text-slate-600 dark:text-slate-400 leading-relaxed transition-colors"><?= __('front.benefit_3_desc') ?></p>
          </div>
        </div>

        <div class="p-8 rounded-3xl bg-white border border-slate-200 shadow-xs dark:bg-slate-900/60 dark:border-slate-800 flex items-start gap-5 transition-colors">
          <div class="h-12 w-12 rounded-2xl bg-indigo-50 border border-indigo-200 text-indigo-600 dark:bg-indigo-500/10 dark:border-indigo-500/20 dark:text-indigo-400 flex items-center justify-center shrink-0">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
          </div>
          <div>
            <h3 class="text-lg font-bold text-slate-900 dark:text-white transition-colors"><?= __('front.benefit_4_title') ?></h3>
            <p class="mt-2 text-sm text-slate-600 dark:text-slate-400 leading-relaxed transition-colors"><?= __('front.benefit_4_desc') ?></p>
          </div>
        </div>

      </div>

    </div>
  </section>

  <!-- SECURITY & COMPLIANCE ANCHOR SECTION -->
  <section id="security" class="py-16 bg-white dark:bg-slate-950 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="p-8 sm:p-12 rounded-3xl bg-gradient-to-r from-blue-50 via-slate-50 to-indigo-50/80 border border-blue-200/80 shadow-md dark:from-blue-950/60 dark:via-slate-900 dark:to-indigo-950/60 dark:border-blue-900/40 flex flex-col md:flex-row items-center justify-between gap-8 transition-colors">
        <div class="space-y-3 max-w-2xl">
          <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-100 border border-blue-300 text-blue-800 dark:bg-blue-900/40 dark:border-blue-700/50 dark:text-blue-300 text-xs font-semibold">
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
            <?= __('front.badge_stat_security') ?>
          </span>
          <h3 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight transition-colors">
            <?= __('front.security_banner_title') ?>
          </h3>
          <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed transition-colors">
            <?= __('front.security_banner_desc') ?>
          </p>
        </div>
        <div class="shrink-0 flex items-center gap-4">
          <a href="<?= url('login') ?>" 
             class="rounded-xl bg-blue-600 hover:bg-blue-700 text-white dark:bg-white dark:text-slate-950 dark:hover:bg-slate-100 px-6 py-3.5 text-xs font-extrabold shadow-lg shadow-blue-500/20 transition hover:scale-105">
            <?= __('front.cta_btn') ?> &rarr;
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA BANNER SECTION -->
  <section class="py-20 relative bg-slate-50 dark:bg-slate-950 transition-colors">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
      <div class="p-10 sm:p-16 rounded-3xl bg-gradient-to-tr from-blue-600 via-indigo-600 to-blue-700 shadow-2xl shadow-blue-500/20 text-white space-y-6">
        <h2 class="text-3xl sm:text-5xl font-black tracking-tight leading-tight">
          <?= __('front.cta_title') ?>
        </h2>
        <p class="text-base sm:text-lg text-blue-100 max-w-2xl mx-auto">
          <?= __('front.cta_desc') ?>
        </p>
        <div class="pt-4 flex flex-col sm:flex-row items-center justify-center gap-4">
          <?php if ($isLoggedIn): ?>
            <a href="<?= url('dashboard') ?>" 
               class="w-full sm:w-auto rounded-2xl bg-white px-8 py-4 text-sm font-bold text-blue-700 shadow-xl hover:bg-blue-50 transition hover:scale-105">
              <?= __('front.btn_dashboard') ?>
            </a>
          <?php else: ?>
            <a href="<?= url('login') ?>" 
               class="w-full sm:w-auto rounded-2xl bg-white px-8 py-4 text-sm font-bold text-blue-700 shadow-xl hover:bg-blue-50 transition hover:scale-105">
              <?= __('front.cta_btn') ?>
            </a>
            <a href="<?= url('register') ?>" 
               class="w-full sm:w-auto rounded-2xl bg-blue-900/60 border border-blue-400/40 px-8 py-4 text-sm font-bold text-white hover:bg-blue-900/80 transition">
              <?= __('front.btn_register') ?>
            </a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>

</div>
