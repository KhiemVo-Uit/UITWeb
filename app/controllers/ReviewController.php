<?php

namespace App\Controllers;

require_once CORE_PATH . '/BaseController.php';
require_once APP_PATH . '/models/Review.php';
require_once APP_PATH . '/models/Product.php';

use App\Models\Review;
use App\Models\Product;

class ReviewController extends \BaseController
{
    private $reviewModel;
    private $productModel;

    /**
     * Khởi tạo controller: gọi parent constructor và chuẩn bị các model/dịch vụ cần dùng.
     */
    public function __construct($route_params)
    {
        parent::__construct($route_params);
        $this->reviewModel = new Review();
        $this->productModel = new Product();
    }

    /**
     * Lưu đánh giá mới
     */
    public function storeAction()
    {
        // Kiểm tra đăng nhập
        if (!isset($_SESSION['user_id'])) {
            $this->setFlash('error', 'Vui lòng đăng nhập để đánh giá sản phẩm.');
            $this->redirect(BASE_URL . '/auth/login');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/');
            return;
        }

        $this->verifyCsrf();

        $userId = (int)$_SESSION['user_id'];
        $productId = (int)($_POST['product_id'] ?? 0);
        $rating = (int)($_POST['rating'] ?? 5);
        $title = trim((string)($_POST['title'] ?? ''));
        $comment = trim((string)($_POST['comment'] ?? ''));

        // Kiểm tra dữ liệu đầu vào (validate)
        $errors = [];
        if ($productId <= 0) {
            $errors[] = 'Sản phẩm không hợp lệ.';
        }
        if ($rating < 1 || $rating > 5) {
            $errors[] = 'Đánh giá phải từ 1 đến 5 sao.';
        }
        if ($comment === '') {
            $errors[] = 'Vui lòng nhập nội dung đánh giá.';
        }

        // Kiểm tra sản phẩm tồn tại
        $product = $this->productModel->find($productId);
        if (!$product) {
            $errors[] = 'Sản phẩm không tồn tại.';
        }

        // Chỉ cho phép đánh giá khi đã mua hàng (đã thanh toán)
        if (!$this->reviewModel->hasUserPurchased($userId, $productId)) {
            $errors[] = 'Bạn chỉ có thể đánh giá sau khi đã mua và thanh toán sản phẩm này.';
        }

        // Kiểm tra đã đánh giá chưa
        $existing = $this->reviewModel->getUserReview($userId, $productId);
        if ($existing) {
            $errors[] = 'Bạn đã đánh giá sản phẩm này rồi.';
        }

        if (!empty($errors)) {
            $this->setFlash('error', implode('<br>', $errors));
            $this->redirect(BASE_URL . '/products/show/' . $productId . '#reviews');
            return;
        }

        // Lưu đánh giá
        $data = [
            'user_id' => $userId,
            'product_id' => $productId,
            'rating' => $rating,
            'title' => $title,
            'comment' => $comment,
            'is_approved' => 1, // Có thể đổi thành 0 nếu muốn admin duyệt
        ];

        try {
            $newId = $this->reviewModel->create($data);

            if ($newId) {
                // Cập nhật rating trung bình (nếu có cột products.rating)
                try {
                    $this->reviewModel->updateProductRating($productId);
                } catch (\Exception $ignored) {
                }

                $this->setFlash('success', 'Cảm ơn bạn đã đánh giá sản phẩm!');
            } else {
                $this->setFlash('error', 'Có lỗi xảy ra, vui lòng thử lại.');
            }
        } catch (\Exception $e) {
            $msg = defined('APP_DEBUG') && APP_DEBUG ? $e->getMessage() : 'Có lỗi xảy ra';
            $this->setFlash('error', $msg);
        }

        $this->redirect(BASE_URL . '/products/show/' . $productId . '#reviews');
    }

    /**
     * Cập nhật đánh giá
     */
    public function updateAction()
    {
        $id = (int)($this->route_params['id'] ?? 0);

        if (!isset($_SESSION['user_id'])) {
            $this->setFlash('error', 'Vui lòng đăng nhập.');
            $this->redirect(BASE_URL . '/auth/login');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/');
            return;
        }

        $this->verifyCsrf();

        $review = $this->reviewModel->find($id);
        if (!$review || (int)$review['user_id'] !== (int)$_SESSION['user_id']) {
            $this->setFlash('error', 'Không có quyền sửa đánh giá này.');
            $this->redirect(BASE_URL . '/');
            return;
        }

        // Chỉ cho phép đánh giá khi đã mua hàng (đã thanh toán)
        if (!$this->reviewModel->hasUserPurchased((int)$_SESSION['user_id'], (int)$review['product_id'])) {
            $this->setFlash('error', 'Bạn chỉ có thể đánh giá sau khi đã mua và thanh toán sản phẩm này.');
            $this->redirect(BASE_URL . '/products/show/' . (int)$review['product_id']);
            return;
        }

        $rating = (int)($_POST['rating'] ?? 5);
        $title = trim((string)($_POST['title'] ?? ''));
        $comment = trim((string)($_POST['comment'] ?? ''));

        if ($rating < 1 || $rating > 5 || $comment === '') {
            $this->setFlash('error', 'Dữ liệu không hợp lệ.');
            $this->redirect(BASE_URL . '/products/show/' . $review['product_id']);
            return;
        }

        $this->reviewModel->update($id, [
            'rating' => $rating,
            'title' => $title,
            'comment' => $comment,
        ]);

        // Cập nhật rating trung bình
        try {
            $this->reviewModel->updateProductRating((int)$review['product_id']);
        } catch (\Exception $ignored) {
        }

        $this->setFlash('success', 'Đã cập nhật đánh giá!');
        $this->redirect(BASE_URL . '/products/show/' . $review['product_id'] . '#reviews');
    }

    /**
     * Xóa đánh giá
     */
    public function deleteAction()
    {
        $id = (int)($this->route_params['id'] ?? 0);

        if (!isset($_SESSION['user_id'])) {
            $this->redirect(BASE_URL . '/auth/login');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/');
            return;
        }

        $this->verifyCsrf();

        $review = $this->reviewModel->find($id);
        $isAdmin = isset($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'admin';
        $isOwner = $review && (int)$review['user_id'] === (int)$_SESSION['user_id'];

        if (!$review || (!$isAdmin && !$isOwner)) {
            $this->setFlash('error', 'Không có quyền xóa đánh giá này.');
            $this->redirect(BASE_URL . '/');
            return;
        }

        $productId = (int)$review['product_id'];
        $this->reviewModel->delete($id);

        // Cập nhật rating trung bình
        try {
            $this->reviewModel->updateProductRating($productId);
        } catch (\Exception $ignored) {
        }

        $this->setFlash('success', 'Đã xóa đánh giá!');

        if ($isAdmin && !$isOwner) {
            $this->redirect(BASE_URL . '/admin/reviews');
        } else {
            $this->redirect(BASE_URL . '/products/show/' . $productId . '#reviews');
        }
    }

    /**
     * API lấy đánh giá (AJAX)
     */
    public function getByProductAction()
    {
        $productId = (int)($this->route_params['id'] ?? 0);

        header('Content-Type: application/json; charset=utf-8');

        $reviews = $this->reviewModel->getByProductId($productId);
        $avg = $this->reviewModel->getAverageRating($productId);
        $stats = $this->reviewModel->getRatingStats($productId);

        echo json_encode([
            'success' => true,
            'reviews' => $reviews,
            'average' => $avg['average'],
            'total' => $avg['total'],
            'stats' => $stats,
        ], JSON_UNESCAPED_UNICODE);
    }
}