<?php
/**
 * Custom Report Builder View
 * HR Management System
 */
$pageTitle = __('reports.custom_builder_title');
?>

<div class="space-y-6" x-data="customReportBuilder()">

  <!-- Header Banner -->
  <div class="rounded-2xl bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 p-6 shadow-xs">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
      
      <div class="flex items-center gap-3.5">
        <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-blue-600 to-indigo-600 flex items-center justify-center text-white shadow-lg shadow-blue-500/20 shrink-0">
          <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
          </svg>
        </div>
        <div>
          <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white"><?= __('reports.custom_builder_title') ?></h1>
          <p class="text-xs text-gray-500 dark:text-slate-400 mt-0.5"><?= __('reports.custom_builder_subtitle') ?></p>
        </div>
      </div>

      <!-- Action Toolbar -->
      <div class="flex flex-wrap items-center gap-2.5">
        
        <!-- Saved Templates Dropdown -->
        <?php if (!empty($savedReports)): ?>
        <div class="relative" x-data="{ open: false }">
          <button type="button" @click="open = !open" @click.away="open = false"
                  class="inline-flex items-center gap-2 px-3.5 py-2.5 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs font-semibold text-gray-700 dark:text-slate-200 hover:bg-gray-50 dark:hover:bg-slate-700/60 transition">
            <svg class="w-4 h-4 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
            </svg>
            <span><?= __('reports.btn_saved_templates') ?> (<?= count($savedReports) ?>)</span>
            <svg class="w-3.5 h-3.5 opacity-60" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
          </button>

          <div x-show="open" x-transition
               class="absolute right-0 mt-2 w-72 rounded-2xl border border-gray-100 dark:border-slate-700 bg-white dark:bg-slate-800 py-2 shadow-2xl z-50 text-xs space-y-1"
               style="display: none;">
            <div class="px-3 py-1.5 text-[11px] font-bold uppercase tracking-wider text-gray-400 border-b border-gray-100 dark:border-slate-700">
              <?= __('reports.saved_templates_header') ?>
            </div>
            <?php foreach ($savedReports as $sr): ?>
            <div class="px-3 py-2 hover:bg-gray-50 dark:hover:bg-slate-700/60 flex items-center justify-between group transition">
              <button type="button" @click="loadTemplate(<?= htmlspecialchars(json_encode($sr), ENT_QUOTES, 'UTF-8') ?>); open = false"
                      class="text-left font-semibold text-gray-800 dark:text-slate-200 hover:text-indigo-600 truncate flex-1">
                <?= e($sr['name']) ?>
              </button>
              <form action="<?= url('reports/builder/' . $sr['id'] . '/delete') ?>" method="POST"
                    onsubmit="return confirm('<?= __('reports.confirm_delete_template') ?>')">
                <?= csrf_field() ?>
                <button type="submit" class="p-1 rounded text-gray-400 hover:text-rose-600 transition" title="<?= __('general.delete') ?>">
                  <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                </button>
              </form>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
        <?php endif; ?>

        <!-- Save As Template Button -->
        <button type="button" @click="saveModalOpen = true"
                class="inline-flex items-center gap-2 px-3.5 py-2.5 rounded-xl border border-indigo-200 dark:border-indigo-900/50 bg-indigo-50 dark:bg-indigo-950/40 text-indigo-700 dark:text-indigo-300 text-xs font-semibold hover:bg-indigo-100 dark:hover:bg-indigo-900/60 transition">
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
          </svg>
          <?= __('reports.btn_save_template') ?>
        </button>

        <!-- Export CSV Button -->
        <button type="button" @click="exportReport()"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-md shadow-blue-600/20 transition">
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
          </svg>
          <?= __('reports.btn_export_csv') ?>
        </button>

      </div>
    </div>
  </div>

  <!-- Studio Workspace Grid -->
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    
    <!-- ==================== LEFT: FIELD SELECTOR (4 COLS) ==================== -->
    <div class="lg:col-span-4 rounded-2xl bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 p-5 shadow-xs space-y-4">
      
      <div class="flex items-center justify-between pb-3 border-b border-gray-100 dark:border-slate-800">
        <div>
          <h2 class="text-sm font-bold text-gray-900 dark:text-white"><?= __('reports.fields_panel_title') ?></h2>
          <div class="text-[11px] text-gray-400 mt-0.5">
            <span class="font-bold text-indigo-600 dark:text-indigo-400" x-text="selectedFields.length"></span> <?= __('reports.fields_selected') ?>
          </div>
        </div>

        <div class="flex items-center gap-1.5 text-xs">
          <button type="button" @click="selectAllFields()" class="text-indigo-600 hover:underline font-semibold text-[11px]">
            <?= __('reports.select_all') ?>
          </button>
          <span class="text-gray-300 dark:text-slate-700">•</span>
          <button type="button" @click="clearFields()" class="text-gray-400 hover:text-gray-600 font-semibold text-[11px]">
            <?= __('reports.clear') ?>
          </button>
        </div>
      </div>

      <!-- Quick Search Fields -->
      <div class="relative">
        <svg class="w-3.5 h-3.5 text-gray-400 absolute left-3 top-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg>
        <input type="text" x-model="fieldSearch" placeholder="<?= __('reports.search_fields_placeholder') ?>"
               class="w-full pl-8 pr-3 py-1.5 rounded-xl border border-gray-200 dark:border-slate-700 bg-gray-50 dark:bg-slate-800/60 text-xs text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
      </div>

      <!-- Field Groups Accordion -->
      <div class="space-y-3 max-h-[600px] overflow-y-auto pr-1">
        <?php foreach ($fieldGroups as $gKey => $group): ?>
        <div class="rounded-xl border border-gray-100 dark:border-slate-800 overflow-hidden bg-gray-50/50 dark:bg-slate-800/30">
          <div class="px-3.5 py-2.5 bg-gray-100/70 dark:bg-slate-800/80 font-bold text-xs text-gray-700 dark:text-slate-300 flex items-center justify-between">
            <span><?= __($group['title']) ?></span>
            <span class="text-[10px] px-2 py-0.5 rounded-full bg-white dark:bg-slate-700 text-gray-500 font-mono">
              <?= count($group['fields']) ?>
            </span>
          </div>
          
          <div class="p-3 space-y-2">
            <?php foreach ($group['fields'] as $fKey => $fDef): ?>
            <label class="flex items-center gap-2.5 text-xs text-gray-700 dark:text-slate-300 hover:text-indigo-600 dark:hover:text-indigo-400 cursor-pointer"
                   x-show="!fieldSearch || (fieldLabels['<?= $fKey ?>'] || '').toLowerCase().includes(fieldSearch.toLowerCase())">
              <input type="checkbox" value="<?= $fKey ?>" x-model="selectedFields" @change="debouncedPreview()"
                     class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-800">
              <span class="font-medium" x-text="fieldLabels['<?= $fKey ?>'] || '<?= e(__($fDef['label'])) ?>'"></span>
            </label>
            <?php endforeach; ?>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

    </div>

    <!-- ==================== RIGHT: FILTERS & LIVE PREVIEW (8 COLS) ==================== -->
    <div class="lg:col-span-8 space-y-4">
      
      <!-- Filters Toolbar Card -->
      <div class="rounded-2xl bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 p-4 shadow-xs">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3">
          
          <!-- Department Filter -->
          <div>
            <label class="block text-[11px] font-semibold text-gray-500 dark:text-slate-400 mb-1"><?= __('reports.filter_department') ?></label>
            <select x-model="filters.department_id" @change="debouncedPreview()"
                    class="w-full px-2.5 py-1.5 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-gray-900 dark:text-white">
              <option value=""><?= __('general.all') ?></option>
              <?php foreach ($departments as $d): ?>
              <option value="<?= $d['id'] ?>"><?= e($d['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <!-- Status Filter -->
          <div>
            <label class="block text-[11px] font-semibold text-gray-500 dark:text-slate-400 mb-1"><?= __('reports.filter_status') ?></label>
            <select x-model="filters.status" @change="debouncedPreview()"
                    class="w-full px-2.5 py-1.5 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-gray-900 dark:text-white">
              <option value=""><?= __('general.all') ?></option>
              <option value="active"><?= __('general.active') ?></option>
              <option value="inactive"><?= __('general.inactive') ?></option>
              <option value="terminated"><?= __('employees.terminated') ?></option>
            </select>
          </div>

          <!-- Employment Type Filter -->
          <div>
            <label class="block text-[11px] font-semibold text-gray-500 dark:text-slate-400 mb-1"><?= __('reports.filter_employment_type') ?></label>
            <select x-model="filters.employment_type" @change="debouncedPreview()"
                    class="w-full px-2.5 py-1.5 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-gray-900 dark:text-white">
              <option value=""><?= __('general.all') ?></option>
              <option value="full_time"><?= __('employees.full_time') ?></option>
              <option value="part_time"><?= __('employees.part_time') ?></option>
              <option value="contract"><?= __('employees.contract') ?></option>
              <option value="intern"><?= __('employees.intern') ?></option>
            </select>
          </div>

          <!-- Live Search Filter -->
          <div>
            <label class="block text-[11px] font-semibold text-gray-500 dark:text-slate-400 mb-1"><?= __('reports.filter_search') ?></label>
            <input type="text" x-model="filters.search" @input="debouncedPreview()" placeholder="<?= __('reports.search_name_code') ?>"
                   class="w-full px-2.5 py-1.5 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-gray-900 dark:text-white">
          </div>

        </div>
      </div>

      <!-- Live Data Preview Table Card -->
      <div class="rounded-2xl bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 shadow-xs overflow-hidden">
        
        <!-- Table Header Bar -->
        <div class="px-5 py-3.5 border-b border-gray-100 dark:border-slate-800 flex items-center justify-between">
          <div class="flex items-center gap-2">
            <h3 class="text-xs font-bold text-gray-900 dark:text-white"><?= __('reports.preview_table_title') ?></h3>
            <span class="text-[11px] px-2 py-0.5 rounded-full bg-indigo-50 dark:bg-indigo-950/40 text-indigo-600 dark:text-indigo-400 font-bold">
              <span x-text="totalCount"></span> <?= __('reports.records_found') ?>
            </span>
          </div>

          <div class="text-xs flex items-center gap-2">
            <span x-show="loading" class="text-indigo-600 flex items-center gap-1.5 text-xs font-medium" style="display: none;">
              <svg class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
              <?= __('reports.updating_preview') ?>...
            </span>
          </div>
        </div>

        <!-- Table Viewport -->
        <div class="overflow-x-auto max-h-[550px]">
          <table class="min-w-full divide-y divide-gray-200 dark:divide-slate-800 text-left text-xs">
            <thead class="bg-gray-50/75 dark:bg-slate-800/40 font-semibold uppercase text-gray-500 dark:text-slate-400 sticky top-0 z-10 backdrop-blur-xs">
              <tr>
                <template x-for="fKey in selectedFields" :key="fKey">
                  <th class="px-4 py-3 whitespace-nowrap cursor-pointer hover:text-indigo-600 transition"
                      @click="toggleSort(fKey)">
                    <div class="flex items-center gap-1.5">
                      <span x-text="fieldLabels[fKey] || fKey"></span>
                      <span x-show="sortField === fKey" class="text-indigo-600 font-bold" x-text="sortDir === 'ASC' ? '↑' : '↓'"></span>
                    </div>
                  </th>
                </template>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-slate-800">
              <template x-for="(row, idx) in previewRows" :key="idx">
                <tr class="hover:bg-gray-50/50 dark:hover:bg-slate-800/30 transition">
                  <template x-for="fKey in selectedFields" :key="fKey">
                    <td class="px-4 py-3 whitespace-nowrap font-medium text-gray-800 dark:text-slate-200"
                        x-text="formatCell(fKey, row[fKey])"></td>
                  </template>
                </tr>
              </template>

              <template x-if="previewRows.length === 0 && !loading">
                <tr>
                  <td :colspan="selectedFields.length || 1" class="px-4 py-12 text-center text-gray-400">
                    <?= __('reports.no_records_match_criteria') ?>
                  </td>
                </tr>
              </template>
            </tbody>
          </table>
        </div>

      </div>

    </div>

  </div>

  <!-- ==================== SAVE TEMPLATE MODAL ==================== -->
  <!-- STRICT RULE: bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4 -->
  <div x-show="saveModalOpen"
       x-transition:enter="transition ease-out duration-200"
       x-transition:enter-start="opacity-0"
       x-transition:enter-end="opacity-100"
       x-transition:leave="transition ease-in duration-150"
       x-transition:leave-start="opacity-100"
       x-transition:leave-end="opacity-0"
       class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4"
       style="display: none;">
    <div @click.away="saveModalOpen = false"
         class="relative w-full max-w-md bg-white dark:bg-slate-900 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-800 p-6 space-y-5 my-8">

      <!-- Header -->
      <div class="flex items-center justify-between pb-3 border-b border-gray-100 dark:border-slate-800">
        <h3 class="text-base font-bold text-gray-900 dark:text-white flex items-center gap-2">
          <svg class="w-5 h-5 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
          </svg>
          <?= __('reports.modal_save_template_title') ?>
        </h3>
        <button type="button" @click="saveModalOpen = false" class="text-gray-400 hover:text-gray-600">
          <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
        </button>
      </div>

      <form action="<?= url('reports/builder/save') ?>" method="POST" class="space-y-4">
        <?= csrf_field() ?>
        
        <input type="hidden" name="selected_fields" :value="JSON.stringify(selectedFields)">
        <input type="hidden" name="filters" :value="JSON.stringify(filters)">
        <input type="hidden" name="sort_field" :value="sortField">
        <input type="hidden" name="sort_dir" :value="sortDir">

        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1.5"><?= __('reports.form_template_name') ?> *</label>
          <input type="text" name="name" required placeholder="<?= __('reports.template_name_placeholder') ?>"
                 class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500">
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300 mb-1.5"><?= __('reports.form_template_desc') ?></label>
          <textarea name="description" rows="2" placeholder="<?= __('reports.template_desc_placeholder') ?>"
                    class="w-full px-3.5 py-2 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-gray-900 dark:text-white"></textarea>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100 dark:border-slate-800">
          <button type="button" @click="saveModalOpen = false"
                  class="px-4 py-2 rounded-xl text-xs font-semibold bg-gray-100 hover:bg-gray-200 dark:bg-slate-800 text-gray-700 dark:text-slate-300">
            <?= __('general.cancel') ?>
          </button>
          <button type="submit"
                  class="px-5 py-2 rounded-xl text-xs font-bold bg-indigo-600 hover:bg-indigo-700 text-white shadow-md shadow-indigo-600/20">
            <?= __('general.save') ?>
          </button>
        </div>
      </form>

    </div>
  </div>

</div>

<?php
$translatedLabels = [];
$localizedFieldsMap = $allFieldsMap;
foreach ($localizedFieldsMap as $k => &$f) {
    $f['label'] = __($f['label']);
    $translatedLabels[$k] = $f['label'];
}
unset($f);

$valueTranslations = [
    'active'     => __('general.active'),
    'inactive'   => __('general.inactive'),
    'terminated' => __('employees.terminated'),
    'full_time'  => __('employees.full_time'),
    'part_time'  => __('employees.part_time'),
    'contract'   => __('employees.contract'),
    'intern'     => __('employees.intern'),
    'male'       => __('employees.male'),
    'female'     => __('employees.female'),
    'other'      => __('employees.other'),
];
?>

<script>
function customReportBuilder() {
  const allFields = <?= json_encode($localizedFieldsMap, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?>;
  const initialRows = <?= json_encode($initialRows, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?>;
  const defaultFields = <?= json_encode($defaultFields) ?>;
  const fieldLabels = <?= json_encode($translatedLabels, JSON_UNESCAPED_UNICODE) ?>;
  const valTrans = <?= json_encode($valueTranslations, JSON_UNESCAPED_UNICODE) ?>;

  return {
    selectedFields: defaultFields,
    fieldSearch: '',
    fieldLabels: fieldLabels,
    allFields: allFields,
    previewRows: initialRows,
    totalCount: initialRows.length,
    loading: false,
    saveModalOpen: false,
    timer: null,

    filters: {
      department_id: '',
      status: '',
      employment_type: '',
      gender: '',
      search: ''
    },
    sortField: 'first_name',
    sortDir: 'ASC',

    debouncedPreview() {
      clearTimeout(this.timer);
      this.timer = setTimeout(() => {
        this.fetchPreview();
      }, 300);
    },

    async fetchPreview() {
      this.loading = true;
      try {
        const res = await fetch('<?= url('reports/builder/preview') ?>', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
          },
          body: JSON.stringify({
            selected_fields: this.selectedFields,
            filters: this.filters,
            sort_field: this.sortField,
            sort_dir: this.sortDir,
            limit: 50
          })
        });
        const data = await res.json();
        if (data.success) {
          this.previewRows = data.rows;
          this.totalCount = data.total_count;
        }
      } catch (e) {
        console.error('Preview error', e);
      } finally {
        this.loading = false;
      }
    },

    selectAllFields() {
      this.selectedFields = Object.keys(this.allFields);
      this.debouncedPreview();
    },

    clearFields() {
      this.selectedFields = ['employee_code', 'full_name'];
      this.debouncedPreview();
    },

    toggleSort(fKey) {
      if (this.sortField === fKey) {
        this.sortDir = this.sortDir === 'ASC' ? 'DESC' : 'ASC';
      } else {
        this.sortField = fKey;
        this.sortDir = 'ASC';
      }
      this.fetchPreview();
    },

    loadTemplate(tmpl) {
      try {
        this.selectedFields = typeof tmpl.selected_fields === 'string' ? JSON.parse(tmpl.selected_fields) : tmpl.selected_fields;
        if (tmpl.filters) {
          this.filters = typeof tmpl.filters === 'string' ? JSON.parse(tmpl.filters) : tmpl.filters;
        }
        if (tmpl.sort_field) this.sortField = tmpl.sort_field;
        if (tmpl.sort_direction) this.sortDir = tmpl.sort_direction;
        this.fetchPreview();
      } catch (e) {
        console.error('Failed to load template', e);
      }
    },

    formatCell(fKey, val) {
      if (val === null || val === undefined || val === '') return '—';
      if (typeof val === 'string' && valTrans[val]) return valTrans[val];
      const def = this.allFields[fKey];
      if (def && def.type === 'currency') {
        return parseFloat(val).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' ₺';
      }
      return val;
    },

    exportReport() {
      const form = document.createElement('form');
      form.method = 'POST';
      form.action = '<?= url('reports/builder/export') ?>';

      const fieldsInput = document.createElement('input');
      fieldsInput.type = 'hidden';
      fieldsInput.name = 'selected_fields';
      fieldsInput.value = JSON.stringify(this.selectedFields);
      form.appendChild(fieldsInput);

      const filtersInput = document.createElement('input');
      filtersInput.type = 'hidden';
      filtersInput.name = 'filters';
      filtersInput.value = JSON.stringify(this.filters);
      form.appendChild(filtersInput);

      const sortInput = document.createElement('input');
      sortInput.type = 'hidden';
      sortInput.name = 'sort_field';
      sortInput.value = this.sortField;
      form.appendChild(sortInput);

      const dirInput = document.createElement('input');
      dirInput.type = 'hidden';
      dirInput.name = 'sort_dir';
      dirInput.value = this.sortDir;
      form.appendChild(dirInput);

      document.body.appendChild(form);
      form.submit();
      document.body.removeChild(form);
    }
  };
}
</script>
