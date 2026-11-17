<?php
/**
 * QR Code PDKS & Kiosk View
 */
$kioskCompany = Auth::company();
$kioskLogo = company_logo_url($kioskCompany['logo'] ?? null);
$kioskCompanyName = $kioskCompany['name'] ?? (defined('APP_NAME') ? APP_NAME : 'HR Management');
$showEmployeeList = $showEmployeeList ?? (setting('kiosk_show_employee_list', '1') === '1');
?>

<!-- Zero-dependency Local QR Code Generator Library -->
<script src="<?= asset('js/qrcode.min.js') ?>"></script>

<style>
/* Fullscreen Kiosk Scroll & Fit Rules */
#kiosk-container:fullscreen {
  overflow-y: auto !important;
  max-height: 100vh !important;
  padding: 1.5rem !important;
}

/* Print Styles for Entrance A4 Poster */
@media print {
  body * {
    visibility: hidden !important;
  }
  #print-poster-card, #print-poster-card * {
    visibility: visible !important;
  }
  #print-poster-card {
    position: fixed !important;
    left: 0 !important;
    top: 0 !important;
    width: 100vw !important;
    height: 100vh !important;
    display: flex !important;
    flex-direction: column !important;
    align-items: center !important;
    justify-content: center !important;
    background: #ffffff !important;
    color: #0f172a !important;
    padding: 3cm 2cm !important;
    box-sizing: border-box !important;
    z-index: 999999 !important;
  }
}
</style>

<script>
function kioskAttendanceApp() {
  return {
    mode: 'kiosk',
    kioskTab: 'qr',
    qrSize: 280,
    isFullscreen: false,
    currentTime: '',
    currentDate: '',
    clockInterval: null,
    pinCode: '',
    loading: false,
    employee: null,
    punchResult: null,
    errorMessage: '',
    timerSeconds: 0,
    timerInterval: null,
    empSearch: '',
    activeEmployees: <?= json_encode(array_map(function($e) {
      return [
        'id' => (int)$e['id'],
        'code' => $e['employee_code'] ?? ('EMP-' . str_pad((string)$e['id'], 4, '0', STR_PAD_LEFT)),
        'name' => $e['first_name'] . ' ' . $e['last_name'],
        'dept' => $e['department_name'] ?? '—',
        'avatar' => avatar_url($e['photo'] ?? null, $e['first_name'] . ' ' . $e['last_name']),
      ];
    }, $activeEmployees ?? []), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?>,

    init() {
      this.updateClock();
      this.clockInterval = setInterval(() => { this.updateClock(); }, 1000);
      this.$nextTick(() => { this.renderQrCode(); });
      this.$watch('qrSize', () => { this.$nextTick(() => { this.renderQrCode(); }); });
      this.$watch('kioskTab', (val) => {
        if (val === 'qr') {
          this.$nextTick(() => { this.renderQrCode(); });
        }
      });
      document.addEventListener('fullscreenchange', () => {
        this.isFullscreen = !!document.fullscreenElement;
      });
    },

    updateClock() {
      const now = new Date();
      this.currentTime = now.toLocaleTimeString('tr-TR', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
      this.currentDate = now.toLocaleDateString('tr-TR', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
    },

    renderQrCode() {
      const box = document.getElementById('kiosk-qrcode');
      if (!box || typeof QRCode === 'undefined') return;
      box.innerHTML = '';
      
      const payload = '<?= url('attendance/qr?action=punch&token=' . $todayToken) ?>';
      new QRCode(box, {
        text: payload,
        width: this.qrSize,
        height: this.qrSize,
        colorDark: '#000000',
        colorLight: '#ffffff',
        correctLevel: QRCode.CorrectLevel.H // Level H = Highest Error Correction (30% fault tolerance)
      });

      // Also render print poster version
      const printBox = document.getElementById('poster-qrcode');
      if (printBox && typeof QRCode !== 'undefined') {
        printBox.innerHTML = '';
        new QRCode(printBox, {
          text: payload,
          width: 360,
          height: 360,
          colorDark: '#000000',
          colorLight: '#ffffff',
          correctLevel: QRCode.CorrectLevel.H
        });
      }
    },

    toggleFullscreen() {
      const elem = document.getElementById('kiosk-container') || document.documentElement;
      if (!document.fullscreenElement) {
        elem.requestFullscreen().then(() => {
          this.isFullscreen = true;
        }).catch(() => {});
      } else {
        if (document.exitFullscreen) {
          document.exitFullscreen().then(() => {
            this.isFullscreen = false;
          }).catch(() => {});
        }
      }
    },

    get filteredEmployees() {
      if (!this.empSearch.trim()) return this.activeEmployees;
      const q = this.empSearch.toLowerCase();
      return this.activeEmployees.filter(e => 
        e.name.toLowerCase().includes(q) || 
        e.code.toLowerCase().includes(q) || 
        e.dept.toLowerCase().includes(q)
      );
    },

    pressKey(digit) {
      if (this.pinCode.length < 12) {
        this.pinCode += digit;
        this.errorMessage = '';
      }
    },
    deleteKey() {
      this.pinCode = this.pinCode.slice(0, -1);
      this.errorMessage = '';
    },
    clearKeypad() {
      this.pinCode = '';
      this.employee = null;
      this.errorMessage = '';
      this.punchResult = null;
      this.empSearch = '';
      if (this.timerInterval) clearInterval(this.timerInterval);
    },
    selectEmployeeFromList(emp) {
      this.pinCode = emp.code;
      this.empSearch = '';
      this.lookupEmployee(emp.code);
    },
    async lookupEmployee(codeOverride = null) {
      const code = (codeOverride || this.pinCode).trim();
      if (!code) return;
      this.loading = true;
      this.errorMessage = '';
      this.punchResult = null;
      try {
        const fd = new FormData();
        fd.append('code', code);
        fd.append('_csrf_token', '<?= csrf_token() ?>');
        const res = await fetch('<?= url('attendance/kiosk/lookup') ?>', {
          method: 'POST',
          body: fd
        });
        const data = await res.json();
        if (data.success && data.employee) {
          this.employee = data.employee;
          this.pinCode = data.employee.employee_code;
        } else {
          this.employee = null;
          this.errorMessage = data.message || '<?= e(__('attendance.employee_not_found')) ?>';
        }
      } catch (e) {
        this.errorMessage = '<?= e(__('attendance.connection_error')) ?>';
      } finally {
        this.loading = false;
      }
    },
    async executePunch(action = 'auto') {
      if (!this.employee) return;
      this.loading = true;
      this.errorMessage = '';
      try {
        const fd = new FormData();
        fd.append('employee_id', this.employee.id);
        fd.append('action', action);
        fd.append('_csrf_token', '<?= csrf_token() ?>');
        const res = await fetch('<?= url('attendance/kiosk/punch') ?>', {
          method: 'POST',
          body: fd
        });
        const data = await res.json();
        if (data.success) {
          this.punchResult = data;
          this.playChime(data.action === 'clock_in');
          this.startAutoReset(5);
        } else {
          this.errorMessage = data.message || '<?= e(__('attendance.action_failed')) ?>';
        }
      } catch (e) {
        this.errorMessage = '<?= e(__('attendance.connection_error')) ?>';
      } finally {
        this.loading = false;
      }
    },
    startAutoReset(seconds) {
      if (this.timerInterval) clearInterval(this.timerInterval);
      this.timerSeconds = seconds;
      this.timerInterval = setInterval(() => {
        this.timerSeconds--;
        if (this.timerSeconds <= 0) {
          clearInterval(this.timerInterval);
          this.clearKeypad();
        }
      }, 1000);
    },
    playChime(isClockIn) {
      try {
        const AudioCtx = window.AudioContext || window.webkitAudioContext;
        if (!AudioCtx) return;
        const ctx = new AudioCtx();
        const osc = ctx.createOscillator();
        const gain = ctx.createGain();
        osc.connect(gain);
        gain.connect(ctx.destination);
        if (isClockIn) {
          osc.frequency.setValueAtTime(523.25, ctx.currentTime);
          osc.frequency.setValueAtTime(659.25, ctx.currentTime + 0.12);
          osc.frequency.setValueAtTime(783.99, ctx.currentTime + 0.24);
        } else {
          osc.frequency.setValueAtTime(659.25, ctx.currentTime);
          osc.frequency.setValueAtTime(523.25, ctx.currentTime + 0.15);
        }
        gain.gain.setValueAtTime(0.15, ctx.currentTime);
        gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.5);
        osc.start();
        osc.stop(ctx.currentTime + 0.5);
      } catch (e) {}
    }
  };
}
</script>

<div class="space-y-4" x-data="kioskAttendanceApp()">

  <!-- 1. UNIFIED COMPACT TOP BAR (Fits on 1 line across all viewports) -->
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-white dark:bg-slate-900 px-5 py-3 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm">
    <!-- Title & Today Status Indicator -->
    <div class="flex items-center gap-3">
      <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 font-bold text-base shrink-0">
        📱
      </div>
      <div class="min-w-0">
        <div class="flex items-center gap-2 flex-wrap">
          <h1 class="text-sm sm:text-base font-extrabold text-gray-900 dark:text-white tracking-tight"><?= __('attendance.qr_pdks') ?></h1>
          <span class="text-xs text-gray-300 dark:text-slate-700">&bull;</span>
          <span class="text-xs font-semibold text-gray-600 dark:text-slate-300">
            <?php if (empty($todayStatus['clock_in'])): ?>
              <span class="text-amber-600 dark:text-amber-400 font-bold">● <?= __('attendance.not_clocked_in') ?></span>
            <?php elseif (empty($todayStatus['clock_out'])): ?>
              <span class="text-emerald-600 dark:text-emerald-400 font-bold">● <?= __('attendance.clocked_in') ?>: <?= e($todayStatus['clock_in']) ?></span>
            <?php else: ?>
              <span class="text-blue-600 dark:text-blue-400 font-bold">● <?= __('attendance.clocked_out') ?> (<?= e($todayStatus['clock_in']) ?> - <?= e($todayStatus['clock_out']) ?>)</span>
            <?php endif; ?>
          </span>
        </div>
      </div>
    </div>

    <!-- Right Actions: 1-Click Punch & Mode Switcher -->
    <div class="flex items-center gap-2.5 flex-wrap self-end sm:self-auto">
      <form method="POST" action="<?= url('attendance/qr/punch') ?>" class="inline">
        <?= csrf_field() ?>
        <input type="hidden" name="qr_code" value="<?= e($todayToken) ?>">
        <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl bg-blue-600 px-3.5 py-1.5 text-xs font-bold text-white shadow-sm hover:bg-blue-700 transition cursor-pointer">
          <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
          <span><?= empty($todayStatus['clock_in']) ? __('attendance.clock_in') : (empty($todayStatus['clock_out']) ? __('attendance.clock_out') : __('attendance.clock_in')) ?></span>
        </button>
      </form>

      <div class="flex items-center p-0.5 bg-slate-100 dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 text-xs font-semibold">
        <button @click="mode = 'kiosk'" :class="mode === 'kiosk' ? 'bg-white dark:bg-slate-900 text-blue-600 dark:text-blue-400 shadow-sm font-bold' : 'text-slate-600 dark:text-slate-400'" class="px-3 py-1.5 rounded-lg transition cursor-pointer">
          <?= __('attendance.kiosk_mode') ?>
        </button>
        <button @click="mode = 'scan'" :class="mode === 'scan' ? 'bg-white dark:bg-slate-900 text-blue-600 dark:text-blue-400 shadow-sm font-bold' : 'text-slate-600 dark:text-slate-400'" class="px-3 py-1.5 rounded-lg transition cursor-pointer">
          <?= __('attendance.quick_punch') ?>
        </button>
      </div>
    </div>
  </div>

  <!-- 2. MODE 1: KIOSK DISPLAY (Optimized to Fit Screen on Any Resolution) -->
  <div x-show="mode === 'kiosk'" id="kiosk-container" class="bg-white dark:bg-slate-900 p-4 sm:p-6 rounded-3xl border border-gray-100 dark:border-slate-800 shadow-sm space-y-4">
    
    <!-- Kiosk Header & Sub-Tabs -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-gray-100 dark:border-slate-800 pb-3">
      <div class="flex items-center gap-3">
        <div class="flex items-center gap-1.5">
          <?php if ($kioskLogo): ?>
            <img src="<?= e($kioskLogo) ?>" alt="Logo" class="h-6 max-w-[100px] object-contain">
          <?php endif; ?>
          <span class="text-sm font-black text-gray-900 dark:text-white"><?= e($kioskCompanyName) ?></span>
        </div>
        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 dark:bg-blue-950/60 text-blue-700 dark:text-blue-300 border border-blue-200 dark:border-blue-800">
          <span class="h-1.5 w-1.5 rounded-full bg-blue-500 animate-ping"></span> <?= __('attendance.kiosk_badge') ?>
        </span>

        <?php if (Auth::isSuperAdmin()): ?>
          <!-- Super Admin Quick Toggle for Kiosk Employee List -->
          <form method="POST" action="<?= url('attendance/kiosk/toggle-list') ?>" class="inline-flex items-center">
            <?= csrf_field() ?>
            <button type="submit" 
                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl text-[10px] font-bold border transition cursor-pointer <?= $showEmployeeList ? 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 border-emerald-200 dark:border-emerald-800/80 hover:bg-emerald-100' : 'bg-rose-50 dark:bg-rose-950/60 text-rose-700 dark:text-rose-300 border-rose-200 dark:border-rose-800/80 hover:bg-rose-100' ?>"
                    title="Süper Admin: Kiosk Personel Listesini Aktif/Pasif Yap">
              <span class="h-1.5 w-1.5 rounded-full <?= $showEmployeeList ? 'bg-emerald-500' : 'bg-rose-500' ?>"></span>
              <span><?= __('settings.kiosk_list_badge') ?>: <strong><?= $showEmployeeList ? __('settings.status_active') : __('settings.status_inactive') ?></strong></span>
            </button>
          </form>
        <?php endif; ?>
      </div>

      <!-- Kiosk Mode Selector Tabs (QR vs Manual Code) -->
      <div class="flex items-center bg-gray-100 dark:bg-slate-800/80 p-1 rounded-xl border border-gray-200/60 dark:border-slate-700 text-xs font-bold shrink-0 self-start sm:self-auto">
        <button type="button" @click="kioskTab = 'qr'" 
                :class="kioskTab === 'qr' ? 'bg-white dark:bg-slate-900 text-blue-600 dark:text-blue-400 shadow-sm' : 'text-gray-600 dark:text-slate-400 hover:text-gray-900'"
                class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg transition cursor-pointer">
          <span><?= __('attendance.kiosk_tab_qr') ?></span>
        </button>
        <button type="button" @click="kioskTab = 'manual'" 
                :class="kioskTab === 'manual' ? 'bg-white dark:bg-slate-900 text-blue-600 dark:text-blue-400 shadow-sm' : 'text-gray-600 dark:text-slate-400 hover:text-gray-900'"
                class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg transition cursor-pointer">
          <span><?= __('attendance.kiosk_tab_manual') ?></span>
        </button>
      </div>
    </div>

    <!-- SUB-TAB 1: QR CODE DISPLAY (2-Column Screen-Fit Layout) -->
    <div x-show="kioskTab === 'qr'" class="py-2">
      <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
        
        <!-- Left Side: Pristine High-Contrast White QR Card -->
        <div class="md:col-span-5 flex flex-col items-center justify-center">
          <div class="inline-block relative p-5 sm:p-6 rounded-3xl bg-white border-4 border-slate-200 dark:border-slate-700 shadow-xl transition-all">
            <!-- Corner Framing Camera Guides -->
            <div class="absolute top-2.5 left-2.5 w-5 h-5 border-t-2 border-l-2 border-blue-600 rounded-tl-lg pointer-events-none"></div>
            <div class="absolute top-2.5 right-2.5 w-5 h-5 border-t-2 border-r-2 border-blue-600 rounded-tr-lg pointer-events-none"></div>
            <div class="absolute bottom-2.5 left-2.5 w-5 h-5 border-b-2 border-l-2 border-blue-600 rounded-bl-lg pointer-events-none"></div>
            <div class="absolute bottom-2.5 right-2.5 w-5 h-5 border-b-2 border-r-2 border-blue-600 rounded-br-lg pointer-events-none"></div>

            <!-- Dynamic Real QR Code Canvas Container -->
            <div id="kiosk-qrcode" class="flex items-center justify-center select-none overflow-hidden mx-auto bg-white"></div>

            <!-- Bottom Branding Pill -->
            <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-center gap-2">
              <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
              <span class="text-[11px] font-bold text-slate-700 uppercase tracking-wider"><?= e($kioskCompanyName) ?> PDKS</span>
            </div>
          </div>
        </div>

        <!-- Right Side: Digital Clock + Guide + Controls + Alt Button -->
        <div class="md:col-span-7 space-y-4 text-center md:text-left">
          
          <!-- Live Clock & Date -->
          <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/80 dark:border-slate-800 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex items-center gap-3 justify-center sm:justify-start">
              <div class="h-10 w-10 rounded-xl bg-blue-600/10 text-blue-600 dark:text-blue-400 flex items-center justify-center font-bold text-lg shrink-0">
                ⏱️
              </div>
              <div>
                <div class="text-3xl sm:text-4xl font-black font-mono tracking-tight text-slate-900 dark:text-white" x-text="currentTime"></div>
                <div class="text-[11px] font-semibold text-slate-500 dark:text-slate-400" x-text="currentDate"></div>
              </div>
            </div>

            <!-- Quick Controls: Size + Fullscreen + Print -->
            <div class="flex items-center gap-1.5 justify-center flex-wrap">
              <div class="inline-flex rounded-xl bg-white dark:bg-slate-900 p-0.5 border border-slate-200 dark:border-slate-700 text-[11px] font-bold shadow-sm">
                <button type="button" @click="qrSize = 240" :class="qrSize === 240 ? 'bg-blue-600 text-white' : 'text-slate-600 dark:text-slate-300'" class="px-2.5 py-1 rounded-lg transition cursor-pointer">
                  <?= __('attendance.qr_size_standard') ?>
                </button>
                <button type="button" @click="qrSize = 300" :class="qrSize === 300 ? 'bg-blue-600 text-white' : 'text-slate-600 dark:text-slate-300'" class="px-2.5 py-1 rounded-lg transition cursor-pointer">
                  <?= __('attendance.qr_size_large') ?>
                </button>
              </div>

              <button type="button" @click="toggleFullscreen()" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-[11px] font-bold text-slate-700 dark:text-slate-200 shadow-sm hover:border-blue-500 transition cursor-pointer" title="<?= __('attendance.fullscreen_kiosk') ?>">
                <span x-text="isFullscreen ? '🗗' : '⛶'"></span>
              </button>

              <button type="button" @click="window.print()" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-[11px] font-bold text-slate-700 dark:text-slate-200 shadow-sm hover:border-blue-500 transition cursor-pointer" title="<?= __('attendance.print_poster') ?>">
                <span>🖨️</span>
              </button>
            </div>
          </div>

          <!-- Step-by-Step Instructions -->
          <div class="space-y-2">
            <h4 class="text-xs font-bold text-gray-700 dark:text-slate-300 uppercase tracking-wider flex items-center gap-1.5 justify-center md:justify-start">
              <span>💡</span>
              <span><?= __('attendance.kiosk_instructions_title') ?></span>
            </h4>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 text-left">
              <div class="p-2.5 rounded-xl bg-blue-50/70 dark:bg-blue-950/30 border border-blue-100 dark:border-blue-900/50 flex items-start gap-2">
                <span class="flex h-5 w-5 rounded-lg bg-blue-600 text-white font-extrabold text-[10px] items-center justify-center shrink-0">1</span>
                <p class="text-[11px] font-semibold text-slate-800 dark:text-slate-200 leading-snug"><?= __('attendance.scan_step_1') ?></p>
              </div>
              <div class="p-2.5 rounded-xl bg-indigo-50/70 dark:bg-indigo-950/30 border border-indigo-100 dark:border-indigo-900/50 flex items-start gap-2">
                <span class="flex h-5 w-5 rounded-lg bg-indigo-600 text-white font-extrabold text-[10px] items-center justify-center shrink-0">2</span>
                <p class="text-[11px] font-semibold text-slate-800 dark:text-slate-200 leading-snug"><?= __('attendance.scan_step_2') ?></p>
              </div>
              <div class="p-2.5 rounded-xl bg-emerald-50/70 dark:bg-emerald-950/30 border border-emerald-100 dark:border-emerald-900/50 flex items-start gap-2">
                <span class="flex h-5 w-5 rounded-lg bg-emerald-600 text-white font-extrabold text-[10px] items-center justify-center shrink-0">3</span>
                <p class="text-[11px] font-semibold text-slate-800 dark:text-slate-200 leading-snug"><?= __('attendance.scan_step_3') ?></p>
              </div>
            </div>
          </div>

          <!-- Fail-Safe Alternative CTA -->
          <button type="button" @click="kioskTab = 'manual'"
                  class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700 text-xs font-bold text-slate-700 dark:text-slate-200 hover:border-blue-500 hover:text-blue-600 dark:hover:text-blue-400 transition cursor-pointer">
            <span>🔢</span>
            <span><?= __('attendance.kiosk_alt_title') ?> &rarr;</span>
          </button>
        </div>

      </div>
    </div>

    <!-- Hidden A4 Printable Entrance Poster (Triggered on window.print()) -->
    <div id="print-poster-card" class="hidden print:flex flex-col items-center justify-center text-center p-8 bg-white text-slate-900">
      <div class="space-y-2 mb-6">
        <?php if ($kioskLogo): ?>
          <img src="<?= e($kioskLogo) ?>" alt="Logo" class="h-16 mx-auto object-contain">
        <?php endif; ?>
        <h1 class="text-3xl font-black tracking-tight text-slate-900"><?= e($kioskCompanyName) ?></h1>
        <p class="text-sm font-bold uppercase tracking-widest text-blue-600">PDKS &bull; Personel Giriş-Çıkış Noktası</p>
      </div>

      <div class="p-6 border-4 border-slate-900 rounded-3xl inline-block bg-white shadow-none my-4">
        <div id="poster-qrcode" class="flex items-center justify-center"></div>
      </div>

      <div class="mt-6 space-y-2 max-w-md">
        <div class="text-base font-bold text-slate-800">
          📱 Telefon kameranızla QR kodu okutarak anında giriş/çıkış yapabilirsiniz.
        </div>
        <div class="text-xs text-slate-500 font-mono">
          Tarih: <?= date('d.m.Y') ?> &bull; Sistem: <?= e(APP_NAME) ?>
        </div>
      </div>
    </div>

    <!-- SUB-TAB 2: ALTERNATIVE ENTRY (Touch Numpad & Name Search) -->
    <div x-show="kioskTab === 'manual'" class="py-2 space-y-4" style="display: none;">
      
      <!-- Informational banner -->
      <div class="p-3 rounded-2xl bg-blue-50/70 dark:bg-blue-950/40 border border-blue-200/60 dark:border-blue-900/40 flex items-center gap-3">
        <span class="text-xl shrink-0">💡</span>
        <div class="text-xs">
          <span class="font-bold text-blue-900 dark:text-blue-200"><?= __('attendance.kiosk_alt_title') ?>:</span>
          <span class="text-blue-700/80 dark:text-blue-300/80 ml-1"><?= __('attendance.kiosk_alt_desc') ?></span>
        </div>
      </div>

      <!-- Main Interactive Kiosk Terminal Grid -->
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        
        <!-- Left Column: Input + On-Screen Touch Numpad (6 Cols) -->
        <div class="lg:col-span-6 space-y-3">
          
          <!-- Code Display / Input Bar -->
          <div class="space-y-1.5">
            <label class="block text-xs font-bold text-gray-700 dark:text-slate-300">
              <?= __('attendance.enter_code_placeholder') ?>
            </label>
            <div class="relative flex items-center">
              <input type="text" 
                     x-model="pinCode" 
                     @keydown.enter.prevent="lookupEmployee()"
                     placeholder="EMP-0001 veya 1"
                     class="w-full text-center text-xl font-mono font-extrabold tracking-wider py-2.5 px-4 rounded-2xl border-2 border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-gray-900 dark:text-white shadow-inner focus:border-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-500/10 transition">
              <button type="button" x-show="pinCode" @click="clearKeypad()" class="absolute right-3.5 p-1 rounded-lg text-gray-400 hover:text-rose-500 transition cursor-pointer">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
              </button>
            </div>
          </div>

          <!-- Error Message Toast -->
          <div x-show="errorMessage" x-cloak class="p-3 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold flex items-center gap-2">
            <svg class="h-4 w-4 shrink-0 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span x-text="errorMessage"></span>
          </div>

          <!-- Touchscreen Numeric Keypad (ATM / POS Style) -->
          <div class="p-3.5 bg-slate-50 dark:bg-slate-800/40 rounded-3xl border border-slate-100 dark:border-slate-800">
            <div class="grid grid-cols-3 gap-2.5">
              <!-- Digits 1 to 9 -->
              <template x-for="n in [1, 2, 3, 4, 5, 6, 7, 8, 9]" :key="n">
                <button type="button" @click="pressKey(n)"
                        class="h-11 sm:h-12 rounded-xl bg-white dark:bg-slate-900 text-lg font-extrabold text-slate-800 dark:text-white border border-slate-200/80 dark:border-slate-700 shadow-sm hover:border-blue-500 active:scale-95 transition flex items-center justify-center cursor-pointer select-none">
                  <span x-text="n"></span>
                </button>
              </template>

              <!-- Clear Key -->
              <button type="button" @click="clearKeypad()"
                      class="h-11 sm:h-12 rounded-xl bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-400 border border-rose-200/80 dark:border-rose-900 text-xs font-bold shadow-sm active:scale-95 transition flex items-center justify-center cursor-pointer select-none">
                <?= __('attendance.keypad_clear') ?>
              </button>

              <!-- Zero Digit -->
              <button type="button" @click="pressKey(0)"
                      class="h-11 sm:h-12 rounded-xl bg-white dark:bg-slate-900 text-lg font-extrabold text-slate-800 dark:text-white border border-slate-200/80 dark:border-slate-700 shadow-sm hover:border-blue-500 active:scale-95 transition flex items-center justify-center cursor-pointer select-none">
                0
              </button>

              <!-- Backspace Key -->
              <button type="button" @click="deleteKey()"
                      class="h-11 sm:h-12 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-700 shadow-sm active:scale-95 transition flex items-center justify-center cursor-pointer select-none">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2M3 12l6.414 6.414a2 2 0 001.414.586H19a2 2 0 002-2V7a2 2 0 00-2-2h-8.172a2 2 0 00-1.414.586L3 12z"/></svg>
              </button>
            </div>

            <!-- Lookup Submit Button -->
            <button type="button" @click="lookupEmployee()"
                    :disabled="loading || !pinCode"
                    class="mt-3 w-full py-2.5 rounded-xl bg-blue-600 text-white text-xs sm:text-sm font-bold shadow-md shadow-blue-500/20 hover:bg-blue-700 active:scale-[0.98] transition disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2 cursor-pointer">
              <span x-show="!loading"><?= __('attendance.keypad_submit') ?> &rarr;</span>
              <span x-show="loading" class="inline-flex items-center gap-2">
                <svg class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                <span><?= __('attendance.looking_up') ?></span>
              </span>
            </button>
          </div>

        </div>

        <!-- Right Column: Instructions + List Selector OR Employee Card (6 Cols) -->
        <div class="lg:col-span-6 flex flex-col justify-start">
          
          <!-- STATE 1: Empty / Waiting State & List Selector (Placed directly under instructions) -->
          <div x-show="!employee && !punchResult" class="space-y-3">
            
            <!-- Instructions Card -->
            <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-800/40 border-2 border-dashed border-slate-200 dark:border-slate-800 text-center space-y-1.5">
              <div class="h-10 w-10 mx-auto rounded-2xl bg-blue-50 dark:bg-blue-950/50 text-blue-600 dark:text-blue-400 flex items-center justify-center text-xl shadow-sm">
                👋
              </div>
              <h3 class="text-xs sm:text-sm font-extrabold text-gray-900 dark:text-white"><?= __('attendance.kiosk_alt_title') ?></h3>
              <p class="text-xs text-gray-500 dark:text-slate-400 leading-relaxed max-w-sm mx-auto">
                <?php if ($showEmployeeList): ?>
                  <?= __('attendance.kiosk_keypad_instruction') ?>
                <?php else: ?>
                  <?= __('attendance.kiosk_keypad_only_instruction') ?>
                <?php endif; ?>
              </p>
            </div>

            <?php if ($showEmployeeList): ?>
              <!-- Quick Name Search / List Selector Alternative -->
              <div class="p-3.5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 space-y-2 shadow-sm">
                <span class="block text-xs font-bold text-gray-700 dark:text-slate-300"><?= __('attendance.or_select_employee') ?></span>
                <div class="relative">
                  <input type="text" 
                         x-model="empSearch" 
                         placeholder="<?= __('attendance.employee_search_placeholder') ?>"
                         class="w-full text-xs py-2 pl-8 pr-3 rounded-xl border border-gray-300 dark:border-slate-700 bg-gray-50/50 dark:bg-slate-950 text-gray-900 dark:text-white focus:border-blue-600 focus:outline-none transition">
                  <svg class="h-4 w-4 text-gray-400 absolute left-2.5 top-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                  </svg>
                </div>

                <div class="max-h-56 overflow-y-auto divide-y divide-gray-100 dark:divide-slate-800 rounded-xl border border-gray-100 dark:border-slate-800 mt-1.5">
                  <template x-for="e in filteredEmployees" :key="e.id">
                    <button type="button" @click="selectEmployeeFromList(e)"
                            class="w-full flex items-center justify-between p-2 text-left text-xs hover:bg-blue-50 dark:hover:bg-blue-950/40 transition cursor-pointer">
                      <div class="flex items-center gap-2.5 min-w-0">
                        <img :src="e.avatar" class="h-7 w-7 rounded-lg object-cover shrink-0">
                        <div class="min-w-0 truncate">
                          <p class="font-bold text-gray-900 dark:text-white truncate" x-text="e.name"></p>
                          <p class="text-[10px] text-gray-400 truncate" x-text="e.dept"></p>
                        </div>
                      </div>
                      <span class="px-2 py-0.5 rounded bg-gray-100 dark:bg-slate-800 text-[10px] font-mono text-gray-600 dark:text-slate-300 font-bold shrink-0 ml-2" x-text="e.code"></span>
                    </button>
                  </template>
                  <div x-show="filteredEmployees.length === 0" class="p-3 text-center text-xs text-gray-400">
                    <?= __('attendance.employee_not_found') ?>
                  </div>
                </div>
              </div>
            <?php else: ?>
              <!-- Notice when disabled by Super Admin -->
              <div class="p-4 rounded-2xl bg-amber-50/60 dark:bg-amber-950/30 border border-amber-200/60 dark:border-amber-900/40 text-xs text-amber-800 dark:text-amber-300 flex items-start gap-2.5">
                <span class="text-base shrink-0">🔒</span>
                <div>
                  <span class="font-bold block"><?= __('attendance.list_disabled_title') ?></span>
                  <span class="text-[11px] text-amber-700 dark:text-amber-400 block mt-0.5 leading-relaxed"><?= __('attendance.list_disabled_desc') ?></span>
                </div>
              </div>
            <?php endif; ?>

          </div>

          <!-- STATE 2: Employee Identified Card -->
          <div x-show="employee && !punchResult" x-cloak class="p-5 rounded-3xl bg-white dark:bg-slate-900 border-2 border-blue-500/30 shadow-xl space-y-4">
            <div class="flex items-center justify-between border-b border-gray-100 dark:border-slate-800 pb-3">
              <span class="text-xs font-semibold text-blue-600 dark:text-blue-400 uppercase tracking-wider"><?= __('attendance.identified_employee') ?></span>
              <button type="button" @click="clearKeypad()" class="text-xs text-gray-400 hover:text-rose-500 transition font-medium cursor-pointer">
                <?= __('attendance.reset_form') ?> &times;
              </button>
            </div>

            <!-- Avatar & Profile Details -->
            <div class="flex items-center gap-3.5">
              <img :src="employee?.avatar" alt="Avatar" class="h-14 w-14 rounded-2xl object-cover border-2 border-white dark:border-slate-700 shadow-md">
              <div class="space-y-0.5 min-w-0">
                <h3 class="text-base font-bold text-gray-900 dark:text-white truncate" x-text="employee?.name"></h3>
                <p class="text-xs text-gray-500 dark:text-slate-400 truncate" x-text="employee?.department + ' &bull; ' + employee?.position"></p>
                <span class="inline-block px-2 py-0.5 rounded-md bg-gray-100 dark:bg-slate-800 font-mono text-[10px] text-gray-600 dark:text-slate-300 font-bold" x-text="employee?.employee_code"></span>
              </div>
            </div>

            <!-- Today's Status Banner -->
            <div class="p-3.5 rounded-2xl border text-xs"
                 :class="{
                   'bg-amber-50 dark:bg-amber-950/40 border-amber-200 dark:border-amber-900 text-amber-800 dark:text-amber-200': employee?.punch_state === 'not_clocked_in',
                   'bg-emerald-50 dark:bg-emerald-950/40 border-emerald-200 dark:border-emerald-900 text-emerald-800 dark:text-emerald-200': employee?.punch_state === 'clocked_in',
                   'bg-blue-50 dark:bg-blue-950/40 border-blue-200 dark:border-blue-900 text-blue-800 dark:text-blue-200': employee?.punch_state === 'completed'
                 }">
              <div class="flex items-center justify-between font-bold">
                <span><?= __('attendance.current_status') ?></span>
                <template x-if="employee?.punch_state === 'not_clocked_in'">
                  <span><?= __('attendance.not_clocked_in') ?></span>
                </template>
                <template x-if="employee?.punch_state === 'clocked_in'">
                  <span><?= __('attendance.clocked_in') ?>: <span x-text="employee?.clock_in"></span></span>
                </template>
                <template x-if="employee?.punch_state === 'completed'">
                  <span><?= __('attendance.done_work', ['in' => "'+employee?.clock_in+'", 'out' => "'+employee?.clock_out+'", 'hours' => "'+employee?.hours_worked+'"]) ?></span>
                </template>
              </div>
            </div>

            <!-- Big Instant Touch Punch Buttons -->
            <div class="space-y-2.5 pt-1">
              <!-- Clock In Option -->
              <template x-if="employee?.punch_state === 'not_clocked_in'">
                <button type="button" @click="executePunch('clock_in')"
                        :disabled="loading"
                        class="w-full py-3.5 rounded-2xl bg-emerald-600 text-white font-extrabold text-sm sm:text-base shadow-lg shadow-emerald-500/25 hover:bg-emerald-700 active:scale-95 transition flex items-center justify-center gap-2.5 cursor-pointer">
                  <span class="text-xl">🟢</span>
                  <span><?= __('attendance.clock_in_btn') ?></span>
                </button>
              </template>

              <!-- Clock Out Option -->
              <template x-if="employee?.punch_state === 'clocked_in'">
                <button type="button" @click="executePunch('clock_out')"
                        :disabled="loading"
                        class="w-full py-3.5 rounded-2xl bg-rose-600 text-white font-extrabold text-sm sm:text-base shadow-lg shadow-rose-500/25 hover:bg-rose-700 active:scale-95 transition flex items-center justify-center gap-2.5 cursor-pointer">
                  <span class="text-xl">🔴</span>
                  <span><?= __('attendance.clock_out_btn') ?></span>
                </button>
              </template>

              <!-- Already completed today -->
              <template x-if="employee?.punch_state === 'completed'">
                <div class="p-3.5 rounded-2xl bg-gray-50 dark:bg-slate-800 text-center space-y-1.5">
                  <span class="text-xl">🎉</span>
                  <p class="text-xs text-gray-600 dark:text-slate-300 font-bold"><?= __('attendance.already_completed_today') ?></p>
                  <button type="button" @click="clearKeypad()" class="text-xs text-blue-600 dark:text-blue-400 font-bold hover:underline cursor-pointer">
                    <?= __('attendance.reset_form') ?>
                  </button>
                </div>
              </template>
            </div>
          </div>

          <!-- STATE 3: Success Celebration Banner -->
          <div x-show="punchResult" x-cloak class="p-6 rounded-3xl bg-emerald-50 dark:bg-emerald-950/60 border-2 border-emerald-400 text-center space-y-3 shadow-xl">
            <div class="h-16 w-16 mx-auto rounded-3xl bg-emerald-500 text-white flex items-center justify-center text-3xl shadow-lg shadow-emerald-500/30">
              ✓
            </div>
            
            <div class="space-y-1">
              <h3 class="text-lg font-black text-emerald-950 dark:text-emerald-100" 
                  x-text="punchResult?.action === 'clock_in' ? '<?= e(__('attendance.punch_success_in')) ?>' : '<?= e(__('attendance.punch_success_out')) ?>'"></h3>
              <p class="text-xs sm:text-sm font-bold text-emerald-800 dark:text-emerald-200" x-text="punchResult?.message"></p>
            </div>

            <!-- Auto-reset Countdown Badge -->
            <div class="pt-1">
              <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 dark:bg-emerald-900 text-emerald-800 dark:text-emerald-200 text-xs font-semibold">
                <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span><?= str_replace(':seconds', '<strong x-text="timerSeconds"></strong>', __('attendance.auto_reset_notice')) ?></span>
              </span>
            </div>

            <button type="button" @click="clearKeypad()" 
                    class="mt-1.5 inline-block px-4 py-1.5 rounded-xl bg-white dark:bg-slate-900 text-xs font-bold text-emerald-700 dark:text-emerald-300 border border-emerald-300 dark:border-emerald-700 shadow-sm hover:bg-emerald-50 transition cursor-pointer">
              <?= __('attendance.reset_form') ?>
            </button>
          </div>

        </div>

      </div>

    </div>

  </div>

  <!-- MODE 2: PERSONAL QUICK SCAN / PUNCH FORM -->
  <div x-show="mode === 'scan'" style="display: none;" class="bg-white dark:bg-slate-900 p-8 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm max-w-lg mx-auto text-center space-y-5">
    <div class="space-y-1">
      <h2 class="text-lg font-bold text-gray-900 dark:text-white"><?= __('attendance.quick_punch') ?></h2>
      <p class="text-xs text-gray-500 dark:text-slate-400"><?= __('attendance.quick_punch_help') ?></p>
    </div>

    <form method="POST" action="<?= url('attendance/qr/punch') ?>" class="space-y-4">
      <?= csrf_field() ?>
      <input type="hidden" name="qr_code" value="<?= e($todayToken) ?>">

      <div class="p-6 rounded-2xl bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 space-y-2">
        <span class="text-3xl block">📱</span>
        <span class="text-sm font-semibold text-gray-900 dark:text-white block"><?= __('attendance.qr_clock_in') ?></span>
      </div>

      <button type="submit" class="w-full rounded-xl bg-blue-600 py-3 text-sm font-bold text-white shadow-lg shadow-blue-500/25 hover:bg-blue-700 transition">
        <?= __('attendance.scan_now') ?>
      </button>
    </form>
  </div>

</div>
