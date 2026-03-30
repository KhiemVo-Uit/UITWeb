# 🛒 Source - E-commerce Platform

[![PHP Version](https://img.shields.io/badge/PHP-7.4%2B-blue.svg)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-5.7%2B-orange.svg)](https://www.mysql.com/)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-purple.svg)](https://getbootstrap.com/)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

Ứng dụng thương mại điện tử toàn diện được xây dựng từ đầu theo kiến trúc **MVC thuần** với PHP, MySQL, và Bootstrap 5. Hệ thống bao gồm giao diện khách hàng hiện đại và bảng quản trị admin chuyên nghiệp.

---

## 📋 Mục lục

- [Tính năng chính](#✨-tính-năng-chính)
- [Công nghệ sử dụng](#-công-nghệ-sử-dụng)
- [Cấu trúc dự án](#-cấu-trúc-dự-án)
- [Cài đặt](#-cài-đặt)
- [Cấu hình](#-cấu-hình)
- [Database Schema](#-database-schema)
- [Endpoints & Routes](#-endpoints--routes)
- [Tính năng chi tiết](#-tính-năng-chi-tiết)
- [Hướng phát triển](#-hướng-phát-triển)
- [License](#-license)

---

## ✨ Tính năng chính

### 👤 Quản lý xác thực & tài khoản

- ✅ **Đăng ký tài khoản** với validation đầy đủ (email, mật khẩu, tên)
- ✅ **Đăng nhập/Đăng xuất** với session management an toàn
- ✅ **Remember Me** - Ghi nhớ đăng nhập tự động (30 ngày, token hash SHA256)
- ✅ **Quên mật khẩu** - Reset password qua email (hoặc link test local)
- ✅ **Quản lý hồ sơ** - Cập nhật thông tin cá nhân, đổi mật khẩu, quản lý avatar
- ✅ **Quản lý địa chỉ** - Thêm/sửa/xóa múi địa chỉ giao hàng, set mặc định

### 🛍️ Trải nghiệm mua sắm

- ✅ **Trang chủ** với banner slider, flash sale, sản phẩm nổi bật
- ✅ **Danh mục sản phẩm** - Xem theo loại, phân trang
- ✅ **Danh sách sản phẩm** với tìm kiếm, lọc theo danh mục, sắp xếp (giá, mới nhất)
- ✅ **Chi tiết sản phẩm** - Hình ảnh, mô tả, thông số kỹ thuật, kho hàng, giá
- ✅ **Hệ thống đánh giá (Reviews)** - Xem/viết đánh giá, xếp hạng sao (1-5)
- ✅ **Giỏ hàng** - Thêm/sửa/xóa sản phẩm, tính tổng tiền real-time
- ✅ **Flash Sale** - Sản phẩm khuyến mãi theo ngày, hiển thị countdown

### 📦 Quản lý đơn hàng

- ✅ **Checkout** - Chọn địa chỉ giao, xem tổng tiền, phí ship (tùy chọn)
- ✅ **Thanh toán ZaloPay** - Tích hợp cổng ZaloPay Sandbox/Production
- ✅ **Lịch sử đơn hàng** - Xem tất cả đơn đã đặt, trạng thái vận chuyển
- ✅ **Tra cứu đơn hàng** - Tìm kiếm đơn hàng theo mã (không cần login)
- ✅ **Hủy đơn hàng** - Hủy đơn chưa thanh toán

### 🔐 Admin Panel

- ✅ **Dashboard** - Thống kê doanh thu, số đơn hàng, khách hàng mới
- ✅ **Quản lý sản phẩm** - Thêm/sửa/xóa sản phẩm, upload ảnh, quản lý kho hàng
- ✅ **Thùng rác** - Xóa mềm sản phẩm, khôi phục lại
- ✅ **Flash Sale** - Tạo/sửa/xóa khuyến mãi theo ngày
- ✅ **Quản lý Banner** - Upload banner quảng cáo cho trang chủ
- ✅ **Xử lý đơn hàng** - Xem chi tiết, cập nhật trạng thái, xóa đơn
- ✅ **Quản lý người dùng** - Thêm/sửa/xóa tài khoản khách hàng

---

## 🛠️ Công nghệ sử dụng

| Công nghệ       | Phiên bản | Mục đích              |
| --------------- | --------- | --------------------- |
| **PHP**         | 7.4+      | Backend logic         |
| **MySQL**       | 5.7+      | Database              |
| **Bootstrap**   | 5.3       | Frontend framework    |
| **JavaScript**  | Vanilla   | Frontend logic        |
| **ZaloPay API** | Live      | Thanh toán trực tuyến |
| **Chart.js**    | 4.4       | Biểu đồ thống kê      |

---

## 📁 Cấu trúc dự án

```
Source/
│
├── 📂 app/                         # Mã ứng dụng (MVC)
│   ├── controllers/                # Xử lý logic
│   │   ├── AuthController.php      # Xác thực
│   │   ├── HomeController.php      # Trang chủ
│   │   ├── ProductController.php   # Sản phẩm
│   │   ├── CartController.php      # Giỏ hàng
│   │   ├── OrderController.php     # Đơn hàng
│   │   ├── PaymentController.php   # ZaloPay callback
│   │   ├── ReviewController.php    # Đánh giá
│   │   ├── UserController.php      # Hồ sơ
│   │   ├── AdminController.php     # Admin
│   │   └── BannerController.php    # Banner
│   │
│   ├── models/                     # Truy vấn Database
│   │   ├── User.php
│   │   ├── Product.php
│   │   ├── Category.php
│   │   ├── Order.php
│   │   ├── OrderItem.php
│   │   ├── Review.php
│   │   ├── FlashSale.php
│   │   ├── HomeBanner.php
│   │   ├── UserAddress.php
│   │   ├── RememberToken.php
│   │   └── PasswordReset.php
│   │
│   └── views/                      # Giao diện
│       ├── layouts/
│       ├── auth/
│       ├── home/
│       ├── products/
│       ├── cart/
│       ├── orders/
│       ├── admin/
│       ├── payment/
│       └── user/
│
├── 📂 config/                      # Cấu hình
│   ├── config.php
│   ├── database.php
│   └── zalopay.php
│
├── 📂 core/                        # Framework
│   ├── BaseController.php
│   ├── BaseModel.php
│   ├── Router.php
│   ├── Auth.php
│   ├── Validator.php
│   ├── Mailer.php
│   ├── Csrf.php
│   └── ZaloPayService.php
│
├── 📂 db/                          # Database
│   └── shop_db.sql
│
├── 📂 public/                      # Entry point
│   ├── index.php
│   ├── css/
│   ├── js/
│   └── uploads/
│
├── 📂 images/                      # Uploaded media
├── 📂 storage/                     # Storage
└── README.md
```

---

## 🚀 Cài đặt

### Yêu cầu hệ thống

- **PHP 7.4+** (mysqli, mbstring, json)
- **MySQL 5.7+** hoặc **MariaDB 10.2+**
- **Apache 2.4+** (mod_rewrite)

### Bước 1: Clone/Download

```bash
git clone <repository-url> Source
cd Source
```

### Bước 2: Tạo Database

```sql
CREATE DATABASE shop_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### Bước 3: Import SQL

```bash
mysql -u root -p shop_db < db/shop_db.sql
```

Hoặc dùng phpMyAdmin tại http://localhost/phpmyadmin

### Bước 4: Cấu hình Database

Sửa file `config/database.php`:

```php
private $host = 'localhost';
private $database = 'shop_db';
private $username = 'root';
private $password = '';
```

### Bước 5: Triển khai

**XAMPP:**

```bash
cp -r Source C:\xampp\htdocs\
# Truy cập: http://localhost/Source/
```

**PHP Built-in Server:**

```bash
php -S localhost:8080 -t public
# Truy cập: http://localhost:8080/
```

### Bước 6: Test

- **Trang chủ**: http://localhost/Source/
- **Admin**: http://localhost/Source/admin/dashboard
  - Email: `admin@shop.com`
  - Password: `admin123`

---

## ⚙️ Cấu hình

### Database Config (config/database.php)

```php
private $host = 'localhost';
private $database = 'shop_db';
private $username = 'root';
private $password = '';
```

### Mail Config (config/config.php)

```php
define('MAIL_FROM_ADDRESS', 'noreply@yourshop.com');
define('MAIL_FROM_NAME', 'UITWeb Shop');
```

### ZaloPay Config (config/zalopay.php)

```php
'app_id' => 'YOUR_APP_ID',
'key1' => 'YOUR_KEY1',
'key2' => 'YOUR_KEY2',
'endpoint' => 'https://sb-openapi.zalopay.vn/v2/create'
```

---

## 🗄️ Database Schema

### Main Tables

| Table              | Purpose      | Key Fields                          |
| ------------------ | ------------ | ----------------------------------- |
| `users`            | Người dùng   | id, email, password, is_admin       |
| `products`         | Sản phẩm     | id, name, price, stock, category_id |
| `categories`       | Danh mục     | id, name, slug                      |
| `orders`           | Đơn hàng     | id, user_id, total_amount, status   |
| `order_items`      | Chi tiết đơn | id, order_id, product_id, quantity  |
| `reviews`          | Đánh giá     | id, product_id, user_id, rating     |
| `flash_sale_items` | Flash Sale   | id, product_id, sale_date           |
| `home_banners`     | Banner       | id, position, image_url             |
| `user_addresses`   | Địa chỉ      | id, user_id, fullname, address      |
| `remember_tokens`  | Remember Me  | id, user_id, token_hash             |
| `password_resets`  | Reset token  | id, email, token                    |

---

## 🌐 Endpoints & Routes

### Public (không cần login)

```
GET  /                           # Trang chủ
GET  /products                   # Danh sách sản phẩm
GET  /products/show/{id}         # Chi tiết sản phẩm
GET  /auth/login                 # Form đăng nhập
POST /auth/do-login              # Xử lý đăng nhập
GET  /auth/register              # Form đăng ký
POST /auth/do-register           # Xử lý đăng ký
GET  /auth/forgot-password       # Quên mật khẩu
POST /auth/send-reset-link       # Gửi link reset
GET  /orders/track-order         # Tra cứu đơn
```

### Customer (cần login)

```
GET  /cart                       # Xem giỏ hàng
POST /cart/add                   # Thêm vào giỏ
POST /cart/update                # Cập nhật giỏ
POST /cart/remove                # Xóa khỏi giỏ
GET  /orders                     # Lịch sử đơn
GET  /orders/checkout            # Thanh toán
POST /orders/process-checkout    # Xử lý thanh toán
POST /reviews/store              # Viết đánh giá
GET  /user/profile               # Hồ sơ cá nhân
POST /user/update-profile        # Cập nhật hồ sơ
POST /user/change-password       # Đổi mật khẩu
```

### Admin (cần login + is_admin=1)

```
GET  /admin/dashboard            # Dashboard
GET  /admin/products             # Danh sách sản phẩm
POST /admin/save-product         # Lưu sản phẩm
POST /admin/delete-product/{id}  # Xóa sản phẩm
GET  /admin/flashsale            # Flash Sale
GET  /admin/orders               # Danh sách đơn
POST /admin/update-order-status  # Cập nhật trạng thái
GET  /admin/users                # Danh sách người dùng
POST /admin/save-user            # Lưu người dùng
```

---

## 🎯 Tính năng chi tiết

### Authentication

- ✅ Password hashing (bcrypt)
- ✅ CSRF token protection
- ✅ Session management
- ✅ Remember Me token (SHA256)
- ✅ Password reset qua email
- ✅ Input validation & sanitization

### Product Management

- ✅ Upload ảnh sản phẩm
- ✅ Thông số kỹ thuật (JSON)
- ✅ Quản lý kho hàng
- ✅ Giá gốc vs giá bán
- ✅ Soft delete (thùng rác)
- ✅ Tìm kiếm full-text
- ✅ Phân trang & sắp xếp

### Order Processing

- ✅ Tự động sinh mã đơn
- ✅ Thanh toán ZaloPay
- ✅ Tracking đơn hàng
- ✅ Hủy đơn chưa thanh toán
- ✅ Lịch sử đơn hàng

### Review System

- ✅ Xếp hạng 1-5 sao
- ✅ Bình luận chi tiết
- ✅ Chỉ người mua được review
- ✅ Chỉnh sửa/xóa review

### Admin Dashboard

- ✅ Thống kê doanh thu
- ✅ Số đơn hàng mới
- ✅ Khách hàng mới
- ✅ Biểu đồ Chart.js

---

## 🏗️ Kiến trúc MVC

### Controller Pattern

```php
class ProductController extends \BaseController {
    protected function before() {
        $this->requireLogin();  // Auth check
    }

    public function indexAction() {
        $products = $this->productModel->all();
        return $this->view('products/index', ['products' => $products]);
    }
}
```

### Model Pattern

```php
class Product extends \BaseModel {
    protected $table = 'products';

    public function getInStock($limit = 12) {
        // Custom query
    }
}
```

### View Pattern

```php
<?php ob_start(); ?>
<div>...content...</div>
<?php
$content = ob_get_clean();
require_once APP_PATH . '/views/layouts/main.php';
?>
```

---

## 🚢 Deployment

### Production Checklist

- [ ] Set `APP_DEBUG = false`
- [ ] Đổi database credentials
- [ ] Cấu hình SMTP thực tế
- [ ] Enable HTTPS
- [ ] Set `secure` cookie flag
- [ ] Cấu hình `.htaccess`
- [ ] Set permissions (755/644)
- [ ] Xóa `.git`, `.env`
- [ ] Enable error logging

### Apache Config

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule ^(.*)$ index.php?url=$1 [QSA,L]
</IfModule>
```

### Nginx Config

```nginx
location / {
    try_files $uri $uri/ /index.php?$query_string;
}
```

---

## 🐛 Troubleshooting

### Database Connection Error

- Kiểm tra MySQL đang chạy
- Kiểm tra credentials
- Kiểm tra database tồn tại
- Chạy lại SQL import

### "No route matched"

- Kiểm tra URL đúng
- Kiểm tra `.htaccess` tồn tại
- Kiểm tra `mod_rewrite` bật

### Permission Denied

- `chmod 755 storage/ images/`

### Email không gửi

- Kiểm tra SMTP config
- Kiểm tra firewall
- Kiểm tra app password

---

## 📝 Changelog

### Version 2.0 (January 2026)

- ✨ Rewrite codebase với OOP tốt hơn
- ✨ Cải thiện validation & error handling
- ✨ Tối ưu database queries
- 🐛 Fix bugs payment flow
- 🐛 Fix security issues

### Version 1.5 (December 2025)

- ➕ Flash Sale
- ➕ Banner management
- ➕ Reviews & ratings
- ➕ Remember Me
- 🎨 Improved UI

### Version 1.0 (November 2025)

- ✅ MVC architecture
- ✅ Authentication
- ✅ Product management
- ✅ Shopping cart
- ✅ Order management
- ✅ ZaloPay integration

---

## 🤝 Contributing

```bash
# Fork and clone
git checkout -b feature/YourFeature
git commit -m 'Add YourFeature'
git push origin feature/YourFeature
# Open Pull Request
```

---

## 📄 License

MIT License - Xem [LICENSE](LICENSE) file

```
Copyright (c) 2025 Source Team
```

---

## 👨‍💻 Team

**Source Development Team**

- University of Information Technology (UIT)
- Ho Chi Minh City, Vietnam

---

## 📞 Support

- **GitHub Issues**: [Create issue](../../issues/new)
- **Documentation**: [HƯỚNG*DẪN_CÀI*ĐẶT.md](HƯỚNG_DẪN_CÀI_ĐẶT.md)
- **Email**: support@source.com

---

<div align="center">

### ⭐ Nếu project này hữu ích, hãy cho chúng tôi một star! ⭐

Made with ❤️ by Source Team - 2025

</div>
