# PROJECT STANDING RULES & INTERNATIONALIZATION (i18n) MANDATE

> **Kritik Kural:** Bu projede bundan sonra yapılacak bütün geliştirmelerde, yeni modüllerde, sayfalarda, formlarda, butonlarda ve arayüz bileşenlerinde **DİL TERCÜMESİ KESİNLİKLE EKSİK BIRAKILMAYACAK**, Türkçe ve İngilizce dillerinin her ikisi de %100 eksiksiz ve senkronize olarak eklenecektir.

---

## 1. Kesin Çift Dilli Mimari Kuralları (Bilingual Architecture Enforcements)

1. **Arayüzde Asla Sabit Metin (Hardcoded Text) Kullanılamaz:**
   - Hiçbir `.php` görünüm (view) dosyasında, bileşende (component) veya layout dosyasında doğrudan Türkçe veya İngilizce metin yazılmayacaktır.
   - Bütün etiketler, butonlar, başlıklar, yer tutucular (placeholders), bildirimler (flash messages), modal metinleri ve tablo başlıkları mutlaka `__('domain.key')` veya `__('general.key')` fonksiyonu üzerinden çağrılmalıdır.

2. **Dil Dosyalarının %100 Senkronizasyon Şartı:**
   - Projede tanımlı olan tüm dil dosyaları:
     - `lang/tr/*.php`
     - `lang/en/*.php`
   - Her iki dil dizinindeki aynı isimli dosyalarda (örn. `leaves.php`, `payroll.php`, `general.php` vb.) yer alan anahtarlar **birebir aynı** olmak zorundadır.
   - Yeni bir anahtar eklendiğinde hem `lang/tr/` altına Türkçe karşılığı, hem de `lang/en/` altına doğal ve akıcı İngilizce karşılığı **aynı anda** eklenmelidir.

3. **Mevcut 16 Dil Modülü:**
   1. `auth.php` - Giriş, kayıt, şifre sıfırlama, doğrulama
   2. `general.php` - Ortak butonlar, gezinme, bildirimler, durumlar
   3. `employees.php` - Çalışan yönetimi, profil, özlük, unvanlar
   4. `departments.php` - Departmanlar, yöneticiler, kadrolar
   5. `leaves.php` - İzin talepleri, onay akışı, izin türleri
   6. `payroll.php` - Maaş bordrosu, brüt/kesinti/net hesaplama, bordro dökümü
   7. `performance.php` - OKR hedef takibi, dönemsel değerlendirmeler
   8. `recruitment.php` - ATS işe alım, ilanlar, kanban pipeline
   9. `shifts.php` - Vardiya şablonları, haftalık mesai çizelgesi
   10. `settings.php` - Sistem, şirket, marka, PDKS ve güvenlik ayarları
   11. `attendance.php` - Mesai hareketleri, giriş/çıkış, özet döküm
   12. `puantaj.php` - Aylık puantaj matrisi, çalışma ve eksik gün kodları
   13. `announcements.php` - Şirket içi duyurular ve bülten
   14. `emergency.php` - Acil durum & güvenlik paneli, siren ve güvendeyim bildirimleri
   15. `analytics.php` - İK analitiği, grafikler, metrikler ve görsel raporlar
   16. `dashboard.php` - Ana kumanda paneli, hızlı araçlar ve KPI göstergeleri
   17. `front.php` - Kurumsal web vitrini / ön sayfa (Landing page), modül tanıtımları, CTA ve vitrin bileşenleri

4. **Doğrulama Adımı:**
   - Yapılan her değişiklikten sonra diller arası eşleşme kontrol edilmeli, hiçbir anahtarın `null` veya eksik kalmadığından emin olunmalıdır.

---

## 2. Standart Pop-up & Modal Mimarisi Kuralı (Buzlu Cam / Flu Backdrop Zorunluluğu)

> **Kritik UI/UX Kuralı:** Sistem genelindeki bütün modallarda, pop-up pencerelerde ve iletişim kutularında arka plan **KESİNLİKLE** aşağıdaki standart yapıda `bg-slate-900/60 backdrop-blur-sm` ile flu (buzlu cam) görünümünde olmalıdır. Karmaşık iç içe backdrop katmanları veya teleport mekanizmaları kullanılmamalı, referans şablon harfiyen korunmalıdır.

### 📐 Standart Modal Şablonu:

```html
<!-- Standart Modal Yapısı -->
<div x-show="modalOpen" 
     x-transition:enter="transition ease-out duration-200"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-150"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4"
     style="display: none;">
  
  <div @click.away="modalOpen = false"
       class="relative w-full max-w-md bg-white dark:bg-slate-900 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-800 overflow-hidden transform transition-all p-6 space-y-4">
    
    <!-- Modal Başlık Alanı -->
    <div class="flex items-center justify-between border-b border-gray-100 dark:border-slate-800 pb-3">
      <h3 class="text-base font-bold text-gray-900 dark:text-white"><?= __('domain.modal_title') ?></h3>
      <button type="button" @click="modalOpen = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-slate-200 transition">
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
      </button>
    </div>

    <!-- Modal İçeriği / Form Alanı -->
    ...

  </div>
</div>
```

### 🔑 Bu Kuralın Esasları:
1. **Tek Dış Kapsayıcı (Direct Outer Container):** Dış sarmalayıcı `fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4` sınıfına sahip olmalıdır. Ayrı veya iç içe ikinci bir backdrop div'i eklenmemelidir.
2. **Dışarı Tıklama ile Kapanma:** İç kart `@click.away="modalOpen = false"` direktifine sahip olmalı, kart dışına tıklandığında modal kapanmalıdır.
3. **Pürüzsüz Geçiş:** `x-transition:enter` ve `x-transition:leave` direktifleri ile yumuşak açılış ve kapanış sağlanmalıdır.
4. **Çoklu Tema Uyumu:** Kart `bg-white dark:bg-slate-900` ve `border-gray-100 dark:border-slate-800` renkleriyle hem Açık hem Koyu temada uyumlu çalışmalıdır.
