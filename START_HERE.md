# 🚀 BẮT ĐẦU TẠI ĐÂY - START HERE

## ❌ VẤN ĐỀ: "Ấn Run vẫn chưa chạy được"

**Nguyên nhân:** PHP chưa được cài đặt trên máy tính!

---

## ✅ GIẢI PHÁP NHANH (10 PHÚT)

### 🎯 BƯỚC 1: CÀI XAMPP (5 phút)

**Download XAMPP:**
1. Mở browser
2. Vào: https://www.apachefriends.org/download.html
3. Click **Download** (XAMPP for Windows - PHP 8.2)
4. Chạy file installer vừa tải

**Cài đặt:**
1. Click **Next** → **Next**
2. Chọn thư mục: `C:\xampp` (mặc định)
3. Click **Next** → **Install**
4. Đợi 3-5 phút
5. Click **Finish**

**Start MySQL:**
1. Mở **XAMPP Control Panel** (tự động mở sau khi cài)
2. Click nút **Start** bên cạnh **MySQL**
3. Đợi đến khi thấy chữ màu xanh

---

### 🎯 BƯỚC 2: THÊM PHP VÀO PATH (2 phút)

**Cách nhanh:**
1. Nhấn `Win + R`
2. Gõ: `sysdm.cpl`
3. Enter
4. Tab **Advanced** → Click **Environment Variables**
5. Trong **System variables**, tìm **Path** → Click **Edit**
6. Click **New**
7. Gõ: `C:\xampp\php`
8. Click **OK** → **OK** → **OK**

**Restart terminal:**
- Đóng tất cả terminal/CMD đang mở
- Mở terminal mới

---

### 🎯 BƯỚC 3: KIỂM TRA PHP (10 giây)

Mở **CMD mới** và gõ:

```bash
php -v
```

**Nếu thấy:**
```
PHP 8.2.x (cli) (built: ...)
```

→ **Thành công!** ✅ Chuyển sang bước 4

**Nếu vẫn lỗi:**
→ Restart máy tính và thử lại

---

### 🎯 BƯỚC 4: CÀI COMPOSER (2 phút)

**Download:**
1. Vào: https://getcomposer.org/download/
2. Click **Composer-Setup.exe**
3. Chạy file installer

**Cài đặt:**
1. Chọn PHP: `C:\xampp\php\php.exe`
2. Click **Next** → **Install**
3. Đợi 1-2 phút
4. Click **Finish**

**Kiểm tra:**
```bash
composer --version
```

---

### 🎯 BƯỚC 5: CHẠY SCRIPT TỰ ĐỘNG (1 phút)

**Cách 1: Double click**
```
Double click file: auto-setup-php.bat
```

**Cách 2: Từ CMD**
```bash
cd D:\appbanhang
auto-setup-php.bat
```

Script sẽ tự động:
- ✅ Kiểm tra PHP và Composer
- ✅ Tạo file `.env`
- ✅ Cài dependencies (`composer install`)
- ✅ Kiểm tra MySQL
- ✅ Hướng dẫn tạo database

**Làm theo hướng dẫn trên màn hình!**

---

### 🎯 BƯỚC 6: TẠO DATABASE (2 phút)

**Mở phpMyAdmin:**
1. Mở browser
2. Vào: http://localhost/phpmyadmin
3. Username: `root`
4. Password: (để trống)
5. Click **Go**

**Tạo database:**
1. Click tab **SQL**
2. Copy và paste:
   ```sql
   CREATE DATABASE phone_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
3. Click **Go**

**Import schema:**
1. Click database **phone_store** (bên trái)
2. Click tab **Import**
3. Click **Choose File**
4. Chọn: `D:\appbanhang\database\schema.sql`
5. Click **Go**
6. Đợi đến khi thấy "Import has been successfully finished"

**Import data:**
1. Click tab **Import** lần nữa
2. Click **Choose File**
3. Chọn: `D:\appbanhang\database\sample_data.sql`
4. Click **Go**

---

### 🎯 BƯỚC 7: START SERVER (10 giây)

```bash
cd D:\appbanhang\backend_php
php -S localhost:8000
```

**Kết quả:**
```
PHP 8.2.x Development Server (http://localhost:8000) started
```

**Giữ terminal này mở!** Đừng đóng!

---

### 🎯 BƯỚC 8: TEST (10 giây)

**Mở browser mới**, vào:
```
http://localhost:8000/api/products
```

**Nếu thấy JSON:**
```json
{
    "success": true,
    "message": "Products retrieved successfully",
    "data": {...}
}
```
v  
→ **THÀNH CÔNG!** 🎉🎉🎉

---

## 📱 CẬP NHẬT FLUTTER APP

Sau khi backend chạy, cập nhật Flutter:

**File:** `mobile_app/lib/constants/api_constants.dart`

**Nếu test trên emulator:**
```dart
static const bool _useRealDevice = false;  // Emulator
```

**Nếu test trên điện thoại thật:**
```dart
static const bool _useRealDevice = true;   // Real device
static const String _computerIp = '192.168.11.104';  // IP máy tính
```

**Hot reload:**
```bash
# Trong terminal Flutter, nhấn:
r
```

**Test login:**
- Email: `admin@phonestore.com`
- Password: `password`

---

## 📋 CHECKLIST NHANH

- [ ] Cài XAMPP
- [ ] Start MySQL trong XAMPP Control Panel
- [ ] Thêm `C:\xampp\php` vào PATH
- [ ] Restart terminal
- [ ] Test `php -v` → OK
- [ ] Cài Composer
- [ ] Test `composer --version` → OK
- [ ] Chạy `auto-setup-php.bat`
- [ ] Tạo database `phone_store` trong phpMyAdmin
- [ ] Import `schema.sql`
- [ ] Import `sample_data.sql`
- [ ] Start server: `php -S localhost:8000`
- [ ] Test: http://localhost:8000/api/products
- [ ] Cập nhật Flutter config
- [ ] Hot reload Flutter app
- [ ] Test login trong app

---

## 🐛 NẾU GẶP LỖI

### Lỗi: "php is not recognized" (sau khi cài XAMPP)

**Giải pháp:**
1. Kiểm tra đã thêm `C:\xampp\php` vào PATH chưa
2. Restart terminal (đóng và mở lại)
3. Thử lại: `php -v`
4. Nếu vẫn lỗi → Restart máy tính

---

### Lỗi: "composer is not recognized"

**Giải pháp:**
1. Cài lại Composer: https://getcomposer.org/download/
2. Restart terminal
3. Thử lại: `composer --version`

---

### Lỗi: "Database connection failed"

**Giải pháp:**
1. Mở XAMPP Control Panel
2. Click **Start** bên cạnh MySQL
3. Đợi đến khi thấy chữ màu xanh
4. Kiểm tra file `backend_php/.env`:
   ```env
   DB_HOST=localhost
   DB_NAME=phone_store
   DB_USER=root
   DB_PASSWORD=
   ```

---

### Lỗi: "Table doesn't exist"

**Giải pháp:**
1. Vào phpMyAdmin: http://localhost/phpmyadmin
2. Kiểm tra database `phone_store` có tồn tại không
3. Nếu chưa có → Tạo database
4. Import lại `schema.sql` và `sample_data.sql`

---

### Lỗi: "Class 'Firebase\JWT\JWT' not found"

**Giải pháp:**
```bash
cd backend_php
composer install
```

---

## 📞 TRỢ GIÚP

**Nếu vẫn gặp vấn đề:**

1. **Chạy script kiểm tra:**
   ```bash
   cd backend_php
   php check-setup.php
   ```

2. **Xem hướng dẫn chi tiết:**
   - `SETUP_PHP_NHANH.md` - Hướng dẫn setup
   - `backend_php/INSTALLATION.md` - Hướng dẫn cài đặt
   - `backend_php/ERROR_REPORT.md` - Các lỗi thường gặp

3. **Chạy script tự động:**
   ```bash
   auto-setup-php.bat
   ```

---

## 🎯 TÓM TẮT

**Để chạy được PHP backend, cần:**

1. ✅ **XAMPP** - Bao gồm PHP + MySQL
2. ✅ **PHP trong PATH** - Để chạy lệnh `php`
3. ✅ **Composer** - Để cài dependencies
4. ✅ **File `.env`** - Cấu hình database
5. ✅ **Database** - Tạo và import schema
6. ✅ **Start server** - `php -S localhost:8000`

**Thời gian:** ~10-15 phút

**Kết quả:** Backend chạy trên http://localhost:8000 🎉

---

## 🚀 BƯỚC TIẾP THEO

Sau khi backend chạy:

1. ✅ Test API với browser/Postman
2. ✅ Cập nhật Flutter config
3. ✅ Hot reload Flutter app
4. ✅ Test login trong app
5. ✅ Enjoy! 🎊

---

Meo meo! 🐱✨

**Chúc chủ setup thành công!**

