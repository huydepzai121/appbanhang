# 🗑️ HƯỚNG DẪN XÓA BACKEND NODE.JS

## 📋 TỔNG QUAN

Dự án đã chuyển hoàn toàn sang **PHP backend**, không cần Node.js backend nữa.

**Cần xóa:**
- ✅ `backend/` - Thư mục backend Node.js
- ✅ `compare-backends.js` - Script so sánh 2 backend
- ✅ `test-both-backends.bat` - Script test 2 backend
- ✅ `package.json` - Root package file
- ✅ `package-lock.json` - Root lock file
- ✅ `node_modules/` - Root dependencies

**Giữ lại:**
- ✅ `backend_php/` - PHP backend (đang dùng)
- ✅ `mobile_app/` - Flutter app
- ✅ `database/` - Database schema
- ✅ `docs/` - Documentation

---

## ⚠️ TRƯỚC KHI XÓA

### 1. Đóng tất cả chương trình đang mở thư mục backend

- ❌ Đóng **VSCode** (nếu đang mở thư mục `backend`)
- ❌ Đóng **File Explorer** (nếu đang mở thư mục `backend`)
- ❌ Đóng **Terminal** đang chạy trong thư mục `backend`

### 2. Stop backend server (nếu đang chạy)

Nếu có terminal đang chạy `npm run dev`, nhấn `Ctrl+C` để stop.

### 3. Backup (nếu cần)

Nếu chủ muốn giữ lại code Node.js để tham khảo:

```bash
# Copy thư mục backend ra ngoài
xcopy backend D:\backup\backend_nodejs /E /I /H
```

---

## 🚀 CÁCH XÓA

### Cách 1: Dùng Script (Khuyến nghị)

**Bước 1:** Đóng tất cả chương trình đang mở thư mục `backend`

**Bước 2:** Chạy script:

```bash
# Double click file:
remove-nodejs-backend.bat

# Hoặc chạy từ CMD:
cd D:\appbanhang
remove-nodejs-backend.bat
```

**Bước 3:** Làm theo hướng dẫn trên màn hình

Script sẽ tự động xóa tất cả file liên quan.

---

### Cách 2: Xóa thủ công

**Bước 1:** Mở File Explorer

**Bước 2:** Vào thư mục `D:\appbanhang`

**Bước 3:** Xóa các file/thư mục sau:

1. **Thư mục `backend`**
   - Click phải → Delete
   - Hoặc nhấn `Shift+Delete` để xóa vĩnh viễn

2. **File `compare-backends.js`**
   - Click phải → Delete

3. **File `test-both-backends.bat`**
   - Click phải → Delete

4. **File `package.json`** (ở root)
   - Click phải → Delete

5. **File `package-lock.json`** (ở root)
   - Click phải → Delete

6. **Thư mục `node_modules`** (ở root)
   - Click phải → Delete
   - ⚠️ Có thể mất vài phút vì có nhiều file

**Bước 4:** Xóa Recycle Bin (nếu muốn)

---

### Cách 3: Dùng PowerShell

**Bước 1:** Mở PowerShell **as Administrator**

**Bước 2:** Chạy lệnh:

```powershell
cd D:\appbanhang

# Xóa backend
Remove-Item -Path "backend" -Recurse -Force -ErrorAction SilentlyContinue

# Xóa các file khác
Remove-Item -Path "compare-backends.js" -Force -ErrorAction SilentlyContinue
Remove-Item -Path "test-both-backends.bat" -Force -ErrorAction SilentlyContinue
Remove-Item -Path "package.json" -Force -ErrorAction SilentlyContinue
Remove-Item -Path "package-lock.json" -Force -ErrorAction SilentlyContinue

# Xóa node_modules
Remove-Item -Path "node_modules" -Recurse -Force -ErrorAction SilentlyContinue

Write-Host "Done! Da xoa backend Node.js" -ForegroundColor Green
```

---

## 🐛 XỬ LÝ LỖI

### Lỗi: "The process cannot access the file"

**Nguyên nhân:** File/thư mục đang được sử dụng bởi chương trình khác

**Giải pháp:**

1. **Đóng VSCode:**
   - File → Exit
   - Hoặc `Alt+F4`

2. **Đóng File Explorer:**
   - Đóng tất cả cửa sổ File Explorer
   - Hoặc `Ctrl+W`

3. **Stop backend server:**
   - Tìm terminal đang chạy `npm run dev`
   - Nhấn `Ctrl+C`

4. **Restart Explorer:**
   ```bash
   # Mở Task Manager (Ctrl+Shift+Esc)
   # Tìm "Windows Explorer"
   # Click phải → Restart
   ```

5. **Thử lại:**
   ```bash
   remove-nodejs-backend.bat
   ```

---

### Lỗi: "Access denied"

**Nguyên nhân:** Không có quyền admin

**Giải pháp:**

1. Click phải vào `remove-nodejs-backend.bat`
2. Chọn **"Run as administrator"**
3. Chọn **Yes** khi có popup

---

### Lỗi: "Cannot remove node_modules"

**Nguyên nhân:** Đường dẫn file quá dài (Windows limitation)

**Giải pháp:**

**Cách 1: Dùng robocopy**
```bash
# Tạo thư mục rỗng
mkdir empty

# Sync để xóa
robocopy empty node_modules /MIR

# Xóa cả 2
rd /s /q empty
rd /s /q node_modules
```

**Cách 2: Dùng npm**
```bash
# Nếu npm còn
npm install -g rimraf
rimraf node_modules
```

**Cách 3: Xóa từng thư mục con**
```bash
cd node_modules
for /d %i in (*) do rd /s /q "%i"
cd ..
rd /s /q node_modules
```

---

## ✅ KIỂM TRA SAU KHI XÓA

### Các file/thư mục đã xóa:

```bash
# Kiểm tra
dir D:\appbanhang

# Không còn thấy:
# - backend/
# - compare-backends.js
# - test-both-backends.bat
# - package.json (root)
# - package-lock.json (root)
# - node_modules/ (root)
```

### Các file/thư mục còn lại:

```
D:\appbanhang\
├── backend_php/              ✅ PHP backend
├── mobile_app/               ✅ Flutter app
├── database/                 ✅ Database
├── docs/                     ✅ Documentation
├── FIX_CONNECTION_ERROR.md   ✅ Docs
├── HUONG_DAN_CHAY.md        ✅ Docs
├── HUONG_DAN_CHUYEN_DOI_PHP.md ✅ Docs
├── HUONG_DAN_XOA_BACKEND_NODEJS.md ✅ Docs (file này)
├── README.md                 ✅ Main readme
└── remove-nodejs-backend.bat ✅ Script (có thể xóa sau)
```

---

## 📊 DUNG LƯỢNG TIẾT KIỆM

Sau khi xóa, dự án sẽ nhẹ hơn khoảng:

- `backend/` - ~5-10 MB
- `backend/node_modules/` - ~100-200 MB
- `node_modules/` (root) - ~50-100 MB

**Tổng tiết kiệm:** ~150-300 MB

---

## 🔄 CẬP NHẬT DOCUMENTATION

Sau khi xóa backend Node.js, cần cập nhật các file docs:

### 1. File `README.md`

Xóa phần hướng dẫn về Node.js backend, chỉ giữ PHP backend.

### 2. File `HUONG_DAN_CHAY.md`

Xóa phần chạy Node.js backend.

### 3. File `mobile_app/lib/constants/api_constants.dart`

Xóa phần config cho Node.js:

```dart
// XÓA CÁC DÒNG NÀY:
static const bool _usePhpBackend = false;  // Không cần toggle nữa
static const String _nodeJsUrl = '...';    // Không cần Node.js URL

// CHỈ GIỮ:
static const String baseUrl = 'http://192.168.11.104:8000/api';  // PHP only
```

---

## 🎯 SAU KHI XÓA

### Dự án chỉ còn PHP backend:

```bash
# Start backend
cd backend_php
php -S localhost:8000

# Hoặc dùng XAMPP/Laragon
```

### Flutter app chỉ kết nối PHP:

```dart
// mobile_app/lib/constants/api_constants.dart
static const String baseUrl = 'http://192.168.11.104:8000/api';
```

### Không cần Node.js nữa:

- ❌ Không cần `npm install`
- ❌ Không cần `npm run dev`
- ❌ Không cần Node.js
- ✅ Chỉ cần PHP!

---

## 📝 CHECKLIST

### Trước khi xóa:
- [ ] Đã backup code Node.js (nếu cần)
- [ ] Đã đóng VSCode
- [ ] Đã đóng File Explorer
- [ ] Đã stop backend server
- [ ] Đã test PHP backend hoạt động tốt

### Xóa:
- [ ] Chạy `remove-nodejs-backend.bat`
- [ ] Hoặc xóa thủ công các file/thư mục

### Sau khi xóa:
- [ ] Kiểm tra các file đã xóa
- [ ] Cập nhật `api_constants.dart` (xóa Node.js config)
- [ ] Cập nhật `README.md`
- [ ] Cập nhật `HUONG_DAN_CHAY.md`
- [ ] Test Flutter app với PHP backend
- [ ] Xóa file `remove-nodejs-backend.bat` (nếu muốn)

---

## 🎉 HOÀN THÀNH

Sau khi xóa:
- ✅ Dự án gọn gàng hơn
- ✅ Tiết kiệm dung lượng
- ✅ Chỉ tập trung vào PHP backend
- ✅ Không còn confusion giữa 2 backend

**Chúc chủ thành công!** 🚀

Meo meo! 🐱✨

---

## 📞 HỖ TRỢ

Nếu gặp vấn đề khi xóa:

1. **Thử restart máy tính** - Đôi khi Windows lock file
2. **Dùng Safe Mode** - Boot vào Safe Mode rồi xóa
3. **Dùng Unlocker** - Tool để unlock file đang bị lock
4. **Xóa từng file nhỏ** - Thay vì xóa cả thư mục

Nếu vẫn không được, để lại thư mục `backend` và tiếp tục dùng PHP backend. Không ảnh hưởng gì!

