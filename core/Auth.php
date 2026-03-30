<?php

/**
 * Helper xác thực (Auth)
 *
 * - Thử tự động đăng nhập bằng cookie "remember me" (ghi nhớ đăng nhập)
 * - Tạo / xoá cookie remember-me
 */

namespace Core;

use App\Models\RememberToken;
use App\Models\User;

class Auth
{
    /**
     * Hàm encode base64 dạng URL-safe.
     */
    private static function base64urlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    /**
     * Sinh token ngẫu nhiên dạng URL-safe.
     */
    public static function randomToken(int $bytes = 32): string
    {
        return self::base64urlEncode(random_bytes($bytes));
    }

    /**
     * Tính path cookie phù hợp kể cả khi project chạy trong subfolder.
     */
    private static function cookiePath(): string
    {
        if (defined('COOKIE_PATH')) {
            return COOKIE_PATH;
        }
        return '/';
    }

    /**
     * Tạo remember-me: set cookie + lưu token (hash) vào DB cho user.
     * Trả về mảng [selector, token] khi thành công.
     */
    public static function createRememberMeForUser(int $userId): array
    {
        $selector = self::randomToken(9);     // ~12 chars
        $token = self::randomToken(32);       // long secret
        $tokenHash = hash('sha256', $token);

        $days = defined('REMEMBER_ME_DAYS') ? (int)REMEMBER_ME_DAYS : 30;
        $expiresAt = (new \DateTime('+'. $days .' days'))->format('Y-m-d H:i:s');

        $rememberModel = new RememberToken();
        $rememberModel->createToken($userId, $selector, $tokenHash, $expiresAt);

        self::setRememberCookie($selector, $token, strtotime($expiresAt));

        return [$selector, $token];
    }

    /**
     * Rotate (đổi) token cho bản ghi remember-me hiện có để tăng bảo mật.
     */
    private static function rotateRememberToken(int $rowId, string $selector): void
    {
        $token = self::randomToken(32);
        $tokenHash = hash('sha256', $token);
        $days = defined('REMEMBER_ME_DAYS') ? (int)REMEMBER_ME_DAYS : 30;
        $expiresAt = (new \DateTime('+'. $days .' days'))->format('Y-m-d H:i:s');

        $rememberModel = new RememberToken();
        $rememberModel->updateToken($rowId, $tokenHash, $expiresAt);

        self::setRememberCookie($selector, $token, strtotime($expiresAt));
    }

    /**
     * Thử xác thực user từ remember-me cookie (tự đăng nhập).
     */
    public static function attemptRememberedLogin(): void
    {
        if (isset($_SESSION['user_id'])) {
            return;
        }

        if (!defined('REMEMBER_ME_COOKIE') || empty($_COOKIE[REMEMBER_ME_COOKIE])) {
            return;
        }

        $raw = (string)$_COOKIE[REMEMBER_ME_COOKIE];
        $parts = explode(':', $raw, 2);

        if (count($parts) !== 2) {
            self::clearRememberMeCookie();
            return;
        }

        [$selector, $token] = $parts;
        $selector = trim($selector);
        $token = trim($token);

        if ($selector === '' || $token === '') {
            self::clearRememberMeCookie();
            return;
        }

        $rememberModel = new RememberToken();
        $row = $rememberModel->findValidBySelector($selector);

        if (!$row) {
            self::clearRememberMeCookie();
            return;
        }

        $expectedHash = (string)$row['token_hash'];
        $actualHash = hash('sha256', $token);

        if (!hash_equals($expectedHash, $actualHash)) {
            // Possible stolen cookie -> delete token
            $rememberModel->deleteBySelector($selector);
            self::clearRememberMeCookie();
            return;
        }

        // Load user
        $userModel = new User();
        $user = $userModel->find((int)$row['user_id']);

        if (!$user) {
            $rememberModel->deleteBySelector($selector);
            self::clearRememberMeCookie();
            return;
        }

        // Lưu thông tin người dùng vào session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user'] = [
            'id' => $user['id'],
            'email' => $user['email'],
            'fullname' => $user['fullname'],
            'role' => $user['role'],
        ];

        // Rotate token after successful login
        self::rotateRememberToken((int)$row['id'], $selector);
    }

    /**
     * Xoá remember token hiện tại (DB + trình duyệt).
     */
    public static function forgetRememberMe(): void
    {
        if (!defined('REMEMBER_ME_COOKIE') || empty($_COOKIE[REMEMBER_ME_COOKIE])) {
            self::clearRememberMeCookie();
            return;
        }

        $raw = (string)$_COOKIE[REMEMBER_ME_COOKIE];
        $parts = explode(':', $raw, 2);
        if (count($parts) === 2) {
            $selector = trim($parts[0]);
            if ($selector !== '') {
                $rememberModel = new RememberToken();
                $rememberModel->deleteBySelector($selector);
            }
        }

        self::clearRememberMeCookie();
    }

    /**
     * Set cookie với các cờ bảo mật cơ bản (HttpOnly, SameSite, Secure...).
     */
    private static function setRememberCookie(string $selector, string $token, int $expiresTs): void
    {
        if (!defined('REMEMBER_ME_COOKIE')) {
            return;
        }

        $value = $selector . ':' . $token;
        $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');

        setcookie(REMEMBER_ME_COOKIE, $value, [
            'expires'  => $expiresTs,
            'path'     => self::cookiePath(),
            'secure'   => $secure,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }

    /**
     * Chỉ xoá cookie trên trình duyệt.
     */
    private static function clearRememberMeCookie(): void
    {
        if (!defined('REMEMBER_ME_COOKIE')) {
            return;
        }
        $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');

        setcookie(REMEMBER_ME_COOKIE, '', [
            'expires'  => time() - 3600,
            'path'     => self::cookiePath(),
            'secure'   => $secure,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);

        unset($_COOKIE[REMEMBER_ME_COOKIE]);
    }
}