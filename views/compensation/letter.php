<?php
/**
 * Salary Revision Letter View (Printable / PDF)
 * Official Compensation Revision Notice
 * HR Management System
 */
$companyName = !empty($company['name']) ? $company['name'] : 'Kurumsal A.Ş.';
$effectiveDate = !empty($cycle['effective_date']) ? date('d.m.Y', strtotime($cycle['effective_date'])) : date('d.m.Y');
?>
<!DOCTYPE html>
<html lang="<?= Auth::language() ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? __('compensation.letter_title')) ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    @media print {
      .no-print {
        display: none !important;
      }
      body {
        background: white !important;
        color: black !important;
        margin: 0 !important;
        padding: 0 !important;
      }
      .page-break {
        page-break-after: always;
        break-after: page;
      }
      .letter-container {
        box-shadow: none !important;
        border: none !important;
        padding: 0 !important;
        margin: 0 !important;
        max-width: 100% !important;
      }
    }
  </style>
</head>
<body class="bg-gray-100 dark:bg-slate-900 text-gray-900 dark:text-slate-100 min-h-screen font-sans antialiased py-8">

  <!-- Floating Print Control Bar (Hidden on Print) -->
  <div class="no-print fixed top-4 right-4 z-50 flex items-center gap-3 bg-white/90 dark:bg-slate-800/90 backdrop-blur-md px-4 py-2.5 rounded-2xl shadow-xl border border-gray-200 dark:border-slate-700">
    <a href="<?= url('compensation/' . $cycle['id']) ?>"
       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold text-gray-600 dark:text-slate-300 hover:bg-gray-100 dark:hover:bg-slate-700 transition">
      <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
      </svg>
      <?= __('general.back') ?>
    </a>
    <button onclick="window.print()"
            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold bg-indigo-600 hover:bg-indigo-700 text-white shadow-md shadow-indigo-600/20 transition">
      <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
      </svg>
      <?= __('calculators.btn_print') ?>
    </button>
  </div>

  <div class="max-w-4xl mx-auto space-y-12">
    <?php foreach ($proposals as $idx => $p): 
      $empName = trim($p['first_name'] . ' ' . $p['last_name']);
      $oldSalary = (float)$p['current_salary'];
      $newSalary = (float)($p['approved_salary'] ?: $p['proposed_salary']);
      $diffAmount = max(0, $newSalary - $oldSalary);
      $diffPercent = (float)($p['approved_increase_percent'] ?: $p['proposed_increase_percent']);
      $refNo = 'CR-' . date('Y') . '-' . str_pad((string)$p['id'], 5, '0', STR_PAD_LEFT);
    ?>

    <!-- Single Letter Card -->
    <div class="letter-container bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-3xl shadow-sm p-10 sm:p-16 space-y-8 <?= $idx < count($proposals) - 1 ? 'page-break' : '' ?>">
      
      <!-- Letter Header -->
      <div class="flex items-start justify-between border-b border-gray-200 dark:border-slate-800 pb-8">
        <div>
          <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-2xl bg-indigo-600 flex items-center justify-center text-white font-black text-xl shadow-md shadow-indigo-600/30">
              <?= strtoupper(mb_substr($companyName, 0, 1, 'UTF-8')) ?>
            </div>
            <div>
              <h1 class="text-xl font-bold tracking-tight text-gray-900 dark:text-white"><?= e($companyName) ?></h1>
              <p class="text-xs text-gray-400 font-medium"><?= e($cycle['name']) ?></p>
            </div>
          </div>
        </div>

        <div class="text-right text-xs space-y-1 text-gray-500 dark:text-slate-400">
          <div><strong class="text-gray-700 dark:text-slate-300"><?= __('compensation.letter_ref_no') ?>:</strong> <?= $refNo ?></div>
          <div><strong class="text-gray-700 dark:text-slate-300"><?= __('compensation.letter_date') ?>:</strong> <?= date('d.m.Y') ?></div>
          <div><strong class="text-gray-700 dark:text-slate-300"><?= __('compensation.col_period') ?>:</strong> <?= e($cycle['start_date']) ?> — <?= e($cycle['end_date']) ?></div>
        </div>
      </div>

      <!-- Title & Salutation -->
      <div class="space-y-4">
        <div class="text-center py-2">
          <span class="inline-block px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider bg-indigo-50 dark:bg-indigo-950/40 text-indigo-700 dark:text-indigo-400 border border-indigo-200/50 dark:border-indigo-800/50">
            <?= __('compensation.letter_title') ?>
          </span>
        </div>

        <div class="text-base font-bold text-gray-900 dark:text-white pt-2">
          <?= str_replace(':name', e($empName), __('compensation.letter_salutation')) ?>
        </div>

        <!-- Employee Info Summary Card -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 p-4 rounded-2xl bg-gray-50 dark:bg-slate-800/50 border border-gray-100 dark:border-slate-800 text-xs">
          <div>
            <span class="text-gray-400 block"><?= __('compensation.col_employee_code') ?></span>
            <span class="font-bold text-gray-800 dark:text-white"><?= e($p['employee_code'] ?? '—') ?></span>
          </div>
          <div>
            <span class="text-gray-400 block"><?= __('compensation.col_department') ?></span>
            <span class="font-bold text-gray-800 dark:text-white"><?= e($p['department_name'] ?? '—') ?></span>
          </div>
          <div>
            <span class="text-gray-400 block"><?= __('compensation.col_position') ?></span>
            <span class="font-bold text-gray-800 dark:text-white"><?= e($p['position_title'] ?? '—') ?></span>
          </div>
          <div>
            <span class="text-gray-400 block"><?= __('compensation.col_effective_date') ?></span>
            <span class="font-bold text-indigo-600 dark:text-indigo-400"><?= $effectiveDate ?></span>
          </div>
        </div>
      </div>

      <!-- Body Paragraphs -->
      <div class="space-y-4 text-sm leading-relaxed text-gray-700 dark:text-slate-300">
        <p>
          <?= __('compensation.letter_body_1') ?>
        </p>
        <p>
          <?= str_replace(':effective', '<strong>' . $effectiveDate . '</strong>', __('compensation.letter_body_2')) ?>
        </p>
      </div>

      <!-- Structured Salary Breakdown Table -->
      <div class="rounded-2xl border border-gray-200 dark:border-slate-800 overflow-hidden shadow-xs">
        <table class="w-full text-left text-xs divide-y divide-gray-200 dark:divide-slate-800">
          <thead class="bg-gray-50 dark:bg-slate-800/80 font-bold text-gray-700 dark:text-slate-300 uppercase tracking-wider text-[11px]">
            <tr>
              <th class="px-5 py-3.5"><?= __('compensation.letter_old_salary') ?></th>
              <th class="px-5 py-3.5 text-center"><?= __('compensation.letter_increase_rate') ?></th>
              <th class="px-5 py-3.5 text-right"><?= __('compensation.letter_increase_amount') ?></th>
              <th class="px-5 py-3.5 text-right bg-indigo-50/50 dark:bg-indigo-950/20 text-indigo-700 dark:text-indigo-300"><?= __('compensation.letter_new_salary') ?></th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100 dark:divide-slate-800/60 bg-white dark:bg-slate-900 font-medium">
            <tr>
              <td class="px-5 py-4 text-gray-600 dark:text-slate-400">
                <?= number_format($oldSalary, 2, ',', '.') ?> <?= e($p['currency'] ?? 'TRY') ?>
              </td>
              <td class="px-5 py-4 text-center">
                <span class="inline-block px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300">
                  +%<?= number_format($diffPercent, 2, ',', '.') ?>
                </span>
              </td>
              <td class="px-5 py-4 text-right font-semibold text-emerald-600 dark:text-emerald-400">
                +<?= number_format($diffAmount, 2, ',', '.') ?> <?= e($p['currency'] ?? 'TRY') ?>
              </td>
              <td class="px-5 py-4 text-right font-black text-sm text-gray-900 dark:text-white bg-indigo-50/30 dark:bg-indigo-950/10">
                <?= number_format($newSalary, 2, ',', '.') ?> <?= e($p['currency'] ?? 'TRY') ?>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Closing Note -->
      <div class="text-sm text-gray-700 dark:text-slate-300 pt-2">
        <p><?= __('compensation.letter_closing') ?></p>
      </div>

      <!-- Signatures Area -->
      <div class="grid grid-cols-2 gap-8 pt-12 border-t border-gray-200 dark:border-slate-800 text-xs">
        <div class="text-center space-y-16">
          <div class="font-bold text-gray-800 dark:text-slate-200">
            <?= __('compensation.letter_sign_hr') ?>
          </div>
          <div class="border-t border-gray-300 dark:border-slate-700 mx-auto w-48 pt-2 text-gray-400 italic">
            <?= __('general.signature') ?> / <?= __('general.stamp') ?>
          </div>
        </div>

        <div class="text-center space-y-16">
          <div class="font-bold text-gray-800 dark:text-slate-200">
            <?= __('compensation.letter_sign_management') ?>
          </div>
          <div class="border-t border-gray-300 dark:border-slate-700 mx-auto w-48 pt-2 text-gray-400 italic">
            <?= __('general.signature') ?> / <?= __('general.stamp') ?>
          </div>
        </div>
      </div>

      <!-- Footer Metadata -->
      <div class="text-[10px] text-gray-400 dark:text-slate-500 text-center pt-6 border-t border-gray-100 dark:border-slate-800/60">
        <?= e($companyName) ?> &bull; <?= __('compensation.title') ?> &bull; <?= $refNo ?>
      </div>

    </div>
    <?php endforeach; ?>
  </div>

</body>
</html>
