<div class="max-w-4xl mx-auto space-y-6">
  <div class="flex items-center justify-between">
    <div>
      <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= __('employees.edit_employee') ?></h1>
      <p class="text-sm text-gray-500 mt-1"><?= e($employee['first_name'] . ' ' . $employee['last_name']) ?></p>
    </div>
    <a href="<?= url('employees/' . $employee['id']) ?>" class="text-sm font-semibold text-gray-600 hover:text-gray-900 dark:text-white">&larr; <?= __('employees.back_to_profile') ?></a>
  </div>

  <form method="POST" action="<?= url('employees/' . $employee['id']) ?>" enctype="multipart/form-data" class="space-y-6">
    <?= csrf_field() ?>

    <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm space-y-4">
      <h2 class="text-base font-bold text-gray-900 dark:text-white border-b border-gray-100 dark:border-slate-800 pb-3"><?= __('employees.personal_info') ?></h2>
      <?php
        $avatarField = 'photo'; $removeField = 'remove_photo';
        $avatarCurrent = $employee['photo'] ?? null;
        $avatarName = $employee['first_name'] . ' ' . $employee['last_name'];
        require ROOT . '/views/partials/avatar-upload.php';
      ?>
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('employees.first_name') ?> *</label>
          <input type="text" name="first_name" required value="<?= e($employee['first_name']) ?>"
                 class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3.5 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
        </div>
        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('employees.last_name') ?> *</label>
          <input type="text" name="last_name" required value="<?= e($employee['last_name']) ?>"
                 class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3.5 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
        </div>
        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('employees.email') ?> *</label>
          <input type="email" name="email" required value="<?= e($employee['email']) ?>"
                 class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3.5 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2">
        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('employees.phone') ?></label>
          <input type="text" name="phone" value="<?= e($employee['phone'] ?? '') ?>"
                 class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3.5 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
        </div>
        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('employees.gender') ?></label>
          <select name="gender" class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 dark:bg-slate-800 dark:text-white">
            <option value="male" <?= $employee['gender'] === 'male' ? 'selected' : '' ?>><?= __('employees.male') ?></option>
            <option value="female" <?= $employee['gender'] === 'female' ? 'selected' : '' ?>><?= __('employees.female') ?></option>
            <option value="other" <?= $employee['gender'] === 'other' ? 'selected' : '' ?>><?= __('general.other') ?></option>
          </select>
        </div>
        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('employees.date_of_birth') ?></label>
          <input type="date" name="date_of_birth" value="<?= e($employee['date_of_birth'] ?? '') ?>"
                 class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3.5 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
        </div>
      </div>
    </div>

    <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm space-y-4">
      <h2 class="text-base font-bold text-gray-900 dark:text-white border-b border-gray-100 dark:border-slate-800 pb-3"><?= __('employees.work_info') ?></h2>
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('employees.employee_code') ?></label>
          <input type="text" name="employee_code" value="<?= e($employee['employee_code'] ?? '') ?>"
                 class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3.5 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
        </div>
        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('employees.department') ?></label>
          <select name="department_id" class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 dark:bg-slate-800 dark:text-white">
            <option value=""><?= __('general.select_department') ?></option>
            <?php foreach ($departments as $dept): ?>
              <option value="<?= $dept['id'] ?>" <?= $employee['department_id'] == $dept['id'] ? 'selected' : '' ?>>
                <?= e($dept['name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('employees.position') ?></label>
          <select name="position_id" class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 dark:bg-slate-800 dark:text-white">
            <option value=""><?= __('general.select_position') ?></option>
            <?php foreach ($positions as $pos): ?>
              <option value="<?= $pos['id'] ?>" <?= $employee['position_id'] == $pos['id'] ? 'selected' : '' ?>>
                <?= e($pos['title']) ?>
              </option>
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
              <option value="<?= $mgr['id'] ?>" <?= $employee['manager_id'] == $mgr['id'] ? 'selected' : '' ?>>
                <?= e($mgr['first_name'] . ' ' . $mgr['last_name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('employees.employment_type') ?></label>
          <select name="employment_type" class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 dark:bg-slate-800 dark:text-white">
            <option value="full_time" <?= $employee['employment_type'] === 'full_time' ? 'selected' : '' ?>><?= __('employees.full_time') ?></option>
            <option value="part_time" <?= $employee['employment_type'] === 'part_time' ? 'selected' : '' ?>><?= __('employees.part_time') ?></option>
            <option value="contract"  <?= $employee['employment_type'] === 'contract' ? 'selected' : '' ?>><?= __('employees.contract') ?></option>
            <option value="intern"    <?= $employee['employment_type'] === 'intern' ? 'selected' : '' ?>><?= __('employees.intern') ?></option>
          </select>
        </div>
        <div>
          <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300"><?= __('general.status') ?></label>
          <select name="status" class="mt-1 w-full rounded-xl border border-gray-300 dark:border-slate-700 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 dark:bg-slate-800 dark:text-white">
            <option value="active" <?= $employee['status'] === 'active' ? 'selected' : '' ?>><?= __('general.active') ?></option>
            <option value="inactive" <?= $employee['status'] === 'inactive' ? 'selected' : '' ?>><?= __('general.inactive') ?></option>
            <option value="terminated" <?= $employee['status'] === 'terminated' ? 'selected' : '' ?>><?= __('employees.terminated') ?></option>
          </select>
        </div>
      </div>
    </div>

    <div class="flex justify-end gap-3">
      <a href="<?= url('employees/' . $employee['id']) ?>" class="rounded-xl bg-gray-100 dark:bg-slate-800 px-5 py-2.5 text-sm font-semibold text-gray-700 dark:text-slate-300 hover:bg-gray-200 dark:hover:bg-slate-700 transition">
        <?= __('general.cancel') ?>
      </a>
      <button type="submit" class="rounded-xl bg-blue-600 px-6 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-500/25 hover:bg-blue-700 transition">
        <?= __('general.save') ?>
      </button>
    </div>
  </form>
</div>
