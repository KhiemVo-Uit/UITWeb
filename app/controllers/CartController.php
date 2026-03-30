<?php

namespace App\Controllers;

require_once CORE_PATH . '/BaseController.php';
require_once CORE_PATH . '/Validator.php';
require_once APP_PATH . '/models/Cart.php';
require_once APP_PATH . '/models/Product.php';

use App\Models\Cart;
use App\Models\Product;

/**
 * CartController: quản lý giỏ hàng
 */
class CartController extends \BaseController
{
    private $cartModel;
    private $productModel;

    /**
     * Khởi tạo controller: gọi parent constructor và chuẩn bị các model/dịch vụ cần dùng.
     */
    public function __construct($route_params)
    {
        parent::__construct($route_params);
        $this->cartModel = new Cart();
        $this->productModel = new Product();
    }

    /**
     * Hook chạy trước action: thường dùng để kiểm tra đăng nhập/quyền (admin/customer).
     */
    protected function before()
    {
        // Allow guests to use cart
    }

    /**
     * Hiển thị giỏ hàng
     */
    public function indexAction()
    {
        if ($this->isAuthenticated()) {
            $userId = $_SESSION['user_id'];
            $cartItems = $this->cartModel->getCartItems($userId);
            $cartTotal = $this->cartModel->getCartTotal($userId);
        } else {
            $cartItems = [];
            $cartTotal = 0;
            $sessionCart = $_SESSION['cart'] ?? [];
            
            foreach ($sessionCart as $productId => $quantity) {
                // Ẩn sản phẩm đã bị xóa mềm / ngừng bán khỏi giỏ khách
                $product = $this->productModel->findSellable((int)$productId);
                if ($product) {
                    $subtotal = $product['price'] * $quantity;
                    $cartItems[] = [
                        'product_id' => $productId,
                        'name' => $product['name'],
                        'price' => $product['price'],
                        'image_url' => $product['image_url'],
                        'quantity' => $quantity,
                        'subtotal' => $subtotal,
                        'stock' => $product['stock'],
                        'sku' => $product['sku']
                    ];
                    $cartTotal += $subtotal;
                }
            }
        }
        
        $this->view('cart/index', [
            'cartItems' => $cartItems,
            'cartTotal' => $cartTotal
        ]);
    }

    /**
     * Thêm vào giỏ hàng
     */
    public function addAction()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid request'], 400);
        }
        
        
        $this->verifyCsrf();
$productId = $this->getPost('product_id');
        $quantity = $this->getPost('quantity', 1);
        $buyNow = $this->getPost('buy_now') === '1';
        $userId = $_SESSION['user_id'] ?? null;
        
        // Kiểm tra dữ liệu đầu vào (validate)
        $validator = new \Validator($_POST);
        $validator->required('product_id', 'ID sản phẩm là bắt buộc')
                  ->custom(fn() => $quantity >= 1, 'Số lượng phải lớn hơn 0')
                  ->custom(fn() => $this->productModel->isSellable((int)$productId), 'Sản phẩm hiện không còn kinh doanh')
                  ->custom(fn() => $this->productModel->hasStock((int)$productId, (int)$quantity), 'Sản phẩm không đủ số lượng');
        
        if ($validator->fails()) {
            $this->json(['success' => false, 'message' => $validator->getErrors()[0]], 400);
        }
        
        try {
            if ($this->isAuthenticated()) {
                $userId = $_SESSION['user_id'];
                // If buy now, clear cart first
                if ($buyNow) {
                    $this->cartModel->clearCart($userId);
                }
                $this->cartModel->addToCart($userId, $productId, $quantity);
                $cartCount = $this->cartModel->getCartCount($userId);
            } else {
                // Guest cart in session
                if (!isset($_SESSION['cart'])) {
                    $_SESSION['cart'] = [];
                }
                
                if ($buyNow) {
                    $_SESSION['cart'] = [];
                }
                
                if (isset($_SESSION['cart'][$productId])) {
                    $_SESSION['cart'][$productId] += $quantity;
                } else {
                    $_SESSION['cart'][$productId] = $quantity;
                }
                
                $cartCount = array_sum($_SESSION['cart']);
            }
            
            $this->json([
                'success' => true,
                'message' => 'Đã thêm vào giỏ hàng',
                'cartCount' => $cartCount
            ]);
            
        } catch (\mysqli_sql_exception $e) {
            $message = defined('APP_DEBUG') && APP_DEBUG ? $e->getMessage() : 'Lỗi cơ sở dữ liệu';
            $this->json(['success' => false, 'message' => $message], 500);
        } catch (\Exception $e) {
            $this->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Cập nhật số lượng 1 sản phẩm trong giỏ
     */
    public function updateAction()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid request'], 400);
        }
        
        
        $this->verifyCsrf();
$productId = $this->getPost('product_id');
        $quantity = $this->getPost('quantity');
        $userId = $_SESSION['user_id'] ?? null;
        
        // Kiểm tra dữ liệu đầu vào (validate)
        $validator = new \Validator($_POST);
        $validator->required('product_id', 'ID sản phẩm là bắt buộc')
                  ->custom(fn() => $quantity >= 0, 'Số lượng không hợp lệ')
                  ->custom(fn() => $quantity == 0 || $this->productModel->hasStock($productId, $quantity), 'Sản phẩm không đủ số lượng');
        
        if ($validator->fails()) {
            $this->json(['success' => false, 'message' => $validator->getErrors()[0]], 400);
        }
        
        try {
            if ($this->isAuthenticated()) {
                $userId = $_SESSION['user_id'];
                $this->cartModel->updateQuantity($userId, $productId, $quantity);
                $cartTotal = $this->cartModel->getCartTotal($userId);
                $cartCount = $this->cartModel->getCartCount($userId);
            } else {
                if ($quantity <= 0) {
                    unset($_SESSION['cart'][$productId]);
                } else {
                    $_SESSION['cart'][$productId] = $quantity;
                }
                
                $cartTotal = 0;
                foreach ($_SESSION['cart'] as $id => $qty) {
                    $p = $this->productModel->find($id);
                    if ($p) $cartTotal += $p['price'] * $qty;
                }
                $cartCount = array_sum($_SESSION['cart']);
            }
            
            $this->json([
                'success' => true,
                'message' => 'Đã cập nhật giỏ hàng',
                'cartTotal' => $cartTotal,
                'cartCount' => $cartCount
            ]);
            
        } catch (\mysqli_sql_exception $e) {
            $message = defined('APP_DEBUG') && APP_DEBUG ? $e->getMessage() : 'Lỗi cơ sở dữ liệu';
            $this->json(['success' => false, 'message' => $message], 500);
        } catch (\Exception $e) {
            $this->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Xoá khỏi giỏ hàng
     */
    public function removeAction()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid request'], 400);
        }
        
        
        $this->verifyCsrf();
$productId = $this->getPost('product_id');
        $userId = $_SESSION['user_id'] ?? null;
        
        $validator = new \Validator($_POST);
        $validator->required('product_id', 'ID sản phẩm là bắt buộc');
        
        if ($validator->fails()) {
            $this->json(['success' => false, 'message' => $validator->getErrors()[0]], 400);
        }
        
        try {
            if ($this->isAuthenticated()) {
                $userId = $_SESSION['user_id'];
                $this->cartModel->removeFromCart($userId, $productId);
                $cartTotal = $this->cartModel->getCartTotal($userId);
                $cartCount = $this->cartModel->getCartCount($userId);
            } else {
                unset($_SESSION['cart'][$productId]);
                $cartTotal = 0;
                foreach ($_SESSION['cart'] as $id => $qty) {
                    $p = $this->productModel->find($id);
                    if ($p) $cartTotal += $p['price'] * $qty;
                }
                $cartCount = array_sum($_SESSION['cart']);
            }
            
            $this->json([
                'success' => true,
                'message' => 'Đã xóa khỏi giỏ hàng',
                'cartTotal' => $cartTotal,
                'cartCount' => $cartCount
            ]);
            
        } catch (\mysqli_sql_exception $e) {
            $message = defined('APP_DEBUG') && APP_DEBUG ? $e->getMessage() : 'Lỗi cơ sở dữ liệu';
            $this->json(['success' => false, 'message' => $message], 500);
        } catch (\Exception $e) {
            $this->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Xoá toàn bộ giỏ hàng
     */
    public function clearAction()
    {
        try {
            if ($this->isAuthenticated()) {
                $userId = $_SESSION['user_id'];
                $this->cartModel->clearCart($userId);
            } else {
                $_SESSION['cart'] = [];
            }
            
            $this->setFlash('success', 'Đã xóa giỏ hàng');
            $this->redirect(BASE_URL . '/cart');
            
        } catch (\mysqli_sql_exception $e) {
            $message = defined('APP_DEBUG') && APP_DEBUG ? $e->getMessage() : 'Lỗi cơ sở dữ liệu';
            $this->setFlash('error', $message);
            $this->redirect(BASE_URL . '/cart');
        } catch (\Exception $e) {
            $this->setFlash('error', $e->getMessage());
            $this->redirect(BASE_URL . '/cart');
        }
    }

    /**
     * Get cart count (AJAX)
     */
    public function countAction()
    {
        try {
            if ($this->isAuthenticated()) {
                $userId = $_SESSION['user_id'];
                $count = $this->cartModel->getCartCount($userId);
            } else {
                $count = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
            }
            
            $this->json([
                'success' => true,
                'count' => $count
            ]);
            
        } catch (\Exception $e) {
            $this->json(['success' => false, 'count' => 0], 500);
        }
    }
}