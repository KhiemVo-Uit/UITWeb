<?php

namespace App\Models;

require_once CORE_PATH . '/BaseModel.php';

/**
 * Cart Model
 */
class Cart extends \BaseModel
{
    protected $table = 'cart';
    protected $primaryKey = 'id';
    protected $fillable = ['user_id', 'product_id', 'quantity'];

    /**
     * Get cart items for user
     */
    public function getCartItems($userId)
    {
        $sql = "SELECT c.*, p.name, p.price, p.stock, p.sku, p.image_url,
                (c.quantity * p.price) as subtotal
                FROM {$this->table} c
                JOIN products p ON c.product_id = p.id
                WHERE c.user_id = ?
                ORDER BY c.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Get cart total
     */
    public function getCartTotal($userId)
    {
        $sql = "SELECT SUM(c.quantity * p.price) as total
                FROM {$this->table} c
                JOIN products p ON c.product_id = p.id
                WHERE c.user_id = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $row = $result->fetch_assoc();
        return $row['total'] ?? 0;
    }

    /**
     * Thêm sản phẩm vào giỏ
     */
    public function addToCart($userId, $productId, $quantity = 1)
    {
        // Check if item already exists
        $sql = "SELECT * FROM {$this->table} 
                WHERE user_id = ? AND product_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('ii', $userId, $productId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $existing = $result->fetch_assoc();
        
        if ($existing) {
            // Update quantity
            return $this->updateQuantity($userId, $productId, $existing['quantity'] + $quantity);
        } else {
            // Create new cart item
            return $this->create([
                'user_id' => $userId,
                'product_id' => $productId,
                'quantity' => $quantity
            ]);
        }
    }

    /**
     * Cập nhật số lượng 1 sản phẩm trong giỏ
     */
    public function updateQuantity($userId, $productId, $quantity)
    {
        if ($quantity <= 0) {
            return $this->removeFromCart($userId, $productId);
        }
        
        $sql = "UPDATE {$this->table} 
                SET quantity = ? 
                WHERE user_id = ? AND product_id = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('iii', $quantity, $userId, $productId);
        
        return $stmt->execute();
    }

    /**
     * Xoá sản phẩm khỏi giỏ
     */
    public function removeFromCart($userId, $productId)
    {
        $sql = "DELETE FROM {$this->table} 
                WHERE user_id = ? AND product_id = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('ii', $userId, $productId);
        
        return $stmt->execute();
    }

    /**
     * Xoá giỏ hàng của user
     */
    public function clearCart($userId)
    {
        $sql = "DELETE FROM {$this->table} WHERE user_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $userId);
        return $stmt->execute();
    }

    /**
     * Get cart item count
     */
    public function getCartCount($userId)
    {
        $sql = "SELECT SUM(quantity) as count FROM {$this->table} WHERE user_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $row = $result->fetch_assoc();
        return $row['count'] ?? 0;
    }
}