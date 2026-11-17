<?php
/**
 * Home Controller - Front / Landing Page
 * Developed by Islam Turfent islamturfent@gmail.com or helybar@yahoo.com
 */

require_once ROOT . '/app/models/Company.php';

class HomeController extends Controller
{
    protected string $layout = 'front';

    public function index(): void
    {
        // When launched as PWA, never show front/landing page - start directly at login (or dashboard if already logged in)
        if (isset($_GET['source']) && $_GET['source'] === 'pwa') {
            redirect(Auth::check() ? 'dashboard' : 'login');
            return;
        }

        // Public front landing page defaults to system default language unless guest toggled
        if (!Auth::check() && empty($_SESSION['guest_lang'])) {
            $sysDef = function_exists('system_default_language') ? system_default_language() : APP_DEFAULT_LANG;
            Lang::setLocale($sysDef);
        }

        $compModel = new Company();
        $company = $compModel->find(1) ?? [];

        $this->view('front.index', [
            'company'    => $company,
            'isLoggedIn' => Auth::check(),
            'user'       => Auth::user(),
            'pageTitle'  => __('front.hero_title'),
        ]);
    }

    public function privacy(): void
    {
        $compModel = new Company();
        $company = $compModel->find(1) ?? [];
        $appName = !empty($company['name']) ? $company['name'] : (defined('APP_NAME') ? APP_NAME : 'HR Management');

        $this->view('front.privacy', [
            'company'    => $company,
            'appName'    => $appName,
            'isLoggedIn' => Auth::check(),
            'user'       => Auth::user(),
            'pageTitle'  => __('general.privacy_policy'),
        ]);
    }

    public function manifest(): void
    {
        if (company_setting('enable_pwa', '1') !== '1') {
            http_response_code(404);
            header('Content-Type: application/json');
            echo json_encode(['error' => 'PWA is disabled by administrator.']);
            exit;
        }

        $compModel = new Company();
        $company = $compModel->find(1) ?? [];
        $appName = !empty($company['name']) ? $company['name'] : (defined('APP_NAME') ? APP_NAME : 'HR Management & PDKS');

        // User request: "Sistemin yüklü logosu PWA icon olsun"
        $logoUrl = company_logo_url($company['logo'] ?? null);
        $iconSrc192 = $logoUrl ?: url('public/icons/icon-192.png');
        $iconSrc512 = $logoUrl ?: url('public/icons/icon-512.png');
        $iconType = 'image/png';
        if ($logoUrl) {
            $ext = strtolower(pathinfo(parse_url($logoUrl, PHP_URL_PATH), PATHINFO_EXTENSION));
            if ($ext === 'svg') $iconType = 'image/svg+xml';
            elseif ($ext === 'webp') $iconType = 'image/webp';
            elseif ($ext === 'jpg' || $ext === 'jpeg') $iconType = 'image/jpeg';
        }

        $manifest = [
            'name'             => $appName,
            'short_name'       => mb_substr($appName, 0, 15),
            'description'      => 'Kurumsal İnsan Kaynakları, Temassız QR PDKS, Mesai ve İzin Yönetim Platformu',
            'start_url'        => url('login?source=pwa'),
            'scope'            => url(''),
            'display'          => 'standalone',
            'background_color' => '#0f172a',
            'theme_color'      => '#2563eb',
            'orientation'      => 'any',
            'lang'             => Lang::getLocale(),
            'icons'            => [
                [
                    'src'     => $iconSrc192,
                    'sizes'   => '192x192',
                    'type'    => $iconType,
                    'purpose' => 'any',
                ],
                [
                    'src'     => $iconSrc512,
                    'sizes'   => '512x512',
                    'type'    => $iconType,
                    'purpose' => 'any',
                ],
                [
                    'src'     => $iconSrc192,
                    'sizes'   => '192x192',
                    'type'    => $iconType,
                    'purpose' => 'maskable',
                ],
                [
                    'src'     => $iconSrc512,
                    'sizes'   => '512x512',
                    'type'    => $iconType,
                    'purpose' => 'maskable',
                ],
            ],
            'shortcuts' => [
                [
                    'name'        => 'PDKS / Kiosk',
                    'short_name'  => 'PDKS',
                    'description' => 'QR Kod ve Tuş Takımı ile PDKS Giriş-Çıkış Ekranı',
                    'url'         => url('attendance/qr'),
                    'icons'       => [['src' => $iconSrc192, 'sizes' => '192x192', 'type' => $iconType]],
                ],
                [
                    'name'        => 'İzin Talepleri',
                    'short_name'  => 'İzinler',
                    'description' => 'İzin Taleplerini Yönet',
                    'url'         => url('leaves'),
                    'icons'       => [['src' => $iconSrc192, 'sizes' => '192x192', 'type' => $iconType]],
                ],
                [
                    'name'        => 'Profilim',
                    'short_name'  => 'Profil',
                    'description' => 'Kişisel Profil ve Ayarlar',
                    'url'         => url('profile'),
                    'icons'       => [['src' => $iconSrc192, 'sizes' => '192x192', 'type' => $iconType]],
                ],
            ],
            'categories' => ['business', 'productivity'],
        ];

        header('Content-Type: application/manifest+json; charset=utf-8');
        header('Cache-Control: public, max-age=3600');
        echo json_encode($manifest, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }

    public function serviceWorker(): void
    {
        if (company_setting('enable_pwa', '1') !== '1') {
            http_response_code(404);
            header('Content-Type: application/javascript');
            echo '// PWA is disabled by administrator.';
            exit;
        }

        $swPath = ROOT . '/public/sw.js';
        header('Content-Type: application/javascript; charset=utf-8');
        header('Service-Worker-Allowed: ' . url(''));
        header('Cache-Control: no-cache');
        if (file_exists($swPath)) {
            readfile($swPath);
        } else {
            echo '// Service worker file not found';
        }
        exit;
    }
}
