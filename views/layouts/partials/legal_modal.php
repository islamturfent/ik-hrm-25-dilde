<?php
/**
 * Interactive Legal Modal — Privacy & KVKK Policy and Terms of Use
 * Accessible globally via footer links and CustomEvent:
 *   $dispatch('open-legal-modal', { tab: 'privacy' })
 *   $dispatch('open-legal-modal', { tab: 'terms' })
 * GDPR, KVKK, and Enterprise Compliance Ready
 */

$legalAppName = defined('APP_NAME') ? APP_NAME : 'HR Platform';
$legalCompany = setting('company_name', $legalAppName);
$legalEmail   = setting('contact_email', setting('company_email', 'info@example.com'));
?>

<div x-data="legalModalManager()" 
     x-cloak 
     @open-legal-modal.window="openModal($event.detail)"
     @keydown.escape.window="closeModal()"
     class="select-none print:hidden">

  <!-- Modal Backdrop & Dialog -->
  <div x-show="open" 
       x-cloak
       style="display: none;"
       class="fixed inset-0 z-[60] overflow-y-auto" 
       aria-labelledby="modal-legal-title" 
       role="dialog" 
       aria-modal="true">
    
    <div class="flex min-h-screen items-center justify-center p-3 sm:p-6 text-center">
      
      <!-- Backdrop -->
      <div x-show="open" 
           x-cloak
           style="display: none;"
           x-transition:enter="ease-out duration-300"
           x-transition:enter-start="opacity-0"
           x-transition:enter-end="opacity-100"
           x-transition:leave="ease-in duration-200"
           x-transition:leave-start="opacity-100"
           x-transition:leave-end="opacity-0"
           @click="closeModal()" 
           class="fixed inset-0 bg-slate-950/75 backdrop-blur-md transition-opacity"></div>

      <!-- Modal Card -->
      <div x-show="open" 
           x-cloak
           style="display: none;"
           x-transition:enter="ease-out duration-300"
           x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
           x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
           x-transition:leave="ease-in duration-200"
           x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
           x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
           class="relative transform overflow-hidden rounded-3xl bg-white dark:bg-slate-900 text-left shadow-2xl transition-all sm:my-8 w-full max-w-4xl border border-slate-200 dark:border-slate-800 flex flex-col max-h-[90vh]">
        
        <!-- ═══════════════════════════════════════════════════════════════ -->
        <!-- MODAL HEADER                                                  -->
        <!-- ═══════════════════════════════════════════════════════════════ -->
        <div class="p-5 sm:p-6 border-b border-slate-100 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-900/90 shrink-0">
          <div class="flex items-center justify-between gap-4">
            
            <!-- Left: Icon + Title + Tab Switcher -->
            <div class="flex flex-col sm:flex-row sm:items-center gap-3">
              <div class="flex items-center gap-2.5">
                <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 border border-blue-200/60 dark:border-blue-800/60 text-xl shrink-0">
                  <template x-if="activeTab === 'privacy'"><span>🛡️</span></template>
                  <template x-if="activeTab === 'terms'"><span>📜</span></template>
                </span>
                <div>
                  <h3 id="modal-legal-title" class="text-base sm:text-lg font-bold text-slate-900 dark:text-white leading-tight">
                    <span x-show="activeTab === 'privacy'"><?= __('front.footer_privacy') ?></span>
                    <span x-show="activeTab === 'terms'"><?= __('front.footer_terms') ?></span>
                  </h3>
                  <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                    <?= e($legalCompany) ?> &bull; <?= __('general.overview') ?> &bull; <?= date('Y') ?>
                  </p>
                </div>
              </div>

              <!-- Tab Switcher Pills -->
              <div class="inline-flex p-1 rounded-xl bg-slate-200/70 dark:bg-slate-800 border border-slate-300/40 dark:border-slate-700/50 text-xs font-semibold sm:ml-4">
                <button type="button" 
                        @click="switchTab('privacy')" 
                        :class="activeTab === 'privacy' ? 'bg-white dark:bg-slate-700 text-blue-600 dark:text-blue-400 shadow-xs' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'"
                        class="px-3 py-1.5 rounded-lg transition cursor-pointer flex items-center gap-1.5">
                  <span>🛡️</span>
                  <span><?= __('front.footer_privacy') ?></span>
                </button>
                <button type="button" 
                        @click="switchTab('terms')" 
                        :class="activeTab === 'terms' ? 'bg-white dark:bg-slate-700 text-blue-600 dark:text-blue-400 shadow-xs' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'"
                        class="px-3 py-1.5 rounded-lg transition cursor-pointer flex items-center gap-1.5">
                  <span>📜</span>
                  <span><?= __('front.footer_terms') ?></span>
                </button>
              </div>
            </div>

            <!-- Right: Actions (Print & Close) -->
            <div class="flex items-center gap-2 shrink-0">
              <button type="button" 
                      @click="printModal()" 
                      class="hidden sm:inline-flex items-center justify-center h-9 w-9 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-200 transition"
                      title="<?= __('general.print') ?>">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
              </button>
              <button type="button" 
                      @click="closeModal()" 
                      class="flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-500 hover:text-rose-600 dark:text-slate-400 dark:hover:text-rose-400 transition"
                      title="<?= __('general.close') ?>">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
              </button>
            </div>

          </div>
        </div>

        <!-- ═══════════════════════════════════════════════════════════════ -->
        <!-- MODAL BODY (SCROLLABLE)                                       -->
        <!-- ═══════════════════════════════════════════════════════════════ -->
        <div id="legalModalScrollContent" class="overflow-y-auto p-5 sm:p-8 space-y-6 text-sm text-slate-600 dark:text-slate-300 leading-relaxed grow select-text">

          <!-- ═════════════════════════════════════════════════════════════ -->
          <!-- TAB 1: PRIVACY & KVKK POLICY                                -->
          <!-- ═════════════════════════════════════════════════════════════ -->
          <div x-show="activeTab === 'privacy'" class="space-y-6">
            
            <!-- Badges Bar -->
            <div class="flex flex-wrap items-center gap-2 pb-2">
              <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/50 text-xs font-semibold">
                <span>🛡️</span>
                <span>KVKK 6698 Uyumlu</span>
              </span>
              <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-50 dark:bg-blue-950/40 text-blue-700 dark:text-blue-300 border border-blue-200 dark:border-blue-800/50 text-xs font-semibold">
                <span>⚖️</span>
                <span>GDPR Articles 15-22</span>
              </span>
              <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-indigo-50 dark:bg-indigo-950/40 text-indigo-700 dark:text-indigo-300 border border-indigo-200 dark:border-indigo-800/50 text-xs font-semibold">
                <span>🔒</span>
                <span>256-Bit SSL/TLS</span>
              </span>
              <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-300 border border-amber-200 dark:border-amber-800/50 text-xs font-semibold">
                <span>🍪</span>
                <span>ePrivacy & Cookie Banner</span>
              </span>
            </div>

            <!-- Clause 1 -->
            <div class="p-5 rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/30">
              <h4 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2 mb-2">
                <span>📌</span>
                <span>1. Veri Sorumlusu ve Genel Aydınlatma Metni</span>
              </h4>
              <p class="mb-2">
                Bu Gizlilik ve Kişisel Verilerin Korunması Politikası ("Politika"), <strong><?= e($legalCompany) ?></strong> ("Şirket") tarafından yürütülen İnsan Kaynakları Yönetim Sistemi, PDKS, vardiya ve personel operasyon platformunu kullanan çalışanlar, yöneticiler ve aday personelin kişisel verilerinin korunması amacıyla hazırlanmıştır.
              </p>
              <p>
                Şirketimiz, 6698 sayılı Kişisel Verilerin Korunması Kanunu ("KVKK") ve Avrupa Birliği Genel Veri Koruma Tüzüğü ("GDPR") kapsamında Veri Sorumlusu sıfatıyla hareket etmekte; verilerinizi hukuka, dürüstlük kuralına uygun, güncel ve meşru amaçlarla sınırlı olarak işlemektedir.
              </p>
            </div>

            <!-- Clause 2 -->
            <div class="p-5 rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/30">
              <h4 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2 mb-3">
                <span>📋</span>
                <span>2. İşlenen Kişisel Veri Kategorileri</span>
              </h4>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                <div class="p-3.5 rounded-xl bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700/60">
                  <span class="font-bold text-slate-900 dark:text-white block mb-1">🪪 Kimlik & İletişim Bilgileri</span>
                  <p class="text-slate-500 dark:text-slate-400">Ad, soyad, T.C. kimlik numarası, doğum tarihi, cinsiyet, telefon numarası, e-posta adresi ve ikametgâh bilgisi.</p>
                </div>
                <div class="p-3.5 rounded-xl bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700/60">
                  <span class="font-bold text-slate-900 dark:text-white block mb-1">👔 Özlük ve Mesleki Veriler</span>
                  <p class="text-slate-500 dark:text-slate-400">Sicil no, unvan, departman, işe giriş/ayrılış tarihi, sözleşme türü, CV, mezuniyet ve eğitim sertifikaları.</p>
                </div>
                <div class="p-3.5 rounded-xl bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700/60">
                  <span class="font-bold text-slate-900 dark:text-white block mb-1">⏱️ Zaman Yönetimi & Puantaj (PDKS)</span>
                  <p class="text-slate-500 dark:text-slate-400">İşe giriş-çıkış zaman damgaları, mola süreleri, fazla mesai, eksik çalışma, resmi tatil ve onaylı izin kayıtları.</p>
                </div>
                <div class="p-3.5 rounded-xl bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700/60">
                  <span class="font-bold text-slate-900 dark:text-white block mb-1">💳 Finansal & Bordro Verileri</span>
                  <p class="text-slate-500 dark:text-slate-400">Banka IBAN bilgisi, maaş tahakkukları, ek ödeme, prim, SGK prim kesintileri ve bordro evrakları.</p>
                </div>
              </div>
            </div>

            <!-- Clause 3 -->
            <div class="p-5 rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/30">
              <h4 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2 mb-2">
                <span>🎯</span>
                <span>3. Veri İşleme Amaçları ve Hukuki Sebepleri</span>
              </h4>
              <ul class="list-disc list-inside space-y-1.5 text-xs text-slate-600 dark:text-slate-300">
                <li>4857 sayılı İş Kanunu ve 5510 sayılı Sosyal Sigortalar ve Genel Sağlık Sigortası Kanunu yükümlülüklerinin ifası,</li>
                <li>İş sözleşmesinin kurulması, yürütülmesi, hak ediş ve bordro hesaplamalarının yapılması,</li>
                <li>Puantaj, mesai saatleri ve izin günlerinin yasal çerçevede kayıt altına alınması,</li>
                <li>İş sağlığı ve güvenliği denetimleri, acil durum toplanma yönetimi ve iş yeri asayişinin sağlanması.</li>
              </ul>
            </div>

            <!-- Clause 4 -->
            <div class="p-5 rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/30">
              <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-2">
                <h4 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
                  <span>🍪</span>
                  <span>4. Çerez Politikası ve Tercihler</span>
                </h4>
                <button type="button" 
                        @click="openCookiePreferences()" 
                        class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold shadow-sm transition self-start sm:self-auto cursor-pointer">
                  <span>🍪</span>
                  <span><?= __('general.cookie_customize') ?></span>
                </button>
              </div>
              <p class="text-xs text-slate-500 dark:text-slate-400">
                Platformumuzda oturum güvenliği (zorunlu), kullanıcı dil/tema tercihleri (fonksiyonel) ve performans analizleri (analitik) için çerezler kullanılmaktadır. Dilediğiniz an çerez tercihlerinizi değiştirebilirsiniz.
              </p>
            </div>

            <!-- Clause 5 -->
            <div class="p-5 rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/30">
              <h4 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2 mb-2">
                <span>⚖️</span>
                <span>5. İlgili Kişinin Hakları (KVKK Madde 11 & GDPR)</span>
              </h4>
              <p class="text-xs mb-2">KVKK Madde 11 ve GDPR Articles 15-22 uyarınca veri sahipleri şu haklara sahiptir:</p>
              <ul class="list-disc list-inside space-y-1 text-xs text-slate-600 dark:text-slate-300">
                <li>Kişisel verilerinizin işlenip işlenmediğini öğrenme ve işlenmişse bilgi talep etme,</li>
                <li>İşlenme amacına uygun kullanılıp kullanılmadığını denetleme,</li>
                <li>Eksik veya yanlış işlenen verilerin düzeltilmesini isteme,</li>
                <li>Yasal saklama süresi dolan verilerin silinmesini veya yok edilmesini talep etme (Unutulma Hakkı),</li>
                <li>Otomatik sistemlerle analiz edilen veriler sebebiyle aleyhe bir sonucun çıkmasına itiraz etme.</li>
              </ul>
            </div>

            <!-- Clause 6: Contact -->
            <div class="p-4 rounded-xl bg-blue-50/60 dark:bg-blue-950/40 border border-blue-200/60 dark:border-blue-800/50 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
              <div>
                <span class="font-bold text-blue-900 dark:text-blue-300 block">📬 Veri Koruma İrtibatı</span>
                <span class="text-blue-700 dark:text-blue-400">Gizlilik talepleriniz veya KVKK başvuru formlarınız için bize ulaşabilirsiniz.</span>
              </div>
              <a href="mailto:<?= e($legalEmail) ?>" class="inline-flex items-center gap-1.5 font-bold text-blue-700 dark:text-blue-300 hover:underline">
                <span><?= e($legalEmail) ?></span> &rarr;
              </a>
            </div>

          </div>

          <!-- ═════════════════════════════════════════════════════════════ -->
          <!-- TAB 2: TERMS OF USE                                         -->
          <!-- ═════════════════════════════════════════════════════════════ -->
          <div x-show="activeTab === 'terms'" class="space-y-6">
            
            <!-- Badges Bar -->
            <div class="flex flex-wrap items-center gap-2 pb-2">
              <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-50 dark:bg-blue-950/40 text-blue-700 dark:text-blue-300 border border-blue-200 dark:border-blue-800/50 text-xs font-semibold">
                <span>🏢</span>
                <span>Enterprise SaaS EULA</span>
              </span>
              <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-purple-50 dark:bg-purple-950/40 text-purple-700 dark:text-purple-300 border border-purple-200 dark:border-purple-800/50 text-xs font-semibold">
                <span>🔐</span>
                <span>Rol Tabanlı Güvenlik (RBAC)</span>
              </span>
              <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/50 text-xs font-semibold">
                <span>🌐</span>
                <span>%99.9 Uptime SLA</span>
              </span>
            </div>

            <!-- Clause 1 -->
            <div class="p-5 rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/30">
              <h4 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2 mb-2">
                <span>📑</span>
                <span>1. Kabul ve Kapsam</span>
              </h4>
              <p class="mb-2">
                Bu Kullanım Koşulları ("Koşullar"), <strong><?= e($legalCompany) ?></strong> tarafından sunulan İnsan Kaynakları Yönetim Sistemi yazılımına ("Platform") web, mobil veya PWA üzerinden erişen tüm kullanıcılar (Çalışan, İK Uzmanı, Departman Müdürü, Şirket Yöneticisi ve Süper Yönetici) için bağlayıcıdır.
              </p>
              <p>
                Platforma giriş yaparak veya sunulan hizmetlerden yararlanarak bu koşulları kayıtsız ve şartsız kabul etmiş sayılırsınız.
              </p>
            </div>

            <!-- Clause 2 -->
            <div class="p-5 rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/30">
              <h4 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2 mb-2">
                <span>🔑</span>
                <span>2. Hesap Güvenliği ve Kullanıcı Sorumlulukları</span>
              </h4>
              <ul class="list-disc list-inside space-y-1.5 text-xs text-slate-600 dark:text-slate-300">
                <li>Kullanıcılar kendilerine tahsis edilen hesap adı, şifre ve 2FA (iki faktörlü doğrulama) bilgilerini gizli tutmakla yükümlüdür.</li>
                <li>Hesapların üçüncü şahıslara devredilmesi, satılması veya ortak kullanılması kesinlikle yasaktır.</li>
                <li>Hesabınız üzerinden gerçekleştirilen her türlü işlem, onay, talep ve veri girişinden hesap sahibi bizzat sorumludur.</li>
                <li>Şüpheli bir giriş veya güvenlik ihlali fark edildiğinde derhal şirket İK veya BT yöneticisine haber verilmelidir.</li>
              </ul>
            </div>

            <!-- Clause 3 -->
            <div class="p-5 rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/30">
              <h4 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2 mb-2">
                <span>🚫</span>
                <span>3. Yasaklanan Faaliyetler ve Kabul Edilebilir Kullanım</span>
              </h4>
              <p class="text-xs mb-2">Kullanıcılar Platformu kullanırken aşağıdaki faaliyetlerde bulunamazlar:</p>
              <ul class="list-disc list-inside space-y-1.5 text-xs text-slate-600 dark:text-slate-300">
                <li>PDKS saatlerinde, puantaj kayıtlarında, izin ve harcama belgelerinde sahtecilik veya hileli manipülasyon yapmak,</li>
                <li>Yetki sınırlarını aşarak diğer personelin özlük, maaş veya bordro verilerine yetkisiz erişmeye teşebbüs etmek,</li>
                <li>Platform kaynak kodlarını tersine mühendisliğe tabi tutmak, kopyalamak, sistem açığı taraması veya sızma saldırısı düzenlemek,</li>
                <li>Sistemin performansını kasten yavaşlatacak bot, otomatik kazıyıcı (scraper) veya aşırı sorgu mekanizmaları çalıştırmak.</li>
              </ul>
            </div>

            <!-- Clause 4 -->
            <div class="p-5 rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/30">
              <h4 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2 mb-2">
                <span>💡</span>
                <span>4. Fikri Mülkiyet Hakları</span>
              </h4>
              <p class="text-xs">
                Platforma ait tüm kaynak kodları, veri tabanı yapıları, görsel tasarımlar, logolar, algoritmalar ve dokümantasyon üzerindeki tüm fikri ve sınai mülkiyet hakları saklıdır. Yazılı izin olmaksızın kısmen veya tamamen çoğaltılamaz, dağıtılamaz veya ticari amaçla devredilemez.
              </p>
            </div>

            <!-- Clause 5 -->
            <div class="p-5 rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/30">
              <h4 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2 mb-2">
                <span>⚙️</span>
                <span>5. Hizmet Sürekliliği, Güncellemeler ve Yedekleme</span>
              </h4>
              <p class="text-xs">
                Platform sağlayıcısı sistemin 7/24 erişilebilir olması için gerekli endüstri standardı güvenlik önlemlerini ve periyodik veri yedeklemelerini almaktadır. Planlı bakım veya güvenlik yamaları esnasında geçici hizmet kesintileri önceden duyurulabilir.
              </p>
            </div>

            <!-- Clause 6 -->
            <div class="p-5 rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/30">
              <h4 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2 mb-2">
                <span>⚖️</span>
                <span>6. Değişiklikler ve Yetkili Yargı</span>
              </h4>
              <p class="text-xs">
                Şirket, işbu kullanım koşullarını mevzuat değişiklikleri veya sistem ihtiyaçları doğrultusunda önceden haber vermeksizin güncelleme hakkını saklı tutar. Uyuşmazlıkların çözümünde yerel mahkemeler ve icra daireleri yetkilidir.
              </p>
            </div>

          </div>

        </div>

        <!-- ═══════════════════════════════════════════════════════════════ -->
        <!-- MODAL FOOTER                                                  -->
        <!-- ═══════════════════════════════════════════════════════════════ -->
        <div class="p-4 sm:p-5 border-t border-slate-100 dark:border-slate-800 bg-slate-50/80 dark:bg-slate-900/90 flex flex-col sm:flex-row items-center justify-between gap-3 shrink-0">
          
          <div class="text-xs text-slate-500 dark:text-slate-400 text-center sm:text-left">
            <span>&copy; <?= date('Y') ?> <?= e($legalCompany) ?>. <?= __('general.all_rights_reserved') ?></span>
          </div>

          <div class="flex items-center gap-2.5">
            <template x-if="activeTab === 'privacy'">
              <button type="button" 
                      @click="openCookiePreferences()" 
                      class="px-3.5 py-1.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 text-xs font-semibold transition cursor-pointer">
                🍪 <?= __('general.cookie_customize') ?>
              </button>
            </template>
            <button type="button" 
                    @click="closeModal()" 
                    class="px-5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-md shadow-blue-500/20 transition cursor-pointer">
              <?= __('general.close') ?>
            </button>
          </div>

        </div>

      </div>

    </div>
  </div>
</div>

<script>
function legalModalManager() {
  return {
    open: false,
    activeTab: 'privacy',
    openModal(detail) {
      if (detail && detail.tab) {
        this.activeTab = detail.tab;
      }
      this.open = true;
      document.body.style.overflow = 'hidden';
      this.$nextTick(() => {
        const el = document.getElementById('legalModalScrollContent');
        if (el) el.scrollTop = 0;
      });
    },
    closeModal() {
      this.open = false;
      document.body.style.overflow = '';
    },
    switchTab(tab) {
      this.activeTab = tab;
      this.$nextTick(() => {
        const el = document.getElementById('legalModalScrollContent');
        if (el) el.scrollTop = 0;
      });
    },
    openCookiePreferences() {
      this.closeModal();
      window.dispatchEvent(new CustomEvent('open-cookie-preferences'));
    },
    printModal() {
      window.print();
    }
  };
}
</script>
