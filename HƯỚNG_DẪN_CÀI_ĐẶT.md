# HƯỚNG DẪN CÀI ĐẶT VÀ SỬ DỤNG - source

## 📋 Mục lục

1. [Yêu cầu hệ thống](#yêu-cầu-hệ-thống)
2. [Cài đặt](#cài-đặt)
3. [Cấu hình](#cấu-hình)
4. [Tài khoản Test](#tài-khoản-test)
5. [Cấu trúc dự án](#cấu-trúc-dự-án)
6. [Hướng dẫn sử dụng](#hướng-dẫn-sử-dụng)
7. [Tính năng chính](#tính-năng-chính)
8. [Xử lý sự cố](#xử-lý-sự-cố)

---

## 🖥️ Yêu cầu hệ thống

### Phần cứng tối thiểu:

- RAM: 2GB trở lên
- CPU: Processor đa nhân
- Dung lượng ổ cứng: 500MB trở lên

### Phần mềm cần thiết:

- **XAMPP** phiên bản 7.4 trở lên
  - Apache 2.4+
  - PHP 7.4+
  - MySQL 5.7 hoặc MariaDB 10.4+
- **Web Browser**: Chrome, Firefox, Safari, Edge (phiên bản mới nhất)
- **Text Editor/IDE**: VSCode, PHPStorm, Sublime Text, v.v.

---

## 📦 Cài đặt

### Bước 1: Cài đặt XAMPP

1. Truy cập [apache friends website](https://www.apachefriends.org)
2. Tải XAMPP phiên bản PHP 7.4 trở lên
3. Cài đặt XAMPP trong thư mục mặc định (C:\xampp trên Windows)
4. Khởi động XAMPP Control Panel

### Bước 2: Đặt dự án vào htdocs

1. Mở thư mục `C:\xampp\htdocs`
2. Tạo thư mục `source` (nếu chưa có)
3. Copy tất cả file của dự án vào thư mục `source`

### Bước 3: Khởi động dịch vụ

1. Mở **XAMPP Control Panel**
2. Nhấn **Start** cho **Apache**
3. Nhấn **Start** cho **MySQL**

Trạng thái sẽ thay đổi thành **Running** (xanh)

### Bước 4: Kiểm tra kết nối

- Truy cập http://localhost/source/public/
- Hoặc http://localhost/source/ (tùy cấu hình)

---

## ⚙️ Cấu hình

### Bước 1: Cấu hình Database

#### 1.1 Tạo Database

1. Truy cập **PhpMyAdmin**: http://localhost/phpmyadmin
2. Đăng nhập (mặc định: username = `root`, không có password)
3. Nhấn **New** để tạo database mới
4. Nhập tên database: **shop_db**
5. Chọn **Collation**: utf8mb4_unicode_ci
6. Nhấn **Create**

#### 1.2 Import SQL

1. Chọn database **shop_db** vừa tạo
2. Chuyển đến tab **Import**
3. Nhấn **Choose File** → chọn `db/shop_db.sql`
4. Nhấn **Import**

Hoặc dùng lệnh MySQL:

```bash
mysql -u root shop_db < db/shop_db.sql
```

### Bước 2: Cấu hình file config

#### 2.1 config/database.php

```php
define('DB_HOST', 'localhost');      // Địa chỉ server
define('DB_USER', 'root');           // Username MySQL
define('DB_PASS', '');               // Password MySQL (nếu có)
define('DB_NAME', 'shop_db');        // Tên database
define('DB_DRIVER', 'mysqli');       // Driver MySQL
define('DB_CHARSET', 'utf8mb4');     // Character set
```

#### 2.2 config/config.php

```php
define('APP_URL', 'http://localhost/source');      // URL ứng dụng
define('SITE_NAME', 'source');                     // Tên website
define('SITE_DESC', 'Ecommerce Platform');         // Mô tả website
define('PAGINATION_LIMIT', 12);                    // Số item/trang
define('UPLOAD_PATH', 'uploads/');                 // Thư mục upload
```

#### 2.3 config/zalopay.php

```php
define('ZALOPAY_APP_ID', 'YOUR_APP_ID');           // ZaloPay App ID
define('ZALOPAY_KEY1', 'YOUR_KEY1');               // ZaloPay Key1
define('ZALOPAY_KEY2', 'YOUR_KEY2');               // ZaloPay Key2
define('ZALOPAY_ENDPOINT', 'https://sandbox.zalopay.vn/api/v2');
```

### Bước 3: Cấu hình thư mục uploads

1. Tạo thư mục `uploads` nếu chưa có
2. Tạo các thư mục con:
   ```
   uploads/
   ├── avatars/
   ├── products/
   └── banners/
   ```
3. Cấp quyền ghi cho các thư mục:
   ```bash
   chmod -R 755 uploads/
   ```

### Bước 4: Cấu hình Email (tùy chọn)

Chỉnh sửa `config/config.php` để gửi email:

```php
define('MAIL_HOST', 'smtp.gmail.com');
define('MAIL_PORT', 587);
define('MAIL_USERNAME', 'your-email@gmail.com');
define('MAIL_PASSWORD', 'your-app-password');
define('MAIL_FROM', 'noreply@source.com');
define('MAIL_FROM_NAME', 'source');
```

---

## � Tài khoản Test

Để test chương trình, bạn có thể sử dụng 2 tài khoản sau:

### Tài khoản Admin:

| Thông tin     | Giá trị                                                    |
| ------------- | ---------------------------------------------------------- |
| **Email**     | admin@gmail.com                                            |
| **Mật khẩu**  | 123456                                                     |
| **Vai trò**   | Quản trị viên                                              |
| **Chức năng** | Quản lý sản phẩm, đơn hàng, người dùng, banner, flash sale |

### Tài khoản Khách hàng:

| Thông tin     | Giá trị                                       |
| ------------- | --------------------------------------------- |
| **Email**     | user1@gmail.com                               |
| **Mật khẩu**  | 123456                                        |
| **Vai trò**   | Khách hàng thường                             |
| **Chức năng** | Mua sắm, theo dõi đơn hàng, đánh giá sản phẩm |

### Cách sử dụng:

1. Truy cập http://localhost/source/public/
2. Nhấn **Đăng Nhập**
3. Nhập Email và Password từ bảng trên
4. Bạn sẽ được đăng nhập với tài khoản tương ứng

### Lưu ý:

- 🔑 Các tài khoản này chỉ dùng cho mục đích test
- 🛡️ Trên production, bạn nên thay đổi tất cả mật khẩu mặc định
- 👨‍💼 Tài khoản admin có quyền truy cập tất cả tính năng quản lý
- 👤 Tài khoản user là tài khoản khách hàng thường

---

## �📁 Cấu trúc dự án

```
source/
├── public/                          # Thư mục public (document root)
│   ├── index.php                   # Entry point chính
│   ├── css/                        # CSS files
│   │   ├── style.css               # Styles chính
│   │   └── admin.css               # Styles admin
│   ├── js/                         # JavaScript files
│   │   └── main.js                 # Scripts chính
│   └── uploads/                    # Thư mục upload
│       ├── avatars/                # Avatar người dùng
│       ├── products/               # Ảnh sản phẩm
│       └── banners/                # Banner quảng cáo
│
├── app/                            # Ứng dụng chính
│   ├── controllers/                # Controllers (xử lý logic)
│   │   ├── HomeController.php      # Trang chủ
│   │   ├── ProductController.php   # Quản lý sản phẩm
│   │   ├── CartController.php      # Giỏ hàng
│   │   ├── OrderController.php     # Đơn hàng
│   │   ├── UserController.php      # Thông tin người dùng
│   │   ├── AuthController.php      # Đăng nhập/Đăng ký
│   │   ├── PaymentController.php   # Thanh toán
│   │   ├── AdminController.php     # Admin quản lý
│   │   ├── BannerController.php    # Quản lý banner
│   │   └── ReviewController.php    # Đánh giá sản phẩm
│   │
│   ├── models/                     # Models (xử lý dữ liệu)
│   │   ├── User.php                # Model người dùng
│   │   ├── Product.php             # Model sản phẩm
│   │   ├── Category.php            # Model danh mục
│   │   ├── Cart.php                # Model giỏ hàng
│   │   ├── Order.php               # Model đơn hàng
│   │   ├── OrderItem.php           # Model chi tiết đơn
│   │   ├── Review.php              # Model đánh giá
│   │   ├── HomeBanner.php          # Model banner
│   │   ├── FlashSale.php           # Model flash sale
│   │   ├── UserAddress.php         # Model địa chỉ
│   │   ├── RememberToken.php       # Model token "nhớ tôi"
│   │   └── PasswordReset.php       # Model reset mật khẩu
│   │
│   └── views/                      # Views (giao diện)
│       ├── auth/                   # Trang xác thực
│       │   ├── login.php           # Đăng nhập
│       │   ├── register.php        # Đăng ký
│       │   ├── forgot-password.php # Quên mật khẩu
│       │   └── reset-password.php  # Đặt lại mật khẩu
│       ├── home/
│       │   └── index.php           # Trang chủ
│       ├── products/
│       │   ├── index.php           # Danh sách sản phẩm
│       │   └── show.php            # Chi tiết sản phẩm
│       ├── cart/
│       │   └── index.php           # Giỏ hàng
│       ├── orders/
│       │   ├── index.php           # Danh sách đơn hàng
│       │   ├── checkout.php        # Thanh toán
│       │   ├── show.php            # Chi tiết đơn hàng
│       │   ├── track-order.php     # Theo dõi đơn hàng
│       │   └── payment-qr.php      # Mã QR thanh toán
│       ├── user/
│       │   └── profile.php         # Hồ sơ người dùng
│       ├── admin/                  # Trang admin
│       │   ├── dashboard.php       # Bảng điều khiển
│       │   ├── products.php        # Quản lý sản phẩm
│       │   ├── products-trash.php  # Thùng rác sản phẩm
│       │   ├── product-form.php    # Form thêm/sửa
│       │   ├── categories.php      # Quản lý danh mục
│       │   ├── orders.php          # Quản lý đơn hàng
│       │   ├── users.php           # Quản lý người dùng
│       │   ├── user-form.php       # Form thêm/sửa người dùng
│       │   ├── banners.php         # Quản lý banner
│       │   └── flashsale.php       # Quản lý flash sale
│       ├── payment/
│       │   └── zalopay.php         # Trang ZaloPay
│       └── layouts/                # Layout chung
│           ├── main.php            # Layout chính
│           ├── admin.php           # Layout admin
│           └── auth.php            # Layout xác thực
│
├── core/                           # Core framework
│   ├── Router.php                  # Định tuyến
│   ├── BaseController.php          # Base controller
│   ├── BaseModel.php               # Base model
│   ├── Auth.php                    # Xác thực người dùng
│   ├── Validator.php               # Xác thực dữ liệu
│   ├── Csrf.php                    # Bảo vệ CSRF
│   ├── Mailer.php                  # Gửi email
│   └── ZaloPayService.php          # Dịch vụ ZaloPay
│
├── config/                         # Cấu hình
│   ├── config.php                  # Cấu hình chung
│   ├── database.php                # Cấu hình database
│   └── zalopay.php                 # Cấu hình ZaloPay
│
├── db/
│   └── shop_db.sql                # File backup database
│
├── storage/                        # Thư mục lưu trữ
│   └── (logs, cache, v.v.)
│
├── index.php                       # File redirect
├── README.md                       # Tài liệu dự án
└── HƯỚNG_DẪN_CÀI_ĐẶT.md          # File này
```

---

## 🚀 Hướng dẫn sử dụng

### A. Cho Khách hàng

#### 1. Tạo tài khoản

1. Truy cập http://localhost/source/public/
2. Nhấn **Đăng Ký** góc trên cùng phải
3. Điền:
   - Tên đầy đủ
   - Email
   - Mật khẩu (tối thiểu 6 ký tự)
4. Nhấn **Đăng Ký**

#### 2. Đăng nhập

1. Nhấn **Đăng Nhập**
2. Điền Email và Mật khẩu
3. Tích **Nhớ tôi** (nếu muốn)
4. Nhấn **Đăng Nhập**

#### 3. Mua sắm

1. **Duyệt sản phẩm**:

   - Xem tất cả sản phẩm trên trang chủ
   - Lọc theo danh mục
   - Tìm kiếm theo tên

2. **Xem chi tiết sản phẩm**:

   - Nhấn vào sản phẩm
   - Xem ảnh, mô tả, giá
   - Đọc các đánh giá từ người khác

3. **Thêm vào giỏ hàng**:

   - Chọn số lượng
   - Nhấn **Thêm vào giỏ**
   - Xem được cập nhật trên icon giỏ hàng

4. **Quản lý giỏ hàng**:
   - Truy cập **Giỏ hàng**
   - Thay đổi số lượng
   - Xoá sản phẩm
   - Xem tổng tiền

#### 4. Thanh toán

1. Từ giỏ hàng, nhấn **Tiến hành thanh toán**
2. Chọn/thêm địa chỉ giao hàng
3. Chọn phương thức thanh toán (ZaloPay hoặc COD)
4. Xem chi tiết đơn hàng
5. Nhấn **Xác nhận đơn**
6. Hoàn tất thanh toán (nếu ZaloPay)

#### 5. Theo dõi đơn hàng

1. Vào **Đơn hàng của tôi**
2. Xem trạng thái (Chờ, Đã xác nhận, Đang giao, Đã giao)
3. Xem chi tiết từng đơn
4. Nhận thông báo tự động

#### 6. Đánh giá sản phẩm

1. Vào **Đơn hàng của tôi** → **Chi tiết đơn**
2. Nhấn **Đánh giá** cho sản phẩm
3. Chọn số sao (1-5)
4. Viết nhận xét (tuỳ chọn)
5. Nhấn **Gửi đánh giá**

#### 7. Quản lý tài khoản

1. Nhấn vào avatar → **Hồ sơ**
2. Cập nhật:
   - Tên, Email, Số điện thoại
   - Ảnh đại diện
   - Địa chỉ
3. Đổi mật khẩu
4. Đăng xuất

### B. Cho Quản trị viên

#### 1. Truy cập Admin

1. Đăng nhập với tài khoản Admin
2. Truy cập http://localhost/source/public/admin/
3. Hoặc nhấn **Admin Dashboard** từ menu

#### 2. Quản lý sản phẩm

**Danh sách sản phẩm:**

- Xem tất cả sản phẩm
- Tìm kiếm, lọc theo danh mục
- Xem trạng thái (đang bán, ẩn)

**Thêm sản phẩm mới:**

1. Nhấn **Thêm sản phẩm**
2. Điền:
   - Tên sản phẩm
   - Danh mục
   - Giá gốc
   - Giá bán
   - Kho hàng
   - Mô tả
   - Ảnh sản phẩm
3. Nhấn **Thêm**

**Chỉnh sửa sản phẩm:**

1. Nhấn **Sửa** cạnh sản phẩm
2. Thay đổi thông tin
3. Nhấn **Cập nhật**

**Xoá sản phẩm:**

1. Nhấn **Xoá** → sản phẩm vào **Thùng rác**
2. Ở **Thùng rác**: nhấn **Xoá vĩnh viễn** hoặc **Khôi phục**

#### 3. Quản lý danh mục

1. Vào **Danh mục**
2. Xem danh sách danh mục
3. Thêm, sửa, xoá danh mục

#### 4. Quản lý đơn hàng

1. Vào **Đơn hàng**
2. Xem danh sách, lọc theo trạng thái
3. Nhấn vào đơn để xem chi tiết
4. Cập nhật trạng thái:
   - Chờ
   - Đã xác nhận
   - Đang giao
   - Đã giao
   - Huỷ

#### 5. Quản lý người dùng

1. Vào **Người dùng**
2. Xem danh sách khách hàng
3. Xem thông tin chi tiết
4. Chỉnh sửa thông tin người dùng
5. Khóa/mở khóa tài khoản (nếu cần)

#### 6. Quản lý Banner

1. Vào **Banner**
2. **Thêm banner mới:**
   - Tiêu đề
   - Ảnh (1920x600px được khuyến nghị)
   - Liên kết (tuỳ chọn)
   - Vị trí hiển thị
3. **Sắp xếp banner** kéo thả
4. **Kích hoạt/Vô hiệu hoá** banner

#### 7. Quản lý Flash Sale

1. Vào **Flash Sale**
2. **Tạo chiến dịch:**
   - Tên chiến dịch
   - Thời gian bắt đầu/kết thúc
   - Chọn sản phẩm
   - Tỷ lệ giảm giá
3. **Bật/Tắt** chiến dịch
4. Xem thống kê

#### 8. Dashboard

- Xem thống kê:
  - Tổng doanh thu
  - Số đơn hàng
  - Số sản phẩm
  - Số người dùng
- Xem biểu đồ bán hàng
- Xem hoạt động gần đây

---

## ✨ Tính năng chính

### Cho Khách hàng:

- ✅ Đăng ký/Đăng nhập
- ✅ Duyệt và tìm kiếm sản phẩm
- ✅ Lọc sản phẩm theo danh mục, giá
- ✅ Xem đánh giá sản phẩm
- ✅ Thêm vào giỏ hàng
- ✅ Thanh toán ZaloPay hoặc COD
- ✅ Theo dõi đơn hàng
- ✅ Đánh giá sản phẩm
- ✅ Quản lý tài khoản
- ✅ Quên mật khẩu/Đặt lại

### Cho Quản trị viên:

- ✅ Dashboard thống kê
- ✅ Quản lý sản phẩm (CRUD)
- ✅ Quản lý danh mục
- ✅ Quản lý đơn hàng
- ✅ Quản lý người dùng
- ✅ Quản lý banner quảng cáo
- ✅ Quản lý Flash Sale
- ✅ Báo cáo doanh thu

### Thanh toán:

- ✅ ZaloPay (Online)
- ✅ COD (Thanh toán khi nhận hàng)

---

## 🛠️ Xử lý sự cố

### Vấn đề: Không thể truy cập website

**Giải pháp:**

1. Kiểm tra Apache và MySQL đã chạy (xanh) trong XAMPP
2. Kiểm tra URL: http://localhost/source/public/
3. Kiểm tra file `public/index.php` tồn tại
4. Xem log: `C:\xampp\apache\logs\error.log`

### Vấn đề: Lỗi "Database Connection Error"

**Giải pháp:**

1. Kiểm tra MySQL đang chạy
2. Xác minh cấu hình trong `config/database.php`
3. Kiểm tra database `shop_db` tồn tại
4. Đảm bảo user `root` không có password hoặc password khớp
5. Chạy lệnh import SQL lại:
   ```bash
   mysql -u root shop_db < db/shop_db.sql
   ```

### Vấn đề: Lỗi 404 - Trang không tìm thấy

**Giải pháp:**

1. Kiểm tra file `.htaccess` trong `public/`
2. Bật mod_rewrite trong Apache:
   - Mở `C:\xampp\apache\conf\httpd.conf`
   - Tìm `#LoadModule rewrite_module`
   - Bỏ dấu `#` ở đầu
   - Khởi động lại Apache
3. Đảm bảo AllowOverride được bật

### Vấn đề: Không thể upload ảnh

**Giải pháp:**

1. Kiểm tra thư mục `uploads/` tồn tại
2. Cấp quyền 755 cho thư mục:
   - Windows: Chuột phải → Properties → Security → Edit
   - Unix/Linux: `chmod -R 755 uploads/`
3. Kiểm tra giới hạn upload php.ini:
   ```php
   upload_max_filesize = 10M
   post_max_size = 20M
   ```

### Vấn đề: Email không được gửi

**Giải pháp:**

1. Kiểm tra cấu hình SMTP trong `config/config.php`
2. Đảm bảo firewall không chặn cổng 587/465
3. Gmail: Bật "Less secure app access" hoặc dùng App Password
4. Kiểm tra logs gửi email

### Vấn đề: ZaloPay không hoạt động

**Giải pháp:**

1. Kiểm tra API keys trong `config/zalopay.php`
2. Đảm bảo sử dụng sandbox URL cho test
3. Kiểm tra URL callback được thiết lập trong ZaloPay dashboard
4. Xem logs thanh toán trong admin

### Vấn đề: Lỗi CSRF Token

**Giải pháp:**

1. Xóa session browser: Ctrl+Shift+Delete
2. Đăng xuất rồi đăng nhập lại
3. Kiểm tra session storage hoạt động
4. Bật cookies trong trình duyệt

### Vấn đề: Quên mật khẩu Admin

**Giải pháp:**

1. Truy cập PhpMyAdmin
2. Mở bảng `users`
3. Tìm người dùng Admin
4. Cập nhật password (hash MD5 hoặc bcrypt)
5. Hoặc chạy SQL:
   ```sql
   UPDATE users SET password = MD5('newpassword') WHERE id = 1;
   ```

---

## 📞 Hỗ trợ

Nếu gặp vấn đề:

1. Kiểm tra lại các bước cấu hình
2. Xem logs trong `storage/logs/`
3. Kiểm tra console browser (F12)
4. Liên hệ nhóm phát triển

---

## 📝 Ghi chú

- **Backup dữ liệu:** Thường xuyên backup `shop_db` qua PhpMyAdmin
- **Bảo mật:** Thay đổi mật khẩu MySQL mặc định trên production
- **Performance:** Tối ưu hóa ảnh sản phẩm trước khi upload
- **Cập nhật:** Kiểm tra cập nhật bảo mật thường xuyên

---

**Phiên bản:** 1.0  
**Cập nhật lần cuối:** 2026-01-15  
**Tác giả:** source Development Team
