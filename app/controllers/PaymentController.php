<?php

namespace App\Controllers;

require_once CORE_PATH . '/BaseController.php';
require_once APP_PATH . '/models/Order.php';
require_once CORE_PATH . '/ZaloPayService.php';

use App\Models\Order;

/**
 * Payment Controller
 */
class PaymentController extends \BaseController
{
    private $orderModel;

    /**
     * Khởi tạo controller: gọi parent constructor và chuẩn bị các model/dịch vụ cần dùng.
     */
    public function __construct($route_params)
    {
        parent::__construct($route_params);
        $this->orderModel = new Order();
    }

    // Callback/return không yêu cầu đăng nhập
    /**
     * Hook chạy trước action: thường dùng để kiểm tra đăng nhập/quyền (admin/customer).
     */
    protected function before()
    {
        return true;
    }

    /**
     * ZaloPay server-to-server callback
     * URL: /payment/zalopay/callback
     */
    public function zalopayCallbackAction()
    {
        $rawBody = file_get_contents('php://input');
        $body = json_decode($rawBody, true);

        if (!is_array($body)) {
            // Trả 200 để tránh ZaloPay retry liên tục do lỗi parse JSON
            return $this->json(['return_code' => 1, 'return_message' => 'OK']);
        }

        $verify = \ZaloPayService::verifyCallback($body);
        if (!$verify['ok']) {
            // Trả 200 để tránh retry dồn dập khi verify fail (đặc biệt môi trường local)
            return $this->json(['return_code' => 1, 'return_message' => 'OK']);
        }

        $appTransId = (string) ($verify['app_trans_id'] ?? '');
        $returnCode = (int) ($verify['return_code'] ?? -1);

        // Tìm order theo payment_trans_id (app_trans_id)
        try {
            $order = $this->orderModel->findByPaymentTransId($appTransId);
        } catch (\Exception $e) {
            // Nếu DB chưa migrate cột payment_trans_id, vẫn trả OK để không retry
            return $this->json(['return_code' => 1, 'return_message' => 'OK']);
        }

        if ($order) {
            // Lưu log callback
            try {
                $this->orderModel->savePaymentCallback((int) $order['id'], $verify['data'] ?? []);
            } catch (\Exception $ignored) {
            }

            // Thành công thường là 1 (một số case có thể là 0)
            if ($returnCode === 1 || $returnCode === 0) {
                try {
                    $this->orderModel->updateStatus((int) $order['id'], 'paid');
                } catch (\Exception $ignored) {
                }
            }
        }

        return $this->json(['return_code' => 1, 'return_message' => 'OK']);
    }

    /**
     * ZaloPay redirect return (user browser)
     * URL: /payment/zalopay/return?... (có thể kèm order_id)
     */
    public function zalopayReturnAction()
    {
        $orderId = (int) ($this->getQuery('order_id') ?? 0);
        $mock = (int) ($this->getQuery('mock') ?? 0);
        $status = (string) ($this->getQuery('status') ?? '');
        $appTransId = (string) ($this->getQuery('app_trans_id') ?? '');

        // ===== MOCK MODE: test chơi chơi không cần KEY/callback =====
        if ($mock === 1) {
            if ($status === 'success') {
                // Ưu tiên update theo order_id nếu có
                if ($orderId > 0) {
                    try {
                        $this->orderModel->updateStatus($orderId, 'paid');
                        $this->setFlash('success', 'MOCK: Thanh toán ZaloPay giả lập thành công. Đơn hàng đã chuyển sang PAID.');
                        $this->redirect(BASE_URL . '/orders/show/' . $orderId);
                    } catch (\Exception $e) {
                        $this->setFlash('error', 'MOCK: Không thể cập nhật trạng thái đơn (có thể DB chưa migrate).');
                        $this->redirect(BASE_URL . '/orders/show/' . $orderId);
                    }
                }

                // Nếu return_url không có order_id thì thử tìm theo app_trans_id (payment_trans_id)
                if ($appTransId !== '') {
                    try {
                        $order = $this->orderModel->findByPaymentTransId($appTransId);
                        if ($order) {
                            $oid = (int) $order['id'];
                            try {
                                $this->orderModel->updateStatus($oid, 'paid');
                            } catch (\Exception $ignored) {
                            }

                            $this->setFlash('success', 'MOCK: Thanh toán giả lập thành công. Đơn hàng đã chuyển sang PAID.');
                            $this->redirect(BASE_URL . '/orders/show/' . $oid);
                        }
                    } catch (\Exception $ignored) {
                    }
                }

                // Không xác định được đơn
                $this->setFlash('success', 'MOCK: Đã quay lại từ ZaloPay (giả lập). Nhưng không xác định được đơn hàng để cập nhật.');
                $this->redirect(BASE_URL . '/');
            } else {
                // Mock fail/cancel
                if ($orderId > 0) {
                    $this->setFlash('error', 'MOCK: Thanh toán giả lập thất bại/đã hủy.');
                    $this->redirect(BASE_URL . '/orders/show/' . $orderId);
                }
                $this->setFlash('error', 'MOCK: Thanh toán giả lập thất bại/đã hủy.');
                $this->redirect(BASE_URL . '/');
            }
        }

        // ===== REAL MODE: không tin hoàn toàn vào query, trạng thái chuẩn do callback update =====
        if ($orderId > 0) {
            $this->setFlash('success', 'Đã quay lại từ ZaloPay. Nếu bạn đã thanh toán, hệ thống sẽ cập nhật trạng thái trong giây lát.');
            $this->redirect(BASE_URL . '/orders/show/' . $orderId);
        }

        $this->setFlash('success', 'Đã quay lại từ ZaloPay.');
        $this->redirect(BASE_URL . '/');
    }

/**
 * Trang hiển thị QR + bộ đếm thời gian để thanh toán ZaloPay
 * URL: /payment/zalopay/pay?order_id=123
 */
public function zalopayPayAction()
{
    $orderId = (int) ($this->getQuery('order_id') ?? 0);
    if ($orderId <= 0) {
        $this->setFlash('error', 'Thiếu mã đơn hàng để thanh toán.');
        $this->redirect(BASE_URL . '/orders/checkout');
    }

    // Lấy order
    $order = null;
    try {
        $order = $this->orderModel->getOrderWithItems($orderId);
    } catch (\Exception $ignored) {
    }

    if (!$order) {
        $this->setFlash('error', 'Không tìm thấy đơn hàng.');
        $this->redirect(BASE_URL . '/');
    }

    // Lấy order_url từ DB (payment_raw) hoặc từ session fallback
    $orderUrl = '';
    $appTransId = $order['payment_trans_id'] ?? '';

    $raw = $order['payment_raw'] ?? '';
    if ($raw) {
        $parsed = json_decode($raw, true);
        if (is_array($parsed)) {
            $orderUrl = (string) ($parsed['order_url'] ?? '');
            $appTransId = (string) ($parsed['app_trans_id'] ?? $appTransId);
        }
    }

    // Fallback: session (khi DB chưa migrate)
    if ($orderUrl === '' && isset($_SESSION['zalopay_pay'][$orderId]['resp']) && is_array($_SESSION['zalopay_pay'][$orderId]['resp'])) {
        $sessResp = $_SESSION['zalopay_pay'][$orderId]['resp'];
        $orderUrl = (string) ($sessResp['order_url'] ?? '');
        $appTransId = (string) ($sessResp['app_trans_id'] ?? $appTransId);
    }

    if ($orderUrl === '') {
        $this->setFlash('error', 'Chưa tạo được link thanh toán ZaloPay (không có order_url). Vui lòng đặt hàng lại.');
        $this->redirect(BASE_URL . '/orders/show/' . $orderId);
    }

    // Set expire 15 phút (lưu trong session để refresh không reset)
    if (!isset($_SESSION['zalopay_expire'])) { $_SESSION['zalopay_expire'] = []; }
    if (!isset($_SESSION['zalopay_expire'][$orderId])) {
        $_SESSION['zalopay_expire'][$orderId] = time() + 15 * 60;
    }

    $expireTs = (int) $_SESSION['zalopay_expire'][$orderId];
    $serverNow = time();

    $this->view('payment/zalopay', [
        'order' => $order,
        'orderUrl' => $orderUrl,
        'appTransId' => $appTransId,
        'expireTs' => $expireTs,
        'serverNow' => $serverNow,
    ]);
}

/**
 * API nhỏ để client poll trạng thái đơn (pending/paid/cancelled)
 * URL: /payment/zalopay/status?order_id=123
 */
public function zalopayStatusAction()
{
    $orderId = (int) ($this->getQuery('order_id') ?? 0);
    if ($orderId <= 0) {
        return $this->json(['ok' => false, 'message' => 'missing order_id'], 400);
    }

    try {
        $order = $this->orderModel->find($orderId);
        if (!$order) {
            return $this->json(['ok' => false, 'message' => 'not found'], 404);
        }

        return $this->json([
            'ok' => true,
            'order_id' => (int) $order['id'],
            'status' => (string) ($order['status'] ?? 'pending'),
        ]);
    } catch (\Exception $e) {
        return $this->json(['ok' => false, 'message' => 'server error'], 500);
    }
}

}