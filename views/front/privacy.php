<?php
/**
 * Privacy & Cookie Policy Page
 * GDPR & KVKK Compliant
 */
?>

<div class="py-12 sm:py-16 lg:py-20 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
  
  <!-- Back to Home Button -->
  <div class="mb-8">
    <a href="<?= url('') ?>" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-500 hover:text-blue-600 dark:text-slate-400 dark:hover:text-blue-400 transition">
      <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
      </svg>
      <span><?= __('general.back') ?></span>
    </a>
  </div>

  <!-- Header -->
  <div class="border-b border-slate-200 dark:border-slate-800 pb-8 text-center sm:text-left">
    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 dark:bg-blue-950/50 text-blue-600 dark:text-blue-400 text-xs font-semibold mb-3 border border-blue-200/60 dark:border-blue-800/50">
      <span>🛡️</span>
      <span>KVKK & GDPR Compliant</span>
    </div>
    <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight">
      <?= __('general.privacy_policy') ?>
    </h1>
    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
      <?= e($appName) ?> &bull; <?= __('general.overview') ?> &bull; <?= date('Y') ?>
    </p>
  </div>

  <!-- Content Sections -->
  <div class="mt-8 space-y-8 text-sm text-slate-600 dark:text-slate-300 leading-relaxed">

    <!-- 1. General Principles -->
    <div class="rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-xs">
      <h2 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2 mb-3">
        <span>📜</span>
        <span>1. Genel Bilgilendirme ve Veri Sorumlusu</span>
      </h2>
      <p class="mb-3">
        Bu Gizlilik ve Çerez Politikası, <strong><?= e($appName) ?></strong> ("Şirket", "Biz") tarafından yönetilen insan kaynakları, PDKS ve personel yönetim platformunu ziyaret eden veya kullanan tüm çalışanlar, yöneticiler ve ziyaretçilerin kişisel verilerinin 6698 sayılı Kişisel Verilerin Korunması Kanunu (KVKK) ve Avrupa Birliği Genel Veri Koruma Tüzüğü (GDPR) çerçevesinde korunması amacıyla hazırlanmıştır.
      </p>
      <p>
        Sistemimizde işlenen veriler hukuka ve dürüstlük kurallarına uygun, doğru ve gerektiğinde güncel, belirli, açık ve meşru amaçlar doğrultusunda işlenmektedir.
      </p>
    </div>

    <!-- 2. Cookies & Tracking Technologies -->
    <div class="rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-xs">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-4">
        <h2 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
          <span>🍪</span>
          <span>2. Çerezler ve Kullanım Amaçları</span>
        </h2>
        <button type="button" 
                onclick="window.dispatchEvent(new CustomEvent('open-cookie-preferences'))" 
                class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-blue-700 transition">
          <span>🍪</span>
          <span><?= __('general.cookie_preferences') ?></span>
        </button>
      </div>
      
      <p class="mb-4">
        Platformumuzda kullanıcı deneyimini iyileştirmek, güvenliği sağlamak ve sistem performansını takip etmek amacıyla çerezler (cookies) kullanılmaktadır:
      </p>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <!-- Necessary -->
        <div class="rounded-xl border border-slate-100 dark:border-slate-800/80 bg-slate-50/50 dark:bg-slate-800/40 p-4">
          <div class="flex items-center justify-between mb-1.5">
            <span class="text-xs font-bold text-slate-900 dark:text-white flex items-center gap-1.5">
              <span>🔒</span>
              <span><?= __('general.cookie_necessary') ?></span>
            </span>
            <span class="text-[10px] font-semibold text-emerald-600 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950/40 px-2 py-0.5 rounded-full">
              <?= __('general.cookie_always_active') ?>
            </span>
          </div>
          <p class="text-xs text-slate-500 dark:text-slate-400"><?= __('general.cookie_necessary_desc') ?></p>
        </div>

        <!-- Analytics -->
        <div class="rounded-xl border border-slate-100 dark:border-slate-800/80 bg-slate-50/50 dark:bg-slate-800/40 p-4">
          <div class="flex items-center justify-between mb-1.5">
            <span class="text-xs font-bold text-slate-900 dark:text-white flex items-center gap-1.5">
              <span>📊</span>
              <span><?= __('general.cookie_analytics') ?></span>
            </span>
            <span class="text-[10px] font-semibold text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-950/40 px-2 py-0.5 rounded-full">
              İsteğe Bağlı
            </span>
          </div>
          <p class="text-xs text-slate-500 dark:text-slate-400"><?= __('general.cookie_analytics_desc') ?></p>
        </div>

        <!-- Functional -->
        <div class="rounded-xl border border-slate-100 dark:border-slate-800/80 bg-slate-50/50 dark:bg-slate-800/40 p-4">
          <div class="flex items-center justify-between mb-1.5">
            <span class="text-xs font-bold text-slate-900 dark:text-white flex items-center gap-1.5">
              <span>⚙️</span>
              <span><?= __('general.cookie_functional') ?></span>
            </span>
            <span class="text-[10px] font-semibold text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-950/40 px-2 py-0.5 rounded-full">
              İsteğe Bağlı
            </span>
          </div>
          <p class="text-xs text-slate-500 dark:text-slate-400"><?= __('general.cookie_functional_desc') ?></p>
        </div>

        <!-- Marketing -->
        <div class="rounded-xl border border-slate-100 dark:border-slate-800/80 bg-slate-50/50 dark:bg-slate-800/40 p-4">
          <div class="flex items-center justify-between mb-1.5">
            <span class="text-xs font-bold text-slate-900 dark:text-white flex items-center gap-1.5">
              <span>📣</span>
              <span><?= __('general.cookie_marketing') ?></span>
            </span>
            <span class="text-[10px] font-semibold text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-950/40 px-2 py-0.5 rounded-full">
              İsteğe Bağlı
            </span>
          </div>
          <p class="text-xs text-slate-500 dark:text-slate-400"><?= __('general.cookie_marketing_desc') ?></p>
        </div>
      </div>
    </div>

    <!-- 3. Rights of Data Subjects -->
    <div class="rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-xs">
      <h2 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2 mb-3">
        <span>⚖️</span>
        <span>3. İlgili Kişi Hakları (KVKK Madde 11 & GDPR Articles 15-22)</span>
      </h2>
      <p class="mb-3">
        Kişisel verisi işlenen gerçek kişiler olarak aşağıdaki haklara sahipsiniz:
      </p>
      <ul class="list-disc list-inside space-y-1.5 text-xs text-slate-600 dark:text-slate-300">
        <li>Kişisel verilerinizin işlenip işlenmediğini öğrenme,</li>
        <li>Kişisel verileriniz işlenmişse buna ilişkin bilgi talep etme,</li>
        <li>İşlenme amacını ve amacına uygun kullanılıp kullanılmadığını öğrenme,</li>
        <li>Eksik veya yanlış işlenmiş olması hâlinde bunların düzeltilmesini isteme,</li>
        <li>KVKK 7. maddesi ve GDPR 17. maddesi (Unutulma Hakkı) kapsamında verilerin silinmesini veya yok edilmesini isteme,</li>
        <li>Çerez tercihlerinizi dilediğiniz zaman ekranın sol altındaki 🍪 simgesine tıklayarak değiştirme veya geri alma.</li>
      </ul>
    </div>

    <!-- 4. Contact -->
    <div class="rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <h2 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
          <span>📬</span>
          <span>4. İletişim ve Veri Koruma Talepleri</span>
        </h2>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
          Gizlilik haklarınız veya çerez tercihlerinizle ilgili sorularınız için bizimle iletişime geçebilirsiniz.
        </p>
      </div>
      <a href="mailto:<?= e($company['email'] ?? 'info@example.com') ?>" class="inline-flex items-center gap-2 rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-4 py-2 text-xs font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 transition shrink-0">
        <svg class="h-4 w-4 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
        </svg>
        <span><?= e($company['email'] ?? 'info@example.com') ?></span>
      </a>
    </div>

  </div>
</div>
