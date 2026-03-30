<?php

namespace App\Models;

require_once CORE_PATH . '/BaseModel.php';

/**
 * HomeBanner Model
 *
 * Quản lý banner trang chủ (Main carousel + Side banners) do Admin cấu hình.
 *
 * Bảng: home_banners
 *  - position: 'main' | 'side'
 *  - slot: 1..N
 *  - image_url: filename hoặc URL
 *  - link_url: link khi click (tuỳ chọn)
 *  - title: tiêu đề alt (tuỳ chọn)
 *  - is_active: 0/1
 */
class HomeBanner extends \BaseModel
{
    protected $table = 'home_banners';
    protected $primaryKey = 'id';

    protected $fillable = [
        'position',
        'slot',
        'image_url',
        'link_url',
        'title',
        'is_active',
    ];

    /**
     * Lấy banner theo vị trí (dành cho Admin), gồm cả item tắt.
     */
    public function getByPosition(string $position): array
    {
        $sql = "SELECT * FROM {$this->table} WHERE position = ? ORDER BY slot ASC, id ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('s', $position);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Lấy banner đang bật (dành cho trang chủ)
     */
    public function getActiveByPosition(string $position): array
    {
        $sql = "SELECT * FROM {$this->table} WHERE position = ? AND is_active = 1 ORDER BY slot ASC, id ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('s', $position);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Upsert theo (position, slot)
     */
    public function upsert(string $position, int $slot, array $data): bool
    {
        $position = trim($position);
        $slot = (int)$slot;

        $imageUrl = (string)($data['image_url'] ?? '');
        $linkUrl = (string)($data['link_url'] ?? '');
        $title = (string)($data['title'] ?? '');
        $isActive = (int)($data['is_active'] ?? 0);

        $sql = "INSERT INTO {$this->table} (position, slot, image_url, link_url, title, is_active)
                VALUES (?, ?, ?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE image_url = VALUES(image_url), link_url = VALUES(link_url), title = VALUES(title), is_active = VALUES(is_active), updated_at = CURRENT_TIMESTAMP";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('sisssi', $position, $slot, $imageUrl, $linkUrl, $title, $isActive);
        return (bool)$stmt->execute();
    }
}