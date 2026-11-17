<div class="max-w-4xl mx-auto space-y-6">
  <div class="flex items-center justify-between">
    <div>
      <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= __('employees.add_employee') ?></h1>
      <p class="text-sm text-gray-500 mt-1"><?= __('employees.create_desc') ?></p>
    </div>
    <a href="<?= url('employees') ?>" class="text-sm font-semibold text-gray-600 hover:text-gray-900 dark:text-white">&larr; <?= __('employees.back_to_list') ?></a>
  </div>

  <form method="POST" action="<?= url('employees') ?>" enctype="multipart/form-data" class="space-y-6">
    <?= csrf_field() ?>

    <!-- Section: Personal Info -->
    <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm space-y-4">
      <h2 class="text-base font-bold text-gray-900 dark:text-white border-b border-gray-100 dark:border-slate-800 pb-3"><?= __('employees.personal_info') ?></h2>
      <?php
        $avatarField = 'photo'; $removeField = 'remove_photo';
        $avatarCurrent = null; $avatarName = 'New Employee';
        require ROOT . '/views/partials/avatar-upload.php';
      ?>
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('employees.first_name') ?> *</label>
          <input type="text" name="first_name" required value="<?= e(Validator::old('first_name')) ?>"
                 class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3.5 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
        </div>
        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('employees.last_name') ?> *</label>
          <input type="text" name="last_name" required value="<?= e(Validator::old('last_name')) ?>"
                 class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3.5 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
        </div>
        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('employees.email') ?> *</label>
          <input type="email" name="email" required value="<?= e(Validator::old('email')) ?>"
                 class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3.5 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2">
        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('employees.phone') ?></label>
          <input type="text" name="phone" value="<?= e(Validator::old('phone')) ?>"
                 class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3.5 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
        </div>
        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('employees.gender') ?></label>
          <select name="gender" class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 dark:bg-slate-800 dark:text-white">
            <option value="male"><?= __('employees.male') ?></option>
            <option value="female"><?= __('employees.female') ?></option>
            <option value="other"><?= __('general.other') ?></option>
          </select>
        </div>
        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('employees.date_of_birth') ?></label>
          <input type="date" name="date_of_birth" value="<?= e(Validator::old('date_of_birth')) ?>"
                 class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3.5 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
        </div>
      </div>
    </div>

    <!-- Section: Work Info -->
    <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm space-y-4">
      <h2 class="text-base font-bold text-gray-900 dark:text-white border-b border-gray-100 dark:border-slate-800 pb-3"><?= __('employees.work_info') ?></h2>
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('employees.employee_code') ?></label>
          <input type="text" name="employee_code" placeholder="EMP-001" value="<?= e(Validator::old('employee_code')) ?>"
                 class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3.5 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
        </div>
        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('employees.department') ?></label>
          <select name="department_id" class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 dark:bg-slate-800 dark:text-white">
            <option value=""><?= __('general.select_department') ?></option>
            <?php foreach ($departments as $dept): ?>
              <option value="<?= $dept['id'] ?>"><?= e($dept['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('employees.position') ?></label>
          <select name="position_id" class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 dark:bg-slate-800 dark:text-white">
            <option value=""><?= __('general.select_position') ?></option>
            <?php foreach ($positions as $pos): ?>
              <option value="<?= $pos['id'] ?>"><?= e($pos['title']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2">
        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('employees.manager') ?></label>
          <select name="manager_id" class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 dark:bg-slate-800 dark:text-white">
            <option value=""><?= __('general.none') ?></option>
            <?php foreach ($managers as $mgr): ?>
              <option value="<?= $mgr['id'] ?>"><?= e($mgr['first_name'] . ' ' . $mgr['last_name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('employees.hire_date') ?></label>
          <input type="date" name="hire_date" value="<?= date('Y-m-d') ?>"
                 class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3.5 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
        </div>
        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('employees.employment_type') ?></label>
          <select name="employment_type" class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 dark:bg-slate-800 dark:text-white">
            <option value="full_time"><?= __('employees.full_time') ?></option>
            <option value="part_time"><?= __('employees.part_time') ?></option>
            <option value="contract"><?= __('employees.contract') ?></option>
            <option value="intern"><?= __('employees.intern') ?></option>
          </select>
        </div>
      </div>
    </div>

    <!-- Section: Compensation -->
    <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm space-y-4">
      <h2 class="text-base font-bold text-gray-900 dark:text-white border-b border-gray-100 dark:border-slate-800 pb-3"><?= __('employees.salary_info') ?></h2>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('employees.base_salary') ?></label>
          <input type="number" step="0.01" name="base_salary" placeholder="50000"
                 class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3.5 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 dark:bg-slate-800 dark:text-white">
        </div>
        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('employees.currency') ?></label>
          <select name="currency" class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 dark:bg-slate-800 dark:text-white">
            <?php foreach (app_currencies() as $cCode => $cLabel): ?>
              <option value="<?= e($cCode) ?>" <?= $cCode === 'TRY' ? 'selected' : '' ?>><?= e($cLabel) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
    </div>

    <!-- Section: User Account -->
    <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm space-y-4" x-data="{ createAccount: true }">
      <div class="flex items-center gap-3">
        <input type="checkbox" id="create_account" name="create_account" value="1" x-model="createAccount"
               class="h-4 w-4 rounded border-gray-300 dark:border-slate-700 text-blue-600 focus:ring-blue-500 dark:bg-slate-800 dark:text-white">
        <label for="create_account" class="text-sm font-bold text-gray-900 dark:text-white"><?= __('employees.create_user_account') ?></label>
      </div>

      <div x-show="createAccount" class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('employees.initial_password') ?></label>
          <input type="text" name="user_password" value="password"
                 class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3.5 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 dark:bg-slate-800 dark:text-white">
        </div>
        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('employees.user_role') ?></label>
          <select name="user_role" class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 dark:bg-slate-800 dark:text-white">
            <option value="employee"><?= __('employees.role_employee') ?></option>
            <option value="department_manager"><?= __('employees.role_department_manager') ?></option>
            <option value="hr_manager"><?= __('employees.role_hr_manager') ?></option>
            <option value="company_admin"><?= __('employees.role_company_admin') ?></option>
          </select>
        </div>
      </div>
    </div>

    <!-- Action buttons -->
    <div class="flex justify-end gap-3">
      <a href="<?= url('employees') ?>" class="rounded-xl bg-gray-100 dark:bg-slate-800 px-5 py-2.5 text-sm font-semibold text-gray-700 dark:text-slate-300 hover:bg-gray-200 dark:hover:bg-slate-700 transition">
        <?= __('general.cancel') ?>
      </a>
      <button type="submit" class="rounded-xl bg-blue-600 px-6 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-500/25 hover:bg-blue-700 transition">
        <?= __('general.save') ?>
      </button>
    </div>
  </form>
</div>
