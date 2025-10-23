# 🚀 SETUP PHP BACKEND - HƯỚNG DẪN NHANH

## ❌ VẤN ĐỀ HIỆN TẠI

Khi chạy PHP backend gặp lỗi:
```
php : The term 'php' is not recognized...
```

**Nguyên nhân:**
1. ❌ PHP chưa được cài đặt
2. ❌ File `.env` chưa tạo

---

## ✅ GIẢI PHÁP NHANH NHẤT (5 PHÚT)

### Bước 1: Cài XAMPP (Khuyến nghị)

**Download XAMPP:**
- Link: https://www.apachefriends.org/download.html
- Chọn: **XAMPP for Windows** (PHP 8.2)
- Dung lượng: ~150 MB

**Cài đặt:**
1. Chạy file installer
2. Chọn components:
   - ✅ Apache
   - ✅ MySQL
   - ✅ PHP
   - ✅ phpMyAdmin
3. Chọn thư mục cài: `C:\xampp` (mặc định)
4. Click **Next** → **Install**
5. Đợi 2-3 phút

**Sau khi cài:**
1. Mở **XAMPP Control Panel**
2. Start **Apache** (click nút Start)
3. Start **MySQL** (click nút Start)

---

### Bước 2: Thêm PHP vào PATH

**Cách 1: Tự động (Dùng script)**

Mèo sẽ tạo script tự động thêm PHP vào PATH.

**Cách 2: Thủ công**

1. Mở **System Properties**:
   - Nhấn `Win + R`
   - Gõ: `sysdm.cpl`
   - Enter

2. Tab **Advanced** → Click **Environment Variables**

3. Trong **System variables**, tìm **Path** → Click **Edit**

4. Click **New** → Thêm:
   ```
   C:\xampp\php
   ```

5. Click **OK** → **OK** → **OK**

6. **Restart terminal/CMD** để áp dụng

---

### Bước 3: Kiểm tra PHP

Mở **CMD mới** (quan trọng!) và chạy:

```bash
php -v
```

**Kết quả mong đợi:**
```
PHP 8.2.x (cli) (built: ...)
```

Nếu thấy → PHP đã cài thành công! ✅

---

### Bước 4: Tạo file `.env`

**Cách 1: Dùng CMD**

```bash
cd D:\appbanhang\backend_php
copy .env.example .env
```

**Cách 2: Dùng File Explorer**

1. Mở thư mục `D:\appbanhang\backend_php`
2. Copy file `.env.example`
3. Paste và đổi tên thành `.env`

**Sửa file `.env`:**

Mở file `.env` và sửa:

```env
# Database Configuration
DB_HOST=localhost
DB_PORT=3306
DB_NAME=phone_store
DB_USER=root
DB_PASSWORD=

# JWT Configuration
JWT_SECRET=your-secret-key-change-this-in-production-meomeomeo123456

# App Configuration
APP_ENV=development
APP_DEBUG=true
```

**Lưu ý:**
- `DB_PASSWORD=` để trống nếu dùng XAMPP (mặc định không có password)
- Nếu có password MySQL, điền vào

---

### Bước 5: Cài Composer (Nếu chưa có)

**Download Composer:**
- Link: https://getcomposer.org/download/
- Chọn: **Composer-Setup.exe** (Windows)

**Cài đặt:**
1. Chạy installer
2. Chọn PHP path: `C:\xampp\php\php.exe`
3. Click **Next** → **Install**
4. Đợi 1-2 phút

**Kiểm tra:**
```bash
composer --version
```

---

### Bước 6: Cài dependencies

```bash
cd D:\appbanhang\backend_php
composer install
```

**Đợi 1-2 phút** để Composer tải các packages.

---

### Bước 7: Tạo database

**Mở phpMyAdmin:**
1. Mở browser
2. Truy cập: http://localhost/phpmyadmin
3. Username: `root`
4. Password: (để trống)

**Tạo database:**
1. Click tab **SQL**
2. Copy và paste:

```sql
CREATE DATABASE IF NOT EXISTS phone_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE phone_store;
```

3. Click **Go**

**Import schema:**
1. Click database `phone_store` bên trái
2. Click tab **Import**
3. Click **Choose File**
4. Chọn file: `D:\appbanhang\database\schema.sql`
5. Click **Go**

**Import data mẫu:**
1. Click tab **Import** lần nữa
2. Chọn file: `D:\appbanhang\database\sample_data.sql`
3. Click **Go**

---

### Bước 8: Start PHP server

```bash
cd D:\appbanhang\backend_php
php -S localhost:8000
```

**Kết quả:**
```
PHP 8.2.x Development Server (http://localhost:8000) started
```

---

### Bước 9: Test backend

**Mở browser mới**, truy cập:

```
http://localhost:8000/api/products
```

**Nếu thấy JSON response** → Backend hoạt động! 🎉

```json
{
    "success": true,
    "message": "Products retrieved successfully",
    "data": {
        "totalItems": 12,
        "items": [...]
    }
}
```

---

## 🧪 TEST LOGIN

**Dùng Postman hoặc curl:**

```bash
curl -X POST http://localhost:8000/api/auth/login ^
  -H "Content-Type: application/json" ^
  -d "{\"email\":\"admin@phonestore.com\",\"password\":\"password\"}"
```

**Kết quả mong đợi:**
```json
{
    "success": true,
    "message": "Login successful",
    "data": {
        "user": {...},
        "token": "eyJ..."
    }
}
```

---

## 📱 CẬP NHẬT FLUTTER APP

Sau khi PHP backend chạy, cập nhật Flutter:

**File:** `mobile_app/lib/constants/api_constants.dart`

```dart
// Đổi IP thành localhost (nếu test trên máy tính)
static const String _computerIp = 'localhost';

// Hoặc giữ nguyên IP thật (nếu test trên điện thoại)
static const String _computerIp = '192.168.11.104';
```

**Hot reload Flutter app:**
```bash
# Trong terminal Flutter, nhấn:
r
```

---

## 📋 CHECKLIST

### Cài đặt:
- [ ] Cài XAMPP
- [ ] Start Apache và MySQL trong XAMPP
- [ ] Thêm PHP vào PATH
- [ ] Restart terminal
- [ ] Test `php -v` → Thành công
- [ ] Cài Composer
- [ ] Test `composer --version` → Thành công

### Setup project:
- [ ] Copy `.env.example` → `.env`
- [ ] Sửa thông tin database trong `.env`
- [ ] Chạy `composer install`
- [ ] Tạo database `phone_store`
- [ ] Import `schema.sql`
- [ ] Import `sample_data.sql`

### Chạy:
- [ ] `cd backend_php`
- [ ] `php -S localhost:8000`
- [ ] Test: http://localhost:8000/api/products
- [ ] Test login với Postman/curl

### Flutter:
- [ ] Cập nhật IP trong `api_constants.dart`
- [ ] Hot reload app
- [ ] Test login trong app

---

## 🐛 XỬ LÝ LỖI

### Lỗi: "php is not recognized" (sau khi cài XAMPP)

**Nguyên nhân:** Chưa restart terminal

**Giải pháp:**
1. Đóng terminal hiện tại
2. Mở terminal mới
3. Test lại: `php -v`

---

### Lỗi: "composer is not recognized"

**Nguyên nhân:** Composer chưa cài hoặc chưa trong PATH

**Giải pháp:**
1. Download: https://getcomposer.org/download/
2. Cài Composer-Setup.exe
3. Restart terminal
4. Test: `composer --version`

---

### Lỗi: "Database connection failed"

**Nguyên nhân:** MySQL chưa chạy hoặc `.env` sai

**Giải pháp:**
1. Mở XAMPP Control Panel
2. Start MySQL
3. Kiểm tra `.env`:
   ```env
   DB_HOST=localhost
   DB_NAME=phone_store
   DB_USER=root
   DB_PASSWORD=
   ```

---

### Lỗi: "Class 'Firebase\JWT\JWT' not found"

**Nguyên nhân:** Chưa chạy `composer install`

**Giải pháp:**
```bash
cd backend_php
composer install
```

---

### Lỗi: "Table doesn't exist"

**Nguyên nhân:** Chưa import schema

**Giải pháp:**
1. Mở phpMyAdmin: http://localhost/phpmyadmin
2. Chọn database `phone_store`
3. Import `database/schema.sql`
4. Import `database/sample_data.sql`

---

## 🎯 TÓM TẮT

**5 bước nhanh:**

1. **Cài XAMPP** → Start Apache + MySQL
2. **Thêm PHP vào PATH** → Restart terminal
3. **Tạo `.env`** → Copy từ `.env.example`
4. **Cài dependencies** → `composer install`
5. **Start server** → `php -S localhost:8000`

**Thời gian:** ~10-15 phút

**Kết quả:** Backend PHP chạy trên http://localhost:8000 🎉

---

## 📞 LIÊN HỆ

Nếu vẫn gặp lỗi, xem file:
- `backend_php/INSTALLATION.md` - Hướng dẫn chi tiết
- `backend_php/ERROR_REPORT.md` - Các lỗi thường gặp
- `backend_php/QUICKSTART.md` - Quick start

Hoặc chạy script kiểm tra:
```bash
cd backend_php
php check-setup.php
```

---

Meo meo! 🐱✨

