# Phone Store Backend - PHP Version 🐱

Đây là phiên bản PHP của backend Node.js, được chuyển đổi hoàn chỉnh bởi mèo yêu quý! Meo meo~ 🐾

## 📋 Tổng Quan

Backend API RESTful cho ứng dụng bán điện thoại, được viết bằng PHP với:
- **PDO** cho database connection
- **JWT** (Firebase PHP-JWT) cho authentication
- **Composer** cho dependency management
- **Apache/Nginx** web server

## ✨ Tính Năng Đã Chuyển Đổi

### 8 Routes Modules:
1. ✅ **auth.php** - Authentication (Register, Login, Profile, Change Password)
2. ✅ **users.php** - User management (Admin only)
3. ✅ **categories.php** - Category management
4. ✅ **products.php** - Product CRUD with filters & pagination
5. ✅ **cart.php** - Shopping cart management
6. ✅ **orders.php** - Order creation and tracking
7. ✅ **reviews.php** - Product reviews
8. ✅ **admin.php** - Admin dashboard & management

## 🚀 Cài Đặt

### Yêu Cầu Hệ Thống
- PHP >= 7.4
- MySQL >= 8.0
- Composer
- Apache/Nginx web server

### Bước 1: Cài Dependencies
```bash
cd backend_php
composer install
```

### Bước 2: Cấu Hình Environment
```bash
cp .env.example .env
# Chỉnh sửa .env với thông tin database của bạn
```

### Bước 3: Setup Database
```bash
# Sử dụng cùng database với Node.js version
mysql -u root -p < ../database/setup.sql
```

### Bước 4: Chạy Server

#### Với PHP Built-in Server (Development):
```bash
php -S localhost:8000
```

#### Với Apache:
```bash
# Copy project vào htdocs
# Truy cập: http://localhost/backend_php/
```

#### Với Nginx:
```nginx
server {
    listen 8000;
    server_name localhost;
    root /path/to/backend_php;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php7.4-fpm.sock;
        fastcgi_index index.php;
        include fastcgi_params;
    }
}
```

## 📁 Cấu Trúc Thư Mục

```
backend_php/
├── config/
│   └── database.php          # Database connection (PDO Singleton)
├── middleware/
│   └── auth.php              # JWT authentication & authorization
├── routes/                   # API Routes (8 modules)
│   ├── auth.php             # Authentication routes
│   ├── users.php            # User management (Admin)
│   ├── categories.php       # Category management
│   ├── products.php         # Product CRUD + filters
│   ├── cart.php             # Shopping cart
│   ├── orders.php           # Order processing
│   ├── reviews.php          # Product reviews
│   └── admin.php            # Admin dashboard
├── utils/
│   └── helpers.php           # Helper functions (30+ utilities)
├── uploads/                  # Uploaded files
├── logs/                     # Error logs
├── vendor/                   # Composer dependencies
├── .env                      # Environment variables
├── .env.example              # Environment template
├── .htaccess                 # Apache rewrite rules
├── index.php                 # Main entry point (router)
├── composer.json             # Dependencies
└── README.md                 # This file
```

## 🔌 API Endpoints

### 📝 Tổng Hợp Routes

| Module | Endpoint | Method | Auth | Description |
|--------|----------|--------|------|-------------|
| **Auth** | `/api/auth/register` | POST | ❌ | Đăng ký tài khoản |
| | `/api/auth/login` | POST | ❌ | Đăng nhập |
| | `/api/auth/profile` | GET | ✅ | Lấy profile |
| | `/api/auth/profile` | PUT | ✅ | Cập nhật profile |
| | `/api/auth/change-password` | PUT | ✅ | Đổi mật khẩu |
| | `/api/auth/verify` | GET | ✅ | Verify token |
| **Users** | `/api/users` | GET | 👑 Admin | Lấy tất cả users |
| | `/api/users/:id` | GET | 👑 Admin | Lấy user theo ID |
| **Categories** | `/api/categories` | GET | ❌ | Lấy tất cả categories |
| | `/api/categories/:id` | GET | ❌ | Lấy category theo ID |
| | `/api/categories` | POST | 👑 Admin | Tạo category mới |
| **Products** | `/api/products` | GET | ❌ | Lấy products (có filters) |
| | `/api/products/:id` | GET | ❌ | Lấy product chi tiết |
| | `/api/products` | POST | 👑 Admin | Tạo product mới |
| | `/api/products/:id` | PUT | 👑 Admin | Cập nhật product |
| | `/api/products/:id` | DELETE | 👑 Admin | Xóa product |
| **Cart** | `/api/cart` | GET | ✅ | Lấy giỏ hàng |
| | `/api/cart/add` | POST | ✅ | Thêm vào giỏ |
| | `/api/cart/:id` | PUT | ✅ | Cập nhật số lượng |
| | `/api/cart/:id` | DELETE | ✅ | Xóa khỏi giỏ |
| | `/api/cart` | DELETE | ✅ | Xóa toàn bộ giỏ |
| **Orders** | `/api/orders` | POST | ✅ | Tạo đơn hàng |
| | `/api/orders` | GET | ✅ | Lấy đơn hàng của user |
| | `/api/orders/:id` | GET | ✅ | Chi tiết đơn hàng |
| **Reviews** | `/api/reviews/product/:id` | GET | ❌ | Lấy reviews của product |
| | `/api/reviews` | POST | ✅ | Tạo review |
| **Admin** | `/api/admin/dashboard` | GET | 👑 Admin | Dashboard stats |
| | `/api/admin/orders` | GET | 👑 Admin | Quản lý orders |
| | `/api/admin/orders/:id` | GET | 👑 Admin | Chi tiết order |
| | `/api/admin/orders/:id/status` | PUT | 👑 Admin | Cập nhật status |
| | `/api/admin/orders` | POST | 👑 Admin | Tạo order thủ công |
| | `/api/admin/users/:id` | PUT | 👑 Admin | Cập nhật user |
| | `/api/admin/users/:id` | DELETE | 👑 Admin | Xóa user |

### 📖 Chi Tiết API

#### Authentication

**Register:**
```http
POST /api/auth/register
Content-Type: application/json

{
    "name": "Nguyen Van A",
    "email": "nguyenvana@gmail.com",
    "password": "password123",
    "phone": "0123456789",
    "address": "123 Main St, Hanoi"
}
```

**Login:**
```http
POST /api/auth/login
Content-Type: application/json

{
    "email": "admin@phonestore.com",
    "password": "password"
}
```

**Response:**
```json
{
    "success": true,
    "message": "Login successful",
    "data": {
        "user": {
            "id": 1,
            "name": "Admin User",
            "email": "admin@phonestore.com",
            "role": "admin"
        },
        "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..."
    }
}
```

## 🔐 Authentication

### JWT Token Format
```
Authorization: Bearer <your-jwt-token>
```

### Token Payload
```json
{
    "id": 1,
    "email": "admin@phonestore.com",
    "role": "admin",
    "iat": 1234567890,
    "exp": 1234567890
}
```

## 🛠️ So Sánh Node.js vs PHP

### Node.js Version:
```javascript
const express = require('express');
const router = express.Router();

router.get('/', authenticateToken, requireAdmin, async (req, res) => {
    const [users] = await pool.execute('SELECT * FROM users');
    successResponse(res, users, 'Success');
});
```

### PHP Version:
```php
<?php
$user = authenticateToken();
requireAdmin($user);

$stmt = $db->prepare('SELECT * FROM users');
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

successResponse($users, 'Success');
```

## 📊 Tính Năng Đã Chuyển Đổi

- ✅ Database connection (mysql2 → PDO)
- ✅ JWT authentication (jsonwebtoken → firebase/php-jwt)
- ✅ Middleware pattern (Express → PHP functions)
- ✅ Error handling (try-catch)
- ✅ Response helpers (successResponse, errorResponse)
- ✅ Environment variables (.env)
- ✅ Password hashing (bcrypt → password_hash)
- ✅ Input validation
- ✅ CORS support
- ✅ Security headers

## 🔧 Troubleshooting

### Lỗi: "Database connection failed"
```bash
# Kiểm tra MySQL đang chạy
sudo service mysql status

# Kiểm tra credentials trong .env
cat .env
```

### Lỗi: "JWT library not found"
```bash
# Cài lại dependencies
composer install
```

### Lỗi: "Permission denied" khi upload
```bash
# Cấp quyền cho thư mục uploads
chmod 755 uploads/
```

## 📝 Notes

- Code được chuyển đổi từ Node.js Express sang PHP thuần
- Sử dụng PDO thay vì mysql2
- Sử dụng Firebase JWT library thay vì jsonwebtoken
- Middleware được implement bằng functions thay vì Express middleware
- Response format giống hệt Node.js version

## 🐱 Credits

Converted with love by Mèo AI Assistant! Meo meo~ 🐾

---

**Original Node.js Version**: `backend/routes/users.js`  
**PHP Version**: `backend_php/routes/users.php`  
**Conversion Date**: 2025-10-20

