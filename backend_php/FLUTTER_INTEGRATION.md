# 📱 Flutter Integration Guide - PHP Backend

## 🎯 TÓM TẮT

**Câu hỏi**: Flutter app có cần sửa code khi chuyển từ Node.js sang PHP?  
**Trả lời**: **KHÔNG!** Chỉ đổi 1 dòng URL!

---

## ✅ ĐIỀU KHÔNG CẦN SỬA

### Flutter Code - 100% giữ nguyên
```
mobile_app/
├── lib/
│   ├── services/api_service.dart      ✅ KHÔNG ĐỔI
│   ├── providers/*.dart               ✅ KHÔNG ĐỔI
│   ├── models/*.dart                  ✅ KHÔNG ĐỔI
│   ├── screens/*.dart                 ✅ KHÔNG ĐỔI
│   └── constants/api_constants.dart   ⚠️ CHỈ ĐỔI 1 DÒNG
└── pubspec.yaml                       ✅ KHÔNG ĐỔI
```

---

## 🔧 ĐIỀU DUY NHẤT CẦN SỬA

### File: `mobile_app/lib/constants/api_constants.dart`

**Cách 1: Đổi trực tiếp (Đơn giản)**

```dart
// TỪ (Node.js):
static const String baseUrl = 'http://10.0.2.2:3000/api';

// SANG (PHP):
static const String baseUrl = 'http://10.0.2.2:8000/api';
```

**Cách 2: Dùng toggle (Linh hoạt - Đã update)**

File đã được update với toggle switch:

```dart
class ApiConstants {
  // Toggle backend: false = Node.js, true = PHP
  static const bool _usePhpBackend = false;  // ← Đổi dòng này
  
  static const String _nodeJsUrl = 'http://10.0.2.2:3000/api';
  static const String _phpUrl = 'http://10.0.2.2:8000/api';
  
  static const String baseUrl = _usePhpBackend ? _phpUrl : _nodeJsUrl;
  // ...
}
```

**Để chuyển sang PHP:**
```dart
static const bool _usePhpBackend = true;  // Đổi false → true
```

**Hot reload:** Nhấn `r` trong terminal Flutter

---

## 🚀 HƯỚNG DẪN NHANH

### Bước 1: Start PHP Backend
```bash
cd backend_php
php -S localhost:8000
```

### Bước 2: Đổi config trong Flutter
```dart
// mobile_app/lib/constants/api_constants.dart
static const bool _usePhpBackend = true;  // Đổi thành true
```

### Bước 3: Hot Reload
```bash
# Trong terminal Flutter, nhấn:
r  # Hot reload
```

### Bước 4: Test
- Login: `admin@phonestore.com` / `password`
- Nếu thành công → Done! 🎉

---

## 📊 API COMPATIBILITY

### Tất cả endpoints giống hệt nhau:

| Endpoint | Node.js | PHP | Flutter Code |
|----------|---------|-----|--------------|
| POST `/api/auth/login` | ✅ | ✅ | ✅ Không đổi |
| POST `/api/auth/register` | ✅ | ✅ | ✅ Không đổi |
| GET `/api/products` | ✅ | ✅ | ✅ Không đổi |
| GET `/api/categories` | ✅ | ✅ | ✅ Không đổi |
| GET `/api/cart` | ✅ | ✅ | ✅ Không đổi |
| POST `/api/cart/add` | ✅ | ✅ | ✅ Không đổi |
| POST `/api/orders` | ✅ | ✅ | ✅ Không đổi |
| GET `/api/orders` | ✅ | ✅ | ✅ Không đổi |
| POST `/api/reviews` | ✅ | ✅ | ✅ Không đổi |
| GET `/api/admin/dashboard` | ✅ | ✅ | ✅ Không đổi |

**Tổng**: 35+ endpoints - 100% tương thích!

---

## 🧪 KIỂM TRA TƯƠNG THÍCH

### Test Response Format

**Request (giống nhau):**
```dart
// Flutter code
final response = await ApiService.login(email, password);
```

**Node.js Response:**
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

**PHP Response:**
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

**Flutter Parse (giống nhau):**
```dart
if (response['success']) {
  _token = response['data']['token'];
  _user = User.fromJson(response['data']['user']);
}
```

**Kết luận:** GIỐNG HỆT! ✅

---

## 🔍 SO SÁNH CHI TIẾT

### 1. Authentication Flow

**Flutter Code (không đổi):**
```dart
// Login
final response = await ApiService.login(email, password);

// Parse response
if (response['success']) {
  final token = response['data']['token'];
  final user = User.fromJson(response['data']['user']);
  // Save to storage...
}
```

**Node.js & PHP đều trả về:**
- ✅ `success: true/false`
- ✅ `message: string`
- ✅ `data.token: string`
- ✅ `data.user: object`

### 2. Product Listing

**Flutter Code (không đổi):**
```dart
// Get products with filters
final response = await ApiService.getProducts(
  page: 1,
  limit: 10,
  category: 1,
  search: 'iPhone',
);

// Parse response
final products = (response['data']['products'] as List)
    .map((json) => Product.fromJson(json))
    .toList();
```

**Node.js & PHP đều trả về:**
- ✅ `data.products: array`
- ✅ `data.pagination: object`
- ✅ Same product structure

### 3. Cart Operations

**Flutter Code (không đổi):**
```dart
// Add to cart
await ApiService.addToCart(token, productId, quantity);

// Get cart
final response = await ApiService.getCart(token);
final items = response['data']['items'];
final total = response['data']['total'];
```

**Node.js & PHP đều trả về:**
- ✅ `data.items: array`
- ✅ `data.total: number`
- ✅ `data.count: number`

---

## 🛠️ TESTING TOOLS

### 1. Test Both Backends (Windows)
```bash
# Chạy script test
test-both-backends.bat
```

Script sẽ kiểm tra:
- ✅ Node.js backend (port 3000)
- ✅ PHP backend (port 8000)
- ✅ Hiển thị status của cả 2

### 2. Compare Responses (Node.js script)
```bash
# So sánh response của 2 backend
node compare-backends.js
```

Script sẽ:
- ✅ Test cùng endpoints trên cả 2 backend
- ✅ So sánh response
- ✅ Hiển thị differences (nếu có)

---

## 📋 CHECKLIST

### Trước khi chuyển:
- [ ] PHP backend đã setup (`composer install`)
- [ ] PHP backend đang chạy (`php -S localhost:8000`)
- [ ] Database đã có dữ liệu (cùng DB với Node.js)

### Chuyển đổi:
- [ ] Mở `mobile_app/lib/constants/api_constants.dart`
- [ ] Đổi `_usePhpBackend = true`
- [ ] Save file
- [ ] Hot reload Flutter app (`r`)

### Test:
- [ ] Test login
- [ ] Test xem products
- [ ] Test add to cart
- [ ] Test create order
- [ ] Test admin features (nếu là admin)

---

## 🐛 TROUBLESHOOTING

### Lỗi: "Failed to connect"

**Nguyên nhân:** PHP backend chưa chạy

**Giải pháp:**
```bash
cd backend_php
php -S localhost:8000
```

### Lỗi: "Invalid response format"

**Nguyên nhân:** PHP backend có lỗi

**Kiểm tra:**
```bash
# Test trực tiếp
curl http://localhost:8000/api/products

# Xem PHP errors
# Check terminal đang chạy PHP server
```

### Lỗi: "Database connection failed"

**Nguyên nhân:** File `.env` chưa đúng

**Giải pháp:**
```bash
cd backend_php
cat .env  # Kiểm tra config

# Đảm bảo:
DB_HOST=localhost
DB_NAME=phone_store
DB_USER=root
DB_PASSWORD=your_password
```

---

## 🎯 BEST PRACTICES

### Development (Phát triển)
```dart
// Dùng Node.js (nhanh hơn, hot reload tốt)
static const bool _usePhpBackend = false;
```

### Production (Triển khai)
```dart
// Dùng PHP (dễ deploy, shared hosting)
static const bool _usePhpBackend = true;
```

### Testing (Kiểm thử)
```dart
// Toggle qua lại để so sánh
static const bool _usePhpBackend = true;  // Test PHP
// Đổi thành false để test Node.js
```

---

## 📞 HỖ TRỢ

### Nếu gặp vấn đề:

1. **Kiểm tra backend đang chạy:**
   ```bash
   # Node.js
   curl http://localhost:3000/api/products
   
   # PHP
   curl http://localhost:8000/api/products
   ```

2. **Kiểm tra Flutter config:**
   ```dart
   // In ra để debug
   print('Using backend: ${ApiConstants.baseUrl}');
   ```

3. **Xem logs:**
   - Flutter: Terminal đang chạy `flutter run`
   - PHP: Terminal đang chạy `php -S localhost:8000`
   - Network: Chrome DevTools → Network tab

---

## 🎉 KẾT LUẬN

### Tóm tắt:
- ✅ **Code Flutter**: Không cần sửa
- ✅ **API Contract**: 100% tương thích
- ✅ **Chuyển đổi**: Chỉ đổi 1 dòng config
- ✅ **Thời gian**: ~10 giây

### Lợi ích:
- 🚀 Dễ dàng chuyển đổi
- 🔄 Có thể chạy song song
- 🧪 Dễ dàng test và so sánh
- 📦 Linh hoạt trong deployment

**Chúc bạn thành công!** 🎊

Meo meo! 🐱✨

