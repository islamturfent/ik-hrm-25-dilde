<?php
  $pwaComp = Auth::company();
  $pwaLogoUrl = company_logo_url($pwaComp['logo'] ?? null);
  $pwaFaviconUrl = company_favicon_url($pwaComp['favicon'] ?? null);
  // User requirement: "Sistemin yüklü logosu PWA icon olsun"
  $pwaAppIcon = $pwaLogoUrl ?: $pwaFaviconUrl;
  $pwaAppName = !empty($pwaComp['name']) ? $pwaComp['name'] : (defined('APP_NAME') ? APP_NAME : 'HR Management');
?>
<!-- Company Favicon -->
<link rel="icon" href="<?= e($pwaFaviconUrl) ?>">
<link rel="shortcut icon" href="<?= e($pwaFaviconUrl) ?>">

<!-- PWA & Apple Touch Icons (Powered by uploaded company logo) -->
<link rel="apple-touch-icon" href="<?= e($pwaAppIcon) ?>">
<link rel="apple-touch-icon" sizes="180x180" href="<?= e($pwaAppIcon) ?>">
<link rel="apple-touch-icon" sizes="192x192" href="<?= e($pwaAppIcon) ?>">
<link rel="apple-touch-icon" sizes="512x512" href="<?= e($pwaAppIcon) ?>">

<?php if (company_setting('enable_pwa', '1') === '1'): ?>
  <!-- PWA Meta Tags -->
  <link rel="manifest" href="<?= url('manifest.json') ?>">
  <meta name="theme-color" content="#2563eb">
  <meta name="mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="default">
  <meta name="apple-mobile-web-app-title" content="<?= e($pwaAppName) ?>">
<?php endif; ?>
