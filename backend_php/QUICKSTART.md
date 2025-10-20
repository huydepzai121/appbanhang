# 🚀 Quick Start - Khắc Phục Lỗi Nhanh

## ❌ LỖI: "php is not recognized"

### Nguyên nhân
Máy tính chưa cài PHP hoặc PHP chưa có trong PATH

### Giải pháp nhanh nhất

#### Cách 1: Cài XAMPP (Khuyến nghị)
1. Download: https://www.apachefriends.org/download.html
2. Cài đặt XAMPP
3. Thêm vào PATH:
   - Mở: Control Panel → System → Advanced → Environment Variables
   - Thêm vào PATH: `C:\xampp\php`
4. Restart terminal
5. Test: `php -v`

#### Cách 2: Cài Laragon (Dễ nhất)
1. Download: https://laragon.org/download/
2. Cài đặt (tự động setup mọi thứ)
3. PHP tự động có trong PATH
4. Test: `php -v`

---

## 🔧 Setup Nhanh (Sau khi cài PHP)

### Bước 1: Chạy script tự động
```bash
cd D:/appbanhang/backend_php
setup.bat
```

Script sẽ tự động:
- ✅ Check PHP
- ✅ Check Composer
- ✅ Install dependencies
- ✅ Tạo .env file
- ✅ Tạo thư mục cần thiết
- ✅ Kiểm tra cấu hình

### Bước 2: Setup Database
```bash
# Mở MySQL (XAMPP Control Panel → Start MySQL)
mysql -u root -p

# Tạo database
CREATE DATABASE phone_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# Import schema
USE phone_store;
SOURCE D:/appbanhang/database/schema.sql;

# Thoát
exit;
```

### Bước 3: Chạy Server
```bash
php -S localhost:8000
```

### Bước 4: Test
Mở browser: http://localhost:8000/api

Nên thấy:
```json
{
    "success": true,
    "message": "Phone Store API - PHP Version",
    "version": "1.0.0"
}
```

---

## 🐛 Các Lỗi Khác

### Lỗi: "composer not found"
**Giải pháp**: Cài Composer
- Download: https://getcomposer.org/Composer-Setup.exe
- Cài đặt và restart terminal

### Lỗi: "vendor/autoload.php not found"
**Giải pháp**:
```bash
composer install
```

### Lỗi: "Database connection failed"
**Giải pháp**:
1. Start MySQL (XAMPP/Laragon)
2. Tạo database `phone_store`
3. Check file `.env` có đúng thông tin không

### Lỗi: "Class 'PDO' not found"
**Giải pháp**: Enable PDO extension
1. Mở `php.ini`
2. Bỏ comment: `extension=pdo_mysql`
3. Restart Apache

---

## 📋 Checklist

- [ ] PHP đã cài (7.4+)
- [ ] Composer đã cài
- [ ] MySQL đang chạy
- [ ] Database `phone_store` đã tạo
- [ ] Schema đã import
- [ ] File `.env` đã tạo
- [ ] `composer install` đã chạy
- [ ] Server đã start

---

## 🆘 Vẫn Lỗi?

Chạy script kiểm tra:
```bash
php check-setup.php
```

Hoặc xem hướng dẫn chi tiết: `INSTALLATION.md`

Meo meo! 🐱

