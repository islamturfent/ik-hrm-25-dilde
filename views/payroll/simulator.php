<div class="space-y-6" x-data="{
  calcType: 'gross_to_net',
  amount: 45000,
  cumulative: 0,
  overtime_hours: 0,
  bonus: 0,
  allowances: 0,
  advance: 0,
  garnishment: 0,
  bes: 0,
  loading: false,
  result: null,

  calculate() {
    this.loading = true;
    const params = new URLSearchParams({
      ajax: '1',
      type: this.calcType,
      amount: this.amount || 0,
      cumulative: this.cumulative || 0,
      overtime_hours: this.overtime_hours || 0,
      bonus: this.bonus || 0,
      allowances: this.allowances || 0,
      advance: this.advance || 0,
      garnishment: this.garnishment || 0,
      bes: this.bes || 0
    });

    fetch('<?= url('payroll/simulator') ?>?' + params.toString())
      .then(res => res.json())
      .then(json => {
        this.loading = false;
        if (json.status === 'success') {
          this.result = json.data;
        }
      })
      .catch(err => {
        this.loading = false;
        console.error(err);
      });
  },

  formatMoney(val) {
    if (val === undefined || val === null) return '0,00 ₺';
    return new Intl.NumberFormat('tr-TR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(val) + ' ₺';
  }
}" x-init="calculate()">
  <!-- Header -->
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm">
    <div class="flex items-center gap-4">
      <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-50 dark:bg-indigo-950/60 text-indigo-600 dark:text-indigo-400">
        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
        </svg>
      </div>
      <div>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= __('payroll.simulator_title') ?? 'Bordro & Maaş Simülatörü' ?></h1>
        <p class="text-xs sm:text-sm text-gray-500 dark:text-slate-400 mt-0.5">
          Brütten Nete ve Netten Brüte yasal vergi dilimleri, SGK ve asgari ücret istisnası ile anlık simülasyon
        </p>
      </div>
    </div>

    <a href="<?= url('payroll') ?>" class="rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-4 py-2.5 text-xs font-semibold text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-700 transition self-start sm:self-auto">
      &larr; <?= __('payroll.title') ?? 'Bordroya Dön' ?>
    </a>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <!-- Simulator Controls Column -->
    <div class="lg:col-span-5 bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm space-y-5">
      <!-- Calculation Type Toggle -->
      <div>
        <label class="block text-xs font-bold text-gray-700 dark:text-slate-300 uppercase tracking-wider mb-2">Hesaplama Türü</label>
        <div class="grid grid-cols-2 gap-2 bg-gray-100 dark:bg-slate-800 p-1 rounded-xl">
          <button type="button" @click="calcType = 'gross_to_net'; calculate();" :class="calcType === 'gross_to_net' ? 'bg-white dark:bg-slate-700 text-blue-600 dark:text-white shadow-sm' : 'text-gray-500 hover:text-gray-900'" class="py-2 text-xs font-bold rounded-lg transition text-center">
            Brütten Nete
          </button>
          <button type="button" @click="calcType = 'net_to_gross'; calculate();" :class="calcType === 'net_to_gross' ? 'bg-white dark:bg-slate-700 text-blue-600 dark:text-white shadow-sm' : 'text-gray-500 hover:text-gray-900'" class="py-2 text-xs font-bold rounded-lg transition text-center">
            Netten Brüte
          </button>
        </div>
      </div>

      <!-- Main Amount Input -->
      <div>
        <label class="block text-xs font-bold text-gray-700 dark:text-slate-300" x-text="calcType === 'gross_to_net' ? 'Temel Brüt Ücret (₺)' : 'Hedeflenen Net Ücret (₺)'"></label>
        <div class="relative mt-1">
          <input type="number" step="100" min="0" x-model.number="amount" @input.debounce.300ms="calculate()" class="block w-full rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-4 py-2.5 text-base font-bold text-gray-900 dark:text-white focus:border-blue-500 focus:ring-blue-500">
          <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-4">
            <span class="text-xs font-bold text-gray-400">TRY</span>
          </div>
        </div>
        <p class="text-[11px] text-gray-400 mt-1">2026 Brüt Asgari Ücret benchmark: 26.005,50 ₺</p>
      </div>

      <!-- Cumulative Tax Base -->
      <div>
        <label class="block text-xs font-semibold text-gray-700 dark:text-slate-300">Dönem Başı Kümülatif GV Matrahı (₺)</label>
        <input type="number" step="100" min="0" x-model.number="cumulative" @input.debounce.300ms="calculate()" class="mt-1 block w-full rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-xs text-gray-900 dark:text-white focus:border-blue-500 focus:ring-blue-500">
        <span class="text-[10px] text-gray-400">Yıl içindeki önceki ayların vergi dilimi geçişlerini simüle eder.</span>
      </div>

      <!-- Additional Components Accordion / Grid -->
      <div class="border-t border-gray-100 dark:border-slate-800 pt-4 space-y-3">
        <p class="text-xs font-bold text-gray-700 dark:text-slate-300">Ek Ödemeler ve Kesintiler</p>

        <div class="grid grid-cols-2 gap-3 text-xs">
          <!-- Overtime Hours -->
          <div>
            <label class="block text-[11px] text-gray-500">Fazla Mesai Saati</label>
            <input type="number" step="1" min="0" x-model.number="overtime_hours" @input.debounce.300ms="calculate()" class="mt-1 block w-full rounded-lg border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-2.5 py-1.5 text-xs text-gray-900 dark:text-white">
          </div>

          <!-- Bonus -->
          <div>
            <label class="block text-[11px] text-gray-500">Prim / İkramiye (₺)</label>
            <input type="number" step="100" min="0" x-model.number="bonus" @input.debounce.300ms="calculate()" class="mt-1 block w-full rounded-lg border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-2.5 py-1.5 text-xs text-gray-900 dark:text-white">
          </div>

          <!-- Allowances -->
          <div>
            <label class="block text-[11px] text-gray-500">Yol & Yemek Yardımı (₺)</label>
            <input type="number" step="100" min="0" x-model.number="allowances" @input.debounce.300ms="calculate()" class="mt-1 block w-full rounded-lg border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-2.5 py-1.5 text-xs text-gray-900 dark:text-white">
          </div>

          <!-- Advance -->
          <div>
            <label class="block text-[11px] text-gray-500">Avans Mahsubu (₺)</label>
            <input type="number" step="100" min="0" x-model.number="advance" @input.debounce.300ms="calculate()" class="mt-1 block w-full rounded-lg border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-2.5 py-1.5 text-xs text-gray-900 dark:text-white">
          </div>

          <!-- Garnishment -->
          <div>
            <label class="block text-[11px] text-gray-500">İcra Kesintisi (₺)</label>
            <input type="number" step="100" min="0" x-model.number="garnishment" @input.debounce.300ms="calculate()" class="mt-1 block w-full rounded-lg border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-2.5 py-1.5 text-xs text-gray-900 dark:text-white">
          </div>

          <!-- BES -->
          <div>
            <label class="block text-[11px] text-gray-500">BES Kesintisi (₺)</label>
            <input type="number" step="100" min="0" x-model.number="bes" @input.debounce.300ms="calculate()" class="mt-1 block w-full rounded-lg border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-2.5 py-1.5 text-xs text-gray-900 dark:text-white">
          </div>
        </div>
      </div>
    </div>

    <!-- Live Results Dashboard Column -->
    <div class="lg:col-span-7 space-y-5">
      <!-- Big Highlights Cards -->
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <!-- Net Salary Card -->
        <div class="rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-700 text-white p-6 shadow-md relative overflow-hidden">
          <div class="relative z-10">
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-100">ÖDENECEK NET MAAŞ</span>
            <div class="text-3xl font-black mt-2" x-text="formatMoney(result?.net_salary)"></div>
            <p class="text-xs text-emerald-100 mt-1">Personelin eline geçen net tutar</p>
          </div>
          <svg class="absolute -right-4 -bottom-4 h-28 w-28 text-white/10" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1.41 16.09V20h-2.67v-1.93c-1.71-.36-3.16-1.46-3.27-3.4h1.96c.1 1.05.82 1.87 2.65 1.87 1.96 0 2.4-.98 2.4-1.59 0-.83-.44-1.61-2.67-2.14-2.48-.6-4.18-1.62-4.18-3.67 0-1.72 1.39-2.84 3.11-3.21V4h2.67v1.95c1.86.45 2.79 1.86 2.85 3.11H14.3c-.05-.77-.53-1.62-2.17-1.62-1.46 0-2.31.67-2.31 1.48 0 .86.71 1.39 2.59 1.85 2.64.63 4.26 1.62 4.26 3.73 0 1.96-1.55 3.15-3.26 3.59z"/></svg>
        </div>

        <!-- Total Employer Cost Card -->
        <div class="rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-800 text-white p-6 shadow-md relative overflow-hidden">
          <div class="relative z-10">
            <span class="text-xs font-bold uppercase tracking-wider text-blue-100">TOPLAM İŞVEREN MALİYETİ</span>
            <div class="text-3xl font-black mt-2" x-text="formatMoney(result?.total_employer_cost)"></div>
            <p class="text-xs text-blue-100 mt-1">Brüt + SGK İşveren (%15.5) + İşsizlik (%2)</p>
          </div>
          <svg class="absolute -right-4 -bottom-4 h-28 w-28 text-white/10" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-2 10h-4v4h-2v-4H7v-2h4V7h2v4h4v2z"/></svg>
        </div>
      </div>

      <!-- Detailed Breakdown Table -->
      <div class="bg-white dark:bg-slate-900 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm overflow-hidden text-xs">
        <div class="px-6 py-4 border-b border-gray-100 dark:border-slate-800 font-bold text-gray-900 dark:text-white flex items-center justify-between">
          <span>Yasal Kesinti ve İstisna Dökümü</span>
          <span class="text-[11px] text-gray-400 font-normal">Otomatik Güncel Mevzuat</span>
        </div>

        <div class="divide-y divide-gray-100 dark:divide-slate-800">
          <div class="px-6 py-3 flex items-center justify-between">
            <span class="text-gray-600 dark:text-slate-400">Toplam Brüt Kazanç</span>
            <span class="font-bold text-gray-900 dark:text-white" x-text="formatMoney(result?.gross_salary)"></span>
          </div>

          <div class="px-6 py-3 flex items-center justify-between">
            <span class="text-gray-600 dark:text-slate-400">SGK Primi İşçi Payı (%14)</span>
            <span class="font-medium text-gray-900 dark:text-white" x-text="formatMoney(result?.sgk_employee)"></span>
          </div>

          <div class="px-6 py-3 flex items-center justify-between">
            <span class="text-gray-600 dark:text-slate-400">İşsizlik Sigortası Primi (%1)</span>
            <span class="font-medium text-gray-900 dark:text-white" x-text="formatMoney(result?.unemployment_employee)"></span>
          </div>

          <div class="px-6 py-3 flex items-center justify-between">
            <span class="text-gray-600 dark:text-slate-400">Gelir Vergisi Matrahı</span>
            <span class="font-medium text-gray-900 dark:text-white" x-text="formatMoney(result?.tax_base)"></span>
          </div>

          <div class="px-6 py-3 flex items-center justify-between">
            <div>
              <span class="text-gray-600 dark:text-slate-400">Ödenecek Gelir Vergisi</span>
              <span class="text-[10px] text-emerald-500 block">Asgari Ücret GV İstisnası: -<span x-text="formatMoney(result?.tax_exemption)"></span></span>
            </div>
            <span class="font-medium text-gray-900 dark:text-white" x-text="formatMoney(result?.income_tax)"></span>
          </div>

          <div class="px-6 py-3 flex items-center justify-between">
            <div>
              <span class="text-gray-600 dark:text-slate-400">Ödenecek Damga Vergisi (‰7.59)</span>
              <span class="text-[10px] text-emerald-500 block">Damga İstisnası: -<span x-text="formatMoney(result?.stamp_tax_exemption)"></span></span>
            </div>
            <span class="font-medium text-gray-900 dark:text-white" x-text="formatMoney(result?.stamp_tax)"></span>
          </div>

          <div class="px-6 py-3 flex items-center justify-between bg-rose-50/50 dark:bg-rose-950/20 text-rose-700 dark:text-rose-400 font-bold">
            <span>Toplam Yasal & Özel Kesintiler</span>
            <span x-text="formatMoney(result?.total_deductions)"></span>
          </div>

          <div class="px-6 py-3 flex items-center justify-between bg-slate-50 dark:bg-slate-800/50">
            <span class="text-gray-600 dark:text-slate-400">SGK İşveren Primi (%15.5)</span>
            <span class="font-medium text-gray-900 dark:text-white" x-text="formatMoney(result?.sgk_employer)"></span>
          </div>

          <div class="px-6 py-3 flex items-center justify-between bg-slate-50 dark:bg-slate-800/50">
            <span class="text-gray-600 dark:text-slate-400">İşveren İşsizlik Primi (%2)</span>
            <span class="font-medium text-gray-900 dark:text-white" x-text="formatMoney(result?.unemployment_employer)"></span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
