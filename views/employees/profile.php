<div class="max-w-4xl mx-auto space-y-6" x-data="{ 
  activeTab: 'personal',
  password: '',
  passwordConfirm: '',
  errorMessage: '',
  get passwordMismatch() {
    return Boolean(this.password && this.passwordConfirm && this.password !== this.passwordConfirm);
  },
  validateForm(e) {
    this.errorMessage = '';
    const fn = (this.$refs.firstName?.value || '').trim();
    const ln = (this.$refs.lastName?.value || '').trim();
    if (!fn) {
      e.preventDefault();
      this.activeTab = 'personal';
      this.errorMessage = '<?= e(__('employees.first_name')) ?> zorunludur.';
      this.$nextTick(() => { this.$refs.firstName?.focus(); });
      return false;
    }
    if (!ln) {
      e.preventDefault();
      this.activeTab = 'personal';
      this.errorMessage = '<?= e(__('employees.last_name')) ?> zorunludur.';
      this.$nextTick(() => { this.$refs.lastName?.focus(); });
      return false;
    }
    if (this.password) {
      if (this.password.length < 6) {
        e.preventDefault();
        this.activeTab = 'security';
        this.errorMessage = '<?= e(__('employees.password_too_short')) ?>';
        this.$nextTick(() => { this.$refs.pwdInput?.focus(); });
        return false;
      }
      if (this.password !== this.passwordConfirm) {
        e.preventDefault();
        this.activeTab = 'security';
        this.errorMessage = '<?= e(__('employees.password_mismatch')) ?>';
        this.$nextTick(() => { this.$refs.pwdConfirmInput?.focus(); });
        return false;
      }
    }
    return true;
  }
}">

  <!-- Page Header -->
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
      <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= __('general.profile') ?></h1>
      <p class="text-sm text-gray-500 mt-1"><?= __('employees.profile_subtitle') ?></p>
    </div>
    <div class="flex items-center gap-2">
      <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-50 border border-emerald-200/60 text-emerald-700 text-xs font-semibold">
        <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
        <?= __('employees.active_badge') ?>
      </span>
      <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-blue-50 border border-blue-200/60 text-blue-700 text-xs font-semibold uppercase tracking-wider">
        <?= e(str_replace('_', ' ', $user['role'])) ?>
      </span>
    </div>
  </div>

  <!-- Hero Profile Overview Card -->
  <div class="bg-white dark:bg-slate-900 rounded-3xl border border-gray-100 dark:border-slate-800 shadow-sm p-6 relative overflow-hidden">
    <div class="flex flex-col sm:flex-row items-center sm:items-start gap-6">
      
      <!-- Avatar Display -->
      <?php 
        $avatarCurrent = $user['avatar'] ?? ($employee['photo'] ?? null);
        $displayName = $employee ? ($employee['first_name'] . ' ' . $employee['last_name']) : $user['email'];
      ?>
      <div class="relative shrink-0">
        <img src="<?= e(avatar_url($avatarCurrent, $displayName)) ?>" 
             alt="<?= e($displayName) ?>" 
             class="h-24 w-24 rounded-3xl object-cover shadow-md border-4 border-white ring-2 ring-blue-500/20">
      </div>

      <!-- Identity & Quick Info -->
      <div class="flex-1 text-center sm:text-left space-y-2">
        <div class="flex flex-col sm:flex-row sm:items-center gap-2">
          <h2 class="text-xl font-extrabold text-gray-900 dark:text-white">
            <?= !empty($employee['first_name']) ? e($employee['first_name'] . ' ' . $employee['last_name']) : e($user['email']) ?>
          </h2>
          <?php if (!empty($employee['blood_type'])): ?>
            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold w-fit mx-auto sm:mx-0">
              🩸 <?= e($employee['blood_type']) ?>
            </span>
          <?php endif; ?>
        </div>

        <p class="text-xs text-gray-500 flex flex-wrap items-center justify-center sm:justify-start gap-x-3 gap-y-1">
          <span>🏢 <?= e($company['name'] ?? APP_NAME) ?></span>
          <?php if (!empty($employee['department_name'])): ?>
            <span>&bull;</span>
            <span class="font-medium text-gray-700 dark:text-slate-300"><?= e($employee['department_name']) ?></span>
          <?php endif; ?>
          <?php if (!empty($employee['position_title'])): ?>
            <span>&bull;</span>
            <span class="text-blue-600 font-semibold"><?= e($employee['position_title']) ?></span>
          <?php endif; ?>
        </p>

        <!-- Quick Badges Row -->
        <div class="pt-2 flex flex-wrap items-center justify-center sm:justify-start gap-2 text-xs">
          <span class="px-2.5 py-1 rounded-lg bg-gray-50 dark:bg-slate-800/50 border border-gray-100 dark:border-slate-800 text-gray-600 font-mono text-[11px]">
            🆔 <?= e($employee['employee_code'] ?? ('EMP-' . str_pad((string)$user['id'], 4, '0', STR_PAD_LEFT))) ?>
          </span>
          <span class="px-2.5 py-1 rounded-lg bg-gray-50 dark:bg-slate-800/50 border border-gray-100 dark:border-slate-800 text-gray-600 text-[11px]">
            <?= language_flag($user['language'] ?? Lang::getLocale()) ?> <?= e(APP_LANGUAGES[$user['language'] ?? Lang::getLocale()] ?? 'Türkçe') ?>
          </span>
          <span class="px-2.5 py-1 rounded-lg bg-gray-50 dark:bg-slate-800/50 border border-gray-100 dark:border-slate-800 text-gray-500 text-[11px]">
            🕒 <?= __('employees.last_login') ?>: <?= !empty($user['last_login_at']) ? date('d.m.Y H:i', strtotime($user['last_login_at'])) : __('employees.never_logged_in') ?>
          </span>
        </div>

        <?php if (!empty($enableSocialLinks) && !empty($socialLinks)): ?>
          <?php
            $hasAnySocial = false;
            foreach ($socialLinks as $sVal) {
              if (trim((string)$sVal) !== '') { $hasAnySocial = true; break; }
            }
          ?>
          <?php if ($hasAnySocial): ?>
            <div class="pt-3 flex flex-wrap items-center justify-center sm:justify-start gap-2">
              <?php if (!empty($socialLinks['linkedin'])): ?>
                <a href="<?= e(format_social_url('linkedin', $socialLinks['linkedin'])) ?>" target="_blank" rel="noopener noreferrer" 
                   class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 text-xs font-semibold transition border border-blue-200">
                  <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                  <span>LinkedIn</span>
                </a>
              <?php endif; ?>
              <?php if (!empty($socialLinks['github'])): ?>
                <a href="<?= e(format_social_url('github', $socialLinks['github'])) ?>" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-gray-800 text-white hover:bg-gray-900 text-xs font-semibold transition">
                  <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.53 1.032 1.53 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z"/></svg>
                  <span>GitHub</span>
                </a>
              <?php endif; ?>
              <?php if (!empty($socialLinks['twitter'])): ?>
                <a href="<?= e(format_social_url('twitter', $socialLinks['twitter'])) ?>" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-black text-white hover:bg-gray-800 text-xs font-semibold transition">
                  <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                  <span>X (Twitter)</span>
                </a>
              <?php endif; ?>
              <?php if (!empty($socialLinks['instagram'])): ?>
                <a href="<?= e(format_social_url('instagram', $socialLinks['instagram'])) ?>" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-gradient-to-r from-purple-500 via-pink-500 to-amber-500 text-white hover:opacity-95 text-xs font-semibold transition">
                  <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.79-4 4-4s4 1.79 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                  <span>Instagram</span>
                </a>
              <?php endif; ?>
              <?php if (!empty($socialLinks['website'])): ?>
                <a href="<?= e(format_social_url('website', $socialLinks['website'])) ?>" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-teal-50 text-teal-700 hover:bg-teal-100 text-xs font-semibold transition border border-teal-200">
                  <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                  <span><?= __('employees.social_website') ?></span>
                </a>
              <?php endif; ?>
            </div>
          <?php endif; ?>
        <?php endif; ?>
      </div>

    </div>
  </div>

  <!-- Main Profile Form -->
  <form method="POST" action="<?= url('profile') ?>" enctype="multipart/form-data" @submit="validateForm($event)" class="space-y-6">
    <?= csrf_field() ?>

    <!-- Navigation Tabs -->
    <div class="flex items-center gap-2 border-b border-gray-200 dark:border-slate-700 overflow-x-auto pb-1 text-sm font-semibold">
      <button type="button" @click="activeTab = 'personal'"
              :class="activeTab === 'personal' ? 'border-blue-600 text-blue-600 bg-blue-50/50' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-slate-300 hover:border-gray-300 dark:border-slate-700'"
              class="flex items-center gap-2 px-4 py-3 border-b-2 rounded-t-xl transition whitespace-nowrap">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
        <span><?= __('employees.tab_personal') ?></span>
      </button>

      <button type="button" @click="activeTab = 'emergency'"
              :class="activeTab === 'emergency' ? 'border-rose-600 text-rose-600 bg-rose-50/50' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-slate-300 hover:border-gray-300 dark:border-slate-700'"
              class="flex items-center gap-2 px-4 py-3 border-b-2 rounded-t-xl transition whitespace-nowrap">
        <svg class="h-4 w-4 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        <span><?= __('employees.tab_emergency') ?></span>
        <?php if (!empty($employee['emergency_contact_phone'])): ?>
          <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
        <?php endif; ?>
      </button>

      <button type="button" @click="activeTab = 'job'"
              :class="activeTab === 'job' ? 'border-indigo-600 text-indigo-600 bg-indigo-50/50' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-slate-300 hover:border-gray-300 dark:border-slate-700'"
              class="flex items-center gap-2 px-4 py-3 border-b-2 rounded-t-xl transition whitespace-nowrap">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
        <span><?= __('employees.tab_job') ?></span>
      </button>

      <button type="button" @click="activeTab = 'security'"
              :class="activeTab === 'security' ? 'border-amber-600 text-amber-600 bg-amber-50/50' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-slate-300 hover:border-gray-300 dark:border-slate-700'"
              class="flex items-center gap-2 px-4 py-3 border-b-2 rounded-t-xl transition whitespace-nowrap">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
        <span><?= __('employees.tab_security') ?></span>
      </button>
    </div>

    <!-- TAB 1: PERSONAL & CONTACT -->
    <div x-show="activeTab === 'personal'" class="space-y-6">
      
      <!-- Avatar Upload Component Card -->
      <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm space-y-4">
        <h3 class="text-sm font-bold text-gray-900 dark:text-white border-b border-gray-100 dark:border-slate-800 pb-3"><?= __('employees.photo') ?></h3>
        <?php
          $avatarField   = 'avatar';
          $removeField   = 'remove_avatar';
          $avatarCurrent = $user['avatar'] ?? ($employee['photo'] ?? null);
          $avatarName    = $displayName;
          require ROOT . '/views/partials/avatar-upload.php';
        ?>
      </div>

      <!-- Identity Fields -->
      <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm space-y-5">
        <h3 class="text-sm font-bold text-gray-900 dark:text-white border-b border-gray-100 dark:border-slate-800 pb-3"><?= __('employees.personal_details') ?></h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('employees.first_name') ?> *</label>
            <input type="text" name="first_name" x-ref="firstName" value="<?= e($employee['first_name'] ?? '') ?>"
                   class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
          </div>
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('employees.last_name') ?> *</label>
            <input type="text" name="last_name" x-ref="lastName" value="<?= e($employee['last_name'] ?? '') ?>"
                   class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('employees.gender') ?></label>
            <select name="gender" class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3 py-2.5 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 dark:bg-slate-800 dark:text-white">
              <option value="male" <?= ($employee['gender'] ?? 'male') === 'male' ? 'selected' : '' ?>><?= __('employees.male') ?></option>
              <option value="female" <?= ($employee['gender'] ?? '') === 'female' ? 'selected' : '' ?>><?= __('employees.female') ?></option>
              <option value="other" <?= ($employee['gender'] ?? '') === 'other' ? 'selected' : '' ?>><?= __('employees.other') ?></option>
            </select>
          </div>

          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('employees.date_of_birth') ?></label>
            <input type="date" name="date_of_birth" value="<?= e($employee['date_of_birth'] ?? '') ?>"
                   class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3.5 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
          </div>

          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 flex items-center justify-between">
              <span><?= __('employees.blood_type') ?></span>
              <span class="text-[10px] text-rose-600 font-bold"><?= __('employees.emergency_badge') ?></span>
            </label>
            <select name="blood_type" class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3 py-2.5 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 dark:bg-slate-800 dark:text-white">
              <option value=""><?= __('employees.select_blood_type') ?></option>
              <?php foreach (['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', '0+', '0-'] as $bt): ?>
                <option value="<?= $bt ?>" <?= ($employee['blood_type'] ?? '') === $bt ? 'selected' : '' ?>><?= $bt ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
      </div>

      <!-- Contact Details -->
      <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm space-y-5">
        <h3 class="text-sm font-bold text-gray-900 dark:text-white border-b border-gray-100 dark:border-slate-800 pb-3"><?= __('employees.contact_details') ?></h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('employees.email') ?></label>
            <input type="email" value="<?= e($user['email']) ?>" disabled
                   class="mt-1 w-full rounded-xl border border-gray-200 dark:border-slate-700 bg-gray-50 dark:bg-slate-800/50 px-3.5 py-2.5 text-sm text-gray-500 cursor-not-allowed">
            <span class="text-[11px] text-gray-400 mt-1 inline-block"><?= __('employees.email_readonly_note') ?></span>
          </div>

          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('employees.phone') ?></label>
            <input type="text" name="phone" value="<?= e($employee['phone'] ?? '') ?>" placeholder="+90 5xx xxx xx xx"
                   class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('employees.city') ?></label>
            <input type="text" name="city" value="<?= e($employee['city'] ?? '') ?>" placeholder="<?= __('employees.city_placeholder') ?>"
                   class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
          </div>
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('employees.country') ?></label>
            <select name="country" class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3.5 py-2.5 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
              <?php foreach (app_countries() as $cName): ?>
                <option value="<?= e($cName) ?>" <?= (($employee['country'] ?? 'Turkey') === $cName || (($employee['country'] ?? '') === 'Türkiye' && $cName === 'Turkey')) ? 'selected' : '' ?>><?= e($cName) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('employees.address') ?></label>
          <textarea name="address" rows="2" placeholder="<?= __('employees.address_placeholder') ?>"
                    class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3.5 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600"><?= e($employee['address'] ?? '') ?></textarea>
        </div>
      </div>

      <!-- Social Media Card (Optional) -->
      <?php if (!empty($enableSocialLinks)): ?>
        <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm space-y-4">
          <div class="border-b border-gray-100 dark:border-slate-800 pb-3 flex items-center justify-between">
            <div>
              <div class="flex items-center gap-2">
                <h3 class="text-sm font-bold text-gray-900 dark:text-white"><?= __('employees.social_media_title') ?></h3>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-gray-100 dark:bg-slate-800 text-gray-600 border border-gray-200 dark:border-slate-700"><?= __('general.optional') ?></span>
              </div>
              <p class="text-xs text-gray-500 mt-0.5"><?= __('employees.social_media_subtitle') ?></p>
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <!-- LinkedIn -->
            <div>
              <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-blue-700 fill-current" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                <span><?= __('employees.social_linkedin') ?></span>
              </label>
              <input type="text" name="social_linkedin" value="<?= e($socialLinks['linkedin'] ?? '') ?>" placeholder="https://linkedin.com/in/username"
                     class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
            </div>

            <!-- GitHub -->
            <div>
              <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-gray-800 dark:text-slate-100 fill-current" viewBox="0 0 24 24"><path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.53 1.032 1.53 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z"/></svg>
                <span><?= __('employees.social_github') ?></span>
              </label>
              <input type="text" name="social_github" value="<?= e($socialLinks['github'] ?? '') ?>" placeholder="https://github.com/username"
                     class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
            </div>

            <!-- X / Twitter -->
            <div>
              <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-gray-900 dark:text-white fill-current" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                <span><?= __('employees.social_twitter') ?></span>
              </label>
              <input type="text" name="social_twitter" value="<?= e($socialLinks['twitter'] ?? '') ?>" placeholder="@username veya https://x.com/username"
                     class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
            </div>

            <!-- Instagram -->
            <div>
              <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-pink-600 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.79-4 4-4s4 1.79 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                <span><?= __('employees.social_instagram') ?></span>
              </label>
              <input type="text" name="social_instagram" value="<?= e($socialLinks['instagram'] ?? '') ?>" placeholder="@username veya https://instagram.com/username"
                     class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
            </div>
          </div>

          <!-- Website -->
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 flex items-center gap-1.5">
              <svg class="w-3.5 h-3.5 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
              <span><?= __('employees.social_website') ?></span>
            </label>
            <input type="text" name="social_website" value="<?= e($socialLinks['website'] ?? '') ?>" placeholder="https://example.com"
                   class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
          </div>
        </div>
      <?php endif; ?>
    </div>

    <!-- TAB 2: EMERGENCY CONTACT -->
    <div x-show="activeTab === 'emergency'" class="space-y-6" style="display: none;">
      
      <!-- Notice Alert -->
      <div class="rounded-2xl bg-rose-50 border border-rose-200/80 p-5 flex items-start gap-4">
        <div class="h-10 w-10 rounded-xl bg-rose-500/10 text-rose-600 flex items-center justify-center shrink-0">
          <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        </div>
        <div>
          <h4 class="text-sm font-bold text-rose-900"><?= __('general.emergency') ?> & <?= __('employees.tab_emergency') ?></h4>
          <p class="text-xs text-rose-700 mt-1 leading-relaxed">
            <?= __('employees.emergency_notice') ?>
          </p>
        </div>
      </div>

      <!-- Emergency Contact Fields -->
      <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm space-y-5">
        <h3 class="text-sm font-bold text-gray-900 dark:text-white border-b border-gray-100 dark:border-slate-800 pb-3"><?= __('employees.emergency_contact') ?></h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('employees.emergency_contact_name') ?></label>
            <input type="text" name="emergency_contact_name" value="<?= e($employee['emergency_contact_name'] ?? '') ?>" placeholder="<?= __('employees.emergency_name_placeholder') ?>"
                   class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
          </div>

          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('employees.emergency_contact_relation') ?></label>
            <input type="text" name="emergency_contact_relation" value="<?= e($employee['emergency_contact_relation'] ?? '') ?>" placeholder="<?= __('employees.relation_placeholder') ?>"
                   class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
          </div>
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('employees.emergency_contact_phone') ?></label>
          <input type="text" name="emergency_contact_phone" value="<?= e($employee['emergency_contact_phone'] ?? '') ?>" placeholder="+90 5xx xxx xx xx"
                 class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
        </div>
      </div>

    </div>

    <!-- TAB 3: COMPANY & JOB OVERVIEW -->
    <div x-show="activeTab === 'job'" class="space-y-6" style="display: none;">
      <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm space-y-5">
        <div class="flex items-center justify-between border-b border-gray-100 dark:border-slate-800 pb-3">
          <h3 class="text-sm font-bold text-gray-900 dark:text-white"><?= __('employees.job_overview') ?></h3>
          <span class="text-xs text-gray-400"><?= __('employees.official_records_label') ?></span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 text-xs">
          <div class="p-3.5 rounded-xl bg-gray-50 dark:bg-slate-800/50 border border-gray-100 dark:border-slate-800 space-y-1">
            <span class="text-gray-400 font-medium"><?= __('general.company') ?></span>
            <p class="font-bold text-gray-900 dark:text-white text-sm"><?= e($company['name'] ?? APP_NAME) ?></p>
          </div>

          <div class="p-3.5 rounded-xl bg-gray-50 dark:bg-slate-800/50 border border-gray-100 dark:border-slate-800 space-y-1">
            <span class="text-gray-400 font-medium"><?= __('employees.department') ?></span>
            <p class="font-bold text-gray-900 dark:text-white text-sm"><?= e($employee['department_name'] ?? __('employees.not_specified')) ?></p>
          </div>

          <div class="p-3.5 rounded-xl bg-gray-50 dark:bg-slate-800/50 border border-gray-100 dark:border-slate-800 space-y-1">
            <span class="text-gray-400 font-medium"><?= __('employees.position') ?></span>
            <p class="font-bold text-gray-900 dark:text-white text-sm"><?= e($employee['position_title'] ?? __('employees.not_specified')) ?></p>
          </div>

          <div class="p-3.5 rounded-xl bg-gray-50 dark:bg-slate-800/50 border border-gray-100 dark:border-slate-800 space-y-1">
            <span class="text-gray-400 font-medium"><?= __('employees.manager') ?></span>
            <p class="font-bold text-gray-900 dark:text-white text-sm"><?= e($employee['manager_name'] ?? __('departments.none')) ?></p>
          </div>

          <div class="p-3.5 rounded-xl bg-gray-50 dark:bg-slate-800/50 border border-gray-100 dark:border-slate-800 space-y-1">
            <span class="text-gray-400 font-medium"><?= __('employees.hire_date') ?></span>
            <p class="font-bold text-gray-900 dark:text-white text-sm"><?= !empty($employee['hire_date']) ? date('d.m.Y', strtotime($employee['hire_date'])) : __('employees.not_specified') ?></p>
          </div>

          <div class="p-3.5 rounded-xl bg-gray-50 dark:bg-slate-800/50 border border-gray-100 dark:border-slate-800 space-y-1">
            <span class="text-gray-400 font-medium"><?= __('employees.employment_type') ?></span>
            <p class="font-bold text-gray-900 dark:text-white text-sm capitalize"><?= str_replace('_', ' ', e($employee['employment_type'] ?? 'full_time')) ?></p>
          </div>
        </div>
      </div>
    </div>

    <!-- TAB 4: SECURITY & PREFERENCES -->
    <div x-show="activeTab === 'security'" class="space-y-6" style="display: none;">
      
      <!-- Preferences: Language -->
      <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm space-y-4">
        <h3 class="text-sm font-bold text-gray-900 dark:text-white border-b border-gray-100 dark:border-slate-800 pb-3"><?= __('employees.interface_language') ?></h3>
        
        <div class="max-w-md">
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('employees.interface_language') ?></label>
          <select name="language" class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3 py-2.5 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 dark:bg-slate-800 dark:text-white">
            <option value="default" <?= empty($user['has_custom_language']) ? 'selected' : '' ?>>
              🌐 <?= __('settings.system_default') ?> (<?= e(APP_LANGUAGES[system_default_language()] ?? '') ?>)
            </option>
            <?php foreach (APP_LANGUAGES as $code => $lbl): ?>
              <option value="<?= $code ?>" <?= (!empty($user['has_custom_language']) && ($user['language'] ?? '') === $code) ? 'selected' : '' ?>>
                <?= language_flag($code) ?> <?= e($lbl) ?> (<?= strtoupper($code) ?>)
              </option>
            <?php endforeach; ?>
          </select>
          <span class="text-[11px] text-gray-400 mt-1 inline-block"><?= __('employees.language_preference_note') ?></span>
        </div>
      </div>

      <!-- Password Change -->
      <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm space-y-4">
        <div class="border-b border-gray-100 dark:border-slate-800 pb-3">
          <h3 class="text-sm font-bold text-gray-900 dark:text-white"><?= __('general.change_password') ?></h3>
          <p class="text-xs text-gray-400 mt-0.5"><?= __('employees.leave_blank_password') ?></p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('employees.new_password') ?></label>
            <input type="password" name="password" x-ref="pwdInput" x-model="password" minlength="6" placeholder="<?= __('employees.min_characters_placeholder') ?>"
                   class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
          </div>

          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('employees.confirm_new_password') ?></label>
            <input type="password" name="password_confirmation" x-ref="pwdConfirmInput" x-model="passwordConfirm" minlength="6" placeholder="<?= __('employees.retype_password_placeholder') ?>"
                   :class="passwordMismatch ? 'border-rose-400 focus:border-rose-500' : 'border-gray-300 dark:border-slate-700 focus:border-blue-600'"
                   class="mt-1 w-full rounded-xl border px-3.5 py-2.5 text-sm focus:outline-none focus:ring-1">
          </div>
        </div>

        <div x-show="passwordMismatch" x-cloak class="text-xs text-rose-600 font-medium">
          <?= __('employees.password_mismatch') ?>
        </div>
      </div>

      <!-- Session & Audit Summary -->
      <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm space-y-4">
        <h3 class="text-sm font-bold text-gray-900 dark:text-white border-b border-gray-100 dark:border-slate-800 pb-3"><?= __('employees.security_summary') ?></h3>

        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
          <div class="p-3 rounded-xl bg-gray-50 dark:bg-slate-800/50 border border-gray-100 dark:border-slate-800">
            <dt class="text-gray-400"><?= __('employees.last_login') ?></dt>
            <dd class="font-bold text-gray-800 dark:text-slate-100 text-sm mt-0.5">
              <?= !empty($user['last_login_at']) ? date('d.m.Y H:i:s', strtotime($user['last_login_at'])) : __('employees.never_logged_in') ?>
            </dd>
          </div>

          <div class="p-3 rounded-xl bg-gray-50 dark:bg-slate-800/50 border border-gray-100 dark:border-slate-800">
            <dt class="text-gray-400"><?= __('employees.member_since') ?></dt>
            <dd class="font-bold text-gray-800 dark:text-slate-100 text-sm mt-0.5">
              <?= !empty($user['created_at']) ? date('d.m.Y', strtotime($user['created_at'])) : date('d.m.Y') ?>
            </dd>
          </div>
        </dl>
      </div>

    </div>

    <!-- Sticky Bottom Submit Action Bar -->
    <div class="sticky bottom-4 z-20 bg-white dark:bg-slate-900/90 backdrop-blur-md p-4 rounded-2xl border border-gray-200 dark:border-slate-700/80 shadow-lg flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
      <div class="flex items-center gap-2">
        <span class="text-xs text-gray-500 hidden sm:inline">
          <?= __('employees.profile_subtitle') ?>
        </span>
        <div x-show="errorMessage" x-cloak class="text-xs text-rose-600 font-semibold px-2.5 py-1 rounded-lg bg-rose-50 border border-rose-200" x-text="errorMessage"></div>
      </div>
      <div class="flex items-center gap-3 w-full sm:w-auto justify-end">
        <a href="<?= url('dashboard') ?>" class="rounded-xl bg-gray-100 dark:bg-slate-800 px-5 py-2.5 text-xs font-semibold text-gray-700 dark:text-slate-300 hover:bg-gray-200 dark:hover:bg-slate-700 transition">
          <?= __('general.cancel') ?>
        </a>
        <button type="submit" 
                class="rounded-xl bg-blue-600 px-6 py-2.5 text-xs font-bold text-white shadow-lg shadow-blue-500/25 hover:bg-blue-700 active:scale-95 transition cursor-pointer">
          <?= __('employees.save_profile') ?>
        </button>
      </div>
    </div>

  </form>

</div>
