<?php

/**
 * Lớp Validator: helper validate dữ liệu đầu vào
 */
class Validator
{
    private $errors = [];
    private $data = [];

    /**
     * Khởi tạo đối tượng: thiết lập cấu hình ban đầu (nếu lớp có dùng constructor).
     */
    public function __construct(array $data = [])
    {
        $this->data = $data;
    }

    /**
     * Validate bắt buộc nhập (required)
     */
    public function required($field, $message = null)
    {
        if (!isset($this->data[$field]) || trim($this->data[$field]) === '') {
            $this->errors[] = $message ?? ucfirst($field) . ' không được để trống';
        }
        return $this;
    }

    /**
     * Validate định dạng email
     */
    public function email($field, $message = null)
    {
        if (isset($this->data[$field]) && !filter_var($this->data[$field], FILTER_VALIDATE_EMAIL)) {
            $this->errors[] = $message ?? 'Email không hợp lệ';
        }
        return $this;
    }

    /**
     * Validate độ dài tối thiểu
     */
    public function minLength($field, $length, $message = null)
    {
        if (isset($this->data[$field]) && strlen($this->data[$field]) < $length) {
            $this->errors[] = $message ?? ucfirst($field) . " phải có ít nhất {$length} ký tự";
        }
        return $this;
    }

    /**
     * Validate khớp với field khác (vd: confirm_password)
     */
    public function matches($field, $matchField, $message = null)
    {
        if (isset($this->data[$field]) && isset($this->data[$matchField]) && 
            $this->data[$field] !== $this->data[$matchField]) {
            $this->errors[] = $message ?? ucfirst($field) . ' không khớp';
        }
        return $this;
    }

    /**
     * Validate tuỳ biến
     */
    public function custom(callable $callback, $message)
    {
        if (!$callback($this->data)) {
            $this->errors[] = $message;
        }
        return $this;
    }

    /**
     * Kiểm tra validate có pass hay không
     */
    public function passes()
    {
        return empty($this->errors);
    }

    /**
     * Kiểm tra validate có fail hay không
     */
    public function fails()
    {
        return !$this->passes();
    }

    /**
     * Lấy toàn bộ lỗi validate
     */
    public function getErrors()
    {
        return $this->errors;
    }
}