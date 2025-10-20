# 🔄 HƯỚNG DẪN CHUYỂN ĐỔI TỪ BACKEND NODE.JS SANG PHP

## 📊 TỔNG QUAN

Dự án hiện có **2 backend**:
- ✅ **backend/** - Node.js + Express (port 3000)
- ✅ **backend_php/** - PHP thuần (port 8000)

**Câu hỏi**: Flutter app có cần sửa code khi chuyển sang PHP?  
**Trả lời**: **KHÔNG!** Chỉ cần đổi 1 dòng cấu hình!

---

## ✅ ĐIỀU KHÔNG CẦN SỬA

### 1. Code Dart - 100% giữ nguyên
- ❌ KHÔNG sửa `lib/services/api_service.dart`
- ❌ KHÔNG sửa `lib/providers/*.dart`
- ❌ KHÔNG sửa `lib/models/*.dart`
- ❌ KHÔNG sửa `lib/screens/*.dart`
- ❌ KHÔNG sửa `pubspec.yaml`

### 2. Database - Dùng chung
- ✅ Cùng database `phone_store`
- ✅ Cùng schema
- ✅ Cùng dữ liệu

### 3. API Contract - 100% tương thích
- ✅ Cùng endpoints (`/api/auth/login`, `/api/products`, etc.)
- ✅ Cùng request format (JSON)
- ✅ Cùng response format (`{success, message, data}`)
- ✅ Cùng authentication (JWT Bearer token)

---

## 🔧 ĐIỀU DUY NHẤT CẦN SỬA

### File: `mobile_app/lib/constants/api_constants.dart`

**Chỉ đổi 1 dòng:**

```dart
// TỪ (Node.js - port 3000):
static const String baseUrl = 'http://10.0.2.2:3000/api';

// SANG (PHP - port 8000):
static const String baseUrl = 'http://10.0.2.2:8000/api';
```

**Hoặc nếu dùng XAMPP/Apache:**
```dart
static const String baseUrl = 'http://10.0.2.2/backend_php/api';
```

**Hoặc nếu dùng IP thật (cho thiết bị thật):**
```dart
static const String baseUrl = 'http://192.168.1.100:8000/api';
```

---

## 🚀 HƯỚNG DẪN CHUYỂN ĐỔI

### Option 1: Chuyển hoàn toàn sang PHP

#### Bước 1: Setup PHP Backend
```bash
# 1. Cài PHP (nếu chưa có)
# - XAMPP: https://www.apachefriends.org/
# - Laragon: https://laragon.org/

# 2. Cài dependencies
cd backend_php
composer install

# 3. Tạo .env
copy .env.example .env
# Sửa thông tin database trong .env

# 4. Kiểm tra setup
php check-setup.php

# 5. Start server
php -S localhost:8000
```

#### Bước 2: Đổi URL trong Flutter
```bash
# Mở file
mobile_app/lib/constants/api_constants.dart

# Đổi dòng 6:
static const String baseUrl = 'http://10.0.2.2:8000/api';
```

#### Bước 3: Restart Flutter App
```bash
cd mobile_app

# Hot restart (nhấn Shift + R trong terminal)
# Hoặc stop và chạy lại:
flutter run -d chrome
```

#### Bước 4: Test
- Login với: `admin@phonestore.com` / `password`
- Nếu login thành công → Hoàn tất! 🎉

---

### Option 2: Chạy song song cả 2 backend (Khuyến nghị)

Giữ cả 2 backend để dễ dàng so sánh và test.

#### Bước 1: Tạo config toggle

**Sửa file `mobile_app/lib/constants/api_constants.dart`:**

```dart
class ApiConstants {
  // ============================================
  // TOGGLE BACKEND: Đổi true/false để chuyển
  // ============================================
  static const bool usePhpBackend = false;  // false = Node.js, true = PHP
  
  // Backend URLs
  static const String nodeJsUrl = 'http://10.0.2.2:3000/api';  // Node.js
  static const String phpUrl = 'http://10.0.2.2:8000/api';      // PHP
  
  // Auto select based on toggle
  static String get baseUrl => usePhpBackend ? phpUrl : nodeJsUrl;
  
  // Rest of the code stays the same...
  static const String login = '$baseUrl/auth/login';
  static const String register = '$baseUrl/auth/register';
  // ...
}
```

**Lưu ý**: Vì Dart const không cho dùng conditional, cần đổi thành:

```dart
class ApiConstants {
  // Toggle backend
  static const bool _usePhp = false;  // Đổi true để dùng PHP
  
  // Base URLs
  static const String _nodeUrl = 'http://10.0.2.2:3000/api';
  static const String _phpUrl = 'http://10.0.2.2:8000/api';
  
  // Selected base URL
  static const String baseUrl = _usePhp ? _phpUrl : _nodeUrl;
  
  // Endpoints (không đổi)
  static const String login = '$baseUrl/auth/login';
  static const String register = '$baseUrl/auth/register';
  static const String profile = '$baseUrl/auth/profile';
  static const String changePassword = '$baseUrl/auth/change-password';
  static const String verifyToken = '$baseUrl/auth/verify';
  static const String products = '$baseUrl/products';
  static const String categories = '$baseUrl/categories';
  static const String cart = '$baseUrl/cart';
  static const String addToCart = '$baseUrl/cart/add';
  static const String orders = '$baseUrl/orders';
  static const String reviews = '$baseUrl/reviews';
  static const String users = '$baseUrl/users';
  static const String adminDashboard = '$baseUrl/admin/dashboard';
  static const String adminOrders = '$baseUrl/admin/orders';
  static const String adminUsers = '$baseUrl/admin/users';
  
  static String cartItem(int id) => '$baseUrl/cart/$id';
  static String get baseOrigin => baseUrl.replaceFirst('/api', '');
  
  static Map<String, String> get headers => {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
  };
  
  static Map<String, String> headersWithAuth(String token) => {
    ...headers,
    'Authorization': 'Bearer $token',
  };
}
```

#### Bước 2: Chạy cả 2 backend

**Terminal 1 - Node.js:**
```bash
cd backend
npm run dev
# Running on http://localhost:3000
```

**Terminal 2 - PHP:**
```bash
cd backend_php
php -S localhost:8000
# Running on http://localhost:8000
```

#### Bước 3: Toggle giữa 2 backend

**Dùng Node.js:**
```dart
static const bool _usePhp = false;  // Node.js
```

**Dùng PHP:**
```dart
static const bool _usePhp = true;   // PHP
```

**Hot reload:** Nhấn `r` trong terminal Flutter

---

## 📋 CHECKLIST CHUYỂN ĐỔI

### Trước khi chuyển:
- [ ] PHP đã cài đặt (`php -v`)
- [ ] Composer đã cài đặt (`composer --version`)
- [ ] MySQL đang chạy
- [ ] Database `phone_store` đã có dữ liệu

### Setup PHP backend:
- [ ] `cd backend_php`
- [ ] `composer install`
- [ ] `copy .env.example .env`
- [ ] Sửa `.env` với thông tin database
- [ ] `php check-setup.php` (kiểm tra)
- [ ] `php -S localhost:8000` (start server)

### Đổi Flutter config:
- [ ] Mở `mobile_app/lib/constants/api_constants.dart`
- [ ] Đổi `baseUrl` từ `:3000` → `:8000`
- [ ] Save file

### Test:
- [ ] Hot reload Flutter app (`r`)
- [ ] Test login
- [ ] Test xem products
- [ ] Test add to cart
- [ ] Test tạo order

---

## 🧪 SO SÁNH API RESPONSE

### Test Login - Cả 2 backend trả về giống nhau

**Request (giống nhau):**
```json
POST /api/auth/login
{
    "email": "admin@phonestore.com",
    "password": "password"
}
```

**Response Node.js:**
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

**Response PHP:**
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

**Kết luận:** GIỐNG HỆT! → Flutter code không cần đổi

---

## 🔍 KIỂM TRA TƯƠNG THÍCH

### Test tất cả endpoints:

```bash
# Node.js (port 3000)
curl http://localhost:3000/api/products
curl http://localhost:3000/api/categories

# PHP (port 8000)
curl http://localhost:8000/api/products
curl http://localhost:8000/api/categories

# So sánh response → Phải giống nhau
```

### Test với Postman:

1. Import collection từ `docs/API_DOCUMENTATION.md`
2. Tạo 2 environments:
   - **Node.js**: `baseUrl = http://localhost:3000/api`
   - **PHP**: `baseUrl = http://localhost:8000/api`
3. Chạy cùng request trên cả 2 environments
4. So sánh response → Phải giống nhau

---

## 🐛 XỬ LÝ LỖI

### Lỗi: "Failed to connect to backend"

**Nguyên nhân:** PHP backend chưa chạy

**Giải pháp:**
```bash
cd backend_php
php -S localhost:8000
```

### Lỗi: "Database connection failed"

**Nguyên nhân:** File `.env` chưa đúng

**Giải pháp:**
```bash
# Kiểm tra .env
cat backend_php/.env

# Đảm bảo có:
DB_HOST=localhost
DB_NAME=phone_store
DB_USER=root
DB_PASSWORD=your_password
```

### Lỗi: "Class 'Firebase\JWT\JWT' not found"

**Nguyên nhân:** Chưa cài dependencies

**Giải pháp:**
```bash
cd backend_php
composer install
```

### Lỗi: "CORS error"

**Nguyên nhân:** CORS headers chưa đúng

**Giải pháp:** Đã có trong code PHP, nhưng nếu vẫn lỗi:
```bash
# Restart PHP server
# Ctrl+C để stop
php -S localhost:8000
```

---

## 📊 BẢNG SO SÁNH

| Aspect | Node.js | PHP | Flutter Code |
|--------|---------|-----|--------------|
| **Port** | 3000 | 8000 | Đổi URL |
| **Endpoints** | `/api/*` | `/api/*` | ✅ Không đổi |
| **Request Format** | JSON | JSON | ✅ Không đổi |
| **Response Format** | `{success, message, data}` | `{success, message, data}` | ✅ Không đổi |
| **Authentication** | JWT Bearer | JWT Bearer | ✅ Không đổi |
| **Headers** | `Content-Type: application/json` | `Content-Type: application/json` | ✅ Không đổi |
| **Models** | User, Product, Order | User, Product, Order | ✅ Không đổi |
| **Database** | MySQL | MySQL | ✅ Không đổi |

**Kết luận:** Chỉ đổi URL, code không đổi!

---

## 🎯 WORKFLOW KHUYẾN NGHỊ

### Development (Phát triển):
```bash
# Dùng Node.js (nhanh hơn, hot reload tốt hơn)
Terminal 1: cd backend && npm run dev
Terminal 2: cd mobile_app && flutter run -d chrome
```

### Production (Triển khai):
```bash
# Dùng PHP (dễ deploy, shared hosting support)
# Deploy PHP lên server
# Đổi baseUrl trong Flutter thành production URL
```

### Testing (Kiểm thử):
```bash
# Chạy cả 2 để so sánh
Terminal 1: cd backend && npm run dev
Terminal 2: cd backend_php && php -S localhost:8000
Terminal 3: cd mobile_app && flutter run -d chrome
# Toggle giữa 2 backend để test
```

---

## 📝 TÓM TẮT

### Câu hỏi:
> Backend chuyển sang PHP thì Dart có phải chỉnh sửa gì không?

### Trả lời:
**KHÔNG CẦN SỬA CODE!**

Chỉ cần:
1. ✅ Đổi `baseUrl` từ `:3000` → `:8000`
2. ✅ Hot reload app
3. ✅ Done!

### Lý do:
- ✅ PHP backend 100% tương thích với Node.js API
- ✅ Cùng endpoints, cùng format, cùng data structure
- ✅ Flutter app không biết backend là gì, chỉ quan tâm API contract

### Thời gian chuyển đổi:
- Setup PHP backend: ~10 phút
- Đổi URL trong Flutter: ~10 giây
- Test: ~5 phút
- **Tổng: ~15 phút**

---

## 🎉 KẾT LUẬN

Mèo đã thiết kế PHP backend **100% API-compatible** với Node.js version!

**Lợi ích:**
- ✅ Không cần sửa code Flutter
- ✅ Dễ dàng chuyển đổi qua lại
- ✅ Có thể chạy song song để test
- ✅ Linh hoạt trong deployment

**Chúc chủ chuyển đổi thành công!** 🚀

Meo meo! 🐱✨

