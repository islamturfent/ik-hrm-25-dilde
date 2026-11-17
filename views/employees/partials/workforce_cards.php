<?php
/**
 * Workforce Directory Component (Matching User's Reference Screenshot)
 * Supports Grid & List view, branch/dept/designation filters, status tabs with counters,
 * export, import modal, quick password reset modal, quick lock/status toggle.
 *
 * Variables passed in:
 * - $employees (array of employee records)
 * - $branches (array of distinct branch strings)
 * - $departments (array of departments)
 * - $positions (array of positions)
 * - $statusCounts (array of counts: all, active, inactive, probation, terminated)
 * - $componentTitle (optional string, defaults to __('employees.title'))
 * - $componentSubtitle (optional string, defaults to __('employees.manage_employees_subtitle'))
 */

$componentTitle = $componentTitle ?? __('employees.title');
$componentSubtitle = $componentSubtitle ?? __('employees.manage_employees_subtitle');
$statusCounts = $statusCounts ?? [
    'all' => count($employees),
    'active' => count(array_filter($employees, fn($e) => ($e['status'] ?? '') === 'active')),
    'inactive' => count(array_filter($employees, fn($e) => ($e['status'] ?? '') === 'inactive')),
    'probation' => count(array_filter($employees, fn($e) => ($e['status'] ?? '') === 'probation')),
    'terminated' => count(array_filter($employees, fn($e) => ($e['status'] ?? '') === 'terminated')),
];

// JSON encode employees for Alpine.js dynamic filtering
$employeesJson = json_encode(array_map(function($e) {
    $code = !empty($e['employee_code']) ? $e['employee_code'] : ('EMP' . str_pad((string)$e['id'], 6, '0', STR_PAD_LEFT));
    return [
        'id'              => (int) $e['id'],
        'first_name'      => $e['first_name'] ?? '',
        'last_name'       => $e['last_name'] ?? '',
        'full_name'       => trim(($e['first_name'] ?? '') . ' ' . ($e['last_name'] ?? '')),
        'email'           => $e['email'] ?? '',
        'employee_code'   => $code,
        'branch'          => !empty($e['branch']) ? $e['branch'] : 'Main Office',
        'department_id'   => (int) ($e['department_id'] ?? 0),
        'department_name' => $e['department_name'] ?? '—',
        'position_id'     => (int) ($e['position_id'] ?? 0),
        'position_title'  => $e['position_title'] ?? '—',
        'hire_date'       => !empty($e['hire_date']) ? $e['hire_date'] : date('Y-m-d', strtotime($e['created_at'] ?? 'now')),
        'status'          => !empty($e['status']) ? $e['status'] : 'active',
        'photo'           => avatar_url($e['photo'] ?? null, trim(($e['first_name'] ?? '') . ' ' . ($e['last_name'] ?? ''))),
        'view_url'        => url('employees/' . $e['id']),
        'edit_url'        => url('employees/' . $e['id'] . '/edit'),
        'password_url'    => url('employees/' . $e['id'] . '/reset-password'),
        'toggle_url'      => url('employees/' . $e['id'] . '/toggle-status'),
        'delete_url'      => url('employees/' . $e['id'] . '/delete'),
    ];
}, $employees));
?>

<div x-data="{
  viewMode: 'grid',
  activeTab: 'all',
  search: '',
  branch: 'all',
  department: '0',
  designation: '0',
  passwordModalOpen: false,
  selectedEmpId: null,
  selectedEmpName: '',
  selectedEmpEmail: '',
  selectedEmpAction: '',
  importModalOpen: false,
  employees: <?= htmlspecialchars($employeesJson, ENT_QUOTES, 'UTF-8') ?>,

  matches(emp) {
    if (this.activeTab !== 'all' && emp.status !== this.activeTab) {
      return false;
    }
    if (this.search.trim() !== '') {
      const q = this.search.toLowerCase().trim();
      const name = emp.full_name.toLowerCase();
      const email = emp.email.toLowerCase();
      const code = emp.employee_code.toLowerCase();
      if (!name.includes(q) && !email.includes(q) && !code.includes(q)) {
        return false;
      }
    }
    if (this.branch !== 'all' && emp.branch !== this.branch) {
      return false;
    }
    if (this.department !== '0' && String(emp.department_id) !== String(this.department)) {
      return false;
    }
    if (this.designation !== '0' && String(emp.position_id) !== String(this.designation)) {
      return false;
    }
    return true;
  },

  get filteredCount() {
    return this.employees.filter(e => this.matches(e)).length;
  },

  openPasswordModal(emp) {
    this.selectedEmpId = emp.id;
    this.selectedEmpName = emp.full_name;
    this.selectedEmpEmail = emp.email;
    this.selectedEmpAction = emp.password_url;
    this.passwordModalOpen = true;
  },

  resetFilters() {
    this.search = '';
    this.branch = 'all';
    this.department = '0';
    this.designation = '0';
    this.activeTab = 'all';
  }
}" class="space-y-5">

  <!-- Top Header Row -->
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
      <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white flex items-center gap-3">
        <span><?= e($componentTitle) ?></span>
      </h1>
      <p class="text-sm text-gray-500 dark:text-slate-400 mt-0.5"><?= e($componentSubtitle) ?></p>
    </div>
    
    <!-- Action Buttons: Export, Import, + Add Employee -->
    <div class="flex items-center gap-2.5 flex-wrap">
      <?php if (Auth::isHR()): ?>
        <!-- Export -->
        <a href="<?= url('employees/export') ?>" 
           class="inline-flex items-center gap-2 rounded-xl bg-white dark:bg-slate-800/90 hover:bg-gray-50 dark:hover:bg-slate-700 text-gray-700 dark:text-slate-200 border border-gray-200 dark:border-slate-700/80 px-3.5 py-2 text-sm font-semibold shadow-xs transition">
          <svg class="h-4 w-4 text-gray-500 dark:text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
          </svg>
          <span><?= __('employees.export') ?></span>
        </a>

        <!-- Import -->
        <button type="button" @click="importModalOpen = true"
                class="inline-flex items-center gap-2 rounded-xl bg-white dark:bg-slate-800/90 hover:bg-gray-50 dark:hover:bg-slate-700 text-gray-700 dark:text-slate-200 border border-gray-200 dark:border-slate-700/80 px-3.5 py-2 text-sm font-semibold shadow-xs transition">
          <svg class="h-4 w-4 text-gray-500 dark:text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
          </svg>
          <span><?= __('employees.import') ?></span>
        </button>

        <!-- + Add Employee (Emerald Accent Button) -->
        <a href="<?= url('employees/create') ?>" 
           class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 active:bg-emerald-700 text-white px-4 py-2 text-sm font-semibold shadow-sm shadow-emerald-600/20 transition">
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
          </svg>
          <span><?= __('employees.add_employee') ?></span>
        </a>
      <?php endif; ?>
    </div>
  </div>

  <!-- Filter Bar (Deep Navy / Slate Rounded Container matching screenshot) -->
  <div class="rounded-2xl bg-white dark:bg-slate-900 border border-gray-200/90 dark:border-slate-800/90 p-3 sm:p-4 shadow-sm">
    <div class="flex flex-col lg:flex-row items-stretch lg:items-center gap-3">
      <!-- Search Input -->
      <div class="relative flex-1 min-w-[200px]">
        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-400 dark:text-slate-500">
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
          </svg>
        </div>
        <input type="text" x-model="search" placeholder="<?= __('general.search_placeholder') ?>..."
               class="w-full rounded-xl bg-gray-50 dark:bg-slate-950/70 border border-gray-200 dark:border-slate-800 text-gray-900 dark:text-slate-200 placeholder-gray-400 dark:placeholder-slate-500 pl-10 pr-4 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 transition">
      </div>

      <!-- All Branches Dropdown -->
      <div class="w-full sm:w-44">
        <select x-model="branch" 
                class="w-full rounded-xl bg-gray-50 dark:bg-slate-950/70 border border-gray-200 dark:border-slate-800 text-gray-700 dark:text-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 transition">
          <option value="all"><?= __('employees.all_branches') ?></option>
          <?php foreach ($branches as $br): ?>
            <option value="<?= e($br) ?>"><?= e($br) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <!-- All Departments Dropdown -->
      <div class="w-full sm:w-48">
        <select x-model="department" 
                class="w-full rounded-xl bg-gray-50 dark:bg-slate-950/70 border border-gray-200 dark:border-slate-800 text-gray-700 dark:text-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 transition">
          <option value="0"><?= __('general.all_departments') ?></option>
          <?php foreach ($departments as $dept): ?>
            <option value="<?= (int) $dept['id'] ?>"><?= e($dept['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <!-- All Designations Dropdown -->
      <div class="w-full sm:w-48">
        <select x-model="designation" 
                class="w-full rounded-xl bg-gray-50 dark:bg-slate-950/70 border border-gray-200 dark:border-slate-800 text-gray-700 dark:text-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 transition">
          <option value="0"><?= __('employees.all_designations') ?></option>
          <?php foreach ($positions as $pos): ?>
            <option value="<?= (int) $pos['id'] ?>"><?= e($pos['title']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <!-- Action buttons in filter bar -->
      <div class="flex items-center gap-2 shrink-0">
        <!-- Filters Reset / Toggle Button -->
        <button type="button" @click="resetFilters()" title="<?= __('employees.filters') ?>"
                class="inline-flex items-center gap-1.5 rounded-xl bg-gray-100 dark:bg-slate-800/80 hover:bg-gray-200 dark:hover:bg-slate-700 text-gray-700 dark:text-slate-300 border border-gray-200 dark:border-slate-700/80 px-3 py-2 text-sm font-medium transition">
          <svg class="h-4 w-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
          </svg>
          <span class="hidden sm:inline"><?= __('employees.filters') ?></span>
        </button>

        <!-- View Mode Switcher: List vs Grid (exact matching screenshot) -->
        <div class="inline-flex rounded-xl bg-gray-100 dark:bg-slate-950/80 p-0.5 border border-gray-200 dark:border-slate-800">
          <!-- List View Button -->
          <button type="button" @click="viewMode = 'list'" title="<?= __('employees.list_view') ?>"
                  class="rounded-lg p-1.5 transition"
                  :class="viewMode === 'list' ? 'bg-emerald-500 text-white shadow-xs' : 'text-gray-500 dark:text-slate-400 hover:text-gray-900 dark:hover:text-white'">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
          </button>

          <!-- Grid View Button (Active green in screenshot) -->
          <button type="button" @click="viewMode = 'grid'" title="<?= __('employees.grid_view') ?>"
                  class="rounded-lg p-1.5 transition"
                  :class="viewMode === 'grid' ? 'bg-emerald-500 text-white shadow-xs' : 'text-gray-500 dark:text-slate-400 hover:text-gray-900 dark:hover:text-white'">
            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
              <path d="M4 4h4v4H4V4zm6 0h4v4h-4V4zm6 0h4v4h-4V4zM4 10h4v4H4v-4zm6 0h4v4h-4v-4zm6 0h4v4h-4v-4zM4 16h4v4H4v-4zm6 0h4v4h-4v-4zm6 0h4v4h-4v-4z"/>
            </svg>
          </button>
        </div>
      </div>
    </div>

    <!-- Status Tabs with live counts (matching screenshot exactly) -->
    <div class="mt-4 pt-3 border-t border-gray-100 dark:border-slate-800 flex items-center gap-1 sm:gap-6 overflow-x-auto text-sm pb-1">
      <!-- All Tab -->
      <button type="button" @click="activeTab = 'all'"
              class="flex items-center gap-2 py-2 px-3 border-b-2 font-medium transition shrink-0"
              :class="activeTab === 'all' ? 'border-emerald-500 text-emerald-600 dark:text-emerald-400 font-bold' : 'border-transparent text-gray-500 dark:text-slate-400 hover:text-gray-900 dark:hover:text-slate-200'">
        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M4 4h4v4H4V4zm6 0h4v4h-4V4zm6 0h4v4h-4V4zM4 10h4v4H4v-4zm6 0h4v4h-4v-4zm6 0h4v4h-4v-4zM4 16h4v4H4v-4zm6 0h4v4h-4v-4zm6 0h4v4h-4v-4z"/></svg>
        <span><?= __('general.all') ?></span>
        <span class="px-2 py-0.5 rounded-full text-xs font-bold"
              :class="activeTab === 'all' ? 'bg-emerald-500 text-white' : 'bg-gray-100 dark:bg-slate-800 text-gray-600 dark:text-slate-400'">
          <?= (int) ($statusCounts['all'] ?? count($employees)) ?>
        </span>
      </button>

      <!-- Active Tab -->
      <button type="button" @click="activeTab = 'active'"
              class="flex items-center gap-2 py-2 px-3 border-b-2 font-medium transition shrink-0"
              :class="activeTab === 'active' ? 'border-emerald-500 text-emerald-600 dark:text-emerald-400 font-bold' : 'border-transparent text-gray-500 dark:text-slate-400 hover:text-gray-900 dark:hover:text-slate-200'">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <span><?= __('general.active') ?></span>
        <span class="text-xs text-gray-400 dark:text-slate-500">
          <?= (int) ($statusCounts['active'] ?? 0) ?>
        </span>
      </button>

      <!-- Inactive Tab -->
      <button type="button" @click="activeTab = 'inactive'"
              class="flex items-center gap-2 py-2 px-3 border-b-2 font-medium transition shrink-0"
              :class="activeTab === 'inactive' ? 'border-emerald-500 text-emerald-600 dark:text-emerald-400 font-bold' : 'border-transparent text-gray-500 dark:text-slate-400 hover:text-gray-900 dark:hover:text-slate-200'">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <span><?= __('general.inactive') ?></span>
        <span class="text-xs text-gray-400 dark:text-slate-500">
          <?= (int) ($statusCounts['inactive'] ?? 0) ?>
        </span>
      </button>

      <!-- Probation Tab -->
      <button type="button" @click="activeTab = 'probation'"
              class="flex items-center gap-2 py-2 px-3 border-b-2 font-medium transition shrink-0"
              :class="activeTab === 'probation' ? 'border-emerald-500 text-emerald-600 dark:text-emerald-400 font-bold' : 'border-transparent text-gray-500 dark:text-slate-400 hover:text-gray-900 dark:hover:text-slate-200'">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <span><?= __('employees.probation') ?></span>
        <span class="text-xs text-gray-400 dark:text-slate-500">
          <?= (int) ($statusCounts['probation'] ?? 0) ?>
        </span>
      </button>

      <!-- Terminated Tab -->
      <button type="button" @click="activeTab = 'terminated'"
              class="flex items-center gap-2 py-2 px-3 border-b-2 font-medium transition shrink-0"
              :class="activeTab === 'terminated' ? 'border-emerald-500 text-emerald-600 dark:text-emerald-400 font-bold' : 'border-transparent text-gray-500 dark:text-slate-400 hover:text-gray-900 dark:hover:text-slate-200'">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7a4 4 0 11-8 0 4 4 0 018 0zM9 14a6 6 0 00-6 6v1h12v-1a6 6 0 00-6-6zM21 12h-6"/></svg>
        <span><?= __('employees.terminated') ?></span>
        <span class="text-xs text-gray-400 dark:text-slate-500">
          <?= (int) ($statusCounts['terminated'] ?? 0) ?>
        </span>
      </button>
    </div>
  </div>

  <!-- Cards Grid View (Matching Image 2 Reference Exactly) -->
  <div x-show="viewMode === 'grid'" 
       class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 transition-all duration-200">
    <template x-for="emp in employees" :key="emp.id">
      <div x-show="matches(emp)" 
           x-transition:enter="transition ease-out duration-200"
           x-transition:enter-start="opacity-0 transform scale-95"
           x-transition:enter-end="opacity-100 transform scale-100"
           class="group relative rounded-2xl bg-white dark:bg-slate-900 border border-gray-200/90 dark:border-slate-800/90 p-5 flex flex-col justify-between shadow-xs hover:border-slate-400 dark:hover:border-slate-700 transition-all duration-200">
        
        <div>
          <!-- Top Row: Avatar on Left + Name & Email + Status Badge on Right -->
          <div class="flex items-center justify-between gap-3">
            <div class="flex items-center gap-3.5 min-w-0">
              <img :src="emp.photo" :alt="emp.full_name" 
                   class="h-11 w-11 shrink-0 rounded-full object-cover ring-2 ring-gray-100 dark:ring-slate-800">
              <div class="min-w-0">
                <a :href="emp.view_url" class="font-bold text-sm sm:text-base text-gray-900 dark:text-white hover:text-emerald-500 dark:hover:text-emerald-400 truncate block transition" x-text="emp.full_name"></a>
                <p class="text-xs text-gray-500 dark:text-slate-400 truncate mt-0.5" x-text="emp.email"></p>
              </div>
            </div>

            <!-- Status Pill Badge (Top Right) -->
            <span class="shrink-0 px-2.5 py-0.5 rounded-lg text-xs font-semibold capitalize border"
                  :class="{
                    'bg-emerald-50 dark:bg-emerald-950/70 text-emerald-600 dark:text-emerald-400 border-emerald-200 dark:border-emerald-800/60': emp.status === 'active',
                    'bg-gray-100 dark:bg-slate-800 text-gray-600 dark:text-slate-400 border-gray-200 dark:border-slate-700': emp.status === 'inactive',
                    'bg-amber-50 dark:bg-amber-950/70 text-amber-600 dark:text-amber-400 border-amber-200 dark:border-amber-800/60': emp.status === 'probation',
                    'bg-rose-50 dark:bg-rose-950/70 text-rose-600 dark:text-rose-400 border-rose-200 dark:border-rose-800/60': emp.status === 'terminated'
                  }"
                  x-text="emp.status">
            </span>
          </div>

          <!-- Card Details: Left-aligned Key: Value rows matching Image 2 exactly -->
          <div class="mt-4 space-y-1.5 text-xs">
            <div class="flex items-baseline gap-1.5">
              <span class="text-gray-500 dark:text-slate-400 font-semibold"><?= __('employees.employee_id') ?>:</span>
              <span class="text-gray-800 dark:text-slate-300 font-medium" x-text="emp.employee_code"></span>
            </div>
            <div class="flex items-baseline gap-1.5">
              <span class="text-gray-500 dark:text-slate-400 font-semibold"><?= __('employees.branch') ?>:</span>
              <span class="text-gray-800 dark:text-slate-300 font-medium" x-text="emp.branch"></span>
            </div>
            <div class="flex items-baseline gap-1.5">
              <span class="text-gray-500 dark:text-slate-400 font-semibold"><?= __('employees.department') ?>:</span>
              <span class="text-gray-800 dark:text-slate-300 font-medium" x-text="emp.department_name"></span>
            </div>
            <div class="flex items-baseline gap-1.5">
              <span class="text-gray-500 dark:text-slate-400 font-semibold"><?= __('employees.designation') ?>:</span>
              <span class="text-gray-800 dark:text-slate-300 font-medium" x-text="emp.position_title"></span>
            </div>
          </div>
        </div>

        <!-- Card Footer: Hire Date on Left + 5 Action Icons on Right (Matching Image 2) -->
        <div class="mt-5 pt-3 border-t border-gray-100 dark:border-slate-800/80 flex items-center justify-between text-xs">
          <!-- Hire Date -->
          <div class="flex items-center gap-1.5 text-gray-500 dark:text-slate-400">
            <svg class="h-4 w-4 text-gray-400 dark:text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <span class="font-medium" x-text="emp.hire_date"></span>
          </div>

          <!-- Quick Action Buttons: 👁️ ✏️ 🔑 🔒 🗑️ -->
          <div class="flex items-center gap-2">
            <!-- 👁️ View -->
            <a :href="emp.view_url" title="<?= __('general.view') ?>"
               class="p-1 text-gray-400 dark:text-slate-400 hover:text-gray-700 dark:hover:text-white transition">
              <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
              </svg>
            </a>

            <?php if (Auth::isHR()): ?>
              <!-- ✏️ Edit -->
              <a :href="emp.edit_url" title="<?= __('general.edit') ?>"
                 class="p-1 text-gray-400 dark:text-slate-400 hover:text-blue-500 transition">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
              </a>

              <!-- 🔑 Password / Account Key Modal -->
              <button type="button" @click="openPasswordModal(emp)" title="<?= __('employees.quick_password_reset') ?>"
                      class="p-1 text-gray-400 dark:text-slate-400 hover:text-amber-500 transition">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                </svg>
              </button>

              <!-- 🔒 Lock / Toggle Status -->
              <form method="POST" :action="emp.toggle_url" class="inline" onsubmit="return confirm('<?= __('employees.confirm_toggle_status') ?>')">
                <?= csrf_field() ?>
                <button type="submit" title="<?= __('employees.toggle_status') ?>"
                        class="p-1 text-gray-400 dark:text-slate-400 hover:text-emerald-500 transition">
                  <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                  </svg>
                </button>
              </form>

              <!-- 🗑️ Delete -->
              <form method="POST" :action="emp.delete_url" class="inline" onsubmit="return confirm('<?= __('employees.confirm_delete_employee') ?>')">
                <?= csrf_field() ?>
                <button type="submit" title="<?= __('general.delete') ?>"
                        class="p-1 text-gray-400 dark:text-slate-400 hover:text-rose-500 transition">
                  <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                  </svg>
                </button>
              </form>
            <?php endif; ?>
          </div>
        </div>

      </div>
    </template>
  </div>

  <!-- List View (Compact Table for Users Preferring Grid/List Switching) -->
  <div x-show="viewMode === 'list'" 
       class="overflow-hidden rounded-2xl bg-white dark:bg-slate-900 border border-gray-200/90 dark:border-slate-800 shadow-xs">
    <div class="overflow-x-auto">
      <table class="min-w-full divide-y divide-gray-200 dark:divide-slate-800 text-left text-sm">
        <thead class="bg-gray-50/80 dark:bg-slate-950/60 text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-slate-400">
          <tr>
            <th class="py-3.5 pl-6 pr-3"><?= __('employees.full_name') ?></th>
            <th class="px-3 py-3.5"><?= __('employees.employee_id') ?></th>
            <th class="px-3 py-3.5"><?= __('employees.branch') ?></th>
            <th class="px-3 py-3.5"><?= __('employees.department') ?></th>
            <th class="px-3 py-3.5"><?= __('employees.designation') ?></th>
            <th class="px-3 py-3.5"><?= __('employees.hire_date') ?></th>
            <th class="px-3 py-3.5"><?= __('general.status') ?></th>
            <th class="relative py-3.5 pl-3 pr-6 text-right"><?= __('general.actions') ?></th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-slate-800/80 text-gray-700 dark:text-slate-300">
          <template x-for="emp in employees" :key="'tbl-' + emp.id">
            <tr x-show="matches(emp)" class="hover:bg-gray-50/70 dark:hover:bg-slate-800/50 transition">
              <td class="whitespace-nowrap py-3.5 pl-6 pr-3">
                <div class="flex items-center gap-3">
                  <img :src="emp.photo" :alt="emp.full_name" class="h-9 w-9 shrink-0 rounded-full object-cover">
                  <div>
                    <a :href="emp.view_url" class="font-bold text-gray-900 dark:text-white hover:text-emerald-500 block truncate" x-text="emp.full_name"></a>
                    <span class="text-xs text-gray-400 dark:text-slate-500" x-text="emp.email"></span>
                  </div>
                </div>
              </td>
              <td class="whitespace-nowrap px-3 py-3.5 font-medium text-xs text-gray-600 dark:text-slate-300" x-text="emp.employee_code"></td>
              <td class="whitespace-nowrap px-3 py-3.5 text-xs text-gray-600 dark:text-slate-300" x-text="emp.branch"></td>
              <td class="whitespace-nowrap px-3 py-3.5 text-xs text-gray-600 dark:text-slate-300" x-text="emp.department_name"></td>
              <td class="whitespace-nowrap px-3 py-3.5 text-xs text-gray-600 dark:text-slate-300" x-text="emp.position_title"></td>
              <td class="whitespace-nowrap px-3 py-3.5 text-xs text-gray-500 dark:text-slate-400" x-text="emp.hire_date"></td>
              <td class="whitespace-nowrap px-3 py-3.5">
                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold capitalize border"
                      :class="{
                        'bg-emerald-50 dark:bg-emerald-950/70 text-emerald-600 dark:text-emerald-400 border-emerald-200 dark:border-emerald-800/60': emp.status === 'active',
                        'bg-gray-100 dark:bg-slate-800 text-gray-600 dark:text-slate-400 border-gray-200 dark:border-slate-700': emp.status === 'inactive',
                        'bg-amber-50 dark:bg-amber-950/70 text-amber-600 dark:text-amber-400 border-amber-200 dark:border-amber-800/60': emp.status === 'probation',
                        'bg-rose-50 dark:bg-rose-950/70 text-rose-600 dark:text-rose-400 border-rose-200 dark:border-rose-800/60': emp.status === 'terminated'
                      }"
                      x-text="emp.status">
                </span>
              </td>
              <td class="whitespace-nowrap py-3.5 pl-3 pr-6 text-right text-xs">
                <div class="flex items-center justify-end gap-1">
                  <a :href="emp.view_url" class="p-1.5 text-gray-400 hover:text-emerald-500 rounded-lg transition" title="<?= __('general.view') ?>">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                  </a>
                  <?php if (Auth::isHR()): ?>
                    <a :href="emp.edit_url" class="p-1.5 text-gray-400 hover:text-blue-500 rounded-lg transition" title="<?= __('general.edit') ?>">
                      <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    </a>
                    <button type="button" @click="openPasswordModal(emp)" class="p-1.5 text-gray-400 hover:text-amber-500 rounded-lg transition" title="<?= __('employees.quick_password_reset') ?>">
                      <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                    </button>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
          </template>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Empty state if no results matching filters -->
  <div x-show="filteredCount === 0" 
       class="rounded-2xl bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 p-12 text-center">
    <div class="flex flex-col items-center justify-center gap-2">
      <span class="text-3xl opacity-60">👥</span>
      <p class="text-sm font-semibold text-gray-700 dark:text-slate-300"><?= __('employees.no_matching') ?></p>
      <button type="button" @click="resetFilters()" 
              class="mt-2 text-xs font-semibold text-emerald-600 dark:text-emerald-400 hover:underline">
        <?= __('employees.filters') ?> &rarr;
      </button>
    </div>
  </div>

  <!-- Quick Password Reset Modal -->
  <div x-show="passwordModalOpen" 
       x-transition:enter="transition ease-out duration-200"
       x-transition:enter-start="opacity-0"
       x-transition:enter-end="opacity-100"
       x-transition:leave="transition ease-in duration-150"
       x-transition:leave-start="opacity-100"
       x-transition:leave-end="opacity-0"
       class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/70 backdrop-blur-xs" 
       style="display: none;" 
       @keydown.escape.window="passwordModalOpen = false">
    <div class="relative w-full max-w-md rounded-2xl bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 p-6 shadow-xl"
         @click.away="passwordModalOpen = false">
      <div class="flex items-center justify-between pb-3 border-b border-gray-100 dark:border-slate-800">
        <h3 class="text-base font-bold text-gray-900 dark:text-white flex items-center gap-2">
          <span>🔑</span>
          <span><?= __('employees.quick_password_reset') ?></span>
        </h3>
        <button type="button" @click="passwordModalOpen = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-slate-300">
          <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
      </div>

      <form method="POST" :action="selectedEmpAction" class="mt-4 space-y-4">
        <?= csrf_field() ?>
        <div>
          <p class="text-xs text-gray-500 dark:text-slate-400"><?= __('employees.full_name') ?>:</p>
          <p class="text-sm font-bold text-gray-900 dark:text-white" x-text="selectedEmpName"></p>
          <p class="text-xs text-gray-400 dark:text-slate-500" x-text="selectedEmpEmail"></p>
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1.5"><?= __('employees.new_password') ?></label>
          <input type="text" name="password" required minlength="6" placeholder="<?= __('employees.min_characters_placeholder') ?>"
                 class="w-full rounded-xl bg-gray-50 dark:bg-slate-950 border border-gray-200 dark:border-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
        </div>

        <div class="flex items-center justify-end gap-2.5 pt-2">
          <button type="button" @click="passwordModalOpen = false"
                  class="rounded-xl px-4 py-2 text-xs font-semibold text-gray-600 dark:text-slate-400 hover:bg-gray-100 dark:hover:bg-slate-800 transition">
            <?= __('general.cancel') ?>
          </button>
          <button type="submit"
                  class="rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white px-4 py-2 text-xs font-semibold shadow-xs transition">
            <?= __('employees.quick_password_reset') ?>
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Import CSV Modal -->
  <div x-show="importModalOpen" 
       x-transition:enter="transition ease-out duration-200"
       x-transition:enter-start="opacity-0"
       x-transition:enter-end="opacity-100"
       x-transition:leave="transition ease-in duration-150"
       x-transition:leave-start="opacity-100"
       x-transition:leave-end="opacity-0"
       class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/70 backdrop-blur-xs" 
       style="display: none;" 
       @keydown.escape.window="importModalOpen = false">
    <div class="relative w-full max-w-lg rounded-2xl bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 p-6 shadow-xl"
         @click.away="importModalOpen = false">
      <div class="flex items-center justify-between pb-3 border-b border-gray-100 dark:border-slate-800">
        <h3 class="text-base font-bold text-gray-900 dark:text-white flex items-center gap-2">
          <span>📥</span>
          <span><?= __('employees.import_employees') ?></span>
        </h3>
        <button type="button" @click="importModalOpen = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-slate-300">
          <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
      </div>

      <form method="POST" action="<?= url('employees/import') ?>" enctype="multipart/form-data" class="mt-4 space-y-4">
        <?= csrf_field() ?>
        
        <p class="text-xs text-gray-600 dark:text-slate-400">
          <?= __('employees.import_csv_desc') ?>
        </p>

        <div class="p-4 rounded-xl border border-dashed border-gray-300 dark:border-slate-700 bg-gray-50/50 dark:bg-slate-950/50 text-center">
          <svg class="mx-auto h-8 w-8 text-gray-400 dark:text-slate-500 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
          </svg>
          <input type="file" name="csv_file" accept=".csv" required class="text-xs text-gray-600 dark:text-slate-400 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-600 file:text-white hover:file:bg-emerald-500">
        </div>

        <div class="flex items-center justify-between pt-2">
          <a href="<?= url('employees/sample-csv') ?>" class="text-xs text-emerald-600 dark:text-emerald-400 font-semibold hover:underline flex items-center gap-1">
            <span>📄</span>
            <span><?= __('employees.download_sample_csv') ?></span>
          </a>

          <div class="flex items-center gap-2">
            <button type="button" @click="importModalOpen = false"
                    class="rounded-xl px-4 py-2 text-xs font-semibold text-gray-600 dark:text-slate-400 hover:bg-gray-100 dark:hover:bg-slate-800 transition">
              <?= __('general.cancel') ?>
            </button>
            <button type="submit"
                    class="rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white px-4 py-2 text-xs font-semibold shadow-xs transition">
              <?= __('employees.upload_file') ?>
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>

</div>
