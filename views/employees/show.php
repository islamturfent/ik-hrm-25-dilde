<?php
/**
 * Employee Detail View (Matching User's Reference Screenshot)
 * Features Left-Column Summary Profile Card and Right-Column Tab System:
 * - Basic Info
 * - Employment
 * - Contact
 * - Banking
 * - Certifications
 * - Documents
 */

$empCode = !empty($employee['employee_code']) ? $employee['employee_code'] : ('EMP' . str_pad((string)$employee['id'], 6, '0', STR_PAD_LEFT));
$initialTab = $_GET['tab'] ?? 'basic';
$isPrivilegedOrSelf = Auth::isHR() || (Auth::id() && (int)Auth::id() === (int)($employee['user_id'] ?? 0));
if (!in_array($initialTab, ['basic', 'employment', 'contact', 'banking', 'certifications', 'documents'], true)) {
    $initialTab = 'basic';
}

$enableSocialLinks = (company_setting('enable_social_links', '1') === '1');
$socialLinks = [];
if ($enableSocialLinks && !empty($employee['social_links'])) {
    $decoded = json_decode($employee['social_links'], true);
    if (is_array($decoded)) {
        $socialLinks = array_filter($decoded, fn($v) => trim((string)$v) !== '');
    }
}
?>

<div class="space-y-6" 
     x-data="{ 
       currentTab: '<?= e($initialTab) ?>',
       certModalOpen: false,
       docModalOpen: false 
     }">

  <!-- Breadcrumb & Back Action -->
  <div class="flex items-center justify-between">
    <div class="flex items-center gap-2 text-xs sm:text-sm text-gray-500 dark:text-slate-400">
      <a href="<?= url('employees') ?>" class="hover:text-emerald-600 dark:hover:text-emerald-400 transition flex items-center gap-1 font-medium">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        <span><?= __('employees.back_to_list') ?></span>
      </a>
      <span>/</span>
      <span class="text-gray-900 dark:text-white font-semibold truncate"><?= e($employee['first_name'] . ' ' . $employee['last_name']) ?></span>
    </div>

    <?php if (Auth::isHR()): ?>
      <div class="flex items-center gap-2">
        <a href="<?= url('employees/' . $employee['id'] . '/edit') ?>" 
           class="inline-flex items-center gap-1.5 rounded-xl bg-blue-50 dark:bg-blue-950/60 hover:bg-blue-100 text-blue-600 dark:text-blue-400 px-3.5 py-1.5 text-xs font-semibold border border-blue-200 dark:border-blue-900/60 transition">
          <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
          <span><?= __('general.edit') ?></span>
        </a>

        <form method="POST" action="<?= url('employees/' . $employee['id'] . '/delete') ?>" onsubmit="return confirm('<?= __('employees.confirm_delete_employee') ?>');" class="inline">
          <?= csrf_field() ?>
          <button type="submit" 
                  class="inline-flex items-center gap-1.5 rounded-xl bg-rose-50 dark:bg-rose-950/60 hover:bg-rose-100 text-rose-600 dark:text-rose-400 px-3.5 py-1.5 text-xs font-semibold border border-rose-200 dark:border-rose-900/60 transition">
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
            <span><?= __('general.terminate') ?></span>
          </button>
        </form>
      </div>
    <?php endif; ?>
  </div>

  <!-- Main 2-Column Layout (Matching Screenshot) -->
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    
    <!-- LEFT COLUMN: Employee Profile Summary Card -->
    <div class="lg:col-span-4 xl:col-span-3 space-y-6">
      <div class="rounded-2xl bg-white dark:bg-slate-900 border border-gray-200/90 dark:border-slate-800 p-6 shadow-xs flex flex-col items-center text-center">
        <!-- Big Round Avatar -->
        <img src="<?= e(avatar_url($employee['photo'] ?? null, $employee['first_name'] . ' ' . $employee['last_name'])) ?>" 
             alt="<?= e($employee['first_name'] . ' ' . $employee['last_name']) ?>" 
             class="h-28 w-28 sm:h-32 sm:w-32 rounded-full object-cover ring-4 ring-gray-100 dark:ring-slate-800 shadow-md">

        <!-- Name & Title -->
        <h1 class="text-xl font-extrabold text-gray-900 dark:text-white mt-4 leading-tight">
          <?= e($employee['first_name'] . ' ' . $employee['last_name']) ?>
        </h1>
        <p class="text-sm font-medium text-gray-500 dark:text-slate-400 mt-1">
          <?= e($employee['position_title'] ?? 'Staff') ?>
        </p>

        <!-- Status Pill Badge -->
        <div class="mt-2.5">
          <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold capitalize border"
                class="<?= ($employee['status'] === 'active') ? 'bg-emerald-50 dark:bg-emerald-950/70 text-emerald-600 dark:text-emerald-400 border-emerald-200 dark:border-emerald-800/60' : 'bg-gray-100 dark:bg-slate-800 text-gray-600 dark:text-slate-400 border-gray-200 dark:border-slate-700' ?>">
            <?= e($employee['status'] ?? 'active') ?>
          </span>
        </div>

        <!-- Divider Line -->
        <div class="w-full my-5 border-t border-gray-100 dark:border-slate-800"></div>

        <!-- Vertical Metadata List with Icons (matching screenshot exactly) -->
        <div class="w-full space-y-3.5 text-xs text-left">
          <!-- Employee ID -->
          <div class="flex items-center gap-3 text-gray-700 dark:text-slate-300">
            <svg class="h-4 w-4 shrink-0 text-gray-400 dark:text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
            <span class="truncate"><span class="text-gray-400 dark:text-slate-500 font-medium"><?= __('employees.employee_id') ?>:</span> <span class="font-semibold text-gray-900 dark:text-white"><?= e($empCode) ?></span></span>
          </div>

          <!-- Email -->
          <div class="flex items-center gap-3 text-gray-700 dark:text-slate-300 min-w-0">
            <svg class="h-4 w-4 shrink-0 text-gray-400 dark:text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
            <span class="truncate font-medium"><?= e($employee['email']) ?></span>
          </div>

          <!-- Phone -->
          <div class="flex items-center gap-3 text-gray-700 dark:text-slate-300">
            <svg class="h-4 w-4 shrink-0 text-gray-400 dark:text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
            </svg>
            <span class="font-medium"><?= e($employee['phone'] ?? '—') ?></span>
          </div>

          <!-- Date of Birth (DOB) -->
          <div class="flex items-center gap-3 text-gray-700 dark:text-slate-300">
            <svg class="h-4 w-4 shrink-0 text-gray-400 dark:text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 15.546c-.523 0-1.046.151-1.5.454a2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.701 2.701 0 00-1.5-.454M9 6v2m3-2v2m3-2v2M9 3h.01M12 3h.01M15 3h.01M3 21h18M3 10h18M5 10v10h14V10"/>
            </svg>
            <span><span class="text-gray-400 dark:text-slate-500 font-medium"><?= __('employees.dob') ?>:</span> <span class="font-semibold text-gray-900 dark:text-white"><?= e($employee['date_of_birth'] ?? '—') ?></span></span>
          </div>

          <!-- Joined / Hire Date -->
          <div class="flex items-center gap-3 text-gray-700 dark:text-slate-300">
            <svg class="h-4 w-4 shrink-0 text-gray-400 dark:text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <span><span class="text-gray-400 dark:text-slate-500 font-medium"><?= __('employees.joined') ?>:</span> <span class="font-semibold text-gray-900 dark:text-white"><?= e($employee['hire_date'] ?? '—') ?></span></span>
          </div>

          <!-- Department -->
          <div class="flex items-center gap-3 text-gray-700 dark:text-slate-300">
            <svg class="h-4 w-4 shrink-0 text-gray-400 dark:text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
            </svg>
            <span class="font-medium truncate"><?= e($employee['department_name'] ?? '—') ?></span>
          </div>

          <!-- Branch -->
          <div class="flex items-center gap-3 text-gray-700 dark:text-slate-300">
            <svg class="h-4 w-4 shrink-0 text-gray-400 dark:text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21H5a2 2 0 01-2-2V7a2 2 0 012-2h3l2-2h4l2 2h3a2 2 0 012 2v12a2 2 0 01-2 2z"/>
            </svg>
            <span class="font-medium truncate"><?= e(!empty($employee['branch']) ? $employee['branch'] : 'Main Office') ?></span>
          </div>
        </div>

        <?php if (!empty($socialLinks)): ?>
          <div class="w-full pt-4 mt-5 border-t border-gray-100 dark:border-slate-800">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-gray-400 dark:text-slate-500 mb-2.5 text-left"><?= __('employees.social_media_title') ?></p>
            <div class="flex items-center gap-2 flex-wrap">
              <?php if (!empty($socialLinks['linkedin'])): ?>
                <a href="<?= e(format_social_url('linkedin', $socialLinks['linkedin'])) ?>" target="_blank" class="p-2 rounded-xl bg-blue-50 dark:bg-slate-800 text-blue-600 hover:bg-blue-100 transition" title="LinkedIn">
                  <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                </a>
              <?php endif; ?>
              <?php if (!empty($socialLinks['github'])): ?>
                <a href="<?= e(format_social_url('github', $socialLinks['github'])) ?>" target="_blank" class="p-2 rounded-xl bg-gray-100 dark:bg-slate-800 text-gray-800 dark:text-slate-200 hover:bg-gray-200 transition" title="GitHub">
                  <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.53 1.032 1.53 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z"/></svg>
                </a>
              <?php endif; ?>
              <?php if (!empty($socialLinks['twitter'])): ?>
                <a href="<?= e(format_social_url('twitter', $socialLinks['twitter'])) ?>" target="_blank" class="p-2 rounded-xl bg-gray-100 dark:bg-slate-800 text-gray-800 dark:text-slate-200 hover:bg-gray-200 transition" title="X">
                  <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                </a>
              <?php endif; ?>
            </div>
          </div>
        <?php endif; ?>

      </div>
    </div>

    <!-- RIGHT COLUMN: Modern Tab Navigation & Tab Content Cards -->
    <div class="lg:col-span-8 xl:col-span-9 space-y-6">

      <!-- Navigation Pill Bar (Matching Screenshot: Basic Info | Employment | Contact | Banking | Certifications | Documents) -->
      <div class="flex items-center gap-1.5 sm:gap-2 overflow-x-auto p-1.5 bg-gray-100/90 dark:bg-slate-900 rounded-2xl border border-gray-200/90 dark:border-slate-800 text-xs sm:text-sm font-semibold scrollbar-none">
        
        <!-- Tab 1: Basic Info -->
        <button type="button" @click="currentTab = 'basic'"
                class="px-4 py-2.5 rounded-xl transition shrink-0"
                :class="currentTab === 'basic' 
                  ? 'bg-white dark:bg-slate-800 text-gray-900 dark:text-white shadow-xs border border-gray-200/80 dark:border-slate-700 font-bold' 
                  : 'text-gray-500 dark:text-slate-400 hover:text-gray-900 dark:hover:text-white'">
          <?= __('employees.tab_basic_info') ?>
        </button>

        <!-- Tab 2: Employment -->
        <button type="button" @click="currentTab = 'employment'"
                class="px-4 py-2.5 rounded-xl transition shrink-0"
                :class="currentTab === 'employment' 
                  ? 'bg-white dark:bg-slate-800 text-gray-900 dark:text-white shadow-xs border border-gray-200/80 dark:border-slate-700 font-bold' 
                  : 'text-gray-500 dark:text-slate-400 hover:text-gray-900 dark:hover:text-white'">
          <?= __('employees.tab_employment') ?>
        </button>

        <!-- Tab 3: Contact -->
        <button type="button" @click="currentTab = 'contact'"
                class="px-4 py-2.5 rounded-xl transition shrink-0"
                :class="currentTab === 'contact' 
                  ? 'bg-white dark:bg-slate-800 text-gray-900 dark:text-white shadow-xs border border-gray-200/80 dark:border-slate-700 font-bold' 
                  : 'text-gray-500 dark:text-slate-400 hover:text-gray-900 dark:hover:text-white'">
          <?= __('employees.tab_contact') ?>
        </button>

        <!-- Tab 4: Banking -->
        <button type="button" @click="currentTab = 'banking'"
                class="px-4 py-2.5 rounded-xl transition shrink-0"
                :class="currentTab === 'banking' 
                  ? 'bg-white dark:bg-slate-800 text-gray-900 dark:text-white shadow-xs border border-gray-200/80 dark:border-slate-700 font-bold' 
                  : 'text-gray-500 dark:text-slate-400 hover:text-gray-900 dark:hover:text-white'">
          <?= __('employees.tab_banking') ?>
        </button>

        <!-- Tab 5: Certifications -->
        <button type="button" @click="currentTab = 'certifications'"
                class="px-4 py-2.5 rounded-xl transition shrink-0"
                :class="currentTab === 'certifications' 
                  ? 'bg-white dark:bg-slate-800 text-gray-900 dark:text-white shadow-xs border border-gray-200/80 dark:border-slate-700 font-bold' 
                  : 'text-gray-500 dark:text-slate-400 hover:text-gray-900 dark:hover:text-white'">
          <span><?= __('employees.tab_certifications') ?></span>
          <span class="ml-1 px-1.5 py-0.2 rounded-full text-[10px] bg-gray-200 dark:bg-slate-700 text-gray-700 dark:text-slate-300"><?= count($certifications) ?></span>
        </button>

        <?php if ($isPrivilegedOrSelf): ?>
        <!-- Tab 6: Documents -->
        <button type="button" @click="currentTab = 'documents'"
                class="px-4 py-2.5 rounded-xl transition shrink-0"
                :class="currentTab === 'documents' 
                  ? 'bg-white dark:bg-slate-800 text-gray-900 dark:text-white shadow-xs border border-gray-200/80 dark:border-slate-700 font-bold' 
                  : 'text-gray-500 dark:text-slate-400 hover:text-gray-900 dark:hover:text-white'">
          <span><?= __('employees.tab_documents') ?></span>
          <span class="ml-1 px-1.5 py-0.2 rounded-full text-[10px] bg-gray-200 dark:bg-slate-700 text-gray-700 dark:text-slate-300"><?= count($documents) ?></span>
        </button>
        <?php endif; ?>
      </div>

      <!-- TAB 1 CONTENT: Basic Information (Matching Screenshot Layout) -->
      <div x-show="currentTab === 'basic'" x-transition:enter="transition ease-out duration-150"
           class="rounded-2xl bg-white dark:bg-slate-900 border border-gray-200/90 dark:border-slate-800 p-6 sm:p-7 shadow-xs">
        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-6">
          <?= __('employees.basic_information') ?>
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-y-6 gap-x-8 text-sm">
          <!-- Full Name -->
          <div>
            <p class="text-xs text-gray-500 dark:text-slate-400 font-medium"><?= __('employees.full_name') ?></p>
            <p class="text-base font-bold text-gray-900 dark:text-white mt-1"><?= e($employee['first_name'] . ' ' . $employee['last_name']) ?></p>
          </div>

          <!-- Employee ID -->
          <div>
            <p class="text-xs text-gray-500 dark:text-slate-400 font-medium"><?= __('employees.employee_id') ?></p>
            <p class="text-base font-bold text-gray-900 dark:text-white mt-1"><?= e($empCode) ?></p>
          </div>

          <!-- Email -->
          <div>
            <p class="text-xs text-gray-500 dark:text-slate-400 font-medium"><?= __('employees.email') ?></p>
            <p class="text-base font-bold text-gray-900 dark:text-white mt-1"><?= e($employee['email']) ?></p>
          </div>

          <!-- Phone Number -->
          <div>
            <p class="text-xs text-gray-500 dark:text-slate-400 font-medium"><?= __('employees.phone') ?></p>
            <p class="text-base font-bold text-gray-900 dark:text-white mt-1"><?= e($employee['phone'] ?? '—') ?></p>
          </div>

          <!-- Employee Code -->
          <div>
            <p class="text-xs text-gray-500 dark:text-slate-400 font-medium"><?= __('employees.employee_code') ?></p>
            <p class="text-base font-bold text-gray-900 dark:text-white mt-1"><?= e(!empty($employee['employee_code']) ? $employee['employee_code'] : $employee['id']) ?></p>
          </div>

          <!-- Date of Birth -->
          <div>
            <p class="text-xs text-gray-500 dark:text-slate-400 font-medium"><?= __('employees.date_of_birth') ?></p>
            <p class="text-base font-bold text-gray-900 dark:text-white mt-1"><?= e($employee['date_of_birth'] ?? '—') ?></p>
          </div>

          <!-- Gender -->
          <div>
            <p class="text-xs text-gray-500 dark:text-slate-400 font-medium"><?= __('employees.gender') ?></p>
            <p class="text-base font-bold text-gray-900 dark:text-white mt-1 capitalize"><?= e($employee['gender'] ?? '—') ?></p>
          </div>

          <!-- Blood Type -->
          <div>
            <p class="text-xs text-gray-500 dark:text-slate-400 font-medium"><?= __('employees.blood_type') ?></p>
            <p class="text-base font-bold text-gray-900 dark:text-white mt-1"><?= e($employee['blood_type'] ?? '—') ?></p>
          </div>

          <!-- National ID / Passport -->
          <div>
            <p class="text-xs text-gray-500 dark:text-slate-400 font-medium"><?= __('employees.national_id') ?></p>
            <p class="text-base font-bold text-gray-900 dark:text-white mt-1">
              <?php
                $rawNid = trim((string)($employee['national_id'] ?? ''));
                if ($rawNid === '') {
                    echo '—';
                } elseif ($isPrivilegedOrSelf) {
                    echo e($rawNid);
                } else {
                    echo e(mb_substr($rawNid, 0, 3) . '*****' . mb_substr($rawNid, -2));
                }
              ?>
            </p>
          </div>
        </div>
      </div>

      <!-- TAB 2 CONTENT: Employment Information -->
      <div x-show="currentTab === 'employment'" x-transition:enter="transition ease-out duration-150"
           class="rounded-2xl bg-white dark:bg-slate-900 border border-gray-200/90 dark:border-slate-800 p-6 sm:p-7 shadow-xs" style="display: none;">
        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-6">
          <?= __('employees.employment_information') ?>
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-y-6 gap-x-8 text-sm">
          <!-- Department -->
          <div>
            <p class="text-xs text-gray-500 dark:text-slate-400 font-medium"><?= __('employees.department') ?></p>
            <p class="text-base font-bold text-gray-900 dark:text-white mt-1"><?= e($employee['department_name'] ?? '—') ?></p>
          </div>

          <!-- Position / Designation -->
          <div>
            <p class="text-xs text-gray-500 dark:text-slate-400 font-medium"><?= __('employees.designation') ?></p>
            <p class="text-base font-bold text-gray-900 dark:text-white mt-1"><?= e($employee['position_title'] ?? '—') ?></p>
          </div>

          <!-- Branch -->
          <div>
            <p class="text-xs text-gray-500 dark:text-slate-400 font-medium"><?= __('employees.branch') ?></p>
            <p class="text-base font-bold text-gray-900 dark:text-white mt-1"><?= e(!empty($employee['branch']) ? $employee['branch'] : 'Main Office') ?></p>
          </div>

          <!-- Direct Manager -->
          <div>
            <p class="text-xs text-gray-500 dark:text-slate-400 font-medium"><?= __('employees.manager') ?></p>
            <p class="text-base font-bold text-gray-900 dark:text-white mt-1"><?= e($employee['manager_name'] ?? __('departments.none')) ?></p>
          </div>

          <!-- Employment Type -->
          <div>
            <p class="text-xs text-gray-500 dark:text-slate-400 font-medium"><?= __('employees.employment_type') ?></p>
            <p class="text-base font-bold text-gray-900 dark:text-white mt-1 capitalize"><?= str_replace('_', ' ', e($employee['employment_type'] ?? 'full_time')) ?></p>
          </div>

          <!-- Hire Date -->
          <div>
            <p class="text-xs text-gray-500 dark:text-slate-400 font-medium"><?= __('employees.hire_date') ?></p>
            <p class="text-base font-bold text-gray-900 dark:text-white mt-1"><?= e($employee['hire_date'] ?? '—') ?></p>
          </div>

          <!-- Status -->
          <div>
            <p class="text-xs text-gray-500 dark:text-slate-400 font-medium"><?= __('general.status') ?></p>
            <div class="mt-1"><?= status_badge($employee['status']) ?></div>
          </div>

          <!-- Termination Date (if any) -->
          <?php if (!empty($employee['termination_date'])): ?>
            <div>
              <p class="text-xs text-gray-500 dark:text-slate-400 font-medium"><?= __('employees.termination_date') ?></p>
              <p class="text-base font-bold text-rose-600 mt-1"><?= e($employee['termination_date']) ?></p>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <!-- TAB 3 CONTENT: Contact & Emergency Information -->
      <div x-show="currentTab === 'contact'" x-transition:enter="transition ease-out duration-150"
           class="rounded-2xl bg-white dark:bg-slate-900 border border-gray-200/90 dark:border-slate-800 p-6 sm:p-7 shadow-xs" style="display: none;">
        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-6">
          <?= __('employees.contact_information') ?>
        </h2>

        <div class="space-y-6">
          <!-- General Contact -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-y-6 gap-x-8 text-sm">
            <div>
              <p class="text-xs text-gray-500 dark:text-slate-400 font-medium"><?= __('employees.email') ?></p>
              <p class="text-base font-bold text-gray-900 dark:text-white mt-1"><?= e($employee['email']) ?></p>
            </div>

            <div>
              <p class="text-xs text-gray-500 dark:text-slate-400 font-medium"><?= __('employees.phone') ?></p>
              <p class="text-base font-bold text-gray-900 dark:text-white mt-1"><?= e($employee['phone'] ?? '—') ?></p>
            </div>

            <div class="md:col-span-2">
              <p class="text-xs text-gray-500 dark:text-slate-400 font-medium"><?= __('employees.address') ?></p>
              <p class="text-base font-bold text-gray-900 dark:text-white mt-1"><?= e($employee['address'] ?? '—') ?></p>
            </div>

            <div>
              <p class="text-xs text-gray-500 dark:text-slate-400 font-medium"><?= __('employees.city') ?></p>
              <p class="text-base font-bold text-gray-900 dark:text-white mt-1"><?= e($employee['city'] ?? '—') ?></p>
            </div>

            <div>
              <p class="text-xs text-gray-500 dark:text-slate-400 font-medium"><?= __('employees.country') ?></p>
              <p class="text-base font-bold text-gray-900 dark:text-white mt-1"><?= e($employee['country'] ?? '—') ?></p>
            </div>
          </div>

          <!-- Emergency Contact Section Banner -->
          <div class="p-5 rounded-2xl bg-rose-50/50 dark:bg-rose-950/20 border border-rose-200 dark:border-rose-900/60 mt-4">
            <h3 class="text-sm font-bold text-rose-800 dark:text-rose-300 flex items-center gap-2 mb-4">
              <span>🚨</span>
              <span><?= __('employees.emergency_contact') ?></span>
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
              <div>
                <p class="text-rose-600 dark:text-rose-400 font-medium"><?= __('employees.emergency_contact_name') ?></p>
                <p class="text-sm font-bold text-gray-900 dark:text-white mt-1"><?= e($employee['emergency_contact_name'] ?? '—') ?></p>
              </div>

              <div>
                <p class="text-rose-600 dark:text-rose-400 font-medium"><?= __('employees.emergency_contact_relation') ?></p>
                <p class="text-sm font-bold text-gray-900 dark:text-white mt-1"><?= e($employee['emergency_contact_relation'] ?? '—') ?></p>
              </div>

              <div>
                <p class="text-rose-600 dark:text-rose-400 font-medium"><?= __('employees.emergency_contact_phone') ?></p>
                <p class="text-sm font-bold text-gray-900 dark:text-white mt-1"><?= e($employee['emergency_contact_phone'] ?? '—') ?></p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- TAB 4 CONTENT: Banking & Compensation -->
      <div x-show="currentTab === 'banking'" x-transition:enter="transition ease-out duration-150"
           class="rounded-2xl bg-white dark:bg-slate-900 border border-gray-200/90 dark:border-slate-800 p-6 sm:p-7 shadow-xs" style="display: none;">
        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-6">
          <?= __('employees.banking_information') ?>
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-y-6 gap-x-8 text-sm">
          <!-- Bank Name -->
          <div>
            <p class="text-xs text-gray-500 dark:text-slate-400 font-medium"><?= __('employees.bank_account') ?></p>
            <p class="text-base font-bold text-gray-900 dark:text-white mt-1"><?= e($employee['bank_name'] ?? '—') ?></p>
          </div>

          <!-- IBAN -->
          <div>
            <p class="text-xs text-gray-500 dark:text-slate-400 font-medium"><?= __('employees.iban') ?></p>
            <p class="text-base font-mono font-bold text-gray-900 dark:text-white mt-1"><?= e($employee['iban'] ?? '—') ?></p>
          </div>

          <!-- Base Salary (Visible to HR/Admin) -->
          <?php if (Auth::isHR()): ?>
            <div>
              <p class="text-xs text-gray-500 dark:text-slate-400 font-medium"><?= __('employees.base_salary') ?></p>
              <p class="text-xl font-extrabold text-emerald-600 dark:text-emerald-400 mt-1">
                <?= number_format((float) ($employee['base_salary'] ?? 0), 2) ?> <?= e($employee['currency'] ?? 'USD') ?>
              </p>
            </div>

            <!-- Currency -->
            <div>
              <p class="text-xs text-gray-500 dark:text-slate-400 font-medium"><?= __('employees.currency') ?></p>
              <p class="text-base font-bold text-gray-900 dark:text-white mt-1"><?= e($employee['currency'] ?? 'USD') ?></p>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <!-- TAB 5 CONTENT: Certifications -->
      <div x-show="currentTab === 'certifications'" x-transition:enter="transition ease-out duration-150"
           class="rounded-2xl bg-white dark:bg-slate-900 border border-gray-200/90 dark:border-slate-800 p-6 sm:p-7 shadow-xs" style="display: none;">
        
        <div class="flex items-center justify-between mb-6 flex-wrap gap-3">
          <div>
            <h2 class="text-lg font-bold text-gray-900 dark:text-white">
              <?= __('employees.certifications_qualifications') ?>
            </h2>
            <p class="text-xs text-gray-500 dark:text-slate-400 mt-0.5"><?= count($certifications) ?> <?= __('general.records') ?></p>
          </div>

          <?php if (Auth::isHR()): ?>
            <button type="button" @click="certModalOpen = true"
                    class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white px-3.5 py-2 text-xs font-semibold shadow-xs transition">
              <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
              <span><?= __('employees.add_certification') ?></span>
            </button>
          <?php endif; ?>
        </div>

        <?php if (empty($certifications)): ?>
          <div class="py-12 text-center text-gray-400 dark:text-slate-500">
            <span class="text-3xl block mb-2 opacity-60">🎓</span>
            <p class="text-sm font-semibold"><?= __('employees.no_certifications') ?></p>
          </div>
        <?php else: ?>
          <div class="divide-y divide-gray-100 dark:divide-slate-800">
            <?php foreach ($certifications as $cert): ?>
              <div class="py-4 first:pt-0 last:pb-0 flex items-start justify-between gap-4">
                <div class="flex items-start gap-3.5 min-w-0">
                  <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-50 dark:bg-amber-950/40 text-amber-600 text-lg border border-amber-200 dark:border-amber-900/60 shadow-xs">
                    📜
                  </div>
                  <div class="min-w-0">
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white truncate"><?= e($cert['name']) ?></h3>
                    <p class="text-xs text-gray-500 dark:text-slate-400 mt-0.5"><?= e($cert['issuing_organization'] ?? '—') ?></p>
                    <div class="flex items-center gap-3 text-[11px] text-gray-400 dark:text-slate-500 mt-2 flex-wrap">
                      <?php if (!empty($cert['credential_id'])): ?>
                        <span class="px-2 py-0.5 rounded-md bg-gray-100 dark:bg-slate-800 text-gray-700 dark:text-slate-300 font-mono font-semibold">ID: <?= e($cert['credential_id']) ?></span>
                      <?php endif; ?>
                      <?php if (!empty($cert['issue_date'])): ?>
                        <span><?= __('employees.issue_date') ?>: <?= e($cert['issue_date']) ?></span>
                      <?php endif; ?>
                      <?php if (!empty($cert['expiry_date'])): ?>
                        <span>&bull;</span>
                        <span><?= __('employees.expiry_date') ?>: <?= e($cert['expiry_date']) ?></span>
                      <?php endif; ?>
                    </div>
                  </div>
                </div>

                <?php if (Auth::isHR()): ?>
                  <form method="POST" action="<?= url('employees/' . $employee['id'] . '/certifications/' . $cert['id'] . '/delete') ?>" onsubmit="return confirm('<?= __('general.confirm_delete') ?>');" class="shrink-0">
                    <?= csrf_field() ?>
                    <button type="submit" class="p-1.5 text-gray-400 hover:text-rose-600 transition" title="<?= __('general.delete') ?>">
                      <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                  </form>
                <?php endif; ?>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>

      <?php if ($isPrivilegedOrSelf): ?>
      <!-- TAB 6 CONTENT: Documents & Contracts -->
      <div x-show="currentTab === 'documents'" x-transition:enter="transition ease-out duration-150"
           class="rounded-2xl bg-white dark:bg-slate-900 border border-gray-200/90 dark:border-slate-800 p-6 sm:p-7 shadow-xs" style="display: none;">
        
        <div class="flex items-center justify-between mb-6 flex-wrap gap-3">
          <div>
            <h2 class="text-lg font-bold text-gray-900 dark:text-white">
              <?= __('employees.employee_documents_contracts') ?>
            </h2>
            <p class="text-xs text-gray-500 dark:text-slate-400 mt-0.5"><?= count($documents) ?> <?= __('general.records') ?></p>
          </div>

          <?php if (Auth::isHR()): ?>
            <button type="button" @click="docModalOpen = true"
                    class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white px-3.5 py-2 text-xs font-semibold shadow-xs transition">
              <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
              <span><?= __('employees.upload_document') ?></span>
            </button>
          <?php endif; ?>
        </div>

        <?php if (empty($documents)): ?>
          <div class="py-12 text-center text-gray-400 dark:text-slate-500">
            <span class="text-3xl block mb-2 opacity-60">📁</span>
            <p class="text-sm font-semibold"><?= __('employees.no_documents') ?></p>
          </div>
        <?php else: ?>
          <div class="divide-y divide-gray-100 dark:divide-slate-800">
            <?php foreach ($documents as $doc): ?>
              <div class="py-4 first:pt-0 last:pb-0 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3.5 min-w-0">
                  <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 dark:bg-blue-950/40 text-blue-600 text-lg border border-blue-200 dark:border-blue-900/60 shadow-xs">
                    📄
                  </div>
                  <div class="min-w-0">
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white truncate"><?= e($doc['title']) ?></h3>
                    <div class="flex items-center gap-2.5 text-[11px] text-gray-400 dark:text-slate-500 mt-1 flex-wrap">
                      <span class="px-2 py-0.5 rounded-md bg-gray-100 dark:bg-slate-800 text-gray-600 dark:text-slate-300 font-semibold"><?= e($doc['category']) ?></span>
                      <span><?= number_format($doc['file_size'] / 1024, 1) ?> KB</span>
                      <span>&bull;</span>
                      <span><?= date('d.m.Y H:i', strtotime($doc['created_at'])) ?></span>
                    </div>
                  </div>
                </div>

                <div class="flex items-center gap-1.5 shrink-0">
                  <a href="<?= url($doc['file_path']) ?>" download="<?= e($doc['file_name']) ?>" 
                     class="p-2 text-gray-500 hover:text-emerald-600 dark:text-slate-400 dark:hover:text-emerald-400 rounded-lg hover:bg-gray-100 dark:hover:bg-slate-800 transition" title="<?= __('general.download') ?>">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                  </a>
                  <?php if (Auth::isHR()): ?>
                    <form method="POST" action="<?= url('employees/' . $employee['id'] . '/documents/' . $doc['id'] . '/delete') ?>" onsubmit="return confirm('<?= __('general.confirm_delete') ?>');" class="inline">
                      <?= csrf_field() ?>
                      <button type="submit" class="p-2 text-gray-400 hover:text-rose-600 rounded-lg hover:bg-gray-100 dark:hover:bg-slate-800 transition" title="<?= __('general.delete') ?>">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                      </button>
                    </form>
                  <?php endif; ?>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
      <?php endif; ?>

      <!-- Additional Section: Activity / Leave History & Attendance -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Leave History -->
        <div class="rounded-2xl bg-white dark:bg-slate-900 border border-gray-200/90 dark:border-slate-800 p-6 shadow-xs">
          <div class="flex items-center justify-between mb-4">
            <h3 class="text-sm font-bold text-gray-900 dark:text-white"><?= __('general.leave_history') ?></h3>
            <span class="text-xs text-gray-400 font-medium"><?= count($leaves) ?> <?= __('general.records') ?></span>
          </div>
          <?php if (empty($leaves)): ?>
            <p class="py-4 text-center text-xs text-gray-400"><?= __('employees.no_leave_history') ?></p>
          <?php else: ?>
            <div class="space-y-2.5 max-h-48 overflow-y-auto">
              <?php foreach (array_slice($leaves, 0, 5) as $l): ?>
                <div class="p-2.5 rounded-xl bg-gray-50/70 dark:bg-slate-800/40 border border-gray-100 dark:border-slate-800 flex items-center justify-between text-xs">
                  <div>
                    <p class="font-bold text-gray-900 dark:text-white"><?= e($l['leave_type_name']) ?></p>
                    <p class="text-[11px] text-gray-500 mt-0.5"><?= e($l['start_date']) ?> &rarr; <?= e($l['end_date']) ?> (<?= e($l['days_count']) ?> d)</p>
                  </div>
                  <div><?= status_badge($l['status']) ?></div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>

        <!-- Attendance Logs -->
        <div class="rounded-2xl bg-white dark:bg-slate-900 border border-gray-200/90 dark:border-slate-800 p-6 shadow-xs">
          <div class="flex items-center justify-between mb-4">
            <h3 class="text-sm font-bold text-gray-900 dark:text-white"><?= __('general.this_months_attendance') ?></h3>
            <span class="text-xs text-gray-400 font-medium"><?= date('F Y') ?></span>
          </div>
          <?php if (empty($attendances)): ?>
            <p class="py-4 text-center text-xs text-gray-400"><?= __('employees.no_attendance') ?></p>
          <?php else: ?>
            <div class="space-y-2.5 max-h-48 overflow-y-auto">
              <?php foreach (array_slice($attendances, 0, 5) as $a): ?>
                <div class="p-2.5 rounded-xl bg-gray-50/70 dark:bg-slate-800/40 border border-gray-100 dark:border-slate-800 flex items-center justify-between text-xs">
                  <div>
                    <p class="font-bold text-gray-900 dark:text-white"><?= e($a['date']) ?></p>
                    <p class="text-[11px] text-gray-500 mt-0.5"><?= e($a['clock_in'] ?? '—') ?> - <?= e($a['clock_out'] ?? '—') ?> (<?= e($a['hours_worked'] ?? '0') ?> hrs)</p>
                  </div>
                  <div><?= status_badge($a['status']) ?></div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>

    </div>

  </div>

  <!-- Add Certification Modal -->
  <div x-show="certModalOpen" 
       x-transition:enter="transition ease-out duration-200"
       x-transition:enter-start="opacity-0"
       x-transition:enter-end="opacity-100"
       x-transition:leave="transition ease-in duration-150"
       x-transition:leave-start="opacity-100"
       x-transition:leave-end="opacity-0"
       class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4" 
       style="display: none;" 
       @keydown.escape.window="certModalOpen = false">
    <div class="relative w-full max-w-md rounded-2xl bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 p-6 shadow-xl"
         @click.away="certModalOpen = false">
      <div class="flex items-center justify-between pb-3 border-b border-gray-100 dark:border-slate-800">
        <h3 class="text-base font-bold text-gray-900 dark:text-white flex items-center gap-2">
          <span>🎓</span>
          <span><?= __('employees.add_certification') ?></span>
        </h3>
        <button type="button" @click="certModalOpen = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-slate-300">
          <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
      </div>

      <form method="POST" action="<?= url('employees/' . $employee['id'] . '/certifications') ?>" class="mt-4 space-y-3.5">
        <?= csrf_field() ?>
        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1"><?= __('employees.certification_name') ?> *</label>
          <input type="text" name="name" required placeholder="e.g. AWS Certified Solutions Architect"
                 class="w-full rounded-xl bg-gray-50 dark:bg-slate-950 border border-gray-200 dark:border-slate-800 px-3.5 py-2 text-xs text-gray-900 dark:text-white focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1"><?= __('employees.issuing_organization') ?></label>
          <input type="text" name="issuing_organization" placeholder="e.g. Amazon Web Services, PMI, etc."
                 class="w-full rounded-xl bg-gray-50 dark:bg-slate-950 border border-gray-200 dark:border-slate-800 px-3.5 py-2 text-xs text-gray-900 dark:text-white focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1"><?= __('employees.credential_id') ?></label>
          <input type="text" name="credential_id" placeholder="e.g. CERT-982341"
                 class="w-full rounded-xl bg-gray-50 dark:bg-slate-950 border border-gray-200 dark:border-slate-800 px-3.5 py-2 text-xs text-gray-900 dark:text-white focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
        </div>

        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1"><?= __('employees.issue_date') ?></label>
            <input type="date" name="issue_date"
                   class="w-full rounded-xl bg-gray-50 dark:bg-slate-950 border border-gray-200 dark:border-slate-800 px-3 py-2 text-xs text-gray-900 dark:text-white focus:border-emerald-500 focus:outline-none">
          </div>
          <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1"><?= __('employees.expiry_date') ?></label>
            <input type="date" name="expiry_date"
                   class="w-full rounded-xl bg-gray-50 dark:bg-slate-950 border border-gray-200 dark:border-slate-800 px-3 py-2 text-xs text-gray-900 dark:text-white focus:border-emerald-500 focus:outline-none">
          </div>
        </div>

        <div class="flex items-center justify-end gap-2.5 pt-2">
          <button type="button" @click="certModalOpen = false" class="rounded-xl px-4 py-2 text-xs font-semibold text-gray-600 dark:text-slate-400 hover:bg-gray-100 dark:hover:bg-slate-800 transition">
            <?= __('general.cancel') ?>
          </button>
          <button type="submit" class="rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white px-4 py-2 text-xs font-semibold shadow-xs transition">
            <?= __('employees.add_certification') ?>
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Upload Document Modal -->
  <div x-show="docModalOpen" 
       x-transition:enter="transition ease-out duration-200"
       x-transition:enter-start="opacity-0"
       x-transition:enter-end="opacity-100"
       x-transition:leave="transition ease-in duration-150"
       x-transition:leave-start="opacity-100"
       x-transition:leave-end="opacity-0"
       class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4" 
       style="display: none;" 
       @keydown.escape.window="docModalOpen = false">
    <div class="relative w-full max-w-md rounded-2xl bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 p-6 shadow-xl"
         @click.away="docModalOpen = false">
      <div class="flex items-center justify-between pb-3 border-b border-gray-100 dark:border-slate-800">
        <h3 class="text-base font-bold text-gray-900 dark:text-white flex items-center gap-2">
          <span>📁</span>
          <span><?= __('employees.upload_document') ?></span>
        </h3>
        <button type="button" @click="docModalOpen = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-slate-300">
          <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
      </div>

      <form method="POST" action="<?= url('employees/' . $employee['id'] . '/documents') ?>" enctype="multipart/form-data" class="mt-4 space-y-3.5">
        <?= csrf_field() ?>
        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1"><?= __('employees.document_title') ?> *</label>
          <input type="text" name="title" required placeholder="e.g. Employment Contract 2026"
                 class="w-full rounded-xl bg-gray-50 dark:bg-slate-950 border border-gray-200 dark:border-slate-800 px-3.5 py-2 text-xs text-gray-900 dark:text-white focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1"><?= __('employees.document_category') ?></label>
          <select name="category" class="w-full rounded-xl bg-gray-50 dark:bg-slate-950 border border-gray-200 dark:border-slate-800 px-3 py-2 text-xs text-gray-900 dark:text-white focus:border-emerald-500 focus:outline-none">
            <option value="Contract">Contract / Sözleşme</option>
            <option value="Identification">Identification / Kimlik & Pasaport</option>
            <option value="Resume">Resume / CV</option>
            <option value="Certificate">Certificate / Diploma</option>
            <option value="Legal">Legal / Hukuki & NDA</option>
            <option value="Other">Other / Diğer</option>
          </select>
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1"><?= __('employees.upload_file') ?> *</label>
          <input type="file" name="doc_file" required accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.txt,.xlsx,.xls,.csv"
                 class="w-full text-xs text-gray-600 dark:text-slate-400 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-600 file:text-white hover:file:bg-emerald-500">
        </div>

        <div class="flex items-center justify-end gap-2.5 pt-2">
          <button type="button" @click="docModalOpen = false" class="rounded-xl px-4 py-2 text-xs font-semibold text-gray-600 dark:text-slate-400 hover:bg-gray-100 dark:hover:bg-slate-800 transition">
            <?= __('general.cancel') ?>
          </button>
          <button type="submit" class="rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white px-4 py-2 text-xs font-semibold shadow-xs transition">
            <?= __('employees.upload_document') ?>
          </button>
        </div>
      </form>
    </div>
  </div>

</div>
