<?php

namespace App\Controllers;

require_once CORE_PATH . '/BaseController.php';
require_once CORE_PATH . '/Validator.php';
require_once APP_PATH . '/models/Product.php';
require_once APP_PATH . '/models/Order.php';
require_once APP_PATH . '/models/User.php';

use App\Models\Product;
use App\Models\Order;
use App\Models\User;

/**
 * AdminController: quản trị dashboard và đơn hàng
 */
class AdminController extends \BaseController
{
    private $productModel;
    private $orderModel;
    private $userModel;

    /**
     * Khởi tạo controller: gọi parent constructor và chuẩn bị các model/dịch vụ cần dùng.
     */
    public function __construct($route_params)
    {
        parent::__construct($route_params);
        // Keep all models for dashboard stats
        $this->productModel = new Product();
        $this->orderModel = new Order();
        $this->userModel = new User();
    }

    /**
     * Hook chạy trước action: thường dùng để kiểm tra đăng nhập/quyền (admin/customer).
     */
    protected function before()
    {
        $this->requireAdmin();
    }

    // ==================== CÁC HÀM HỖ TRỢ (helper) ====================

    /**
     * Helper: validate và redirect nếu có lỗi
     */
    private function validateOrRedirect($validator, $redirectUrl)
    {
        if ($validator->fails()) {
            $_SESSION['errors'] = $validator->getErrors();
            $_SESSION['old'] = $_POST;
            unset($_SESSION['old']['password']);
            $this->redirect($redirectUrl);
        }
    }

    /**
     * Helper: thực thi thao tác DB có try/catch để xử lý lỗi thống nhất
     */
    private function handleDatabaseOperation($operation, $successMessage, $redirectUrl)
    {
        try {
            $operation();
            $this->setFlash('success', $successMessage);
            $this->redirect($redirectUrl);

        } catch (\mysqli_sql_exception $e) {
            $message = APP_DEBUG ? 'Lỗi database: ' . $e->getMessage() : 'Có lỗi xảy ra. Vui lòng thử lại.';
            $this->setFlash('error', $message);

        } catch (\Exception $e) {
            $this->setFlash('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    /**
     * Helper: tìm bản ghi theo id, không có thì redirect
     */
    private function findOrRedirect($model, $id, $resourceName, $redirectUrl)
    {
        if (!$id) {
            $this->setFlash('error', "ID $resourceName không hợp lệ");
            $this->redirect($redirectUrl);
        }

        $resource = $model->find($id);
        if (!$resource) {
            $this->setFlash('error', "$resourceName không tồn tại");
            $this->redirect($redirectUrl);
        }

        return $resource;
    }

    // ==================== DASHBOARD / TỔNG QUAN ====================

    /**
     * Dashboard admin
     */
    public function dashboardAction()
    {
        // Tổng quan
        $totalProducts = method_exists($this->productModel, 'countNonDeleted')
            ? $this->productModel->countNonDeleted()
            : $this->productModel->count();

        $totalOrders = $this->orderModel->count();
        $pendingOrders = $this->orderModel->count('status = ?', ['pending']);

        // Chỉ đếm khách hàng (không tính admin/nhân viên)
        $totalUsers = $this->userModel->count('role = ?', ['customer']);

        // Biểu đồ doanh thu
        $revenueByMonth = $this->orderModel->getRevenueByMonth(6);
        $revenueByWeek = $this->orderModel->getRevenueByWeek(8);

        // Thông báo nhanh
        $latestOrders = $this->orderModel->getLatestOrdersWithUser(5);
        $latestCustomers = $this->userModel->getLatestCustomers(5);

        $this->view('admin/dashboard', [
            'totalProducts' => $totalProducts,
            'totalOrders' => $totalOrders,
            'totalUsers' => $totalUsers,
            'pendingOrders' => $pendingOrders,
            'revenueByMonth' => $revenueByMonth,
            'revenueByWeek' => $revenueByWeek,
            'latestOrders' => $latestOrders,
            'latestCustomers' => $latestCustomers
        ]);
    }

    // ==================== ĐƠN HÀNG ====================

    /**
     * Danh sách đơn hàng cho admin: lấy dữ liệu đơn + người mua để quản trị.
     */
    public function ordersAction()
    {
        $orders = $this->orderModel->getAllOrdersWithUser();
        $this->view('admin/orders', ['orders' => $orders]);
    }

    /**
     * Cập nhật trạng thái đơn hàng
     */
    public function updateOrderStatusAction()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid request'], 400);
        }

        $this->verifyCsrf();

        $orderId = $this->getPost('order_id');
        $status = $this->getPost('status');

        // Kiểm tra dữ liệu đầu vào (validate)
        $validator = new \Validator($_POST);
        $validator->required('order_id', 'Order ID không được để trống')
            ->required('status', 'Trạng thái không được để trống')
            ->custom(
                fn($data) => in_array($data['status'], ['pending', 'paid', 'cancelled']),
                'Trạng thái không hợp lệ'
            );

        if ($validator->fails()) {
            $this->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->getErrors()
            ], 422);
        }

        try {
            $this->orderModel->updateStatus($orderId, $status);
            $this->json([
                'success' => true,
                'message' => 'Cập nhật trạng thái thành công'
            ]);

        } catch (\mysqli_sql_exception $e) {
            $message = APP_DEBUG ? $e->getMessage() : 'Lỗi cập nhật database';
            $this->json(['success' => false, 'message' => $message], 500);

        } catch (\Exception $e) {
            $this->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Xoá đơn hàng (admin): kiểm tra ID, thực hiện xoá và chuyển hướng.
     */
    public function deleteOrderAction()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/admin/orders');
            return;
        }

        $this->verifyCsrf();

        $id = $this->route_params['id'] ?? null;
        $this->findOrRedirect($this->orderModel, $id, 'Đơn hàng', BASE_URL . '/admin/orders');

        $operation = fn() => $this->orderModel->delete($id);
        $this->handleDatabaseOperation($operation, 'Xóa đơn hàng thành công', BASE_URL . '/admin/orders');
        $this->redirect(BASE_URL . '/admin/orders');
    }

}