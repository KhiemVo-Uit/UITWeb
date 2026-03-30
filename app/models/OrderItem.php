<?php

namespace App\Models;

require_once CORE_PATH . '/BaseModel.php';

/**
 * OrderItem Model
 */
class OrderItem extends \BaseModel
{
    protected $table = 'order_items';
    protected $primaryKey = 'id';
    protected $fillable = ['order_id', 'product_id', 'quantity', 'subtotal'];

    /**
     * Get items by order
     */
    public function getItemsByOrder($orderId)
    {
        $sql = "SELECT oi.*, p.name, p.sku, p.price
                FROM {$this->table} oi
                JOIN products p ON oi.product_id = p.id
                WHERE oi.order_id = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $orderId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Get order item total
     */
    public function getOrderTotal($orderId)
    {
        $sql = "SELECT SUM(subtotal) as total FROM {$this->table} WHERE order_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $orderId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $row = $result->fetch_assoc();
        return $row['total'] ?? 0;
    }
}