<?php
/**
 * Cookie Consent Banner & Privacy Preferences Modal
 * GDPR / KVKK / ePrivacy Compliant
 * Developed for HR Management System
 */

if (setting('enable_cookie_consent', '1') !== '1') {
    return;
}

$consentType    = setting('cookie_consent_type', 'explicit');
$privacyUrl     = setting('privacy_policy_url');
if (empty($privacyUrl)) {
    $privacyUrl = url('privacy');
}
$customText     = setting('cookie_banner_text', '');
$bannerMessage  = !empty($customText) ? $customText : __('general.cookie_banner_message');
$defaultAnalytics  = setting('cookie_allow_analytics', '1') === '1';
$defaultFunctional = setting('cookie_allow_functional', '1') === '1';
$defaultMarketing  = !empty(setting('cookie_allow_marketing', '0'));
?>

<div x-data="cookieConsentManager()" 
     x-cloak 
     @open-cookie-preferences.window="openModal()"
     class="select-none print:hidden">

    <!-- ═════════════════════════════════════════════════════════════════════ -->
    <!-- FLOATING RE-OPEN BADGE (BOTTOM-LEFT)                                 -->
    <!-- ═════════════════════════════════════════════════════════════════════ -->
    <button type="button" 
            x-show="hasConsented && !bannerOpen && !modalOpen"
            x-cloak
            style="display: none;"
            @click="openModal()" 
            class="fixed bottom-4 left-4 z-40 flex h-9 w-9 items-center justify-center rounded-full border border-slate-200/90 dark:border-slate-700 bg-white/90 dark:bg-slate-800/90 text-base shadow-lg backdrop-blur hover:scale-110 hover:border-blue-500 hover:shadow-xl transition-all duration-200 cursor-pointer"
            title="<?= __('general.cookie_settings_button') ?>">
        🍪
    </button>

    <!-- ═════════════════════════════════════════════════════════════════════ -->
    <!-- COOKIE CONSENT BOTTOM BANNER                                         -->
    <!-- ═════════════════════════════════════════════════════════════════════ -->
    <div x-show="bannerOpen"
         x-cloak
         style="display: none;"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 transform translate-y-8 scale-95"
         x-transition:enter-end="opacity-100 transform translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 transform translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 transform translate-y-8 scale-95"
         class="fixed bottom-4 left-4 right-4 sm:left-auto sm:right-6 sm:max-w-xl z-50 rounded-2xl border border-slate-200/90 dark:border-slate-800 bg-white/95 dark:bg-slate-900/95 p-5 shadow-2xl backdrop-blur-md">
        
        <div class="flex items-start gap-3">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-50 dark:bg-amber-950/50 text-xl border border-amber-200 dark:border-amber-800/50">
                🍪
            </span>
            <div class="flex-1 min-w-0">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white">
                    <?= __('general.cookie_banner_title') ?>
                </h3>
                <p class="mt-1 text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                    <?= e($bannerMessage) ?>
                    <?php if (!empty($privacyUrl)): ?>
                        <a href="<?= e($privacyUrl) ?>" class="inline-flex items-center text-blue-600 dark:text-blue-400 hover:underline font-semibold ml-1">
                            <?= __('general.privacy_policy') ?> &rarr;
                        </a>
                    <?php endif; ?>
                </p>
            </div>
        </div>

        <!-- Banner Action Buttons -->
        <div class="mt-4 flex flex-wrap items-center justify-end gap-2.5 pt-2 border-t border-slate-100 dark:border-slate-800">
            <?php if ($consentType === 'explicit'): ?>
                <button type="button" 
                        @click="openModal()" 
                        class="px-3 py-1.5 text-xs font-semibold text-slate-600 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 hover:underline transition">
                    <?= __('general.cookie_customize') ?>
                </button>
                <button type="button" 
                        @click="rejectNonEssential()" 
                        class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-1.5 text-xs font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 transition">
                    <?= __('general.cookie_reject_non_essential') ?>
                </button>
            <?php endif; ?>

            <button type="button" 
                    @click="acceptAll()" 
                    class="rounded-xl bg-blue-600 hover:bg-blue-700 px-4 py-1.5 text-xs font-semibold text-white shadow-md shadow-blue-500/20 transition">
                <?= __('general.cookie_accept_all') ?>
            </button>
        </div>
    </div>

    <!-- ═════════════════════════════════════════════════════════════════════ -->
    <!-- COOKIE PREFERENCES MODAL                                             -->
    <!-- ═════════════════════════════════════════════════════════════════════ -->
    <div x-show="modalOpen" 
         x-cloak
         style="display: none;"
         class="fixed inset-0 z-50 overflow-y-auto" 
         aria-labelledby="modal-cookie-title" role="dialog" aria-modal="true">
        
        <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-0">
            <!-- Backdrop -->
            <div x-show="modalOpen" 
                 x-cloak
                 style="display: none;"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @click="modalOpen = false" 
                 class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm transition-opacity"></div>

            <!-- Modal Content Card -->
            <div x-show="modalOpen" 
                 x-cloak
                 style="display: none;"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="relative transform overflow-hidden rounded-2xl bg-white dark:bg-slate-900 p-6 text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-slate-200 dark:border-slate-800">

                <!-- Header -->
                <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 pb-4">
                    <div class="flex items-center gap-2.5">
                        <span class="text-xl">🍪</span>
                        <h3 class="text-base font-bold text-slate-900 dark:text-white" id="modal-cookie-title">
                            <?= __('general.cookie_preferences') ?>
                        </h3>
                    </div>
                    <button type="button" @click="modalOpen = false" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- Intro Notice -->
                <p class="mt-3 text-xs text-slate-500 dark:text-slate-400 leading-relaxed">
                    <?= __('general.cookie_banner_message') ?>
                </p>

                <!-- Categories List -->
                <div class="mt-4 space-y-3.5 divide-y divide-slate-100 dark:divide-slate-800/80">
                    
                    <!-- 1. Strictly Necessary -->
                    <div class="pt-3 flex items-start justify-between gap-4">
                        <div class="pr-2">
                            <span class="text-xs font-bold text-slate-900 dark:text-white flex items-center gap-1.5">
                                <span>🔒</span>
                                <span><?= __('general.cookie_necessary') ?></span>
                            </span>
                            <span class="text-[11px] text-slate-500 dark:text-slate-400 block mt-1 leading-normal">
                                <?= __('general.cookie_necessary_desc') ?>
                            </span>
                        </div>
                        <span class="text-[11px] font-semibold text-emerald-600 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 px-2.5 py-0.5 rounded-full shrink-0">
                            <?= __('general.cookie_always_active') ?>
                        </span>
                    </div>

                    <!-- 2. Analytics & Performance -->
                    <div class="pt-3 flex items-start justify-between gap-4">
                        <div class="pr-2">
                            <span class="text-xs font-bold text-slate-900 dark:text-white flex items-center gap-1.5">
                                <span>📊</span>
                                <span><?= __('general.cookie_analytics') ?></span>
                            </span>
                            <span class="text-[11px] text-slate-500 dark:text-slate-400 block mt-1 leading-normal">
                                <?= __('general.cookie_analytics_desc') ?>
                            </span>
                        </div>
                        <label class="relative inline-flex items-center shrink-0 cursor-pointer pt-1">
                            <input type="checkbox" x-model="prefs.analytics" class="sr-only peer">
                            <div class="w-10 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[6px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                        </label>
                    </div>

                    <!-- 3. Functional & Preferences -->
                    <div class="pt-3 flex items-start justify-between gap-4">
                        <div class="pr-2">
                            <span class="text-xs font-bold text-slate-900 dark:text-white flex items-center gap-1.5">
                                <span>⚙️</span>
                                <span><?= __('general.cookie_functional') ?></span>
                            </span>
                            <span class="text-[11px] text-slate-500 dark:text-slate-400 block mt-1 leading-normal">
                                <?= __('general.cookie_functional_desc') ?>
                            </span>
                        </div>
                        <label class="relative inline-flex items-center shrink-0 cursor-pointer pt-1">
                            <input type="checkbox" x-model="prefs.functional" class="sr-only peer">
                            <div class="w-10 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[6px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                        </label>
                    </div>

                    <!-- 4. Marketing & External -->
                    <div class="pt-3 flex items-start justify-between gap-4">
                        <div class="pr-2">
                            <span class="text-xs font-bold text-slate-900 dark:text-white flex items-center gap-1.5">
                                <span>📣</span>
                                <span><?= __('general.cookie_marketing') ?></span>
                            </span>
                            <span class="text-[11px] text-slate-500 dark:text-slate-400 block mt-1 leading-normal">
                                <?= __('general.cookie_marketing_desc') ?>
                            </span>
                        </div>
                        <label class="relative inline-flex items-center shrink-0 cursor-pointer pt-1">
                            <input type="checkbox" x-model="prefs.marketing" class="sr-only peer">
                            <div class="w-10 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[6px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                        </label>
                    </div>

                </div>

                <!-- Footer Buttons -->
                <div class="mt-6 flex flex-wrap items-center justify-between gap-2.5 pt-4 border-t border-slate-100 dark:border-slate-800">
                    <button type="button" 
                            @click="rejectNonEssential()" 
                            class="rounded-xl border border-slate-300 dark:border-slate-700 px-4 py-2 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                        <?= __('general.cookie_reject_non_essential') ?>
                    </button>

                    <div class="flex items-center gap-2">
                        <button type="button" 
                                @click="savePreferences()" 
                                class="rounded-xl border border-blue-600 text-blue-600 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-950/40 px-4 py-2 text-xs font-semibold transition">
                            <?= __('general.cookie_save_preferences') ?>
                        </button>
                        <button type="button" 
                                @click="acceptAll()" 
                                class="rounded-xl bg-blue-600 hover:bg-blue-700 px-4 py-2 text-xs font-semibold text-white shadow-md shadow-blue-500/25 transition">
                            <?= __('general.cookie_accept_all') ?>
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>

<script>
function cookieConsentManager() {
    return {
        bannerOpen: false,
        modalOpen: false,
        hasConsented: false,
        prefs: {
            necessary: true,
            analytics: <?= $defaultAnalytics ? 'true' : 'false' ?>,
            functional: <?= $defaultFunctional ? 'true' : 'false' ?>,
            marketing: <?= $defaultMarketing ? 'true' : 'false' ?>
        },

        init() {
            const saved = this.getCookie('ik_cookie_consent') || localStorage.getItem('ik_cookie_consent');
            if (saved) {
                try {
                    const parsed = JSON.parse(saved);
                    this.prefs = Object.assign(this.prefs, parsed);
                    this.hasConsented = true;
                    this.bannerOpen = false;
                } catch (e) {
                    this.bannerOpen = true;
                }
            } else {
                // First visit -> show banner after a gentle delay
                setTimeout(() => {
                    this.bannerOpen = true;
                }, 600);
            }
        },

        openModal() {
            this.modalOpen = true;
            this.bannerOpen = false;
        },

        acceptAll() {
            this.prefs = {
                necessary: true,
                analytics: true,
                functional: true,
                marketing: true
            };
            this.saveAndClose();
        },

        rejectNonEssential() {
            this.prefs = {
                necessary: true,
                analytics: false,
                functional: false,
                marketing: false
            };
            this.saveAndClose();
        },

        savePreferences() {
            this.saveAndClose();
        },

        saveAndClose() {
            this.prefs.necessary = true;
            this.prefs.timestamp = new Date().toISOString();
            const jsonStr = JSON.stringify(this.prefs);

            // Save in localStorage & Cookie (365 days)
            try {
                localStorage.setItem('ik_cookie_consent', jsonStr);
            } catch (e) {}

            this.setCookie('ik_cookie_consent', jsonStr, 365);
            this.hasConsented = true;
            this.bannerOpen = false;
            this.modalOpen = false;

            // Notify application
            window.dispatchEvent(new CustomEvent('cookie-consent-updated', { detail: this.prefs }));
        },

        setCookie(name, value, days) {
            let expires = '';
            if (days) {
                const date = new Date();
                date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
                expires = '; expires=' + date.toUTCString();
            }
            document.cookie = name + '=' + encodeURIComponent(value) + expires + '; path=/; SameSite=Lax';
        },

        getCookie(name) {
            const nameEQ = name + '=';
            const ca = document.cookie.split(';');
            for (let i = 0; i < ca.length; i++) {
                let c = ca[i];
                while (c.charAt(0) === ' ') c = c.substring(1, c.length);
                if (c.indexOf(nameEQ) === 0) {
                    return decodeURIComponent(c.substring(nameEQ.length, c.length));
                }
            }
            return null;
        }
    };
}
</script>
