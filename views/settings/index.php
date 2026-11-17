<?php
/**
 * System Settings View
 */
$tab = $activeTab ?? 'company';
$companyLogoUrl = company_logo_url($company['logo'] ?? null);
$companyFaviconUrl = !empty($company['favicon']) ? company_favicon_url($company['favicon']) : '';
$workingDaysArray = explode(',', (string) ($settings['working_days'] ?? '1,2,3,4,5'));
$halfWorkingDaysArray = array_filter(explode(',', (string) ($settings['half_working_days'] ?? '')));
?>

<div class="space-y-6" x-data="{ 
  tab: '<?= e($tab) ?>',
  logoPreview: '<?= e($companyLogoUrl ?? '') ?>',
  faviconPreview: '<?= e($companyFaviconUrl ?? '') ?>',
  handleLogoChange(event) {
    const file = event.target.files[0];
    if (file) {
      this.logoPreview = URL.createObjectURL(file);
    }
  },
  handleFaviconChange(event) {
    const file = event.target.files[0];
    if (file) {
      this.faviconPreview = URL.createObjectURL(file);
    }
  },

  // Leave Type Edit Modal
  editLeaveModalOpen: false,
  editingLeave: { id: 0, name: '', days_per_year: 14, carry_over_days: 0, is_paid: 1, requires_approval: 1, color: '#3B82F6' },
  openEditLeave(lt) {
    this.editingLeave = {
      id: lt.id,
      name: lt.name,
      days_per_year: lt.days_per_year,
      carry_over_days: lt.carry_over_days,
      is_paid: lt.is_paid == 1 ? 1 : 0,
      requires_approval: lt.requires_approval == 1 ? 1 : 0,
      color: lt.color || '#3B82F6'
    };
    this.editLeaveModalOpen = true;
  },

  // Role Management Modals
  createRoleModalOpen: false,
  editRoleModalOpen: false,
  newRolePermissions: ['dashboard', 'employees', 'leaves', 'attendance'],
  editingRole: { id: 0, slug: '', name: '', description: '', color: 'blue', is_system: 0, permissions: [] },
  openEditRole(r) {
    let perms = [];
    try {
      perms = typeof r.permissions === 'string' ? JSON.parse(r.permissions) : (r.permissions || []);
    } catch(e) {
      perms = [];
    }
    this.editingRole = {
      id: r.id,
      slug: r.slug,
      name: r.name,
      description: r.description || '',
      color: r.color || 'blue',
      is_system: r.is_system == 1 ? 1 : 0,
      permissions: perms
    };
    this.editRoleModalOpen = true;
  },
  toggleEditRolePerm(perm) {
    if (this.editingRole.permissions.includes(perm)) {
      this.editingRole.permissions = this.editingRole.permissions.filter(p => p !== perm);
    } else {
      this.editingRole.permissions.push(perm);
    }
  },
  hasEditRolePerm(perm) {
    return this.editingRole.permissions.includes('*') || this.editingRole.permissions.includes(perm);
  },
  selectAllEditPerms(allPerms) {
    this.editingRole.permissions = [...allPerms];
  },
  deselectAllEditPerms() {
    this.editingRole.permissions = [];
  },
  toggleNewRolePerm(perm) {
    if (this.newRolePermissions.includes(perm)) {
      this.newRolePermissions = this.newRolePermissions.filter(p => p !== perm);
    } else {
      this.newRolePermissions.push(perm);
    }
  },
  hasNewRolePerm(perm) {
    return this.newRolePermissions.includes('*') || this.newRolePermissions.includes(perm);
  },
  selectAllNewPerms(allPerms) {
    this.newRolePermissions = [...allPerms];
  },
  deselectAllNewPerms() {
    this.newRolePermissions = [];
  },
  init() {
    const urlParams = new URLSearchParams(window.location.search);
    const urlTab = urlParams.get('tab');
    if (urlTab && ['company', 'work', 'leaves', 'payroll'].includes(urlTab)) {
      this.tab = urlTab;
    }
    this.$watch('tab', (val) => {
      try {
        const url = new URL(window.location.href);
        url.searchParams.set('tab', val);
        window.history.replaceState({}, '', url.toString());
      } catch(e) {}
    });
  }
}">
  <!-- Page Header -->
  <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm">
    <div class="flex items-center gap-4">
      <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400">
        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
        </svg>
      </div>
      <div>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= __('settings.title') ?></h1>
        <p class="text-xs sm:text-sm text-gray-500 dark:text-slate-400 mt-0.5"><?= __('settings.subtitle') ?></p>
      </div>
    </div>

    <!-- Quick action: SQL backup -->
    <?php if (Auth::isAdmin()): ?>
    <a href="<?= url('settings/backup') ?>" class="inline-flex items-center gap-2 rounded-xl bg-slate-100 dark:bg-slate-800 px-4 py-2.5 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 transition">
      <svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
      </svg>
      <span><?= __('settings.download_backup') ?></span>
    </a>
    <?php endif; ?>
  </div>

  <!-- Navigation Tabs: Modern Responsive Grid (No horizontal scroll, full captions without ...) -->
  <div class="p-1.5 bg-slate-100/90 dark:bg-slate-900/90 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-inner print:hidden">
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
      
      <!-- 1. Company & Brand -->
      <button @click="tab = 'company'" 
              type="button"
              :class="tab === 'company' 
                ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/25 ring-2 ring-blue-500/40 font-bold' 
                : 'bg-white dark:bg-slate-800/80 text-gray-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700 border border-slate-200/80 dark:border-slate-700/80 hover:text-blue-600 dark:hover:text-blue-400 font-semibold'"
              class="flex items-center justify-center gap-2 px-3 py-3 rounded-xl text-xs transition-all duration-150 cursor-pointer text-center group">
        <span class="text-base shrink-0 group-hover:scale-110 transition-transform">🏢</span>
        <span class="leading-tight"><?= __('settings.tab_company') ?></span>
      </button>

      <!-- 2. Work & Attendance -->
      <button @click="tab = 'work'" 
              type="button"
              :class="tab === 'work' 
                ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/25 ring-2 ring-blue-500/40 font-bold' 
                : 'bg-white dark:bg-slate-800/80 text-gray-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700 border border-slate-200/80 dark:border-slate-700/80 hover:text-blue-600 dark:hover:text-blue-400 font-semibold'"
              class="flex items-center justify-center gap-2 px-3 py-3 rounded-xl text-xs transition-all duration-150 cursor-pointer text-center group">
        <span class="text-base shrink-0 group-hover:scale-110 transition-transform">⏱️</span>
        <span class="leading-tight"><?= __('settings.tab_work') ?></span>
      </button>

      <!-- 3. Leave Policies -->
      <button @click="tab = 'leaves'" 
              type="button"
              :class="tab === 'leaves' 
                ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/25 ring-2 ring-blue-500/40 font-bold' 
                : 'bg-white dark:bg-slate-800/80 text-gray-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700 border border-slate-200/80 dark:border-slate-700/80 hover:text-blue-600 dark:hover:text-blue-400 font-semibold'"
              class="flex items-center justify-center gap-2 px-3 py-3 rounded-xl text-xs transition-all duration-150 cursor-pointer text-center group">
        <span class="text-base shrink-0 group-hover:scale-110 transition-transform">🏖️</span>
        <span class="leading-tight"><?= __('settings.tab_leaves') ?></span>
      </button>

      <!-- 4. Payroll & Finance -->
      <button @click="tab = 'payroll'" 
              type="button"
              :class="tab === 'payroll' 
                ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/25 ring-2 ring-blue-500/40 font-bold' 
                : 'bg-white dark:bg-slate-800/80 text-gray-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700 border border-slate-200/80 dark:border-slate-700/80 hover:text-blue-600 dark:hover:text-blue-400 font-semibold'"
              class="flex items-center justify-center gap-2 px-3 py-3 rounded-xl text-xs transition-all duration-150 cursor-pointer text-center group">
        <span class="text-base shrink-0 group-hover:scale-110 transition-transform">💳</span>
        <span class="leading-tight"><?= __('settings.tab_payroll') ?></span>
      </button>

    </div>
  </div>

  <!-- ========================================================================= -->
  <!-- TAB 1: COMPANY & BRANDING -->
  <!-- ========================================================================= -->
  <div x-show="tab === 'company'" <?= $tab !== 'company' ? 'style="display: none;"' : '' ?> class="space-y-6">
    <form method="POST" action="<?= url('settings/company') ?>" enctype="multipart/form-data" class="space-y-6">
      <?= csrf_field() ?>

      <!-- Logo & Branding Card -->
      <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm">
        <h2 class="text-base font-bold text-gray-900 dark:text-white flex items-center gap-2">
          <span>🎨</span>
          <span><?= __('settings.company_logo') ?> &amp; <?= __('settings.slogan') ?></span>
        </h2>
        <p class="text-xs text-gray-500 dark:text-slate-400 mt-0.5"><?= __('settings.company_logo_help') ?></p>

        <div class="mt-5 flex flex-col sm:flex-row items-center gap-6">
          <!-- Logo Preview Box -->
          <div class="relative flex h-24 w-40 shrink-0 items-center justify-center rounded-2xl border-2 border-dashed border-gray-300 dark:border-slate-700 bg-gray-50 dark:bg-slate-800/50 p-2 overflow-hidden shadow-inner">
            <template x-if="logoPreview">
              <img :src="logoPreview" alt="Logo Preview" class="h-full w-full object-contain">
            </template>
            <template x-if="!logoPreview">
              <div class="text-center text-xs text-gray-400 dark:text-slate-500 font-medium">
                <span><?= __('settings.no_logo') ?></span>
              </div>
            </template>
          </div>

          <!-- Upload Controls -->
          <div class="flex-1 space-y-3 w-full">
            <div class="flex flex-wrap items-center gap-3">
              <label class="cursor-pointer inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-blue-700 transition">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                </svg>
                <span><?= __('settings.choose_logo') ?></span>
                <input type="file" name="logo" accept="image/png,image/jpeg,image/webp,image/svg+xml" class="hidden" @change="handleLogoChange($event)">
              </label>

              <?php if (!empty($company['logo'])): ?>
                <button type="button" 
                        onclick="if(confirm('<?= __('settings.confirm_delete_logo') ?>')) { document.getElementById('delete-logo-form').submit(); }" 
                        class="inline-flex items-center gap-2 rounded-xl border border-rose-200 dark:border-rose-900 bg-rose-50 dark:bg-rose-950/40 px-3.5 py-2.5 text-xs font-semibold text-rose-700 dark:text-rose-400 hover:bg-rose-100 transition">
                  <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                  </svg>
                  <span><?= __('settings.remove_logo') ?></span>
                </button>
              <?php endif; ?>
            </div>
            <p class="text-[11px] text-gray-500 dark:text-slate-400"><?= __('settings.logo_format_help') ?></p>
          </div>
        </div>

        <div class="mt-4 pt-4 border-t border-gray-100 dark:border-slate-800">
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.slogan') ?></label>
          <input type="text" name="slogan" value="<?= e($company['slogan'] ?? '') ?>" placeholder="<?= __('settings.slogan_placeholder') ?>"
                 class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
        </div>
      </div>

      <!-- Favicon Card -->
      <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm">
        <h2 class="text-base font-bold text-gray-900 dark:text-white flex items-center gap-2">
          <span>⭐</span>
          <span><?= __('settings.company_favicon') ?></span>
        </h2>
        <p class="text-xs text-gray-500 dark:text-slate-400 mt-0.5"><?= __('settings.company_favicon_help') ?></p>

        <div class="mt-5 flex flex-col sm:flex-row items-center gap-6">
          <!-- Favicon Preview Box -->
          <div class="relative flex h-20 w-20 shrink-0 items-center justify-center rounded-2xl border-2 border-dashed border-gray-300 dark:border-slate-700 bg-gray-50 dark:bg-slate-800/50 p-2 overflow-hidden shadow-inner">
            <template x-if="faviconPreview">
              <img :src="faviconPreview" alt="Favicon Preview" class="h-10 w-10 object-contain">
            </template>
            <template x-if="!faviconPreview">
              <div class="text-center text-[11px] text-gray-400 dark:text-slate-500 font-medium">
                <span><?= __('settings.no_favicon') ?></span>
              </div>
            </template>
          </div>

          <!-- Upload Controls -->
          <div class="flex-1 space-y-3 w-full">
            <div class="flex flex-wrap items-center gap-3">
              <label class="cursor-pointer inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-blue-700 transition">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                </svg>
                <span><?= __('settings.choose_favicon') ?></span>
                <input type="file" name="favicon" accept="image/x-icon,image/png,image/svg+xml,image/webp,image/jpeg,image/vnd.microsoft.icon" class="hidden" @change="handleFaviconChange($event)">
              </label>

              <?php if (!empty($company['favicon'])): ?>
                <button type="button" 
                        onclick="if(confirm('<?= __('settings.confirm_delete_favicon') ?>')) { document.getElementById('delete-favicon-form').submit(); }" 
                        class="inline-flex items-center gap-2 rounded-xl border border-rose-200 dark:border-rose-900 bg-rose-50 dark:bg-rose-950/40 px-3.5 py-2.5 text-xs font-semibold text-rose-700 dark:text-rose-400 hover:bg-rose-100 transition">
                  <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                  </svg>
                  <span><?= __('settings.remove_favicon') ?></span>
                </button>
              <?php endif; ?>
            </div>
            <p class="text-[11px] text-gray-500 dark:text-slate-400"><?= __('settings.favicon_format_help') ?></p>
          </div>
        </div>
      </div>

      <!-- General & Contact Information Card -->
      <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm space-y-4">
        <h2 class="text-base font-bold text-gray-900 dark:text-white flex items-center gap-2">
          <span>🏛️</span>
          <span><?= __('settings.general_and_contact_info') ?></span>
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.company_name') ?> *</label>
            <input type="text" name="name" required value="<?= e($company['name'] ?? '') ?>"
                   class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
          </div>

          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.official_email') ?></label>
            <input type="email" name="email" value="<?= e($company['email'] ?? '') ?>" placeholder="info@yourcompany.com"
                   class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
          </div>

          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.phone') ?></label>
            <input type="text" name="phone" value="<?= e($company['phone'] ?? '') ?>" placeholder="+90 212 000 00 00"
                   class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
          </div>

          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.website') ?></label>
            <input type="url" name="website" value="<?= e($company['website'] ?? '') ?>" placeholder="https://www.yourcompany.com"
                   class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
          </div>

          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.tax_office') ?></label>
            <input type="text" name="tax_office" value="<?= e($company['tax_office'] ?? '') ?>" placeholder="<?= __('settings.tax_office_placeholder') ?>"
                   class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
          </div>

          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.tax_id') ?></label>
            <input type="text" name="tax_number" value="<?= e($company['tax_number'] ?? '') ?>" placeholder="<?= __('settings.tax_id') ?>"
                   class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
          </div>

          <div class="sm:col-span-2 lg:col-span-3">
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.trade_registry_no') ?></label>
            <input type="text" name="trade_registry_no" value="<?= e($company['trade_registry_no'] ?? '') ?>" placeholder="<?= __('settings.trade_registry_placeholder') ?>"
                   class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
          </div>

          <div class="sm:col-span-2 lg:col-span-3">
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.address') ?></label>
            <textarea name="address" rows="2" placeholder="<?= __('settings.address_placeholder') ?>"
                      class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600"><?= e($company['address'] ?? '') ?></textarea>
          </div>
        </div>
      </div>

      <!-- Regional & Localization Settings Card -->
      <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm space-y-4">
        <h2 class="text-base font-bold text-gray-900 dark:text-white flex items-center gap-2">
          <span>🌍</span>
          <span><?= __('settings.regional_and_formatting') ?></span>
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.country') ?></label>
            <select name="country" class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
              <?php foreach (app_countries() as $cName): ?>
                <option value="<?= e($cName) ?>" <?= (($company['country'] ?? 'Turkey') === $cName || (($company['country'] ?? '') === 'Türkiye' && $cName === 'Turkey')) ? 'selected' : '' ?>><?= e($cName) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.timezone') ?></label>
            <select name="timezone" class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
              <?php foreach (app_timezones() as $region => $zones): ?>
                <optgroup label="<?= e($region) ?>">
                  <?php foreach ($zones as $tzCode => $tzLabel): ?>
                    <option value="<?= e($tzCode) ?>" <?= ($company['timezone'] ?? 'Europe/Istanbul') === $tzCode ? 'selected' : '' ?>><?= e($tzLabel) ?></option>
                  <?php endforeach; ?>
                </optgroup>
              <?php endforeach; ?>
            </select>
          </div>

          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.currency') ?></label>
            <select name="currency" class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
              <?php foreach (app_currencies() as $curCode => $curLabel): ?>
                <option value="<?= e($curCode) ?>" <?= ($company['currency'] ?? 'TRY') === $curCode ? 'selected' : '' ?>><?= e($curLabel) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.default_language') ?></label>
            <select name="default_language" class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
              <?php foreach (APP_LANGUAGES as $code => $lbl): ?>
                <option value="<?= $code ?>" <?= ($company['default_language'] ?? system_default_language()) === $code ? 'selected' : '' ?>><?= language_flag($code) ?> <?= e($lbl) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.date_format') ?></label>
            <select name="date_format" class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
              <option value="d.m.Y" <?= ($company['date_format'] ?? 'd.m.Y') === 'd.m.Y' ? 'selected' : '' ?>>GG.AA.YYYY (<?= date('d.m.Y') ?>)</option>
              <option value="Y-m-d" <?= ($company['date_format'] ?? '') === 'Y-m-d' ? 'selected' : '' ?>>YYYY-AA-GG (<?= date('Y-m-d') ?>)</option>
              <option value="d/m/Y" <?= ($company['date_format'] ?? '') === 'd/m/Y' ? 'selected' : '' ?>>GG/AA/YYYY (<?= date('d/m/Y') ?>)</option>
              <option value="m/d/Y" <?= ($company['date_format'] ?? '') === 'm/d/Y' ? 'selected' : '' ?>>AA/GG/YYYY (<?= date('m/d/Y') ?>)</option>
            </select>
          </div>
        </div>
      </div>

      <!-- Action buttons -->
      <div class="flex items-center justify-end gap-3 pt-2">
        <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-6 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-500/25 hover:bg-blue-700 transition">
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
          </svg>
          <span><?= __('general.save') ?></span>
        </button>
      </div>
    </form>

    <!-- Hidden Form for logo deletion -->
    <form id="delete-logo-form" method="POST" action="<?= url('settings/logo/delete') ?>" class="hidden">
      <?= csrf_field() ?>
    </form>

    <!-- Hidden Form for favicon deletion -->
    <form id="delete-favicon-form" method="POST" action="<?= url('settings/favicon/delete') ?>" class="hidden">
      <?= csrf_field() ?>
    </form>
  </div>

  <!-- ========================================================================= -->
  <!-- TAB 2: WORK & PDKS -->
  <!-- ========================================================================= -->
  <div x-show="tab === 'work'" <?= $tab !== 'work' ? 'style="display: none;"' : '' ?> class="space-y-6" x-data="{
    nightShiftEnabled: <?= !empty($settings['enable_night_shift']) ? 'true' : 'false' ?>,
    dayStatuses: {
      <?php 
        for ($d = 1; $d <= 7; $d++): 
          $initialStatus = in_array((string)$d, $halfWorkingDaysArray, true) ? 'half' : (in_array((string)$d, $workingDaysArray, true) ? 'full' : 'off');
      ?>
        <?= $d ?>: '<?= $initialStatus ?>',
      <?php endfor; ?>
    }
  }">
    <form method="POST" action="<?= url('settings/system') ?>" class="space-y-6">
      <?= csrf_field() ?>
      <input type="hidden" name="setting_group" value="work">

      <!-- Header Card -->
      <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm">
        <h2 class="text-base font-bold text-gray-900 dark:text-white flex items-center gap-2">
          <span>⏱️</span>
          <span><?= __('settings.work_settings') ?></span>
        </h2>
        <p class="text-xs text-gray-500 dark:text-slate-400 mt-0.5"><?= __('settings.work_settings_desc') ?></p>
      </div>

      <!-- 1. Weekly Work Calendar & Daily Shift Models (Full / Half / Off) -->
      <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 pb-2 border-b border-gray-100 dark:border-slate-800">
          <div>
            <h3 class="text-sm font-bold text-gray-900 dark:text-white flex items-center gap-2">
              <span>📅</span>
              <span><?= __('settings.work_schedule_matrix') ?></span>
            </h3>
            <p class="text-xs text-gray-500 dark:text-slate-400 mt-0.5"><?= __('settings.work_schedule_matrix_desc') ?></p>
          </div>
          <div class="flex items-center gap-3 text-xs">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300 font-semibold border border-emerald-200 dark:border-emerald-800/60">
              <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
              <span><?= __('settings.schedule_full_day') ?></span>
            </span>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-300 font-semibold border border-amber-200 dark:border-amber-800/60">
              <span class="h-2 w-2 rounded-full bg-amber-500"></span>
              <span><?= __('settings.schedule_half_day') ?></span>
            </span>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 font-semibold border border-slate-200 dark:border-slate-700">
              <span class="h-2 w-2 rounded-full bg-slate-400"></span>
              <span><?= __('settings.schedule_off_day') ?></span>
            </span>
          </div>
        </div>

        <!-- 7 Days Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-3 pt-1">
          <?php 
            $days = [
              1 => __('settings.day_monday'),
              2 => __('settings.day_tuesday'),
              3 => __('settings.day_wednesday'),
              4 => __('settings.day_thursday'),
              5 => __('settings.day_friday'),
              6 => __('settings.day_saturday'),
              7 => __('settings.day_sunday'),
            ];
            foreach ($days as $num => $dayName):
          ?>
            <div :class="{
                   'border-emerald-500/60 dark:border-emerald-500/50 bg-emerald-50/50 dark:bg-emerald-950/40 shadow-sm ring-1 ring-emerald-500/30': dayStatuses[<?= $num ?>] === 'full',
                   'border-amber-500/60 dark:border-amber-500/50 bg-amber-50/50 dark:bg-amber-950/40 shadow-sm ring-1 ring-amber-500/30': dayStatuses[<?= $num ?>] === 'half',
                   'border-slate-200 dark:border-slate-800 bg-slate-50/60 dark:bg-slate-900/60 opacity-80 dark:opacity-75': dayStatuses[<?= $num ?>] === 'off'
                 }"
                 class="p-3 rounded-2xl border transition-all duration-150 flex flex-col justify-between space-y-3">
              
              <!-- Day Header -->
              <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-gray-900 dark:text-white"><?= $dayName ?></span>
                <span x-show="dayStatuses[<?= $num ?>] === 'full'" class="text-[10px] font-bold text-emerald-600 dark:text-emerald-400">🟢 <?= __('settings.schedule_full_day') ?></span>
                <span x-show="dayStatuses[<?= $num ?>] === 'half'" class="text-[10px] font-bold text-amber-600 dark:text-amber-400" style="display: none;">🟡 <?= __('settings.schedule_half_day') ?></span>
                <span x-show="dayStatuses[<?= $num ?>] === 'off'" class="text-[10px] font-semibold text-slate-500 dark:text-slate-400" style="display: none;">⚪ <?= __('settings.schedule_off_day') ?></span>
              </div>

              <!-- Segmented Status Radios -->
              <div class="grid grid-cols-3 gap-1 bg-slate-100 dark:bg-slate-950 p-1 rounded-xl border border-slate-200 dark:border-slate-800 text-[11px]">
                <!-- Full Day Option -->
                <label :class="dayStatuses[<?= $num ?>] === 'full' ? 'bg-emerald-600 text-white font-bold shadow-xs' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'"
                       class="flex items-center justify-center py-1.5 rounded-lg cursor-pointer transition text-center select-none"
                       title="<?= __('settings.schedule_full_day') ?>">
                  <input type="radio" name="day_status[<?= $num ?>]" value="full" x-model="dayStatuses[<?= $num ?>]" class="sr-only">
                  <span><?= __('settings.schedule_short_full') ?></span>
                </label>

                <!-- Half Day Option -->
                <label :class="dayStatuses[<?= $num ?>] === 'half' ? 'bg-amber-500 text-white font-bold shadow-xs' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'"
                       class="flex items-center justify-center py-1.5 rounded-lg cursor-pointer transition text-center select-none"
                       title="<?= __('settings.schedule_half_day') ?>">
                  <input type="radio" name="day_status[<?= $num ?>]" value="half" x-model="dayStatuses[<?= $num ?>]" class="sr-only">
                  <span><?= __('settings.schedule_short_half') ?></span>
                </label>

                <!-- Off Day Option -->
                <label :class="dayStatuses[<?= $num ?>] === 'off' ? 'bg-slate-700 dark:bg-slate-700 text-white font-bold shadow-xs ring-1 ring-slate-600' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'"
                       class="flex items-center justify-center py-1.5 rounded-lg cursor-pointer transition text-center select-none"
                       title="<?= __('settings.schedule_off_day') ?>">
                  <input type="radio" name="day_status[<?= $num ?>]" value="off" x-model="dayStatuses[<?= $num ?>]" class="sr-only">
                  <span><?= __('settings.schedule_short_off') ?></span>
                </label>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- 2. Standard Shift Parameters (Full Day) -->
      <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm space-y-4">
        <div>
          <h3 class="text-sm font-bold text-gray-900 dark:text-white flex items-center gap-2">
            <span>☀️</span>
            <span><?= __('settings.work_start_time') ?> & <?= __('settings.work_end_time') ?></span>
          </h3>
          <p class="text-xs text-gray-500 dark:text-slate-400 mt-0.5"><?= __('settings.standard_shift_desc') ?></p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 pt-1">
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.work_start_time') ?></label>
            <input type="time" name="work_start_time" value="<?= e($settings['work_start_time'] ?? '09:00') ?>"
                   class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
          </div>

          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.work_end_time') ?></label>
            <input type="time" name="work_end_time" value="<?= e($settings['work_end_time'] ?? '18:00') ?>"
                   class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
          </div>

          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.lunch_break_minutes') ?></label>
            <input type="number" name="lunch_break_minutes" value="<?= e($settings['lunch_break_minutes'] ?? '60') ?>" min="0" max="180"
                   class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
          </div>

          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.weekly_work_hours') ?></label>
            <input type="number" name="weekly_work_hours" value="<?= e($settings['weekly_work_hours'] ?? '45') ?>" min="1" max="70"
                   class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
          </div>
        </div>
      </div>

      <!-- 3. Half-Day Shift Configuration -->
      <div class="bg-amber-50/40 dark:bg-slate-900 p-6 rounded-2xl border border-amber-200/80 dark:border-amber-500/30 shadow-sm space-y-4 dark:bg-gradient-to-br dark:from-slate-900 dark:via-amber-950/20 dark:to-slate-900">
        <div class="flex items-start justify-between gap-3">
          <div>
            <h3 class="text-sm font-bold text-gray-900 dark:text-white flex items-center gap-2">
              <span>🌓</span>
              <span><?= __('settings.half_day_settings') ?></span>
            </h3>
            <p class="text-xs text-gray-600 dark:text-slate-400 mt-0.5"><?= __('settings.half_day_settings_desc') ?></p>
          </div>
          <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-xl bg-amber-500/20 text-amber-700 dark:text-amber-300 text-xs font-bold shrink-0 border border-amber-400/40 dark:border-amber-500/40">
            <span>⚡ <?= __('settings.half_day_badge') ?></span>
          </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 pt-1">
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.half_day_start_time') ?></label>
            <input type="time" name="half_day_start_time" value="<?= e($settings['half_day_start_time'] ?? '09:00') ?>"
                   class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500">
          </div>

          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.half_day_end_time') ?></label>
            <input type="time" name="half_day_end_time" value="<?= e($settings['half_day_end_time'] ?? '13:00') ?>"
                   class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500">
          </div>

          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.half_day_break_minutes') ?></label>
            <input type="number" name="half_day_break_minutes" value="<?= e($settings['half_day_break_minutes'] ?? '15') ?>" min="0" max="90"
                   class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500">
          </div>

          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.half_day_hours') ?></label>
            <input type="number" step="0.5" name="half_day_hours" value="<?= e($settings['half_day_hours'] ?? '4.0') ?>" min="1.0" max="8.0"
                   class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500">
          </div>
        </div>
      </div>

      <!-- 4. Night Shift & Overnight Rules -->
      <div class="bg-gradient-to-br from-slate-900 via-indigo-950/70 to-slate-900 text-white p-6 rounded-2xl border border-indigo-900/60 shadow-lg space-y-5">
        <!-- Header & Toggle -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-3 border-b border-indigo-900/40">
          <div class="flex items-center gap-3">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 text-lg">
              🌙
            </div>
            <div>
              <h3 class="text-sm font-bold text-white flex items-center gap-2">
                <span><?= __('settings.night_shift_settings') ?></span>
                <span class="rounded-full bg-indigo-500/30 px-2 py-0.5 text-[10px] font-bold text-indigo-300 border border-indigo-400/30"><?= __('settings.labor_law_ref') ?></span>
              </h3>
              <p class="text-xs text-indigo-200/80 mt-0.5"><?= __('settings.night_shift_settings_desc') ?></p>
            </div>
          </div>

          <!-- Switch Toggle -->
          <label class="relative inline-flex items-center cursor-pointer shrink-0">
            <input type="checkbox" name="enable_night_shift" value="1" x-model="nightShiftEnabled" class="sr-only peer">
            <div class="w-11 h-6 bg-slate-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
            <span class="ml-2.5 text-xs font-semibold text-indigo-200"><?= __('settings.enable_night_shift') ?></span>
          </label>
        </div>

        <!-- Night Shift Inputs Grid -->
        <div x-show="nightShiftEnabled" x-transition class="space-y-4">
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <div>
              <label class="block text-xs font-semibold text-indigo-200"><?= __('settings.night_shift_start') ?></label>
              <input type="time" name="night_shift_start" value="<?= e($settings['night_shift_start'] ?? '20:00') ?>"
                     class="mt-1 w-full rounded-xl border border-indigo-800 bg-slate-800/90 px-3.5 py-2 text-sm text-white focus:border-indigo-400 focus:outline-none focus:ring-1 focus:ring-indigo-400">
            </div>

            <div>
              <label class="block text-xs font-semibold text-indigo-200"><?= __('settings.night_shift_end') ?></label>
              <input type="time" name="night_shift_end" value="<?= e($settings['night_shift_end'] ?? '06:00') ?>"
                     class="mt-1 w-full rounded-xl border border-indigo-800 bg-slate-800/90 px-3.5 py-2 text-sm text-white focus:border-indigo-400 focus:outline-none focus:ring-1 focus:ring-indigo-400">
            </div>

            <div>
              <label class="block text-xs font-semibold text-indigo-200"><?= __('settings.night_overtime_rate') ?></label>
              <input type="number" step="0.05" name="night_overtime_rate" value="<?= e($settings['night_overtime_rate'] ?? '1.25') ?>" min="1.0" max="3.0"
                     class="mt-1 w-full rounded-xl border border-indigo-800 bg-slate-800/90 px-3.5 py-2 text-sm text-white focus:border-indigo-400 focus:outline-none focus:ring-1 focus:ring-indigo-400">
            </div>

            <div>
              <label class="block text-xs font-semibold text-indigo-200"><?= __('settings.night_break_minutes') ?></label>
              <input type="number" name="night_break_minutes" value="<?= e($settings['night_break_minutes'] ?? '30') ?>" min="0" max="120"
                     class="mt-1 w-full rounded-xl border border-indigo-800 bg-slate-800/90 px-3.5 py-2 text-sm text-white focus:border-indigo-400 focus:outline-none focus:ring-1 focus:ring-indigo-400">
            </div>

            <div>
              <label class="block text-xs font-semibold text-indigo-200"><?= __('settings.night_max_hours') ?></label>
              <input type="number" step="0.5" name="night_max_hours" value="<?= e($settings['night_max_hours'] ?? '7.5') ?>" min="4.0" max="12.0"
                     class="mt-1 w-full rounded-xl border border-indigo-800 bg-slate-800/90 px-3.5 py-2 text-sm text-white focus:border-indigo-400 focus:outline-none focus:ring-1 focus:ring-indigo-400">
            </div>
          </div>

          <!-- Cross-Midnight Option -->
          <div class="pt-2">
            <label class="flex items-center gap-3 cursor-pointer p-3 rounded-xl bg-indigo-950/50 border border-indigo-800/40 hover:bg-indigo-900/40 transition">
              <input type="checkbox" name="cross_midnight_pdks" value="1" <?= !empty($settings['cross_midnight_pdks']) ? 'checked' : '' ?>
                     class="h-4 w-4 rounded border-indigo-700 bg-slate-800 text-indigo-500 focus:ring-indigo-400">
              <div class="text-xs">
                <span class="font-bold text-white block"><?= __('settings.cross_midnight_pdks') ?></span>
                <span class="text-indigo-200/80 block mt-0.5"><?= __('settings.cross_midnight_pdks_desc') ?></span>
              </div>
            </label>
          </div>
        </div>
      </div>

      <!-- 5. Tolerances & Overtime Multipliers -->
      <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm space-y-4">
        <div>
          <h3 class="text-sm font-bold text-gray-900 dark:text-white flex items-center gap-2">
            <span>⚡</span>
            <span><?= __('settings.tolerances_and_overtime') ?></span>
          </h3>
          <p class="text-xs text-gray-500 dark:text-slate-400 mt-0.5"><?= __('settings.tolerances_and_overtime_desc') ?></p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 pt-1">
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.grace_period') ?></label>
            <input type="number" name="grace_period" value="<?= e($settings['grace_period'] ?? '15') ?>" min="0" max="60"
                   class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
          </div>

          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.early_leave_tolerance') ?></label>
            <input type="number" name="early_leave_tolerance" value="<?= e($settings['early_leave_tolerance'] ?? '10') ?>" min="0" max="60"
                   class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
          </div>

          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.overtime_rate') ?></label>
            <input type="number" step="0.1" name="overtime_rate" value="<?= e($settings['overtime_rate'] ?? '1.5') ?>" min="1.0" max="5.0"
                   class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
          </div>

          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.weekend_overtime_rate') ?></label>
            <input type="number" step="0.1" name="weekend_overtime_rate" value="<?= e($settings['weekend_overtime_rate'] ?? '2.0') ?>" min="1.0" max="5.0"
                   class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
          </div>
        </div>

        <div class="pt-2">
          <label class="flex items-center gap-3 cursor-pointer p-3 rounded-xl border border-gray-100 dark:border-slate-800 bg-gray-50/50 dark:bg-slate-800/40 hover:bg-gray-100/50 dark:hover:bg-slate-800/80 transition">
            <input type="checkbox" name="auto_deduct_break" value="1" <?= !empty($settings['auto_deduct_break']) ? 'checked' : '' ?>
                   class="h-4 w-4 rounded border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-blue-600 focus:ring-blue-500">
            <div>
              <span class="text-xs font-bold text-gray-900 dark:text-white block"><?= __('settings.auto_deduct_break') ?></span>
              <span class="text-[11px] text-gray-500 dark:text-slate-400 block mt-0.5"><?= __('settings.auto_deduct_break_help') ?></span>
            </div>
          </label>
        </div>
      </div>

      <!-- 6. Kiosk PDKS Terminal Settings (Super Admin Controlled) -->
      <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-3 border-b border-gray-100 dark:border-slate-800">
          <div class="flex items-center gap-3">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 dark:bg-blue-950/50 text-blue-600 dark:text-blue-400 text-lg font-bold">
              🖥️
            </div>
            <div>
              <h3 class="text-sm font-bold text-gray-900 dark:text-white flex items-center gap-2">
                <span><?= __('settings.kiosk_settings_title') ?></span>
                <span class="rounded-full bg-purple-50 dark:bg-purple-950/50 px-2 py-0.5 text-[10px] font-bold text-purple-700 dark:text-purple-300 border border-purple-200 dark:border-purple-800">
                  <?= __('settings.super_admin_only_badge') ?>
                </span>
              </h3>
              <p class="text-xs text-gray-500 dark:text-slate-400 mt-0.5"><?= __('settings.kiosk_settings_desc') ?></p>
            </div>
          </div>
        </div>

        <div class="pt-1">
          <label class="flex items-start justify-between gap-4 p-4 rounded-2xl border border-gray-100 dark:border-slate-800 bg-gray-50/50 dark:bg-slate-800/40 <?= Auth::isSuperAdmin() ? 'hover:bg-gray-100/50 dark:hover:bg-slate-800/80 cursor-pointer' : 'opacity-80 cursor-not-allowed' ?> transition">
            <div class="space-y-1">
              <span class="text-xs font-bold text-gray-900 dark:text-white block"><?= __('settings.kiosk_show_employee_list') ?></span>
              <p class="text-[11px] text-gray-500 dark:text-slate-400 leading-relaxed max-w-2xl">
                <?= __('settings.kiosk_show_employee_list_desc') ?>
              </p>
              <?php if (!Auth::isSuperAdmin()): ?>
                <span class="inline-block text-[10px] font-semibold text-amber-600 dark:text-amber-400 mt-1">
                  🔒 <?= __('settings.super_admin_only_notice') ?>
                </span>
              <?php endif; ?>
            </div>

            <div class="relative inline-flex items-center shrink-0">
              <input type="checkbox" name="kiosk_show_employee_list" value="1" 
                     <?= (setting('kiosk_show_employee_list', '1') === '1') ? 'checked' : '' ?>
                     <?= !Auth::isSuperAdmin() ? 'disabled' : '' ?>
                     class="sr-only peer">
              <div class="w-11 h-6 bg-slate-300 dark:bg-slate-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 dark:after:border-slate-600 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
            </div>
          </label>
        </div>
      </div>

      <!-- Save Button -->
      <div class="flex justify-end pt-2">
        <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-6 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-500/25 hover:bg-blue-700 transition">
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
          </svg>
          <span><?= __('general.save') ?></span>
        </button>
      </div>
    </form>
  </div>

  <!-- ========================================================================= -->
  <!-- TAB 3: LEAVE POLICIES -->
  <!-- ========================================================================= -->
  <div x-show="tab === 'leaves'" <?= $tab !== 'leaves' ? 'style="display: none;"' : '' ?> class="space-y-6">
    <!-- Existing Leave Types Table -->
    <div class="overflow-hidden rounded-2xl bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 shadow-sm">
      <div class="p-6 border-b border-gray-100 dark:border-slate-800 flex items-center justify-between">
        <div>
          <h2 class="text-base font-bold text-gray-900 dark:text-white"><?= __('settings.leave_types_list') ?></h2>
          <p class="text-xs text-gray-500 dark:text-slate-400 mt-0.5"><?= __('settings.leaves_settings_desc') ?></p>
        </div>
      </div>

      <table class="min-w-full divide-y divide-gray-200 dark:divide-slate-800 text-left text-sm">
        <thead class="bg-gray-50 dark:bg-slate-800/60 text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-slate-400">
          <tr>
            <th class="py-3.5 pl-6 pr-3"><?= __('settings.leave_type_name') ?></th>
            <th class="px-3 py-3.5"><?= __('settings.leave_type_days_year') ?></th>
            <th class="px-3 py-3.5"><?= __('settings.leave_type_carry_over') ?></th>
            <th class="px-3 py-3.5"><?= __('settings.leave_type_pay_status') ?></th>
            <th class="relative py-3.5 pl-3 pr-6 text-right"><?= __('settings.action') ?></th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-slate-800 text-gray-700 dark:text-slate-300">
          <?php foreach ($leaveTypes as $lt): ?>
            <tr>
              <td class="whitespace-nowrap py-4 pl-6 pr-3 font-semibold text-gray-900 dark:text-white flex items-center gap-2.5">
                <span class="h-3.5 w-3.5 rounded-full ring-2 ring-white dark:ring-slate-900 shadow-sm" style="background-color: <?= e($lt['color']) ?>"></span>
                <span><?= e($lt['name']) ?></span>
              </td>
              <td class="whitespace-nowrap px-3 py-4 text-xs font-bold text-blue-600 dark:text-blue-400"><?= e($lt['days_per_year']) ?> <?= __('settings.days_per_year_unit') ?></td>
              <td class="whitespace-nowrap px-3 py-4 text-xs text-gray-500 dark:text-slate-400"><?= e($lt['carry_over_days']) ?> <?= __('settings.days_unit') ?></td>
              <td class="whitespace-nowrap px-3 py-4 text-xs">
                <?php if ($lt['is_paid']): ?>
                  <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 dark:bg-emerald-950/50 dark:text-emerald-300"><?= __('settings.paid') ?></span>
                <?php else: ?>
                  <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-800 dark:bg-slate-800 dark:text-slate-300"><?= __('settings.unpaid') ?></span>
                <?php endif; ?>
              </td>
              <td class="whitespace-nowrap py-4 pl-3 pr-6 text-right text-xs">
                <?php if (Auth::isAdmin()): ?>
                  <button type="button" @click="openEditLeave(<?= htmlspecialchars(json_encode($lt), ENT_QUOTES, 'UTF-8') ?>)" class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 font-medium mr-3 inline-flex items-center gap-1">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    <span><?= __('general.edit') ?></span>
                  </button>
                <?php endif; ?>
                <form method="POST" action="<?= url('settings/leave-types/' . $lt['id'] . '/delete') ?>" class="inline" onsubmit="return confirm('<?= __('general.confirm_delete') ?>');">
                  <?= csrf_field() ?>
                  <button type="submit" class="text-rose-600 hover:text-rose-800 dark:text-rose-400 dark:hover:text-rose-300 font-medium">
                    <?= __('general.delete') ?>
                  </button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <!-- Edit Leave Type Modal -->
    <div x-show="editLeaveModalOpen" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4"
         style="display: none;">
      <div @click.away="editLeaveModalOpen = false"
           class="relative w-full max-w-lg bg-white dark:bg-slate-900 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-800 overflow-hidden transform transition-all p-6 space-y-5">
        <div class="flex items-center justify-between border-b border-gray-100 dark:border-slate-800 pb-3">
          <h3 class="text-base font-bold text-gray-900 dark:text-white flex items-center gap-2">
            <span class="h-3.5 w-3.5 rounded-full" :style="{ backgroundColor: editingLeave.color }"></span>
            <span><?= __('settings.edit_leave_type') ?></span>
          </h3>
          <button @click="editLeaveModalOpen = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-slate-200">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
          </button>
        </div>

        <form method="POST" :action="'<?= url('settings/leave-types/') ?>' + editingLeave.id" class="space-y-4">
          <?= csrf_field() ?>
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.leave_type_name') ?> *</label>
            <input type="text" name="name" x-model="editingLeave.name" required placeholder="<?= __('settings.leave_type_placeholder') ?>"
                   class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
          </div>

          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.days_per_year') ?> *</label>
              <input type="number" name="days_per_year" x-model="editingLeave.days_per_year" required min="1" max="365"
                     class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
            </div>
            <div>
              <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.carry_over_days') ?></label>
              <input type="number" name="carry_over_days" x-model="editingLeave.carry_over_days" min="0" max="60"
                     class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
            </div>
          </div>

          <div class="grid grid-cols-2 gap-3 items-center">
            <div>
              <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.leave_type_color') ?></label>
              <div class="flex items-center gap-2 mt-1">
                <input type="color" name="color" x-model="editingLeave.color" class="h-9 w-14 rounded-lg border border-gray-300 dark:border-slate-700 p-0.5 cursor-pointer">
                <span class="text-xs font-mono text-gray-500 dark:text-slate-400" x-text="editingLeave.color"></span>
              </div>
            </div>
            <div>
              <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1.5"><?= __('settings.leave_type_is_paid') ?></label>
              <label class="relative inline-flex items-center cursor-pointer">
                <input type="checkbox" name="is_paid" value="1" :checked="editingLeave.is_paid == 1" @change="editingLeave.is_paid = $event.target.checked ? 1 : 0" class="sr-only peer">
                <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                <span class="ml-2 text-xs font-medium text-gray-700 dark:text-slate-300" x-text="editingLeave.is_paid == 1 ? '<?= __('settings.leave_type_is_paid') ?>' : '<?= __('settings.leave_type_unpaid') ?>'"></span>
              </label>
            </div>
          </div>

          <div class="pt-2">
            <label class="flex items-center gap-2 cursor-pointer">
              <input type="checkbox" name="requires_approval" value="1" :checked="editingLeave.requires_approval == 1" class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
              <span class="text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.leave_type_requires_approval') ?></span>
            </label>
          </div>

          <div class="flex justify-end gap-2.5 pt-4 border-t border-gray-100 dark:border-slate-800">
            <button type="button" @click="editLeaveModalOpen = false" class="rounded-xl border border-gray-300 dark:border-slate-700 px-4 py-2 text-xs font-semibold text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-800">
              <?= __('general.cancel') ?>
            </button>
            <button type="submit" class="rounded-xl bg-blue-600 px-5 py-2 text-xs font-semibold text-white shadow-md hover:bg-blue-700">
              <?= __('general.save') ?>
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Create Leave Type Form -->
    <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm space-y-4">
      <h2 class="text-base font-bold text-gray-900 dark:text-white border-b border-gray-100 dark:border-slate-800 pb-2">
        <?= __('settings.add_leave_type') ?>
      </h2>
      <form method="POST" action="<?= url('settings/leave-types') ?>" class="grid grid-cols-1 sm:grid-cols-5 gap-3 items-end">
        <?= csrf_field() ?>
        <div class="sm:col-span-2">
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.leave_type_name') ?> *</label>
          <input type="text" name="name" required placeholder="<?= __('settings.leave_type_placeholder') ?>"
                 class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.days_per_year') ?> *</label>
          <input type="number" name="days_per_year" required value="14" min="1" max="365"
                 class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.carry_over_days') ?></label>
          <input type="number" name="carry_over_days" value="0" min="0" max="60"
                 class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
        </div>

        <div class="flex items-center gap-2">
          <div class="flex-1">
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.leave_type_color') ?></label>
            <input type="color" name="color" value="#3B82F6" class="mt-1 h-10 w-full rounded-xl border border-gray-300 dark:border-slate-700 p-1 cursor-pointer">
          </div>
          <button type="submit" class="mt-5 rounded-xl bg-blue-600 px-4 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-blue-700 transition">
            <?= __('settings.leave_type_add_btn') ?>
          </button>
        </div>
      </form>
    </div>

    <!-- General Leave Policy Rules Form -->
    <form method="POST" action="<?= url('settings/system') ?>" class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm space-y-4">
      <?= csrf_field() ?>
      <input type="hidden" name="setting_group" value="leaves">

      <h2 class="text-base font-bold text-gray-900 dark:text-white flex items-center gap-2">
        <span>📜</span>
        <span><?= __('settings.leave_rules') ?></span>
      </h2>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.leave_min_notice_days') ?></label>
          <input type="number" name="leave_min_notice_days" value="<?= e($settings['leave_min_notice_days'] ?? '3') ?>" min="0" max="60"
                 class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.leave_max_consecutive') ?></label>
          <input type="number" name="leave_max_consecutive" value="<?= e($settings['leave_max_consecutive'] ?? '30') ?>" min="1" max="90"
                 class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
        </div>

        <div class="flex items-center pt-5">
          <label class="flex items-center gap-3 cursor-pointer">
            <input type="checkbox" name="leave_count_weekends" value="1" <?= !empty($settings['leave_count_weekends']) ? 'checked' : '' ?>
                   class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
            <span class="text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.leave_count_weekends') ?></span>
          </label>
        </div>

        <div class="flex items-center pt-5">
          <label class="flex items-center gap-3 cursor-pointer">
            <input type="checkbox" name="leave_probation" value="1" <?= !empty($settings['leave_probation']) ? 'checked' : '' ?>
                   class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
            <span class="text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.leave_probation') ?></span>
          </label>
        </div>
      </div>

      <div class="flex justify-end pt-3">
        <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-6 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-500/25 hover:bg-blue-700 transition">
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
          </svg>
          <span><?= __('general.save') ?></span>
        </button>
      </div>
    </form>
  </div>

  <!-- ========================================================================= -->
  <!-- TAB 4: PAYROLL & FINANCE -->
  <!-- ========================================================================= -->
  <div x-show="tab === 'payroll'" <?= $tab !== 'payroll' ? 'style="display: none;"' : '' ?> class="space-y-6">
    <form method="POST" action="<?= url('settings/system') ?>" class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm space-y-6">
      <?= csrf_field() ?>
      <input type="hidden" name="setting_group" value="payroll">

      <div>
        <h2 class="text-base font-bold text-gray-900 dark:text-white flex items-center gap-2">
          <span>💳</span>
          <span><?= __('settings.payroll_settings') ?></span>
        </h2>
        <p class="text-xs text-gray-500 dark:text-slate-400 mt-0.5"><?= __('settings.payroll_settings_desc') ?></p>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.payroll_cutoff_day') ?></label>
          <input type="number" name="payroll_cutoff_day" value="<?= e($settings['payroll_cutoff_day'] ?? '25') ?>" min="1" max="31"
                 class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.payroll_payment_day') ?></label>
          <input type="number" name="payroll_payment_day" value="<?= e($settings['payroll_payment_day'] ?? '1') ?>" min="1" max="31"
                 class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.meal_allowance') ?> (<?= e($company['currency'] ?? 'TRY') ?>)</label>
          <input type="number" step="0.01" name="meal_allowance" value="<?= e($settings['meal_allowance'] ?? '200') ?>"
                 class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.transport_allowance') ?> (<?= e($company['currency'] ?? 'TRY') ?>)</label>
          <input type="number" step="0.01" name="transport_allowance" value="<?= e($settings['transport_allowance'] ?? '100') ?>"
                 class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
        </div>

        <div class="sm:col-span-2">
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.company_bank_name') ?></label>
          <input type="text" name="company_bank_name" value="<?= e($settings['company_bank_name'] ?? '') ?>" placeholder="<?= __('settings.bank_name_placeholder') ?>"
                 class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
        </div>

        <div class="sm:col-span-2">
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.company_iban') ?></label>
          <input type="text" name="company_iban" value="<?= e($settings['company_iban'] ?? '') ?>" placeholder="TR00 0000 0000 0000 0000 0000 00"
                 class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
        </div>
      </div>

      <div>
        <label class="flex items-center gap-3 cursor-pointer">
          <input type="checkbox" name="auto_calc_overtime" value="1" <?= !empty($settings['auto_calc_overtime']) ? 'checked' : '' ?>
                 class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
          <span class="text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.auto_calc_overtime') ?></span>
        </label>
      </div>

      <div class="flex justify-end pt-3">
        <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-6 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-500/25 hover:bg-blue-700 transition">
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
          </svg>
          <span><?= __('general.save') ?></span>
        </button>
      </div>
    </form>
  </div>

</div>
