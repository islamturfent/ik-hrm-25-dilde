<?php
/**
 * Organization Chart View
 * Visual hierarchy and organizational structure
 * Developed for HR Management System
 */

// Helper function to collect all department IDs in a subtree
if (!function_exists('getBranchDeptIds')) {
    function getBranchDeptIds(array $node): array {
        $deptIds = [];
        if (!empty($node['department_id'])) {
            $deptIds[] = (int) $node['department_id'];
        }
        if (!empty($node['children'])) {
            foreach ($node['children'] as $child) {
                $deptIds = array_merge($deptIds, getBranchDeptIds($child));
            }
        }
        return array_values(array_unique($deptIds));
    }
}

// Build indexed directory of all employees for modal and search
$employeesById = [];
$collapsibleIds = ['company'];

foreach ($employees as $emp) {
    $fullName = trim(($emp['first_name'] ?? '') . ' ' . ($emp['last_name'] ?? ''));
    $badgeText = !empty($emp['position_title']) 
        ? $emp['position_title'] 
        : (!empty($emp['department_name']) ? $emp['department_name'] : (!empty($emp['user_role']) ? ucfirst(str_replace('_', ' ', $emp['user_role'])) : __('general.employees')));
    
    $employeesById[$emp['id']] = [
        'id'            => $emp['id'],
        'name'          => $fullName,
        'email'         => $emp['email'] ?? '',
        'photo'         => avatar_url($emp['photo'] ?? $emp['user_avatar'] ?? null, $fullName),
        'status'        => $emp['status'] ?? 'active',
        'department'    => $emp['department_name'] ?? '—',
        'department_id' => (int)($emp['department_id'] ?? 0),
        'position'      => $badgeText,
        'phone'         => $emp['phone'] ?? '—',
        'code'          => $emp['employee_code'] ?? '—',
        'employment_type' => $emp['employment_type'] ?? 'full_time',
        'hire_date'     => !empty($emp['hire_date']) ? format_date($emp['hire_date']) : '—',
        'reports_count' => (int)($emp['direct_reports_count'] ?? 0),
        'url'           => url('employees/' . $emp['id']),
    ];

    if (!empty($emp['direct_reports_count'])) {
        $collapsibleIds[] = (int)$emp['id'];
    }
}

// Recursive node renderer
$renderNode = function(array $node, int $level = 1) use (&$renderNode): void {
    $nodeId = (int)$node['id'];
    $hasChildren = !empty($node['children']);
    $childrenCount = $hasChildren ? count($node['children']) : 0;
    $deptIdsJson = json_encode(getBranchDeptIds($node));
    $fullName = trim(($node['first_name'] ?? '') . ' ' . ($node['last_name'] ?? ''));
    $badgeText = !empty($node['position_title']) 
        ? $node['position_title'] 
        : (!empty($node['department_name']) ? $node['department_name'] : (!empty($node['user_role']) ? ucfirst(str_replace('_', ' ', $node['user_role'])) : __('general.employees')));
    $avatarImg = avatar_url($node['photo'] ?? $node['user_avatar'] ?? null, $fullName);
    $isActive = ($node['status'] ?? 'active') === 'active';
?>
    <div x-show="isNodeVisible(<?= (int)($node['department_id'] ?? 0) ?>, <?= $deptIdsJson ?>, <?= $nodeId ?>)"
         class="org-branch flex flex-col items-center select-none">

        <!-- Card Container -->
        <div class="relative group my-1">
            <div @click="openQuickView(<?= $nodeId ?>)"
                 class="w-60 rounded-2xl border-2 border-blue-400 dark:border-blue-500 bg-white dark:bg-slate-900 p-4 shadow-sm hover:shadow-lg hover:border-blue-500 dark:hover:border-blue-400 transition-all duration-200 cursor-pointer relative text-center"
                 :class="{ 
                    'ring-4 ring-amber-400 ring-offset-2 dark:ring-offset-slate-950 scale-105': searchQuery && isSearchMatch(<?= $nodeId ?>),
                    'opacity-40 grayscale': searchQuery && !isSearchMatch(<?= $nodeId ?>)
                 }">

                <!-- Avatar with status indicator dot -->
                <div class="relative w-14 h-14 mx-auto pointer-events-none">
                    <img src="<?= e($avatarImg) ?>" 
                         alt="<?= e($fullName) ?>" 
                         class="w-14 h-14 rounded-full object-cover mx-auto ring-2 ring-blue-400 dark:ring-blue-500 shadow-sm"
                         loading="lazy">
                    <?php if ($isActive): ?>
                        <span class="w-3.5 h-3.5 rounded-full bg-emerald-500 ring-2 ring-white dark:ring-slate-900 absolute bottom-0 right-0 shadow" title="<?= __('general.active') ?>"></span>
                    <?php else: ?>
                        <span class="w-3.5 h-3.5 rounded-full bg-rose-500 ring-2 ring-white dark:ring-slate-900 absolute bottom-0 right-0 shadow" title="<?= __('general.inactive') ?>"></span>
                    <?php endif; ?>
                </div>

                <!-- Full Name -->
                <h4 class="mt-2 text-sm font-bold text-slate-900 dark:text-white truncate group-hover:text-blue-600 dark:group-hover:text-blue-400 transition" title="<?= e($fullName) ?>">
                    <?= e($fullName) ?>
                </h4>

                <!-- Email -->
                <p class="text-xs text-slate-500 dark:text-slate-400 truncate mt-0.5" title="<?= e($node['email'] ?? '') ?>">
                    <?= e($node['email'] ?? '') ?>
                </p>

                <!-- Pill Badge -->
                <div class="mt-2">
                    <span class="inline-block px-3 py-0.5 text-xs font-semibold rounded-full bg-blue-50 text-blue-600 dark:bg-blue-900/40 dark:text-blue-300 border border-blue-200/60 dark:border-blue-800/50 truncate max-w-[200px]" title="<?= e($badgeText) ?>">
                        <?= e($badgeText) ?>
                    </span>
                </div>

                <!-- Circular Expand/Collapse Button at Bottom Center -->
                <?php if ($hasChildren): ?>
                    <button type="button"
                            @click.stop="toggleNode(<?= $nodeId ?>)" 
                            class="w-7 h-7 bg-emerald-500 hover:bg-emerald-600 text-white rounded-full flex items-center justify-center shadow-md absolute -bottom-3.5 left-1/2 -translate-x-1/2 cursor-pointer z-20 transition-transform duration-200"
                            :class="{ 'rotate-180': isCollapsed(<?= $nodeId ?>) }"
                            :title="isCollapsed(<?= $nodeId ?>) ? '<?= __('general.expand_all') ?> (' + <?= $childrenCount ?> + ')' : '<?= __('general.collapse_all') ?>'">
                        <svg class="w-4 h-4 stroke-[2.5]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
                        </svg>
                    </button>
                <?php endif; ?>
            </div>
        </div>

        <!-- Children / Direct Reports -->
        <?php if ($hasChildren): ?>
            <div x-show="!isCollapsed(<?= $nodeId ?>)" 
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 -translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-2"
                 class="flex flex-col items-center w-full">

                <!-- Vertical Stem Down from Parent -->
                <div class="w-0.5 h-8 bg-slate-300 dark:bg-slate-700"></div>

                <!-- Children Row -->
                <div class="flex items-start justify-center">
                    <?php 
                    foreach ($node['children'] as $idx => $child): 
                        $isFirst = ($idx === 0);
                        $isLast = ($idx === $childrenCount - 1);
                        $isOnly = ($childrenCount === 1);
                    ?>
                    <div class="flex flex-col items-center px-4 relative">
                        <!-- Horizontal Bus Connectors -->
                        <?php if (!$isOnly): ?>
                            <div class="absolute top-0 left-0 right-0 h-4 flex pointer-events-none">
                                <div class="w-1/2 h-full <?= !$isFirst ? 'border-t-2 border-slate-300 dark:border-slate-700' : '' ?>"></div>
                                <div class="w-1/2 h-full <?= !$isLast ? 'border-t-2 border-slate-300 dark:border-slate-700' : '' ?>"></div>
                            </div>
                        <?php endif; ?>

                        <!-- Vertical Stem Into Child Card -->
                        <div class="w-0.5 h-8 bg-slate-300 dark:bg-slate-700"></div>

                        <!-- Child Render -->
                        <?php $renderNode($child, $level + 1); ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
<?php }; ?>

<div x-data="orgChartApp()" class="space-y-5">

    <!-- Top Page Title & Subtitle -->
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white">
            <?= __('general.organization_chart') ?>
        </h1>
        <p class="mt-0.5 text-sm text-slate-500 dark:text-slate-400">
            <?= __('general.organization_chart_subtitle') ?>
        </p>
    </div>

    <!-- Main Card Container Matching the Screenshot Frame -->
    <div class="rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm overflow-hidden">
        
        <!-- Header Bar Inside the Card (Members Pill, Status Legend & Controls) -->
        <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800/80 flex flex-wrap items-center justify-between gap-4">
            
            <!-- Left: Members Badge & Active/Inactive Legend -->
            <div class="flex flex-wrap items-center gap-4">
                <!-- Members Count Pill -->
                <div class="inline-flex items-center gap-2 rounded-xl border border-slate-200/90 dark:border-slate-700 bg-white dark:bg-slate-800/80 px-3.5 py-1.5 text-xs sm:text-sm font-semibold text-slate-700 dark:text-slate-200 shadow-xs">
                    <svg class="h-4 w-4 text-emerald-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <span><?= str_replace(':count', (string)$membersCount, __('general.members_count')) ?></span>
                </div>

                <!-- Active Indicator -->
                <div class="flex items-center gap-2 text-xs font-medium text-slate-700 dark:text-slate-300" title="<?= $activeCount ?> <?= __('general.active') ?>">
                    <span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                    <span><?= __('general.active') ?></span>
                </div>

                <!-- Inactive Indicator -->
                <div class="flex items-center gap-2 text-xs font-medium text-slate-700 dark:text-slate-300" title="<?= $inactiveCount ?> <?= __('general.inactive') ?>">
                    <span class="h-2.5 w-2.5 rounded-full bg-rose-500"></span>
                    <span><?= __('general.inactive') ?></span>
                </div>
            </div>

            <!-- Right: Interactive Controls (Search, Dept, Zoom & Expand) -->
            <div class="flex flex-wrap items-center gap-2">
                <!-- Search Input -->
                <div class="relative">
                    <input type="text" 
                           x-model="searchQuery" 
                           placeholder="<?= __('general.search') ?>..." 
                           class="h-9 w-40 sm:w-52 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/60 pl-8 pr-3 text-xs text-slate-800 dark:text-slate-200 placeholder-slate-400 focus:border-blue-500 focus:bg-white dark:focus:bg-slate-900 focus:outline-none focus:ring-1 focus:ring-blue-500 transition">
                    <svg class="pointer-events-none absolute left-2.5 top-2.5 h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <button type="button" x-show="searchQuery" @click="searchQuery = ''" class="absolute right-2 top-2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- Department Filter Dropdown -->
                <select x-model="selectedDepartment" 
                        class="h-9 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/60 px-3 text-xs font-medium text-slate-700 dark:text-slate-200 shadow-xs focus:border-blue-500 focus:bg-white dark:focus:bg-slate-900 focus:outline-none focus:ring-1 focus:ring-blue-500 transition">
                    <option value=""><?= __('general.all_departments') ?></option>
                    <?php foreach ($departments as $dept): ?>
                        <option value="<?= $dept['id'] ?>"><?= e($dept['name']) ?></option>
                    <?php endforeach; ?>
                </select>

                <!-- Expand / Collapse All -->
                <div class="inline-flex rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/60 p-0.5 shadow-xs">
                    <button type="button" 
                            @click="expandAll()" 
                            class="rounded-lg px-2.5 py-1 text-xs font-medium text-slate-700 dark:text-slate-300 hover:bg-white dark:hover:bg-slate-700 transition" 
                            title="<?= __('general.expand_all') ?>">
                        <span class="flex items-center gap-1">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg>
                            <span class="hidden md:inline"><?= __('general.expand_all') ?></span>
                        </span>
                    </button>
                    <button type="button" 
                            @click="collapseAll()" 
                            class="rounded-lg px-2.5 py-1 text-xs font-medium text-slate-700 dark:text-slate-300 hover:bg-white dark:hover:bg-slate-700 transition" 
                            title="<?= __('general.collapse_all') ?>">
                        <span class="flex items-center gap-1">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                            <span class="hidden md:inline"><?= __('general.collapse_all') ?></span>
                        </span>
                    </button>
                </div>

                <!-- Zoom Controls -->
                <div class="inline-flex items-center rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/60 p-0.5 shadow-xs">
                    <button type="button" 
                            @click="zoomOut()" 
                            class="rounded-lg p-1.5 text-slate-600 dark:text-slate-300 hover:bg-white dark:hover:bg-slate-700 transition" 
                            title="<?= __('general.zoom_out') ?>">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
                    </button>
                    <button type="button" 
                            @click="resetZoom()" 
                            class="px-2 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:text-blue-600 dark:hover:text-blue-400" 
                            title="<?= __('general.reset_zoom') ?>">
                        <span x-text="Math.round(zoom * 100) + '%'">100%</span>
                    </button>
                    <button type="button" 
                            @click="zoomIn()" 
                            class="rounded-lg p-1.5 text-slate-600 dark:text-slate-300 hover:bg-white dark:hover:bg-slate-700 transition" 
                            title="<?= __('general.zoom_in') ?>">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    </button>
                </div>

                <!-- Exclusions Dropdown -->
                <div class="relative" @click.away="exclusionsOpen = false">
                    <button type="button" 
                            @click="exclusionsOpen = !exclusionsOpen"
                            class="h-9 inline-flex items-center gap-1.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/60 px-3 text-xs font-medium text-slate-700 dark:text-slate-200 shadow-xs hover:bg-white dark:hover:bg-slate-800 transition">
                        <svg class="h-3.5 w-3.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                        </svg>
                        <span><?= __('general.exclusions') ?></span>
                        <span x-show="hideInterns || hideContractors || onlyActive" class="w-2 h-2 rounded-full bg-blue-500"></span>
                        <svg class="h-3 w-3 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    
                    <div x-show="exclusionsOpen" 
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-95"
                         class="absolute right-0 mt-1 w-56 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 p-2 shadow-lg z-30 space-y-1 text-xs"
                         style="display: none;">
                        <label class="flex items-center gap-2 p-2 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-800/60 cursor-pointer">
                            <input type="checkbox" x-model="hideInterns" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                            <span class="text-slate-700 dark:text-slate-200"><?= __('general.hide_interns') ?></span>
                        </label>
                        <label class="flex items-center gap-2 p-2 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-800/60 cursor-pointer">
                            <input type="checkbox" x-model="hideContractors" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                            <span class="text-slate-700 dark:text-slate-200"><?= __('general.hide_contractors') ?></span>
                        </label>
                        <label class="flex items-center gap-2 p-2 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-800/60 cursor-pointer">
                            <input type="checkbox" x-model="onlyActive" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                            <span class="text-slate-700 dark:text-slate-200"><?= __('general.only_active_employees') ?></span>
                        </label>
                    </div>
                </div>

                <!-- Export PDF Button -->
                <button type="button" 
                        @click="exportPdf()" 
                        class="h-9 inline-flex items-center gap-1.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white px-3 text-xs font-semibold shadow-xs transition" 
                        title="<?= __('general.export_pdf') ?>">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span><?= __('general.export_pdf') ?></span>
                </button>
            </div>
        </div>

        <!-- Interactive Canvas Viewport with Pan & Scroll -->
        <div id="orgChartViewport"
             class="relative w-full bg-slate-50/30 dark:bg-slate-950/30 p-8 overflow-auto min-h-[640px] max-h-[820px] cursor-grab active:cursor-grabbing select-none"
             @mousedown="startPan($event)"
             @mousemove.window="doPan($event)"
             @mouseup.window="endPan()">

            <!-- Scalable Workspace Canvas -->
            <div class="inline-block min-w-full transition-transform duration-100 origin-top"
                 :style="`transform: scale(${zoom}); transform-origin: top center;`">
                
                <div class="flex flex-col items-center py-4 px-4">
                    
                    <!-- ═════════════════════════════════════════════════════════ -->
                    <!-- ROOT NODE: COMPANY (GREEN BORDER)                         -->
                    <!-- ═════════════════════════════════════════════════════════ -->
                    <div class="flex flex-col items-center select-none">
                        
                        <div class="relative group my-1">
                            <div class="w-60 rounded-2xl border-2 border-emerald-500 bg-white dark:bg-slate-900 p-4 pb-5 shadow-xs hover:shadow-md transition-all duration-200 relative text-center">
                                
                                <!-- Company Logo / Circular Avatar with Active Dot -->
                                <div class="relative w-14 h-14 mx-auto pointer-events-none">
                                    <?php if (!empty($company['logo'])): ?>
                                        <img src="<?= e(company_logo_url($company['logo'])) ?>" 
                                             alt="<?= e($company['name']) ?>" 
                                             class="w-14 h-14 rounded-full object-cover mx-auto ring-2 ring-emerald-500 shadow-xs">
                                    <?php else: ?>
                                        <div class="w-14 h-14 rounded-full bg-emerald-100 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 flex items-center justify-center font-bold text-lg ring-2 ring-emerald-500 shadow-xs mx-auto">
                                            <?= strtoupper(mb_substr($company['name'] ?? 'C', 0, 2)) ?>
                                        </div>
                                    <?php endif; ?>
                                    <span class="w-3.5 h-3.5 rounded-full bg-emerald-500 ring-2 ring-white dark:ring-slate-900 absolute bottom-0 right-0 shadow-xs" title="<?= __('general.active') ?>"></span>
                                </div>

                                <!-- Company Name -->
                                <h3 class="mt-2.5 text-sm font-bold text-slate-900 dark:text-white truncate" title="<?= e($company['name'] ?? 'Company') ?>">
                                    <?= e($company['name'] ?? 'Company') ?>
                                </h3>

                                <!-- Company Email -->
                                <p class="text-xs text-slate-400 dark:text-slate-500 truncate mt-0.5" title="<?= e($company['email'] ?? 'company@example.com') ?>">
                                    <?= e($company['email'] ?? 'company@example.com') ?>
                                </p>

                                <!-- Badge: Company -->
                                <div class="mt-2.5">
                                    <span class="inline-block px-3 py-0.5 text-xs font-semibold rounded-full bg-blue-50 text-blue-600 dark:bg-blue-900/40 dark:text-blue-300 border border-blue-200/60 dark:border-blue-800/50">
                                        <?= __('general.company') ?>
                                    </span>
                                </div>

                                <!-- Expand / Collapse Toggle Button at Bottom Center -->
                                <?php if (!empty($rootEmployees)): ?>
                                    <button type="button"
                                            @click="toggleNode('company')" 
                                            class="w-7 h-7 bg-emerald-500 hover:bg-emerald-600 text-white rounded-full flex items-center justify-center shadow-md absolute -bottom-3.5 left-1/2 -translate-x-1/2 cursor-pointer z-20 transition-transform duration-200"
                                            :class="{ 'rotate-180': isCollapsed('company') }"
                                            :title="isCollapsed('company') ? '<?= __('general.expand_all') ?>' : '<?= __('general.collapse_all') ?>'">
                                        <svg class="w-4 h-4 stroke-[2.5]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
                                        </svg>
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- ═════════════════════════════════════════════════════════ -->
                        <!-- ROOT EMPLOYEES / MANAGERS BRANCH                           -->
                        <!-- ═════════════════════════════════════════════════════════ -->
                        <?php if (!empty($rootEmployees)): ?>
                            <div x-show="!isCollapsed('company')"
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 -translate-y-2"
                                 x-transition:enter-end="opacity-100 translate-y-0"
                                 x-transition:leave="transition ease-in duration-150"
                                 x-transition:leave-start="opacity-100 translate-y-0"
                                 x-transition:leave-end="opacity-0 -translate-y-2"
                                 class="flex flex-col items-center w-full">

                                <!-- Vertical stem down from Company root -->
                                <div class="w-0.5 h-8 bg-slate-300 dark:bg-slate-700"></div>

                                <!-- Direct Reports Row -->
                                <div class="flex items-start justify-center">
                                    <?php 
                                    $rootCount = count($rootEmployees);
                                    foreach ($rootEmployees as $idx => $rootEmp): 
                                        $isFirst = ($idx === 0);
                                        $isLast = ($idx === $rootCount - 1);
                                        $isOnly = ($rootCount === 1);
                                    ?>
                                    <div class="flex flex-col items-center px-4 relative">
                                        <!-- Horizontal Connector Bus -->
                                        <?php if (!$isOnly): ?>
                                            <div class="absolute top-0 left-0 right-0 h-4 flex pointer-events-none">
                                                <div class="w-1/2 h-full <?= !$isFirst ? 'border-t-2 border-slate-300 dark:border-slate-700' : '' ?>"></div>
                                                <div class="w-1/2 h-full <?= !$isLast ? 'border-t-2 border-slate-300 dark:border-slate-700' : '' ?>"></div>
                                            </div>
                                        <?php endif; ?>

                                        <!-- Vertical Stem into Node -->
                                        <div class="w-0.5 h-8 bg-slate-300 dark:bg-slate-700"></div>

                                        <!-- Recursive Node Render -->
                                        <?php $renderNode($rootEmp, 1); ?>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                </div>
            </div>
        </div>
    </div>

        <!-- Canvas Floating Bottom Controls -->
        <div class="sticky bottom-4 left-4 inline-flex items-center gap-2 rounded-xl border border-slate-200 dark:border-slate-800 bg-white/95 dark:bg-slate-900/95 backdrop-blur px-3 py-2 text-xs text-slate-500 dark:text-slate-400 shadow-md pointer-events-none">
            <span>🖱️ Pan: Drag</span>
            <span>•</span>
            <span>Scroll: Scrollbars / Trackpad</span>
        </div>
    </div>

    <!-- Quick Employee Modal -->
    <div x-show="modalOpen" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4"
         style="display: none;">
        
        <!-- Modal Content Card -->
        <div @click.away="modalOpen = false" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-4 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-4 sm:scale-95"
             class="relative transform overflow-hidden rounded-2xl bg-white dark:bg-slate-900 p-6 text-left shadow-2xl transition-all w-full max-w-md border border-slate-200 dark:border-slate-800">
                
                <button type="button" @click="modalOpen = false" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>

                <div class="text-center">
                    <!-- Photo -->
                    <div class="relative mx-auto w-20 h-20">
                        <img :src="selectedEmp ? selectedEmp.photo : ''" :alt="selectedEmp ? selectedEmp.name : ''" class="w-20 h-20 rounded-full object-cover mx-auto ring-4 ring-blue-500 shadow-md">
                        <span class="w-4 h-4 rounded-full ring-2 ring-white dark:ring-slate-900 absolute bottom-0 right-1 shadow"
                              :class="(selectedEmp && selectedEmp.status === 'active') ? 'bg-emerald-500' : 'bg-rose-500'"></span>
                    </div>

                    <h3 class="mt-3 text-lg font-bold text-slate-900 dark:text-white" x-text="selectedEmp ? selectedEmp.name : ''"></h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400" x-text="selectedEmp ? selectedEmp.email : ''"></p>

                    <div class="mt-2">
                        <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full bg-blue-50 text-blue-600 dark:bg-blue-900/40 dark:text-blue-300 border border-blue-200 dark:border-blue-800/50" x-text="selectedEmp ? selectedEmp.position : ''"></span>
                    </div>
                </div>

                <div class="mt-6 space-y-2.5 text-xs text-slate-600 dark:text-slate-300 border-t border-slate-100 dark:border-slate-800 pt-4">
                    <div class="flex justify-between py-1 border-b border-slate-100 dark:border-slate-800/60">
                        <span class="text-slate-400"><?= __('general.department') ?>:</span>
                        <span class="font-semibold text-slate-800 dark:text-slate-200" x-text="selectedEmp ? selectedEmp.department : '—'"></span>
                    </div>
                    <div class="flex justify-between py-1 border-b border-slate-100 dark:border-slate-800/60">
                        <span class="text-slate-400"><?= __('general.phone') ?>:</span>
                        <span class="font-semibold text-slate-800 dark:text-slate-200" x-text="selectedEmp ? selectedEmp.phone : '—'"></span>
                    </div>
                    <div class="flex justify-between py-1 border-b border-slate-100 dark:border-slate-800/60">
                        <span class="text-slate-400"><?= __('general.employee_id') ?>:</span>
                        <span class="font-semibold text-slate-800 dark:text-slate-200" x-text="selectedEmp ? selectedEmp.code : '—'"></span>
                    </div>
                    <div class="flex justify-between py-1 border-b border-slate-100 dark:border-slate-800/60">
                        <span class="text-slate-400"><?= __('general.hire_date') ?>:</span>
                        <span class="font-semibold text-slate-800 dark:text-slate-200" x-text="selectedEmp ? selectedEmp.hire_date : '—'"></span>
                    </div>
                    <div class="flex justify-between py-1">
                        <span class="text-slate-400"><?= __('general.direct_reports') ?>:</span>
                        <span class="font-semibold text-teal-600 dark:text-teal-400" x-text="selectedEmp ? selectedEmp.reports_count : 0"></span>
                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-2">
                    <button type="button" @click="modalOpen = false" class="rounded-xl border border-slate-200 dark:border-slate-700 px-4 py-2 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                        <?= __('general.close') ?>
                    </button>
                    <a :href="selectedEmp ? selectedEmp.url : '#'" class="rounded-xl bg-blue-600 px-4 py-2 text-xs font-semibold text-white hover:bg-blue-700 transition flex items-center gap-1.5 shadow-sm">
                        <span><?= __('general.view') ?></span>
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>

            </div>
    </div>

</div>

<style>
@media print {
    body * {
        visibility: hidden;
    }
    #orgChartViewport, #orgChartViewport * {
        visibility: visible;
    }
    #orgChartViewport {
        position: fixed;
        left: 0;
        top: 0;
        width: 100vw !important;
        height: 100vh !important;
        max-height: none !important;
        overflow: visible !important;
        background: white !important;
        padding: 0 !important;
        margin: 0 !important;
    }
    header, aside, nav, .sidebar, .no-print {
        display: none !important;
    }
}
</style>

<script>
function orgChartApp() {
    return {
        zoom: 1,
        searchQuery: '',
        selectedDepartment: '',
        hideInterns: false,
        hideContractors: false,
        onlyActive: false,
        exclusionsOpen: false,
        modalOpen: false,
        selectedEmp: null,
        collapsedNodes: {},
        allCollapsibleIds: <?= json_encode($collapsibleIds) ?>,
        employeesData: <?= json_encode($employeesById, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?>,
        
        isPanning: false,
        startX: 0,
        startY: 0,
        scrollStartX: 0,
        scrollStartY: 0,

        init() {
            // Center the chart horizontally on initial load
            this.$nextTick(() => {
                const el = document.getElementById('orgChartViewport');
                if (el && el.scrollWidth > el.clientWidth) {
                    el.scrollLeft = (el.scrollWidth - el.clientWidth) / 2;
                }
            });
        },

        isCollapsed(id) {
            return Boolean(this.collapsedNodes[id]);
        },

        toggleNode(id) {
            this.collapsedNodes[id] = !this.collapsedNodes[id];
        },

        expandAll() {
            this.collapsedNodes = {};
        },

        collapseAll() {
            const map = {};
            this.allCollapsibleIds.forEach(id => {
                map[id] = true;
            });
            this.collapsedNodes = map;
        },

        isNodeVisible(deptId, childDeptIds, empId = null) {
            if (empId && this.employeesData[empId]) {
                const emp = this.employeesData[empId];
                if (this.onlyActive && emp.status !== 'active') return false;
                const pos = (emp.position || '').toLowerCase();
                const etype = (emp.employment_type || '').toLowerCase();
                if (this.hideInterns && (etype === 'intern' || pos.includes('staj') || pos.includes('intern'))) return false;
                if (this.hideContractors && (etype === 'contract' || etype === 'contractor' || pos.includes('sözleşmeli') || pos.includes('contract'))) return false;
            }
            if (!this.selectedDepartment) return true;
            const targetDept = parseInt(this.selectedDepartment);
            if (deptId === targetDept) return true;
            if (Array.isArray(childDeptIds) && childDeptIds.includes(targetDept)) return true;
            return false;
        },

        isSearchMatch(empId) {
            if (!this.searchQuery) return true;
            const emp = this.employeesData[empId];
            if (!emp) return false;
            const q = this.searchQuery.toLowerCase().trim();
            return emp.name.toLowerCase().includes(q) || emp.email.toLowerCase().includes(q);
        },

        openQuickView(empId) {
            this.selectedEmp = this.employeesData[empId] || null;
            if (this.selectedEmp) {
                this.modalOpen = true;
            }
        },

        startPan(e) {
            // Ignore interactive elements
            if (e.target.closest('button, a, input, select, .cursor-pointer')) return;
            const el = document.getElementById('orgChartViewport');
            if (!el) return;
            this.isPanning = true;
            this.startX = e.pageX;
            this.startY = e.pageY;
            this.scrollStartX = el.scrollLeft;
            this.scrollStartY = el.scrollTop;
        },

        doPan(e) {
            if (!this.isPanning) return;
            const el = document.getElementById('orgChartViewport');
            if (!el) return;
            e.preventDefault();
            const dx = e.pageX - this.startX;
            const dy = e.pageY - this.startY;
            el.scrollLeft = this.scrollStartX - dx;
            el.scrollTop = this.scrollStartY - dy;
        },

        endPan() {
            this.isPanning = false;
        },

        zoomIn() {
            if (this.zoom < 1.6) {
                this.zoom = Math.min(1.6, Math.round((this.zoom + 0.15) * 100) / 100);
            }
        },

        zoomOut() {
            if (this.zoom > 0.5) {
                this.zoom = Math.max(0.5, Math.round((this.zoom - 0.15) * 100) / 100);
            }
        },

        resetZoom() {
            this.zoom = 1;
            const el = document.getElementById('orgChartViewport');
            if (el && el.scrollWidth > el.clientWidth) {
                el.scrollLeft = (el.scrollWidth - el.clientWidth) / 2;
                el.scrollTop = 0;
            }
        },

        exportPdf() {
            const currentZoom = this.zoom;
            this.zoom = 1;
            window.print();
            setTimeout(() => {
                this.zoom = currentZoom;
            }, 500);
        }
    };
}
</script>
