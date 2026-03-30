<?php

namespace App\Models;

require_once CORE_PATH . '/BaseModel.php';

/**
 * PasswordReset Model
 *
 * Table: password_resets
 * Used for "Forgot password" reset links.
 */
class PasswordReset extends \BaseModel
{
    protected $table = 'password_resets';
    protected $primaryKey = 'id';

    /**
     * Tạo yêu cầu reset mật khẩu mới.
     */
    public function createRequest(?int $userId, string $email, string $selector, string $tokenHash, string $expiresAt): int
    {
        if ($userId === null) {
            $sql = "INSERT INTO {$this->table} (user_id, email, selector, token_hash, expires_at) VALUES (NULL, ?, ?, ?, ?)";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param('ssss', $email, $selector, $tokenHash, $expiresAt);
        } else {
            $sql = "INSERT INTO {$this->table} (user_id, email, selector, token_hash, expires_at) VALUES (?, ?, ?, ?, ?)";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param('issss', $userId, $email, $selector, $tokenHash, $expiresAt);
        }
        $stmt->execute();
        return (int)$this->db->insert_id;
    }

    /**
     * Tìm request reset còn hiệu lực (chưa hết hạn, chưa dùng) theo email + selector.
     */
    public function findValid(string $email, string $selector): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE email = ? AND selector = ? AND used_at IS NULL AND expires_at > NOW() ORDER BY id DESC LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('ss', $email, $selector);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        return $row ?: null;
    }

    /**
     * Mark a reset request as used.
     */
    public function markUsed(int $id): bool
    {
        $sql = "UPDATE {$this->table} SET used_at = NOW() WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }

    /**
     * Optional: cleanup expired tokens.
     */
    public function deleteExpired(): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE expires_at <= NOW() OR used_at IS NOT NULL";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute();
    }

    /**
     * Optional: rate limit check (latest request time).
     */
    public function lastRequestAt(string $email): ?string
    {
        $sql = "SELECT created_at FROM {$this->table} WHERE email = ? ORDER BY id DESC LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        return $row['created_at'] ?? null;
    }
}