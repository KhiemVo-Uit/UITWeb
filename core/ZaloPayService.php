<?php

/**
 * ZaloPay Service (Sandbox + Mock mode)
 *
 * - Real mode: ký mac bằng KEY1 và gọi /v2/create
 * - Mock mode (ZLP_MOCK=true): không cần key, không gọi API, trả về order_url giả lập để test luồng
 *
 * Tham số ký (HMAC SHA256):
 *   mac = HMAC_SHA256(KEY1, "app_id|app_trans_id|app_user|amount|app_time|embed_data|item")
 * Callback verify:
 *   mac = HMAC_SHA256(KEY2, data)
 */
class ZaloPayService
{
    private static function isMock(): bool
    {
        return defined('ZLP_MOCK') && (bool) ZLP_MOCK === true;
    }

    public static function hmacSha256Hex(string $key, string $data): string
    {
        return hash_hmac('sha256', $data, $key);
    }

    /**
     * POST JSON và trả về array (decoded)
     */
    public static function postJson(string $url, array $payload, int $timeoutSeconds = 20): array
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE),
            CURLOPT_TIMEOUT => $timeoutSeconds,
        ]);

        $resp = curl_exec($ch);
        $err = curl_error($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($resp === false) {
            throw new Exception('cURL error: ' . $err);
        }

        $data = json_decode($resp, true);
        if (!is_array($data)) {
            $data = ['raw' => $resp];
        }

        $data['_http_code'] = $code;
        return $data;
    }

    private static function requireArg(array $args, string $key): void
    {
        if (!isset($args[$key]) || $args[$key] === '' || $args[$key] === null) {
            throw new Exception("Thiếu tham số bắt buộc: {$key}");
        }
    }

    private static function appendQuery(string $url, array $params): string
    {
        $sep = (strpos($url, '?') !== false) ? '&' : '?';
        return $url . $sep . http_build_query($params);
    }

    /**
     * Tạo payload create order (real mode)
     * Mock mode: trả payload tối thiểu (không ký mac)
     */
    public static function buildCreatePayload(array $args): array
    {
        self::requireArg($args, 'app_trans_id');
        self::requireArg($args, 'app_time');
        self::requireArg($args, 'amount');
        self::requireArg($args, 'callback_url');
        self::requireArg($args, 'return_url');

        $app_id = (int) (defined('ZLP_APP_ID') ? ZLP_APP_ID : 2554);

        $app_trans_id = (string) $args['app_trans_id'];
        $app_time = (int) $args['app_time'];
        $amount = (int) $args['amount'];
        $description = $args['description'] ?? 'Thanh toán đơn hàng';
        $items = $args['items'] ?? [];
        $app_user = $args['app_user'] ?? (defined('ZLP_APP_USER') ? ZLP_APP_USER : 'shop_user');
        $callback_url = (string) $args['callback_url'];
        $return_url = (string) $args['return_url'];

        // ZaloPay yêu cầu redirecturl nằm trong embed_data
        $embed_data = json_encode([
            'redirecturl' => $return_url,
        ], JSON_UNESCAPED_UNICODE);

        $item = json_encode($items ?: [], JSON_UNESCAPED_UNICODE);

        // ===== MOCK MODE: không cần key, không ký =====
        if (self::isMock()) {
            return [
                'app_id' => $app_id,
                'app_trans_id' => $app_trans_id,
                'app_user' => $app_user,
                'app_time' => $app_time,
                'amount' => $amount,
                'embed_data' => $embed_data,
                'item' => $item,
                'description' => $description,
                'mac' => 'mock',
                'callback_url' => $callback_url,
                '_mock' => true,
            ];
        }

        // ===== REAL MODE: bắt buộc có KEY1 =====
        $key1 = defined('ZLP_KEY1') ? ZLP_KEY1 : '';
        if (trim($key1) === '') {
            throw new Exception('Thiếu ZLP_KEY1. Vui lòng cấu hình KEY1 trong config/zalopay.php hoặc bật ZLP_MOCK=true để test.');
        }

        $raw = $app_id . '|' . $app_trans_id . '|' . $app_user . '|' . $amount . '|' . $app_time . '|' . $embed_data . '|' . $item;
        $mac = self::hmacSha256Hex($key1, $raw);

        return [
            'app_id' => $app_id,
            'app_trans_id' => $app_trans_id,
            'app_user' => $app_user,
            'app_time' => $app_time,
            'amount' => $amount,
            'embed_data' => $embed_data,
            'item' => $item,
            'description' => $description,
            'mac' => $mac,
            'callback_url' => $callback_url,
        ];
    }

    /**
     * Gọi API create order
     * - Mock: trả về order_url giả lập (redirect về return_url)
     * - Real: gọi ZaloPay sandbox thật
     */
    public static function createOrder(array $args): array
    {
        self::requireArg($args, 'return_url');
        self::requireArg($args, 'app_trans_id');
        self::requireArg($args, 'amount');

        $return_url = (string) $args['return_url'];
        $app_trans_id = (string) $args['app_trans_id'];
        $amount = (int) $args['amount'];

        // ===== MOCK MODE =====
        if (self::isMock()) {
            // giả lập redirect về return_url (như thanh toán thành công)
            $mockUrl = self::appendQuery($return_url, [
                'mock' => 1,
                'status' => 'success',
                'app_trans_id' => $app_trans_id,
                'amount' => $amount,
            ]);

            return [
                'return_code' => 1,
                'return_message' => 'MOCK_SUCCESS',
                'order_url' => $mockUrl,
                'zp_trans_token' => 'mock_token',
                'app_trans_id' => $app_trans_id,
                '_mock' => true,
            ];
        }

        // ===== REAL MODE =====
        $payload = self::buildCreatePayload($args);
        $url = defined('ZLP_CREATE_URL') ? ZLP_CREATE_URL : 'https://sb-openapi.zalopay.vn/v2/create';
        $timeout = defined('ZLP_TIMEOUT') ? (int) ZLP_TIMEOUT : 20;

        return self::postJson($url, $payload, $timeout);
    }

    /**
     * Verify callback body (JSON) và trả về parsed data
     * @return array{ok:bool, message:string, data?:array, app_trans_id?:string, return_code?:int}
     */
    public static function verifyCallback(array $body): array
    {
        // Mock mode: cho qua để bạn test luồng (nếu có gọi endpoint callback trong local)
        if (self::isMock()) {
            $appTrans = $body['app_trans_id'] ?? ($body['data']['app_trans_id'] ?? '');
            return [
                'ok' => true,
                'message' => 'MOCK_OK',
                'data' => $body,
                'app_trans_id' => (string) $appTrans,
                'return_code' => 1,
            ];
        }

        $key2 = defined('ZLP_KEY2') ? ZLP_KEY2 : '';
        if (trim($key2) === '') {
            return ['ok' => false, 'message' => 'Thiếu ZLP_KEY2 để verify callback (hoặc bật ZLP_MOCK=true để test).'];
        }

        $dataStr = $body['data'] ?? null;
        $mac = $body['mac'] ?? null;

        if (!$dataStr || !$mac) {
            return ['ok' => false, 'message' => 'Missing data/mac'];
        }

        $calc = self::hmacSha256Hex($key2, $dataStr);
        if (!hash_equals($calc, $mac)) {
            return ['ok' => false, 'message' => 'MAC not equal'];
        }

        $parsed = json_decode($dataStr, true);
        if (!is_array($parsed)) {
            return ['ok' => false, 'message' => 'Invalid callback data JSON'];
        }

        $app_trans_id = $parsed['app_trans_id'] ?? '';

        $return_code = -1;
        foreach (['return_code', 'resultCode', 'returncode'] as $k) {
            if (isset($parsed[$k])) {
                $return_code = (int) $parsed[$k];
                break;
            }
        }

        return [
            'ok' => true,
            'message' => 'OK',
            'data' => $parsed,
            'app_trans_id' => $app_trans_id,
            'return_code' => $return_code,
        ];
    }
}