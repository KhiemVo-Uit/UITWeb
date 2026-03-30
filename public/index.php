<?php

/**
 * Entry Point - Bootstrap file
 */

// Start session (more secure cookie defaults)
$secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
if (PHP_VERSION_ID >= 70300) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}
session_start();

// Load configuration
require_once __DIR__ . '/../config/config.php';
require_once CONFIG_PATH . '/database.php';

// Load core classes
require_once CORE_PATH . '/Router.php';
require_once CORE_PATH . '/BaseModel.php';
require_once CORE_PATH . '/BaseController.php';

// Auth helper (remember me)
require_once CORE_PATH . '/Auth.php';

// CSRF helper
require_once CORE_PATH . '/Csrf.php';

// Autoloader for models and controllers
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = APP_PATH . '/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relative_class = substr($class, $len);
    $path = str_replace('\\', '/', $relative_class);

    // Support both "Models"/"Controllers" folder names and the actual lowercase folders in this project.
    $file = $base_dir . $path . '.php';
    if (!file_exists($file)) {
        $parts = explode('/', $path);
        if (count($parts) > 1) {
            $parts[0] = strtolower($parts[0]); // Models -> models, Controllers -> controllers
            $file = $base_dir . implode('/', $parts) . '.php';
        }
    }

    if (file_exists($file)) {
        require $file;
    }
});

// Auto-login via "remember me" cookie (if present)
\Core\Auth::attemptRememberedLogin();

// Create router instance
$router = new Router();

// Define routes
// Home
$router->add('', ['controller' => 'Home', 'action' => 'index']);
$router->add('/', ['controller' => 'Home', 'action' => 'index']);

// Auth
$router->add('auth/login', ['controller' => 'Auth', 'action' => 'login']);
$router->add('auth/do-login', ['controller' => 'Auth', 'action' => 'doLogin']);
$router->add('auth/forgot-password', ['controller' => 'Auth', 'action' => 'forgotPassword']);
$router->add('auth/send-reset-link', ['controller' => 'Auth', 'action' => 'sendResetLink']);
$router->add('auth/reset-password', ['controller' => 'Auth', 'action' => 'resetPassword']);
$router->add('auth/do-reset-password', ['controller' => 'Auth', 'action' => 'doResetPassword']);
$router->add('auth/register', ['controller' => 'Auth', 'action' => 'register']);
$router->add('auth/do-register', ['controller' => 'Auth', 'action' => 'doRegister']);
$router->add('auth/logout', ['controller' => 'Auth', 'action' => 'logout']);

// Products
$router->add('products', ['controller' => 'Product', 'action' => 'index']);
$router->add('products/show/{id:\d+}', ['controller' => 'Product', 'action' => 'show']);
$router->add('products/search', ['controller' => 'Product', 'action' => 'search']);

// Reviews
$router->add('reviews/store', ['controller' => 'Review', 'action' => 'store']);
$router->add('reviews/update/{id:\d+}', ['controller' => 'Review', 'action' => 'update']);
$router->add('reviews/delete/{id:\d+}', ['controller' => 'Review', 'action' => 'delete']);
$router->add('reviews/product/{id:\d+}', ['controller' => 'Review', 'action' => 'getByProduct']);

// Cart
$router->add('cart', ['controller' => 'Cart', 'action' => 'index']);
$router->add('cart/add', ['controller' => 'Cart', 'action' => 'add']);
$router->add('cart/update', ['controller' => 'Cart', 'action' => 'update']);
$router->add('cart/remove', ['controller' => 'Cart', 'action' => 'remove']);
$router->add('cart/clear', ['controller' => 'Cart', 'action' => 'clear']);
$router->add('cart/count', ['controller' => 'Cart', 'action' => 'count']);

// Orders
$router->add('orders', ['controller' => 'Order', 'action' => 'index']);
$router->add('orders/show/{id:\d+}', ['controller' => 'Order', 'action' => 'show']);
$router->add('orders/checkout', ['controller' => 'Order', 'action' => 'checkout']);
$router->add('orders/process-checkout', ['controller' => 'Order', 'action' => 'processCheckout']);
$router->add('orders/payment-qr/{id:\d+}', ['controller' => 'Order', 'action' => 'paymentQr']);
$router->add('orders/cancel/{id:\d+}', ['controller' => 'Order', 'action' => 'cancel']);
$router->add('orders/track-order', ['controller' => 'Order', 'action' => 'trackOrder']);
$router->add('orders/search-order', ['controller' => 'Order', 'action' => 'searchOrder']);

// Payment - ZaloPay
$router->add('payment/zalopay/callback', ['controller' => 'Payment', 'action' => 'zalopay-callback']);
$router->add('payment/zalopay/return', ['controller' => 'Payment', 'action' => 'zalopay-return']);
$router->add('payment/zalopay/pay', ['controller' => 'Payment', 'action' => 'zalopay-pay']);
$router->add('payment/zalopay/status', ['controller' => 'Payment', 'action' => 'zalopay-status']);

// Admin
$router->add('admin/dashboard', ['controller' => 'Admin', 'action' => 'dashboard']);

// Admin - Products (ProductController)
$router->add('admin/products', ['controller' => 'Product', 'action' => 'products']);
$router->add('admin/products/trash', ['controller' => 'Product', 'action' => 'products-trash']);
$router->add('admin/add-product', ['controller' => 'Product', 'action' => 'addProduct']);
$router->add('admin/edit-product/{id:\d+}', ['controller' => 'Product', 'action' => 'editProduct']);
$router->add('admin/save-product', ['controller' => 'Product', 'action' => 'saveProduct']);
$router->add('admin/delete-product/{id:\d+}', ['controller' => 'Product', 'action' => 'deleteProduct']);
$router->add('admin/restore-product/{id:\d+}', ['controller' => 'Product', 'action' => 'restoreProduct']);
$router->add('admin/force-delete-product/{id:\d+}', ['controller' => 'Product', 'action' => 'forceDeleteProduct']);
$router->add('admin/update-stock', ['controller' => 'Product', 'action' => 'updateStock']);
$router->add('admin/toggle-selling', ['controller' => 'Product', 'action' => 'toggleSelling']);

// Admin - Flash Sale (ProductController)
$router->add('admin/flashsale', ['controller' => 'Product', 'action' => 'flashsale']);
$router->add('admin/flashsale/add', ['controller' => 'Product', 'action' => 'flashsale-add']);
$router->add('admin/flashsale/save', ['controller' => 'Product', 'action' => 'flashsale-save']);
$router->add('admin/flashsale/delete/{id:\d+}', ['controller' => 'Product', 'action' => 'flashsale-delete']);

// Homepage Banners
$router->add('admin/banners', ['controller' => 'Banner', 'action' => 'index']);
$router->add('admin/banners/save', ['controller' => 'Banner', 'action' => 'save']);

// Admin - Orders (AdminController)
$router->add('admin/orders', ['controller' => 'Admin', 'action' => 'orders']);
$router->add('admin/update-order-status', ['controller' => 'Admin', 'action' => 'updateOrderStatus']);
$router->add('admin/delete-order/{id:\d+}', ['controller' => 'Admin', 'action' => 'deleteOrder']);

// Admin - Users (UserController)
$router->add('admin/users', ['controller' => 'User', 'action' => 'users']);
$router->add('admin/add-user', ['controller' => 'User', 'action' => 'addUser']);
$router->add('admin/edit-user/{id:\d+}', ['controller' => 'User', 'action' => 'editUser']);
$router->add('admin/save-user', ['controller' => 'User', 'action' => 'saveUser']);
$router->add('admin/delete-user/{id:\d+}', ['controller' => 'User', 'action' => 'deleteUser']);

// Customer - Profile (UserController)
$router->add('user/profile', ['controller' => 'User', 'action' => 'profile']);
$router->add('user/update-profile', ['controller' => 'User', 'action' => 'updateProfile']);
$router->add('user/change-password', ['controller' => 'User', 'action' => 'changePassword']);

// Customer - Avatar & Shipping Addresses (UserController)
$router->add('user/upload-avatar', ['controller' => 'User', 'action' => 'uploadAvatar']);
$router->add('user/addresses/create', ['controller' => 'User', 'action' => 'createAddress']);
$router->add('user/addresses/update', ['controller' => 'User', 'action' => 'updateAddress']);
$router->add('user/addresses/delete', ['controller' => 'User', 'action' => 'deleteAddress']);
$router->add('user/addresses/set-default', ['controller' => 'User', 'action' => 'setDefaultAddress']);

// Get URL path
$requestUri = $_SERVER['REQUEST_URI'];

// Remove base path if running in subdirectory
$basePath = parse_url(BASE_URL, PHP_URL_PATH) ?? '';
$url = parse_url($requestUri, PHP_URL_PATH);

// Remove base path from URL
if ($basePath && strpos($url, $basePath) === 0) {
    $url = substr($url, strlen($basePath));
}

$url = trim($url, '/');

// Dispatch router
try {
    $router->dispatch($url);
} catch (Exception $e) {
    // Error handling
    http_response_code($e->getCode() ?: 500);

    // Check if this is an AJAX request - if so return JSON
    $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest';
    
    // Check if URL starts with API endpoints (without leading slash)
    $isApiUrl = (strpos($url, 'cart/') === 0 || strpos($url, 'reviews/') === 0 || 
                 strpos($url, 'payment/') === 0 || strpos($url, 'admin/') === 0 ||
                 strpos($url, 'user/upload-avatar') === 0 || strpos($url, 'user/addresses/') === 0);
    
    if ($isAjax || $isApiUrl) {
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'message' => $e->getMessage()
        ]);
    } else {
        echo '<!DOCTYPE html>
        <html lang="vi">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Error</title>
            <style>
                body { font-family: Arial, sans-serif; padding: 50px; text-align: center; }
                h1 { color: #e74c3c; }
                p { color: #7f8c8d; }
                a { color: #3498db; text-decoration: none; }
            </style>
        </head>
        <body>
            <h1>Oops! Something went wrong</h1>
            <p>' . htmlspecialchars($e->getMessage()) . '</p>
            <a href="' . BASE_URL . '/">Go back to home</a>
        </body>
        </html>';
    }
}
