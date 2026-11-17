<!DOCTYPE html>
<html lang="<?= e(Lang::getLocale()) ?>" class="bg-gray-100 dark:bg-slate-900">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= __('payroll.payslip') ?? 'Ücret Hesap Pusulası' ?> — <?= e(($slip['first_name'] ?? '') . ' ' . ($slip['last_name'] ?? '')) ?></title>
  <link rel="stylesheet" href="<?= asset('css/inter.css') ?>">
  <link rel="stylesheet" href="<?= asset('css/custom.css') ?>">
  <script src="<?= asset('js/tailwind.min.js') ?>"></script>
  <style>
    @media print {
      body { background: #fff !important; padding: 0 !important; }
      .no-print { display: none !important; }
      .slip-container { box-shadow: none !important; border: 1px solid #ddd !important; max-width: 100% !important; margin: 0 !important; }
    }
  </style>
</head>
<body class="p-4 sm:p-8 text-gray-800 dark:text-slate-100">
  <div class="max-w-4xl mx-auto space-y-4">
    <!-- Action Bar (Print / Back) -->
    <div class="flex items-center justify-between no-print bg-white dark:bg-slate-800 px-6 py-3.5 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700">
      <a href="<?= url('payroll/' . $slip['period_id']) ?>" class="inline-flex items-center gap-2 text-xs font-semibold text-gray-600 dark:text-slate-300 hover:text-blue-600 dark:hover:text-blue-400 transition">
        &larr; <?= __('general.back') ?? 'Bordroya Dön' ?>
      </a>
      <div class="flex items-center gap-3">
        <button onclick="window.print()" class="inline-flex items-center gap-2 rounded-xl bg-slate-900 dark:bg-slate-700 px-4 py-2 text-xs font-semibold text-white shadow hover:bg-slate-800 transition">
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
          </svg>
          <?= __('payroll.print_payslip') ?? 'Bordro Pusulasını Yazdır' ?>
        </button>
      </div>
    </div>

    <!-- Official Payslip Box -->
    <div class="slip-container bg-white dark:bg-slate-900 p-8 rounded-2xl shadow-md border border-gray-200 dark:border-slate-800 space-y-6">
      <!-- Header -->
      <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 border-b border-gray-200 dark:border-slate-800 pb-6">
        <div>
          <div class="flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-white font-bold text-lg">
              <?= mb_substr($slip['company_name'] ?? 'IK', 0, 1) ?>
            </div>
            <div>
              <h1 class="text-xl font-black text-gray-900 dark:text-white"><?= e($slip['company_name'] ?? APP_NAME) ?></h1>
              <p class="text-xs text-gray-500 dark:text-slate-400"><?= e($slip['company_address'] ?? 'Şirket Genel Merkezi') ?></p>
            </div>
          </div>
          <div class="mt-2.5">
            <span class="inline-block text-[11px] font-bold uppercase tracking-wider text-blue-700 dark:text-blue-400 bg-blue-50 dark:bg-blue-950/60 px-3 py-1 rounded-md border border-blue-100 dark:border-blue-900/60">
              4857 Sayılı İş Kanunu Md. 37 — Ücret Hesap Pusulası
            </span>
          </div>
        </div>

        <div class="text-left sm:text-right">
          <p class="text-sm font-bold text-gray-900 dark:text-white"><?= e($slip['period_name'] ?? 'Bordro Dönemi') ?></p>
          <p class="text-xs text-gray-500 mt-0.5">Dönem: <?= sprintf('%02d/%04d', $slip['month'], $slip['year']) ?></p>
          <p class="text-xs text-gray-400 mt-0.5">Düzenleme Tarihi: <?= date('d.m.Y') ?></p>
        </div>
      </div>

      <!-- Employee Information Grid -->
      <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs bg-gray-50 dark:bg-slate-800/60 p-4 rounded-xl border border-gray-100 dark:border-slate-800">
        <div>
          <span class="text-gray-400 block"><?= __('employees.full_name') ?? 'Adı Soyadı' ?></span>
          <span class="font-bold text-gray-900 dark:text-white text-sm"><?= e(($slip['first_name'] ?? '') . ' ' . ($slip['last_name'] ?? '')) ?></span>
        </div>
        <div>
          <span class="text-gray-400 block"><?= __('employees.national_id') ?? 'T.C. Kimlik No' ?></span>
          <span class="font-semibold text-gray-800 dark:text-slate-200"><?= e($slip['national_id'] ?: 'Belirtilmemiş') ?></span>
        </div>
        <div>
          <span class="text-gray-400 block"><?= __('employees.employee_code') ?? 'Sicil / Personel No' ?></span>
          <span class="font-semibold text-gray-800 dark:text-slate-200"><?= e($slip['employee_code'] ?: '-') ?></span>
        </div>
        <div>
          <span class="text-gray-400 block"><?= __('employees.department') ?? 'Departman' ?></span>
          <span class="font-semibold text-gray-800 dark:text-slate-200"><?= e($slip['department_name'] ?: '-') ?></span>
        </div>
        <div>
          <span class="text-gray-400 block"><?= __('employees.position') ?? 'Görevi / Pozisyon' ?></span>
          <span class="font-semibold text-gray-800 dark:text-slate-200"><?= e($slip['position_title'] ?: '-') ?></span>
        </div>
        <div>
          <span class="text-gray-400 block"><?= __('employees.hire_date') ?? 'İşe Giriş Tarihi' ?></span>
          <span class="font-semibold text-gray-800 dark:text-slate-200"><?= e(!empty($slip['hire_date']) ? date('d.m.Y', strtotime($slip['hire_date'])) : '-') ?></span>
        </div>
        <div>
          <span class="text-gray-400 block"><?= __('payroll.work_days') ?? 'Çalışma / SGK Gün' ?></span>
          <span class="font-semibold text-emerald-600"><?= (int) ($slip['work_days'] ?? 30) ?> Gün <?= !empty($slip['missing_days']) ? '(-' . $slip['missing_days'] . ' Eksik)' : '' ?></span>
        </div>
        <div>
          <span class="text-gray-400 block"><?= __('payroll.iban') ?? 'Banka & IBAN' ?></span>
          <span class="font-mono text-[11px] text-gray-700 dark:text-slate-300 truncate block"><?= e($slip['iban'] ?: ($slip['bank_name'] ?? '-')) ?></span>
        </div>
      </div>

      <!-- Main Breakdown: Earnings & Deductions Tables -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-xs">
        <!-- Earnings (Kazançlar) -->
        <div class="border border-gray-200 dark:border-slate-800 rounded-xl overflow-hidden">
          <div class="bg-gray-50 dark:bg-slate-800/80 px-4 py-2.5 font-bold text-gray-900 dark:text-white border-b border-gray-200 dark:border-slate-800 flex justify-between">
            <span>KAZANÇLAR (İSTİHKAKLAR)</span>
            <span>TUTAR (TL)</span>
          </div>
          <table class="w-full divide-y divide-gray-100 dark:divide-slate-800">
            <tbody>
              <tr>
                <td class="px-4 py-2 text-gray-600 dark:text-slate-400">Temel Brüt Ücret (Aylık)</td>
                <td class="px-4 py-2 text-right font-medium"><?= number_format((float) $slip['base_salary'], 2, ',', '.') ?> ₺</td>
              </tr>
              <?php if ((float) ($slip['overtime_amount'] ?? 0) > 0): ?>
                <tr>
                  <td class="px-4 py-2 text-gray-600 dark:text-slate-400">Fazla Mesai Ücreti (<?= (float) $slip['overtime_hours'] ?> Saat)</td>
                  <td class="px-4 py-2 text-right font-medium text-indigo-600"><?= number_format((float) $slip['overtime_amount'], 2, ',', '.') ?> ₺</td>
                </tr>
              <?php endif; ?>
              <?php if ((float) ($slip['bonus'] ?? 0) > 0): ?>
                <tr>
                  <td class="px-4 py-2 text-gray-600 dark:text-slate-400">Prim & İkramiye Ödemesi</td>
                  <td class="px-4 py-2 text-right font-medium text-emerald-600"><?= number_format((float) $slip['bonus'], 2, ',', '.') ?> ₺</td>
                </tr>
              <?php endif; ?>
              <?php if ((float) ($slip['allowances'] ?? 0) > 0): ?>
                <tr>
                  <td class="px-4 py-2 text-gray-600 dark:text-slate-400">Yol & Yemek Yardımı</td>
                  <td class="px-4 py-2 text-right font-medium text-emerald-600"><?= number_format((float) $slip['allowances'], 2, ',', '.') ?> ₺</td>
                </tr>
              <?php endif; ?>
              <?php if (!empty($slip['missing_days']) && $slip['missing_days'] > 0): ?>
                <tr class="bg-rose-50/40 dark:bg-rose-950/20 text-rose-600">
                  <td class="px-4 py-2">Eksik Gün Kesintisi (<?= (int)$slip['missing_days'] ?> Gün)</td>
                  <td class="px-4 py-2 text-right font-medium">-<?= number_format(((float)$slip['base_salary'] / 30) * (int)$slip['missing_days'], 2, ',', '.') ?> ₺</td>
                </tr>
              <?php endif; ?>
            </tbody>
            <tfoot class="bg-slate-50 dark:bg-slate-800/50 font-bold border-t border-gray-200 dark:border-slate-700">
              <tr>
                <td class="px-4 py-2.5 text-gray-900 dark:text-white">TOPLAM BRÜT KAZANÇ</td>
                <td class="px-4 py-2.5 text-right text-gray-900 dark:text-white text-sm"><?= number_format((float) $slip['gross_salary'], 2, ',', '.') ?> ₺</td>
              </tr>
            </tfoot>
          </table>
        </div>

        <!-- Deductions (Yasal & Özel Kesintiler) -->
        <div class="border border-gray-200 dark:border-slate-800 rounded-xl overflow-hidden">
          <div class="bg-gray-50 dark:bg-slate-800/80 px-4 py-2.5 font-bold text-gray-900 dark:text-white border-b border-gray-200 dark:border-slate-800 flex justify-between">
            <span>YASAL VE ÖZEL KESİNTİLER</span>
            <span>TUTAR (TL)</span>
          </div>
          <table class="w-full divide-y divide-gray-100 dark:divide-slate-800">
            <tbody>
              <tr>
                <td class="px-4 py-2 text-gray-600 dark:text-slate-400">SGK Primi İşçi Payı (%14)</td>
                <td class="px-4 py-2 text-right font-medium"><?= number_format((float) $slip['sgk_employee'], 2, ',', '.') ?> ₺</td>
              </tr>
              <tr>
                <td class="px-4 py-2 text-gray-600 dark:text-slate-400">İşsizlik Sigortası Primi (%1)</td>
                <td class="px-4 py-2 text-right font-medium"><?= number_format((float) $slip['unemployment_employee'], 2, ',', '.') ?> ₺</td>
              </tr>
              <tr>
                <td class="px-4 py-2 text-gray-600 dark:text-slate-400">
                  Gelir Vergisi
                  <?php if ((float) ($slip['tax_exemption'] ?? 0) > 0): ?>
                    <span class="text-[10px] text-emerald-500 block">(Asgari Ücret İstisnası: -<?= number_format((float) $slip['tax_exemption'], 2, ',', '.') ?> ₺)</span>
                  <?php endif; ?>
                </td>
                <td class="px-4 py-2 text-right font-medium"><?= number_format((float) $slip['income_tax'], 2, ',', '.') ?> ₺</td>
              </tr>
              <tr>
                <td class="px-4 py-2 text-gray-600 dark:text-slate-400">
                  Damga Vergisi
                  <?php if ((float) ($slip['stamp_tax_exemption'] ?? 0) > 0): ?>
                    <span class="text-[10px] text-emerald-500 block">(Damga İstisnası: -<?= number_format((float) $slip['stamp_tax_exemption'], 2, ',', '.') ?> ₺)</span>
                  <?php endif; ?>
                </td>
                <td class="px-4 py-2 text-right font-medium"><?= number_format((float) $slip['stamp_tax'], 2, ',', '.') ?> ₺</td>
              </tr>
              <?php if ((float) ($slip['advance_deduction'] ?? 0) > 0): ?>
                <tr>
                  <td class="px-4 py-2 text-gray-600 dark:text-slate-400">Avans Mahsubu</td>
                  <td class="px-4 py-2 text-right font-medium text-rose-500"><?= number_format((float) $slip['advance_deduction'], 2, ',', '.') ?> ₺</td>
                </tr>
              <?php endif; ?>
              <?php if ((float) ($slip['garnishment_deduction'] ?? 0) > 0): ?>
                <tr>
                  <td class="px-4 py-2 text-gray-600 dark:text-slate-400">İcra / Nafaka Kesintisi</td>
                  <td class="px-4 py-2 text-right font-medium text-rose-500"><?= number_format((float) $slip['garnishment_deduction'], 2, ',', '.') ?> ₺</td>
                </tr>
              <?php endif; ?>
              <?php if ((float) ($slip['bes_deduction'] ?? 0) > 0): ?>
                <tr>
                  <td class="px-4 py-2 text-gray-600 dark:text-slate-400">Bireysel Emeklilik (BES)</td>
                  <td class="px-4 py-2 text-right font-medium text-rose-500"><?= number_format((float) $slip['bes_deduction'], 2, ',', '.') ?> ₺</td>
                </tr>
              <?php endif; ?>
            </tbody>
            <tfoot class="bg-slate-50 dark:bg-slate-800/50 font-bold border-t border-gray-200 dark:border-slate-700">
              <tr>
                <td class="px-4 py-2.5 text-rose-600 dark:text-rose-400">TOPLAM KESİNTİLER</td>
                <td class="px-4 py-2.5 text-right text-rose-600 dark:text-rose-400 text-sm"><?= number_format((float) $slip['total_deductions'], 2, ',', '.') ?> ₺</td>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>

      <!-- Net Payout Box -->
      <div class="flex flex-col sm:flex-row items-center justify-between p-6 bg-emerald-50 dark:bg-emerald-950/40 rounded-2xl border border-emerald-200 dark:border-emerald-800 gap-4">
        <div>
          <p class="text-xs font-semibold uppercase tracking-wider text-emerald-800 dark:text-emerald-300">ÖDENECEK NET MAAŞ</p>
          <p class="text-xs text-emerald-700 dark:text-emerald-400 mt-0.5">Personelin banka hesabına yatırılacak net hak ediş tutarıdır.</p>
        </div>
        <div class="text-right">
          <span class="text-3xl font-black text-emerald-600 dark:text-emerald-400">
            <?= number_format((float) $slip['net_salary'], 2, ',', '.') ?> ₺
          </span>
        </div>
      </div>

      <!-- Tax & Social Security Bases + Employer Cost (Information Section) -->
      <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 p-4 bg-gray-50 dark:bg-slate-800/40 rounded-xl border border-gray-100 dark:border-slate-800 text-[11px] text-gray-600 dark:text-slate-400">
        <div>
          <span class="text-gray-400 block">Gelir Vergisi Matrahı</span>
          <span class="font-bold text-gray-800 dark:text-slate-200"><?= number_format((float) $slip['tax_base'], 2, ',', '.') ?> ₺</span>
        </div>
        <div>
          <span class="text-gray-400 block">Kümülatif GV Matrahı</span>
          <span class="font-bold text-gray-800 dark:text-slate-200"><?= number_format((float) $slip['cumulative_tax_base'], 2, ',', '.') ?> ₺</span>
        </div>
        <div>
          <span class="text-gray-400 block">SGK İşveren Primi (%15.5)</span>
          <span class="font-bold text-gray-800 dark:text-slate-200"><?= number_format((float) $slip['sgk_employer'], 2, ',', '.') ?> ₺</span>
        </div>
        <div>
          <span class="text-gray-400 block">Toplam İşveren Maliyeti</span>
          <span class="font-bold text-blue-600 dark:text-blue-400"><?= number_format((float) $slip['total_employer_cost'], 2, ',', '.') ?> ₺</span>
        </div>
      </div>

      <!-- Legal Declaration & Signatures -->
      <div class="pt-6 border-t border-gray-200 dark:border-slate-800 space-y-8">
        <p class="text-[11px] text-gray-500 dark:text-slate-400 italic text-center">
          "Yukarıda dökümü yapılan <?= e($slip['period_name'] ?? 'ilgili dönem') ?> ücretimi ve her türlü sosyal hak ve alacaklarımı eksiksiz olarak nakden / banka kanalıyla teslim aldım."
        </p>
        <div class="grid grid-cols-2 gap-8 text-center text-xs">
          <div>
            <p class="font-bold text-gray-900 dark:text-white">İŞVEREN / YETKİLİ KAŞE - İMZA</p>
            <div class="h-20 border-b border-gray-300 dark:border-slate-700 mt-2"></div>
          </div>
          <div>
            <p class="font-bold text-gray-900 dark:text-white">PERSONEL İMZA</p>
            <div class="h-20 border-b border-gray-300 dark:border-slate-700 mt-2"></div>
            <p class="text-[10px] text-gray-400 mt-1"><?= e(($slip['first_name'] ?? '') . ' ' . ($slip['last_name'] ?? '')) ?></p>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
