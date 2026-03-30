<?php

namespace App\Models;

require_once CORE_PATH . '/BaseModel.php';

/**
 * Order Model
 */
class Order extends \BaseModel
{
    protected $table = 'orders';
    protected $primaryKey = 'id';
    protected $fillable = [
        'user_id', 'phone', 'gender', 'total_amount', 'status', 'shipping_address', 'note',
        // Payment fields (optional)
        'payment_method', 'payment_provider', 'payment_trans_id',
        'payment_raw', 'payment_callback_raw'
    ];

    /**
     * Cache kiểm tra cột tồn tại (tránh lỗi khi chưa chạy migration)
     */
    private static $columnCache = [];

    /**
     * Hàm `hasColumn`: xử lý một bước nghiệp vụ trong lớp hiện tại.
     */
    private function hasColumn(string $table, string $column): bool
    {
        $key = $table . ':' . $column;
        if (array_key_exists($key, self::$columnCache)) {
            return self::$columnCache[$key];
        }

        try {
            $sql = "SHOW COLUMNS FROM `{$table}` LIKE ?";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param('s', $column);
            $stmt->execute();
            $res = $stmt->get_result();
            $exists = (bool) ($res && $res->num_rows > 0);
            self::$columnCache[$key] = $exists;
            return $exists;
        } catch (\Exception $e) {
            self::$columnCache[$key] = false;
            return false;
        }
    }

    /**
     * Get orders by user
     */
    public function getOrdersByUser($userId)
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE user_id = ? 
                ORDER BY created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->fetch_all(MYSQLI_ASSOC);
    }


    /**
     * Get latest orders by user (limit)
     */
    public function getLatestOrdersByUser(int $userId, int $limit = 5): array
    {
        $limit = max(1, (int)$limit);
        $sql = "SELECT * FROM {$this->table}
                WHERE user_id = ?
                ORDER BY created_at DESC
                LIMIT ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('ii', $userId, $limit);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }


    /**
     * Get order with items
     */
    public function getOrderWithItems($orderId)
    {
        // Get order
        $order = $this->find($orderId);
        
        if (!$order) {
            return null;
        }
        
        // Get order items
        $sql = "SELECT oi.*, p.name, p.sku, p.price
                FROM order_items oi
                JOIN products p ON oi.product_id = p.id
                WHERE oi.order_id = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $orderId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $order['items'] = $result->fetch_all(MYSQLI_ASSOC);
        
        return $order;
    }

    /**
     * Tìm đơn theo mã giao dịch thanh toán (ZaloPay app_trans_id)
     */
    public function findByPaymentTransId(string $transId)
    {
        return $this->findOneBy('payment_trans_id', $transId);
    }

    /**
     * Save payment create response for an order
     */
    public function savePaymentCreateResponse(int $orderId, string $method, string $provider, string $transId, array $response)
    {
        return $this->update($orderId, [
            'payment_method' => $method,
            'payment_provider' => $provider,
            'payment_trans_id' => $transId,
            'payment_raw' => json_encode($response, JSON_UNESCAPED_UNICODE)
        ]);
    }

    /**
     * Save payment callback data (raw parsed) for an order
     */
    public function savePaymentCallback(int $orderId, array $callbackData)
    {
        return $this->update($orderId, [
            'payment_callback_raw' => json_encode($callbackData, JSON_UNESCAPED_UNICODE)
        ]);
    }

    /**
     * Tạo đơn hàng từ giỏ
     */
    public function createOrderFromCart($userId, $cartItems, $phone = null, $gender = null, $shippingAddress = null, $note = null, $paymentMethod = null)
    {
        try {
            $this->beginTransaction();
            
            // Calculate total
            $totalAmount = 0;
            foreach ($cartItems as $item) {
                $totalAmount += $item['subtotal'];
            }
            
            // Create order
            $orderData = [
                'user_id' => $userId,
                'phone' => $phone,
                'gender' => $gender,
                'total_amount' => $totalAmount,
                'status' => 'pending',
                'shipping_address' => $shippingAddress,
                'note' => $note
            ];

            // Lưu payment_method nếu DB đã có cột (đã chạy migration)
            if (!empty($paymentMethod) && $this->hasColumn($this->table, 'payment_method')) {
                $orderData['payment_method'] = $paymentMethod;
            }

            $orderId = $this->create($orderData);
            
            // Create order items
            $orderItemModel = new OrderItem();
            $productModel = new Product();
            
            foreach ($cartItems as $item) {
                // Check stock
                if (!$productModel->hasStock($item['product_id'], $item['quantity'])) {
                    throw new \Exception("Product {$item['name']} is out of stock");
                }
                
                // Create order item
                $orderItemModel->create([
                    'order_id' => $orderId,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['subtotal']
                ]);
                
                // Decrease stock
                $productModel->decreaseStock($item['product_id'], $item['quantity']);
            }
            
            $this->commit();
            
            return $orderId;
            
        } catch (\Exception $e) {
            $this->rollback();
            throw $e;
        }
    }

    /**
     * Cập nhật trạng thái đơn hàng
     */
    public function updateStatus($orderId, $status)
    {
        $validStatuses = ['pending', 'paid', 'cancelled'];
        
        if (!in_array($status, $validStatuses)) {
            throw new \Exception("Invalid status: $status");
        }
        
        return $this->update($orderId, ['status' => $status]);
    }

    /**
     * Cancel order
     */
    public function cancelOrder($orderId)
    {
        try {
            $this->beginTransaction();
            
            // Get order with items
            $order = $this->getOrderWithItems($orderId);
            
            if (!$order) {
                throw new \Exception("Order not found");
            }
            
            if ($order['status'] !== 'pending') {
                throw new \Exception("Only pending orders can be cancelled");
            }
            
            // Restore stock
            $productModel = new Product();
            foreach ($order['items'] as $item) {
                $productModel->increaseStock($item['product_id'], $item['quantity']);
            }
            
            // Cập nhật trạng thái đơn hàng
            $this->updateStatus($orderId, 'cancelled');
            
            $this->commit();
            
            return true;
            
        } catch (\Exception $e) {
            $this->rollback();
            throw $e;
        }
    }

    /**
     * Get all orders with user info (for admin)
     */
    public function getAllOrdersWithUser()
    {
        $sql = "SELECT o.*, u.fullname, u.email, u.phone
                FROM {$this->table} o
                JOIN user u ON o.user_id = u.id
                ORDER BY o.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // ==================== DASHBOARD / TỔNG QUAN (ADMIN) ====================

    /**
     * Lấy danh sách đơn hàng mới nhất (kèm tên người dùng) để hiển thị "Thông báo nhanh"
     */
    public function getLatestOrdersWithUser(int $limit = 5): array
    {
        $limit = max(1, (int)$limit);
        $sql = "SELECT o.*, u.fullname, u.email
                FROM {$this->table} o
                JOIN user u ON o.user_id = u.id
                ORDER BY o.created_at DESC
                LIMIT ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $limit);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Doanh thu theo tháng (trạng thái paid).
     * Trả về mảng ['labels' => [...], 'data' => [...]] theo thứ tự tăng dần thời gian.
     */
    public function getRevenueByMonth(int $months = 6): array
    {
        $months = max(1, min(24, (int)$months));

        // Lấy dữ liệu tổng hợp từ DB
        $sql = "SELECT DATE_FORMAT(created_at, '%Y-%m') AS ym, SUM(total_amount) AS revenue
                FROM {$this->table}
                WHERE status = 'paid'
                  AND created_at >= DATE_SUB(CURDATE(), INTERVAL ? MONTH)
                GROUP BY ym
                ORDER BY ym ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $months);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        // Map ym => revenue
        $map = [];
        foreach ($rows as $r) {
            $map[$r['ym']] = (float)($r['revenue'] ?? 0);
        }

        // Fill đủ n tháng gần nhất (kể cả 0)
        $labels = [];
        $data = [];
        $dt = new \DateTime('first day of this month');
        $dt->modify('-' . ($months - 1) . ' months');
        for ($i = 0; $i < $months; $i++) {
            $ym = $dt->format('Y-m');
            $labels[] = $dt->format('m/Y');
            $data[] = $map[$ym] ?? 0;
            $dt->modify('+1 month');
        }

        return ['labels' => $labels, 'data' => $data];
    }

    /**
     * Doanh thu theo tuần (ISO week, trạng thái paid).
     */
    public function getRevenueByWeek(int $weeks = 8): array
    {
        $weeks = max(1, min(52, (int)$weeks));

        $sql = "SELECT YEARWEEK(created_at, 1) AS yw, SUM(total_amount) AS revenue
                FROM {$this->table}
                WHERE status = 'paid'
                  AND created_at >= DATE_SUB(CURDATE(), INTERVAL ? WEEK)
                GROUP BY yw
                ORDER BY yw ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $weeks);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        $map = [];
        foreach ($rows as $r) {
            $map[(string)$r['yw']] = (float)($r['revenue'] ?? 0);
        }

        // Fill đủ n tuần gần nhất
        $labels = [];
        $data = [];
        // Lấy thứ Hai tuần hiện tại
        $dt = new \DateTime('monday this week');
        $dt->modify('-' . ($weeks - 1) . ' weeks');
        for ($i = 0; $i < $weeks; $i++) {
            $yw = $dt->format('o') . sprintf('%02d', (int)$dt->format('W'));
            $labels[] = 'W' . $dt->format('W') . '/' . $dt->format('o');
            $data[] = $map[$yw] ?? 0;
            $dt->modify('+1 week');
        }

        return ['labels' => $labels, 'data' => $data];
    }
}