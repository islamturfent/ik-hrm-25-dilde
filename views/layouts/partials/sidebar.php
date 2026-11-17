<?php
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
$currentPath = str_replace(rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\'), '', $currentPath);
$currentPath = '/' . trim($currentPath, '/');

if (!function_exists('isNavActive')) {
    function isNavActive(string $path, string $current, array $exclude = []): string {
        if ($path === '/dashboard') {
            $isActive = ($current === '/dashboard' || $current === '/');
        } else {
            $isActive = str_starts_with($current, $path);
            foreach ($exclude as $exc) {
                if (str_starts_with($current, $exc)) {
                    $isActive = false;
                    break;
                }
            }
        }
        return $isActive ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white';
    }
}
?>
<!-- Mobile backdrop -->
<div x-show="sidebarOpen" 
     x-transition:enter="transition-opacity ease-linear duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition-opacity ease-linear duration-300"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed inset-0 z-40 bg-slate-900/80 lg:hidden print:hidden" 
     @click="sidebarOpen = false" 
     style="display: none;"></div>

<!-- Sidebar component -->
<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
       class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col bg-slate-900 text-slate-300 transition-transform duration-300 ease-in-out border-r border-slate-800 print:hidden">
  
  <!-- Logo / Brand -->
  <?php 
    $companyData = Auth::company();
    $companyLogo = company_logo_url($companyData['logo'] ?? null);
    $companyName = !empty($companyData['name']) ? $companyData['name'] : APP_NAME;
    $companySlogan = !empty($companyData['slogan']) ? $companyData['slogan'] : 'Yeni Nesil İnsan Kaynaklari Sistemi';
  ?>
  <div class="flex h-16 shrink-0 items-center justify-between px-5 bg-slate-950/40 border-b border-slate-800">
    <a href="<?= url('dashboard') ?>" class="flex items-center gap-3 min-w-0">
      <?php if ($companyLogo): ?>
        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white p-1 shadow-md shadow-blue-500/10 overflow-hidden border border-slate-700">
          <img src="<?= e($companyLogo) ?>" alt="Logo" class="h-full w-full object-contain">
        </div>
      <?php else: ?>
        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 font-bold text-white shadow-lg shadow-blue-500/30">
          İK
        </div>
      <?php endif; ?>
      <div class="flex flex-col min-w-0">
        <span class="text-sm font-bold tracking-tight text-white truncate"><?= e($companyName) ?></span>
        <span class="text-[11px] text-slate-400 truncate"><?= e($companySlogan) ?></span>
      </div>
    </a>
    <button @click="sidebarOpen = false" class="text-slate-400 hover:text-white lg:hidden shrink-0">
      <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
    </button>
  </div>

  <!-- Nav items -->
  <div id="sidebar-nav-container" class="flex flex-1 flex-col overflow-y-auto px-4 py-4 space-y-6">
    <!-- Main -->
    <?php if (Auth::can('dashboard') || Auth::can('announcements') || Auth::can('emergency')): ?>
    <div class="space-y-1">
      <div class="px-3 pb-1 text-xs font-semibold tracking-wider text-slate-400 uppercase"><?= __('general.nav_core') ?></div>
      <?php if (Auth::can('dashboard')): ?>
      <a href="<?= url('dashboard') ?>" class="group flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition <?= isNavActive('/dashboard', $currentPath) ?>">
        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
        <span><?= __('general.dashboard') ?></span>
      </a>
      <?php endif; ?>
      <?php if (Auth::can('announcements')): ?>
      <a href="<?= url('announcements') ?>" class="group flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition <?= isNavActive('/announcements', $currentPath) ?>">
        <svg class="h-5 w-5 shrink-0 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
        <span><?= __('general.announcements') ?></span>
      </a>
      <?php endif; ?>
      <?php if (Auth::can('emergency')): ?>
      <a href="<?= url('emergency') ?>" class="group flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition <?= isNavActive('/emergency', $currentPath) ?>">
        <svg class="h-5 w-5 shrink-0 text-rose-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        <span class="flex items-center gap-1.5">
          <span><?= __('general.emergency') ?></span>
          <span class="h-1.5 w-1.5 rounded-full bg-rose-500 animate-ping"></span>
        </span>
      </a>
      <?php endif; ?>
    </div>
    <?php endif; ?>

    <!-- People / Organization -->
    <?php 
      $canSeeOrgChart = Auth::hasRole(['super_admin', 'company_admin', 'hr_manager', 'department_manager']);
      $canSeePeopleSection = Auth::can('employees') || Auth::can('departments') || $canSeeOrgChart;
    ?>
    <?php if ($canSeePeopleSection): ?>
    <div class="space-y-1">
      <div class="px-3 pb-1 text-xs font-semibold tracking-wider text-slate-400 uppercase"><?= __('general.nav_organization') ?></div>
      <?php if (Auth::can('employees')): ?>
      <a href="<?= url('employees') ?>" class="group flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition <?= isNavActive('/employees', $currentPath) ?>">
        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
        <span><?= __('general.employees') ?></span>
      </a>
      <?php endif; ?>
      <?php if ($canSeeOrgChart): ?>
      <a href="<?= url('organization') ?>" class="group flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition <?= isNavActive('/organization', $currentPath) ?>">
        <svg class="h-5 w-5 shrink-0 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h4a1 1 0 011 1v6a1 1 0 01-1 1h-4a1 1 0 01-1-1v-6z"/></svg>
        <span><?= __('general.organization_chart') ?></span>
      </a>
      <?php endif; ?>
      <?php if (Auth::can('departments')): ?>
      <a href="<?= url('departments') ?>" class="group flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition <?= isNavActive('/departments', $currentPath) ?>">
        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
        <span><?= __('general.departments') ?></span>
      </a>
      <?php endif; ?>
    </div>
    <?php endif; ?>

    <!-- Time & Attendance -->
    <?php if (Auth::can('leaves') || Auth::can('attendance') || Auth::can('puantaj') || Auth::can('shifts')): ?>
    <div class="space-y-1">
      <div class="px-3 pb-1 text-xs font-semibold tracking-wider text-slate-400 uppercase"><?= __('general.nav_time_tracking') ?></div>
      <?php if (Auth::can('leaves')): ?>
      <a href="<?= url('leaves') ?>" class="group flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition <?= isNavActive('/leaves', $currentPath) ?>">
        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        <span><?= __('general.leaves') ?></span>
      </a>
      <?php endif; ?>
      <?php if (Auth::can('attendance')): ?>
      <a href="<?= url('attendance') ?>" class="group flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition <?= isNavActive('/attendance', $currentPath, ['/attendance/qr']) ?>">
        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <span><?= __('general.attendance') ?></span>
      </a>
      <?php endif; ?>
      <?php if (Auth::can('puantaj')): ?>
      <a href="<?= url('puantaj') ?>" class="group flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition <?= isNavActive('/puantaj', $currentPath) ?>">
        <svg class="h-5 w-5 shrink-0 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2"/></svg>
        <span><?= __('general.puantaj') ?></span>
      </a>
      <?php endif; ?>
      <?php if (Auth::can('attendance')): ?>
      <a href="<?= url('attendance/qr') ?>" class="group flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition <?= isNavActive('/attendance/qr', $currentPath) ?>">
        <svg class="h-5 w-5 shrink-0 text-teal-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
        <span><?= __('general.qr_pdks') ?></span>
      </a>
      <?php endif; ?>
      <?php if (Auth::can('shifts')): ?>
      <a href="<?= url('shifts') ?>" class="group flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition <?= isNavActive('/shifts', $currentPath) ?>">
        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
        <span><?= __('general.shifts') ?></span>
      </a>
      <?php endif; ?>
    </div>
    <?php endif; ?>

    <!-- Compensation & Performance -->
    <?php if (Auth::can('payroll') || Auth::can('performance') || Auth::can('recruitment')): ?>
    <div class="space-y-1">
      <div class="px-3 pb-1 text-xs font-semibold tracking-wider text-slate-400 uppercase"><?= __('general.nav_finance_growth') ?></div>
      <?php if (Auth::can('payroll')): ?>
      <a href="<?= url('payroll') ?>" class="group flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition <?= isNavActive('/payroll', $currentPath) ?>">
        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
        <span><?= __('general.payroll') ?></span>
      </a>
      <?php endif; ?>
      <?php if (Auth::can('payroll') || Auth::hasRole(['super_admin', 'company_admin', 'hr_manager', 'department_manager'])): ?>
      <a href="<?= url('compensation') ?>" class="group flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition <?= isNavActive('/compensation', $currentPath) ?>">
        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <span><?= __('general.nav_compensation') ?></span>
      </a>
      <?php endif; ?>
      <?php if (Auth::can('performance')): ?>
      <a href="<?= url('performance') ?>" class="group flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition <?= isNavActive('/performance', $currentPath) ?>">
        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
        <span><?= __('general.performance') ?></span>
      </a>
      <?php endif; ?>
      <?php if (Auth::can('recruitment')): ?>
      <a href="<?= url('recruitment') ?>" class="group flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition <?= isNavActive('/recruitment', $currentPath) ?>">
        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
        <span><?= __('general.recruitment') ?></span>
      </a>
      <?php endif; ?>
    </div>
    <?php endif; ?>

    <!-- Intelligence / Insights -->
    <?php if (Auth::can('analytics')): ?>
    <div class="space-y-1">
      <div class="px-3 pb-1 text-xs font-semibold tracking-wider text-slate-400 uppercase"><?= __('general.nav_insights') ?></div>
      <a href="<?= url('analytics') ?>" class="group flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition <?= isNavActive('/analytics', $currentPath) ?>">
        <svg class="h-5 w-5 shrink-0 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/></svg>
        <span><?= __('general.analytics') ?></span>
      </a>
      <a href="<?= url('reports/builder') ?>" class="group flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition <?= isNavActive('/reports/builder', $currentPath) ?>">
        <svg class="h-5 w-5 shrink-0 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        <span><?= __('reports.nav_custom_builder') ?></span>
      </a>
      <a href="<?= url('calculators') ?>" class="group flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition <?= isNavActive('/calculators', $currentPath, ['/hesaplama-araclari']) ?>">
        <svg class="h-5 w-5 shrink-0 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
        <span><?= __('general.nav_calculators') ?></span>
      </a>
    </div>
    <?php endif; ?>

    <!-- System & Settings -->
    <?php if (Auth::can('settings')): ?>
    <div class="space-y-1">
      <div class="px-3 pb-1 text-xs font-semibold tracking-wider text-slate-400 uppercase"><?= __('general.nav_system') ?></div>
      <a href="<?= url('settings') ?>" class="group flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition <?= ($currentPath === '/settings') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' ?>">
        <svg class="h-5 w-5 shrink-0 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        <span><?= __('general.settings') ?></span>
      </a>

      <?php if (Auth::isSuperAdmin() || Auth::isAdmin() || Auth::isHR()): ?>
      <!-- Kullanıcılar & Roller -->
      <a href="<?= url('settings/users') ?>" class="group flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition <?= ($currentPath === '/settings/users') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' ?>">
        <svg class="h-5 w-5 shrink-0 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
        </svg>
        <span><?= __('settings.tab_users') ?></span>
      </a>

      <!-- Güvenlik & Sistem Bakımı Dropdown Group -->
      <div x-data="{ open: <?= in_array($currentPath, ['/settings/security', '/settings/notifications']) ? 'true' : 'false' ?> }" class="space-y-1">
        <button type="button" @click="open = !open" 
                class="w-full group flex items-center justify-between rounded-lg px-3 py-2 text-sm font-medium transition <?= in_array($currentPath, ['/settings/security', '/settings/notifications']) ? 'bg-slate-800/90 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' ?>">
          <div class="flex items-center gap-3">
            <svg class="h-5 w-5 shrink-0 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
            </svg>
            <span>Güvenlik & Sistem Bakımı</span>
          </div>
          <svg class="h-4 w-4 text-slate-400 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
          </svg>
        </button>

        <div x-show="open" x-cloak class="pl-8 pr-1 space-y-1 pt-0.5">
          <a href="<?= url('settings/security') ?>" class="group flex items-center gap-2.5 rounded-lg px-2.5 py-1.5 text-xs font-medium transition <?= $currentPath === '/settings/security' ? 'bg-blue-600 text-white font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' ?>">
            <span class="text-sm">🛡️</span>
            <span><?= __('settings.tab_security') ?></span>
          </a>
          <a href="<?= url('settings/notifications') ?>" class="group flex items-center gap-2.5 rounded-lg px-2.5 py-1.5 text-xs font-medium transition <?= $currentPath === '/settings/notifications' ? 'bg-blue-600 text-white font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' ?>">
            <span class="text-sm">📨</span>
            <span><?= __('settings.email_notifications') ?: 'E-posta Bildirim Tercihleri' ?></span>
          </a>
        </div>
      </div>
      <?php endif; ?>
    </div>
    <?php endif; ?>
    </div>

  <script>
    (function() {
      const nav = document.getElementById('sidebar-nav-container');
      if (!nav) return;

      function restoreScroll() {
        const savedPos = sessionStorage.getItem('sidebar_scroll_pos');
        if (savedPos !== null) {
          nav.scrollTop = parseInt(savedPos, 10);
        }
      }

      // Restore immediately & after layout ready
      restoreScroll();
      requestAnimationFrame(restoreScroll);
      window.addEventListener('DOMContentLoaded', restoreScroll);

      // Save scroll position when scrolling
      nav.addEventListener('scroll', function() {
        sessionStorage.setItem('sidebar_scroll_pos', nav.scrollTop);
      }, { passive: true });

      // Also ensure scroll position is saved right when any menu link is clicked
      nav.querySelectorAll('a').forEach(function(link) {
        link.addEventListener('click', function() {
          sessionStorage.setItem('sidebar_scroll_pos', nav.scrollTop);
        });
      });
    })();
  </script>
</aside>
