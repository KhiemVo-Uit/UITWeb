<?php

/**
 * Application Configuration
 */

// =====================
// Base URL (tự động)
// =====================
// Tự dựng BASE_URL dựa trên request hiện tại.
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';

$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$scriptDir = rtrim(str_replace('\\', '/', dirname($scriptName)), '/'); // vd: /source/public
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
$requestPath = rtrim(str_replace('\\', '/', $requestPath), '/');

// Nếu người dùng đang truy cập trực tiếp vào /public thì basePath = /.../public
// Ngược lại (đã rewrite/hide /public) thì basePath = /... (thư mục cha của /public)
$basePath = '';
if ($scriptDir !== '' && strpos($requestPath . '/', $scriptDir . '/') === 0) {
    $basePath = $scriptDir;
} else {
    $basePath = rtrim(dirname($scriptDir), '/');
    if ($basePath === '.' || $basePath === '/') {
        $basePath = '';
    }
}

/*
 * BASE_URL: URL entry hiện tại (có thể có /public khi chạy trực tiếp)
 * APP_URL: URL gốc của project (luôn bỏ /public nếu có) - dùng cho ảnh lưu ở /images/... 
 */
$appBasePath = preg_replace('#/public$#', '', $basePath);
$appBasePath = rtrim($appBasePath, '/');
if ($appBasePath === '.' || $appBasePath === '/') {
    $appBasePath = '';
}

define('APP_URL', $scheme . '://' . $host . $appBasePath);
define('BASE_URL', $scheme . '://' . $host . $basePath);

// Cookie path (for apps running in subfolder). Example: /source/
define('COOKIE_PATH', ($appBasePath === '' ? '/' : $appBasePath . '/'));

// Remember-me / Forgot-password settings
define('REMEMBER_ME_COOKIE', 'remember_me');
define('REMEMBER_ME_DAYS', 30);
define('PASSWORD_RESET_EXPIRY_MINUTES', 30);

// Mail (demo). You can change these to match your domain.
define('MAIL_FROM_ADDRESS', 'no-reply@localhost');
define('MAIL_FROM_NAME', 'Shop Online');

// Bật/tắt debug (dùng trong vài controller)
define('APP_DEBUG', true);

// Application paths
define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . '/app');
define('CONFIG_PATH', ROOT_PATH . '/config');
define('CORE_PATH', ROOT_PATH . '/core');
define('PUBLIC_PATH', ROOT_PATH . '/public');

// Session configuration
define('SESSION_NAME', 'shop_session');
define('SESSION_LIFETIME', 3600); // 1 hour

// Pagination
define('ITEMS_PER_PAGE', 10);

// Date format
define('DATE_FORMAT', 'Y-m-d H:i:s');

// Error reporting
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Timezone
date_default_timezone_set('Asia/Ho_Chi_Minh');

// =====================
// Flash Sale (home page)
// =====================
// Countdown will count down to the next occurrence of this time (daily).
// Format: HH:MM:SS (24h)
define('FLASH_SALE_END_TIME', '23:59:59');

// =====================
// Helpers: Asset/Image URL
// =====================
// Dùng để hiển thị ảnh offline (ví dụ lưu trong /images/products)
// - Nếu DB lưu full URL (http/https) => giữ nguyên
// - Nếu DB lưu path tương đối (images/products/xxx.jpg) => tự ghép BASE_URL
// - Nếu DB chỉ lưu filename (xxx.jpg) => mặc định nằm trong images/products/

if (!function_exists('is_external_url')) {
    function is_external_url(string $url): bool
    {
        return (bool) preg_match('#^(https?:)?//#i', $url);
    }
}

if (!function_exists('asset_url')) {
    function asset_url(string $path): string
    {
        // data URI hoặc URL ngoài
        if ($path === '' || is_external_url($path) || strpos($path, 'data:') === 0) {
            return $path;
        }

        $path = str_replace('\\', '/', $path);
        return BASE_URL . '/' . ltrim($path, '/');
    }
}

if (!function_exists('product_image_url')) {
    function product_image_url(string $imageUrl): string
    {
        $imageUrl = trim($imageUrl);
        if ($imageUrl === '')
            return '';

        // URL ngoài / data URI
        if (is_external_url($imageUrl) || strpos($imageUrl, 'data:') === 0) {
            return $imageUrl;
        }

        // Nếu DB lỡ lưu đường dẫn file hệ thống Windows (vd: C:\xampp\htdocs\source\images\products\a.jpg)
        // => lấy filename để map về /images/products/
        if (preg_match('#^[A-Za-z]:/#', str_replace('\\\\', '/', $imageUrl))) {
            $norm = str_replace('\\\\', '/', $imageUrl);
            $filename = basename($norm);
            return APP_URL . '/images/products/' . $filename;
        }

        // Chuẩn hoá slash
        $imageUrl = str_replace('\\', '/', $imageUrl);
        $imageUrl = ltrim($imageUrl, '/');

        // Nếu DB chỉ lưu filename => mặc định nằm trong images/products/
        if (strpos($imageUrl, '/') === false) {
            $imageUrl = 'images/products/' . $imageUrl;
        }

        // Nếu DB lưu kiểu "products/xxx.jpg" => map sang "images/products/xxx.jpg"
        if (preg_match('#^products/#i', $imageUrl)) {
            $imageUrl = 'images/' . $imageUrl;
        }

        // Nếu DB lưu kiểu "product/xxx.jpg" => map sang "images/products/xxx.jpg"
        if (preg_match('#^product/#i', $imageUrl)) {
            $imageUrl = preg_replace('#^product/#i', 'images/products/', $imageUrl);
        }

        // Ảnh sản phẩm nằm ở thư mục /images (nằm ngang cấp với /public)
        return APP_URL . '/' . $imageUrl;
    }
}

// Banner trang chủ
// - Nếu DB lưu URL ngoài => giữ nguyên
// - Nếu DB chỉ lưu filename => map vào /images/banner/
if (!function_exists('banner_image_url')) {
    function banner_image_url(string $imageUrl): string
    {
        $imageUrl = trim($imageUrl);
        if ($imageUrl === '') {
            return '';
        }

        // URL ngoài / data URI
        if (is_external_url($imageUrl) || strpos($imageUrl, 'data:') === 0) {
            return $imageUrl;
        }

        $imageUrl = str_replace('\\', '/', $imageUrl);
        $imageUrl = ltrim($imageUrl, '/');

        // Chuẩn hoá prefix nếu DB lỡ lưu "banner/xxx" hoặc "banners/xxx"
        if (preg_match('#^banners?/#i', $imageUrl)) {
            $imageUrl = 'images/' . $imageUrl; // => images/banner/...
        }

        // Nếu DB chỉ lưu filename => mặc định nằm trong images/banner/
        if (strpos($imageUrl, '/') === false) {
            $imageUrl = 'images/banner/' . $imageUrl;
        }

        // Fallback cho các tên file seed/typo hay gặp: banner <-> baner, side <-> slide
        $candidates = [$imageUrl];
        if (preg_match('#^images/banner/([^/]+)$#i', $imageUrl, $m)) {
            $file = $m[1];
            $candidates[] = 'images/banner/' . preg_replace('#^banner#i', 'baner', $file);
            $candidates[] = 'images/banner/' . preg_replace('#^baner#i', 'banner', $file);
            $candidates[] = 'images/banner/' . preg_replace('#^side#i', 'slide', $file);
            $candidates[] = 'images/banner/' . preg_replace('#^slide#i', 'side', $file);
        }

        $final = $imageUrl;
        foreach ($candidates as $cand) {
            $path = ROOT_PATH . '/' . $cand;
            if (file_exists($path)) {
                $final = $cand;
                break;
            }
        }

        // Banner nằm ở thư mục /images (ngang cấp với /public)
        return APP_URL . '/' . $final;
    }
}

// =====================
// ZaloPay
// =====================
$zlpConfig = CONFIG_PATH . '/zalopay.php';
if (file_exists($zlpConfig)) {
    require_once $zlpConfig;
}
