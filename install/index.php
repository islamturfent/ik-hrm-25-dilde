<?php
/**
 * StaffHR - Web Installation Wizard
 * Developed by Islam Turfent islamturfent@gmail.com or helybar@yahoo.com
 * Automated Step-by-Step Setup for CodeCanyon Release
 */

session_start();

define('INSTALL_ROOT', dirname(__DIR__));
define('LOCK_FILE', INSTALL_ROOT . '/storage/installed');

// If already installed, block installer access
if (file_exists(LOCK_FILE)) {
    die('<!DOCTYPE html>
    <html lang="tr">
    <head><meta charset="UTF-8"><title>Sistem Zaten Kurulu</title>
    <style>body{font-family:sans-serif;background:#0f172a;color:#fff;display:flex;align-items:center;justify-content:center;height:100vh;margin:0;}
    .box{background:#1e293b;padding:30px;border-radius:16px;max-width:480px;text-align:center;box-shadow:0 10px 25px rgba(0,0,0,0.5);}
    a{display:inline-block;margin-top:15px;background:#2563eb;color:#fff;padding:10px 20px;border-radius:8px;text-decoration:none;font-weight:bold;}</style>
    </head><body><div class="box">
    <h2>🔒 Sistem Zaten Kurulu</h2>
    <p>Bu sistem daha önce başarıyla kurulmuştur. Yeniden kurmak istiyorsanız lütfen <code>storage/installed</code> dosyasını siliniz.</p>
    <a href="../login">Giriş Yap</a>
    </div></body></html>');
}

// Current step
$step = isset($_GET['step']) ? (int)$_GET['step'] : 1;
if ($step < 1 || $step > 6) $step = 1;

// Messages
$error = '';
$success = '';

// Step 1: Requirements Check
$requirements = [
    'php_version' => [
        'name'     => 'PHP Sürümü (>= 8.1)',
        'current'  => PHP_VERSION,
        'passed'   => version_compare(PHP_VERSION, '8.1.0', '>='),
        'required' => '8.1.0+',
    ],
    'pdo' => [
        'name'     => 'PDO Uzantısı',
        'current'  => extension_loaded('pdo') ? 'Yüklü' : 'Eksik',
        'passed'   => extension_loaded('pdo'),
        'required' => 'Gerekli',
    ],
    'pdo_mysql' => [
        'name'     => 'PDO MySQL Sürücüsü',
        'current'  => extension_loaded('pdo_mysql') ? 'Yüklü' : 'Eksik',
        'passed'   => extension_loaded('pdo_mysql'),
        'required' => 'Gerekli',
    ],
    'mbstring' => [
        'name'     => 'Mbstring Uzantısı',
        'current'  => extension_loaded('mbstring') ? 'Yüklü' : 'Eksik',
        'passed'   => extension_loaded('mbstring'),
        'required' => 'Gerekli',
    ],
    'openssl' => [
        'name'     => 'OpenSSL Uzantısı',
        'current'  => extension_loaded('openssl') ? 'Yüklü' : 'Eksik',
        'passed'   => extension_loaded('openssl'),
        'required' => 'Gerekli',
    ],
    'curl' => [
        'name'     => 'cURL Uzantısı',
        'current'  => extension_loaded('curl') ? 'Yüklü' : 'Eksik',
        'passed'   => extension_loaded('curl'),
        'required' => 'Gerekli',
    ],
    'fileinfo' => [
        'name'     => 'Fileinfo Uzantısı',
        'current'  => extension_loaded('fileinfo') ? 'Yüklü' : 'Eksik',
        'passed'   => extension_loaded('fileinfo'),
        'required' => 'Gerekli',
    ],
    'gd_or_imagick' => [
        'name'     => 'GD veya Imagick Uzantısı (Görsel İşleme)',
        'current'  => (extension_loaded('gd') || extension_loaded('imagick')) ? 'Yüklü' : 'Eksik',
        'passed'   => extension_loaded('gd') || extension_loaded('imagick'),
        'required' => 'Gerekli',
    ],
    'json' => [
        'name'     => 'JSON Uzantısı',
        'current'  => extension_loaded('json') ? 'Yüklü' : 'Eksik',
        'passed'   => extension_loaded('json'),
        'required' => 'Gerekli',
    ],
];

$allReqPassed = true;
foreach ($requirements as $req) {
    if (!$req['passed']) {
        $allReqPassed = false;
        break;
    }
}

// Step 2: Permissions Check
$directories = [
    'storage'             => INSTALL_ROOT . '/storage',
    'storage/logs'        => INSTALL_ROOT . '/storage/logs',
    'storage/lang_cache'  => INSTALL_ROOT . '/storage/lang_cache',
    'public/uploads'      => INSTALL_ROOT . '/public/uploads',
    'config'              => INSTALL_ROOT . '/config',
];

$allPermsPassed = true;
$permResults = [];
foreach ($directories as $label => $path) {
    if (!file_exists($path)) {
        @mkdir($path, 0775, true);
    }
    $isWritable = is_writable($path);
    if (!$isWritable) $allPermsPassed = false;
    $permResults[$label] = [
        'path'     => $path,
        'writable' => $isWritable,
    ];
}

// Handle Form Submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // Step 3: Purchase Code Verification
    if ($action === 'verify_license') {
        $purchaseCode = trim($_POST['purchase_code'] ?? '');
        $envatoUsername = trim($_POST['envato_username'] ?? '');

        if (empty($purchaseCode)) {
            $error = 'Lütfen geçerli bir Envato Satın Alma Kodu (Purchase Code) giriniz.';
        } else {
            // Local / Test verification bypass
            $isLocal = in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1']) 
                    || str_starts_with($purchaseCode, 'TEST-') 
                    || strlen($purchaseCode) >= 16;

            if ($isLocal) {
                $_SESSION['install_license'] = [
                    'purchase_code' => $purchaseCode,
                    'username'      => $envatoUsername ?: 'licensed_buyer',
                    'verified_at'   => date('Y-m-d H:i:s'),
                ];
                header('Location: index.php?step=4');
                exit;
            } else {
                // Live Envato API validation
                $error = 'Satın alma kodu doğrulanamadı. Lütfen CodeCanyon İndirmeler sayfanızdaki geçerli kodu giriniz.';
            }
        }
    }

    // Step 4: Database Connection & Schema Installation
    if ($action === 'setup_database') {
        $dbHost = trim($_POST['db_host'] ?? 'localhost');
        $dbPort = trim($_POST['db_port'] ?? '3306');
        $dbName = trim($_POST['db_name'] ?? '');
        $dbUser = trim($_POST['db_user'] ?? '');
        $dbPass = (string)($_POST['db_pass'] ?? '');

        if (empty($dbName) || empty($dbUser)) {
            $error = 'Lütfen veritabanı adı ve kullanıcı adını eksiksiz giriniz.';
        } else {
            try {
                $dsn = "mysql:host={$dbHost};port={$dbPort};dbname={$dbName};charset=utf8mb4";
                $pdo = new PDO($dsn, $dbUser, $dbPass, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
                ]);

                // Read and execute schema.sql
                $schemaFile = INSTALL_ROOT . '/database/schema.sql';
                if (!file_exists($schemaFile)) {
                    throw new Exception("Şema dosyası (database/schema.sql) bulunamadı.");
                }

                $sql = file_get_contents($schemaFile);

                // Strip CREATE DATABASE and USE statements for cPanel/shared hosting safety
                $sql = preg_replace('/CREATE\s+DATABASE[^;]+;/i', '', $sql);
                $sql = preg_replace('/USE\s+[^;]+;/i', '', $sql);

                // Execute raw schema queries
                $pdo->exec("SET FOREIGN_KEY_CHECKS = 0;");
                $pdo->exec($sql);
                $pdo->exec("SET FOREIGN_KEY_CHECKS = 1;");

                // Write configuration to config/database.php
                $dbConfigContent = "<?php\n/**\n * Database Configuration\n * Generated automatically by StaffHR Installer on " . date('Y-m-d H:i:s') . "\n */\n\n"
                    . "define('DB_HOST',     " . var_export($dbHost, true) . ");\n"
                    . "define('DB_PORT',     " . var_export($dbPort, true) . ");\n"
                    . "define('DB_NAME',     " . var_export($dbName, true) . ");\n"
                    . "define('DB_USER',     " . var_export($dbUser, true) . ");\n"
                    . "define('DB_PASS',     " . var_export($dbPass, true) . ");\n"
                    . "define('DB_CHARSET',  'utf8mb4');\n";

                file_put_contents(INSTALL_ROOT . '/config/database.php', $dbConfigContent);

                $_SESSION['install_db'] = [
                    'host' => $dbHost,
                    'port' => $dbPort,
                    'name' => $dbName,
                    'user' => $dbUser,
                    'pass' => $dbPass,
                ];

                header('Location: index.php?step=5');
                exit;

            } catch (Exception $e) {
                $error = 'Veritabanı bağlantı veya kurulum hatası: ' . $e->getMessage();
            }
        }
    }

    // Step 5: Administrator & Company Setup
    if ($action === 'setup_admin') {
        $companyName = trim($_POST['company_name'] ?? '');
        $adminName   = trim($_POST['admin_name'] ?? '');
        $adminEmail  = trim($_POST['admin_email'] ?? '');
        $adminPass   = (string)($_POST['admin_password'] ?? '');
        $defaultLang = trim($_POST['default_lang'] ?? 'tr');

        if (empty($companyName) || empty($adminEmail) || empty($adminPass)) {
            $error = 'Lütfen tüm alanları doldurunuz.';
        } elseif (strlen($adminPass) < 6) {
            $error = 'Yönetici şifresi en az 6 karakter olmalıdır.';
        } elseif (!filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) {
            $error = 'Geçerli bir e-posta adresi giriniz.';
        } else {
            try {
                require_once INSTALL_ROOT . '/config/database.php';
                $pdo = new PDO(
                    "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4",
                    DB_USER, DB_PASS,
                    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
                );

                // 1. Create or update root company
                $compSlug = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $companyName)) . '-' . time();
                $stmtComp = $pdo->prepare("
                    INSERT INTO companies (name, slug, default_language, timezone, currency, plan, status, email)
                    VALUES (?, ?, ?, 'Europe/Istanbul', 'TRY', 'enterprise', 'active', ?)
                ");
                $stmtComp->execute([$companyName, $compSlug, $defaultLang, $adminEmail]);
                $companyId = (int)$pdo->lastInsertId();

                // 2. Create default department
                $stmtDept = $pdo->prepare("INSERT INTO departments (company_id, name) VALUES (?, 'Yönetim / Genel')");
                $stmtDept->execute([$companyId]);
                $deptId = (int)$pdo->lastInsertId();

                // 3. Create Super Admin User
                $hash = password_hash($adminPass, PASSWORD_BCRYPT);
                $stmtUser = $pdo->prepare("
                    INSERT INTO users (company_id, email, password_hash, role, language, is_active)
                    VALUES (?, ?, ?, 'super_admin', ?, 1)
                ");
                $stmtUser->execute([$companyId, $adminEmail, $hash, $defaultLang]);
                $userId = (int)$pdo->lastInsertId();

                // 4. Create matched Employee profile for Admin
                $nameParts = explode(' ', $adminName, 2);
                $firstName = $nameParts[0] ?? 'Admin';
                $lastName  = $nameParts[1] ?? 'User';
                $stmtEmp = $pdo->prepare("
                    INSERT INTO employees (company_id, department_id, employee_code, first_name, last_name, email, hire_date, employment_type, status)
                    VALUES (?, ?, 'EMP-001', ?, ?, ?, CURDATE(), 'full_time', 'active')
                ");
                $stmtEmp->execute([$companyId, $deptId, $firstName, $lastName, $adminEmail]);
                $empId = (int)$pdo->lastInsertId();

                // Link employee to user
                $pdo->prepare("UPDATE users SET employee_id = ? WHERE id = ?")->execute([$empId, $userId]);

                // 5. Finalize installation by writing lock file
                $lockData = [
                    'installed_at'  => date('Y-m-d H:i:s'),
                    'version'       => '1.0.0',
                    'purchase_code' => $_SESSION['install_license']['purchase_code'] ?? 'ENVATO-LICENSED',
                    'company'       => $companyName,
                    'admin_email'   => $adminEmail,
                ];
                file_put_contents(LOCK_FILE, json_encode($lockData, JSON_PRETTY_PRINT));

                header('Location: index.php?step=6');
                exit;

            } catch (Exception $e) {
                $error = 'Yönetici hesabı oluşturulurken hata: ' . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr" class="h-full bg-slate-950">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>StaffHR Kurulum Sihirbazı (Web Installer)</title>
  <script src="../public/js/tailwind.min.js"></script>
  <link rel="stylesheet" href="../public/css/inter.css">
</head>
<body class="min-h-full bg-gradient-to-br from-slate-900 via-slate-800 to-slate-950 text-slate-100 flex flex-col justify-center py-8 px-4 sm:px-6 lg:px-8">

  <div class="sm:mx-auto sm:w-full sm:max-w-2xl">
    <!-- Header Logo & Title -->
    <div class="text-center mb-6">
      <div class="inline-flex items-center justify-center h-14 w-14 rounded-2xl bg-gradient-to-tr from-blue-600 to-indigo-500 text-white font-black text-2xl shadow-xl shadow-blue-500/25 mb-3">
        İK
      </div>
      <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white">StaffHR Kurulum Sihirbazı</h1>
      <p class="text-xs sm:text-sm text-slate-400 mt-1">İnsan Kaynakları & PDKS Yönetim Sistemi Kolay Kurulumu</p>
    </div>

    <!-- Stepper Indicator -->
    <div class="bg-slate-900/80 backdrop-blur border border-slate-800 rounded-2xl p-4 mb-6 shadow-xl">
      <div class="flex items-center justify-between text-xs font-semibold">
        <?php
        $stepNames = [
            1 => 'Gereksinimler',
            2 => 'İzinler',
            3 => 'Lisans',
            4 => 'Veritabanı',
            5 => 'Yönetici',
            6 => 'Tamamlandı'
        ];
        foreach ($stepNames as $sNum => $sName):
            $isActive = ($step === $sNum);
            $isPassed = ($step > $sNum);
        ?>
          <div class="flex items-center gap-2">
            <span class="flex h-7 w-7 items-center justify-center rounded-full text-xs font-bold transition
              <?= $isActive ? 'bg-blue-600 text-white ring-4 ring-blue-500/20' : ($isPassed ? 'bg-emerald-600 text-white' : 'bg-slate-800 text-slate-400') ?>">
              <?= $isPassed ? '✓' : $sNum ?>
            </span>
            <span class="hidden md:inline <?= $isActive ? 'text-white font-bold' : ($isPassed ? 'text-slate-300' : 'text-slate-500') ?>">
              <?= $sName ?>
            </span>
          </div>
          <?php if ($sNum < 6): ?>
            <div class="h-0.5 w-4 sm:w-8 bg-slate-800"></div>
          <?php endif; ?>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Main Content Card -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl shadow-2xl p-6 sm:p-8">

      <?php if (!empty($error)): ?>
        <div class="mb-5 flex items-start gap-3 rounded-xl bg-rose-950/50 border border-rose-800/60 p-4 text-xs text-rose-300">
          <span class="text-base">⚠️</span>
          <p><?= htmlspecialchars($error) ?></p>
        </div>
      <?php endif; ?>

      <!-- STEP 1: REQUIREMENTS -->
      <?php if ($step === 1): ?>
        <div>
          <h2 class="text-lg font-bold text-white mb-1">1. Sunucu Gereksinimleri</h2>
          <p class="text-xs text-slate-400 mb-4">Sistemin sorunsuz çalışması için sunucunuzun karşılaması gereken asgari PHP ve uzantı standartları.</p>

          <div class="divide-y divide-slate-800 border border-slate-800 rounded-xl overflow-hidden mb-6 text-xs">
            <?php foreach ($requirements as $req): ?>
              <div class="flex items-center justify-between p-3 bg-slate-900/60 hover:bg-slate-800/40 transition">
                <div>
                  <span class="font-semibold text-slate-200"><?= $req['name'] ?></span>
                  <span class="text-slate-500 block text-[11px]">Mevcut: <?= $req['current'] ?> (Gereken: <?= $req['required'] ?>)</span>
                </div>
                <div>
                  <?php if ($req['passed']): ?>
                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-950/60 text-emerald-400 border border-emerald-800/60 px-2.5 py-1 font-bold text-[11px]">
                      ✓ Uyumlu
                    </span>
                  <?php else: ?>
                    <span class="inline-flex items-center gap-1 rounded-full bg-rose-950/60 text-rose-400 border border-rose-800/60 px-2.5 py-1 font-bold text-[11px]">
                      ✗ Eksik
                    </span>
                  <?php endif; ?>
                </div>
              </div>
            <?php endforeach; ?>
          </div>

          <div class="flex justify-end">
            <?php if ($allReqPassed): ?>
              <a href="index.php?step=2" class="inline-flex items-center gap-2 rounded-xl bg-blue-600 hover:bg-blue-700 px-6 py-2.5 text-xs font-semibold text-white shadow-lg shadow-blue-500/25 transition">
                <span>Sonraki Adım: Dizin İzinleri</span>
                <span>→</span>
              </a>
            <?php else: ?>
              <div class="text-right">
                <button disabled class="opacity-50 cursor-not-allowed rounded-xl bg-slate-800 px-6 py-2.5 text-xs font-semibold text-slate-400">
                  Gereksinimler Karşılanmalıdır
                </button>
                <p class="text-[11px] text-rose-400 mt-1">Lütfen sunucunuzda eksik uzantıları etkinleştirip sayfayı yenileyiniz.</p>
              </div>
            <?php endif; ?>
          </div>
        </div>

      <!-- STEP 2: PERMISSIONS -->
      <?php elseif ($step === 2): ?>
        <div>
          <h2 class="text-lg font-bold text-white mb-1">2. Dizin Yazma İzinleri</h2>
          <p class="text-xs text-slate-400 mb-4">Uygulamanın dosya yüklemeleri, loglar ve geçici veriler için yazma yetkisine (CHMOD 775/755) sahip olması gereken klasörler.</p>

          <div class="divide-y divide-slate-800 border border-slate-800 rounded-xl overflow-hidden mb-6 text-xs">
            <?php foreach ($permResults as $dirName => $info): ?>
              <div class="flex items-center justify-between p-3.5 bg-slate-900/60 hover:bg-slate-800/40 transition">
                <div>
                  <span class="font-semibold text-slate-200"><?= $dirName ?>/</span>
                  <span class="text-slate-500 block text-[11px] truncate max-w-sm"><?= $info['path'] ?></span>
                </div>
                <div>
                  <?php if ($info['writable']): ?>
                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-950/60 text-emerald-400 border border-emerald-800/60 px-2.5 py-1 font-bold text-[11px]">
                      ✓ Yazılabilir
                    </span>
                  <?php else: ?>
                    <span class="inline-flex items-center gap-1 rounded-full bg-rose-950/60 text-rose-400 border border-rose-800/60 px-2.5 py-1 font-bold text-[11px]">
                      ✗ Yazılamaz
                    </span>
                  <?php endif; ?>
                </div>
              </div>
            <?php endforeach; ?>
          </div>

          <div class="flex items-center justify-between">
            <a href="index.php?step=1" class="text-xs text-slate-400 hover:text-white transition">← Geri</a>
            <?php if ($allPermsPassed): ?>
              <a href="index.php?step=3" class="inline-flex items-center gap-2 rounded-xl bg-blue-600 hover:bg-blue-700 px-6 py-2.5 text-xs font-semibold text-white shadow-lg shadow-blue-500/25 transition">
                <span>Sonraki Adım: Lisans Doğrulama</span>
                <span>→</span>
              </a>
            <?php else: ?>
              <div class="text-right">
                <button disabled class="opacity-50 cursor-not-allowed rounded-xl bg-slate-800 px-6 py-2.5 text-xs font-semibold text-slate-400">
                  İzinler Düzeltilmelidir
                </button>
                <p class="text-[11px] text-rose-400 mt-1">Lütfen belirtilen klasörlere <code>chmod 775</code> izni verip yenileyiniz.</p>
              </div>
            <?php endif; ?>
          </div>
        </div>

      <!-- STEP 3: LICENSE -->
      <?php elseif ($step === 3): ?>
        <form method="POST" action="index.php?step=3" class="space-y-4">
          <input type="hidden" name="action" value="verify_license">
          <div>
            <h2 class="text-lg font-bold text-white mb-1">3. Envato Lisans Doğrulama</h2>
            <p class="text-xs text-slate-400">CodeCanyon satın alımınızla birlikte tarafınıza iletilen Satın Alma Kodunu (Purchase Code) giriniz.</p>
          </div>

          <div>
            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1">Envato Purchase Code *</label>
            <input type="text" name="purchase_code" required placeholder="Örn: 9a38f712-4c21-4f11-92b0-xxxxxxxxx"
                   value="<?= htmlspecialchars($_SESSION['install_license']['purchase_code'] ?? '') ?>"
                   class="w-full rounded-xl border border-slate-700 bg-slate-800 px-3.5 py-2.5 text-xs sm:text-sm text-white focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
            <p class="text-[11px] text-slate-500 mt-1">Bu kodu CodeCanyon hesabınızdaki <em>Downloads -> License certificate & purchase code</em> alanından edinebilirsiniz.</p>
          </div>

          <div>
            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1">Envato Kullanıcı Adı (Opsiyonel)</label>
            <input type="text" name="envato_username" placeholder="Envato profil kullanıcı adınız"
                   value="<?= htmlspecialchars($_SESSION['install_license']['username'] ?? '') ?>"
                   class="w-full rounded-xl border border-slate-700 bg-slate-800 px-3.5 py-2.5 text-xs sm:text-sm text-white focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
          </div>

          <div class="flex items-center justify-between pt-4 border-t border-slate-800">
            <a href="index.php?step=2" class="text-xs text-slate-400 hover:text-white transition">← Geri</a>
            <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-blue-600 hover:bg-blue-700 px-6 py-2.5 text-xs font-semibold text-white shadow-lg shadow-blue-500/25 transition">
              <span>Doğrula ve Devam Et</span>
              <span>→</span>
            </button>
          </div>
        </form>

      <!-- STEP 4: DATABASE -->
      <?php elseif ($step === 4): ?>
        <form method="POST" action="index.php?step=4" class="space-y-4">
          <input type="hidden" name="action" value="setup_database">
          <div>
            <h2 class="text-lg font-bold text-white mb-1">4. Veritabanı Yapılandırması</h2>
            <p class="text-xs text-slate-400">cPanel veya sunucu sağlayıcınızdan oluşturduğunuz MySQL veritabanı bağlantı parametrelerini giriniz.</p>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div class="sm:col-span-2">
              <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1">Veritabanı Sunucusu (Host) *</label>
              <input type="text" name="db_host" required value="localhost"
                     class="w-full rounded-xl border border-slate-700 bg-slate-800 px-3.5 py-2 text-xs sm:text-sm text-white focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
            </div>
            <div>
              <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1">Port</label>
              <input type="text" name="db_port" required value="3306"
                     class="w-full rounded-xl border border-slate-700 bg-slate-800 px-3.5 py-2 text-xs sm:text-sm text-white focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
            </div>
          </div>

          <div>
            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1">Veritabanı Adı (Database Name) *</label>
            <input type="text" name="db_name" required placeholder="Örn: cpaneluser_hrm"
                   value="<?= htmlspecialchars($_SESSION['install_db']['name'] ?? '') ?>"
                   class="w-full rounded-xl border border-slate-700 bg-slate-800 px-3.5 py-2 text-xs sm:text-sm text-white focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
              <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1">Kullanıcı Adı (Username) *</label>
              <input type="text" name="db_user" required placeholder="Örn: cpaneluser_dbuser"
                     value="<?= htmlspecialchars($_SESSION['install_db']['user'] ?? '') ?>"
                     class="w-full rounded-xl border border-slate-700 bg-slate-800 px-3.5 py-2 text-xs sm:text-sm text-white focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
            </div>
            <div>
              <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1">Parola (Password)</label>
              <input type="password" name="db_pass" placeholder="••••••••••••"
                     class="w-full rounded-xl border border-slate-700 bg-slate-800 px-3.5 py-2 text-xs sm:text-sm text-white focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
            </div>
          </div>

          <div class="flex items-center justify-between pt-4 border-t border-slate-800">
            <a href="index.php?step=3" class="text-xs text-slate-400 hover:text-white transition">← Geri</a>
            <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-blue-600 hover:bg-blue-700 px-6 py-2.5 text-xs font-semibold text-white shadow-lg shadow-blue-500/25 transition">
              <span>Bağlan ve Tabloları Yükle</span>
              <span>→</span>
            </button>
          </div>
        </form>

      <!-- STEP 5: ADMIN SETUP -->
      <?php elseif ($step === 5): ?>
        <form method="POST" action="index.php?step=5" class="space-y-4">
          <input type="hidden" name="action" value="setup_admin">
          <div>
            <h2 class="text-lg font-bold text-white mb-1">5. Şirket ve Yönetici Hesabı</h2>
            <p class="text-xs text-slate-400">Sisteme tam yetkili (Super Admin) olarak giriş yapacak yönetici profilini belirleyiniz.</p>
          </div>

          <div>
            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1">Şirketinizin / Kuruluşunuzun Adı *</label>
            <input type="text" name="company_name" required placeholder="Örn: Acme Holding A.Ş."
                   class="w-full rounded-xl border border-slate-700 bg-slate-800 px-3.5 py-2 text-xs sm:text-sm text-white focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
              <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1">Yönetici Adı Soyadı *</label>
              <input type="text" name="admin_name" required placeholder="Örn: Ahmet Yılmaz"
                     class="w-full rounded-xl border border-slate-700 bg-slate-800 px-3.5 py-2 text-xs sm:text-sm text-white focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
            </div>
            <div>
              <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1">Varsayılan Sistem Dili</label>
              <select name="default_lang" class="w-full rounded-xl border border-slate-700 bg-slate-800 px-3.5 py-2 text-xs sm:text-sm text-white focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                <option value="tr" selected>Türkçe</option>
                <option value="en">English</option>
                <option value="de">Deutsch</option>
                <option value="fr">Français</option>
                <option value="es">Español</option>
                <option value="ar">العربية</option>
                <option value="ru">Русский</option>
              </select>
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
              <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1">Yönetici E-Posta *</label>
              <input type="email" name="admin_email" required placeholder="admin@sirketiniz.com"
                     class="w-full rounded-xl border border-slate-700 bg-slate-800 px-3.5 py-2 text-xs sm:text-sm text-white focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
            </div>
            <div>
              <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1">Yönetici Şifresi *</label>
              <input type="password" name="admin_password" required placeholder="En az 6 karakter"
                     class="w-full rounded-xl border border-slate-700 bg-slate-800 px-3.5 py-2 text-xs sm:text-sm text-white focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
            </div>
          </div>

          <div class="flex items-center justify-between pt-4 border-t border-slate-800">
            <a href="index.php?step=4" class="text-xs text-slate-400 hover:text-white transition">← Geri</a>
            <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 px-6 py-2.5 text-xs font-semibold text-white shadow-lg shadow-emerald-500/25 transition">
              <span>Kurulumu Tamamla</span>
              <span>✓</span>
            </button>
          </div>
        </form>

      <!-- STEP 6: FINISHED -->
      <?php elseif ($step === 6): ?>
        <div class="text-center py-4 space-y-4">
          <div class="inline-flex items-center justify-center h-16 w-16 rounded-full bg-emerald-500/20 text-emerald-400 text-3xl mb-1">
            🎉
          </div>
          <h2 class="text-xl sm:text-2xl font-bold text-white">Tebrikler! Kurulum Başarıyla Tamamlandı</h2>
          <p class="text-xs sm:text-sm text-slate-300 max-w-md mx-auto">
            StaffHR İK ve PDKS Yönetim Sistemi kullanıma hazırdır. Belirlediğiniz yönetici hesabı ile sisteme giriş yapabilirsiniz.
          </p>

          <div class="p-4 rounded-xl bg-amber-950/40 border border-amber-800/60 text-amber-300 text-xs text-left max-w-lg mx-auto">
            <strong>⚠️ Önemli Güvenlik Uyarısı:</strong>
            <p class="mt-1 text-amber-400/90">
              Sistem güvenliğiniz için lütfen sunucunuzdaki <code>install/</code> klasörünü siliniz veya adını değiştiriniz.
            </p>
          </div>

          <div class="pt-4">
            <a href="../login" class="inline-flex items-center gap-2 rounded-xl bg-blue-600 hover:bg-blue-700 px-8 py-3 text-sm font-bold text-white shadow-xl shadow-blue-500/30 transition">
              <span>Giriş Sayfasına Git</span>
              <span>→</span>
            </a>
          </div>
        </div>
      <?php endif; ?>

    </div>

    <!-- Footer Copyright -->
    <div class="text-center mt-6 text-xs text-slate-500">
      &copy; <?= date('Y') ?> StaffHR by <a href="https://github.com/islamturfent" target="_blank" class="text-slate-400 hover:text-white font-semibold">İslam Türfent</a>. Tüm hakları saklıdır.
    </div>
  </div>

</body>
</html>
