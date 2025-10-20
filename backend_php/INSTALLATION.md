# 🚀 Hướng Dẫn Cài Đặt & Khắc Phục Lỗi

## ❌ CÁC LỖI THƯỜNG GẶP

### Lỗi 1: PHP chưa được cài đặt
```
php : The term 'php' is not recognized...
```

**Nguyên nhân**: Máy tính chưa cài PHP hoặc PHP chưa được thêm vào PATH

**Giải pháp**:

#### Windows:

**Cách 1: Cài XAMPP (Khuyến nghị cho người mới)**
1. Download XAMPP: https://www.apachefriends.org/download.html
2. Cài đặt XAMPP (chọn Apache, MySQL, PHP)
3. Sau khi cài, thêm PHP vào PATH:
   - Mở System Properties → Environment Variables
   - Thêm vào PATH: `C:\xampp\php`
4. Restart terminal và test: `php -v`

**Cách 2: Cài PHP standalone**
1. Download PHP: https://windows.php.net/download/
2. Giải nén vào `C:\php`
3. Thêm `C:\php` vào PATH
4. Copy `php.ini-development` thành `php.ini`
5. Enable extensions trong php.ini:
   ```ini
   extension=pdo_mysql
   extension=mbstring
   extension=openssl
   ```

**Cách 3: Dùng Laragon (Dễ nhất)**
1. Download Laragon: https://laragon.org/download/
2. Cài đặt (tự động cài PHP, MySQL, Apache)
3. PHP sẽ tự động có trong PATH

#### Kiểm tra cài đặt:
```bash
php -v
# Nên thấy: PHP 7.4.x hoặc 8.x
```

---

### Lỗi 2: Composer chưa cài đặt

**Cài Composer**:

#### Windows:
1. Download: https://getcomposer.org/Composer-Setup.exe
2. Chạy installer (sẽ tự động tìm PHP)
3. Restart terminal
4. Test: `composer --version`

#### Hoặc dùng manual:
```bash
php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
php composer-setup.php
php -r "unlink('composer-setup.php');"
move composer.phar C:\Windows\composer.phar
```

Tạo file `composer.bat` trong `C:\Windows`:
```batch
@php "%~dp0composer.phar" %*
```

---

### Lỗi 3: Thiếu dependencies (vendor/autoload.php)

**Giải pháp**:
```bash
cd backend_php
composer install
```

Nếu lỗi "composer not found", cài Composer trước (xem Lỗi 2)

---

### Lỗi 4: Database connection failed

**Nguyên nhân**: MySQL chưa chạy hoặc thông tin kết nối sai

**Giải pháp**:

1. **Khởi động MySQL**:
   - XAMPP: Mở XAMPP Control Panel → Start MySQL
   - Laragon: Start All
   - Standalone: `net start mysql`

2. **Tạo database**:
   ```bash
   # Mở MySQL
   mysql -u root -p
   
   # Tạo database
   CREATE DATABASE phone_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   
   # Import schema
   USE phone_store;
   SOURCE D:/appbanhang/database/schema.sql;
   ```

3. **Cấu hình .env**:
   ```bash
   cd backend_php
   copy .env.example .env
   # Sửa file .env với thông tin database của bạn
   ```

---

### Lỗi 5: PDO extension not found

**Lỗi**:
```
Fatal error: Class 'PDO' not found
```

**Giải pháp**:

Mở file `php.ini` và bỏ comment (xóa dấu `;`):
```ini
extension=pdo_mysql
extension=mbstring
extension=openssl
```

Restart Apache/PHP-FPM

---

### Lỗi 6: JWT library not found

**Lỗi**:
```
Fatal error: Class 'Firebase\JWT\JWT' not found
```

**Giải pháp**:
```bash
cd backend_php
composer require firebase/php-jwt
```

---

## ✅ HƯỚNG DẪN CÀI ĐẶT ĐẦY ĐỦ

### Bước 1: Cài đặt môi trường

**Khuyến nghị: Dùng XAMPP hoặc Laragon**

#### XAMPP:
1. Download: https://www.apachefriends.org/
2. Cài đặt với Apache, MySQL, PHP
3. Start Apache và MySQL từ XAMPP Control Panel

#### Laragon:
1. Download: https://laragon.org/
2. Cài đặt (full package)
3. Start All

### Bước 2: Cài Composer
1. Download: https://getcomposer.org/Composer-Setup.exe
2. Cài đặt
3. Test: `composer --version`

### Bước 3: Setup project

```bash
# Di chuyển vào thư mục
cd D:/appbanhang/backend_php

# Cài dependencies
composer install

# Tạo file .env
copy .env.example .env

# Sửa file .env với thông tin của bạn
notepad .env
```

### Bước 4: Setup database

```bash
# Mở MySQL
mysql -u root -p

# Tạo database
CREATE DATABASE phone_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# Import schema
USE phone_store;
SOURCE D:/appbanhang/database/schema.sql;

# Thoát
exit;
```

### Bước 5: Chạy server

**Cách 1: PHP Built-in Server (Development)**
```bash
cd D:/appbanhang/backend_php
php -S localhost:8000
```

**Cách 2: XAMPP**
```bash
# Copy project vào htdocs
xcopy /E /I D:\appbanhang\backend_php C:\xampp\htdocs\backend_php

# Truy cập: http://localhost/backend_php/
```

**Cách 3: Laragon**
```bash
# Copy project vào www
xcopy /E /I D:\appbanhang\backend_php C:\laragon\www\backend_php

# Laragon tự động tạo virtual host
# Truy cập: http://backend_php.test
```

### Bước 6: Test API

```bash
# Test root endpoint
curl http://localhost:8000/api

# Hoặc mở browser:
http://localhost:8000/api
```

Nên thấy:
```json
{
    "success": true,
    "message": "Phone Store API - PHP Version",
    "version": "1.0.0",
    "endpoints": { ... }
}
```

---

## 🧪 TESTING

### Test với Postman

1. **Import collection** (tạo từ Node.js version)
2. **Change base URL** thành `http://localhost:8000`
3. **Test endpoints**:

#### Register:
```http
POST http://localhost:8000/api/auth/register
Content-Type: application/json

{
    "name": "Test User",
    "email": "test@example.com",
    "password": "password123",
    "phone": "0123456789",
    "address": "123 Test St"
}
```

#### Login:
```http
POST http://localhost:8000/api/auth/login
Content-Type: application/json

{
    "email": "admin@phonestore.com",
    "password": "password"
}
```

#### Get Products:
```http
GET http://localhost:8000/api/products?page=1&limit=10
```

---

## 🔧 TROUBLESHOOTING

### Port 8000 đã được sử dụng

**Giải pháp**: Dùng port khác
```bash
php -S localhost:8080
```

### CORS errors

**Giải pháp**: Đã có trong code, nhưng nếu vẫn lỗi:
- Check browser console
- Thử disable browser extensions
- Dùng Postman thay vì browser

### 500 Internal Server Error

**Giải pháp**:
1. Check PHP error log:
   - XAMPP: `C:\xampp\php\logs\php_error_log`
   - Laragon: `C:\laragon\bin\php\php-x.x.x\error.log`

2. Enable error display trong `php.ini`:
   ```ini
   display_errors = On
   error_reporting = E_ALL
   ```

3. Check file permissions

### Database connection timeout

**Giải pháp**:
1. Check MySQL đang chạy:
   ```bash
   # Windows
   netstat -an | findstr :3306
   ```

2. Test connection:
   ```bash
   mysql -u root -p -h localhost
   ```

3. Check firewall settings

---

## 📝 CHECKLIST

Trước khi chạy, đảm bảo:

- [ ] PHP đã cài (version 7.4+)
- [ ] Composer đã cài
- [ ] MySQL đang chạy
- [ ] Database `phone_store` đã tạo
- [ ] Schema đã import
- [ ] File `.env` đã tạo và cấu hình đúng
- [ ] `composer install` đã chạy
- [ ] Folder `vendor` đã có
- [ ] Port 8000 (hoặc port khác) chưa bị chiếm

---

## 🎯 QUICK START (TL;DR)

```bash
# 1. Cài XAMPP/Laragon
# 2. Cài Composer
# 3. Setup project
cd D:/appbanhang/backend_php
composer install
copy .env.example .env

# 4. Setup database
mysql -u root -p
CREATE DATABASE phone_store;
USE phone_store;
SOURCE D:/appbanhang/database/schema.sql;
exit;

# 5. Chạy server
php -S localhost:8000

# 6. Test
# Mở browser: http://localhost:8000/api
```

---

## 📞 HỖ TRỢ

Nếu vẫn gặp lỗi, cung cấp thông tin:
1. Thông báo lỗi đầy đủ
2. PHP version (`php -v`)
3. Composer version (`composer --version`)
4. MySQL version (`mysql --version`)
5. Operating System

Meo meo! 🐱

