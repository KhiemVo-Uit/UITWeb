<?php
/**
 * ZaloPay Configuration (Sandbox by default)
 *
 * ✅ Nếu có KEY1/KEY2 → chạy sandbox thật.
 * ✅ Nếu KHÔNG có KEY → tự bật MOCK để test luồng (không gọi API ZaloPay).
 *
 * ENV (optional):
 *   ZLP_APP_ID, ZLP_KEY1, ZLP_KEY2, ZLP_CREATE_URL, ZLP_TIMEOUT, ZLP_APP_USER, ZLP_MOCK
 */

// ZaloPay App
if (!defined('ZLP_APP_ID')) {
    define('ZLP_APP_ID', getenv('ZLP_APP_ID') ?: '2554'); // sandbox app_id thường 2554
}

// Key dùng để ký request tạo đơn
if (!defined('ZLP_KEY1')) {
    define('ZLP_KEY1', trim(getenv('ZLP_KEY1') ?: ''));
}

// Key dùng để verify callback
if (!defined('ZLP_KEY2')) {
    define('ZLP_KEY2', trim(getenv('ZLP_KEY2') ?: ''));
}

/**
 * MOCK mode:
 * - Ưu tiên đọc từ ENV ZLP_MOCK nếu có (true/false/1/0)
 * - Nếu ENV không set → tự bật mock khi thiếu KEY1 hoặc KEY2
 */
if (!defined('ZLP_MOCK')) {
    $envMock = getenv('ZLP_MOCK');

    if ($envMock !== false && $envMock !== null && $envMock !== '') {
        $envMock = strtolower(trim((string) $envMock));
        $isTrue = in_array($envMock, ['1', 'true', 'yes', 'on'], true);
        $isFalse = in_array($envMock, ['0', 'false', 'no', 'off'], true);

        // nếu nhập lung tung thì fallback auto-detect
        if ($isTrue) {
            define('ZLP_MOCK', true);
        } elseif ($isFalse) {
            define('ZLP_MOCK', false);
        } else {
            define('ZLP_MOCK', (ZLP_KEY1 === '' || ZLP_KEY2 === ''));
        }
    } else {
        // auto: không có key thì mock
        define('ZLP_MOCK', (ZLP_KEY1 === '' || ZLP_KEY2 === ''));
    }
}

// Endpoint tạo đơn
if (!defined('ZLP_CREATE_URL')) {
    define('ZLP_CREATE_URL', getenv('ZLP_CREATE_URL') ?: 'https://sb-openapi.zalopay.vn/v2/create');
}

// Timeout gọi API (giây)
if (!defined('ZLP_TIMEOUT')) {
    define('ZLP_TIMEOUT', (int) (getenv('ZLP_TIMEOUT') ?: 20));
}

// App_user hiển thị bên ZaloPay
if (!defined('ZLP_APP_USER')) {
    define('ZLP_APP_USER', getenv('ZLP_APP_USER') ?: 'shop_user');
}
