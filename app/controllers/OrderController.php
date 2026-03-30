<?php

namespace App\Controllers;

require_once CORE_PATH . '/BaseController.php';
require_once CORE_PATH . '/Validator.php';
require_once CORE_PATH . '/ZaloPayService.php';
require_once APP_PATH . '/models/Order.php';
require_once APP_PATH . '/models/Cart.php';
require_once APP_PATH . '/models/User.php';
require_once APP_PATH . '/models/UserAddress.php';
require_once APP_PATH . '/models/Product.php';

use App\Models\Order;
use App\Models\Cart;
use App\Models\User;
use App\Models\Product;
use App\Models\UserAddress;

/**
 * Order Controller
 */
class OrderController extends \BaseController
{
    private $orderModel;
    private $cartModel;
    private $userModel;
    private $productModel;
    private $addressModel;
/**
 * Khởi tạo controller: gọi parent constructor và chuẩn bị các model/dịch vụ cần dùng.
 */
public function __construct($route_params)
    {
        parent::__construct($route_params);
        $this->orderModel = new Order();
        $this->cartModel = new Cart();
        $this->userModel = new User();
        $this->productModel = new Product();
        $this->addressModel = new UserAddress();
}

    /**
     * Hook chạy trước action: thường dùng để kiểm tra đăng nhập/quyền (admin/customer).
     */
    protected function before()
    {
        $action = $this->route_params['action'];

        // CHỈ cho guest tra cứu/xem đơn (nếu bạn muốn giữ)
        $guestActions = ['show', 'trackOrder', 'searchOrder'];

        if (!in_array($action, $guestActions)) {
            $this->requireAuth();
        }
    }

    /**
     * Verify order ownership
     */
    private function verifyOrderOwnership($orderId)
    {
        $order = $this->orderModel->find($orderId);

        if (!$order) {
            $this->setFlash('error', 'Đơn hàng không tồn tại');
            $this->redirect(isset($_SESSION['user_id']) ? (BASE_URL . '/orders') : (BASE_URL . '/orders/track-order'));
        }

        $isLoggedIn = isset($_SESSION['user_id']);

        // 1) Đơn guest (user_id NULL) => cho xem luôn
        if (($order['user_id'] ?? null) === null) {
            return $order;
        }

        // 2) Nếu đã đăng nhập => check chủ đơn hoặc admin
        if ($isLoggedIn) {
            $role = $_SESSION['user']['role'] ?? '';
            $isAdmin = ($role === 'admin');

            if (!$isAdmin && (int) $order['user_id'] !== (int) $_SESSION['user_id']) {
                $this->setFlash('error', 'Bạn không có quyền truy cập đơn hàng này');
                $this->redirect(BASE_URL . '/orders');
            }
            return $order;
        }

        // 3) Nếu CHƯA đăng nhập: chỉ cho xem khi vừa tra cứu đơn (SĐT khớp) trong 15 phút
        $track = $_SESSION['order_track'] ?? null;
        $trackOk = is_array($track)
            && (string) ($track['order_id'] ?? '') === (string) $orderId
            && (string) ($track['phone'] ?? '') !== ''
            && (int) ($track['expires'] ?? 0) >= time();

        if ($trackOk && (string) $order['phone'] === (string) $track['phone']) {
            return $order;
        }

        $this->setFlash('error', 'Bạn không có quyền truy cập đơn hàng này');
        $this->redirect(BASE_URL . '/orders/track-order');
    }


    /**
     * List user orders
     */
    public function indexAction()
    {
        $userId = $_SESSION['user_id'];
        $orders = $this->orderModel->getOrdersByUser($userId);

        $this->view('orders/index', ['orders' => $orders]);
    }

    /**
     * Hiển thị chi tiết 1 đơn hàng
     */
    public function showAction()
    {
        $id = $this->route_params['id'] ?? null;

        if (!$id) {
            $this->redirect(BASE_URL . '/orders');
        }

        $this->verifyOrderOwnership($id);

        $order = $this->orderModel->getOrderWithItems($id);

        $this->view('orders/show', ['order' => $order]);
    }

    /**
     * Hiển thị trang checkout
     */
    public function checkoutAction()
    {
        if ($this->isAuthenticated()) {
            $userId = $_SESSION['user_id'];
            $cartItems = $this->cartModel->getCartItems($userId);
            $cartTotal = $this->cartModel->getCartTotal($userId);
            $user = $this->userModel->find($userId);

            // Address book (for selecting shipping address)
            $userAddresses = $this->addressModel->getByUser((int)$userId);
            $defaultAddress = $this->addressModel->getDefaultByUser((int)$userId);
        } else {
            $cartItems = [];
            $cartTotal = 0;
            $sessionCart = $_SESSION['cart'] ?? [];

            foreach ($sessionCart as $productId => $quantity) {
                $product = $this->productModel->find($productId);
                if ($product) {
                    $subtotal = $product['price'] * $quantity;
                    $cartItems[] = [
                        'product_id' => $productId,
                        'name' => $product['name'],
                        'price' => $product['price'],
                        'quantity' => $quantity,
                        'subtotal' => $subtotal
                    ];
                    $cartTotal += $subtotal;
                }
            }
            $user = null;
            $userAddresses = [];
            $defaultAddress = null;
        }

        if (empty($cartItems)) {
            $this->setFlash('error', 'Giỏ hàng trống');
            $this->redirect(BASE_URL . '/cart');
        }

        $this->view('orders/checkout', [
            'cartItems' => $cartItems,
            'cartTotal' => $cartTotal,
            'user' => $user,
            'userAddresses' => $userAddresses,
            'defaultAddress' => $defaultAddress
        ]);
    }

    /**
     * Process checkout
     */
    public function processCheckoutAction()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/orders/checkout');
        }


        $this->verifyCsrf();
        $shippingAddress = $this->getPost('shipping_address');
        $note = $this->getPost('note');
        $paymentMethod = $this->getPost('payment_method', 'cod');

        // allow: cod, zalopay, bank_transfer
        $paymentMethod = in_array($paymentMethod, ['cod', 'zalopay', 'bank_transfer'], true) ? $paymentMethod : 'cod';

        // Kiểm tra dữ liệu đầu vào (validate)
        $validator = new \Validator($_POST);
        $validator->required('shipping_address', 'Địa chỉ giao hàng không được để trống');

        if (!$this->isAuthenticated()) {
            $validator->required('phone', 'Số điện thoại không được để trống')
                ->required('gender', 'Giới tính không được để trống');
        }

        if ($validator->fails()) {
            $this->setFlash('error', $validator->getErrors()[0]);
            $this->redirect(BASE_URL . '/orders/checkout');
        }

        try {
            $userId = null;
            $phone = null;
            $gender = null;

            if ($this->isAuthenticated()) {
                $userId = $_SESSION['user_id'];
                $user = $this->userModel->find($userId);
                $phone = $user['phone'];
                // Get gender from user if exists, otherwise from form
                $gender = $this->getPost('gender') ?? null;
            } else {
                // Guest checkout - no user creation
                $phone = $this->getPost('phone');
                $gender = $this->getPost('gender');
                $userId = null;
            }

            // Get cart items
            if ($this->isAuthenticated()) {
                $cartItems = $this->cartModel->getCartItems($_SESSION['user_id']);
            } else {
                // Get from session cart
                $cartItems = [];
                $sessionCart = $_SESSION['cart'] ?? [];

                foreach ($sessionCart as $productId => $quantity) {
                    $product = $this->productModel->find($productId);
                    if ($product) {
                        $subtotal = $product['price'] * $quantity;
                        $cartItems[] = [
                            'product_id' => $productId,
                            'name' => $product['name'],
                            'price' => $product['price'],
                            'quantity' => $quantity,
                            'subtotal' => $subtotal
                        ];
                    }
                }
            }

            if (empty($cartItems)) {
                $this->setFlash('error', 'Giỏ hàng trống');
                $this->redirect(BASE_URL . '/cart');
            }

            // Create order with phone and gender
            $orderId = $this->orderModel->createOrderFromCart(
                $userId,
                $cartItems,
                $phone,
                $gender,
                $shippingAddress,
                $note,
                $paymentMethod
            );

            // Payment handling
            $paymentMethod = in_array($paymentMethod, ['cod', 'zalopay', 'bank_transfer'], true) ? $paymentMethod : 'cod';

            if ($paymentMethod === 'bank_transfer') {
                // Xoá toàn bộ giỏ hàng
                if ($this->isAuthenticated()) {
                    $this->cartModel->clearCart($_SESSION['user_id']);
                } else {
                    unset($_SESSION['cart']);
                }
                $this->redirect(BASE_URL . '/orders/payment-qr/' . $orderId);
            }

            if ($paymentMethod === 'zalopay') {
                // Tạo đơn ZaloPay và redirect user sang trang thanh toán

                // Tính amount (VNĐ) - làm tròn về int
                $amount = 0;
                $itemsForZlp = [];
                foreach ($cartItems as $it) {
                    $amount += (int) round($it['subtotal']);
                    $itemsForZlp[] = [
                        'itemid' => (string) $it['product_id'],
                        'itemname' => $it['name'],
                        'itemprice' => (int) round($it['price']),
                        'itemquantity' => (int) $it['quantity']
                    ];
                }

                $appTime = (int) round(microtime(true) * 1000);
                $appTransId = date('ymd') . '_' . $orderId . '_' . $appTime;

                $callbackUrl = BASE_URL . '/payment/zalopay/callback';
                $returnUrl = BASE_URL . '/payment/zalopay/return?order_id=' . $orderId;

                $description = 'Thanh toán đơn hàng #' . $orderId;

                $zlpResp = \ZaloPayService::createOrder([
                    'app_trans_id' => $appTransId,
                    'app_time' => $appTime,
                    'amount' => $amount,
                    'description' => $description,
                    'items' => $itemsForZlp,
                    'callback_url' => $callbackUrl,
                    'return_url' => $returnUrl,
                ]);

                // lưu thông tin payment vào DB (nếu có cột). Nếu DB chưa migrate thì bỏ qua.
                try {
                    $this->orderModel->savePaymentCreateResponse((int) $orderId, 'zalopay', 'zalopay', $appTransId, $zlpResp);
                } catch (\Exception $ignored) {
                }

                $returnCode = (int) ($zlpResp['return_code'] ?? -999);
                if ($returnCode === 1) {
                    // Xoá toàn bộ giỏ hàng sau khi tạo link thanh toán thành công
                    if ($this->isAuthenticated()) {
                        $this->cartModel->clearCart($_SESSION['user_id']);
                    } else {
                        unset($_SESSION['cart']);
                    }
                    // Lưu response vào session để trang hiển thị QR (trong trường hợp DB chưa migrate cột payment_raw)
                    if (!isset($_SESSION['zalopay_pay'])) {
                        $_SESSION['zalopay_pay'] = [];
                    }
                    $_SESSION['zalopay_pay'][$orderId] = [
                        'saved_at' => time(),
                        'resp' => $zlpResp,
                    ];

                    // Chuyển qua trang nội bộ để hiển thị QR + bộ đếm 15 phút
                    $this->redirect(BASE_URL . '/payment/zalopay/pay?order_id=' . $orderId);
                }

                // Tạo ZaloPay thất bại => hủy đơn để trả lại tồn kho, giữ giỏ hàng để user thử lại
                try {
                    $this->orderModel->cancelOrder((int) $orderId);
                } catch (\Exception $ignored) {
                }

                $msg = $zlpResp['return_message'] ?? ($zlpResp['message'] ?? 'Không tạo được thanh toán ZaloPay');
                $this->setFlash('error', 'Thanh toán ZaloPay thất bại: ' . $msg);
                $this->redirect(BASE_URL . '/orders/checkout');
            }

            // COD: clear cart và hoàn tất
            if ($this->isAuthenticated()) {
                $this->cartModel->clearCart($_SESSION['user_id']);
            } else {
                unset($_SESSION['cart']);
            }

            $this->setFlash('success', 'Đặt hàng thành công!');
            $this->redirect(BASE_URL . '/orders/show/' . $orderId);

        } catch (\mysqli_sql_exception $e) {
            $message = defined('APP_DEBUG') && APP_DEBUG ? $e->getMessage() : 'Lỗi cơ sở dữ liệu';
            $this->setFlash('error', 'Có lỗi xảy ra: ' . $message);
            $this->redirect(BASE_URL . '/orders/checkout');
        } catch (\Exception $e) {
            $this->setFlash('error', 'Có lỗi xảy ra: ' . $e->getMessage());
            $this->redirect(BASE_URL . '/orders/checkout');
        }
    }

    /**
     * Hiển thị trang thanh toán QR (chuyển khoản)
     */
    public function paymentQrAction()
    {
        $id = $this->route_params['id'] ?? null;

        if (!$id) {
            $this->redirect(BASE_URL . '/orders');
        }

        $order = $this->orderModel->find((int)$id);

        if (!$order) {
            $this->setFlash('error', 'Đơn hàng không tồn tại');
            $this->redirect(BASE_URL . '/');
        }

        // Nếu không đăng nhập thì vẫn cho xem (guest checkout), miễn là user vừa tạo hoặc có session track.
        // Khi cần chặt chẽ hơn, có thể bổ sung verifyOrderOwnership ở đây.
        $this->view('orders/payment-qr', ['order' => $order]);
    }

    /**
     * Cancel order
     */
    public function cancelAction()
    {
        $id = $this->route_params['id'] ?? null;

        if (!$id) {
            $this->redirect(BASE_URL . '/orders');
        }

        $this->verifyOrderOwnership($id);

        try {
            $this->orderModel->cancelOrder($id);
            $this->setFlash('success', 'Đã hủy đơn hàng');

        } catch (\mysqli_sql_exception $e) {
            $message = defined('APP_DEBUG') && APP_DEBUG ? $e->getMessage() : 'Lỗi cơ sở dữ liệu';
            $this->setFlash('error', 'Có lỗi xảy ra: ' . $message);
        } catch (\Exception $e) {
            $this->setFlash('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }

        $this->redirect(BASE_URL . '/orders/show/' . $id);
    }

    /**
     * Track order page for guest
     */
    public function trackOrderAction()
    {
        $this->view('orders/track-order');
    }

    /**
     * Search order by phone and order ID
     */
    public function searchOrderAction()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/orders/track-order');
        }


        $this->verifyCsrf();
        $phone = $this->getPost('phone');
        $orderId = $this->getPost('order_id');

        // Kiểm tra dữ liệu đầu vào (validate)
        $validator = new \Validator($_POST);
        $validator->required('phone', 'Vui lòng nhập số điện thoại')
            ->required('order_id', 'Vui lòng nhập mã đơn hàng');

        if ($validator->fails()) {
            $this->setFlash('error', $validator->getErrors()[0]);
            $this->redirect(BASE_URL . '/orders/track-order');
        }

        try {
            // Find order by ID and phone
            $order = $this->orderModel->find($orderId);

            if (!$order || $order['phone'] !== $phone) {
                $this->setFlash('error', 'Không tìm thấy đơn hàng. Vui lòng kiểm tra lại mã đơn hàng và số điện thoại.');
                $this->redirect(BASE_URL . '/orders/track-order');
            }
            // Lưu thông tin tra cứu vào session (hết hạn sau 15 phút)
            $_SESSION['order_track'] = [
                'order_id' => (string) $orderId,
                'phone' => (string) $phone,
                'expires' => time() + 15 * 60
            ];
            // Redirect to order detail
            $this->redirect(BASE_URL . '/orders/show/' . $orderId);

        } catch (\Exception $e) {
            $this->setFlash('error', 'Có lỗi xảy ra: ' . $e->getMessage());
            $this->redirect(BASE_URL . '/orders/track-order');
        }
    }
}