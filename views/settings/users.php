<?php
/**
 * Users & Roles Management View
 * Developed by Islam Turfent islamturfent@gmail.com or helybar@yahoo.com
 *
 * @var array $users
 * @var array $roles
 * @var array $employees
 * @var array $settings
 */
?>

<div class="space-y-6" x-data="{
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
  }
}">
  <!-- Page Header -->
  <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm">
    <div class="flex items-center gap-4">
      <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-purple-50 dark:bg-purple-950/60 text-purple-600 dark:text-purple-400">
        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
        </svg>
      </div>
      <div>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= __('settings.user_management') ?></h1>
        <p class="text-xs sm:text-sm text-gray-500 dark:text-slate-400 mt-0.5"><?= __('settings.users_settings_desc') ?></p>
      </div>
    </div>
  </div>
    <?php
    $systemModules = [
        'dashboard'     => ['name' => __('general.dashboard'), 'icon' => '📊'],
        'employees'     => ['name' => __('general.employees'), 'icon' => '👥'],
        'departments'   => ['name' => __('general.departments'), 'icon' => '🏢'],
        'leaves'        => ['name' => __('general.leaves'), 'icon' => '🏖️'],
        'attendance'    => ['name' => __('general.attendance'), 'icon' => '⏰'],
        'puantaj'       => ['name' => __('general.puantaj'), 'icon' => '📅'],
        'shifts'        => ['name' => __('general.shifts'), 'icon' => '🔄'],
        'payroll'       => ['name' => __('general.payroll'), 'icon' => '💵'],
        'performance'   => ['name' => __('general.performance'), 'icon' => '🎯'],
        'recruitment'   => ['name' => __('general.recruitment'), 'icon' => '💼'],
        'analytics'     => ['name' => __('general.analytics'), 'icon' => '📈'],
        'announcements' => ['name' => __('general.announcements'), 'icon' => '📢'],
        'emergency'     => ['name' => __('general.emergency'), 'icon' => '🚨'],
        'settings'      => ['name' => __('general.settings'), 'icon' => '⚙️'],
    ];
    $allModuleKeys = array_keys($systemModules);
    $colorOptions = [
        'blue'   => __('settings.color_blue'),
        'purple' => __('settings.color_purple'),
        'green'  => __('settings.color_green'),
        'amber'  => __('settings.color_amber'),
        'rose'   => __('settings.color_rose'),
        'indigo' => __('settings.color_indigo'),
        'cyan'   => __('settings.color_cyan'),
        'teal'   => __('settings.color_teal'),
        'gray'   => __('settings.color_gray'),
    ];
    $usersAlpineData = array_map(function($u) {
        return [
            'id'        => (int)$u['id'],
            'email'     => strtolower($u['email'] ?? ''),
            'name'      => strtolower(trim(($u['first_name'] ?? '') . ' ' . ($u['last_name'] ?? ''))),
            'role'      => (string)($u['role'] ?? ''),
            'is_active' => !empty($u['is_active']) ? 1 : 0,
        ];
    }, $users);
    ?>

    <!-- 2-Column Desktop Grid: Roles & Permissions (Left) | User Accounts (Right) -->
    <div class="grid grid-cols-1 2xl:grid-cols-2 gap-6 items-start">

      <!-- COLUMN 1: Roles & Permissions Management -->
      <?php if (Auth::isSuperAdmin()): ?>
      <div class="overflow-hidden rounded-2xl bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 shadow-sm flex flex-col justify-between">
        <div class="p-5 border-b border-gray-100 dark:border-slate-800 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
          <div class="flex items-center gap-2">
            <h2 class="text-base font-bold text-gray-900 dark:text-white"><?= __('settings.roles_and_permissions') ?></h2>
            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-purple-100 text-purple-700 dark:bg-purple-900/40 dark:text-purple-300">Super Admin</span>
          </div>
          <p class="text-xs text-gray-500 dark:text-slate-400 mt-0.5"><?= __('settings.roles_and_permissions_desc') ?></p>
        </div>
        <button type="button" @click="createRoleModalOpen = true" class="inline-flex items-center gap-2 rounded-xl bg-purple-600 px-4 py-2.5 text-xs font-semibold text-white shadow-md shadow-purple-500/20 hover:bg-purple-700 transition">
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
          <span><?= __('settings.add_role') ?></span>
        </button>
      </div>

      <div class="overflow-hidden flex-1">
        <table class="w-full table-fixed divide-y divide-gray-200 dark:divide-slate-800 text-left text-xs">
          <thead class="bg-gray-50 dark:bg-slate-800/60 font-semibold uppercase tracking-wider text-gray-500 dark:text-slate-400">
            <tr>
              <th class="w-5/12 py-3 pl-4 pr-2"><?= __('settings.role_name') ?></th>
              <th class="w-3/12 px-2 py-3"><?= __('settings.role_permissions') ?></th>
              <th class="w-2/12 px-2 py-3 text-center"><?= __('settings.role_users_count') ?></th>
              <th class="w-2/12 relative py-3 pl-2 pr-4 text-right"><?= __('settings.action') ?></th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100 dark:divide-slate-800 text-gray-700 dark:text-slate-300">
            <?php foreach ($roles as $r): ?>
              <?php 
                $rPerms = json_decode((string)($r['permissions'] ?? '[]'), true) ?: [];
                $isSystem = !empty($r['is_system']);
              ?>
              <tr class="hover:bg-gray-50 dark:hover:bg-slate-800/60 transition">
                <!-- Role Name & Slug -->
                <td class="py-2.5 pl-4 pr-2">
                  <div class="flex items-center gap-1.5 flex-wrap">
                    <?= role_badge($r['slug']) ?>
                    <?php if ($isSystem): ?>
                      <span class="inline-flex items-center px-1.5 py-0.2 rounded text-[10px] font-medium bg-slate-100 dark:bg-slate-800 text-slate-500" title="<?= __('settings.system_role') ?>">🔒</span>
                    <?php else: ?>
                      <span class="inline-flex items-center px-1.5 py-0.2 rounded text-[10px] font-semibold bg-indigo-50 dark:bg-indigo-950/40 text-indigo-600 dark:text-indigo-400"><?= __('settings.custom_role') ?></span>
                    <?php endif; ?>
                  </div>
                  <span class="text-[10px] font-mono text-gray-400 dark:text-slate-500 block truncate mt-0.5" title="<?= e($r['slug']) ?>">
                    <?= e($r['slug']) ?>
                  </span>
                </td>

                <!-- Role Permissions -->
                <td class="px-2 py-2.5">
                  <?php if (in_array('*', $rPerms, true)): ?>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-purple-100 text-purple-800 dark:bg-purple-900/40 dark:text-purple-300 truncate max-w-full" title="<?= __('settings.all_modules_access') ?>">
                      ✨ <?= __('settings.all_modules_access') ?>
                    </span>
                  <?php elseif (empty($rPerms)): ?>
                    <span class="text-gray-400 dark:text-slate-500 italic text-[11px] truncate block"><?= __('settings.no_permission_assigned') ?></span>
                  <?php else: ?>
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-lg text-[10px] font-semibold bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 truncate max-w-full cursor-help" title="<?= implode(', ', $rPerms) ?>">
                      <span>🛡️</span>
                      <span><?= count($rPerms) ?> <?= __('settings.role_modules') ?></span>
                    </span>
                  <?php endif; ?>
                </td>

                <!-- Users Count -->
                <td class="px-2 py-2.5 text-center">
                  <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-[11px] font-bold">
                    <span>👥</span>
                    <span><?= (int)($r['user_count'] ?? 0) ?></span>
                  </span>
                </td>

                <!-- Action -->
                <td class="py-2.5 pl-2 pr-4 text-right">
                  <div class="flex items-center justify-end gap-1.5">
                    <button type="button" @click="openEditRole(<?= htmlspecialchars(json_encode($r), ENT_QUOTES, 'UTF-8') ?>)" class="text-blue-600 hover:text-blue-800 dark:text-blue-400 font-semibold inline-flex items-center gap-0.5 cursor-pointer text-[11px]">
                      <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                      <span><?= __('general.edit') ?></span>
                    </button>
                    <?php if (!$isSystem && empty($r['user_count'])): ?>
                      <form method="POST" action="<?= url('settings/roles/' . $r['id'] . '/delete') ?>" class="inline" onsubmit="return confirm('<?= __('general.confirm_delete') ?>');">
                        <?= csrf_field() ?>
                        <button type="submit" class="text-rose-600 hover:text-rose-800 dark:text-rose-400 font-semibold text-[11px] ml-1 cursor-pointer">
                          <?= __('general.delete') ?>
                        </button>
                      </form>
                    <?php endif; ?>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Create Role Modal -->
    <div x-show="createRoleModalOpen" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4"
         style="display: none;">
      <div @click.away="createRoleModalOpen = false"
           class="relative w-full max-w-2xl bg-white dark:bg-slate-900 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-800 overflow-hidden transform transition-all p-6 space-y-5">
        <div class="flex items-center justify-between border-b border-gray-100 dark:border-slate-800 pb-3">
          <h3 class="text-base font-bold text-gray-900 dark:text-white flex items-center gap-2">
            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-purple-100 dark:bg-purple-900/50 text-purple-600 dark:text-purple-300 font-bold text-sm">✨</span>
            <span><?= __('settings.add_role') ?></span>
          </h3>
          <button @click="createRoleModalOpen = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-slate-200">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
          </button>
        </div>

        <form method="POST" action="<?= url('settings/roles') ?>" class="space-y-4">
          <?= csrf_field() ?>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.role_name') ?> *</label>
              <input type="text" name="name" required placeholder="<?= __('settings.role_name_placeholder') ?>"
                     class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-purple-600 focus:outline-none focus:ring-1 focus:ring-purple-600">
            </div>
            <div>
              <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.role_slug') ?></label>
              <input type="text" name="slug" placeholder="<?= __('settings.role_slug_placeholder') ?>"
                     class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm font-mono text-gray-900 dark:text-white focus:border-purple-600 focus:outline-none focus:ring-1 focus:ring-purple-600">
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
              <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.role_color') ?></label>
              <select name="color" class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm text-gray-900 dark:text-white focus:border-purple-600 focus:outline-none focus:ring-1 focus:ring-purple-600">
                <?php foreach ($colorOptions as $cVal => $cTxt): ?>
                  <option value="<?= $cVal ?>"><?= $cTxt ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="sm:col-span-2">
              <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.role_description') ?></label>
              <input type="text" name="description" placeholder="<?= __('settings.role_desc_placeholder') ?>"
                     class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-purple-600 focus:outline-none focus:ring-1 focus:ring-purple-600">
            </div>
          </div>

          <div>
            <div class="flex items-center justify-between pb-1 border-b border-gray-100 dark:border-slate-800">
              <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.role_permissions') ?> (<?= __('settings.role_modules') ?>)</label>
              <div class="flex items-center gap-2">
                <button type="button" @click="selectAllNewPerms(<?= htmlspecialchars(json_encode($allModuleKeys), ENT_QUOTES, 'UTF-8') ?>)" class="text-[11px] text-purple-600 hover:text-purple-700 dark:text-purple-400 font-semibold">
                  <?= __('settings.select_all_perms') ?>
                </button>
                <span class="text-gray-300 dark:text-slate-600">•</span>
                <button type="button" @click="deselectAllNewPerms()" class="text-[11px] text-gray-500 hover:text-gray-700 dark:text-slate-400 font-medium">
                  <?= __('settings.deselect_all_perms') ?>
                </button>
              </div>
            </div>

            <div class="mt-3 grid grid-cols-2 sm:grid-cols-3 gap-2.5 max-h-56 overflow-y-auto p-1">
              <?php foreach ($systemModules as $mKey => $mData): ?>
                <label class="flex items-center gap-2.5 p-2 rounded-xl border border-gray-200 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-800/60 cursor-pointer transition">
                  <input type="checkbox" name="permissions[]" value="<?= $mKey ?>" :checked="hasNewRolePerm('<?= $mKey ?>')" @change="toggleNewRolePerm('<?= $mKey ?>')" class="h-4 w-4 rounded border-gray-300 text-purple-600 focus:ring-purple-500">
                  <div class="text-xs">
                    <span class="mr-1"><?= $mData['icon'] ?></span>
                    <span class="font-medium text-gray-800 dark:text-slate-200"><?= e($mData['name']) ?></span>
                  </div>
                </label>
              <?php endforeach; ?>
            </div>
          </div>

          <div class="flex justify-end gap-2.5 pt-4 border-t border-gray-100 dark:border-slate-800">
            <button type="button" @click="createRoleModalOpen = false" class="rounded-xl border border-gray-300 dark:border-slate-700 px-4 py-2 text-xs font-semibold text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-800">
              <?= __('general.cancel') ?>
            </button>
            <button type="submit" class="rounded-xl bg-purple-600 px-5 py-2 text-xs font-semibold text-white shadow-md hover:bg-purple-700">
              <?= __('general.save') ?>
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Edit Role Modal -->
    <div x-show="editRoleModalOpen" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4"
         style="display: none;">
      <div @click.away="editRoleModalOpen = false"
           class="relative w-full max-w-2xl bg-white dark:bg-slate-900 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-800 overflow-hidden transform transition-all p-6 space-y-5">
        <div class="flex items-center justify-between border-b border-gray-100 dark:border-slate-800 pb-3">
          <h3 class="text-base font-bold text-gray-900 dark:text-white flex items-center gap-2">
            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-blue-100 dark:bg-blue-900/50 text-blue-600 dark:text-blue-300 font-bold text-sm">🛠️</span>
            <span><?= __('settings.edit_role') ?></span>
            <span class="text-xs font-mono text-gray-400 dark:text-slate-500" x-text="'(' + editingRole.slug + ')'"></span>
          </h3>
          <button @click="editRoleModalOpen = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-slate-200">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
          </button>
        </div>

        <form method="POST" :action="'<?= url('settings/roles/') ?>' + editingRole.id" class="space-y-4">
          <?= csrf_field() ?>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.role_name') ?> *</label>
              <input type="text" name="name" x-model="editingRole.name" required
                     class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
            </div>
            <div>
              <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.role_slug') ?></label>
              <input type="text" name="slug" x-model="editingRole.slug" :disabled="editingRole.is_system == 1"
                     class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm font-mono text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 disabled:opacity-60 disabled:bg-slate-100 dark:disabled:bg-slate-800/80">
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
              <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.role_color') ?></label>
              <select name="color" x-model="editingRole.color" class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
                <?php foreach ($colorOptions as $cVal => $cTxt): ?>
                  <option value="<?= $cVal ?>"><?= $cTxt ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="sm:col-span-2">
              <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.role_description') ?></label>
              <input type="text" name="description" x-model="editingRole.description"
                     class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
            </div>
          </div>

          <div>
            <div class="flex items-center justify-between pb-1 border-b border-gray-100 dark:border-slate-800">
              <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.role_permissions') ?> (<?= __('settings.role_modules') ?>)</label>
              <div class="flex items-center gap-2" x-show="editingRole.slug !== 'super_admin'">
                <button type="button" @click="selectAllEditPerms(<?= htmlspecialchars(json_encode($allModuleKeys), ENT_QUOTES, 'UTF-8') ?>)" class="text-[11px] text-blue-600 hover:text-blue-700 dark:text-blue-400 font-semibold">
                  <?= __('settings.select_all_perms') ?>
                </button>
                <span class="text-gray-300 dark:text-slate-600">•</span>
                <button type="button" @click="deselectAllEditPerms()" class="text-[11px] text-gray-500 hover:text-gray-700 dark:text-slate-400 font-medium">
                  <?= __('settings.deselect_all_perms') ?>
                </button>
              </div>
            </div>

            <template x-if="editingRole.slug === 'super_admin'">
              <div class="mt-3 p-3 rounded-xl bg-purple-50 dark:bg-purple-950/40 text-purple-700 dark:text-purple-300 text-xs font-medium">
                <?= __('settings.role_super_admin_notice') ?>
              </div>
            </template>

            <div class="mt-3 grid grid-cols-2 sm:grid-cols-3 gap-2.5 max-h-56 overflow-y-auto p-1" x-show="editingRole.slug !== 'super_admin'">
              <?php foreach ($systemModules as $mKey => $mData): ?>
                <label class="flex items-center gap-2.5 p-2 rounded-xl border border-gray-200 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-800/60 cursor-pointer transition">
                  <input type="checkbox" name="permissions[]" value="<?= $mKey ?>" :checked="hasEditRolePerm('<?= $mKey ?>')" @change="toggleEditRolePerm('<?= $mKey ?>')" class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                  <div class="text-xs">
                    <span class="mr-1"><?= $mData['icon'] ?></span>
                    <span class="font-medium text-gray-800 dark:text-slate-200"><?= e($mData['name']) ?></span>
                  </div>
                </label>
              <?php endforeach; ?>
            </div>
          </div>

          <div class="flex justify-end gap-2.5 pt-4 border-t border-gray-100 dark:border-slate-800">
            <button type="button" @click="editRoleModalOpen = false" class="rounded-xl border border-gray-300 dark:border-slate-700 px-4 py-2 text-xs font-semibold text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-800">
              <?= __('general.cancel') ?>
            </button>
            <button type="submit" class="rounded-xl bg-blue-600 px-5 py-2 text-xs font-semibold text-white shadow-md hover:bg-blue-700">
              <?= __('general.save') ?>
            </button>
          </div>
        </form>
      </div>
    </div>
    <?php endif; ?>

      <!-- COLUMN 2: User Accounts & Access Control (Alpine Live Search, Filter & 10 Items Pagination) -->
      <div x-data="{
        searchQuery: '',
        selectedRole: '',
        selectedStatus: '',
        currentPage: 1,
        pageSize: 10,
        allUsers: <?= htmlspecialchars(json_encode($usersAlpineData), ENT_QUOTES, 'UTF-8') ?>,
        get filteredUsers() {
          const q = this.searchQuery.toLowerCase().trim();
          return this.allUsers.filter(u => {
            const matchesQuery = !q || u.email.includes(q) || u.name.includes(q) || u.role.toLowerCase().includes(q);
            const matchesRole = !this.selectedRole || u.role === this.selectedRole;
            const matchesStatus = this.selectedStatus === '' || u.is_active.toString() === this.selectedStatus;
            return matchesQuery && matchesRole && matchesStatus;
          });
        },
        get totalPages() {
          return Math.max(1, Math.ceil(this.filteredUsers.length / this.pageSize));
        },
        get pagedIds() {
          const start = (this.currentPage - 1) * this.pageSize;
          return this.filteredUsers.slice(start, start + this.pageSize).map(u => u.id);
        },
        isUserVisible(id) {
          return this.pagedIds.includes(id);
        },
        get startItem() {
          if (this.filteredUsers.length === 0) return 0;
          return (this.currentPage - 1) * this.pageSize + 1;
        },
        get endItem() {
          return Math.min(this.currentPage * this.pageSize, this.filteredUsers.length);
        },
        init() {
          this.$watch('searchQuery', () => { this.currentPage = 1; });
          this.$watch('selectedRole', () => { this.currentPage = 1; });
          this.$watch('selectedStatus', () => { this.currentPage = 1; });
        }
      }" class="overflow-hidden rounded-2xl bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 shadow-sm flex flex-col justify-between">
        
        <div class="p-5 border-b border-gray-100 dark:border-slate-800 space-y-3">
          <div class="flex items-center justify-between">
            <div>
              <h2 class="text-base font-bold text-gray-900 dark:text-white"><?= __('settings.user_management') ?></h2>
              <p class="text-xs text-gray-500 dark:text-slate-400 mt-0.5"><?= __('settings.users_settings_desc') ?></p>
            </div>
            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-blue-50 dark:bg-blue-950/40 text-blue-600 dark:text-blue-400 border border-blue-200 dark:border-blue-900/60">
              <span x-text="filteredUsers.length"></span> / <?= count($users) ?>
            </span>
          </div>

          <!-- Live Search & Dropdown Filters -->
          <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 pt-1">
            <!-- Search input -->
            <div class="sm:col-span-6 relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
              </div>
              <input type="text" 
                     x-model="searchQuery" 
                     placeholder="<?= __('settings.search_users_placeholder') ?>" 
                     class="w-full rounded-xl border border-gray-200 dark:border-slate-700 bg-gray-50 dark:bg-slate-800/80 pl-8 pr-7 py-1.5 text-xs text-gray-900 dark:text-white placeholder-gray-400 focus:bg-white dark:focus:bg-slate-800 focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 transition">
              <button type="button" x-show="searchQuery" @click="searchQuery = ''" class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-gray-400 hover:text-gray-600 cursor-pointer">
                <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
              </button>
            </div>

            <!-- Role filter -->
            <div class="sm:col-span-3">
              <select x-model="selectedRole" class="w-full rounded-xl border border-gray-200 dark:border-slate-700 bg-gray-50 dark:bg-slate-800/80 px-2 py-1.5 text-xs text-gray-700 dark:text-slate-300 focus:bg-white dark:focus:bg-slate-800 focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 transition cursor-pointer">
                <option value=""><?= __('settings.filter_role_all') ?></option>
                <?php foreach ($roles as $r): ?>
                  <option value="<?= e($r['slug']) ?>"><?= e($r['name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <!-- Status filter -->
            <div class="sm:col-span-3">
              <select x-model="selectedStatus" class="w-full rounded-xl border border-gray-200 dark:border-slate-700 bg-gray-50 dark:bg-slate-800/80 px-2 py-1.5 text-xs text-gray-700 dark:text-slate-300 focus:bg-white dark:focus:bg-slate-800 focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 transition cursor-pointer">
                <option value=""><?= __('settings.filter_status_all') ?></option>
                <option value="1"><?= __('settings.status_active') ?></option>
                <option value="0"><?= __('settings.status_inactive') ?></option>
              </select>
            </div>
          </div>
        </div>

        <div class="overflow-hidden flex-1">
          <table class="w-full table-fixed divide-y divide-gray-200 dark:divide-slate-800 text-left text-xs">
            <thead class="bg-gray-50 dark:bg-slate-800/60 font-semibold uppercase tracking-wider text-gray-500 dark:text-slate-400">
              <tr class="hover:bg-gray-50 dark:hover:bg-slate-800/60 transition">
                <th class="w-5/12 py-3 pl-4 pr-2"><?= __('general.user') ?></th>
                <th class="w-3/12 px-2 py-3"><?= __('settings.user_roles') ?></th>
                <th class="w-2/12 px-2 py-3 text-center"><?= __('settings.user_status') ?></th>
                <th class="w-2/12 relative py-3 pl-2 pr-4 text-right"><?= __('settings.action') ?></th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-slate-800 text-gray-700 dark:text-slate-300">
              <!-- Empty state row -->
              <tr x-show="filteredUsers.length === 0" style="display: none;">
                <td colspan="4" class="py-12 text-center text-gray-400 dark:text-slate-500">
                  <div class="flex flex-col items-center justify-center gap-2">
                    <span class="text-2xl">🔍</span>
                    <p class="font-medium"><?= __('settings.no_users_found') ?></p>
                  </div>
                </td>
              </tr>

              <?php foreach ($users as $u): ?>
                <?php
                  $displayName = !empty($u['first_name']) ? trim($u['first_name'] . ' ' . $u['last_name']) : explode('@', $u['email'])[0];
                ?>
                <tr x-show="isUserVisible(<?= (int)$u['id'] ?>)" class="hover:bg-gray-50 dark:hover:bg-slate-800/60 transition">
                  <!-- User (Avatar + Name) -->
                  <td class="py-2.5 pl-4 pr-2">
                    <div class="flex items-center gap-2 min-w-0">
                      <img src="<?= e(avatar_url($u['avatar'] ?? null, $u['email'])) ?>" class="h-7 w-7 rounded-full object-cover border border-gray-200 dark:border-slate-700 shrink-0">
                      <div class="min-w-0 truncate">
                        <span class="block truncate font-bold text-xs text-gray-900 dark:text-white" title="<?= e($displayName) ?>"><?= e($displayName) ?></span>
                        <?php if ((int)$u['id'] === Auth::id()): ?>
                          <span class="inline-block text-[9px] text-blue-600 dark:text-blue-400 font-bold">(<?= __('settings.you_indicator') ?>)</span>
                        <?php endif; ?>
                      </div>
                    </div>
                  </td>

                  <!-- Role (Select or Badge) -->
                  <td class="px-2 py-2.5">
                    <?php if ((int)$u['id'] !== Auth::id() && Auth::isAdmin()): ?>
                      <form method="POST" action="<?= url('settings/users/' . $u['id'] . '/role') ?>" class="inline-flex items-center w-full">
                        <?= csrf_field() ?>
                        <select name="role" onchange="this.form.submit()" class="w-full rounded-lg border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 py-1 px-1 text-[11px] font-medium text-gray-800 dark:text-slate-200 cursor-pointer truncate">
                          <?php foreach ($roles as $r): ?>
                            <option value="<?= e($r['slug']) ?>" <?= $u['role'] === $r['slug'] ? 'selected' : '' ?>><?= e($r['name']) ?></option>
                          <?php endforeach; ?>
                        </select>
                      </form>
                    <?php else: ?>
                      <div class="truncate"><?= role_badge($u['role']) ?></div>
                    <?php endif; ?>
                  </td>

                  <!-- Status -->
                  <td class="px-2 py-2.5 text-center">
                    <?= status_badge($u['is_active'] ? 'active' : 'inactive') ?>
                  </td>

                  <!-- Action -->
                  <td class="py-2.5 pl-2 pr-4 text-right">
                    <?php if ((int)$u['id'] !== Auth::id()): ?>
                      <form method="POST" action="<?= url('settings/users/' . $u['id'] . '/toggle') ?>" class="inline">
                        <?= csrf_field() ?>
                        <button type="submit" class="font-semibold text-[11px] <?= $u['is_active'] ? 'text-rose-600 hover:text-rose-800 dark:text-rose-400' : 'text-emerald-600 hover:text-emerald-800 dark:text-emerald-400' ?> cursor-pointer whitespace-nowrap">
                          <?= $u['is_active'] ? __('settings.deactivate') : __('settings.activate') ?>
                        </button>
                      </form>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <!-- Pagination Controls (Max 10 users per page) -->
        <div class="p-3 border-t border-gray-100 dark:border-slate-800 bg-gray-50/70 dark:bg-slate-900/60 flex flex-col sm:flex-row items-center justify-between gap-2.5 text-xs text-gray-500 dark:text-slate-400">
          <div>
            <?php if (Lang::getLocale() === 'tr'): ?>
              <span>Toplam <strong class="text-gray-900 dark:text-white" x-text="filteredUsers.length"></strong> kullanıcı (<strong class="text-gray-900 dark:text-white" x-text="startItem"></strong> - <strong class="text-gray-900 dark:text-white" x-text="endItem"></strong>)</span>
            <?php else: ?>
              <span><?= __('general.showing') ?? 'Showing' ?> <strong class="text-gray-900 dark:text-white" x-text="startItem"></strong> - <strong class="text-gray-900 dark:text-white" x-text="endItem"></strong> <?= __('general.of') ?? 'of' ?> <strong class="text-gray-900 dark:text-white" x-text="filteredUsers.length"></strong> <?= __('settings.tab_users') ?></span>
            <?php endif; ?>
          </div>
          
          <div class="inline-flex items-center gap-1.5" x-show="totalPages > 1">
            <!-- Prev -->
            <button type="button" 
                    @click="currentPage = Math.max(1, currentPage - 1)" 
                    :disabled="currentPage === 1"
                    :class="currentPage === 1 ? 'opacity-40 cursor-not-allowed' : 'hover:bg-gray-200 dark:hover:bg-slate-800 cursor-pointer'"
                    class="inline-flex items-center gap-1 rounded-lg border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-2 py-1 text-xs font-medium text-gray-700 dark:text-slate-200 transition">
              <svg class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
              <span><?= __('settings.pagination_prev') ?></span>
            </button>

            <!-- Page Indicators -->
            <div class="flex items-center gap-1">
              <template x-for="p in totalPages" :key="p">
                <button type="button" 
                        @click="currentPage = p" 
                        x-text="p"
                        :class="currentPage === p ? 'bg-blue-600 text-white font-bold' : 'bg-white dark:bg-slate-800 text-gray-700 dark:text-slate-300 hover:bg-gray-100 dark:hover:bg-slate-700 border border-gray-200 dark:border-slate-700'"
                        class="h-6 w-6 rounded-lg text-xs flex items-center justify-center transition cursor-pointer">
                </button>
              </template>
            </div>

            <!-- Next -->
            <button type="button" 
                    @click="currentPage = Math.min(totalPages, currentPage + 1)" 
                    :disabled="currentPage === totalPages"
                    :class="currentPage === totalPages ? 'opacity-40 cursor-not-allowed' : 'hover:bg-gray-200 dark:hover:bg-slate-800 cursor-pointer'"
                    class="inline-flex items-center gap-1 rounded-lg border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-2 py-1 text-xs font-medium text-gray-700 dark:text-slate-200 transition">
              <span><?= __('settings.pagination_next') ?></span>
              <svg class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
            </button>
          </div>
        </div>

      </div>
      <!-- END COLUMN 2 -->

    </div>
    <!-- END 2-Column Desktop Grid -->

    <!-- Create User Form Card -->
    <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm space-y-4">
      <h2 class="text-base font-bold text-gray-900 dark:text-white border-b border-gray-100 dark:border-slate-800 pb-2">
        <?= __('settings.add_user') ?>
      </h2>
      <form method="POST" action="<?= url('settings/users') ?>" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-5 gap-3 items-end">
        <?= csrf_field() ?>
        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.user_email') ?> *</label>
          <input type="email" name="email" required placeholder="user@yourcompany.com"
                 class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.temporary_password') ?> *</label>
          <input type="text" name="password" required value="Password123!"
                 class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.user_roles') ?> *</label>
          <select name="role" class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
            <?php foreach ($roles as $r): ?>
              <option value="<?= e($r['slug']) ?>" <?= $r['slug'] === 'employee' ? 'selected' : '' ?>><?= e($r['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('settings.linked_employee') ?></label>
          <select name="employee_id" class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-sm text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
            <option value=""><?= __('settings.optional_employee_selection') ?></option>
            <?php foreach ($employees as $emp): ?>
              <option value="<?= $emp['id'] ?>"><?= e($emp['first_name'] . ' ' . $emp['last_name']) ?> (<?= e($emp['employee_code']) ?>)</option>
            <?php endforeach; ?>
          </select>
        </div>

        <div>
          <button type="submit" class="w-full rounded-xl bg-blue-600 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-500/25 hover:bg-blue-700 transition">
            <?= __('settings.create_account') ?>
          </button>
        </div>
      </form>
    </div>


</div>
