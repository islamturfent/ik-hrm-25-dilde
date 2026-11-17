<?php
/**
 * Emergency & Crisis Response View
 * With dynamic Web Audio API Chimes and full bilingual support
 */
?>

<div class="space-y-6" x-data="emergencyAudioApp()">
  
  <!-- Active Siren Alert Banner (Visible when 15s siren is playing) -->
  <div x-show="isSirenPlaying" x-cloak x-transition
       class="relative overflow-hidden rounded-2xl bg-rose-600 text-white p-4 sm:p-5 shadow-2xl border-2 border-rose-400 animate-pulse">
    <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
      <div class="flex items-center gap-3">
        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/20 text-2xl animate-bounce">
          🚨
        </span>
        <div>
          <div class="flex items-center gap-2">
            <h3 class="text-base sm:text-lg font-extrabold uppercase tracking-wider"><?= __('emergency.siren_playing') ?></h3>
            <span class="px-2 py-0.5 rounded-full text-xs font-mono font-bold bg-white text-rose-700" x-text="sirenSecondsRemaining + ' s'"></span>
          </div>
          <p class="text-xs text-rose-100 mt-0.5"><?= __('emergency.siren_help') ?></p>
        </div>
      </div>

      <div class="flex items-center gap-2">
        <button type="button" @click="stopSiren()"
                class="inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-xs sm:text-sm font-extrabold text-rose-700 shadow-lg hover:bg-rose-50 transition active:scale-95">
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 10a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z" /></svg>
          <span><?= __('emergency.stop_siren') ?></span>
        </button>
      </div>
    </div>

    <!-- 15s Progress Bar -->
    <div class="w-full bg-rose-950/40 h-1.5 rounded-full mt-3 overflow-hidden">
      <div class="bg-white h-full transition-all duration-1000 ease-linear" :style="'width: ' + ((sirenSecondsRemaining / 15) * 100) + '%'"></div>
    </div>
  </div>

  <!-- Safe Confirmation Banner (Visible when safe chime is playing) -->
  <div x-show="isSafePlaying" x-cloak x-transition
       class="rounded-2xl bg-emerald-600 text-white p-4 shadow-xl border border-emerald-400 flex items-center justify-between">
    <div class="flex items-center gap-3">
      <span class="text-2xl">🕊️</span>
      <div>
        <h3 class="text-sm font-bold"><?= __('emergency.safe_chime_played') ?></h3>
        <p class="text-xs text-emerald-100"><?= __('emergency.safe_chime_help') ?></p>
      </div>
    </div>
    <span class="text-xs font-semibold bg-white/20 px-3 py-1 rounded-full">✅ <?= __('emergency.safe') ?></span>
  </div>

  <!-- Header -->
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white dark:bg-slate-900 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm">
    <div class="flex items-center gap-4">
      <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400">
        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
        </svg>
      </div>
      <div>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= __('emergency.title') ?></h1>
        <p class="text-xs sm:text-sm text-gray-500 dark:text-slate-400 mt-0.5">
          <?= __('emergency.subtitle') ?>
        </p>
      </div>
    </div>

    <!-- Sound Testing Pills -->
    <div class="flex items-center gap-2 flex-wrap">
      <span class="text-xs text-gray-400 font-semibold mr-1"><?= __('emergency.test_sounds') ?></span>
      <button type="button" @click="testSafeChime()"
              class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-emerald-200 dark:border-emerald-800 bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300 hover:bg-emerald-100 transition text-xs font-semibold">
        <span>🔔</span>
        <span><?= __('emergency.test_safe_chime') ?></span>
      </button>

      <button type="button" @click="testEmergencySiren()"
              class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-rose-200 dark:border-rose-800 bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-300 hover:bg-rose-100 transition text-xs font-semibold">
        <span>🚨</span>
        <span><?= __('emergency.test_emergency_siren') ?></span>
      </button>
    </div>
  </div>

  <!-- Employee Immediate Check-in Action Card -->
  <div class="bg-gradient-to-r from-slate-900 to-slate-800 text-white p-6 rounded-2xl shadow-lg border border-slate-700/80">
    <div class="max-w-3xl">
      <div class="flex items-center gap-2 mb-2">
        <span class="flex h-3 w-3 relative">
          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span>
          <span class="relative inline-flex rounded-full h-3 w-3 bg-rose-500"></span>
        </span>
        <h2 class="text-base font-bold text-white uppercase tracking-wider"><?= __('emergency.status_checkin') ?></h2>
      </div>
      <p class="text-xs text-slate-300">
        <?= __('emergency.status_help') ?>
      </p>

      <?php if (!empty($myStatus['status'])): ?>
        <div class="mt-4 p-3 rounded-xl bg-slate-800/80 border border-slate-700 flex items-center justify-between text-xs">
          <div class="flex items-center gap-2">
            <span><?= __('emergency.your_latest_status') ?>:</span>
            <?php if ($myStatus['status'] === 'safe'): ?>
              <span class="font-bold text-emerald-400 bg-emerald-950/60 px-2.5 py-0.5 rounded-full border border-emerald-800">✅ <?= __('emergency.safe') ?></span>
            <?php else: ?>
              <span class="font-bold text-rose-400 bg-rose-950/60 px-2.5 py-0.5 rounded-full border border-rose-800 animate-pulse">🆘 <?= __('emergency.need_help') ?></span>
            <?php endif; ?>
            <span class="text-slate-400">· <?= time_ago($myStatus['reported_at']) ?></span>
          </div>
        </div>
      <?php endif; ?>

      <form id="emergencyForm" method="POST" action="<?= url('emergency/checkin') ?>" class="mt-5 space-y-4" @submit="handleSubmit($event)">
        <?= csrf_field() ?>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div>
            <label class="block text-xs font-semibold text-slate-300 mb-1"><?= __('emergency.current_location') ?></label>
            <input type="text" name="location" x-model="location" value="<?= e($myStatus['location'] ?? '') ?>" placeholder="<?= __('emergency.location_placeholder') ?>"
                   class="w-full rounded-xl border border-slate-600 bg-slate-800 px-3.5 py-2 text-xs text-white placeholder-slate-400 focus:border-blue-500 focus:outline-none">
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-300 mb-1"><?= __('emergency.notes') ?></label>
            <input type="text" name="notes" x-model="notes" value="<?= e($myStatus['notes'] ?? '') ?>" placeholder="<?= __('emergency.notes_placeholder') ?>"
                   class="w-full rounded-xl border border-slate-600 bg-slate-800 px-3.5 py-2 text-xs text-white placeholder-slate-400 focus:border-blue-500 focus:outline-none">
          </div>
        </div>

        <div class="flex flex-wrap items-center gap-3 pt-2">
          <!-- Button 1: Güvendeyim (Plays Safe Chime) -->
          <button type="submit" name="status" value="safe" @click="selectedAction = 'safe'"
                  class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2.5 rounded-xl bg-emerald-600 px-6 py-3.5 text-sm font-extrabold text-white shadow-xl shadow-emerald-600/30 hover:bg-emerald-700 active:scale-95 transition">
            <span class="text-lg">✅</span>
            <span><?= __('emergency.safe') ?></span>
          </button>

          <!-- Button 2: Yardıma İhtiyacım Var (Plays 15-second Emergency Siren) -->
          <button type="submit" name="status" value="need_help" @click="selectedAction = 'need_help'"
                  class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2.5 rounded-xl bg-rose-600 px-6 py-3.5 text-sm font-extrabold text-white shadow-xl shadow-rose-600/30 hover:bg-rose-700 active:scale-95 transition">
            <span class="text-lg animate-bounce">🆘</span>
            <span><?= __('emergency.need_help') ?></span>
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- KPI Stats Grid -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-white dark:bg-slate-900 p-5 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm">
      <span class="text-xs font-semibold text-gray-500 uppercase"><?= __('emergency.total_staff') ?></span>
      <div class="mt-2 text-3xl font-extrabold text-gray-900 dark:text-white"><?= $stats['total'] ?></div>
      <p class="text-[11px] text-gray-400 mt-1"><?= __('employees.active_employees') ?></p>
    </div>

    <div class="bg-white dark:bg-slate-900 p-5 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm">
      <span class="text-xs font-semibold text-emerald-600 uppercase"><?= __('emergency.safe_count') ?></span>
      <div class="mt-2 text-3xl font-extrabold text-emerald-600">
        <?= $stats['safe'] ?> <span class="text-xs font-semibold text-emerald-500">(%<?= $stats['percent'] ?>)</span>
      </div>
      <p class="text-[11px] text-gray-400 mt-1"><?= __('emergency.safe') ?></p>
    </div>

    <div class="bg-white dark:bg-slate-900 p-5 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm relative overflow-hidden">
      <?php if (!empty($stats['need_help']) && $stats['need_help'] > 0): ?>
        <span class="absolute top-2 right-2 flex h-3 w-3">
          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span>
          <span class="relative inline-flex rounded-full h-3 w-3 bg-rose-500"></span>
        </span>
      <?php endif; ?>
      <span class="text-xs font-semibold text-rose-600 uppercase"><?= __('emergency.need_help_count') ?></span>
      <div class="mt-2 text-3xl font-extrabold text-rose-600"><?= $stats['need_help'] ?></div>
      <p class="text-[11px] text-rose-500 font-semibold mt-1"><?= __('emergency.need_help') ?></p>
    </div>

    <div class="bg-white dark:bg-slate-900 p-5 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm">
      <span class="text-xs font-semibold text-amber-600 uppercase"><?= __('emergency.unreported_count') ?></span>
      <div class="mt-2 text-3xl font-extrabold text-amber-600"><?= $stats['unreported'] ?></div>
      <p class="text-[11px] text-gray-400 mt-1"><?= __('emergency.unreported') ?></p>
    </div>
  </div>

  <!-- Realtime Emergency Roster Table -->
  <div class="overflow-hidden rounded-2xl bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 shadow-sm">
    <div class="p-6 border-b border-gray-100 dark:border-slate-800 flex items-center justify-between">
      <div>
        <h2 class="text-base font-bold text-gray-900 dark:text-white"><?= __('emergency.roster_title') ?></h2>
        <p class="text-xs text-gray-500 dark:text-slate-400 mt-0.5"><?= __('emergency.roster_subtitle') ?></p>
      </div>
      <?php if (!empty($stats['need_help']) && $stats['need_help'] > 0): ?>
        <button type="button" @click="testEmergencySiren()" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-rose-600 text-white text-xs font-bold shadow hover:bg-rose-700 animate-pulse">
          <span>🚨</span>
          <span><?= __('emergency.play_crisis_siren') ?></span>
        </button>
      <?php endif; ?>
    </div>

    <div class="overflow-x-auto">
      <table class="min-w-full divide-y divide-gray-200 dark:divide-slate-800 text-left text-sm">
        <thead class="bg-gray-50 dark:bg-slate-800/60 text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-slate-400">
          <tr>
            <th class="py-3.5 pl-6 pr-3"><?= __('general.name') ?></th>
            <th class="px-3 py-3.5"><?= __('general.department') ?></th>
            <th class="px-3 py-3.5"><?= __('general.status') ?></th>
            <th class="px-3 py-3.5"><?= __('general.address') ?> / <?= __('general.notes') ?></th>
            <th class="px-3 py-3.5"><?= __('emergency.blood_type') ?></th>
            <th class="px-3 py-3.5"><?= __('general.phone') ?></th>
            <th class="py-3.5 pl-3 pr-6"><?= __('emergency.emergency_contact') ?></th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-slate-800 text-gray-700 dark:text-slate-300 text-xs">
          <?php foreach ($statuses as $row): ?>
            <tr class="hover:bg-gray-50/80 dark:hover:bg-slate-800/40 transition <?= $row['status'] === 'need_help' ? 'bg-rose-50/40 dark:bg-rose-950/30 border-l-4 border-rose-500' : '' ?>">
              <td class="whitespace-nowrap py-3.5 pl-6 pr-3 font-semibold text-gray-900 dark:text-white">
                <?= e($row['first_name'] . ' ' . $row['last_name']) ?>
              </td>

              <td class="whitespace-nowrap px-3 py-3.5 text-gray-500 dark:text-slate-400">
                <?= e($row['department_name'] ?? '—') ?>
              </td>

              <td class="whitespace-nowrap px-3 py-3.5">
                <?php if ($row['status'] === 'safe'): ?>
                  <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300">
                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span> <?= __('emergency.safe') ?>
                  </span>
                <?php elseif ($row['status'] === 'need_help'): ?>
                  <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800 dark:bg-rose-950/60 dark:text-rose-300 animate-pulse">
                    <span class="h-2 w-2 rounded-full bg-rose-500"></span> <?= __('emergency.need_help') ?>!
                  </span>
                <?php else: ?>
                  <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600 dark:bg-slate-800 dark:text-slate-400">
                    <span class="h-2 w-2 rounded-full bg-gray-400"></span> <?= __('emergency.unreported') ?>
                  </span>
                <?php endif; ?>
              </td>

              <td class="px-3 py-3.5 max-w-[180px] truncate text-gray-600 dark:text-slate-300" title="<?= e(($row['location'] ? ($row['location'] . ' - ') : '') . ($row['notes'] ?? '')) ?>">
                <?php if (!empty($row['location']) || !empty($row['notes'])): ?>
                  <span class="font-semibold text-gray-900 dark:text-white"><?= e($row['location'] ?? '') ?></span>
                  <?php if (!empty($row['notes'])): ?>
                    <span class="text-gray-400 text-[11px] block truncate"><?= e($row['notes']) ?></span>
                  <?php endif; ?>
                <?php else: ?>
                  <span class="text-gray-400">—</span>
                <?php endif; ?>
              </td>

              <td class="whitespace-nowrap px-3 py-3.5 font-bold text-rose-600 dark:text-rose-400">
                <?= e($row['blood_type'] ?? '—') ?>
              </td>

              <td class="whitespace-nowrap px-3 py-3.5">
                <?php if (!empty($row['phone'])): ?>
                  <a href="tel:<?= e($row['phone']) ?>" class="font-semibold text-blue-600 hover:underline">
                    <?= e($row['phone']) ?>
                  </a>
                <?php else: ?>
                  <span class="text-gray-400">—</span>
                <?php endif; ?>
              </td>

              <td class="whitespace-nowrap py-3.5 pl-3 pr-6">
                <?php if (!empty($row['emergency_contact_name'])): ?>
                  <div>
                    <span class="font-semibold text-gray-900 dark:text-white block"><?= e($row['emergency_contact_name']) ?></span>
                    <div class="flex items-center gap-2 text-[11px] text-gray-500">
                      <span><?= e($row['emergency_contact_relation'] ?? __('emergency.relation')) ?>:</span>
                      <a href="tel:<?= e($row['emergency_contact_phone'] ?? '') ?>" class="text-blue-600 font-mono hover:underline">
                        <?= e($row['emergency_contact_phone'] ?? '—') ?>
                      </a>
                    </div>
                  </div>
                <?php else: ?>
                  <span class="text-gray-400"><?= __('emergency.undefined') ?></span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>

<!-- Alpine.js & Web Audio API Engine -->
<script>
function emergencyAudioApp() {
  return {
    isSirenPlaying: false,
    isSafePlaying: false,
    sirenSecondsRemaining: 15,
    sirenTimer: null,
    sirenInterval: null,
    activeAudioNodes: [],
    audioContext: null,
    selectedAction: null,
    location: '',
    notes: '',

    init() {
      const trigger = <?= json_encode($triggerSound ?? null) ?>;
      if (trigger === 'need_help') {
        this.playEmergencySiren(15);
      } else if (trigger === 'safe') {
        this.playSafeChime();
      }
    },

    getAudioCtx() {
      if (!this.audioContext) {
        const AudioCtx = window.AudioContext || window.webkitAudioContext;
        this.audioContext = new AudioCtx();
      }
      if (this.audioContext.state === 'suspended') {
        this.audioContext.resume();
      }
      return this.audioContext;
    },

    playSafeChime() {
      this.stopSiren();
      this.isSafePlaying = true;
      setTimeout(() => { this.isSafePlaying = false; }, 4000);

      const ctx = this.getAudioCtx();
      const now = ctx.currentTime;

      const notes = [
        { freq: 523.25, time: 0.00, dur: 2.5, gain: 0.28 },
        { freq: 659.25, time: 0.16, dur: 2.3, gain: 0.26 },
        { freq: 783.99, time: 0.32, dur: 2.2, gain: 0.25 },
        { freq: 1046.50, time: 0.48, dur: 2.4, gain: 0.24 }
      ];

      notes.forEach(n => {
        const osc = ctx.createOscillator();
        const gain = ctx.createGain();

        osc.type = 'sine';
        osc.frequency.setValueAtTime(n.freq, now + n.time);

        const overtone = ctx.createOscillator();
        const overGain = ctx.createGain();
        overtone.type = 'triangle';
        overtone.frequency.setValueAtTime(n.freq * 2, now + n.time);

        gain.gain.setValueAtTime(0.0001, now + n.time);
        gain.gain.linearRampToValueAtTime(n.gain, now + n.time + 0.03);
        gain.gain.exponentialRampToValueAtTime(0.0001, now + n.time + n.dur);

        overGain.gain.setValueAtTime(0.0001, now + n.time);
        overGain.gain.linearRampToValueAtTime(n.gain * 0.25, now + n.time + 0.02);
        overGain.gain.exponentialRampToValueAtTime(0.0001, now + n.time + n.dur * 0.7);

        osc.connect(gain);
        gain.connect(ctx.destination);
        overtone.connect(overGain);
        overGain.connect(ctx.destination);

        osc.start(now + n.time);
        osc.stop(now + n.time + n.dur);
        overtone.start(now + n.time);
        overtone.stop(now + n.time + n.dur);
      });
    },

    playEmergencySiren(duration = 15) {
      this.stopSiren();
      this.isSirenPlaying = true;
      this.sirenSecondsRemaining = duration;

      const ctx = this.getAudioCtx();
      const startTime = ctx.currentTime;
      const stopTime = startTime + duration;

      const masterGain = ctx.createGain();
      masterGain.gain.setValueAtTime(0.35, startTime);
      masterGain.connect(ctx.destination);

      const oscPrimary = ctx.createOscillator();
      oscPrimary.type = 'sawtooth';

      const oscSub = ctx.createOscillator();
      oscSub.type = 'triangle';

      const filter = ctx.createBiquadFilter();
      filter.type = 'lowpass';
      filter.frequency.setValueAtTime(1400, startTime);

      const cycleDuration = 1.25;
      const cycles = Math.ceil(duration / cycleDuration);

      for (let i = 0; i < cycles; i++) {
        const cycleStart = startTime + (i * cycleDuration);
        const cycleMid   = cycleStart + (cycleDuration / 2);
        const cycleEnd   = cycleStart + cycleDuration;

        if (cycleStart < stopTime) {
          oscPrimary.frequency.setValueAtTime(680, cycleStart);
          oscPrimary.frequency.linearRampToValueAtTime(960, Math.min(cycleMid, stopTime));
          oscPrimary.frequency.linearRampToValueAtTime(680, Math.min(cycleEnd, stopTime));

          oscSub.frequency.setValueAtTime(340, cycleStart);
          oscSub.frequency.linearRampToValueAtTime(480, Math.min(cycleMid, stopTime));
          oscSub.frequency.linearRampToValueAtTime(340, Math.min(cycleEnd, stopTime));
        }
      }

      oscPrimary.connect(filter);
      oscSub.connect(filter);
      filter.connect(masterGain);

      oscPrimary.start(startTime);
      oscSub.start(startTime);
      oscPrimary.stop(stopTime);
      oscSub.stop(stopTime);

      this.activeAudioNodes = [oscPrimary, oscSub, masterGain];

      clearInterval(this.sirenInterval);
      this.sirenInterval = setInterval(() => {
        if (this.sirenSecondsRemaining > 1) {
          this.sirenSecondsRemaining--;
        } else {
          this.stopSiren();
        }
      }, 1000);

      clearTimeout(this.sirenTimer);
      this.sirenTimer = setTimeout(() => {
        this.stopSiren();
      }, duration * 1000);
    },

    stopSiren() {
      if (this.activeAudioNodes && this.activeAudioNodes.length) {
        try {
          this.activeAudioNodes.forEach(node => {
            if (node.stop) node.stop();
            if (node.disconnect) node.disconnect();
          });
        } catch (e) {}
        this.activeAudioNodes = [];
      }
      this.isSirenPlaying = false;
      clearInterval(this.sirenInterval);
      clearTimeout(this.sirenTimer);
      this.sirenSecondsRemaining = 15;
    },

    testSafeChime() {
      this.playSafeChime();
    },

    testEmergencySiren() {
      this.playEmergencySiren(15);
    },

    handleSubmit(e) {
      e.preventDefault();
      const status = this.selectedAction || 'safe';

      if (status === 'need_help') {
        this.playEmergencySiren(15);
      } else {
        this.playSafeChime();
      }

      const form = e.target;
      const formData = new FormData(form);
      formData.set('status', status);

      fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'Accept': 'application/json'
        }
      })
      .then(res => res.json())
      .then(data => {
        if (!data.success) {
          form.submit();
        }
      })
      .catch(err => {
        form.submit();
      });
    }
  };
}
</script>
