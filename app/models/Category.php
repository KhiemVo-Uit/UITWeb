<?php

namespace App\Models;

require_once CORE_PATH . '/BaseModel.php';

/**
 * Category Model
 */
class Category extends \BaseModel
{
    protected $table = 'categories';
    protected $primaryKey = 'id';
    protected $fillable = ['name', 'slug', 'description', 'image_url'];

    /**
     * Lấy tất cả danh mục
     */
    public function getAllCategories()
    {
        return $this->all();
    }

    /**
     * Tìm danh mục theo slug
     */
    public function findBySlug($slug)
    {
        return $this->findOneBy('slug', $slug);
    }

    /**
     * Lấy danh mục kèm số lượng sản phẩm
     */
    public function getCategoriesWithProductCount()
    {
        $sql = "SELECT c.*, COUNT(p.id) as product_count 
                FROM {$this->table} c 
                LEFT JOIN products p ON c.id = p.category_id 
                GROUP BY c.id 
                ORDER BY c.name ASC";
        
        $result = $this->db->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Lấy sản phẩm theo danh mục
     */
    public function getProductsByCategory($categoryId, $limit = null, $offset = 0)
    {
        $sql = "SELECT p.* FROM products p 
                WHERE p.category_id = ?";
        
        if ($limit !== null) {
            $sql .= " LIMIT ? OFFSET ?";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param('iii', $categoryId, $limit, $offset);
        } else {
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param('i', $categoryId);
        }
        
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Đếm số sản phẩm trong danh mục
     */
    public function countProductsInCategory($categoryId)
    {
        $sql = "SELECT COUNT(*) as total FROM products WHERE category_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $categoryId);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        return $result['total'];
    }

    /**
     * Tạo slug từ tên
     */
    public function createSlug($name)
    {
        $slug = strtolower($name);
        $slug = preg_replace('/[áàảãạăắằẳẵặâấầẩẫậ]/u', 'a', $slug);
        $slug = preg_replace('/[éèẻẽẹêếềểễệ]/u', 'e', $slug);
        $slug = preg_replace('/[íìỉĩị]/u', 'i', $slug);
        $slug = preg_replace('/[óòỏõọôốồổỗộơớờởỡợ]/u', 'o', $slug);
        $slug = preg_replace('/[úùủũụưứừửữự]/u', 'u', $slug);
        $slug = preg_replace('/[ýỳỷỹỵ]/u', 'y', $slug);
        $slug = preg_replace('/[đ]/u', 'd', $slug);
        $slug = preg_replace('/[^a-z0-9\s-]/', '', $slug);
        $slug = preg_replace('/[\s-]+/', '-', $slug);
        $slug = trim($slug, '-');
        return $slug;
    }
}