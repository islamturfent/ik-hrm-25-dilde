<?php
/**
 * HR Analytics & Executive Reports
 * Modern, user-friendly, high-contrast executive cockpit with comprehensive visual analytics.
 */

// Helper calculations for instant executive insights
$totalEmployees = (int) ($kpis['total_employees'] ?? 0);
$activeEmployees = (int) ($kpis['active_employees'] ?? 0);
$activeRatio = $totalEmployees > 0 ? round(($activeEmployees / $totalEmployees) * 100) : 100;
$retentionRatio = max(0, round(100 - (float)($kpis['turnover_rate'] ?? 0), 1));

// Top Department
$topDept = !empty($deptLabels[0]) ? $deptLabels[0] : '—';
$topDeptCount = !empty($deptCounts[0]) ? $deptCounts[0] : 0;
$topDeptPct = $totalEmployees > 0 ? round(($topDeptCount / $totalEmployees) * 100) : 0;

// Under 35 staff
$under35Count = ($ageCounts[0] ?? 0) + ($ageCounts[1] ?? 0);
$under35Pct = $totalEmployees > 0 ? round(($under35Count / $totalEmployees) * 100) : 0;

// Punctuality rate
$totalAttLogs = array_sum($attStatusCounts);
$presentOnTimeCount = $attStatusCounts[0] ?? 0;
$punctualityPct = $totalAttLogs > 0 ? round(($presentOnTimeCount / $totalAttLogs) * 100, 1) : 95.0;

// Recruitment Pipeline
$totalApplicants = (int) ($kpis['total_applicants'] ?? 0);
$hiredCount = $funnelCounts[4] ?? 0;
$conversionPct = $totalApplicants > 0 ? round(($hiredCount / $totalApplicants) * 100, 1) : 0;

// Latest Payroll Period Snapshot
$latestGross = !empty($payrollGross) ? end($payrollGross) : (float)($kpis['total_salary_cost'] ?? 0);
$latestNet = !empty($payrollNet) ? end($payrollNet) : ($latestGross * 0.75);
$latestDeduction = !empty($payrollDeductions) ? end($payrollDeductions) : ($latestGross * 0.25);
?>

<div id="analytics-root" class="space-y-6" 
     x-data="{ 
       activeTab: '<?= e($activeTab) ?>', 
       dossierMode: false,
       printMenuOpen: false,
       filterOpen: false,
       toggleTab(tab) {
         this.activeTab = tab;
         this.dossierMode = false;
         $nextTick(() => { window.dispatchEvent(new Event('resize')); this.resizeCharts(); });
       },
       resizeCharts() {
         if (window.Chart && Chart.instances) {
           Object.values(Chart.instances).forEach(c => { try { c.resize(); } catch(e){} });
         }
       }
     }"
     x-init="$watch('activeTab', () => { setTimeout(() => { resizeCharts(); }, 80); }); $watch('dossierMode', () => { setTimeout(() => { resizeCharts(); }, 80); });">
  
  <!-- ════════════════════════════════════════════════════════════════════════ -->
  <!-- 1. MODERN EXECUTIVE COCKPIT HEADER -->
  <!-- ════════════════════════════════════════════════════════════════════════ -->
  <div class="rounded-3xl bg-gradient-to-r from-slate-900 via-indigo-950 to-slate-900 border border-slate-800 p-6 text-white shadow-xl relative z-20 print:hidden">
    <!-- Subtle Background Glows (safely contained without clipping outer dropdown menus) -->
    <div class="absolute inset-0 rounded-3xl overflow-hidden pointer-events-none">
      <div class="absolute -right-12 -top-12 h-64 w-64 rounded-full bg-blue-500/10 blur-3xl"></div>
      <div class="absolute right-1/3 -bottom-12 h-48 w-48 rounded-full bg-indigo-500/10 blur-3xl"></div>
    </div>

    <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
      <!-- Title & Live Executive Badges -->
      <div class="space-y-2">
        <div class="flex items-center gap-3">
          <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 text-white shadow-lg shadow-blue-500/30">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
          </div>
          <div>
            <div class="flex items-center gap-2">
              <h1 class="text-xl sm:text-2xl font-black tracking-tight text-white"><?= __('analytics.title') ?></h1>
              <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/20 px-2.5 py-0.5 text-[10px] font-bold text-emerald-300 border border-emerald-500/30">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                <span><?= __('analytics.status_healthy') ?></span>
              </span>
            </div>
            <p class="text-xs sm:text-sm text-slate-300 font-medium"><?= __('analytics.subtitle') ?></p>
          </div>
        </div>

        <!-- Quick Summary Metrics Pills -->
        <div class="flex items-center gap-3 pt-1 text-xs font-semibold flex-wrap">
          <span class="inline-flex items-center gap-1.5 rounded-xl bg-slate-800/80 border border-slate-700/80 px-3 py-1 text-slate-200">
            <span class="text-blue-400 font-black">👥</span>
            <span>%<?= $activeRatio ?> <?= __('general.active') ?></span>
          </span>
          <span class="inline-flex items-center gap-1.5 rounded-xl bg-slate-800/80 border border-slate-700/80 px-3 py-1 text-slate-200">
            <span class="text-emerald-400 font-black">🛡️</span>
            <span>%<?= $retentionRatio ?> <?= __('analytics.retention_rate') ?></span>
          </span>
          <span class="inline-flex items-center gap-1.5 rounded-xl bg-slate-800/80 border border-slate-700/80 px-3 py-1 text-slate-200">
            <span class="text-amber-400 font-black">⏱️</span>
            <span>%<?= $punctualityPct ?> <?= __('analytics.punctuality_rate') ?></span>
          </span>
          <span class="inline-flex items-center gap-1.5 rounded-xl bg-slate-800/80 border border-slate-700/80 px-3 py-1 text-slate-400 text-[11px]">
            <span>📅 <?= date('d.m.Y') ?></span>
            <span>&bull;</span>
            <span><?= e(APP_NAME) ?></span>
          </span>
        </div>
      </div>

      <!-- Quick Actions (Filter + Print + Export) -->
      <div class="flex items-center gap-2.5 flex-wrap">
        <!-- Year / Period Selector Form -->
        <form method="GET" action="<?= url('analytics') ?>" class="inline-flex items-center gap-1 bg-slate-800/90 border border-slate-700/80 rounded-xl px-2.5 py-1.5 text-xs text-slate-200">
          <span class="text-slate-400 text-[11px] font-semibold"><?= __('analytics.filter_year') ?>:</span>
          <select name="year" onchange="this.form.submit()" class="bg-transparent border-0 text-white font-bold text-xs focus:ring-0 cursor-pointer pr-1">
            <?php 
              $currentY = (int) date('Y');
              for ($y = $currentY; $y >= $currentY - 2; $y--): 
            ?>
              <option value="<?= $y ?>" <?= $selectedYear === $y ? 'selected' : '' ?> class="bg-slate-900 text-white"><?= $y ?></option>
            <?php endfor; ?>
          </select>
          <input type="hidden" name="tab" :value="activeTab">
        </form>

        <!-- Print / PDF Action Group with Split Dropdown -->
        <div class="relative">
          <div class="inline-flex items-center rounded-xl bg-white dark:bg-slate-800 text-slate-900 dark:text-white shadow-md hover:bg-slate-100 dark:hover:bg-slate-700 transition overflow-hidden border border-slate-200/60 dark:border-slate-700">
            <!-- Primary Print Button -->
            <button type="button" 
                    onclick="printAnalyticsReport('current')"
                    class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-bold cursor-pointer transition hover:text-blue-600"
                    title="<?= __('analytics.print_current_hint') ?>">
              <svg class="h-4 w-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
              </svg>
              <span><?= __('analytics.print_report') ?></span>
            </button>

            <!-- Split Dropdown Toggle -->
            <button type="button" 
                    @click="printMenuOpen = !printMenuOpen" 
                    @click.outside="printMenuOpen = false"
                    class="px-2 py-2 border-l border-slate-200 text-slate-600 hover:text-slate-900 hover:bg-slate-200 transition cursor-pointer"
                    title="<?= __('general.more_options') ?>">
              <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
              </svg>
            </button>
          </div>

          <!-- Print Options Dropdown -->
          <div x-show="printMenuOpen" 
               x-transition 
               class="absolute right-0 mt-2 w-72 rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 py-2 shadow-2xl z-50 text-xs" 
               style="display: none;">
            <button type="button" 
                    @click="printAnalyticsReport('current'); printMenuOpen = false" 
                    class="w-full text-left flex items-start gap-3 px-4 py-2.5 text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-slate-700/60 font-medium transition cursor-pointer">
              <span class="text-lg">🖨️</span>
              <div>
                <div class="font-bold text-gray-900 dark:text-white"><?= __('analytics.print_active_tab') ?></div>
                <div class="text-[11px] text-gray-500 dark:text-slate-400 mt-0.5"><?= __('analytics.print_active_tab_sub') ?></div>
              </div>
            </button>
            <button type="button" 
                    @click="printAnalyticsReport('all'); printMenuOpen = false" 
                    class="w-full text-left flex items-start gap-3 px-4 py-2.5 text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-slate-700/60 font-medium transition border-t border-gray-100 dark:border-slate-700/80 cursor-pointer">
              <span class="text-lg">📑</span>
              <div>
                <div class="font-bold text-gray-900 dark:text-white"><?= __('analytics.print_full_dossier') ?></div>
                <div class="text-[11px] text-gray-500 dark:text-slate-400 mt-0.5"><?= __('analytics.print_full_dossier_sub') ?></div>
              </div>
            </button>
          </div>
        </div>

        <!-- Export CSV Dropdown -->
        <div x-data="{ open: false }" class="relative">
          <button @click="open = !open" @click.outside="open = false" 
                  class="inline-flex items-center gap-2 rounded-xl bg-blue-600 hover:bg-blue-500 px-3.5 py-2 text-xs font-bold text-white shadow-md transition cursor-pointer">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
            </svg>
            <span><?= __('analytics.export_csv') ?></span>
            <svg class="h-3.5 w-3.5 opacity-80" viewBox="0 0 20 20" fill="currentColor">
              <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
            </svg>
          </button>

          <div x-show="open" x-transition class="absolute right-0 mt-2 w-56 rounded-2xl border border-gray-100 dark:border-slate-700 bg-white dark:bg-slate-800 py-2 shadow-2xl z-50 text-xs" style="display: none;">
            <a href="<?= url('analytics/export?type=workforce') ?>" class="flex items-center gap-2.5 px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-slate-700 font-medium transition">
              <span>👥</span>
              <span><?= __('analytics.export_workforce') ?></span>
            </a>
            <a href="<?= url('analytics/export?type=payroll') ?>" class="flex items-center gap-2.5 px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-slate-700 font-medium transition">
              <span>💳</span>
              <span><?= __('analytics.export_payroll') ?></span>
            </a>
            <a href="<?= url('analytics/export?type=leaves') ?>" class="flex items-center gap-2.5 px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-slate-700 font-medium transition">
              <span>🏖️</span>
              <span><?= __('analytics.export_leaves') ?></span>
            </a>
            <a href="<?= url('puantaj/export?year=' . date('Y') . '&month=' . date('n')) ?>" class="flex items-center gap-2.5 px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-slate-700 font-medium transition border-t border-gray-100 dark:border-slate-700">
              <span>📊</span>
              <span><?= __('analytics.export_puantaj') ?></span>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ════════════════════════════════════════════════════════════════════════ -->
  <!-- 2. OFFICIAL EXECUTIVE PRINT HEADER (PDF / Print Output Only) -->
  <!-- ════════════════════════════════════════════════════════════════════════ -->
  <div class="hidden print:block border-b-2 border-slate-900 pb-5 mb-6">
    <div class="flex items-center justify-between">
      <div class="flex items-center gap-4">
        <?php 
          $compInfo = Auth::company();
          $compLogo = company_logo_url($compInfo['logo'] ?? null);
          $compName = !empty($compInfo['name']) ? $compInfo['name'] : (defined('APP_NAME') ? APP_NAME : 'HR Management');
        ?>
        <?php if ($compLogo): ?>
          <img src="<?= e($compLogo) ?>" alt="Logo" class="h-12 w-auto max-w-[140px] object-contain">
        <?php else: ?>
          <div class="h-12 w-12 rounded-xl bg-blue-600 flex items-center justify-center text-white font-black text-xl">
            <?= mb_strtoupper(mb_substr($compName, 0, 2)) ?>
          </div>
        <?php endif; ?>
        <div>
          <h1 class="text-xl font-black text-slate-900 tracking-tight"><?= e($compName) ?></h1>
          <p class="text-xs font-bold text-blue-700 uppercase tracking-widest mt-0.5"><?= __('analytics.title') ?></p>
        </div>
      </div>
      <div class="text-right text-[11px] text-slate-600 space-y-0.5">
        <div class="font-bold text-slate-900">
          <span class="text-slate-400"><?= __('analytics.scope') ?>:</span> 
          <span x-text="activeTab === 'overview' ? '<?= addslashes(__('analytics.print_full_dossier')) ?>' : (activeTab.charAt(0).toUpperCase() + activeTab.slice(1))"></span>
        </div>
        <div><span class="text-slate-400"><?= __('general.date') ?>:</span> <?= date('d.m.Y H:i') ?></div>
        <div><span class="text-slate-400"><?= __('general.user') ?>:</span> <?= e(Auth::name()) ?> (<?= e(Auth::user()['email'] ?? 'Admin') ?>)</div>
        <div class="inline-block mt-1 px-2 py-0.5 rounded bg-slate-100 text-[10px] font-bold text-slate-700 border border-slate-200"><?= __('analytics.confidential') ?></div>
      </div>
    </div>
  </div>

  <!-- ════════════════════════════════════════════════════════════════════════ -->
  <!-- 3. EXECUTIVE 6-PILLAR KPI STAT CARDS (Refined, Modern & Clear) -->
  <!-- ════════════════════════════════════════════════════════════════════════ -->
  <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-3.5">
    
    <!-- KPI 1: Headcount -->
    <div class="bg-white dark:bg-slate-900 p-4 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group">
      <div class="flex items-center justify-between">
        <span class="text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider"><?= __('analytics.kpi_total_headcount') ?></span>
        <div class="h-8 w-8 rounded-xl bg-blue-50 dark:bg-blue-950/50 flex items-center justify-center text-blue-600 dark:text-blue-400 text-sm group-hover:scale-110 transition-transform">
          👥
        </div>
      </div>
      <div class="mt-2 text-2xl font-black text-slate-900 dark:text-white tracking-tight"><?= e($kpis['total_employees']) ?></div>
      <div class="mt-1 flex items-center gap-1.5 text-[11px] font-semibold text-emerald-600 dark:text-emerald-400">
        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
        <span><?= e($kpis['active_employees']) ?> <?= __('general.active') ?> (%<?= $activeRatio ?>)</span>
      </div>
    </div>

    <!-- KPI 2: Monthly Payroll -->
    <div class="bg-white dark:bg-slate-900 p-4 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group">
      <div class="flex items-center justify-between">
        <span class="text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider"><?= __('analytics.kpi_monthly_payroll') ?></span>
        <div class="h-8 w-8 rounded-xl bg-emerald-50 dark:bg-emerald-950/50 flex items-center justify-center text-emerald-600 dark:text-emerald-400 text-sm group-hover:scale-110 transition-transform">
          💰
        </div>
      </div>
      <div class="mt-2 text-2xl font-black text-emerald-600 dark:text-emerald-400 tracking-tight">
        <?= number_format($kpis['total_salary_cost'], 0, ',', '.') ?> ₺
      </div>
      <div class="mt-1 text-[11px] text-slate-500 dark:text-slate-400 truncate"><?= __('analytics.kpi_base_gross') ?></div>
    </div>

    <!-- KPI 3: Average Salary -->
    <div class="bg-white dark:bg-slate-900 p-4 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group">
      <div class="flex items-center justify-between">
        <span class="text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider"><?= __('analytics.kpi_avg_salary') ?></span>
        <div class="h-8 w-8 rounded-xl bg-indigo-50 dark:bg-indigo-950/50 flex items-center justify-center text-indigo-600 dark:text-indigo-400 text-sm group-hover:scale-110 transition-transform">
          💳
        </div>
      </div>
      <div class="mt-2 text-2xl font-black text-indigo-600 dark:text-indigo-400 tracking-tight">
        <?= number_format($kpis['avg_salary'], 0, ',', '.') ?> ₺
      </div>
      <div class="mt-1 text-[11px] text-slate-500 dark:text-slate-400 truncate"><?= __('analytics.kpi_per_employee') ?></div>
    </div>

    <!-- KPI 4: Approved Leaves -->
    <div class="bg-white dark:bg-slate-900 p-4 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group">
      <div class="flex items-center justify-between">
        <span class="text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider"><?= __('analytics.kpi_approved_leaves') ?></span>
        <div class="h-8 w-8 rounded-xl bg-amber-50 dark:bg-amber-950/50 flex items-center justify-center text-amber-600 dark:text-amber-400 text-sm group-hover:scale-110 transition-transform">
          🏖️
        </div>
      </div>
      <div class="mt-2 text-2xl font-black text-amber-600 dark:text-amber-400 tracking-tight">
        <?= e($kpis['total_leaves']) ?> <span class="text-xs font-semibold uppercase text-slate-400"><?= __('leaves.days') ?></span>
      </div>
      <div class="mt-1 text-[11px] text-slate-500 dark:text-slate-400 truncate"><?= __('analytics.kpi_annual_consumed') ?></div>
    </div>

    <!-- KPI 5: Turnover -->
    <div class="bg-white dark:bg-slate-900 p-4 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group">
      <div class="flex items-center justify-between">
        <span class="text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider"><?= __('analytics.kpi_turnover') ?></span>
        <div class="h-8 w-8 rounded-xl bg-rose-50 dark:bg-rose-950/50 flex items-center justify-center text-rose-600 dark:text-rose-400 text-sm group-hover:scale-110 transition-transform">
          📉
        </div>
      </div>
      <div class="mt-2 text-2xl font-black text-rose-600 dark:text-rose-400 tracking-tight">
        %<?= e($kpis['turnover_rate']) ?>
      </div>
      <div class="mt-1 flex items-center gap-1.5 text-[11px] text-slate-500 dark:text-slate-400 truncate">
        <span><?= __('analytics.kpi_terminated_staff', ['count' => e($stats['terminated'])]) ?></span>
      </div>
    </div>

    <!-- KPI 6: ATS Talent Pool -->
    <div class="bg-white dark:bg-slate-900 p-4 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group">
      <div class="flex items-center justify-between">
        <span class="text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider"><?= __('analytics.kpi_applicant_pool') ?></span>
        <div class="h-8 w-8 rounded-xl bg-purple-50 dark:bg-purple-950/50 flex items-center justify-center text-purple-600 dark:text-purple-400 text-sm group-hover:scale-110 transition-transform">
          🎯
        </div>
      </div>
      <div class="mt-2 text-2xl font-black text-purple-600 dark:text-purple-400 tracking-tight">
        <?= e($kpis['total_applicants']) ?>
      </div>
      <div class="mt-1 text-[11px] text-purple-600 dark:text-purple-400 font-semibold truncate">
        <?= $hiredCount ?> <?= __('recruitment.stage_hired') ?> (%<?= $conversionPct ?>)
      </div>
    </div>

  </div>

  <!-- ════════════════════════════════════════════════════════════════════════ -->
  <!-- 4. MODERN SEGMENTED REPORT TABS & DOSSIER SWITCHER -->
  <!-- ════════════════════════════════════════════════════════════════════════ -->
  <div class="p-1.5 bg-slate-100/90 dark:bg-slate-900/90 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-inner print:hidden flex flex-col md:flex-row md:items-center md:justify-between gap-2">
    
    <!-- 7 Interactive Section Tabs -->
    <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-7 gap-1.5 flex-1">
      
      <!-- 1. Executive Summary -->
      <button @click="toggleTab('overview')" 
              type="button"
              :class="activeTab === 'overview' && !dossierMode
                ? 'bg-blue-600 text-white shadow-md font-bold' 
                : 'bg-white/80 dark:bg-slate-800/80 text-slate-700 dark:text-slate-200 hover:bg-white dark:hover:bg-slate-700 border border-slate-200/60 dark:border-slate-700/60 font-semibold'"
              class="flex items-center justify-center gap-2 px-3 py-2.5 rounded-xl text-xs transition-all duration-150 cursor-pointer text-center group">
        <span class="text-base shrink-0 group-hover:scale-110 transition-transform">📊</span>
        <span class="leading-tight"><?= __('analytics.tab_overview') ?></span>
      </button>

      <!-- 2. Demographics & Headcount -->
      <button @click="toggleTab('demographics')" 
              type="button"
              :class="activeTab === 'demographics' && !dossierMode
                ? 'bg-blue-600 text-white shadow-md font-bold' 
                : 'bg-white/80 dark:bg-slate-800/80 text-slate-700 dark:text-slate-200 hover:bg-white dark:hover:bg-slate-700 border border-slate-200/60 dark:border-slate-700/60 font-semibold'"
              class="flex items-center justify-center gap-2 px-3 py-2.5 rounded-xl text-xs transition-all duration-150 cursor-pointer text-center group">
        <span class="text-base shrink-0 group-hover:scale-110 transition-transform">👥</span>
        <span class="leading-tight"><?= __('analytics.tab_demographics') ?></span>
      </button>

      <!-- 3. Payroll & Compensation -->
      <button @click="toggleTab('payroll')" 
              type="button"
              :class="activeTab === 'payroll' && !dossierMode
                ? 'bg-blue-600 text-white shadow-md font-bold' 
                : 'bg-white/80 dark:bg-slate-800/80 text-slate-700 dark:text-slate-200 hover:bg-white dark:hover:bg-slate-700 border border-slate-200/60 dark:border-slate-700/60 font-semibold'"
              class="flex items-center justify-center gap-2 px-3 py-2.5 rounded-xl text-xs transition-all duration-150 cursor-pointer text-center group">
        <span class="text-base shrink-0 group-hover:scale-110 transition-transform">💰</span>
        <span class="leading-tight"><?= __('analytics.tab_payroll') ?></span>
      </button>

      <!-- 4. Attendance & Punctuality -->
      <button @click="toggleTab('attendance')" 
              type="button"
              :class="activeTab === 'attendance' && !dossierMode
                ? 'bg-blue-600 text-white shadow-md font-bold' 
                : 'bg-white/80 dark:bg-slate-800/80 text-slate-700 dark:text-slate-200 hover:bg-white dark:hover:bg-slate-700 border border-slate-200/60 dark:border-slate-700/60 font-semibold'"
              class="flex items-center justify-center gap-2 px-3 py-2.5 rounded-xl text-xs transition-all duration-150 cursor-pointer text-center group">
        <span class="text-base shrink-0 group-hover:scale-110 transition-transform">⏱️</span>
        <span class="leading-tight"><?= __('analytics.tab_attendance') ?></span>
      </button>

      <!-- 5. Leave & Absence -->
      <button @click="toggleTab('leaves')" 
              type="button"
              :class="activeTab === 'leaves' && !dossierMode
                ? 'bg-blue-600 text-white shadow-md font-bold' 
                : 'bg-white/80 dark:bg-slate-800/80 text-slate-700 dark:text-slate-200 hover:bg-white dark:hover:bg-slate-700 border border-slate-200/60 dark:border-slate-700/60 font-semibold'"
              class="flex items-center justify-center gap-2 px-3 py-2.5 rounded-xl text-xs transition-all duration-150 cursor-pointer text-center group">
        <span class="text-base shrink-0 group-hover:scale-110 transition-transform">🏖️</span>
        <span class="leading-tight"><?= __('analytics.tab_leaves') ?></span>
      </button>

      <!-- 6. Performance & ATS -->
      <button @click="toggleTab('recruitment')" 
              type="button"
              :class="activeTab === 'recruitment' && !dossierMode
                ? 'bg-blue-600 text-white shadow-md font-bold' 
                : 'bg-white/80 dark:bg-slate-800/80 text-slate-700 dark:text-slate-200 hover:bg-white dark:hover:bg-slate-700 border border-slate-200/60 dark:border-slate-700/60 font-semibold'"
              class="flex items-center justify-center gap-2 px-3 py-2.5 rounded-xl text-xs transition-all duration-150 cursor-pointer text-center group">
        <span class="text-base shrink-0 group-hover:scale-110 transition-transform">🎯</span>
        <span class="leading-tight"><?= __('analytics.tab_recruitment') ?></span>
      </button>

      <!-- 7. Flight Risk & Retention (Peopleoma AI) -->
      <button @click="toggleTab('retention')" 
              type="button"
              :class="activeTab === 'retention' && !dossierMode
                ? 'bg-rose-600 text-white shadow-md font-bold' 
                : 'bg-white/80 dark:bg-slate-800/80 text-slate-700 dark:text-slate-200 hover:bg-white dark:hover:bg-slate-700 border border-slate-200/60 dark:border-slate-700/60 font-semibold'"
              class="flex items-center justify-center gap-2 px-3 py-2.5 rounded-xl text-xs transition-all duration-150 cursor-pointer text-center group">
        <span class="text-base shrink-0 group-hover:scale-110 transition-transform">🛡️</span>
        <span class="leading-tight"><?= __('analytics.tab_flight_risk') ?></span>
      </button>

    </div>

    <!-- Dossier View Mode Toggle Button -->
    <div class="shrink-0 flex items-center justify-end px-1">
      <button type="button" 
              @click="dossierMode = !dossierMode; if (dossierMode) activeTab = 'overview';"
              :class="dossierMode ? 'bg-indigo-600 text-white shadow-md font-bold' : 'bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-200 hover:text-indigo-600 font-semibold border border-slate-200 dark:border-slate-700'"
              class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs transition cursor-pointer"
              title="<?= __('analytics.view_mode_hint') ?>">
        <span class="text-sm">📑</span>
        <span><?= __('analytics.view_mode_dossier') ?></span>
      </button>
    </div>

  </div>

  <!-- ════════════════════════════════════════════════════════════════════════ -->
  <!-- 4.1 AUTOMATED EXECUTIVE HIGHLIGHTS (PEOPLEOMA AI ENGINE) -->
  <!-- ════════════════════════════════════════════════════════════════════════ -->
  <div x-show="dossierMode || activeTab === 'overview' || activeTab === 'retention'" class="space-y-4">
    
    <!-- Top Highlights Bar -->
    <div class="rounded-3xl bg-gradient-to-r from-indigo-900 via-slate-900 to-indigo-950 p-5 text-white shadow-md border border-indigo-800/50">
      <div class="flex items-center justify-between pb-3 border-b border-indigo-800/40">
        <div class="flex items-center gap-2.5">
          <span class="h-2.5 w-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
          <h2 class="text-xs font-bold uppercase tracking-wider text-indigo-200 flex items-center gap-2">
            <span>✨</span>
            <span><?= __('analytics.highlights_title') ?></span>
          </h2>
        </div>
        <span class="text-[11px] px-2.5 py-0.5 rounded-full bg-indigo-500/20 text-indigo-300 font-semibold border border-indigo-400/20">
          <?= __('analytics.powered_by_insights') ?>
        </span>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3.5 mt-3.5">
        <!-- 1. Flight Risk Alert -->
        <div class="p-3.5 rounded-2xl bg-slate-800/60 border border-slate-700/70 space-y-1">
          <div class="flex items-center justify-between text-xs font-bold text-rose-400">
            <span>🚨 <?= __('analytics.highlight_attrition_risk') ?></span>
            <span class="text-white font-mono"><?= (int)($flightRisk['high_count'] ?? 0) ?> <?= __('analytics.people') ?></span>
          </div>
          <p class="text-[11px] text-slate-300 leading-relaxed">
            <?= (int)($flightRisk['high_count'] ?? 0) > 0 
              ? __('analytics.highlight_attrition_risk_alert', [':count' => (string)($flightRisk['high_count'] ?? 0)])
              : __('analytics.highlight_attrition_risk_safe') ?>
          </p>
        </div>

        <!-- 2. Overtime & Workload Impact -->
        <div class="p-3.5 rounded-2xl bg-slate-800/60 border border-slate-700/70 space-y-1">
          <div class="flex items-center justify-between text-xs font-bold text-amber-400">
            <span>⏱️ <?= __('analytics.highlight_overtime') ?></span>
            <span class="text-white font-mono"><?= number_format((float)($overtimeStats['total_overtime_hours'] ?? 0), 1) ?>h</span>
          </div>
          <p class="text-[11px] text-slate-300 leading-relaxed">
            <?= __('analytics.highlight_overtime_cost_note', [
              ':cost' => number_format((float)($overtimeStats['est_overtime_cost'] ?? 0), 0, ',', '.') . ' ₺'
            ]) ?>
          </p>
        </div>

        <!-- 3. Retention Rate -->
        <div class="p-3.5 rounded-2xl bg-slate-800/60 border border-slate-700/70 space-y-1">
          <div class="flex items-center justify-between text-xs font-bold text-emerald-400">
            <span>🎯 <?= __('analytics.highlight_retention') ?></span>
            <span class="text-white font-mono">%<?= $retentionRatio ?></span>
          </div>
          <p class="text-[11px] text-slate-300 leading-relaxed">
            <?= __('analytics.highlight_retention_note', [':rate' => (string)$retentionRatio]) ?>
          </p>
        </div>

        <!-- 4. Punctuality Score -->
        <div class="p-3.5 rounded-2xl bg-slate-800/60 border border-slate-700/70 space-y-1">
          <div class="flex items-center justify-between text-xs font-bold text-cyan-400">
            <span>🚀 <?= __('analytics.highlight_punctuality') ?></span>
            <span class="text-white font-mono">%<?= $punctualityPct ?></span>
          </div>
          <p class="text-[11px] text-slate-300 leading-relaxed">
            <?= __('analytics.highlight_punctuality_note', [':pct' => (string)$punctualityPct]) ?>
          </p>
        </div>
      </div>
    </div>

    <!-- Peopleoma Flight Risk Prediction Section -->
    <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/80 dark:border-slate-800 p-6 shadow-sm space-y-5">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
          <h3 class="text-sm font-bold text-slate-900 dark:text-white flex items-center gap-2">
            <span>🛡️</span>
            <span><?= __('analytics.flight_risk_title') ?></span>
          </h3>
          <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5"><?= __('analytics.flight_risk_sub') ?></p>
        </div>

        <!-- Risk Distribution Pills -->
        <div class="flex items-center gap-2 text-xs">
          <span class="px-2.5 py-1 rounded-xl bg-rose-50 text-rose-700 dark:bg-rose-950/40 dark:text-rose-300 font-bold border border-rose-200 dark:border-rose-900">
            <?= __('analytics.risk_high') ?>: <?= (int)($flightRisk['high_count'] ?? 0) ?>
          </span>
          <span class="px-2.5 py-1 rounded-xl bg-amber-50 text-amber-700 dark:bg-amber-950/40 dark:text-amber-300 font-bold border border-amber-200 dark:border-amber-900">
            <?= __('analytics.risk_medium') ?>: <?= (int)($flightRisk['med_count'] ?? 0) ?>
          </span>
          <span class="px-2.5 py-1 rounded-xl bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300 font-bold border border-emerald-200 dark:border-emerald-900">
            <?= __('analytics.risk_low') ?>: <?= (int)($flightRisk['low_count'] ?? 0) ?>
          </span>
        </div>
      </div>

      <!-- Watchlist Table of High & Medium Risk Employees -->
      <?php if (!empty($flightRisk['high_risk_list'])): ?>
      <div class="overflow-x-auto rounded-2xl border border-slate-100 dark:border-slate-800">
        <table class="min-w-full divide-y divide-slate-100 dark:divide-slate-800 text-left text-xs">
          <thead class="bg-slate-50 dark:bg-slate-800/50 font-semibold uppercase text-slate-500 dark:text-slate-400">
            <tr>
              <th class="px-4 py-3"><?= __('analytics.col_employee') ?></th>
              <th class="px-4 py-3"><?= __('analytics.col_department_position') ?></th>
              <th class="px-4 py-3 text-center"><?= __('analytics.col_risk_score') ?></th>
              <th class="px-4 py-3"><?= __('analytics.col_primary_driver') ?></th>
              <th class="px-4 py-3 text-right"><?= __('analytics.col_rec_action') ?></th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
            <?php foreach ($flightRisk['high_risk_list'] as $hrEmp): ?>
            <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/30 transition">
              <td class="px-4 py-3">
                <div class="font-bold text-slate-900 dark:text-white"><?= e($hrEmp['first_name'] . ' ' . $hrEmp['last_name']) ?></div>
                <div class="text-[11px] text-slate-400 font-mono"><?= e($hrEmp['employee_code'] ?: '#'.$hrEmp['id']) ?></div>
              </td>
              <td class="px-4 py-3">
                <div class="font-semibold text-slate-800 dark:text-slate-200"><?= e($hrEmp['department_name']) ?></div>
                <div class="text-[11px] text-slate-400"><?= e($hrEmp['position_title']) ?></div>
              </td>
              <td class="px-4 py-3 text-center">
                <?php
                $rClass = $hrEmp['risk_level'] === 'high' 
                  ? 'bg-rose-100 text-rose-800 dark:bg-rose-950/60 dark:text-rose-300 border-rose-300 dark:border-rose-800'
                  : 'bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300 border-amber-300 dark:border-amber-800';
                ?>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold border <?= $rClass ?>">
                  %<?= $hrEmp['risk_score'] ?>
                </span>
              </td>
              <td class="px-4 py-3">
                <span class="text-xs text-slate-600 dark:text-slate-300 font-medium"><?= e($hrEmp['primary_driver']) ?></span>
              </td>
              <td class="px-4 py-3 text-right">
                <span class="inline-flex items-center px-2.5 py-1 rounded-xl text-xs font-semibold bg-indigo-50 dark:bg-indigo-950/40 text-indigo-700 dark:text-indigo-300 border border-indigo-200 dark:border-indigo-900/60">
                  <?= e($hrEmp['rec_action']) ?>
                </span>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php endif; ?>
    </div>

  </div>
  <div x-show="dossierMode || activeTab === 'overview' || activeTab === 'demographics'" class="space-y-6">
    
    <!-- Section Header & Executive Insight Banner -->
    <div class="rounded-2xl bg-blue-50/80 dark:bg-slate-900 border border-blue-200/80 dark:border-blue-900/60 p-4 flex flex-col md:flex-row md:items-center justify-between gap-4 shadow-sm">
      <div class="flex items-start gap-3">
        <span class="text-2xl mt-0.5">👥</span>
        <div>
          <h2 class="text-base font-bold text-slate-900 dark:text-white"><?= __('analytics.tab_demographics') ?></h2>
          <p class="text-xs text-slate-600 dark:text-slate-300 mt-0.5">
            <?= __('analytics.insight_demographics', [
              ':dept_count' => count($deptLabels),
              ':top_dept' => e($topDept),
              ':top_pct' => $topDeptPct,
              ':young_pct' => $under35Pct,
              ':young_count' => $under35Count
            ]) ?>
          </p>
        </div>
      </div>
      <a href="<?= url('analytics/export?type=workforce') ?>" class="inline-flex items-center gap-1.5 shrink-0 px-3 py-1.5 rounded-xl bg-white dark:bg-slate-800 text-blue-600 dark:text-blue-400 font-bold text-xs border border-blue-200 dark:border-slate-700 hover:bg-blue-50 transition print:hidden">
        <span><?= __('analytics.export_workforce') ?></span> &rarr;
      </a>
    </div>

    <!-- Department Headcount & Detailed Department Roster Table -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      
      <!-- Headcount by Department (Bar Chart) -->
      <div class="lg:col-span-2 bg-white dark:bg-slate-900 p-6 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm">
        <div class="flex items-center justify-between mb-4">
          <div>
            <h3 class="text-sm font-bold text-slate-900 dark:text-white"><?= __('analytics.chart_dept_headcount') ?></h3>
            <p class="text-xs text-slate-500 dark:text-slate-400"><?= __('analytics.chart_dept_sub') ?></p>
          </div>
          <span class="text-xs font-semibold text-blue-600 bg-blue-50 dark:bg-blue-950/40 px-2.5 py-1 rounded-lg">
            <?= count($deptLabels) ?> <?= __('general.departments') ?>
          </span>
        </div>
        <div class="h-64">
          <canvas id="chartDept"></canvas>
        </div>
      </div>

      <!-- Gender Breakdown (Donut Chart) -->
      <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-4">
            <div>
              <h3 class="text-sm font-bold text-slate-900 dark:text-white"><?= __('analytics.chart_gender') ?></h3>
              <p class="text-xs text-slate-500 dark:text-slate-400"><?= __('analytics.chart_gender_sub') ?></p>
            </div>
          </div>
          <div class="h-56">
            <canvas id="chartGender"></canvas>
          </div>
        </div>
        <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-800 grid grid-cols-2 gap-2 text-center text-xs">
          <?php foreach ($genderLabels as $idx => $gLabel): ?>
            <div class="p-2 rounded-xl bg-slate-50 dark:bg-slate-800/60">
              <span class="text-slate-500 dark:text-slate-400 block text-[11px]"><?= e($gLabel) ?></span>
              <span class="text-slate-900 dark:text-white text-base font-black"><?= e($genderCounts[$idx] ?? 0) ?></span>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

    </div>

    <!-- Age Groups, Seniority / Tenure & Employment Type -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      
      <!-- Age Pyramid -->
      <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm">
        <div class="flex items-center justify-between mb-4">
          <div>
            <h3 class="text-sm font-bold text-slate-900 dark:text-white"><?= __('analytics.chart_age_pyramid') ?></h3>
            <p class="text-xs text-slate-500 dark:text-slate-400"><?= __('analytics.chart_age_sub') ?></p>
          </div>
        </div>
        <div class="h-60">
          <canvas id="chartAge"></canvas>
        </div>
      </div>

      <!-- Seniority / Tenure Distribution -->
      <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm">
        <div class="flex items-center justify-between mb-4">
          <div>
            <h3 class="text-sm font-bold text-slate-900 dark:text-white"><?= __('analytics.chart_seniority') ?></h3>
            <p class="text-xs text-slate-500 dark:text-slate-400"><?= __('analytics.chart_seniority_sub') ?></p>
          </div>
        </div>
        <div class="h-60">
          <canvas id="chartTenure"></canvas>
        </div>
      </div>

      <!-- Employment Type -->
      <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm">
        <div class="flex items-center justify-between mb-4">
          <div>
            <h3 class="text-sm font-bold text-slate-900 dark:text-white"><?= __('analytics.chart_employment_type') ?></h3>
            <p class="text-xs text-slate-500 dark:text-slate-400"><?= __('analytics.chart_type_sub') ?></p>
          </div>
        </div>
        <div class="h-60">
          <canvas id="chartType"></canvas>
        </div>
      </div>

    </div>

  </div>

  <!-- ════════════════════════════════════════════════════════════════════════ -->
  <!-- 6. SECTION: PAYROLL & COMPENSATION ANALYTICS -->
  <!-- ════════════════════════════════════════════════════════════════════════ -->
  <div x-show="dossierMode || activeTab === 'overview' || activeTab === 'payroll'" class="space-y-6">
    
    <!-- Section Header & Executive Insight Banner -->
    <div class="rounded-2xl bg-emerald-50/80 dark:bg-slate-900 border border-emerald-200/80 dark:border-emerald-900/60 p-4 flex flex-col md:flex-row md:items-center justify-between gap-4 shadow-sm">
      <div class="flex items-start gap-3">
        <span class="text-2xl mt-0.5">💰</span>
        <div>
          <h2 class="text-base font-bold text-slate-900 dark:text-white"><?= __('analytics.tab_payroll') ?></h2>
          <p class="text-xs text-slate-600 dark:text-slate-300 mt-0.5">
            <?= __('analytics.insight_payroll', [
              ':gross' => number_format($latestGross, 0, ',', '.') . ' ₺',
              ':net' => number_format($latestNet, 0, ',', '.') . ' ₺',
              ':deductions' => number_format($latestDeduction, 0, ',', '.') . ' ₺'
            ]) ?>
          </p>
        </div>
      </div>
      <a href="<?= url('analytics/export?type=payroll') ?>" class="inline-flex items-center gap-1.5 shrink-0 px-3 py-1.5 rounded-xl bg-white dark:bg-slate-800 text-emerald-600 dark:text-emerald-400 font-bold text-xs border border-emerald-200 dark:border-slate-700 hover:bg-emerald-50 transition print:hidden">
        <span><?= __('analytics.export_payroll') ?></span> &rarr;
      </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      
      <!-- Monthly Payroll Trend (Last Periods) -->
      <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm">
        <div class="flex items-center justify-between mb-4">
          <div>
            <h3 class="text-sm font-bold text-slate-900 dark:text-white"><?= __('analytics.chart_payroll_trend') ?></h3>
            <p class="text-xs text-slate-500 dark:text-slate-400"><?= __('analytics.chart_payroll_sub') ?></p>
          </div>
          <span class="text-xs font-semibold text-emerald-600 bg-emerald-50 dark:bg-emerald-950/40 px-2 py-0.5 rounded">6 <?= __('attendance.month') ?? 'Ay' ?></span>
        </div>
        <div class="h-64">
          <canvas id="chartPayrollTrend"></canvas>
        </div>
      </div>

      <!-- Department Salary Budget & Load -->
      <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm">
        <div class="flex items-center justify-between mb-4">
          <div>
            <h3 class="text-sm font-bold text-slate-900 dark:text-white"><?= __('analytics.chart_dept_salary') ?></h3>
            <p class="text-xs text-slate-500 dark:text-slate-400"><?= __('analytics.chart_dept_sal_sub') ?></p>
          </div>
        </div>
        <div class="h-64">
          <canvas id="chartDeptSalary"></canvas>
        </div>
      </div>

    </div>

    <!-- Salary Bracket Distribution -->
    <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm">
      <div class="flex items-center justify-between mb-4">
        <div>
          <h3 class="text-sm font-bold text-slate-900 dark:text-white"><?= __('analytics.chart_salary_brackets') ?></h3>
          <p class="text-xs text-slate-500 dark:text-slate-400"><?= __('analytics.chart_bracket_sub') ?></p>
        </div>
        <span class="text-xs font-semibold text-indigo-600 bg-indigo-50 dark:bg-indigo-950/40 px-2.5 py-1 rounded-lg"><?= __('payroll.salary') ?></span>
      </div>
      <div class="h-56">
        <canvas id="chartSalaryBracket"></canvas>
      </div>
    </div>

  </div>

  <!-- ════════════════════════════════════════════════════════════════════════ -->
  <!-- 7. SECTION: ATTENDANCE & PDKS ANALYTICS -->
  <!-- ════════════════════════════════════════════════════════════════════════ -->
  <div x-show="dossierMode || activeTab === 'overview' || activeTab === 'attendance'" class="space-y-6">
    
    <!-- Section Header & Executive Insight Banner -->
    <div class="rounded-2xl bg-amber-50/80 dark:bg-slate-900 border border-amber-200/80 dark:border-amber-900/60 p-4 flex flex-col md:flex-row md:items-center justify-between gap-4 shadow-sm">
      <div class="flex items-start gap-3">
        <span class="text-2xl mt-0.5">⏱️</span>
        <div>
          <h2 class="text-base font-bold text-slate-900 dark:text-white"><?= __('analytics.tab_attendance') ?></h2>
          <p class="text-xs text-slate-600 dark:text-slate-300 mt-0.5">
            <?= __('analytics.insight_attendance', [
              ':pct' => $punctualityPct
            ]) ?>
          </p>
        </div>
      </div>
      <a href="<?= url('puantaj') ?>" class="inline-flex items-center gap-1.5 shrink-0 px-3 py-1.5 rounded-xl bg-white dark:bg-slate-800 text-amber-700 dark:text-amber-400 font-bold text-xs border border-amber-200 dark:border-slate-700 hover:bg-amber-50 transition print:hidden">
        <span><?= __('general.puantaj') ?></span> &rarr;
      </a>
    </div>

    <!-- Overtime & Undertime Cost Cockpit (Faz 4) -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
      <div class="p-4 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-xs">
        <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider"><?= __('analytics.kpi_total_overtime') ?></div>
        <div class="text-2xl font-black text-teal-600 dark:text-teal-400 mt-1">
          <?= number_format((float)($overtimeStats['total_overtime_hours'] ?? 0), 1) ?> <span class="text-xs font-normal"><?= __('analytics.hours_unit') ?></span>
        </div>
        <div class="text-[11px] text-slate-400 mt-0.5"><?= __('analytics.highlight_overtime') ?></div>
      </div>

      <div class="p-4 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-xs">
        <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider"><?= __('analytics.kpi_est_overtime_cost') ?></div>
        <div class="text-2xl font-black text-rose-600 dark:text-rose-400 mt-1">
          <?= number_format((float)($overtimeStats['est_overtime_cost'] ?? 0), 0, ',', '.') ?> ₺
        </div>
        <div class="text-[11px] text-slate-400 mt-0.5"><?= __('analytics.overtime_card_sub') ?></div>
      </div>

      <div class="p-4 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-xs">
        <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider"><?= __('analytics.kpi_total_undertime') ?></div>
        <div class="text-2xl font-black text-amber-600 dark:text-amber-400 mt-1">
          <?= number_format((float)($overtimeStats['total_undertime_hours'] ?? 0), 1) ?> <span class="text-xs font-normal"><?= __('analytics.hours_unit') ?></span>
        </div>
        <div class="text-[11px] text-slate-400 mt-0.5"><?= __('puantaj.undertime_hours') ?></div>
      </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      
      <!-- 14-Day Attendance Daily Trend -->
      <div class="lg:col-span-2 bg-white dark:bg-slate-900 p-6 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm">
        <div class="flex items-center justify-between mb-4">
          <div>
            <h3 class="text-sm font-bold text-slate-900 dark:text-white"><?= __('analytics.chart_att_trend') ?></h3>
            <p class="text-xs text-slate-500 dark:text-slate-400"><?= __('analytics.chart_att_sub') ?></p>
          </div>
          <span class="text-xs font-semibold text-emerald-600 bg-emerald-50 dark:bg-emerald-950/40 px-2.5 py-1 rounded-lg">14 <?= __('attendance.day') ?></span>
        </div>
        <div class="h-64">
          <canvas id="chartAttTrend"></canvas>
        </div>
      </div>

      <!-- Attendance Punctuality Status Donut -->
      <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-4">
            <div>
              <h3 class="text-sm font-bold text-slate-900 dark:text-white"><?= __('analytics.chart_punctuality') ?></h3>
              <p class="text-xs text-slate-500 dark:text-slate-400"><?= __('analytics.chart_punctuality_sub') ?></p>
            </div>
          </div>
          <div class="h-56">
            <canvas id="chartAttStatus"></canvas>
          </div>
        </div>
        <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-800 text-center text-xs text-slate-500">
          <span class="font-semibold text-slate-700 dark:text-slate-300"><?= __('attendance.qr_pdks') ?></span> &bull; 
          <span><?= $totalAttLogs ?> <?= __('attendance.records') ?></span>
        </div>
      </div>

    </div>

  </div>

  <!-- ════════════════════════════════════════════════════════════════════════ -->
  <!-- 8. SECTION: LEAVES & ABSENTEEISM -->
  <!-- ════════════════════════════════════════════════════════════════════════ -->
  <div x-show="dossierMode || activeTab === 'overview' || activeTab === 'leaves'" class="space-y-6">
    
    <!-- Section Header & Executive Insight Banner -->
    <div class="rounded-2xl bg-sky-50/80 dark:bg-slate-900 border border-sky-200/80 dark:border-sky-900/60 p-4 flex flex-col md:flex-row md:items-center justify-between gap-4 shadow-sm">
      <div class="flex items-start gap-3">
        <span class="text-2xl mt-0.5">🏖️</span>
        <div>
          <h2 class="text-base font-bold text-slate-900 dark:text-white"><?= __('analytics.tab_leaves') ?></h2>
          <p class="text-xs text-slate-600 dark:text-slate-300 mt-0.5">
            <?= __('analytics.insight_leaves', [
              ':year' => $selectedYear,
              ':total' => e($kpis['total_leaves']),
              ':avg' => $activeEmployees > 0 ? round((float)$kpis['total_leaves'] / $activeEmployees, 1) : 0
            ]) ?>
          </p>
        </div>
      </div>
      <a href="<?= url('analytics/export?type=leaves') ?>" class="inline-flex items-center gap-1.5 shrink-0 px-3 py-1.5 rounded-xl bg-white dark:bg-slate-800 text-sky-600 dark:text-sky-400 font-bold text-xs border border-sky-200 dark:border-slate-700 hover:bg-sky-50 transition print:hidden">
        <span><?= __('analytics.export_leaves') ?></span> &rarr;
      </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      
      <!-- Leave Types Donut -->
      <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm">
        <div class="flex items-center justify-between mb-4">
          <div>
            <h3 class="text-sm font-bold text-slate-900 dark:text-white"><?= __('analytics.chart_leave_types') ?></h3>
            <p class="text-xs text-slate-500 dark:text-slate-400"><?= __('analytics.chart_leave_sub') ?></p>
          </div>
          <span class="text-xs font-semibold text-sky-600 bg-sky-50 dark:bg-sky-950/40 px-2.5 py-1 rounded-lg"><?= __('analytics.category_distribution') ?></span>
        </div>
        <div class="h-64">
          <canvas id="chartLeaveTypes"></canvas>
        </div>
      </div>

      <!-- Monthly Seasonality Trend -->
      <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm">
        <div class="flex items-center justify-between mb-4">
          <div>
            <h3 class="text-sm font-bold text-slate-900 dark:text-white"><?= __('analytics.chart_leave_season', ['year' => e($selectedYear)]) ?></h3>
            <p class="text-xs text-slate-500 dark:text-slate-400"><?= __('analytics.chart_season_sub') ?></p>
          </div>
          <span class="text-xs font-semibold text-blue-600 bg-blue-50 dark:bg-blue-950/40 px-2.5 py-1 rounded-lg"><?= $selectedYear ?></span>
        </div>
        <div class="h-64">
          <canvas id="chartLeaveSeason"></canvas>
        </div>
      </div>

    </div>

  </div>

  <!-- ════════════════════════════════════════════════════════════════════════ -->
  <!-- 9. SECTION: PERFORMANCE & RECRUITMENT ATS -->
  <!-- ════════════════════════════════════════════════════════════════════════ -->
  <div x-show="dossierMode || activeTab === 'overview' || activeTab === 'recruitment'" class="space-y-6">
    
    <!-- Section Header & Executive Insight Banner -->
    <div class="rounded-2xl bg-purple-50/80 dark:bg-slate-900 border border-purple-200/80 dark:border-purple-900/60 p-4 flex flex-col md:flex-row md:items-center justify-between gap-4 shadow-sm">
      <div class="flex items-start gap-3">
        <span class="text-2xl mt-0.5">🎯</span>
        <div>
          <h2 class="text-base font-bold text-slate-900 dark:text-white"><?= __('analytics.tab_recruitment') ?></h2>
          <p class="text-xs text-slate-600 dark:text-slate-300 mt-0.5">
            <?= __('analytics.insight_performance_ats', [
              ':applicants' => $totalApplicants,
              ':hired' => $hiredCount,
              ':conversion' => $conversionPct
            ]) ?>
          </p>
        </div>
      </div>
      <a href="<?= url('recruitment') ?>" class="inline-flex items-center gap-1.5 shrink-0 px-3 py-1.5 rounded-xl bg-white dark:bg-slate-800 text-purple-600 dark:text-purple-400 font-bold text-xs border border-purple-200 dark:border-slate-700 hover:bg-purple-50 transition print:hidden">
        <span><?= __('general.recruitment') ?></span> &rarr;
      </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      
      <!-- ATS Funnel Horizontal Bar -->
      <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm">
        <div class="flex items-center justify-between mb-4">
          <div>
            <h3 class="text-sm font-bold text-slate-900 dark:text-white"><?= __('analytics.chart_ats_funnel') ?></h3>
            <p class="text-xs text-slate-500 dark:text-slate-400"><?= __('analytics.chart_ats_sub') ?></p>
          </div>
          <span class="text-xs font-semibold text-purple-600 bg-purple-50 dark:bg-purple-950/40 px-2.5 py-1 rounded-lg"><?= __('analytics.ats_pipeline') ?></span>
        </div>
        <div class="h-64">
          <canvas id="chartFunnel"></canvas>
        </div>
      </div>

      <!-- Department Average Performance Radar / Spider -->
      <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm">
        <div class="flex items-center justify-between mb-4">
          <div>
            <h3 class="text-sm font-bold text-slate-900 dark:text-white"><?= __('analytics.chart_perf_radar') ?></h3>
            <p class="text-xs text-slate-500 dark:text-slate-400"><?= __('analytics.chart_perf_sub') ?></p>
          </div>
          <span class="text-xs font-semibold text-amber-600 bg-amber-50 dark:bg-amber-950/40 px-2.5 py-1 rounded-lg"><?= __('analytics.radar_360') ?></span>
        </div>
        <div class="h-64">
          <canvas id="chartRadarPerf"></canvas>
        </div>
      </div>

    </div>

  </div>

</div>

<!-- ════════════════════════════════════════════════════════════════════════ -->
<!-- 10. PRINT STYLES & JAVASCRIPT PRINT CONTROLLER -->
<!-- ════════════════════════════════════════════════════════════════════════ -->
<style>
@media print {
  /* Ensure container and print elements are visible */
  #analytics-root {
    display: block !important;
    width: 100% !important;
  }
  .print\:block {
    display: block !important;
  }
  /* Chart sizing in print */
  .h-56, .h-60, .h-64, .h-72 {
    height: 220px !important;
    max-height: 220px !important;
    page-break-inside: avoid !important;
    break-inside: avoid !important;
  }
  canvas {
    max-width: 100% !important;
    max-height: 220px !important;
    page-break-inside: avoid !important;
    break-inside: avoid !important;
  }
}
</style>

<script>
let isPrintingReport = false;
let wasDarkTheme = false;

function printAnalyticsReport(scope) {
  if (isPrintingReport) return;
  isPrintingReport = true;

  const root = document.getElementById('analytics-root');
  if (root && window.Alpine) {
    try {
      const d = Alpine.$data(root);
      if (d) {
        if (scope === 'all') {
          d.dossierMode = true;
          d.activeTab = 'overview';
        }
      }
    } catch (e) {}
  }

  // If in dark mode, temporarily switch to light mode during printing for crisp output
  wasDarkTheme = document.documentElement.classList.contains('dark');
  if (wasDarkTheme) {
    document.documentElement.classList.remove('dark');
  }

  // Allow DOM to update activeTab and layout, resize charts synchronously
  setTimeout(function() {
    if (window.Chart && Chart.instances) {
      Object.values(Chart.instances).forEach(function(c) {
        try {
          c.resize();
          c.update('none');
        } catch (e) {}
      });
    }
    window.dispatchEvent(new Event('resize'));

    setTimeout(function() {
      window.print();
      isPrintingReport = false;
    }, 150);
  }, 100);
}

window.addEventListener('beforeprint', function() {
  wasDarkTheme = document.documentElement.classList.contains('dark');
  if (wasDarkTheme) {
    document.documentElement.classList.remove('dark');
  }
  if (window.Chart && Chart.instances) {
    Object.values(Chart.instances).forEach(function(c) {
      try {
        c.resize();
        c.update('none');
      } catch (e) {}
    });
  }
});

window.addEventListener('afterprint', function() {
  if (wasDarkTheme) {
    document.documentElement.classList.add('dark');
  }
  isPrintingReport = false;
});
</script>

<!-- ════════════════════════════════════════════════════════════════════════ -->
<!-- 11. CHART.JS VISUAL INITIALIZATIONS (Modern Color Palettes & Polish) -->
<!-- ════════════════════════════════════════════════════════════════════════ -->
<script>
document.addEventListener('DOMContentLoaded', function () {
  
  const isDark = document.documentElement.classList.contains('dark');
  const chartTextColor = isDark ? '#94a3b8' : '#64748b';
  const chartGridColor = isDark ? 'rgba(51, 65, 85, 0.4)' : 'rgba(148, 163, 184, 0.12)';

  if (window.Chart) {
    Chart.defaults.color = chartTextColor;
    Chart.defaults.font.family = "'Inter', sans-serif";
    Chart.defaults.font.size = 11;
  }

  const chartFont = {
    family: "'Inter', sans-serif",
    size: 11
  };
  const appLocale = '<?= Lang::getLocale() ?>';
  const numLocale = appLocale === 'tr' ? 'tr-TR' : (appLocale === 'de' ? 'de-DE' : (appLocale === 'fr' ? 'fr-FR' : 'en-US'));

  window.addEventListener('themechanged', function () {
    const isNowDark = document.documentElement.classList.contains('dark');
    const newTextColor = isNowDark ? '#94a3b8' : '#64748b';
    const newGridColor = isNowDark ? 'rgba(51, 65, 85, 0.4)' : 'rgba(148, 163, 184, 0.12)';
    if (window.Chart) {
      Chart.defaults.color = newTextColor;
      if (Chart.instances) {
        Object.values(Chart.instances).forEach(function (c) {
          try {
            if (c.options.scales) {
              if (c.options.scales.x) {
                if (c.options.scales.x.ticks) c.options.scales.x.ticks.color = newTextColor;
                if (c.options.scales.x.grid) c.options.scales.x.grid.color = newGridColor;
              }
              if (c.options.scales.y) {
                if (c.options.scales.y.ticks) c.options.scales.y.ticks.color = newTextColor;
                if (c.options.scales.y.grid) c.options.scales.y.grid.color = newGridColor;
              }
              if (c.options.scales.r) {
                if (c.options.scales.r.ticks) c.options.scales.r.ticks.color = newTextColor;
                if (c.options.scales.r.pointLabels) c.options.scales.r.pointLabels.color = newTextColor;
                if (c.options.scales.r.grid) c.options.scales.r.grid.color = newGridColor;
              }
            }
            c.update();
          } catch (e) {}
        });
      }
    }
  });

  // 1. Department Distribution Bar Chart
  const deptCtx = document.getElementById('chartDept');
  if (deptCtx) {
    new Chart(deptCtx, {
      type: 'bar',
      data: {
        labels: <?= json_encode($deptLabels) ?>,
        datasets: [{
          label: <?= json_encode(__('analytics.chart_dept_headcount')) ?>,
          data: <?= json_encode($deptCounts) ?>,
          backgroundColor: '#3B82F6',
          borderRadius: 8,
          barPercentage: 0.6
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false }
        },
        scales: {
          y: { 
            beginAtZero: true, 
            grid: { color: chartGridColor },
            ticks: { precision: 0, font: chartFont } 
          },
          x: { 
            grid: { display: false },
            ticks: { font: chartFont } 
          }
        }
      }
    });
  }

  // 2. Gender Donut Chart
  const genderCtx = document.getElementById('chartGender');
  if (genderCtx) {
    new Chart(genderCtx, {
      type: 'doughnut',
      data: {
        labels: <?= json_encode($genderLabels) ?>,
        datasets: [{
          data: <?= json_encode($genderCounts) ?>,
          backgroundColor: ['#EC4899', '#3B82F6', '#94A3B8'],
          borderWidth: 2,
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { position: 'bottom', labels: { font: chartFont, boxWidth: 12, padding: 12 } }
        },
        cutout: '65%'
      }
    });
  }

  // 3. Age Groups Bar Chart
  const ageCtx = document.getElementById('chartAge');
  if (ageCtx) {
    new Chart(ageCtx, {
      type: 'bar',
      data: {
        labels: <?= json_encode($ageLabels) ?>,
        datasets: [{
          label: <?= json_encode(__('general.count')) ?>,
          data: <?= json_encode($ageCounts) ?>,
          backgroundColor: ['#06B6D4', '#3B82F6', '#6366F1', '#8B5CF6', '#A855F7'],
          borderRadius: 8,
          barPercentage: 0.6
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
          y: { 
            beginAtZero: true, 
            grid: { color: chartGridColor },
            ticks: { precision: 0, font: chartFont } 
          },
          x: { 
            grid: { display: false },
            ticks: { font: chartFont } 
          }
        }
      }
    });
  }

  // 4. Seniority / Tenure Horizontal Bar
  const tenureCtx = document.getElementById('chartTenure');
  if (tenureCtx) {
    new Chart(tenureCtx, {
      type: 'bar',
      indexAxis: 'y',
      data: {
        labels: <?= json_encode($tenureLabels) ?>,
        datasets: [{
          label: <?= json_encode(__('general.count')) ?>,
          data: <?= json_encode($tenureCounts) ?>,
          backgroundColor: '#10B981',
          borderRadius: 6,
          barPercentage: 0.65
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
          x: { 
            beginAtZero: true, 
            grid: { color: chartGridColor },
            ticks: { precision: 0, font: chartFont } 
          },
          y: { 
            grid: { display: false },
            ticks: { font: chartFont } 
          }
        }
      }
    });
  }

  // 5. Employment Type Donut
  const typeCtx = document.getElementById('chartType');
  if (typeCtx) {
    new Chart(typeCtx, {
      type: 'doughnut',
      data: {
        labels: <?= json_encode($typeLabels) ?>,
        datasets: [{
          data: <?= json_encode($typeCounts) ?>,
          backgroundColor: ['#3B82F6', '#F59E0B', '#10B981', '#6366F1'],
          borderWidth: 2
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { position: 'bottom', labels: { font: chartFont, boxWidth: 12, padding: 12 } }
        },
        cutout: '60%'
      }
    });
  }

  // 6. Monthly Payroll Trend (Stacked Multi-Bar)
  const pTrendCtx = document.getElementById('chartPayrollTrend');
  if (pTrendCtx) {
    new Chart(pTrendCtx, {
      type: 'bar',
      data: {
        labels: <?= json_encode($payrollMonths) ?>,
        datasets: [
          {
            label: <?= json_encode(__('analytics.net_paid')) ?>,
            data: <?= json_encode($payrollNet) ?>,
            backgroundColor: '#10B981',
            borderRadius: 6,
            barPercentage: 0.55
          },
          {
            label: <?= json_encode(__('analytics.statutory_deductions')) ?>,
            data: <?= json_encode($payrollDeductions) ?>,
            backgroundColor: '#F59E0B',
            borderRadius: 6,
            barPercentage: 0.55
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { position: 'top', labels: { font: chartFont, boxWidth: 12 } },
          tooltip: {
            callbacks: {
              label: (ctx) => `${ctx.dataset.label}: ${new Intl.NumberFormat(numLocale).format(ctx.parsed.y)} ₺`
            }
          }
        },
        scales: {
          y: {
            beginAtZero: true,
            grid: { color: chartGridColor },
            ticks: {
              callback: (v) => new Intl.NumberFormat(numLocale, { notation: 'compact' }).format(v) + ' ₺',
              font: chartFont
            }
          },
          x: { 
            grid: { display: false },
            ticks: { font: chartFont } 
          }
        }
      }
    });
  }

  // 7. Department Salary Budget
  const deptSalCtx = document.getElementById('chartDeptSalary');
  if (deptSalCtx) {
    new Chart(deptSalCtx, {
      type: 'bar',
      data: {
        labels: <?= json_encode($deptLabels) ?>,
        datasets: [{
          label: <?= json_encode(__('analytics.chart_dept_salary')) ?>,
          data: <?= json_encode($deptTotalSalaries) ?>,
          backgroundColor: '#6366F1',
          borderRadius: 8,
          barPercentage: 0.6
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false },
          tooltip: {
            callbacks: {
              label: (ctx) => `${new Intl.NumberFormat(numLocale).format(ctx.parsed.y)} ₺`
            }
          }
        },
        scales: {
          y: {
            beginAtZero: true,
            grid: { color: chartGridColor },
            ticks: {
              callback: (v) => new Intl.NumberFormat(numLocale, { notation: 'compact' }).format(v) + ' ₺',
              font: chartFont
            }
          },
          x: { 
            grid: { display: false },
            ticks: { font: chartFont } 
          }
        }
      }
    });
  }

  // 8. Salary Brackets Bar
  const salBrackCtx = document.getElementById('chartSalaryBracket');
  if (salBrackCtx) {
    new Chart(salBrackCtx, {
      type: 'bar',
      data: {
        labels: <?= json_encode($salaryBracketLabels) ?>,
        datasets: [{
          label: <?= json_encode(__('employees.total_employees')) ?>,
          data: <?= json_encode($salaryBracketCounts) ?>,
          backgroundColor: '#8B5CF6',
          borderRadius: 8,
          barPercentage: 0.5
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
          y: { 
            beginAtZero: true, 
            grid: { color: chartGridColor },
            ticks: { precision: 0, font: chartFont } 
          },
          x: { 
            grid: { display: false },
            ticks: { font: chartFont } 
          }
        }
      }
    });
  }

  // 9. 14-Day Attendance Daily Trend (Smooth Line with area fill)
  const attTrendCtx = document.getElementById('chartAttTrend');
  if (attTrendCtx) {
    new Chart(attTrendCtx, {
      type: 'line',
      data: {
        labels: <?= json_encode($attTrendDates) ?>,
        datasets: [
          {
            label: <?= json_encode(__('analytics.total_present')) ?>,
            data: <?= json_encode($attTrendPresents) ?>,
            borderColor: '#10B981',
            backgroundColor: 'rgba(16, 185, 129, 0.15)',
            fill: true,
            tension: 0.35,
            pointRadius: 4,
            pointBackgroundColor: '#10B981'
          },
          {
            label: <?= json_encode(__('analytics.late_arrival')) ?>,
            data: <?= json_encode($attTrendLates) ?>,
            borderColor: '#F59E0B',
            backgroundColor: 'transparent',
            borderDash: [5, 5],
            tension: 0.35,
            pointRadius: 3,
            pointBackgroundColor: '#F59E0B'
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { position: 'top', labels: { font: chartFont, boxWidth: 12 } }
        },
        scales: {
          y: { 
            beginAtZero: true, 
            grid: { color: chartGridColor },
            ticks: { precision: 0, font: chartFont } 
          },
          x: { 
            grid: { display: false },
            ticks: { font: chartFont } 
          }
        }
      }
    });
  }

  // 10. Attendance Punctuality Donut
  const attStatusCtx = document.getElementById('chartAttStatus');
  if (attStatusCtx) {
    new Chart(attStatusCtx, {
      type: 'doughnut',
      data: {
        labels: <?= json_encode($attStatusLabels) ?>,
        datasets: [{
          data: <?= json_encode($attStatusCounts) ?>,
          backgroundColor: ['#10B981', '#F59E0B', '#EF4444', '#3B82F6'],
          borderWidth: 2
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { position: 'bottom', labels: { font: chartFont, boxWidth: 12, padding: 12 } }
        },
        cutout: '65%'
      }
    });
  }

  // 11. Leave Types Donut
  const leaveCtx = document.getElementById('chartLeaveTypes');
  if (leaveCtx) {
    new Chart(leaveCtx, {
      type: 'doughnut',
      data: {
        labels: <?= json_encode($leaveLabels) ?>,
        datasets: [{
          data: <?= json_encode($leaveDays) ?>,
          backgroundColor: ['#3B82F6', '#EF4444', '#10B981', '#F59E0B', '#8B5CF6'],
          borderWidth: 2
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { position: 'bottom', labels: { font: chartFont, boxWidth: 12, padding: 12 } }
        },
        cutout: '60%'
      }
    });
  }

  // 12. Monthly Leave Seasonality Bar
  const leaveSeasonCtx = document.getElementById('chartLeaveSeason');
  if (leaveSeasonCtx) {
    new Chart(leaveSeasonCtx, {
      type: 'bar',
      data: {
        labels: <?= json_encode($leaveTrendMonths) ?>,
        datasets: [{
          label: <?= json_encode(__('analytics.chart_leave_types')) ?>,
          data: <?= json_encode($leaveTrendDays) ?>,
          backgroundColor: '#0EA5E9',
          borderRadius: 6,
          barPercentage: 0.65
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
          y: { 
            beginAtZero: true, 
            grid: { color: chartGridColor },
            ticks: { precision: 0, font: chartFont } 
          },
          x: { 
            grid: { display: false },
            ticks: { font: chartFont } 
          }
        }
      }
    });
  }

  // 13. ATS Funnel (Horizontal Bar)
  const funnelCtx = document.getElementById('chartFunnel');
  if (funnelCtx) {
    new Chart(funnelCtx, {
      type: 'bar',
      indexAxis: 'y',
      data: {
        labels: <?= json_encode($funnelLabels) ?>,
        datasets: [{
          label: <?= json_encode(__('recruitment.applicants')) ?>,
          data: <?= json_encode($funnelCounts) ?>,
          backgroundColor: ['#3B82F6', '#6366F1', '#8B5CF6', '#EC4899', '#10B981', '#94A3B8'],
          borderRadius: 6,
          barPercentage: 0.7
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
          x: { 
            beginAtZero: true, 
            grid: { color: chartGridColor },
            ticks: { precision: 0, font: chartFont } 
          },
          y: { 
            grid: { display: false },
            ticks: { font: chartFont } 
          }
        }
      }
    });
  }

  // 14. Performance Radar Chart
  const radarCtx = document.getElementById('chartRadarPerf');
  if (radarCtx) {
    new Chart(radarCtx, {
      type: 'radar',
      data: {
        labels: <?= json_encode($radarDeptLabels) ?>,
        datasets: [{
          label: <?= json_encode(__('analytics.chart_perf_radar')) ?>,
          data: <?= json_encode($radarDeptScores) ?>,
          backgroundColor: 'rgba(245, 158, 11, 0.25)',
          borderColor: '#F59E0B',
          pointBackgroundColor: '#F59E0B',
          pointBorderColor: '#fff',
          pointHoverBackgroundColor: '#fff',
          pointHoverBorderColor: '#F59E0B'
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
          r: {
            beginAtZero: true,
            max: 100,
            grid: { color: chartGridColor },
            ticks: { stepSize: 20, font: chartFont }
          }
        },
        plugins: {
          legend: { position: 'top', labels: { font: chartFont, boxWidth: 12 } }
        }
      }
    });
  }

});
</script>
